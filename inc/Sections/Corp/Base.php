<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Sections\Section;

defined( 'ABSPATH' ) || exit;

/** Base of the sections for company websites. Styles and script: corporate.css and corporate.js. */
abstract class Base extends Section {

	/** Fields between the heading and the background. */
	abstract protected function own_fields(): array;

	public function asset(): string {
		return 'corporate';
	}

	public function fields(): array {
		return array(
			'kicker' => array( 'text', __( 'Small line above the title', 'loyalaxis' ), '' ),
			'title'  => array( 'text', __( 'Title. Words between *asterisks* are highlighted.', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
		) + $this->own_fields() + array(
			'tone' => array( 'select', __( 'Background', 'loyalaxis' ), 'plain', self::tones() ),
			'main' => array( 'toggle', __( 'This is the title of the page (H1)', 'loyalaxis' ), false ),
		);
	}

	protected static function tones(): array {
		return array(
			'plain' => __( 'Plain', 'loyalaxis' ),
			'tint'  => __( 'Tinted', 'loyalaxis' ),
			'grid'  => __( 'Drawing grid', 'loyalaxis' ),
			'deep'  => __( 'Dark, in both modes', 'loyalaxis' ),
		);
	}

	public function sizes(): array {
		return array( '--corp-radius' => array( __( 'Corner rounding', 'loyalaxis' ), 0, 48, 'px' ) );
	}

	protected static function column_sizes(): array {
		return array(
			'--corp-cols' => array( __( 'Number of columns', 'loyalaxis' ), 1, 6, '' ),
			'--corp-gap'  => array( __( 'Space between the items', 'loyalaxis' ), 0, 64, 'px' ),
		);
	}

	protected function start( array $s, string $class = '' ): void {
		$tone = isset( self::tones()[ $s['tone'] ] ) ? $s['tone'] : 'plain';
		echo '<section class="la-sec la-sec-' . esc_attr( $this->id() ) . ' corp tone-' . esc_attr( $tone . ( $class !== '' ? ' ' . $class : '' ) ) . '"><div class="la-container">';
	}

	/** Escaped title with the words between asterisks marked. */
	protected static function mark( string $title ): string {
		return preg_replace( '/\*([^*]+)\*/u', '<em>$1</em>', esc_html( $title ) );
	}

	protected function heading( array $s, string $link_text = '', string $link = '' ): void {
		if ( $s['title'] . $s['text'] === '' ) {
			return;
		}
		$tag = $s['main'] || ( $this->first && $this->opens_page() ) ? 'h1' : 'h2';
		echo '<div class="corp-head">';
		if ( $s['kicker'] !== '' ) {
			echo '<p class="corp-kicker">' . esc_html( $s['kicker'] ) . '</p>';
		}
		if ( $s['title'] !== '' ) {
			echo "<$tag>" . self::mark( $s['title'] ) . "</$tag>"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		if ( $s['text'] !== '' ) {
			echo '<p class="corp-lead">' . esc_html( $s['text'] ) . '</p>';
		}
		$this->link( $link_text, $link );
		echo '</div>';
	}

	protected function link( string $text, string $url ): void {
		if ( $text !== '' && $url !== '' ) {
			echo '<a class="corp-link" href="' . esc_url( self::url( $url ) ) . '">' . esc_html( $text ) . Icons::get( 'arrow', 20 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}

	protected function buttons( array $s ): void {
		if ( ( $s['button'] ?? '' ) . ( $s['button2'] ?? '' ) === '' ) {
			return;
		}
		echo '<div class="corp-actions">';
		$this->button( (string) ( $s['button'] ?? '' ), (string) ( $s['url'] ?? '' ) );
		$this->button( (string) ( $s['button2'] ?? '' ), (string) ( $s['url2'] ?? '' ), 'la-btn is-outline' );
		echo '</div>';
	}

	/** @return string[] The lines of a text field that are not empty. */
	protected static function lines( string $text ): array {
		return array_values( array_filter( array_map( 'trim', explode( "\n", $text ) ), 'strlen' ) );
	}

	/** Rows of a repeater with every key present. */
	protected function rows( array $s, string $key = 'items' ): array {
		$empty = array();
		foreach ( $this->fields()[ $key ][3] as $name => $field ) {
			$empty[ $name ] = $field[2] ?? '';
		}

		return array_map( static function ( $row ) use ( $empty ) {
			return array_merge( $empty, array_filter( (array) $row, static function ( $value ) {
				return $value !== null;
			} ) );
		}, array_values( (array) $s[ $key ] ) );
	}

	/** Two pictures on top of each other with a handle between them. */
	protected function comparison( $before, $after, string $before_label = '', string $after_label = '', int $start = 50 ): void {
		$start = max( 0, min( 100, $start ) );
		echo '<figure class="corp-compare" data-corp-compare="' . esc_attr( (string) $start ) . '" style="--at:' . esc_attr( (string) $start ) . '%">';
		$this->image( $after, $after_label );
		echo '<div class="corp-compare-top">';
		$this->image( $before, $before_label );
		echo '</div><span class="corp-compare-line" aria-hidden="true">' . Icons::get( 'chevron', 18 ) . Icons::get( 'chevron', 18 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<input type="range" min="0" max="100" value="' . esc_attr( (string) $start ) . '" aria-label="' . esc_attr__( 'Move the border between the two pictures', 'loyalaxis' ) . '" hidden>';
		if ( $before_label . $after_label !== '' ) {
			echo '<figcaption><span>' . esc_html( $before_label ) . '</span><span>' . esc_html( $after_label ) . '</span></figcaption>';
		}
		echo '</figure>';
	}
}
