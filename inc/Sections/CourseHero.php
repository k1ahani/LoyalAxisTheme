<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Woo\Course;

defined( 'ABSPATH' ) || exit;

/** Opening of a course website: a headline on notebook paper, a course search, and a photo in a player window. */
final class CourseHero extends Section {

	public function id(): string {
		return 'course-hero';
	}

	public function title(): string {
		return __( 'Course website banner', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-play-o';
	}

	public function opens_page(): bool {
		return true;
	}

	public function fields(): array {
		return array(
			'title'   => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'mark'    => array( 'text', __( 'Words of the title to highlight', 'loyalaxis' ), '' ),
			'text'    => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'search'  => array( 'toggle', __( 'Course search', 'loyalaxis' ), true ),
			'ids'     => array( 'categories', __( 'Categories below the search', 'loyalaxis' ), array() ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'image'   => array( 'image', __( 'Image', 'loyalaxis' ), '' ),
			'note'    => array( 'text', __( 'Text on the paper note', 'loyalaxis' ), '' ),
			'lessons' => array( 'toggle', __( 'First lessons of a featured course beside the image', 'loyalaxis' ), true ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	/** The title with the chosen words marked, as escaped HTML. */
	private static function marked( string $title, string $mark ): string {
		$at = $mark !== '' ? mb_strpos( $title, $mark ) : false;
		if ( $at === false ) {
			return esc_html( $title );
		}

		return esc_html( mb_substr( $title, 0, $at ) ) . '<mark>' . esc_html( $mark ) . '</mark>' . esc_html( mb_substr( $title, $at + mb_strlen( $mark ) ) );
	}

	protected function render( array $s ): void {
		$tag  = $this->first ? 'h1' : 'h2';
		$list = $s['lessons'] ? $this->lessons() : '';
		$this->open( $this->has_image( $s['image'] ) ? '' : 'is-plain' );
		echo '<div class="la-ch"><div class="la-ch-text">';
		echo "<$tag>" . self::marked( (string) $s['title'], (string) $s['mark'] ) . "</$tag>"; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $s['text'] !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $s['search'] ) {
			echo '<form class="la-ch-search" role="search" action="' . esc_url( home_url( '/' ) ) . '"><label class="screen-reader-text" for="la-ch-search">' . esc_html__( 'Search the courses', 'loyalaxis' ) . '</label>' . Icons::get( 'search', 22 ) . '<input id="la-ch-search" type="search" name="s" placeholder="' . esc_attr__( 'What do you want to learn?', 'loyalaxis' ) . '" enterkeyhint="search"><input type="hidden" name="post_type" value="product"><button class="la-btn" type="submit">' . esc_html__( 'Search', 'loyalaxis' ) . '</button></form>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		$chips = Courses::categories( (array) $s['ids'] );
		if ( $chips ) {
			echo '<ul class="la-ch-chips">';
			foreach ( $chips as $chip ) {
				echo '<li><a href="' . esc_url( $chip['url'] ) . '">' . Icons::get( $chip['icon'], 18 ) . esc_html( $chip['name'] ) . '</a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		if ( $s['button'] !== '' ) {
			echo '<div class="la-hero-actions">';
			$this->button( (string) $s['button'], (string) $s['url'] );
			echo '</div>';
		}
		echo '</div>';
		if ( $this->has_image( $s['image'] ) ) {
			echo '<div class="la-ch-scene' . ( $list !== '' ? ' has-lessons' : '' ) . '"><div class="la-window"><span class="la-window-bar" aria-hidden="true"><i></i><i></i><i></i></span><div class="la-window-media">';
			$this->image( $s['image'], '', 'large' );
			echo '<span class="la-window-play" aria-hidden="true">' . Icons::get( 'play', 34 ) . '</span></div><span class="la-window-line" aria-hidden="true"><i></i></span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo $list; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $s['note'] !== '' ) {
				echo '<p class="la-ch-note">' . esc_html( $s['note'] ) . '</p>';
			}
			echo '</div>';
		}
		echo '</div>';
		$this->close();
	}

	/** The first chapter of a featured course that has lessons; grey lines in the preview of a template. */
	private function lessons(): string {
		$found = Courses::with_lessons( array( 'source' => 'featured', 'ids' => array() ) );
		if ( ! $found ) {
			return \LoyalAxisTheme\Preview::template() ? '<div class="la-ch-lessons is-empty" aria-hidden="true"><b></b><i></i><i></i><i></i></div>' : '';
		}
		list( $product, $courses ) = $found;
		$chapter                   = $courses[0]['chapters'][0];
		$html                      = '';
		foreach ( array_slice( $chapter['lessons'], 0, 3 ) as $lesson ) {
			$html .= '<li>' . Icons::get( Course::type( (string) $lesson['type'] )[0], 17 ) . '<span>' . esc_html( $lesson['title'] ) . '</span></li>';
		}

		return '<a class="la-ch-lessons" href="' . esc_url( $product->get_permalink() ) . '"><small>' . esc_html( $product->get_name() ) . '</small><strong>' . esc_html( $chapter['title'] ) . '</strong><ul>' . $html . '</ul></a>';
	}
}
