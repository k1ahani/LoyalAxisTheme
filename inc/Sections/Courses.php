<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Woo\Card;
use LoyalAxisTheme\Woo\Course;

defined( 'ABSPATH' ) || exit;

/** Course cards with a button for each category that filters them in place. */
final class Courses extends Section {

	public function id(): string {
		return 'courses';
	}

	public function title(): string {
		return __( 'Courses by category', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-gallery-grid';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'ids'    => array( 'categories', __( 'Categories', 'loyalaxis' ), array() ),
			'source' => Products::source_field(),
			'count'  => array( 'number', __( 'Number of courses', 'loyalaxis' ), 12 ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	/** Name, icon and address of categories: ids of the shop, or slugs while a template is previewed. */
	public static function categories( array $ids ): array {
		$list     = array();
		$template = Preview::template();
		if ( $template ) {
			foreach ( $template['categories'] ?? array() as $category ) {
				if ( in_array( $category['slug'], $ids, true ) ) {
					$list[] = array( 'key' => $category['slug'], 'name' => $category['name'], 'icon' => $category['icon'] ?? 'tag', 'url' => '#' );
				}
			}

			return $list;
		}
		$ids   = array_filter( array_map( 'intval', $ids ) );
		$terms = $ids ? get_terms( array( 'taxonomy' => 'product_cat', 'include' => $ids, 'orderby' => 'include', 'hide_empty' => false ) ) : array();
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			$list[] = array( 'key' => (string) $term->term_id, 'name' => $term->name, 'icon' => (string) get_term_meta( $term->term_id, '_loyalaxis_icon', true ) ?: 'tag', 'url' => (string) get_term_link( $term ) );
		}

		return $list;
	}

	/** @return array{0:\WC_Product,1:array}|null The first matching product that has a course in the LMS, with its courses. */
	public static function with_lessons( array $s ): ?array {
		foreach ( Products::find( $s + array( 'count' => 12 ) ) as $product ) {
			$courses = Course::of( $product );
			if ( $courses ) {
				return array( $product, $courses );
			}
		}

		return null;
	}

	/** Keys of the chosen categories a product is in, also through a subcategory. */
	private static function keys( \WC_Product $product, array $categories ): array {
		$in = $product->get_id() ? array() : array_filter( explode( ' ', (string) $product->get_meta( '_loyalaxis_in' ) ) );
		foreach ( $product->get_category_ids() as $id ) {
			$in = array_merge( $in, array( (string) $id ), array_map( 'strval', get_ancestors( $id, 'product_cat' ) ) );
		}

		return array_values( array_intersect( array_column( $categories, 'key' ), $in ) );
	}

	protected function render( array $s ): void {
		$products = Products::find( $s );
		if ( ! $products ) {
			return;
		}
		$categories = self::categories( (array) $s['ids'] );
		$cards      = array();
		$used       = array();
		foreach ( $products as $product ) {
			$keys    = self::keys( $product, $categories );
			$used    = array_merge( $used, $keys );
			$cards[] = array( $product, $keys );
		}
		$categories = array_values( array_filter( $categories, static function ( $category ) use ( $used ) {
			return in_array( $category['key'], $used, true );
		} ) );

		$this->open( '', $s );
		$this->head( $s, __( 'All courses', 'loyalaxis' ), wc_get_page_permalink( 'shop' ) );
		if ( count( $categories ) > 1 ) {
			echo '<div class="la-tabs-row" data-la-course-filter role="group" aria-label="' . esc_attr__( 'Categories', 'loyalaxis' ) . '" hidden><button type="button" value="" aria-pressed="true">' . esc_html__( 'All', 'loyalaxis' ) . '</button>';
			foreach ( $categories as $category ) {
				echo '<button type="button" value="' . esc_attr( $category['key'] ) . '" aria-pressed="false">' . Icons::get( $category['icon'], 18 ) . esc_html( $category['name'] ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
		}
		echo '<ul class="products la-course-grid">';
		foreach ( $cards as list( $product, $keys ) ) {
			$GLOBALS['product'] = $product;
			echo '<li class="' . esc_attr( implode( ' ', wc_get_product_class( '', $product ) ) ) . '" data-la-in="' . esc_attr( implode( ' ', $keys ) ) . '">';
			Card::render( $product );
			echo '</li>';
		}
		echo '</ul>';
		unset( $GLOBALS['product'] );
		$this->close();
	}
}
