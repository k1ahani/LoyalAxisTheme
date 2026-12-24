<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Dates;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** "Price and stock last updated on …" on the product page, and the time it shows. */
final class Updated {

	const META = '_loyalaxis_price_stock_time';

	/** Product fields whose change counts. Other edits of the product do not. */
	const KEYS = array( '_price', '_regular_price', '_sale_price', '_stock', '_stock_status' );

	private static $changed = array();

	public static function boot(): void {
		foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $hook ) {
			add_action( $hook, array( __CLASS__, 'meta' ), 10, 3 );
		}
		// An order reduces the stock without the meta functions.
		add_action( 'woocommerce_product_set_stock', array( __CLASS__, 'stock' ) );
		add_action( 'woocommerce_variation_set_stock', array( __CLASS__, 'stock' ) );
		add_action( 'shutdown', array( __CLASS__, 'store' ), 5 );
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'show' ), 28 );
	}

	public static function meta( $meta_id, $post_id, $key ): void {
		if ( in_array( $key, self::KEYS, true ) ) {
			self::$changed[ (int) $post_id ] = true;
		}
	}

	public static function stock( $product ): void {
		self::$changed[ $product->get_id() ] = true;
	}

	/** Once per request, on the product itself also when a variation changed. */
	public static function store(): void {
		$ids = array();
		foreach ( array_keys( self::$changed ) as $id ) {
			$type = get_post_type( $id );
			if ( $type === 'product' || $type === 'product_variation' ) {
				$ids[ $type === 'product' ? $id : (int) wp_get_post_parent_id( $id ) ] = true;
			}
		}
		self::$changed = array();
		foreach ( array_filter( array_keys( $ids ) ) as $id ) {
			update_post_meta( $id, self::META, time() );
		}
	}

	public static function show(): void {
		global $product;
		if ( ! Options::get( 'product_updated' ) || ! $product instanceof \WC_Product ) {
			return;
		}
		$time = (int) $product->get_meta( self::META );
		if ( ! $time && $product->get_date_modified() ) {
			$time = $product->get_date_modified()->getTimestamp();
		}
		if ( ! $time ) {
			return;
		}
		/* translators: %s: date */
		$text = sprintf( esc_html__( 'Price and stock last updated on %s.', 'loyalaxis' ), '<time datetime="' . esc_attr( gmdate( 'c', $time ) ) . '">' . esc_html( Dates::format( $time ) ) . '</time>' );
		echo '<p class="la-updated">' . \LoyalAxisTheme\Icons::get( 'clock', 18 ) . '<span>' . $text . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
