<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Returns, shipping and support on the product page: a button each, and a window with the text. */
final class ProductInfo {

	public static function boot(): void {
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'show' ), 27 );
	}

	public static function show(): void {
		global $product;
		if ( ! $product instanceof \WC_Product ) {
			return;
		}
		self::buttons( $product->needs_shipping() || $product->is_type( array( 'variable', 'grouped' ) ) );
	}

	/** @param bool $goods Whether there is something to deliver. */
	public static function buttons( bool $goods ): void {
		$items = array(
			'returns'  => array( 'return', __( 'Returns and refunds', 'loyalaxis' ), __( 'Terms and time limit', 'loyalaxis' ), self::text( 'returns' ) ?: self::refund_page() ),
			'shipping' => array( 'truck', __( 'Shipping and delivery', 'loyalaxis' ), __( 'Methods and costs', 'loyalaxis' ), $goods ? self::text( 'shipping' ) . self::methods() : '' ),
			'support'  => array( 'support', __( 'Customer support', 'loyalaxis' ), __( 'Ask before you buy', 'loyalaxis' ), self::text( 'support' ) . self::contact() ),
		);
		$buttons = '';
		$windows = '';
		foreach ( $items as $id => list( $icon, $title, $hint, $content ) ) {
			if ( ! Options::get( 'info_' . $id ) || $content === '' ) {
				continue;
			}
			$own      = (string) Options::get( 'info_' . $id . '_title' );
			$title    = $own !== '' ? $own : $title;
			$buttons .= '<li><button type="button" data-la-open="la-info-' . $id . '" aria-haspopup="dialog"><span>' . Icons::get( $icon, 24 ) . '</span><strong>' . esc_html( $title ) . '</strong><small>' . esc_html( $hint ) . '</small></button></li>';
			$windows .= '<dialog class="la-drawer la-sheet la-info-window" id="la-info-' . $id . '" aria-labelledby="la-info-' . $id . '-title"><div class="la-info-top"><span>' . Icons::get( $icon, 30 ) . '</span><h2 id="la-info-' . $id . '-title">' . esc_html( $title ) . '</h2><button type="button" class="la-act" data-la-close aria-label="' . esc_attr__( 'Close', 'loyalaxis' ) . '">' . Icons::get( 'close' ) . '</button></div><div class="la-dialog-body">' . $content . '</div></dialog>';
		}
		if ( $buttons !== '' ) {
			echo '<ul class="la-info">' . $buttons . '</ul>' . $windows; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	private static function text( string $id ): string {
		$text = trim( (string) Options::get( 'info_' . $id . '_text' ) );

		return $text === '' ? '' : wp_kses_post( make_clickable( wpautop( esc_html( $text ) ) ) );
	}

	private static function refund_page(): string {
		$page = get_post( (int) get_option( 'woocommerce_refund_returns_page_id' ) );

		return $page && $page->post_status === 'publish' ? wp_kses_post( wpautop( strip_shortcodes( excerpt_remove_blocks( $page->post_content ) ?: $page->post_content ) ) ) : '';
	}

	/** Enabled shipping methods by zone, kept until WooCommerce's shipping settings change. */
	private static function methods(): string {
		$key  = 'la_info_shipping_' . md5( determine_locale() . get_woocommerce_currency() . \WC_Cache_Helper::get_transient_version( 'shipping' ) );
		$html = get_transient( $key );
		if ( is_string( $html ) ) {
			return $html;
		}
		$html  = '';
		$zones = array_slice( array_merge( wp_list_pluck( \WC_Shipping_Zones::get_zones(), 'zone_id' ), array( 0 ) ), 0, 20 );
		foreach ( $zones as $zone_id ) {
			$zone = new \WC_Shipping_Zone( $zone_id );
			$rows = '';
			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				$cost  = $method->get_option( 'cost' );
				$price = is_numeric( $cost ) && $cost > 0 ? wc_price( $cost ) : '';
				if ( $method->id === 'free_shipping' ) {
					$price = in_array( $method->requires, array( 'min_amount', 'either', 'both' ), true ) && $method->min_amount > 0
						/* translators: %s: amount of money */
						? sprintf( esc_html__( 'Free from %s', 'loyalaxis' ), wc_price( $method->min_amount ) )
						: esc_html__( 'Free', 'loyalaxis' );
				}
				$rows .= '<li><span>' . Icons::get( $method->id === 'local_pickup' ? 'home' : 'truck', 20 ) . esc_html( wp_strip_all_tags( $method->get_title() ) ) . '</span><b>' . $price . '</b></li>';
			}
			if ( $rows !== '' ) {
				$html .= ( $zone_id ? '<h3>' . esc_html( $zone->get_zone_name() ) . '</h3>' : ( count( $zones ) > 1 ? '<h3>' . esc_html__( 'Other places', 'loyalaxis' ) . '</h3>' : '' ) ) . '<ul class="la-info-list">' . $rows . '</ul>';
			}
		}
		set_transient( $key, $html, DAY_IN_SECONDS );

		return $html;
	}

	private static function contact(): string {
		$phones = array_unique( array_filter( array( (string) Options::get( 'header_phone' ), (string) Options::get( 'footer_phone' ) ) ) );
		$email  = (string) Options::get( 'footer_email' );
		$rows   = '';
		foreach ( $phones as $phone ) {
			$rows .= '<li><a href="' . esc_url( 'tel:' . Elements::tel( $phone ) ) . '">' . Icons::get( 'phone', 20 ) . '<bdi>' . esc_html( $phone ) . '</bdi></a></li>';
		}
		if ( is_email( $email ) ) {
			$rows .= '<li><a href="' . esc_url( 'mailto:' . $email ) . '">' . Icons::get( 'mail', 20 ) . '<bdi>' . esc_html( $email ) . '</bdi></a></li>';
		}
		foreach ( array( 'whatsapp' => __( 'WhatsApp', 'loyalaxis' ), 'telegram' => __( 'Telegram', 'loyalaxis' ) ) as $network => $label ) {
			$url = (string) Options::get( 'social_' . $network );
			if ( $url !== '' ) {
				$rows .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . Icons::get( $network, 20 ) . esc_html( $label ) . '</a></li>';
			}
		}

		$address = trim( (string) Options::get( 'footer_address' ) );
		if ( $address !== '' ) {
			$rows .= '<li><span>' . Icons::get( 'pin', 20 ) . esc_html( $address ) . '</span></li>';
		}

		return $rows === '' ? '' : '<ul class="la-info-list is-links">' . $rows . '</ul>';
	}
}
