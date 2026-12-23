<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Faq extends Section {

	public function id(): string {
		return 'faq';
	}

	public function title(): string {
		return __( 'Questions and answers', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-help-o';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Questions', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Question', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Answer', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<div class="la-faq">';
		foreach ( (array) $s['items'] as $item ) {
			echo '<details><summary>' . esc_html( $item['title'] ?? '' ) . Icons::get( 'plus', 20 ) . '</summary><p>' . nl2br( esc_html( $item['text'] ?? '' ) ) . '</p></details>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
		$this->close();
	}
}
