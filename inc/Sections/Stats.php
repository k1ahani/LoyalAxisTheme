<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Stats extends Section {

	public function id(): string {
		return 'stats';
	}

	public function title(): string {
		return __( 'Figures', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-counter';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Figures', 'loyalaxis' ), array(), array(
				'value' => array( 'text', __( 'Figure', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Label', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<dl class="la-stats">';
		foreach ( (array) $s['items'] as $item ) {
			echo '<div><dd>' . esc_html( $item['value'] ?? '' ) . '</dd><dt>' . esc_html( $item['title'] ?? '' ) . '</dt></div>';
		}
		echo '</dl>';
		$this->close();
	}
}
