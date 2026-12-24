<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Sections\Categories;

defined( 'ABSPATH' ) || exit;

/** Sample products of a website template: saved by the importer, or only shown in a preview. */
final class Samples {

	/** Templates give each price in toman and, for other currencies, as a plain amount. */
	public static function price( array $row, string $key ): string {
		if ( empty( $row[ $key ] ) ) {
			return '';
		}
		$unit = array( 'IRR' => 10, 'IRT' => 1, 'IRHR' => 0.01, 'IRHT' => 0.001 )[ get_woocommerce_currency() ] ?? 0;

		return (string) ( $unit ? $row[ $key ][0] * $unit : $row[ $key ][1] );
	}

	/** An unsaved product. Variations of a product with options are left to the caller. */
	public static function product( array $item ): \WC_Product {
		$options = ! empty( $item['options'] );
		$product = $options ? new \WC_Product_Variable() : new \WC_Product_Simple();
		$product->set_name( $item['name'] );
		$product->set_status( 'publish' );
		$product->set_short_description( $item['text'] ?? '' );
		$product->set_featured( ! empty( $item['featured'] ) );
		if ( ! empty( $item['photo'] ) ) {
			$product->update_meta_data( Categories::PHOTO, $item['photo'] );
		}
		if ( ! $options && ! empty( $item['virtual'] ) ) {
			$product->set_virtual( true );
			$product->set_sold_individually( true );
		}
		if ( ! $options ) {
			$product->set_regular_price( self::price( $item, 'price' ) );
			$product->set_sale_price( self::price( $item, 'sale' ) );
			$product->set_price( self::price( $item, empty( $item['sale'] ) ? 'price' : 'sale' ) );
		}

		return $product;
	}

	/** @return \WC_Product[] Samples a products section would show after the template is applied. */
	public static function for_section( array $template, array $s ): array {
		$icons   = array();
		$parents = array();
		foreach ( $template['categories'] as $category ) {
			$icons[ $category['slug'] ] = $category['icon'] ?? '';
			foreach ( $category['children'] ?? array() as $child ) {
				$icons[ $child['slug'] ]   = $child['icon'] ?? $category['icon'] ?? '';
				$parents[ $child['slug'] ] = $category['slug'];
			}
		}
		$list = array();
		foreach ( $template['products'] as $item ) {
			$in = array( $item['category'], $parents[ $item['category'] ] ?? '' );
			if ( ( $s['ids'] && ! array_intersect( $in, (array) $s['ids'] ) ) || ( $s['source'] === 'sale' && empty( $item['sale'] ) && empty( $item['options']['values'][0]['sale'] ) ) || ( $s['source'] === 'featured' && empty( $item['featured'] ) ) ) {
				continue;
			}
			// A product with options is shown with its first one.
			$product = self::product( empty( $item['options'] ) ? $item : array_merge( $item, $item['options']['values'][0], array( 'name' => $item['name'], 'options' => array() ) ) );
			$product->update_meta_data( '_loyalaxis_icon', $icons[ $item['category'] ] ?? 'tag' );
			$product->update_meta_data( '_loyalaxis_in', implode( ' ', array_filter( $in ) ) );
			$list[] = $product;
		}

		return array_slice( $list, 0, (int) $s['count'] );
	}
}
