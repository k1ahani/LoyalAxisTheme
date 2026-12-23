<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Testimonials extends Section {

	public function id(): string {
		return 'testimonials';
	}

	public function title(): string {
		return __( 'Customer comments', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-testimonial';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Comments', 'loyalaxis' ), array(), array(
				'text'  => array( 'textarea', __( 'Comment', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'role'  => array( 'text', __( 'Role or city', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		if ( ! $s['items'] ) {
			return;
		}
		$this->open( '', $s );
		$this->head( $s );
		echo '<div class="la-rail la-quotes" tabindex="0">';
		foreach ( (array) $s['items'] as $item ) {
			echo '<figure><blockquote>' . esc_html( $item['text'] ?? '' ) . '</blockquote><figcaption><strong>' . esc_html( $item['title'] ?? '' ) . '</strong> <span>' . esc_html( $item['role'] ?? '' ) . '</span></figcaption></figure>';
		}
		echo '</div>';
		$this->close();
	}
}
