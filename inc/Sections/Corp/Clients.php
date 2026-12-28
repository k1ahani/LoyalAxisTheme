<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Logos of clients and partners, in a moving row or a grid. */
final class Clients extends Base {

	public function id(): string {
		return 'corp-clients';
	}

	public function title(): string {
		return __( 'Company: clients and partners', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-slider-push';
	}

	protected function own_fields(): array {
		return array(
			'layout'  => array( 'select', __( 'Design', 'loyalaxis' ), 'moving', array( 'moving' => __( 'Moving row', 'loyalaxis' ), 'grid' => __( 'Grid', 'loyalaxis' ) ) ),
			'seconds' => array( 'number', __( 'Seconds for one round', 'loyalaxis' ), 40 ),
			'items'   => array( 'repeater', __( 'Clients', 'loyalaxis' ), array(), array(
				'title'      => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'image'      => array( 'image', __( 'Logo, light mode', 'loyalaxis' ) ),
				'image_dark' => array( 'image', __( 'Logo, dark mode', 'loyalaxis' ) ),
				'url'        => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
		);
	}

	public function sizes(): array {
		return array( '--corp-logo-h' => array( __( 'Height of the logos', 'loyalaxis' ), 20, 120, 'px' ) ) + self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		if ( ! $items ) {
			return;
		}
		$moving = $s['layout'] === 'moving' && count( $items ) > 2;
		$this->start( $s, $moving ? 'c-moving' : 'c-grid' );
		$this->heading( $s );
		if ( $moving ) {
			echo '<div class="corp-marquee" data-corp-marquee style="--time:' . esc_attr( (string) max( 8, (int) $s['seconds'] ) ) . 's">';
			$this->logos( $items );
			// The copy fills the gap while the row starts over.
			$this->logos( $items, true );
			echo '<button type="button" class="corp-round" hidden aria-pressed="false" aria-label="' . esc_attr__( 'Stop the movement', 'loyalaxis' ) . '">' . Icons::get( 'pause', 18 ) . Icons::get( 'play', 18 ) . '</button></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		} else {
			$this->logos( $items );
		}
		$this->close();
	}

	private function logos( array $items, bool $copy = false ): void {
		echo '<ul class="corp-logos"' . ( $copy ? ' aria-hidden="true"' : '' ) . '>';
		foreach ( $items as $item ) {
			$dark = $this->has_image( $item['image_dark'] );
			echo '<li>';
			if ( $item['url'] !== '' ) {
				echo '<a href="' . esc_url( self::url( $item['url'] ) ) . '"' . ( $copy ? ' tabindex="-1"' : '' ) . '>';
			}
			if ( $this->has_image( $item['image'] ) ) {
				echo $dark ? '<span class="corp-light">' : '';
				$this->image( $item['image'], $item['title'], 'medium' );
				echo $dark ? '</span>' : '';
			}
			if ( $dark ) {
				echo '<span class="corp-dark">';
				$this->image( $item['image_dark'], $item['title'], 'medium' );
				echo '</span>';
			}
			if ( ! $dark && ! $this->has_image( $item['image'] ) ) {
				echo '<strong>' . esc_html( $item['title'] ) . '</strong>';
			}
			echo ( $item['url'] !== '' ? '</a>' : '' ) . '</li>';
		}
		echo '</ul>';
	}
}
