<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Registers what every page needs and loads the integrations whose plugin is active. */
final class Theme {

	/** Page templates of the LoyalAxis panel. They print a full document of their own. */
	const PANEL_TEMPLATES = array( 'la24-page.php', 'la24woopanel-page.php' );

	public static function boot(): void {
		add_action( 'after_setup_theme', array( __CLASS__, 'setup' ) );
		add_action( 'widgets_init', array( __CLASS__, 'sidebars' ) );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_filter( 'excerpt_more', static function () {
			return '…';
		} );

		Preview::boot();
		Assets::boot();
		Scheme::boot();
		AccountMenu::boot();
		Dates::boot();
		if ( Edition::full() ) {
			Settings\Scripts::boot();
			SeoData::boot();
			Pwa::boot();
			Updates::boot();
		}
		Rest::boot();
		Admin\Api::boot();
		if ( is_admin() ) {
			Admin\Screen::boot();
		}
		Elementor\Integration::boot();

		if ( class_exists( 'WooCommerce' ) ) {
			Woo\Integration::boot();
		}
	}

	public static function setup(): void {
		load_theme_textdomain( 'loyalaxis', LOYALAXIS_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/editor.css' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
		add_theme_support( 'custom-logo', array( 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 360, 'single_image_width' => 720 ) );

		$GLOBALS['content_width'] = apply_filters( 'loyalaxis_content_width', 800 );

		register_nav_menus( array(
			'primary'    => __( 'Main menu', 'loyalaxis' ),
			'categories' => __( 'Shop categories', 'loyalaxis' ),
			'mobile'     => __( 'Mobile menu', 'loyalaxis' ),
			'footer-1'   => __( 'Footer, first column', 'loyalaxis' ),
			'footer-2'   => __( 'Footer, second column', 'loyalaxis' ),
		) );
	}

	public static function sidebars(): void {
		$common = array(
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		);
		register_sidebar( array( 'id' => 'blog', 'name' => __( 'Blog sidebar', 'loyalaxis' ) ) + $common );
		register_sidebar( array( 'id' => 'shop', 'name' => __( 'Shop sidebar, below the filters', 'loyalaxis' ) ) + $common );
	}

	public static function is_panel_page(): bool {
		return is_page() && in_array( get_page_template_slug( get_queried_object_id() ), self::PANEL_TEMPLATES, true );
	}

	public static function is_persian(): bool {
		return strpos( determine_locale(), 'fa' ) === 0;
	}

	/** The language of the website, also where an administrator uses another language in the panel. */
	public static function site_is_persian(): bool {
		return strpos( get_locale(), 'fa' ) === 0;
	}

	/** Digit shapes of the site language: persian, arabic, or '' for languages with 0-9. */
	public static function digits(): string {
		$locale = determine_locale();
		if ( preg_match( '/^(fa|ps|ckb|azb|haz|ur)(_|$)/', $locale ) ) {
			return 'persian';
		}

		// Morocco, Algeria and Tunisia write 0-9 in Arabic text.
		return preg_match( '/^(ar|arq)(_|$)/', $locale ) && ! preg_match( '/_(MA|DZ|TN)$/', $locale ) ? 'arabic' : '';
	}

	/** Whether the page was built with Elementor, which then controls its own width. */
	public static function is_elementor_page( int $post_id = 0 ): bool {
		$post_id = $post_id ?: (int) get_queried_object_id();

		return $post_id > 0 && did_action( 'elementor/loaded' ) && get_post_meta( $post_id, '_elementor_edit_mode', true ) === 'builder';
	}

	public static function body_class( array $classes ): array {
		if ( Options::get( 'mobile_nav' ) && ! self::is_focus_page() ) {
			$classes[] = 'has-la-bottom-nav';
		}
		if ( self::is_focus_page() ) {
			$classes[] = 'la-focus';
		}

		return $classes;
	}

	/** Checkout with the reduced header: fewer ways to leave before paying. */
	public static function is_focus_page(): bool {
		return function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() && Options::get( 'checkout_focus' );
	}
}
