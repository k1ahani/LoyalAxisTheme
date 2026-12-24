<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Woo\Course;

defined( 'ABSPATH' ) || exit;

/** The course player on a computer and a phone, with its download buttons from the LMS. */
final class CoursePlayer extends Section {

	public function id(): string {
		return 'course-player';
	}

	public function title(): string {
		return __( 'Course player', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-device-laptop';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items'  => array( 'repeater', __( 'Points', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'text', __( 'Text', 'loyalaxis' ) ),
			) ),
			'image'  => array( 'image', __( 'Image on the computer', 'loyalaxis' ), '' ),
			'image2' => array( 'image', __( 'Image on the phone', 'loyalaxis' ), '' ),
			'apps'   => array( 'toggle', __( 'Download buttons', 'loyalaxis' ), true ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	protected function render( array $s ): void {
		$this->open();
		echo '<div class="la-cp"><div class="la-cp-devices" aria-hidden="true"><div class="la-cp-laptop"><div class="la-cp-screen">';
		$this->screen( $s['image'] );
		echo '<ul><li></li><li></li><li></li><li></li><li></li></ul></div><span></span></div><div class="la-cp-phone">';
		$this->screen( $this->has_image( $s['image2'] ) ? $s['image2'] : $s['image'] );
		echo '<ul><li></li><li></li><li></li></ul></div></div><div class="la-cp-text"><h2>' . esc_html( $s['title'] ) . '</h2>';
		if ( $s['text'] !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $s['items'] ) {
			echo '<ul class="la-cp-points">';
			foreach ( (array) $s['items'] as $item ) {
				echo '<li>' . Icons::get( (string) ( $item['icon'] ?? '' ) ?: 'check', 24 ) . '<span><strong>' . esc_html( $item['title'] ?? '' ) . '</strong>' . esc_html( $item['text'] ?? '' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		if ( $s['apps'] ) {
			echo Course::downloads( Course::player() ); // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div></div>';
		$this->close();
	}

	private function screen( $image ): void {
		echo '<div class="la-cp-video">';
		$this->image( $image, '', 'medium_large' );
		echo '<span class="la-window-play">' . Icons::get( 'play', 24 ) . '</span><i></i></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
