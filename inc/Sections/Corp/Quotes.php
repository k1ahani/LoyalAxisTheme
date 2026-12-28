<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Comments of clients: one at a time in large type, or all beside each other. */
final class Quotes extends Base {

	public function id(): string {
		return 'corp-quotes';
	}

	public function title(): string {
		return __( 'Company: what clients say', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-testimonial';
	}

	protected function own_fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'stage', array( 'stage' => __( 'One at a time, large', 'loyalaxis' ), 'wall' => __( 'All beside each other', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Comments', 'loyalaxis' ), array(), array(
				'text'  => array( 'textarea', __( 'Comment', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'role'  => array( 'text', __( 'Role and company', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Photo', 'loyalaxis' ) ),
				'stars' => array( 'number', __( 'Stars, 1 to 5 (0: none)', 'loyalaxis' ), 0 ),
			) ),
		);
	}

	public function sizes(): array {
		return self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items = $this->rows( $s );
		if ( ! $items ) {
			return;
		}
		$stage = $s['layout'] === 'stage' && count( $items ) > 1;
		$this->start( $s, $stage ? 'c-stage' : 'c-wall' );
		$this->heading( $s );
		echo '<div class="corp-quotes"' . ( $stage ? ' data-corp-quotes' : ' data-la-steps' ) . '>';
		foreach ( $items as $item ) {
			$stars = max( 0, min( 5, (int) $item['stars'] ) );
			echo '<figure>';
			if ( $stars ) {
				/* translators: %s: number of stars out of five */
				echo '<div class="corp-stars" role="img" aria-label="' . esc_attr( sprintf( __( '%s of 5 stars', 'loyalaxis' ), number_format_i18n( $stars ) ) ) . '">' . str_repeat( Icons::get( 'star', 18 ), $stars ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '<blockquote>' . nl2br( esc_html( $item['text'] ) ) . '</blockquote><figcaption>';
			if ( $this->has_image( $item['image'] ) ) {
				$this->image( $item['image'], '', 'thumbnail' );
			} else {
				echo '<span class="corp-initial" aria-hidden="true">' . esc_html( mb_substr( trim( $item['title'] ), 0, 1 ) ) . '</span>';
			}
			echo '<span><strong>' . esc_html( $item['title'] ) . '</strong><small>' . esc_html( $item['role'] ) . '</small></span></figcaption></figure>';
		}
		echo '</div>';
		$this->close();
	}
}
