<?php

namespace LoyalAxisTheme\Sections\Fx;

defined( 'ABSPATH' ) || exit;

/** Opening with a 3D object that is drawn in the browser and can be turned by hand. */
final class Scene extends Base {

	public function id(): string {
		return 'fx-scene';
	}

	public function title(): string {
		return __( 'Creative: 3D object', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-square';
	}

	public function opens_page(): bool {
		return true;
	}

	protected function own_fields(): array {
		return array(
			'shape'   => array( 'select', __( 'Object', 'loyalaxis' ), 'knot', array(
				'knot'    => __( 'Knot', 'loyalaxis' ),
				'crystal' => __( 'Crystal', 'loyalaxis' ),
				'blob'    => __( 'Soft shape that moves', 'loyalaxis' ),
				'ring'    => __( 'Rings', 'loyalaxis' ),
			) ),
			'place'   => array( 'select', __( 'Position of the object', 'loyalaxis' ), 'side', array(
				'side'   => __( 'Beside the text', 'loyalaxis' ),
				'behind' => __( 'Behind the text', 'loyalaxis' ),
			) ),
			'color'   => array( 'color', __( 'Color of the object. Empty: the main color.', 'loyalaxis' ), '' ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2' => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'    => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return array( '--fx-h' => array( __( 'Height', 'loyalaxis' ), 320, 1000, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$shape = in_array( $s['shape'], array( 'knot', 'crystal', 'blob', 'ring' ), true ) ? $s['shape'] : 'knot';
		$color = sanitize_hex_color( (string) $s['color'] );
		$this->start( $s, 'fx fx-scene f-' . ( $s['place'] === 'behind' ? 'behind' : 'side' ) . ( $this->first ? ' c-opening' : '' ) );
		echo '<div class="corp-hero"><div class="corp-hero-text">';
		$this->heading( $s );
		$this->buttons( $s );
		echo '</div><div class="fx-canvas"' . ( $color ? ' style="--fx-color:' . esc_attr( $color ) . '"' : '' ) . '><canvas data-fx-scene="' . esc_attr( $shape ) . '" aria-hidden="true"></canvas></div></div>';
		$this->close();
	}
}
