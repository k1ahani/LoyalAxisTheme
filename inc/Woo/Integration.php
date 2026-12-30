<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Edition;
use LoyalAxisTheme\Assets;
use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Seo;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/** Shop, category and product pages. Account pages keep the design of the LoyalAxis panel. */
final class Integration {

	public static function boot(): void {
		CategoryText::boot();
		add_action( 'after_setup_theme', array( __CLASS__, 'hooks' ), 20 );
		// The Elementor editor loads WooCommerce's default hooks again on init, priority 5.
		add_action( 'init', array( __CLASS__, 'replace_defaults' ), 6 );
		add_filter( 'woocommerce_enqueue_styles', array( __CLASS__, 'core_styles' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 20 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'trim' ), 100 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_filter( 'loop_shop_per_page', static function () {
			return (int) Options::get( 'shop_per_page' );
		} );
		add_filter( 'loop_shop_columns', static function () {
			return (int) Options::get( 'shop_columns' );
		} );

		Filters::boot();
		Search::boot();
		Checkout::boot();
		CartPage::boot();
		if ( Edition::full() ) {
			Installments::boot();
		}
		Product::boot();
		ProductInfo::boot();
		Updated::boot();
		Reviews::boot();
		Course::boot();
	}

	/** The theme's own templates, product card and purchase box take over these parts. */
	public static function replace_defaults(): void {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
		remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	}

	public static function hooks(): void {
		self::replace_defaults();
		add_action( 'woocommerce_before_main_content', array( __CLASS__, 'open' ), 10 );
		add_action( 'woocommerce_after_main_content', array( __CLASS__, 'close' ), 10 );

		// Keeps a sticky gallery beside the summary: without a wrapper it would follow the page down.
		add_action( 'woocommerce_before_single_product_summary', static function () {
			echo '<div class="la-media">';
		}, 15 );
		add_action( 'woocommerce_before_single_product_summary', static function () {
			echo '</div>';
		}, 25 );
		add_action( 'woocommerce_single_product_summary', array( Product::class, 'eyebrow' ), 4 );
		// Product page: the price sits next to the button, in a box the design can move.
		add_action( 'woocommerce_single_product_summary', static function () {
			echo '<div class="la-buybox">';
		}, 21 );
		add_action( 'woocommerce_single_product_summary', array( Product::class, 'price_box' ), 22 );
		add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 23 );
		add_action( 'woocommerce_single_product_summary', static function () {
			echo '</div>';
		}, 24 );
		add_action( 'woocommerce_single_product_summary', array( Product::class, 'specs' ), 26 );
		add_filter( 'woocommerce_gallery_image_size', static function () {
			return 'woocommerce_single';
		} );
		add_filter( 'woocommerce_output_related_products_args', static function ( $args ) {
			return array_merge( $args, array( 'posts_per_page' => (int) Options::get( 'product_related' ), 'columns' => (int) Options::get( 'shop_columns' ) ) );
		} );
		add_filter( 'woocommerce_sale_flash', static function ( $html, $post, $product ) {
			return Card::sale_badge( $product );
		}, 10, 3 );
	}

	public static function open(): void {
		echo '<main id="content" class="la-container la-page' . ( is_product() ? ' la-product-page' : ' la-shop-page' ) . '">';
		Seo::breadcrumb();
	}

	public static function close(): void {
		echo '</main>';
	}

	public static function core_styles( $styles ) {
		return is_account_page() || Theme::is_panel_page() ? $styles : array();
	}

	public static function enqueue(): void {
		if ( Theme::is_panel_page() ) {
			return;
		}
		Assets::style( 'woo' );
		Assets::script( 'cart', array( 'loyalaxis-theme' ) );
		wp_localize_script( 'loyalaxis-cart', 'loyalaxisCart', array(
			'api'      => rest_url( 'wc/store/v1/' ),
			'cart'     => wc_get_cart_url(),
			'checkout' => wc_get_checkout_url(),
			'shop'     => wc_get_page_permalink( 'shop' ),
			'after'    => (string) Options::get( 'cart_after_add' ),
			'freeBar'  => (bool) Options::get( 'free_shipping_bar' ),
			'freeFrom' => self::free_shipping_from(),
			// Amounts look the same as those PHP prints, including digits a plugin translates.
			'price'    => array(
				'format' => html_entity_decode( get_woocommerce_price_format() ),
				'symbol' => html_entity_decode( get_woocommerce_currency_symbol() ),
				'fa'     => (bool) preg_match( '/[۰-۹]/u', wc_price( 1 ) ),
			),
			'i18n'     => array(
				'empty'     => __( 'Your cart is empty', 'loyalaxis' ),
				'browse'    => __( 'Go to the shop', 'loyalaxis' ),
				'total'     => __( 'Total', 'loyalaxis' ),
				'viewCart'  => __( 'View cart', 'loyalaxis' ),
				'checkout'  => __( 'Checkout', 'loyalaxis' ),
				'goOn'      => __( 'Continue shopping', 'loyalaxis' ),
				'add'       => __( 'Add to cart', 'loyalaxis' ),
				'remove'    => __( 'Remove', 'loyalaxis' ),
				'more'      => __( 'One more', 'loyalaxis' ),
				'less'      => __( 'One less', 'loyalaxis' ),
				'adding'    => __( 'Adding to your cart…', 'loyalaxis' ),
				'added'     => __( 'Added to your cart', 'loyalaxis' ),
				'choose'    => __( 'Choose all options first', 'loyalaxis' ),
				'noStock'   => __( 'Out of stock', 'loyalaxis' ),
				'error'     => __( 'That did not work. Please try again.', 'loyalaxis' ),
				/* translators: %s: amount of money */
				'freeLeft'  => __( '%s left until free shipping', 'loyalaxis' ),
				'freeDone'  => __( 'Shipping is free for this order', 'loyalaxis' ),
			),
		) );

		if ( is_product() ) {
			Assets::script( 'sections', array( 'loyalaxis-theme' ) );
			Assets::script( 'product', array( 'loyalaxis-cart' ) );
			wp_localize_script( 'loyalaxis-product', 'loyalaxisProduct', array(
				'zoom'   => (bool) Options::get( 'product_zoom' ),
				'hover'  => (bool) Options::get( 'product_hover_zoom' ),
				'sticky' => (bool) Options::get( 'product_gallery_sticky' ),
				'i18n'   => array( 'next' => __( 'Next image', 'loyalaxis' ), 'prev' => __( 'Previous image', 'loyalaxis' ), 'close' => __( 'Close', 'loyalaxis' ), 'zoom' => __( 'View full size', 'loyalaxis' ), 'more' => __( 'Show more', 'loyalaxis' ), 'less' => __( 'Show less', 'loyalaxis' ) ),
			) );
		} elseif ( is_shop() || is_product_taxonomy() ) {
			Assets::script( 'shop', array( 'loyalaxis-theme' ) );
		}
	}

	/** Lowest order amount any shipping zone offers free shipping from; 0 when there is none. */
	private static function free_shipping_from(): float {
		if ( ! Options::get( 'free_shipping_bar' ) ) {
			return 0;
		}
		$key    = 'la_free_from_' . \WC_Cache_Helper::get_transient_version( 'shipping' );
		$amount = get_transient( $key );
		if ( $amount === false ) {
			$amount = 0;
			$zones  = array_merge( array( 0 ), wp_list_pluck( \WC_Shipping_Zones::get_zones(), 'zone_id' ) );
			foreach ( $zones as $zone_id ) {
				foreach ( ( new \WC_Shipping_Zone( $zone_id ) )->get_shipping_methods( true ) as $method ) {
					if ( $method->id === 'free_shipping' && in_array( $method->requires, array( 'min_amount', 'either' ), true ) && $method->min_amount > 0 ) {
						$amount = $amount ? min( $amount, (float) $method->min_amount ) : (float) $method->min_amount;
					}
				}
			}
			set_transient( $key, $amount, DAY_IN_SECONDS );
		}

		return (float) $amount;
	}

	/**
	 * The theme updates the cart through the Store API, so listing pages do not need WooCommerce's
	 * jQuery scripts. A script another plugin depends on still loads as its dependency.
	 */
	public static function trim(): void {
		if ( ! Options::get( 'perf_woo' ) || is_account_page() || Theme::is_panel_page() ) {
			return;
		}
		wp_dequeue_script( 'wc-cart-fragments' );
		if ( is_cart() || is_checkout() || is_product() ) {
			return;
		}
		foreach ( array( 'wc-add-to-cart', 'woocommerce', 'jquery-blockui', 'wc-jquery-blockui', 'js-cookie', 'wc-js-cookie' ) as $handle ) {
			wp_dequeue_script( $handle );
		}
	}

	public static function body_class( array $classes ): array {
		$classes[] = 'la-cards-' . sanitize_html_class( Options::get( 'card_style' ) );
		if ( is_product() ) {
			// A Theme Builder template carries its own design.
			if ( ! Layout::has_builder( 'single' ) ) {
				$classes[] = 'la-product-' . sanitize_html_class( Options::get( 'product_layout' ) );
			}
			$classes[] = 'la-tabs-' . sanitize_html_class( Options::get( 'product_tabs' ) );
			if ( Options::get( 'product_sticky' ) ) {
				$classes[] = 'la-sticky-buy';
			}
		}

		return $classes;
	}
}
