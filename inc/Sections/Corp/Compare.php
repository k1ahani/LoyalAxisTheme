<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Two pictures of the same place with a handle between them. */
final class Compare extends Base {

	public function id(): string {
		return 'corp-compare';
	}

	public function title(): string {
		return __( 'Company: before and after', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-image-before-after';
	}

	protected function own_fields(): array {
		return array(
			'before'       => array( 'image', __( 'Picture before', 'loyalaxis' ) ),
			'before_label' => array( 'text', __( 'Label of the picture before', 'loyalaxis' ), __( 'Before', 'loyalaxis' ) ),
			'image'        => array( 'image', __( 'Picture after', 'loyalaxis' ) ),
			'after_label'  => array( 'text', __( 'Label of the picture after', 'loyalaxis' ), __( 'After', 'loyalaxis' ) ),
			'points'       => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return array( '--corp-panel-h' => array( __( 'Height', 'loyalaxis' ), 240, 800, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$this->start( $s );
		echo '<div class="corp-split"><div class="corp-split-head">';
		$this->heading( $s );
		$points = self::lines( (string) $s['points'] );
		if ( $points ) {
			echo '<ul class="corp-checks">';
			foreach ( $points as $point ) {
				echo '<li>' . Icons::get( 'check', 18 ) . '<span>' . esc_html( $point ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		echo '</div>';
		if ( $this->has_image( $s['before'] ) && $this->has_image( $s['image'] ) ) {
			$this->comparison( $s['before'], $s['image'], (string) $s['before_label'], (string) $s['after_label'] );
		}
		echo '</div>';
		$this->close();
	}
}
