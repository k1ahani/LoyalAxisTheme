<?php

namespace LoyalAxisTheme\Sections\Fx;

defined( 'ABSPATH' ) || exit;

/** Large cards that slide over each other while the page scrolls. */
final class Stack extends Base {

	public function id(): string {
		return 'fx-stack';
	}

	public function title(): string {
		return __( 'Creative: stacked cards', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-inner-section';
	}

	protected function own_fields(): array {
		return array( 'items' => array( 'repeater', __( 'Cards', 'loyalaxis' ), array(), array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ) ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			'points' => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ) ),
			'image'  => array( 'image', __( 'Image', 'loyalaxis' ) ),
			'url'    => array( 'url', __( 'Link', 'loyalaxis' ) ),
			'link'   => array( 'text', __( 'Link text', 'loyalaxis' ) ),
		) ) );
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		if ( ! $items ) {
			return;
		}
		$this->start( $s, 'fx' );
		$this->heading( $s );
		echo '<ol class="fx-stack" data-fx-stack>';
		foreach ( $items as $i => $item ) {
			$image = $this->has_image( $item['image'] );
			echo '<li style="--i:' . esc_attr( (string) $i ) . '"><article' . ( $image ? ' class="has-image"' : '' ) . '><div><h3>' . esc_html( $item['title'] ) . '</h3>';
			echo $item['text'] !== '' ? '<p>' . esc_html( $item['text'] ) . '</p>' : '';
			$points = self::lines( (string) $item['points'] );
			echo $points ? '<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $points ) ) . '</li></ul>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
			$this->link( (string) $item['link'], (string) $item['url'] );
			echo '</div>';
			if ( $image ) {
				echo '<figure>';
				$this->image( $item['image'] );
				echo '</figure>';
			}
			echo '</article></li>';
		}
		echo '</ol>';
		$this->close();
	}
}
