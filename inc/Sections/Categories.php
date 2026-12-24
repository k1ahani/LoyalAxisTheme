<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Categories extends Section {

	/** Term meta: a photo a website template brings along, as template/file.webp. The category's own image wins. */
	const PHOTO = '_loyalaxis_photo';

	public function id(): string {
		return 'categories';
	}

	public function title(): string {
		return __( 'Product categories', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-product-categories';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'circles', array( 'circles' => __( 'Circles in a row', 'loyalaxis' ), 'tiles' => __( 'Tiles', 'loyalaxis' ), 'chips' => __( 'Small buttons', 'loyalaxis' ), 'mosaic' => __( 'Photo mosaic', 'loyalaxis' ) ) ),
			'ids'    => array( 'categories', __( 'Categories', 'loyalaxis' ), array() ),
			'count'  => array( 'number', __( 'Number, when none are chosen', 'loyalaxis' ), 10 ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	protected function render( array $s ): void {
		$ids   = array_filter( array_map( 'intval', (array) $s['ids'] ) );
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) + ( $ids ? array( 'include' => $ids, 'orderby' => 'include' ) : array( 'parent' => 0, 'number' => max( 1, (int) $s['count'] ), 'orderby' => 'menu_order' ) ) );
		$items = array();
		foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
			$image   = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
			$items[] = array( $term->name, get_term_link( $term ), $image, (string) get_term_meta( $term->term_id, '_loyalaxis_icon', true ), (string) get_term_meta( $term->term_id, self::PHOTO, true ) );
		}
		// A preview shows the categories the template would create.
		$template = \LoyalAxisTheme\Preview::template();
		if ( $template && ! empty( $template['categories'] ) ) {
			$items = array();
			foreach ( $template['categories'] as $category ) {
				$items[] = array( $category['name'], '#', 0, $category['icon'] ?? '', $category['photo'] ?? '' );
			}
		}
		if ( ! $items ) {
			return;
		}
		$this->open( '', $s );
		$this->head( $s, __( 'All products', 'loyalaxis' ), wc_get_page_permalink( 'shop' ) );
		echo '<ul class="la-cat-list is-' . esc_attr( $s['layout'] ) . ( $s['layout'] === 'circles' ? ' la-rail' : '' ) . '"' . ( $s['layout'] === 'mosaic' ? ' data-la-steps' : '' ) . '>';
		$mosaic = $s['layout'] === 'mosaic';
		foreach ( $items as list( $name, $url, $image, $icon, $photo ) ) {
			if ( $mosaic && ! $image && preg_match( '/^[a-z0-9-]+\/[a-z0-9-]+\.webp$/', $photo ) ) {
				echo '<li class="has-photo"><a href="' . esc_url( $url ) . '"><span class="la-cat-media"><img src="' . esc_url( LOYALAXIS_URI . '/website-templates/' . $photo ) . '" alt="" loading="lazy" decoding="async"></span><span>' . esc_html( $name ) . '</span></a></li>';
				continue;
			}
			if ( $mosaic && $image ) {
				echo '<li class="has-photo"><a href="' . esc_url( $url ) . '"><span class="la-cat-media">' . wp_get_attachment_image( $image, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '' ) ) . '</span><span>' . esc_html( $name ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				continue;
			}
			$media = $image ? wp_get_attachment_image( $image, 'woocommerce_gallery_thumbnail', false, array( 'loading' => 'lazy', 'alt' => '' ) ) : Icons::get( $icon !== '' ? $icon : 'tag', 40 );
			echo '<li><a href="' . esc_url( $url ) . '"><span class="la-cat-media">' . $media . '</span><span>' . esc_html( $name ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$this->close();
	}
}
