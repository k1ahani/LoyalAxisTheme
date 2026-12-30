<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Banners extends Section {

	public function id(): string {
		return 'banners';
	}

	public function title(): string {
		return __( 'Banners', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-gallery-grid';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'even', array( 'even' => __( 'Equal width', 'loyalaxis' ), 'bento' => __( 'Mosaic, the first two large', 'loyalaxis' ) ) ),
			'items' => array( 'repeater', __( 'Banners', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'button' => array( 'text', __( 'Button text', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'shape' => Hero::shape_field(),
				'motif' => array( 'icon', __( 'Background pattern', 'loyalaxis' ) ),
				'color' => array( 'color', __( 'Background color', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$bento = $s['layout'] === 'bento';
		$this->open( '', $s );
		$this->head( $s );
		echo '<div class="la-banners' . ( $bento ? ' is-bento' : '' ) . ' la-n' . count( (array) $s['items'] ) . '">';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'title', 'text', 'button', 'url', 'image', 'shape', 'motif', 'color' ), '' );
			echo '<a class="la-banner' . ( $item['shape'] !== '' ? ' has-' . esc_attr( $item['shape'] ) : ( $bento && $this->has_image( $item['image'] ) ? ' has-cover' : '' ) ) . '" href="' . esc_url( self::url( $item['url'] ) ) . '"' . \LoyalAxisTheme\Settings\Css::panel( (string) $item['color'] ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
			Hero::motif( (string) $item['motif'] );
			echo '<span class="la-banner-text"><strong>' . esc_html( $item['title'] ) . '</strong><span>' . esc_html( $item['text'] ) . '</span>' . ( $item['button'] !== '' ? '<em>' . esc_html( $item['button'] ) . Icons::get( 'chevron', 16 ) . '</em>' : '' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
			$this->image( $item['image'], '', $bento ? 'large' : 'medium_large' );
			echo '</a>';
		}
		echo '</div>';
		$this->close();
	}
}
