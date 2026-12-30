<?php

namespace LoyalAxisTheme\Sections\Fx;

defined( 'ABSPATH' ) || exit;

/** A line of large words that moves with the scrolling of the page. */
final class Marquee extends Base {

	public function id(): string {
		return 'fx-marquee';
	}

	public function title(): string {
		return __( 'Creative: moving words', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-animation-text';
	}

	public function fields(): array {
		return array(
			'words'   => array( 'textarea', __( 'Words, one per line', 'loyalaxis' ), __( "Design\nBrand\nFilm\nWeb", 'loyalaxis' ) ),
			'outline' => array( 'toggle', __( 'Every second word as an outline', 'loyalaxis' ), true ),
			'tone'    => array( 'select', __( 'Background', 'loyalaxis' ), 'plain', self::tones() ),
		);
	}

	protected function own_fields(): array {
		return array();
	}

	protected function render( array $s ): void {
		$words = self::lines( (string) $s['words'] );
		if ( ! $words ) {
			return;
		}
		$this->start( $s, 'fx' );
		echo '<div class="fx-marquee' . ( $s['outline'] ? ' has-outline' : '' ) . '" data-fx-marquee>';
		// The copies fill wide screens and are not read out.
		for ( $i = 0; $i < 4; $i++ ) {
			echo '<p' . ( $i ? ' aria-hidden="true"' : '' ) . '><span>' . implode( '</span><span>', array_map( 'esc_html', count( $words ) % 2 ? array_merge( $words, $words ) : $words ) ) . '</span></p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
		$this->close();
	}
}
