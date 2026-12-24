<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Features extends Section {

	public function id(): string {
		return 'features';
	}

	public function title(): string {
		return __( 'Advantages', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-icon-box';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'plain', array( 'plain' => __( 'Icons and text', 'loyalaxis' ), 'cards' => __( 'Cards', 'loyalaxis' ) ) ),
			'items' => array( 'repeater', __( 'Items', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ul class="la-features' . ( $s['layout'] === 'cards' ? ' is-cards' : '' ) . '" data-la-steps>';
		foreach ( (array) $s['items'] as $item ) {
			echo '<li>' . Icons::get( (string) ( $item['icon'] ?? '' ), 28 ) . '<div><strong>' . esc_html( $item['title'] ?? '' ) . '</strong><span>' . esc_html( $item['text'] ?? '' ) . '</span></div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$this->close();
	}
}
