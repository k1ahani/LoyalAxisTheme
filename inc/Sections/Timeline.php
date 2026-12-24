<?php

namespace LoyalAxisTheme\Sections;

defined( 'ABSPATH' ) || exit;

final class Timeline extends Section {

	public function id(): string {
		return 'timeline';
	}

	public function title(): string {
		return __( 'Timeline', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-time-line';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'sides', array( 'sides' => __( 'On both sides of a line', 'loyalaxis' ), 'list' => __( 'One below the other', 'loyalaxis' ), 'row' => __( 'Side by side', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Events', 'loyalaxis' ), array(), array(
				'date'  => array( 'text', __( 'Date', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
			) ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( 'is-' . $s['layout'], $s );
		$this->head( $s );
		echo '<ol class="la-timeline" data-la-steps>';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'date', 'title', 'text', 'image' ), '' );
			echo '<li><div>';
			$this->image( $item['image'], '', 'medium_large' );
			echo ( $item['date'] !== '' ? '<span>' . esc_html( $item['date'] ) . '</span>' : '' ) . '<h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p></div></li>';
		}
		echo '</ol>';
		$this->close();
	}
}
