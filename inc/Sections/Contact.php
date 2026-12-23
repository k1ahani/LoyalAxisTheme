<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Contact extends Section {

	public function id(): string {
		return 'contact';
	}

	public function title(): string {
		return __( 'Contact details and hours', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-map-pin';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'address' => array( 'textarea', __( 'Address', 'loyalaxis' ), '' ),
			'phone'   => array( 'text', __( 'Phone number', 'loyalaxis' ), '' ),
			'email'   => array( 'text', __( 'Email', 'loyalaxis' ), '' ),
			'hours'   => array( 'textarea', __( 'Opening hours, one per line', 'loyalaxis' ), '' ),
			'form'    => array( 'text', __( 'Form shortcode', 'loyalaxis' ), '' ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		$tel  = \LoyalAxisTheme\Elements::tel( (string) $s['phone'] );
		$rows = array_filter( array(
			'pin'   => nl2br( esc_html( $s['address'] ) ),
			'phone' => $tel !== '' ? '<a href="' . esc_url( 'tel:' . $tel ) . '"><bdi>' . esc_html( $s['phone'] ) . '</bdi></a>' : '',
			'mail'  => is_email( $s['email'] ) ? '<a href="' . esc_url( 'mailto:' . $s['email'] ) . '"><bdi>' . esc_html( $s['email'] ) . '</bdi></a>' : '',
			'clock' => nl2br( esc_html( $s['hours'] ) ),
		) );
		echo '<div class="la-contact"><ul>';
		foreach ( $rows as $icon => $html ) {
			echo '<li>' . Icons::get( $icon ) . '<div>' . $html . '</div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		if ( $s['form'] !== '' ) {
			echo '<div class="la-contact-form">' . do_shortcode( $s['form'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
		$this->close();
	}
}
