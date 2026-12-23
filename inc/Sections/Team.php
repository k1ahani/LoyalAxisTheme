<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Team extends Section {

	public function id(): string {
		return 'team';
	}

	public function title(): string {
		return __( 'Team', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-person';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'People', 'loyalaxis' ), array(), array(
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Role', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ul class="la-grid la-team">';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'image', 'title', 'text', 'url' ), '' );
			echo '<li><div class="la-portrait">';
			if ( $this->has_image( $item['image'] ) ) {
				$this->image( $item['image'], $item['title'], 'medium' );
			} else {
				echo Icons::get( 'user', 48 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div><h3>' . ( $item['url'] !== '' ? '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['title'] ) . '</a>' : esc_html( $item['title'] ) ) . '</h3><p>' . esc_html( $item['text'] ) . '</p></li>';
		}
		echo '</ul>';
		$this->close();
	}
}
