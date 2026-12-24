<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Parts the theme adds to the product page. */
final class Product {

	/** The first attributes of the product, next to the image. The full table is below, in its tab. */
	public static function specs(): void {
		global $product;
		if ( ! Options::get( 'product_specs' ) || ! $product instanceof \WC_Product ) {
			return;
		}
		$rows = array();
		foreach ( $product->get_attributes() as $attribute ) {
			if ( ! $attribute->get_visible() || $attribute->get_variation() || count( $rows ) === 6 ) {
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
