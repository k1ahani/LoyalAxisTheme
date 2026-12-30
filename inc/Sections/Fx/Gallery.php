<?php

namespace LoyalAxisTheme\Sections\Fx;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Pictures in a row in which the one in the middle faces the visitor and the others turn away. */
final class Gallery extends Base {

	public function id(): string {
		return 'fx-gallery';
	}

	public function title(): string {
		return __( 'Creative: 3D gallery', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-slider-3d';
	}

	protected function own_fields(): array {
		return array( 'items' => array( 'repeater', __( 'Pictures', 'loyalaxis' ), array(), self::picture_fields() + array( 'text' => array( 'text', __( 'Text', 'loyalaxis' ) ) ) ) );
	}

	public function sizes(): array {
		return array( '--fx-tile' => array( __( 'Width of the pictures', 'loyalaxis' ), 180, 640, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$pictures = $this->pictures( $s );
		if ( ! $pictures ) {
			return;
		}
		$this->start( $s, 'fx' );
		$this->heading( $s );
		echo '<div class="fx-flow" data-fx-flow><ul tabindex="0" aria-label="' . esc_attr( $s['title'] !== '' ? str_replace( '*', '', $s['title'] ) : $this->title() ) . '">';
		foreach ( $pictures as $picture ) {
			echo '<li><figure>';
			$this->image( $picture['image'], $picture['title'] );
			if ( $picture['title'] . $picture['text'] !== '' ) {
				echo '<figcaption><strong>' . ( $picture['url'] !== '' ? '<a href="' . esc_url( self::url( $picture['url'] ) ) . '">' . esc_html( $picture['title'] ) . '</a>' : esc_html( $picture['title'] ) ) . '</strong>';
				echo $picture['text'] !== '' ? '<span>' . esc_html( $picture['text'] ) . '</span>' : '';
				echo '</figcaption>';
			}
			echo '</figure></li>';
		}
		echo '</ul><div class="fx-flow-nav" hidden><button type="button" data-step="-1" aria-label="' . esc_attr__( 'Previous', 'loyalaxis' ) . '">' . Icons::get( 'arrow', 22 ) . '</button><button type="button" data-step="1" aria-label="' . esc_attr__( 'Next', 'loyalaxis' ) . '">' . Icons::get( 'arrow', 22 ) . '</button></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		$this->close();
	}
}
