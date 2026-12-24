<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Product search over titles, texts, product codes, variations, categories and attributes.
 * Each word may match in a different place: "red shirt" finds a shirt with a red variation.
 */
final class Search {

	const LIMIT = 500;

	public static function boot(): void {
		add_filter( 'posts_search', array( __CLASS__, 'main_query' ), 20, 2 );
	}

	public static function main_query( $sql, \WP_Query $query ) {
		if ( $sql === '' || is_admin() || ! $query->is_main_query() || $query->get( 'post_type' ) !== 'product' || ! Options::get( 'search_sku' ) ) {
			return $sql;
		}
		global $wpdb;
		$ids = self::ids( (string) $query->get( 's' ) );

		return " AND {$wpdb->posts}.ID IN (" . ( $ids ? implode( ',', $ids ) : '0' ) . ') ';
	}

	/** @return int[] Matching product ids, the best matches first. */
	public static function ids( string $phrase ): array {
		$phrase = trim( preg_replace( '/\s+/u', ' ', $phrase ) );
		if ( $phrase === '' ) {
			return array();
		}
		$key = 'la_search_' . md5( mb_strtolower( $phrase ) . \WC_Cache_Helper::get_transient_version( 'product' ) );
		$ids = get_transient( $key );
		if ( is_array( $ids ) ) {
			return $ids;
		}

		$ids   = self::match( $phrase );
		$words = array_slice( array_filter( explode( ' ', $phrase ), static function ( $word ) {
			return mb_strlen( $word ) > 1;
		} ), 0, 4 );
		if ( count( $words ) > 1 ) {
			$all = null;
			foreach ( $words as $word ) {
				$found = self::match( $word );
				$all   = $all === null ? $found : array_intersect( $all, $found );
				if ( ! $all ) {
					break;
				}
			}
			$ids = array_merge( $ids, (array) $all );
		}
		$ids = array_slice( array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) ), 0, self::LIMIT );
		set_transient( $key, $ids, HOUR_IN_SECONDS );

		return $ids;
	}

	private static function match( string $text ): array {
		$ids   = array();
		$store = \WC_Data_Store::load( 'product' );
		foreach ( self::spellings( $text ) as $spelling ) {
			// Returns the parent of every matching variation as well.
			$ids   = array_merge( $ids, $store->search_products( $spelling, '', true, false, self::LIMIT ) );
			$terms = get_terms( array( 'taxonomy' => self::taxonomies(), 'name__like' => $spelling, 'hide_empty' => true, 'number' => 20 ) );
			foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
				$with_children = is_taxonomy_hierarchical( $term->taxonomy ) ? array_merge( array( $term->term_id ), get_term_children( $term->term_id, $term->taxonomy ) ) : array( $term->term_id );
				$ids           = array_merge( $ids, (array) get_objects_in_term( $with_children, $term->taxonomy ) );
			}
		}

		return array_map( 'intval', $ids );
	}

	/** Persian text may be stored with Arabic letters and the other way round. */
	private static function spellings( string $text ): array {
		$persian = strtr( $text, array( 'ي' => 'ی', 'ك' => 'ک' ) );
		$arabic  = strtr( $text, array( 'ی' => 'ي', 'ک' => 'ك' ) );

		return array_unique( array( $text, $persian, $arabic ) );
	}

	private static function taxonomies(): array {
		return array_values( array_filter( array_merge( array( 'product_cat', 'product_tag', 'product_brand' ), wc_get_attribute_taxonomy_names() ), 'taxonomy_exists' ) );
	}

	/** Suggestions while typing. */
	public static function suggestions( string $term ): array {
		$result = array( 'products' => array(), 'terms' => array() );
		$ids    = array_slice( self::ids( $term ), 0, 30 );
		if ( $ids ) {
			foreach ( wc_get_products( array( 'include' => $ids, 'limit' => 6, 'status' => 'publish', 'orderby' => 'include', 'visibility' => 'search' ) ) as $product ) {
				$result['products'][] = array(
					'title' => $product->get_name(),
					'url'   => $product->get_permalink(),
					'image' => (string) wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_gallery_thumbnail' ) ?: Card::photo( $product ),
					'price' => $product->get_price_html(),
					'icon'  => \LoyalAxisTheme\Icons::get( Card::category_icon( $product ) ?: 'tag', 30 ),
					'badge' => Card::sale_badge( $product ),
					'stock' => $product->is_in_stock(),
					'category' => self::category( $product ),
				);
			}
		}
		foreach ( self::spellings( $term ) as $spelling ) {
			$terms = get_terms( array( 'taxonomy' => self::taxonomies(), 'name__like' => $spelling, 'hide_empty' => true, 'number' => 5 ) );
			foreach ( is_wp_error( $terms ) ? array() : $terms as $found ) {
				$result['terms'][ $found->term_id ] = array( 'title' => $found->name, 'url' => self::term_url( $found ), 'type' => get_taxonomy( $found->taxonomy )->labels->singular_name );
			}
		}
		$result['terms'] = array_slice( array_values( $result['terms'] ), 0, 5 );

		return $result;
	}

	/** The deepest category of the product: it says most about what the product is. */
	private static function category( \WC_Product $product ): string {
		$best  = '';
		$depth = -1;
		foreach ( $product->get_category_ids() as $id ) {
			$level = count( get_ancestors( $id, 'product_cat' ) );
			$term  = $level > $depth && $id !== (int) get_option( 'default_product_cat' ) ? get_term( $id, 'product_cat' ) : null;
			if ( $term instanceof \WP_Term ) {
				$best  = $term->name;
				$depth = $level;
			}
		}

		return $best;
	}

	/** An attribute has no page of its own unless the shop enabled one; link to the filtered shop. */
	private static function term_url( \WP_Term $term ): string {
		if ( taxonomy_is_product_attribute( $term->taxonomy ) ) {
			return add_query_arg( 'filter_' . wc_attribute_taxonomy_slug( $term->taxonomy ), rawurlencode( urldecode( $term->slug ) ), wc_get_page_permalink( 'shop' ) );
		}

		return (string) get_term_link( $term );
	}
}
