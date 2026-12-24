<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Css;

defined( 'ABSPATH' ) || exit;

/** One category with its photo, its subcategories and a row of its products. */
final class Spotlight extends Section {

	public function id(): string {
		return 'spotlight';
	}

	public function title(): string {
		return __( 'Category showcase', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-image-box';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'ids'    => array( 'categories', __( 'Categories', 'loyalaxis' ), array() ),
			'image'  => array( 'image', __( 'Image', 'loyalaxis' ), '' ),
			'shape'  => Hero::shape_field(),
			'color'  => array( 'color', __( 'Background color', 'loyalaxis' ), '' ),
			'motif'  => array( 'icon', __( 'Background pattern', 'loyalaxis' ), '' ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'side'   => array( 'select', __( 'Position of the image panel', 'loyalaxis' ), 'start', array( 'start' => __( 'Before the products', 'loyalaxis' ), 'end' => __( 'After the products', 'loyalaxis' ), 'top' => __( 'Above the products', 'loyalaxis' ) ) ),
			'chips'  => array( 'toggle', __( 'Links to the subcategories', 'loyalaxis' ), true ),
			'source' => Products::source_field(),
			'count'  => array( 'number', __( 'Number of products', 'loyalaxis' ), 8 ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	protected function render( array $s ): void {
		$ids   = array_values( array_filter( array_map( 'intval', (array) $s['ids'] ) ) );
		$link  = $ids ? get_term_link( $ids[0], 'product_cat' ) : wc_get_page_permalink( 'shop' );
		$link  = is_string( $link ) ? $link : '#';
		$chips = array();
		if ( $s['chips'] && $ids ) {
			$terms = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $ids[0], 'hide_empty' => false, 'number' => 6, 'orderby' => 'menu_order' ) );
			foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
				$chips[ $term->name ] = (string) get_term_link( $term );
			}
		}
		$template = \LoyalAxisTheme\Preview::template();
		foreach ( $s['chips'] ? ( $template['categories'] ?? array() ) : array() as $category ) {
			if ( in_array( $category['slug'], (array) $s['ids'], true ) ) {
				$chips = array_fill_keys( array_column( $category['children'], 'name' ), '#' );
			}
		}

		$this->open( 'is-panel-' . $s['side'] );
		echo '<div class="la-spot"><div class="la-spot-panel"' . Css::panel( (string) $s['color'] ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
		Hero::motif( (string) $s['motif'] );
		echo '<div class="la-spot-text"><h2>' . esc_html( $s['title'] ) . '</h2>';
		if ( $s['text'] !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $chips ) {
			echo '<ul>';
			foreach ( $chips as $name => $url ) {
				echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a></li>';
			}
			echo '</ul>';
		}
		$this->button( (string) $s['button'], $link );
		echo '</div>';
		if ( $this->has_image( $s['image'] ) ) {
			echo '<div class="la-spot-media is-' . esc_attr( $s['shape'] !== '' ? $s['shape'] : 'plain' ) . '">';
			$this->image( $s['image'], '', 'large' );
			echo '</div>';
		}
		echo '</div><div class="la-spot-products">';
		Products::cards( $s, 'la-rail' );
		echo '</div></div>';
		$this->close();
	}
}
