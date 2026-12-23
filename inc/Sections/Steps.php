<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Steps extends Section {

	public function id(): string {
		return 'steps';
	}

	public function title(): string {
		return __( 'How it works', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-number-field';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Steps', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ol class="la-how">';
		foreach ( (array) $s['items'] as $item ) {
			echo '<li><h3>' . esc_html( $item['title'] ?? '' ) . '</h3><p>' . esc_html( $item['text'] ?? '' ) . '</p></li>';
		}
		echo '</ol>';
		$this->close();
	}
}
