<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Edition;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Sections\Categories;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Product card. One markup for every design; the body class decides how it looks. */
final class Card {

	/** Cards printed so far: the images of the first row are not lazy loaded. */
	private static $count = 0;

	public static function render( \WC_Product $product ): void {
		self::$count++;
		$url  = apply_filters( 'woocommerce_loop_product_link', $product->get_permalink(), $product );
		$name = $product->get_name();

		do_action( 'woocommerce_before_shop_loop_item' );
		echo '<div class="la-card"><a class="la-card-media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">';
		do_action( 'woocommerce_before_shop_loop_item_title' );
		echo self::image( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</a><div class="la-card-badges">' . self::sale_badge( $product ) . self::stock_badge( $product ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="la-card-buy">' . self::buy( $product ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="la-card-body">';
		do_action( 'woocommerce_shop_loop_item_title' );
		echo '<h3 class="la-card-title"><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></h3>';
		if ( Options::get( 'card_rating' ) && $product->get_rating_count() > 0 ) {
			/* translators: %s: average rating, 1 to 5 */
			echo '<span class="la-rating" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'loyalaxis' ), $product->get_average_rating() ) ) . '">' . Icons::get( 'star', 14 ) . esc_html( number_format_i18n( (float) $product->get_average_rating(), 1 ) ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo Course::card( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
		do_action( 'woocommerce_after_shop_loop_item_title' );
		echo self::options( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div class="la-price">' . self::price( $product ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( Edition::full() ) {
			echo Installments::card( $product ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		do_action( 'woocommerce_after_shop_loop_item' );
		echo '</div></div>';
	}

	/** The choices of the first option, as buttons that open the option chooser with that choice made. */
	private static function options( \WC_Product $product ): string {
		if ( ! Options::get( 'card_options' ) || ! $product->is_type( 'variable' ) || ! $product->is_in_stock() ) {
			return '';
		}
		foreach ( $product->get_attributes() as $attribute ) {
			if ( ! $attribute->get_variation() ) {
				continue;
			}
			$choices = array();
			if ( $attribute->is_taxonomy() ) {
				foreach ( (array) $attribute->get_terms() as $term ) {
					$choices[ $term->slug ] = $term->name;
				}
			} else {
				$choices = array_combine( $attribute->get_options(), $attribute->get_options() );
			}
			$html = '';
			foreach ( array_slice( $choices, 0, 4, true ) as $value => $label ) {
				$html .= '<button type="button" data-la-choose="' . $product->get_id() . '" data-la-value="' . esc_attr( $value ) . '">' . esc_html( $label ) . '</button>';
			}
			$more = count( $choices ) - 4;

			return '<div class="la-card-options" role="group" aria-label="' . esc_attr( wc_attribute_label( $attribute->get_name(), $product ) ) . '">' . $html . ( $more > 0 ? '<span>+' . esc_html( number_format_i18n( $more ) ) . '</span>' : '' ) . '</div>';
		}

		return '';
	}

	/** A variable product shows its lowest price: a full range does not fit on a card. */
	private static function price( \WC_Product $product ): string {
		if ( $product->is_type( 'variable' ) ) {
			$min = (float) $product->get_variation_price( 'min', true );
			if ( $min > 0 && $min < (float) $product->get_variation_price( 'max', true ) ) {
				/* translators: %s: lowest price */
				return apply_filters( 'loyalaxis_card_from_price', sprintf( __( 'From %s', 'loyalaxis' ), wc_price( $min ) . $product->get_price_suffix() ), $product );
			}
		}

		return $product->get_price_html();
	}

	private static function image( \WC_Product $product ): string {
		if ( ! $product->get_image_id() ) {
			$photo = self::photo( $product );
			if ( $photo !== '' ) {
				return '<img class="la-card-photo" src="' . esc_url( $photo ) . '" alt="" loading="lazy" decoding="async">';
			}
			$icon = self::category_icon( $product );
			if ( $icon !== '' ) {
				return '<span class="la-card-noimage">' . Icons::get( $icon, 64 ) . '</span>';
			}
		}

		return $product->get_image( 'woocommerce_thumbnail', self::$count <= (int) Options::get( 'shop_columns_m' ) * 2 ? array( 'loading' => 'eager' ) : array( 'loading' => 'lazy' ) );
	}

	/** Address of the photo a website template brings for a sample product; the product's own image wins. */
	public static function photo( \WC_Product $product ): string {
		$photo = (string) $product->get_meta( Categories::PHOTO );

		return preg_match( '/^[a-z0-9-]+\/[a-z0-9-]+\.webp$/', $photo ) ? LOYALAXIS_URI . '/website-templates/' . $photo : '';
	}

	/** Icon a website template gave to the product's category, for products without a photo. */
	public static function category_icon( \WC_Product $product ): string {
		if ( ! $product->get_id() ) {
			return (string) $product->get_meta( '_loyalaxis_icon' );
		}
		foreach ( $product->get_category_ids() as $id ) {
			foreach ( array_merge( array( $id ), get_ancestors( $id, 'product_cat' ) ) as $term_id ) {
				$icon = (string) get_term_meta( $term_id, '_loyalaxis_icon', true );
				if ( $icon !== '' ) {
					return $icon;
				}
			}
		}

		return '';
	}

	/** Discount as a percentage; for a variable product, the highest of its variations. */
	public static function sale_badge( \WC_Product $product ): string {
		if ( ! $product->is_on_sale() ) {
			return '';
		}
		$percent = 0;
		if ( $product->is_type( 'variable' ) ) {
			$prices = $product->get_variation_prices();
			foreach ( $prices['regular_price'] as $id => $regular ) {
				if ( $regular > 0 ) {
					$percent = max( $percent, ( $regular - $prices['price'][ $id ] ) / $regular * 100 );
				}
			}
		} elseif ( (float) $product->get_regular_price() > 0 ) {
			$percent = ( $product->get_regular_price() - (float) $product->get_price() ) / $product->get_regular_price() * 100;
		}
		$percent = (int) round( $percent );
		/* translators: %s: discount in percent */
		$label = $percent > 0 ? sprintf( __( '%s%%', 'loyalaxis' ), number_format_i18n( $percent ) ) : __( 'Sale', 'loyalaxis' );

		return '<span class="la-badge onsale">' . esc_html( $label ) . '</span>';
	}

	private static function stock_badge( \WC_Product $product ): string {
		if ( ! $product->is_in_stock() ) {
			return '<span class="la-badge is-muted">' . esc_html__( 'Out of stock', 'loyalaxis' ) . '</span>';
		}
		if ( Options::get( 'card_low_stock' ) && $product->managing_stock() ) {
			$left = (int) $product->get_stock_quantity();
			if ( $left > 0 && $left <= (int) wc_get_low_stock_amount( $product ) ) {
				/* translators: %s: number of items */
				return '<span class="la-badge is-low">' . esc_html( sprintf( _n( '%s left', '%s left', $left, 'loyalaxis' ), number_format_i18n( $left ) ) ) . '</span>';
			}
		}

		return '';
	}

	/**
	 * Add button. It is a link that works without JavaScript; cart.js turns it into a quantity
	 * stepper, or opens the options of a variable product.
	 */
	public static function buy( \WC_Product $product ): string {
		if ( ! $product->is_purchasable() && ! $product->is_type( array( 'external', 'grouped' ) ) || ! $product->is_in_stock() ) {
			return '';
		}
		$data = '';
		if ( $product->is_type( 'simple' ) ) {
			$data = ' data-la-add="' . $product->get_id() . '"';
		} elseif ( $product->is_type( 'variable' ) ) {
			$data = ' data-la-choose="' . $product->get_id() . '"';
		}

		return '<a class="la-add" href="' . esc_url( $product->add_to_cart_url() ) . '" rel="nofollow"' . $data . ' aria-label="' . esc_attr( $product->add_to_cart_description() ) . '">' . Icons::get( 'plus', 22 ) . '<span>' . esc_html( $product->add_to_cart_text() ) . '</span></a>';
	}
}
