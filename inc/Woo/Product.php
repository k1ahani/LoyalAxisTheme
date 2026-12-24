<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Parts of the product page: price box, option buttons, specifications and gallery. */
final class Product {

	/** Term meta with the color of an attribute value. */
	const COLOR = '_loyalaxis_color';

	/** Names of colors a value may have in the shop, without a color of its own. */
	const COLORS = array(
		'#111111' => 'black|مشکی|سیاه|أسود|اسود',
		'#ffffff' => 'white|سفید|أبيض|ابيض',
		'#8a8f98' => 'gray|grey|خاکستری|طوسی|رمادي',
		'#c0c4ca' => 'silver|نقره ای|فضي',
		'#d33a2c' => 'red|قرمز|أحمر|احمر',
		'#7a1f2b' => 'burgundy|maroon|زرشکی|عنابي',
		'#f08a24' => 'orange|نارنجی|برتقالي',
		'#f4c430' => 'yellow|زرد|أصفر|اصفر',
		'#c9a227' => 'gold|طلایی|ذهبي',
		'#2f9e58' => 'green|سبز|أخضر|اخضر',
		'#2563eb' => 'blue|آبی|أزرق|ازرق',
		'#1e2a55' => 'navy|سرمه ای|كحلي',
		'#22b8b0' => 'turquoise|teal|فیروزه ای|فيروزي',
		'#7c3aed' => 'purple|violet|بنفش|بنفسجي',
		'#ec6a9c' => 'pink|صورتی|وردي',
		'#7b4b2a' => 'brown|قهوه ای|بني',
		'#e6d8bd' => 'beige|cream|کرم|بژ|بيج',
	);

	public static function boot(): void {
		add_filter( 'woocommerce_available_variation', array( __CLASS__, 'variation' ), 10, 3 );
		add_filter( 'woocommerce_dropdown_variation_attribute_options_html', array( __CLASS__, 'option_colors' ), 20, 2 );
		add_filter( 'woocommerce_single_product_image_thumbnail_html', array( __CLASS__, 'no_photo' ), 20, 2 );
		add_filter( 'woocommerce_product_loop_start', array( __CLASS__, 'related_row' ) );
		add_filter( 'woocommerce_related_products', array( __CLASS__, 'fill_related' ), 10, 3 );
		add_action( 'init', array( __CLASS__, 'color_fields' ), 20 );
	}

	/** Category or brand above the title. */
	public static function eyebrow(): void {
		global $product;
		if ( ! $product instanceof \WC_Product ) {
			return;
		}
		$terms = taxonomy_exists( 'product_brand' ) ? get_the_terms( $product->get_id(), 'product_brand' ) : false;
		$terms = $terms && ! is_wp_error( $terms ) ? $terms : get_the_terms( $product->get_id(), 'product_cat' );
		$term  = $terms && ! is_wp_error( $terms ) ? end( $terms ) : null;
		if ( $term && $term->term_id !== (int) get_option( 'default_product_cat' ) ) {
			echo '<a class="la-eyebrow" href="' . esc_url( (string) get_term_link( $term ) ) . '">' . Icons::get( 'tag', 16 ) . esc_html( $term->name ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	/** Price, discount and availability at the top of the purchase box. */
	public static function price_box(): void {
		global $product;
		if ( ! $product instanceof \WC_Product ) {
			return;
		}
		echo '<div class="la-pricebox">' . self::price( $product ) . self::stock( $product ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** Price as WooCommerce prints it, with the discount beside the old price and the amount saved below. */
	private static function price( \WC_Product $product ): string {
		$html = $product->get_price_html();
		if ( $html === '' ) {
			return '<div class="la-price-now" data-la-price></div>';
		}
		$regular = $product->is_type( 'variable' ) ? 0 : (float) wc_get_price_to_display( $product, array( 'price' => $product->get_regular_price() ) );
		$saved   = '';
		if ( $product->is_on_sale() ) {
			$badge = Card::sale_badge( $product );
			$html  = strpos( $html, '</del>' ) !== false ? preg_replace( '/<\/del>/', '</del>' . $badge, $html, 1 ) : $html . $badge;
			$less  = $regular - (float) wc_get_price_to_display( $product );
			if ( $regular > 0 && $less > 0 ) {
				/* translators: %s: amount of money */
				$saved = '<p class="la-saved">' . sprintf( esc_html__( 'You save %s', 'loyalaxis' ), wc_price( $less ) ) . '</p>';
			}
		}

		return '<div class="la-price-now" data-la-price><span class="la-price-label">' . esc_html__( 'Price', 'loyalaxis' ) . '</span><p class="' . esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) ) . '">' . $html . '</p>' . $saved . '</div>';
	}

	private static function stock( \WC_Product $product ): string {
		$in    = $product->is_in_stock();
		$text  = wp_strip_all_tags( (string) ( $product->get_availability()['availability'] ?? '' ) );
		$text  = $text !== '' ? $text : ( $in ? __( 'In stock', 'loyalaxis' ) : __( 'Out of stock', 'loyalaxis' ) );
		$class = ! $in ? 'is-out' : ( $product->is_on_backorder( 1 ) ? 'is-late' : '' );

		return '<span class="la-stock ' . $class . '" data-la-stock>' . esc_html( $text ) . '</span>';
	}

	/** Price and availability of a variation in the design of the price box. */
	public static function variation( $data, $parent, $variation ) {
		if ( is_array( $data ) && $variation instanceof \WC_Product ) {
			$data['la_price'] = self::price( $variation );
			$data['la_stock'] = self::stock( $variation );
		}

		return $data;
	}

	/** Colors and variation photos for the option buttons, on the list they replace. */
	public static function option_colors( $html, $args ) {
		$product = $args['product'] ?? null;
		$name    = (string) ( $args['attribute'] ?? '' );
		if ( ! $product instanceof \WC_Product || $name === '' ) {
			return $html;
		}
		$is_color = (bool) preg_match( '/colou?r|رنگ|لون/iu', wc_attribute_label( $name, $product ) . ' ' . $name );
		$colors   = array();
		foreach ( (array) ( $args['options'] ?? array() ) as $option ) {
			$term  = taxonomy_exists( $name ) ? get_term_by( 'slug', $option, $name ) : null;
			$color = $term ? sanitize_hex_color( (string) get_term_meta( $term->term_id, self::COLOR, true ) ) : '';
			$color = $color ?: ( $is_color ? self::named_color( $term ? $term->name : (string) $option ) : '' );
			if ( $color ) {
				$colors[ $option ] = $color;
			}
		}

		return $colors ? '<span hidden data-la-colors="' . esc_attr( wp_json_encode( $colors ) ) . '"></span>' . $html : $html;
	}

	private static function named_color( string $name ): string {
		$name = trim( str_replace( array( "\u{200c}", 'ي', 'ك' ), array( ' ', 'ی', 'ک' ), mb_strtolower( $name ) ) );
		foreach ( self::COLORS as $hex => $names ) {
			if ( in_array( $name, explode( '|', str_replace( array( 'ي', 'ك' ), array( 'ی', 'ک' ), $names ) ), true ) ) {
				return $hex;
			}
		}

		return '';
	}

	/** A color for each attribute value, on the screens where WooCommerce edits them. */
	public static function color_fields(): void {
		if ( ! is_admin() ) {
			return;
		}
		$field = static function ( string $value ) {
			return '<input type="text" name="la_color" id="la_color" value="' . esc_attr( $value ) . '" placeholder="#d33a2c" pattern="#[0-9A-Fa-f]{6}" dir="ltr" style="width:8em">';
		};
		$label = __( 'Color of the option button', 'loyalaxis' );
		$hint  = __( 'A code such as #d33a2c. Leave it empty for a text button.', 'loyalaxis' );
		$save  = static function ( $term_id ) {
			if ( ! isset( $_POST['la_color'] ) || ! current_user_can( 'edit_term', $term_id ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- WordPress checked it before saving the term.
				return;
			}
			$color = sanitize_hex_color( sanitize_text_field( wp_unslash( $_POST['la_color'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$color ? update_term_meta( $term_id, self::COLOR, $color ) : delete_term_meta( $term_id, self::COLOR );
		};
		foreach ( wc_get_attribute_taxonomy_names() as $taxonomy ) {
			add_action( $taxonomy . '_add_form_fields', static function () use ( $field, $label, $hint ) {
				echo '<div class="form-field"><label for="la_color">' . esc_html( $label ) . '</label>' . $field( '' ) . '<p>' . esc_html( $hint ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			} );
			add_action( $taxonomy . '_edit_form_fields', static function ( $term ) use ( $field, $label, $hint ) {
				echo '<tr class="form-field"><th scope="row"><label for="la_color">' . esc_html( $label ) . '</label></th><td>' . $field( (string) get_term_meta( $term->term_id, self::COLOR, true ) ) . '<p class="description">' . esc_html( $hint ) . '</p></td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput
			} );
			add_action( 'created_' . $taxonomy, $save );
			add_action( 'edited_' . $taxonomy, $save );
		}
	}

	/** The icon of the category instead of WooCommerce's gray placeholder. */
	public static function no_photo( $html, $image_id ) {
		global $product;
		if ( $image_id || ! $product instanceof \WC_Product ) {
			return $html;
		}
		// WooCommerce puts the photo of the chosen variation into its placeholder.
		foreach ( $product->is_type( 'variable' ) ? $product->get_visible_children() : array() as $id ) {
			if ( get_post_thumbnail_id( $id ) ) {
				return $html;
			}
		}
		$photo = Card::photo( $product );
		if ( $photo !== '' ) {
			return '<div class="la-nophoto"><img src="' . esc_url( $photo ) . '" alt=""></div>';
		}
		$icon = Card::category_icon( $product );

		return $icon === '' ? $html : '<div class="la-nophoto"><span class="la-card-noimage">' . Icons::get( $icon, 120 ) . '</span></div>';
	}

	/** A small category has few related products, so the parent category fills the row. */
	public static function fill_related( $ids, $product_id, $args ) {
		$ids  = (array) $ids;
		$need = min( 24, (int) ( $args['limit'] ?? 4 ) );
		if ( count( $ids ) >= $need ) {
			return $ids;
		}
		$roots = array();
		foreach ( wc_get_product_term_ids( $product_id, 'product_cat' ) as $id ) {
			$above   = get_ancestors( $id, 'product_cat' );
			$roots[] = $above ? end( $above ) : $id;
		}
		$more = $roots ? wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'product_category_id' => array_unique( $roots ), 'exclude' => array_merge( array( $product_id ), $ids, (array) ( $args['excluded_ids'] ?? array() ) ), 'limit' => $need - count( $ids ), 'return' => 'ids' ) ) : array();

		return array_merge( $ids, $more );
	}

	/** Related products and upsells are one row to scroll. */
	public static function related_row( $html ) {
		return in_array( wc_get_loop_prop( 'name' ), array( 'related', 'up-sells' ), true ) ? '<ul class="products la-rail">' : $html;
	}

	/** The first attributes of the product, next to the image. The full table is below. */
	public static function specs(): void {
		global $product;
		if ( ! Options::get( 'product_specs' ) || ! $product instanceof \WC_Product ) {
			return;
		}
		$rows = array();
		foreach ( $product->get_attributes() as $attribute ) {
			if ( ! $attribute instanceof \WC_Product_Attribute || ! $attribute->get_visible() || $attribute->get_variation() || count( $rows ) === 6 ) {
				continue;
			}
			$values = $attribute->is_taxonomy() ? wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) ) : $attribute->get_options();
			$rows[] = array( wc_attribute_label( $attribute->get_name(), $product ), implode( '، ', $values ) );
		}
		if ( ! $rows ) {
			return;
		}
		echo '<div class="la-specs"><h2>' . esc_html__( 'Specifications', 'loyalaxis' ) . '</h2><dl>';
		foreach ( $rows as list( $label, $value ) ) {
			echo '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( is_rtl() ? $value : str_replace( '،', ',', $value ) ) . '</dd></div>';
		}
		echo '</dl></div>';
	}
}
