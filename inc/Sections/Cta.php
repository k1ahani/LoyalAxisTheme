<?php

namespace LoyalAxisTheme\Sections;

defined( 'ABSPATH' ) || exit;

final class Cta extends Section {

	public function id(): string {
		return 'cta';
	}

	public function title(): string {
		return __( 'Call to action', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-call-to-action';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'phone'  => array( 'text', __( 'Phone number', 'loyalaxis' ), '' ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		echo '<div class="la-cta-box"><div><h2>' . esc_html( $s['title'] ) . '</h2><p>' . esc_html( $s['text'] ) . '</p></div><div class="la-hero-actions">';
		$this->button( $s['button'], $s['url'] );
		\LoyalAxisTheme\Elements::phone( (string) $s['phone'] );
		echo '</div></div>';
		$this->close();
	}
}
