<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Css;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Stylesheets, scripts and fonts. Every file is loaded only on the pages that use it. */
final class Assets {

	public static function boot(): void {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'trim' ), 100 );
		add_action( 'wp_head', array( __CLASS__, 'preload_font' ), 2 );
		add_action( 'init', array( __CLASS__, 'trim_head' ) );
	}

	/** Address of an asset: the minified copy a release ships, or the source while developing. */
	public static function url( string $path ): string {
		$min = preg_replace( '/\.(js|css)$/', '.min.$1', $path );
		if ( ! ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) && is_file( LOYALAXIS_DIR . '/assets/' . $min ) ) {
			$path = $min;
		}

		return LOYALAXIS_URI . '/assets/' . $path;
	}

	/** The version of the theme. While developing also the time of the file, so browsers fetch every change. */
	public static function version( string $path ): string {
		$file = LOYALAXIS_DIR . '/assets/' . $path;

		return LOYALAXIS_VERSION . ( defined( 'WP_DEBUG' ) && WP_DEBUG && is_file( $file ) ? '.' . filemtime( $file ) : '' );
	}

	public static function style( string $name, array $deps = array( 'loyalaxis' ) ): void {
		wp_enqueue_style( 'loyalaxis-' . $name, self::url( "css/$name.css" ), $deps, self::version( "css/$name.css" ) );
	}

	public static function script( string $name, array $deps = array() ): void {
		wp_enqueue_script( 'loyalaxis-' . $name, self::url( "js/$name.js" ), $deps, self::version( "js/$name.js" ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	public static function enqueue(): void {
		if ( Theme::is_panel_page() ) {
			return;
		}

		wp_enqueue_style( 'loyalaxis', self::url( 'css/base.css' ), array(), self::version( 'css/base.css' ) );
		wp_add_inline_style( 'loyalaxis', Css::build() );

		if ( self::has_sections() ) {
			self::style( 'sections' );
			self::script( 'sections', array( 'loyalaxis-theme' ) );
		}
		// Registered on every page: Elementor asks for them by name where a widget appears.
		foreach ( array( 'corporate', 'studio' ) as $set ) {
			wp_register_style( 'loyalaxis-' . $set, self::url( "css/$set.css" ), array( $set === 'studio' ? 'loyalaxis-corporate' : 'loyalaxis' ), self::version( "css/$set.css" ) );
			wp_register_script( 'loyalaxis-' . $set, self::url( "js/$set.js" ), array( 'loyalaxis-theme' ), self::version( "js/$set.js" ), array( 'strategy' => 'defer', 'in_footer' => true ) );
			if ( ( Preview::template() || is_singular() ) && Sections\Library::needs( (int) get_queried_object_id(), $set ) ) {
				wp_enqueue_style( 'loyalaxis-' . $set );
				wp_enqueue_script( 'loyalaxis-' . $set );
			}
		}
		if ( is_child_theme() ) {
			wp_enqueue_style( 'loyalaxis-child', get_stylesheet_uri(), array( 'loyalaxis' ), wp_get_theme()->get( 'Version' ) );
		}

		self::script( 'theme' );
		wp_localize_script( 'loyalaxis-theme', 'loyalaxis', array(
			'ajax'    => admin_url( 'admin-ajax.php' ),
			'account' => AccountMenu::enabled() ? add_query_arg( 'ver', LOYALAXIS_VERSION, self::url( 'js/account.js' ) ) : '',
			'search'  => Options::get( 'search_live' ) ? rest_url( 'loyalaxis/v1/search' ) : '',
			'i18n'    => array(
				/* translators: %s: what the visitor typed */
				'noResults' => __( 'Nothing found for “%s”', 'loyalaxis' ),
				'tryOther'  => __( 'Check the spelling or try a shorter word.', 'loyalaxis' ),
				'noStock'   => __( 'Out of stock', 'loyalaxis' ),
				'searching' => __( 'Searching…', 'loyalaxis' ),
				'failed'    => __( 'The search did not answer.', 'loyalaxis' ),
				'retry'     => __( 'Try again', 'loyalaxis' ),
				'clear'     => __( 'Clear', 'loyalaxis' ),
				'next'      => __( 'Next', 'loyalaxis' ),
				'prev'      => __( 'Previous', 'loyalaxis' ),
				'pause'     => __( 'Stop the slides', 'loyalaxis' ),
				'play'      => __( 'Play the slides', 'loyalaxis' ),
				/* translators: %s: number of the slide */
				'slide'     => __( 'Slide %s', 'loyalaxis' ),
				'products'  => __( 'Products', 'loyalaxis' ),
				'terms'     => __( 'Categories and options', 'loyalaxis' ),
				'posts'     => __( 'Articles', 'loyalaxis' ),
				'all'       => __( 'See all results', 'loyalaxis' ),
			),
		) );

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}

	/** Known before the head is printed, so a section never shows unstyled. */
	private static function has_sections(): bool {
		return Preview::template() || Theme::is_elementor_page() || ( is_singular() && get_post_meta( get_queried_object_id(), Sections\Library::META, true ) );
	}

	/** Core files the theme does not need. */
	public static function trim(): void {
		if ( Theme::is_panel_page() ) {
			return;
		}
		if ( Options::get( 'perf_block_css' ) && ! ( is_singular() && has_blocks( get_queried_object_id() ) ) ) {
			foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles', 'wc-blocks-style' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
		}
	}

	public static function trim_head(): void {
		if ( ! Options::get( 'perf_emoji' ) ) {
			return;
		}
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}

	public static function preload_font(): void {
		$file = Options::get( 'perf_preload' ) && ! Theme::is_panel_page() ? Css::font()['preload'] : '';
		if ( $file !== '' ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( $file ) );
		}
	}
}
