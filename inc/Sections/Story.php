<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Text beside a collage of up to three photos. */
final class Story extends Section {

	public function id(): string {
		return 'story';
	}

	public function title(): string {
		return __( 'Our story with photos', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-image-before-after';
	}

	public function fields(): array {
		return array(
			'kicker' => array( 'text', __( 'Small text above the title', 'loyalaxis' ), '' ),
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'points' => array( 'textarea', __( 'Short points, one per line', 'loyalaxis' ), '' ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'image'  => array( 'image', __( 'Large photo', 'loyalaxis' ), '' ),
			'image2' => array( 'image', __( 'Second photo', 'loyalaxis' ), '' ),
			'image3' => array( 'image', __( 'Third photo', 'loyalaxis' ), '' ),
			'badge'  => array( 'text', __( 'Text on the photo', 'loyalaxis' ), '' ),
			'icon'   => array( 'icon', __( 'Icon on the photo', 'loyalaxis' ), '' ),
			'side'   => array( 'select', __( 'Position of the photos', 'loyalaxis' ), 'end', array( 'end' => __( 'After the text', 'loyalaxis' ), 'start' => __( 'Before the text', 'loyalaxis' ) ) ),
			'main'   => array( 'toggle', __( 'Main heading of the page', 'loyalaxis' ), false ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	protected function render( array $s ): void {
		$images = array_filter( array( $s['image'], $s['image2'], $s['image3'] ), array( $this, 'has_image' ) );
		$tag    = $s['main'] ? 'h1' : 'h2';
		$this->open( $images ? 'is-photos-' . $s['side'] : '', $s );
		echo '<div class="la-story"><div class="la-story-text">';
		if ( $s['kicker'] !== '' ) {
			echo '<span class="la-kicker">' . esc_html( $s['kicker'] ) . '</span>';
		}
		echo "<$tag>" . esc_html( $s['title'] ) . "</$tag>" . wp_kses_post( wpautop( esc_html( $s['text'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		$points = array_filter( array_map( 'trim', explode( "\n", (string) $s['points'] ) ) );
		if ( $points ) {
			echo '<ul class="la-points">';
			foreach ( $points as $point ) {
				echo '<li>' . Icons::get( 'check', 18 ) . esc_html( $point ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		if ( $s['button'] !== '' ) {
			echo '<div class="la-hero-actions">';
			$this->button( $s['button'], $s['url'] );
			echo '</div>';
		}
		echo '</div>';
		if ( $images ) {
			echo '<div class="la-collage la-n' . count( $images ) . '">';
			foreach ( $images as $image ) {
				echo '<figure>';
				$this->image( $image );
				echo '</figure>';
			}
			if ( $s['badge'] !== '' ) {
				echo '<p>' . Icons::get( (string) $s['icon'], 26 ) . '<span>' . esc_html( $s['badge'] ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div>';
		}
		echo '</div>';
		$this->close();
	}
}
