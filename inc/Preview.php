<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\CoreOptions;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Templates\Registry;
use LoyalAxisTheme\Templates\SectionLibrary;

defined( 'ABSPATH' ) || exit;

/**
 * Preview requests: ?la-preview=<nonce> shows the current user's unsaved settings, and
 * &la-template=<id> shows a website template before it is applied. ?la-section=<id>&la-preview=<nonce>
 * shows one section of the library in the site's own colors. Nothing is written.
 */
final class Preview {

	const ARG = 'la-preview';

	const TEMPLATE_ARG = 'la-template';

	/** One section of the library. Open to everyone who writes pages, because Elementor shows it to them. */
	const SECTION_ARG = 'la-section';

	private static $active = false;

	private static $template;

	public static function boot(): void {
		// Before anything reads a setting for output, but late enough to know the user.
		add_action( 'init', array( __CLASS__, 'start' ), 1 );
	}

	public static function can_manage(): bool {
		return (bool) apply_filters( 'loyalaxis_can_manage', current_user_can( 'edit_theme_options' ) );
	}

	public static function start(): void {
		$nonce = isset( $_GET[ self::ARG ] ) ? sanitize_text_field( wp_unslash( $_GET[ self::ARG ] ) ) : '';
		if ( $nonce !== '' && isset( $_GET[ self::SECTION_ARG ] ) ) {
			self::start_section( $nonce, sanitize_text_field( wp_unslash( $_GET[ self::SECTION_ARG ] ) ) );

			return;
		}
		if ( $nonce === '' || ! wp_verify_nonce( $nonce, self::ARG ) || ! self::can_manage() ) {
			return;
		}
		self::$active = true;

		$template_id = isset( $_GET[ self::TEMPLATE_ARG ] ) ? sanitize_key( wp_unslash( $_GET[ self::TEMPLATE_ARG ] ) ) : '';
		if ( $template_id !== '' ) {
			self::$template = Registry::get( $template_id );
			if ( self::$template ) {
				Options::overlay( self::$template['settings'] );
				add_filter( 'pre_option_show_on_front', static function () {
					return 'posts';
				} );
				add_filter( 'template_include', static function ( $file ) {
					return is_front_page() ? LOYALAXIS_DIR . '/template-parts/sections-page.php' : $file;
				} );
			}
		} else {
			$draft = (array) get_transient( self::draft_key() );
			Options::overlay( $draft );
			CoreOptions::preview( $draft );
		}

		self::isolate();
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 30 );
	}

	private static function start_section( string $nonce, string $id ): void {
		$item = wp_verify_nonce( $nonce, self::SECTION_ARG ) && current_user_can( 'edit_posts' ) ? SectionLibrary::get( $id ) : null;
		if ( ! $item ) {
			return;
		}
		self::$active   = true;
		self::$template = array( 'id' => '', 'home' => array( $item['row'] ), 'settings' => array() ) + Registry::get( $item['template'] );
		// tools/previews.js takes its pictures in the colors of the template.
		if ( isset( $_GET['la-own-colors'] ) ) {
			Options::overlay( Registry::get( $item['template'] )['settings'] );
		}
		add_filter( 'template_include', static function () {
			return LOYALAXIS_DIR . '/template-parts/section-preview.php';
		} );
		self::isolate();
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 30 );
	}

	private static function isolate(): void {
		defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
		nocache_headers();
		// The frame in the settings shows the page as visitors see it.
		add_filter( 'show_admin_bar', array( __CLASS__, 'without_admin_bar' ) );
		add_filter( 'wp_robots', 'wp_robots_no_robots' );
	}

	public static function without_admin_bar(): bool {
		return false;
	}

	public static function section_url( string $id ): string {
		return add_query_arg( array( self::SECTION_ARG => $id, self::ARG => wp_create_nonce( self::SECTION_ARG ) ), home_url( '/' ) );
	}

	public static function active(): bool {
		return self::$active;
	}

	/** The website template being previewed, or null. */
	public static function template(): ?array {
		return self::$template;
	}

	public static function store_draft( array $values ): bool {
		return set_transient( self::draft_key(), Options::sanitize( $values ), DAY_IN_SECONDS );
	}

	public static function url( string $url = '', string $template = '' ): string {
		$home = home_url( '/' );
		$url  = $url !== '' && strpos( $url, $home ) === 0 ? $url : $home;
		$args = array( self::ARG => wp_create_nonce( self::ARG ) );
		if ( $template !== '' ) {
			$args[ self::TEMPLATE_ARG ] = $template;
		}

		return add_query_arg( $args, $url );
	}

	public static function enqueue(): void {
		wp_enqueue_script( 'loyalaxis-preview', Assets::url( 'js/preview.js' ), array(), LOYALAXIS_VERSION, true );
		wp_localize_script( 'loyalaxis-preview', 'loyalaxisPreview', array(
			'args' => array_filter( array(
				self::ARG          => sanitize_text_field( wp_unslash( $_GET[ self::ARG ] ?? '' ) ),
				self::TEMPLATE_ARG => self::$template['id'] ?? '',
			) ),
			'vars' => Schema::css_vars(),
		) );
	}

	private static function draft_key(): string {
		return 'loyalaxis_draft_' . get_current_user_id();
	}
}
