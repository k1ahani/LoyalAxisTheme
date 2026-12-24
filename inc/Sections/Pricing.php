<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Price table: plans or service packages beside each other. */
final class Pricing extends Section {

	public function id(): string {
		return 'pricing';
	}

	public function title(): string {
		return __( 'Price table', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-price-table';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Plans', 'loyalaxis' ), array(), array(
				'title'    => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'price'    => array( 'text', __( 'Price', 'loyalaxis' ) ),
				'period'   => array( 'text', __( 'Unit, for example "per month"', 'loyalaxis' ) ),
				'text'     => array( 'textarea', __( 'What it includes, one per line', 'loyalaxis' ) ),
				'button'   => array( 'text', __( 'Button text', 'loyalaxis' ) ),
				'url'      => array( 'url', __( 'Button link', 'loyalaxis' ) ),
				'featured' => array( 'toggle', __( 'Highlight this plan', 'loyalaxis' ) ),
				'badge'    => array( 'text', __( 'Label on the plan', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ul class="la-plans">';
		foreach ( (array) $s['items'] as $item ) {
			$featured = ! empty( $item['featured'] );
			echo '<li' . ( $featured ? ' class="is-featured"' : '' ) . '>';
			if ( ( $item['badge'] ?? '' ) !== '' ) {
				echo '<em>' . esc_html( $item['badge'] ) . '</em>';
			}
			echo '<h3>' . esc_html( $item['title'] ?? '' ) . '</h3><p class="la-plan-price"><strong>' . esc_html( $item['price'] ?? '' ) . '</strong> <span>' . esc_html( $item['period'] ?? '' ) . '</span></p><ul>';
			foreach ( array_filter( array_map( 'trim', explode( "\n", (string) ( $item['text'] ?? '' ) ) ) ) as $line ) {
				echo '<li>' . Icons::get( 'check', 18 ) . esc_html( $line ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
			$this->button( (string) ( $item['button'] ?? '' ), (string) ( $item['url'] ?? '' ), $featured ? 'la-btn' : 'la-btn is-outline' );
			echo '</li>';
		}
		echo '</ul>';
		$this->close();
	}
}
