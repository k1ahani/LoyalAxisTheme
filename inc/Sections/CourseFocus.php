<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Woo\Course;

defined( 'ABSPATH' ) || exit;

/** One course as an open notebook: cover and price on one page, its table of contents on the other. */
final class CourseFocus extends Section {

	const CHAPTERS = 5;

	public function id(): string {
		return 'course-focus';
	}

	public function title(): string {
		return __( 'One course with its chapters', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-table-of-contents';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'source' => Products::source_field(),
			'ids'    => array( 'categories', __( 'From these categories', 'loyalaxis' ), array() ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	protected function render( array $s ): void {
		$found = Courses::with_lessons( $s );
		if ( ! $found && Preview::template() ) {
			$sample = Products::find( $s + array( 'count' => 1 ) );
			$found  = $sample ? array( reset( $sample ), array() ) : null;
		}
		// Without a course in the LMS there are no chapters to show.
		if ( ! $found ) {
			return;
		}
		list( $product, $courses ) = $found;
		$url                       = $product->get_id() ? $product->get_permalink() : '#';

		$this->open( '', $s );
		$this->head( $s );
		echo '<article class="la-notebook"><div class="la-notebook-page"><a class="la-notebook-cover" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . Course::cover( $product, $courses, false ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<h3><a href="' . esc_url( $url ) . '">' . esc_html( $product->get_name() ) . '</a></h3>';
		$text = trim( wp_strip_all_tags( $product->get_short_description() ) );
		if ( $text !== '' ) {
			echo '<p>' . esc_html( wp_html_excerpt( $text, 190, '…' ) ) . '</p>';
		}
		echo '<div class="la-notebook-buy"><span class="price">' . wp_kses_post( $product->get_price_html() ) . '</span>';
		$this->button( $s['button'] !== '' ? (string) $s['button'] : __( 'See the course', 'loyalaxis' ), $url );
		echo '</div></div><div class="la-notebook-page is-ruled">';
		if ( $courses ) {
			$this->contents( $courses, $url );
		} else {
			echo '<h4>' . esc_html__( 'Chapters', 'loyalaxis' ) . '</h4><p class="la-notebook-hint">' . esc_html__( 'The chapters you add to this course in the LMS are listed here.', 'loyalaxis' ) . '</p><div class="la-notebook-lines" aria-hidden="true"><i></i><i></i><i></i><i></i></div>';
		}
		echo '</div></article>';
		$this->close();
	}

	private function contents( array $courses, string $url ): void {
		$totals   = Course::totals( $courses );
		$chapters = array_merge( ...array_column( $courses, 'chapters' ) );
		echo '<h4>' . esc_html__( 'Chapters', 'loyalaxis' ) . '<small>' . esc_html( Course::count_lessons( $totals['lessons'] ) . ( $totals['duration'] ? ' · ' . Course::duration( (int) $totals['duration'] ) : '' ) ) . '</small></h4><ol>';
		foreach ( array_slice( $chapters, 0, self::CHAPTERS ) as $i => $chapter ) {
			echo '<li><b aria-hidden="true">' . esc_html( number_format_i18n( $i + 1 ) ) . '</b><span>' . esc_html( $chapter['title'] ) . '</span><small>' . esc_html( Course::count_lessons( count( $chapter['lessons'] ) ) ) . '</small></li>';
		}
		echo '</ol>';
		$more = count( $chapters ) - self::CHAPTERS;
		if ( $more > 0 ) {
			/* translators: %s: number of chapters */
			echo '<a class="la-more" href="' . esc_url( $url . '#la-curriculum' ) . '">' . esc_html( sprintf( _n( '%s more chapter', '%s more chapters', $more, 'loyalaxis' ), number_format_i18n( $more ) ) ) . Icons::get( 'chevron', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
