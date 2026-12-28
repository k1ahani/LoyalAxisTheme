<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Theme;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Scripts the site owner adds: analytics, tag managers, chat widgets. Each one has a place in the page
 * and the pages it runs on. The same file or code is printed once, however often it was entered.
 */
final class Scripts {

	const OPTION = 'loyalaxis_scripts';

	const MAX = 20;

	/** Characters of one script. */
	const LENGTH = 50000;

	private static $printed = array();

	private static $placed = array();

	public static function boot(): void {
		// After the scripts of plugins are queued at 1, so a tag another plugin loads can be recognized.
		add_action( 'wp_head', static function () {
			self::output( 'head' );
		}, 3 );
		add_action( 'wp_body_open', static function () {
			self::output( 'body' );
		}, 1 );
		add_action( 'wp_footer', static function () {
			self::output( 'footer' );
		}, 99 );
	}

	/** Code that runs for every visitor is for administrators only, as anywhere else in WordPress. */
	public static function can_edit(): bool {
		return (bool) apply_filters( 'loyalaxis_can_edit_scripts', current_user_can( 'manage_options' ) && current_user_can( 'unfiltered_html' ) );
	}

	public static function places(): array {
		return array(
			array( 'value' => 'head', 'label' => __( 'In the head of the page', 'loyalaxis' ) ),
			array( 'value' => 'body', 'label' => __( 'At the start of the page', 'loyalaxis' ) ),
			array( 'value' => 'footer', 'label' => __( 'At the end of the page', 'loyalaxis' ) ),
		);
	}

	public static function pages(): array {
		$pages = array(
			array( 'value' => 'all', 'label' => __( 'All pages', 'loyalaxis' ) ),
			array( 'value' => 'home', 'label' => __( 'Home page', 'loyalaxis' ) ),
			array( 'value' => 'blog', 'label' => __( 'Blog and articles', 'loyalaxis' ) ),
		);
		if ( class_exists( 'WooCommerce' ) ) {
			$pages[] = array( 'value' => 'shop', 'label' => __( 'Shop, categories and products', 'loyalaxis' ) );
			$pages[] = array( 'value' => 'checkout', 'label' => __( 'Cart and checkout', 'loyalaxis' ) );
			$pages[] = array( 'value' => 'thanks', 'label' => __( 'After an order was placed', 'loyalaxis' ) );
		}
		$pages[] = array( 'value' => 'paths', 'label' => __( 'Addresses I list', 'loyalaxis' ) );

		return $pages;
	}

	public static function sanitize( $rows ): array {
		$clean = array();
		// The choices of an inactive WooCommerce stay valid.
		$pages = array( 'all', 'home', 'blog', 'shop', 'checkout', 'thanks', 'paths' );
		foreach ( array_slice( is_array( $rows ) ? array_values( $rows ) : array(), 0, self::MAX ) as $row ) {
			$row  = is_array( $row ) ? $row : array();
			$code = trim( str_replace( array( "\r\n", "\r", "\0" ), array( "\n", "\n", '' ), wp_check_invalid_utf8( (string) ( $row['code'] ?? '' ) ) ) );
			$name = sanitize_text_field( (string) ( $row['name'] ?? '' ) );
			if ( $code . $name === '' ) {
				continue;
			}
			$clean[] = array(
				'name'  => mb_substr( $name, 0, 80 ),
				'on'    => (bool) filter_var( $row['on'] ?? true, FILTER_VALIDATE_BOOLEAN ),
				'place' => in_array( $row['place'] ?? '', array( 'head', 'body', 'footer' ), true ) ? $row['place'] : 'head',
				'pages' => in_array( $row['pages'] ?? '', $pages, true ) ? $row['pages'] : 'all',
				'paths' => sanitize_textarea_field( (string) ( $row['paths'] ?? '' ) ),
				'code'  => $code,
			);
		}

		return $clean;
	}

	/** @return true|WP_Error Refuses code that would swallow the rest of the page. */
	public static function validate( array $rows ) {
		foreach ( $rows as $i => $row ) {
			$name = $row['name'] !== '' ? $row['name'] : '#' . ( $i + 1 );
			if ( mb_strlen( $row['code'] ) > self::LENGTH ) {
				/* translators: %s: name of the script */
				return new WP_Error( 'loyalaxis_script', sprintf( __( '“%s” is too long. Put the code in a file and load that file.', 'loyalaxis' ), $name ) );
			}
			if ( ! self::is_html( $row['code'] ) ) {
				continue;
			}
			foreach ( array( 'script', 'noscript', 'style' ) as $tag ) {
				if ( preg_match_all( "#<$tag\\b#i", $row['code'] ) !== preg_match_all( "#</$tag\\s*>#i", $row['code'] ) ) {
					/* translators: 1: name of the script, 2: name of an HTML tag */
					return new WP_Error( 'loyalaxis_script', sprintf( __( 'In “%1$s” a %2$s tag is not closed. Copy the whole code again.', 'loyalaxis' ), $name, $tag ) );
				}
			}
			if ( substr_count( $row['code'], '<!--' ) > substr_count( $row['code'], '-->' ) ) {
				/* translators: %s: name of the script */
				return new WP_Error( 'loyalaxis_script', sprintf( __( 'In “%s” an HTML comment is not closed. Copy the whole code again.', 'loyalaxis' ), $name ) );
			}
		}

		return true;
	}

	/** Code with tags, as services hand it out. Everything else is plain JavaScript. */
	private static function is_html( string $code ): bool {
		return strpos( ltrim( $code ), '<' ) === 0;
	}

	private static function output( string $place ): void {
		if ( isset( self::$placed[ $place ] ) || is_admin() || is_embed() || is_customize_preview() || Theme::is_panel_page() || Preview::active() || self::in_editor() ) {
			return;
		}
		self::$placed[ $place ] = true;
		foreach ( (array) get_option( self::OPTION, array() ) as $row ) {
			if ( is_array( $row ) && ! empty( $row['on'] ) && $row['place'] === $place && $row['code'] !== '' && self::applies( $row ) ) {
				$html = self::once( $row['code'] );
				if ( trim( $html ) !== '' ) {
					echo $html . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
				}
			}
		}
	}

	private static function in_editor(): bool {
		return isset( $_GET['elementor-preview'] ) || is_preview();
	}

	private static function applies( array $row ): bool {
		$woo = function_exists( 'is_woocommerce' );
		switch ( $row['pages'] ) {
			case 'home':
				return is_front_page();
			case 'blog':
				return is_home() || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date();
			case 'shop':
				return $woo && is_woocommerce();
			case 'checkout':
				return $woo && ( is_cart() || is_checkout() ) && ! is_order_received_page();
			case 'thanks':
				return $woo && is_order_received_page();
			case 'paths':
				return self::on_path( (string) $row['paths'] );
		}

		return true;
	}

	/** One path or full address per line; * stands for any text. */
	private static function on_path( string $list ): bool {
		$clean = static function ( $url ) {
			return '/' . trim( rawurldecode( (string) wp_parse_url( $url, PHP_URL_PATH ) ), '/' );
		};
		$base  = rtrim( $clean( home_url( '/' ) ), '/' );
		$now   = $clean( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		foreach ( array_filter( array_map( 'trim', explode( "\n", $list ) ) ) as $line ) {
			$path = $clean( $line );
			foreach ( array_unique( array( $path, $clean( $base . $path ) ) ) as $candidate ) {
				if ( preg_match( '#^' . str_replace( '\*', '.*', preg_quote( $candidate, '#' ) ) . '$#u', $now ) ) {
					return true;
				}
			}
		}

		return false;
	}

	/** The code with script tags, without scripts that are on the page already. */
	private static function once( string $code ): string {
		if ( ! self::is_html( $code ) ) {
			// A closing tag inside a string would end the element.
			$code = '<script>' . str_ireplace( '</script', '<\/script', $code ) . '</script>';
		}

		return (string) preg_replace_callback( '#<script\b([^>]*)>(.*?)</script\s*>#is', static function ( $tag ) {
			$src = preg_match( '#\bsrc\s*=\s*(["\']?)([^"\'\s>]+)\1#i', $tag[1], $found ) ? self::address( $found[2] ) : '';
			$key = $src !== '' ? $src : md5( preg_replace( '/\s+/', '', $tag[2] ) );
			if ( isset( self::$printed[ $key ] ) || ( $src !== '' && self::is_queued( $src ) ) ) {
				return '';
			}
			self::$printed[ $key ] = true;

			return $tag[0];
		}, $code );
	}

	private static function address( string $url ): string {
		return preg_replace( '#^(https?:)?//#i', '', html_entity_decode( $url, ENT_QUOTES, 'UTF-8' ) );
	}

	/** Whether WordPress prints a script with this address, for example for an analytics plugin. */
	private static function is_queued( string $src ): bool {
		$scripts = wp_scripts();
		foreach ( array_unique( array_merge( $scripts->queue, $scripts->done ) ) as $handle ) {
			$queued = $scripts->registered[ $handle ]->src ?? '';
			if ( is_string( $queued ) && $queued !== '' && self::address( $queued ) === $src ) {
				return true;
			}
		}

		return false;
	}
}
