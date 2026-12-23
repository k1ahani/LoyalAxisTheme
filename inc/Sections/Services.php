<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Services extends Section {

	public function id(): string {
		return 'services';
	}

	public function title(): string {
		return __( 'Services', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-info-box';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Services', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<div class="la-grid la-services">';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'icon', 'image', 'title', 'text', 'url' ), '' );
			$tag   = $item['url'] !== '' ? 'a href="' . esc_url( self::url( $item['url'] ) ) . '"' : 'div';
			echo '<' . $tag . ' class="la-tile">'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $this->has_image( $item['image'] ) ) {
				$this->image( $item['image'], '', 'medium_large' );
			} else {
				echo Icons::get( (string) $item['icon'], 32 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p></' . ( $item['url'] !== '' ? 'a' : 'div' ) . '>';
		}
		echo '</div>';
		$this->close();
	}
}
