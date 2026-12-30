<?php

namespace LoyalAxisTheme\Admin;

use LoyalAxisTheme\Edition;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * The settings screen. It has a page of its own in the WordPress admin. A plugin that shows the
 * screen elsewhere, as the LoyalAxis panel does, answers `loyalaxis_settings_url` with that address
 * and prints the application there with loyalaxis_settings_screen().
 */
final class Screen {

	const PAGE = 'loyalaxis-settings';

	const ROOT = 'loyalaxis-settings';

	const HANDLE = 'loyalaxis-settings';

	private static $hook = '';

	public static function boot(): void {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
	}

	/** Address of the screen: the one a plugin gives, else the page in the WordPress admin. */
	public static function url( string $section = '' ): string {
		$external = self::external_url();
		$url      = $external !== '' ? $external : admin_url( ( Edition::full() ? 'admin.php' : 'themes.php' ) . '?page=' . self::PAGE );

		return $section !== '' ? add_query_arg( 'section', $section, $url ) : $url;
	}

	private static function external_url(): string {
		return (string) apply_filters( 'loyalaxis_settings_url', '' );
	}

	public static function menu(): void {
		$title = __( 'Theme Settings', 'loyalaxis' );
		// The access is decided by Preview::can_manage(), which plugins can widen to other users.
		$cap = Preview::can_manage() ? 'read' : 'edit_theme_options';
		if ( Edition::full() ) {
			self::$hook = (string) add_menu_page( $title, $title, $cap, self::PAGE, array( __CLASS__, 'render' ), 'dashicons-admin-customizer', 61 );
		} else {
			self::$hook = (string) add_theme_page( $title, $title, 'edit_theme_options', self::PAGE, array( __CLASS__, 'render' ) );
		}
		add_action( 'load-' . self::$hook, array( __CLASS__, 'redirect' ) );
	}

	/** One screen for everyone: where a plugin shows the settings, the menu item leads there. */
	public static function redirect(): void {
		$url = self::external_url();
		if ( $url === '' ) {
			return;
		}
		$section = isset( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		wp_safe_redirect( $section !== '' ? add_query_arg( 'section', $section, $url ) : $url );
		exit;
	}

	public static function render(): void {
		echo '<div class="wrap loyalaxis-settings-wrap"><h1>' . esc_html( get_admin_page_title() ) . '</h1><hr class="wp-header-end">';
		self::root();
		echo '</div>';
	}

	public static function root(): void {
		echo '<div id="' . esc_attr( self::ROOT ) . '"><noscript>' . esc_html__( 'The settings need JavaScript.', 'loyalaxis' ) . '</noscript></div>';
	}

	public static function enqueue( string $hook ): void {
		if ( $hook !== self::$hook ) {
			return;
		}
		$assets = self::assets();
		wp_enqueue_media();
		wp_enqueue_style( self::HANDLE, $assets['style'], array(), $assets['version'] );
		wp_enqueue_script( self::HANDLE, $assets['script'], $assets['deps'], $assets['version'], true );
		wp_localize_script( self::HANDLE, $assets['object'], $assets['data'] );
	}

	/**
	 * What a page needs to show the screen. It also needs wp_enqueue_media() for the media library.
	 *
	 * @return array{script:string,style:string,version:string,deps:string[],object:string,data:array}
	 */
	public static function assets(): array {
		$min = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || ! is_file( LOYALAXIS_DIR . '/assets/settings/settings.min.js' ) ? '' : '.min';
		$url = LOYALAXIS_URI . '/assets/settings/settings' . $min;

		return array(
			'script'  => $url . '.js',
			'style'   => $url . '.css',
			'version' => LOYALAXIS_VERSION . '.' . (int) @filemtime( LOYALAXIS_DIR . '/assets/settings/settings' . $min . '.js' ),
			'deps'    => array( 'react', 'react-dom' ),
			'object'  => 'loyalaxisSettings',
			'data'    => array(
				'endpoint'   => esc_url_raw( rest_url( Api::NAMESPACE . '/settings/' ) ),
				'nonce'      => wp_create_nonce( 'wp_rest' ),
				'nonceUrl'   => admin_url( 'admin-ajax.php?action=rest-nonce' ),
				'locale'     => determine_locale(),
				'direction'  => is_rtl() ? 'rtl' : 'ltr',
				// False when the user switched syntax highlighting off in their profile.
				'codeEditor' => wp_enqueue_code_editor( array( 'type' => 'text/html' ) ),
				'promo'      => self::promo(),
			),
		);
	}

	/** Address of the LoyalAxis website for the banner, or '' where the plugin is active already. */
	private static function promo(): string {
		if ( ! Edition::full() || apply_filters( 'loyalaxis_core_active', false ) ) {
			return '';
		}

		return Theme::site_is_persian() ? 'https://fa.la24crm.com' : 'https://la24crm.com';
	}
}
