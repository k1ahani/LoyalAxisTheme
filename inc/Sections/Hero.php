<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

final class Hero extends Section {

	public function id(): string {
		return 'hero';
	}

	public function title(): string {
		return __( 'Opening banner', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-banner';
	}

	public function fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'split', array( 'split' => __( 'Text beside image', 'loyalaxis' ), 'slides' => __( 'Banner slides', 'loyalaxis' ), 'center' => __( 'Centered text', 'loyalaxis' ) ) ),
			'slides' => array( 'repeater', __( 'Slides', 'loyalaxis' ), array(), array(
				'title'       => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'        => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'button'      => array( 'text', __( 'Button text', 'loyalaxis' ) ),
				'url'         => array( 'url', __( 'Button link', 'loyalaxis' ) ),
				'button2'     => array( 'text', __( 'Second button', 'loyalaxis' ) ),
				'url2'        => array( 'url', __( 'Second button link', 'loyalaxis' ) ),
				'image'       => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'color'       => array( 'color', __( 'Background color', 'loyalaxis' ) ),
			) ),
			'points' => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ), '' ),
		);
	}

	protected function render( array $s ): void {
		$slides = array_values( (array) $s['slides'] );
		if ( ! $slides ) {
			return;
		}
		$multi = $s['layout'] === 'slides' && count( $slides ) > 1;
		$this->open( 'is-' . $s['layout'] );
		echo '<div class="la-hero-track"' . ( $multi ? ' tabindex="0" role="region" aria-label="' . esc_attr__( 'Banners', 'loyalaxis' ) . '"' : '' ) . '>';
		foreach ( $slides as $i => $slide ) {
			$slide += array_fill_keys( array( 'title', 'text', 'button', 'url', 'button2', 'url2', 'image', 'color' ), '' );
			$color  = sanitize_hex_color( $slide['color'] );
			$tag    = $this->first && $i === 0 ? 'h1' : 'h2';
			echo '<div class="la-hero"' . ( $color ? ' style="--hero:' . esc_attr( $color ) . ';--hero-ink:' . esc_attr( \LoyalAxisTheme\Settings\Css::ink( $color ) ) . '"' : '' ) . '><div class="la-hero-text">';
			echo "<$tag>" . esc_html( $slide['title'] ) . "</$tag>"; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $slide['text'] !== '' ) {
				echo '<p>' . esc_html( $slide['text'] ) . '</p>';
			}
			if ( $slide['button'] . $slide['button2'] !== '' ) {
				echo '<div class="la-hero-actions">';
				$this->button( $slide['button'], $slide['url'] );
				$this->button( $slide['button2'], $slide['url2'], 'la-btn is-outline' );
				echo '</div>';
			}
			$points = array_filter( array_map( 'trim', explode( "\n", (string) $s['points'] ) ) );
			if ( $points && $i === 0 ) {
				echo '<ul class="la-points">';
				foreach ( $points as $point ) {
					echo '<li>' . Icons::get( 'check', 18 ) . esc_html( $point ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
				}
				echo '</ul>';
			}
			echo '</div>';
			if ( $this->has_image( $slide['image'] ) ) {
				$first       = $this->first;
				$this->first = $first && $i === 0;
				echo '<div class="la-hero-media">';
				$this->image( $slide['image'], '', 'large' );
				echo '</div>';
				$this->first = $first;
			}
			echo '</div>';
		}
		echo '</div>';
		$this->close();
	}
}
