<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Plans beside each other, with a switch between two prices when a second one is entered. */
final class Plans extends Base {

	public function id(): string {
		return 'corp-plans';
	}

	public function title(): string {
		return __( 'Company: plans and prices', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-price-table';
	}

	protected function own_fields(): array {
		return array(
			'items'  => array( 'repeater', __( 'Plans', 'loyalaxis' ), array(), array(
				'title'       => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'text'        => array( 'textarea', __( 'For whom', 'loyalaxis' ) ),
				'price'       => array( 'text', __( 'Price', 'loyalaxis' ) ),
				'period'      => array( 'text', __( 'Unit, for example "per month"', 'loyalaxis' ) ),
				'price_year'  => array( 'text', __( 'Second price, for example for a year', 'loyalaxis' ) ),
				'period_year' => array( 'text', __( 'Unit of the second price', 'loyalaxis' ) ),
				'points'      => array( 'textarea', __( 'What it includes, one per line. A line that begins with - is shown as not included.', 'loyalaxis' ) ),
				'button'      => array( 'text', __( 'Button text', 'loyalaxis' ) ),
				'url'         => array( 'url', __( 'Button link', 'loyalaxis' ) ),
				'featured'    => array( 'toggle', __( 'Highlight this plan', 'loyalaxis' ) ),
				'badge'       => array( 'text', __( 'Label on the plan', 'loyalaxis' ) ),
			) ),
			'first'  => array( 'text', __( 'Switch: name of the first price', 'loyalaxis' ), __( 'Monthly', 'loyalaxis' ) ),
			'second' => array( 'text', __( 'Switch: name of the second price', 'loyalaxis' ), __( 'Yearly', 'loyalaxis' ) ),
			'saving' => array( 'text', __( 'Note beside the second price, for example "Two months free"', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items  = $this->rows( $s );
		$switch = implode( '', array_column( $items, 'price_year' ) ) !== '';
		$this->start( $s );
		$this->heading( $s );
		echo '<div class="corp-plans"' . ( $switch ? ' data-corp-plans' : '' ) . '>';
		if ( $switch ) {
			echo '<div class="corp-switch" role="group" aria-label="' . esc_attr__( 'Price', 'loyalaxis' ) . '" hidden><button type="button" aria-pressed="true">' . esc_html( $s['first'] ) . '</button><button type="button" aria-pressed="false">' . esc_html( $s['second'] ) . ( $s['saving'] !== '' ? ' <small>' . esc_html( $s['saving'] ) . '</small>' : '' ) . '</button></div>';
		}
		echo '<ul data-la-steps>';
		foreach ( $items as $item ) {
			$second = $item['price_year'] !== '';
			echo '<li' . ( $item['featured'] ? ' class="is-featured"' : '' ) . '>' . ( $item['badge'] !== '' ? '<em>' . esc_html( $item['badge'] ) . '</em>' : '' );
			echo '<h3>' . esc_html( $item['title'] ) . '</h3><p class="corp-plan-text">' . esc_html( $item['text'] ) . '</p>';
			echo '<p class="corp-price"' . ( $second ? ' data-price="1"' : '' ) . '><strong>' . esc_html( $item['price'] ) . '</strong> <span>' . esc_html( $item['period'] ) . '</span></p>';
			if ( $second ) {
				echo '<p class="corp-price" data-price="2"><strong>' . esc_html( $item['price_year'] ) . '</strong> <span>' . esc_html( $item['period_year'] ) . '</span></p>';
			}
			$this->button( (string) $item['button'], (string) $item['url'], $item['featured'] ? 'la-btn' : 'la-btn is-outline' );
			echo '<ul class="corp-checks">';
			foreach ( self::lines( (string) $item['points'] ) as $line ) {
				$missing = $line[0] === '-';
				echo '<li' . ( $missing ? ' class="is-missing"' : '' ) . '>' . Icons::get( $missing ? 'minus' : 'check', 18 ) . '<span>' . ( $missing ? '<span class="screen-reader-text">' . esc_html__( 'Not included:', 'loyalaxis' ) . ' </span>' : '' ) . esc_html( ltrim( $line, '- ' ) ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul></li>';
		}
		echo '</ul></div>';
		$this->close();
	}
}
