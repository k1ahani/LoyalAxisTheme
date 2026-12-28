<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Tabs beside a large picture. Without JavaScript the parts follow one another. */
final class Explorer extends Base {

	public function id(): string {
		return 'corp-explorer';
	}

	public function title(): string {
		return __( 'Company: interactive tabs', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-tabs';
	}

	protected function own_fields(): array {
		return array(
			'items'   => array( 'repeater', __( 'Contents of the tabs', 'loyalaxis' ), array(), array(
				'icon'   => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title'  => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'points' => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ) ),
				'image'  => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'button' => array( 'text', __( 'Link text', 'loyalaxis' ) ),
				'url'    => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'seconds' => array( 'number', __( 'Seconds per tab (0: visitors change them)', 'loyalaxis' ), 0 ),
		);
	}

	public function sizes(): array {
		return array( '--corp-panel-h' => array( __( 'Height', 'loyalaxis' ), 280, 760, 'px' ) ) + parent::sizes();
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		if ( ! $items ) {
			return;
		}
		$id = wp_unique_id( 'corp-tab-' );
		$this->start( $s );
		$this->heading( $s );
		echo '<div class="corp-explorer" data-corp-tabs="' . esc_attr( (string) max( 0, (int) $s['seconds'] ) ) . '"><div class="corp-tabs" hidden>';
		foreach ( $items as $i => $item ) {
			echo '<button type="button" id="' . esc_attr( "$id-$i" ) . '" aria-controls="' . esc_attr( "$id-$i-panel" ) . '">' . Icons::get( (string) $item['icon'], 24 ) . '<span>' . esc_html( $item['title'] ) . '</span></button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div><div class="corp-panels">';
		foreach ( $items as $i => $item ) {
			echo '<article id="' . esc_attr( "$id-$i-panel" ) . '" class="corp-panel' . ( $this->has_image( $item['image'] ) ? ' has-photo' : '' ) . '">';
			if ( $this->has_image( $item['image'] ) ) {
				echo '<div class="corp-panel-media">';
				$this->image( $item['image'] );
				echo '</div>';
			}
			echo '<div class="corp-panel-text"><h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p>';
			$points = self::lines( (string) $item['points'] );
			if ( $points ) {
				echo '<ul class="corp-checks">';
				foreach ( $points as $point ) {
					echo '<li>' . Icons::get( 'check', 18 ) . '<span>' . esc_html( $point ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</ul>';
			}
			$this->link( (string) $item['button'], (string) $item['url'] );
			echo '</div></article>';
		}
		echo '</div></div>';
		$this->close();
	}
}
