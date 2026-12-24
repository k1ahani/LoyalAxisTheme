<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Stages from beginner to finished work, on a dashed trail. */
final class LearningPath extends Section {

	public function id(): string {
		return 'learning-path';
	}

	public function title(): string {
		return __( 'Learning path', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-flow';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Stages', 'loyalaxis' ), array(), array(
				'icon'   => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title'  => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'button' => array( 'text', __( 'Link text', 'loyalaxis' ) ),
				'url'    => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		if ( ! $s['items'] ) {
			return;
		}
		$this->open( '', $s );
		$this->head( $s );
		echo '<ol class="la-path" data-la-steps>';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'icon', 'title', 'text', 'button', 'url' ), '' );
			echo '<li><span class="la-path-stop">' . Icons::get( $item['icon'] !== '' ? (string) $item['icon'] : 'check', 28 ) . '</span><h3>' . esc_html( $item['title'] ) . '</h3><p>' . esc_html( $item['text'] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $item['button'] !== '' ) {
				echo '<a class="la-more" href="' . esc_url( self::url( (string) $item['url'] ) ) . '">' . esc_html( $item['button'] ) . Icons::get( 'chevron', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</li>';
		}
		echo '</ol>';
		$this->close();
	}
}
