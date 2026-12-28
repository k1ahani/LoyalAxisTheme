<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\CoreOptions;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Templates\Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Preview requests: ?la-preview=<nonce> shows the current user's unsaved settings, and
 * &la-template=<id> shows a website template before it is applied. Nothing is written.
 */
final class Preview {

	const ARG = 'la-preview';

	const TEMPLATE_ARG = 'la-template';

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

		defined( 'DONOTCACHEPAGE' ) || define( 'DONOTCACHEPAGE', true );
		nocache_headers();
		add_filter( 'show_admin_bar', '__return_false' );
		add_filter( 'wp_robots', 'wp_robots_no_robots' );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 30 );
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
