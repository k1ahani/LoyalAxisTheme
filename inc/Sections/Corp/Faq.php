<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Questions and answers beside a card for other questions. */
final class Faq extends Base {

	public function id(): string {
		return 'corp-faq';
	}

	public function title(): string {
		return __( 'Company: questions', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-help-o';
	}

	protected function own_fields(): array {
		return array(
			'items'      => array( 'repeater', __( 'Questions', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Question', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Answer', 'loyalaxis' ) ),
			) ),
			'open'       => array( 'toggle', __( 'First answer open', 'loyalaxis' ), true ),
			'help'       => array( 'text', __( 'Card: title', 'loyalaxis' ), '' ),
			'help_text'  => array( 'textarea', __( 'Card: text', 'loyalaxis' ), '' ),
			'button'     => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'        => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'phone'      => array( 'text', __( 'Phone number', 'loyalaxis' ), '' ),
		);
	}

	protected function render( array $s ): void {
		$name = wp_unique_id( 'corp-faq-' );
		$this->start( $s );
		echo '<div class="corp-split"><div class="corp-split-head">';
		$this->heading( $s );
		if ( $s['help'] !== '' ) {
			echo '<div class="corp-help">' . Icons::get( 'support', 28 ) . '<h3>' . esc_html( $s['help'] ) . '</h3><p>' . esc_html( $s['help_text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			$this->button( (string) $s['button'], (string) $s['url'] );
			\LoyalAxisTheme\Elements::phone( (string) $s['phone'] );
			echo '</div>';
		}
		echo '</div><div class="corp-faq">';
		foreach ( $this->rows( $s ) as $i => $item ) {
			// Browsers close the other answers of the same name.
			echo '<details name="' . esc_attr( $name ) . '"' . ( $i === 0 && $s['open'] ? ' open' : '' ) . '><summary><h3>' . esc_html( $item['title'] ) . '</h3>' . Icons::get( 'plus', 22 ) . '</summary><p>' . nl2br( esc_html( $item['text'] ) ) . '</p></details>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div></div>';
		$this->close();
	}
}
