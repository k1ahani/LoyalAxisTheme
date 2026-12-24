<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** What the theme adds to WooCommerce's cart and to the order summary of the checkout. */
final class CartPage {

	public static function boot(): void {
		add_filter( 'woocommerce_cart_item_thumbnail', array( __CLASS__, 'thumbnail' ), 5, 2 );
		add_filter( 'woocommerce_cart_item_price', array( __CLASS__, 'price' ), 20, 2 );
		add_action( 'woocommerce_before_cart_table', array( __CLASS__, 'head' ), 5 );
		add_action( 'woocommerce_cart_totals_before_order_total', array( __CLASS__, 'saving' ) );
		add_action( 'woocommerce_review_order_before_order_total', array( __CLASS__, 'saving' ) );
		add_action( 'woocommerce_after_cart_totals', array( __CLASS__, 'info' ) );
		add_action( 'woocommerce_checkout_after_order_review', array( __CLASS__, 'info' ) );
		add_action( 'woocommerce_after_cart', array( __CLASS__, 'bar' ) );
	}

	/** Icon of the category in place of WooCommerce's grey placeholder. */
	public static function thumbnail( $html, $item ) {
		$product = $item['data'] ?? null;
		if ( ! $product instanceof \WC_Product || $product->get_image_id() ) {
			return $html;
		}
		$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : null;
		if ( $parent && $parent->get_image_id() ) {
			return $html;
		}
		$photo = Card::photo( $parent ?: $product );
		if ( $photo !== '' ) {
			return '<img src="' . esc_url( $photo ) . '" alt="" loading="lazy">';
		}
		$icon = Card::category_icon( $parent ?: $product );

		return $icon !== '' ? '<span class="la-item-icon">' . Icons::get( $icon, 40 ) . '</span>' : $html;
	}

	/** Difference between the regular and the current price of an item, as the cart shows prices. */
	private static function difference( \WC_Product $product, float $quantity = 1 ): float {
		$regular = (float) $product->get_regular_price();
		if ( $regular <= (float) $product->get_price() ) {
			return 0;
		}
		$function = WC()->cart->display_prices_including_tax() ? 'wc_get_price_including_tax' : 'wc_get_price_excluding_tax';

		return (float) $function( $product, array( 'price' => $regular, 'qty' => $quantity ) ) - (float) $function( $product, array( 'qty' => $quantity ) );
	}

	/** Regular price next to the price of one piece. Only on the cart page: other places have less room. */
	public static function price( $html, $item ) {
		$product = $item['data'] ?? null;
		if ( ! is_cart() || ! $product instanceof \WC_Product ) {
			return $html;
		}
		$difference = self::difference( $product );
		if ( $difference <= 0 ) {
			return $html;
		}
		$now = (float) ( WC()->cart->display_prices_including_tax() ? wc_get_price_including_tax( $product ) : wc_get_price_excluding_tax( $product ) );

		return '<del>' . wc_price( $now + $difference ) . '</del> <ins>' . $html . '</ins>';
	}

	public static function head(): void {
		$count = WC()->cart->get_cart_contents_count();
		/* translators: %s: number of pieces in the cart */
		$text = sprintf( _n( '%s item', '%s items', $count, 'loyalaxis' ), number_format_i18n( $count ) );
		echo '<div class="la-cart-head"><h2>' . esc_html__( 'Products', 'loyalaxis' ) . ' <small>' . esc_html( $text ) . '</small></h2><a class="la-more" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Continue shopping', 'loyalaxis' ) . Icons::get( 'chevron', 18 ) . '</a></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	public static function saving(): void {
		$total = 0;
		foreach ( WC()->cart->get_cart() as $item ) {
			if ( $item['data'] instanceof \WC_Product ) {
				$total += self::difference( $item['data'], (float) $item['quantity'] );
			}
		}
		if ( $total > 0 ) {
			echo '<tr class="la-saving"><th>' . esc_html__( 'You save', 'loyalaxis' ) . '</th><td data-title="' . esc_attr__( 'You save', 'loyalaxis' ) . '">' . wc_price( $total ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	public static function info(): void {
		ProductInfo::buttons( WC()->cart->needs_shipping() );
	}

	/** Total and checkout button that stay in view on phones; checkout.js keeps the total current. */
	public static function bar(): void {
		echo '<div class="la-cart-bar" data-la-cart-bar hidden><span><small>' . esc_html__( 'Total', 'loyalaxis' ) . '</small><b>' . wp_kses_post( WC()->cart->get_total() ) . '</b></span><a class="la-btn" href="' . esc_url( wc_get_checkout_url() ) . '">' . esc_html__( 'Checkout', 'loyalaxis' ) . '</a></div>';
	}
}
