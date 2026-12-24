<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** A card for each way to reach the business. */
final class Channels extends Section {

	public function id(): string {
		return 'channels';
	}

	public function title(): string {
		return __( 'Ways to contact us', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-headphones';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Cards', 'loyalaxis' ), array(), array(
				'icon'   => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title'  => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'button' => array( 'text', __( 'Phone number, email or link text', 'loyalaxis' ) ),
				'url'    => array( 'url', __( 'Link, when the text above is not a phone number or an email', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	/** Address of the card: its own link, or a call or an email to what the card shows. */
	private static function address( string $url, string $text ): string {
		if ( $url !== '' ) {
			return self::url( $url );
		}
		$text = trim( $text );
		if ( is_email( $text ) ) {
			return 'mailto:' . $text;
		}

		return preg_match( '/^[\d۰-۹٠-٩+()\-\s]{4,}$/u', $text ) ? 'tel:' . \LoyalAxisTheme\Elements::tel( $text ) : '';
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ul class="la-channels" data-la-steps>';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'icon', 'title', 'text', 'button', 'url' ), '' );
			$url   = self::address( (string) $item['url'], (string) $item['button'] );
			$tag   = $url !== '' ? 'a' : 'div';
			echo '<li><' . $tag . ( $url !== '' ? ' href="' . esc_url( $url ) . '"' : '' ) . '><span>' . Icons::get( $item['icon'] !== '' ? $item['icon'] : 'info', 28 ) . '</span><h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p>' . ( $item['button'] !== '' ? '<strong><bdi>' . esc_html( $item['button'] ) . '</bdi></strong>' : '' ) . "</$tag></li>"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$this->close();
	}
}
