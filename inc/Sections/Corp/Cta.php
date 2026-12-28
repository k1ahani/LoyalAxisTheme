<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Closing call to action on a photo or on the main color. */
final class Cta extends Base {

	public function id(): string {
		return 'corp-cta';
	}

	public function title(): string {
		return __( 'Company: call to action', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-call-to-action';
	}

	protected function own_fields(): array {
		return array(
			'image'   => array( 'image', __( 'Image', 'loyalaxis' ) ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2' => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'    => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
			'points'  => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ), '' ),
		);
	}

	protected function render( array $s ): void {
		$photo = $this->has_image( $s['image'] );
		$this->start( $s );
		echo '<div class="corp-cta' . ( $photo ? ' has-photo' : '' ) . '"><div class="corp-cta-text">';
		$this->heading( $s );
		$this->buttons( $s );
		$points = self::lines( (string) $s['points'] );
		if ( $points ) {
			echo '<ul class="corp-points">';
			foreach ( $points as $point ) {
				echo '<li>' . Icons::get( 'check', 18 ) . '<span>' . esc_html( $point ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		echo '</div>';
		if ( $photo ) {
			echo '<div class="corp-cta-media">';
			$this->image( $s['image'] );
			echo '</div>';
		}
		echo '</div>';
		$this->close();
	}
}
