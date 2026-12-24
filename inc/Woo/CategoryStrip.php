<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Row of categories above the product list: the subcategories of the current category, or its
 * neighbours when it has none. A category with subcategories opens them on hover and focus.
 */
final class CategoryStrip {

	public static function render(): void {
		if ( ! Options::get( 'shop_strip' ) || is_search() ) {
			return;
		}
		$current = is_product_category() ? get_queried_object() : null;
		$parent  = $current ? (int) $current->term_id : 0;
		$terms   = self::children( $parent );
		if ( ! $terms && $current ) {
			$parent = (int) $current->parent;
			$terms  = self::children( $parent );
		}
		if ( count( $terms ) < 2 && ! $current ) {
			return;
		}

		$top = $parent ? get_term( $parent, 'product_cat' ) : null;
		echo '<nav class="la-strip" data-la-strip aria-label="' . esc_attr__( 'Product categories', 'loyalaxis' ) . '"><ul class="la-strip-row" tabindex="-1">';
		if ( $top instanceof \WP_Term ) {
			$up = $top->parent ? get_term( $top->parent, 'product_cat' ) : null;
			self::item( $up instanceof \WP_Term ? $up->name : __( 'All products', 'loyalaxis' ), $up instanceof \WP_Term ? (string) get_term_link( $up ) : wc_get_page_permalink( 'shop' ), false, 'up' );
			/* translators: %s: name of a category */
			self::item( sprintf( __( 'All of %s', 'loyalaxis' ), $top->name ), (string) get_term_link( $top ), $current && $current->term_id === $top->term_id );
		} else {
			self::item( __( 'All products', 'loyalaxis' ), wc_get_page_permalink( 'shop' ), ! $current );
		}
		$menus = '';
		foreach ( $terms as $term ) {
			$children = self::children( (int) $term->term_id );
			self::item( $term->name, (string) get_term_link( $term ), $current && $current->term_id === $term->term_id, '', $term, $children ? 'la-strip-' . $term->term_id : '' );
			if ( $children ) {
				$menus .= '<ul class="la-strip-menu" id="la-strip-' . $term->term_id . '" hidden>';
				foreach ( $children as $child ) {
					$menus .= '<li><a href="' . esc_url( get_term_link( $child ) ) . '" data-la-filter>' . esc_html( $child->name ) . '<small>' . esc_html( number_format_i18n( $child->count ) ) . '</small></a></li>';
				}
				$menus .= '</ul>';
			}
		}
		echo '</ul>' . $menus . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	private static function item( string $label, string $url, bool $on, string $kind = '', ?\WP_Term $term = null, string $menu = '' ): void {
		$media = $kind === 'up' ? Icons::get( 'chevron', 16 ) : '';
		if ( $term ) {
			$image = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
			$icon  = (string) get_term_meta( $term->term_id, '_loyalaxis_icon', true );
			$media = $image ? wp_get_attachment_image( $image, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) : ( $icon !== '' ? Icons::get( $icon, 20 ) : '' );
		}
		echo '<li' . ( $kind !== '' ? ' class="is-' . esc_attr( $kind ) . '"' : '' ) . '><a href="' . esc_url( $url ) . '" data-la-filter' . ( $on ? ' aria-current="page"' : '' ) . ( $menu !== '' ? ' data-la-strip-menu="' . esc_attr( $menu ) . '" aria-haspopup="true"' : '' ) . '>' . $media . esc_html( $label ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}

	/** Subcategories that have products, in the order set in WooCommerce. */
	private static function children( int $parent ): array {
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => true, 'orderby' => 'menu_order', 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );

		return is_wp_error( $terms ) ? array() : $terms;
	}
}
