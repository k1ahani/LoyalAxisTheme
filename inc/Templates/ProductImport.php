<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Sections\Categories;

defined( 'ABSPATH' ) || exit;

/** Product categories and sample products of a website template. Importer calls it and can undo it. */
final class ProductImport {

	/** @return array<string,int> Category slug => id. */
	public static function categories( array $list, array &$created, int $parent = 0 ): array {
		$ids = array();
		foreach ( $list as $order => $category ) {
			$found = get_terms( array( 'taxonomy' => 'product_cat', 'name' => $category['name'], 'parent' => $parent, 'hide_empty' => false, 'number' => 1 ) );
			if ( $found && ! is_wp_error( $found ) ) {
				$term_id = $found[0]->term_id;
			} else {
				$term = wp_insert_term( $category['name'], 'product_cat', array( 'parent' => $parent, 'description' => $category['description'] ?? '' ) );
				if ( is_wp_error( $term ) ) {
					continue;
				}
				$term_id            = $term['term_id'];
				$created['terms'][] = $term_id;
				update_term_meta( $term_id, 'order', $order );
			}
			if ( ! empty( $category['icon'] ) && ! get_term_meta( $term_id, '_loyalaxis_icon', true ) ) {
				update_term_meta( $term_id, '_loyalaxis_icon', sanitize_key( $category['icon'] ) );
			}
			if ( ! empty( $category['photo'] ) && ! get_term_meta( $term_id, Categories::PHOTO, true ) ) {
				update_term_meta( $term_id, Categories::PHOTO, sanitize_text_field( $category['photo'] ) );
			}
			$ids[ $category['slug'] ?? $category['name'] ] = $term_id;
			$ids += self::categories( $category['children'] ?? array(), $created, $term_id );
		}

		return $ids;
	}

	/**
	 * Sample products, with variations where the template describes options.
	 *
	 * @return array<string,int> Category slug => id.
	 */
	public static function products( array $template, string $id, array &$created ): array {
		// The attribute filters read this table; WooCommerce would otherwise fill it later, in the background.
		add_filter( 'pre_option_woocommerce_attribute_lookup_direct_updates', static function () {
			return 'yes';
		} );
		$categories = self::categories( $template['categories'], $created );
		foreach ( $template['products'] as $item ) {
			$existing = get_posts( array( 'post_type' => 'product', 'title' => $item['name'], 'post_status' => array( 'publish', 'draft', 'private' ), 'fields' => 'ids', 'numberposts' => 1 ) );
			if ( $existing ) {
				continue;
			}
			$product = Samples::product( $item );
			$product->set_category_ids( array_filter( array( $categories[ $item['category'] ] ?? 0 ) ) );
			if ( empty( $item['options'] ) ) {
				Importer::mark( $product->save(), $id, $created );
				continue;
			}
			$attribute = self::attribute( $item['options']['slug'], $item['options']['name'], $created );
			$slugs     = array();
			$term_ids  = array();
			foreach ( $item['options']['values'] as $order => $value ) {
				$term = get_term_by( 'name', $value['name'], $attribute->get_name() );
				$term = $term ?: get_term( wp_insert_term( $value['name'], $attribute->get_name() )['term_id'] ?? 0, $attribute->get_name() );
				if ( get_term_meta( $term->term_id, 'order', true ) === '' ) {
					update_term_meta( $term->term_id, 'order', $order );
				}
				$term_ids[]              = $term->term_id;
				$slugs[ $value['name'] ] = $term->slug;
			}
			$attribute->set_options( $term_ids );
			$attribute->set_visible( true );
			$attribute->set_variation( true );
			$product->set_attributes( array( $attribute ) );
			$product_id = $product->save();
			foreach ( $item['options']['values'] as $value ) {
				$variation = new \WC_Product_Variation();
				$variation->set_parent_id( $product_id );
				$variation->set_attributes( array( $attribute->get_name() => $slugs[ $value['name'] ] ) );
				$variation->set_regular_price( Samples::price( $value, 'price' ) );
				$variation->set_sale_price( Samples::price( $value, 'sale' ) );
				$variation->save();
			}
			\WC_Product_Variable::sync( $product_id );
			Importer::mark( $product_id, $id, $created );
		}

		return $categories;
	}

	/** A shared attribute, so the product filters can use it. */
	private static function attribute( string $slug, string $label, array &$created ): \WC_Product_Attribute {
		$name         = wc_attribute_taxonomy_name( $slug );
		$attribute_id = wc_attribute_taxonomy_id_by_name( $slug );
		if ( ! $attribute_id ) {
			$attribute_id = (int) wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'order_by' => 'menu_order' ) );
			$created['attributes'][] = $attribute_id;
		}
		if ( ! taxonomy_exists( $name ) ) {
			// WooCommerce registers a new attribute on the next request; its terms are needed now.
			register_taxonomy( $name, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		}
		$attribute = new \WC_Product_Attribute();
		$attribute->set_id( $attribute_id );
		$attribute->set_name( $name );

		return $attribute;
	}
}
