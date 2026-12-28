<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Base of every page section. */
abstract class Section {

	/** Whether this is the first section of the page, whose image must not be lazy loaded. */
	protected $first = false;

	abstract public function id(): string;

	abstract public function title(): string;

	/** Elementor icon class. */
	public function icon(): string {
		return 'eicon-section';
	}

	/**
	 * Key => array( type, label, default, choices|fields ).
	 * Types: text, textarea, image, url, icon, number, color, toggle, select, categories, repeater.
	 */
	abstract public function fields(): array;

	abstract protected function render( array $s ): void;

	/** False when the output depends on the visitor or on data that changes, such as products. */
	public function is_static(): bool {
		return true;
	}

	/** Style sheet and script of assets/ that the section needs besides sections.css and sections.js. */
	public function asset(): string {
		return '';
	}

	/** Whether the section opens a page: its title is the h1 and its image is loaded first. */
	public function opens_page(): bool {
		return false;
	}

	/**
	 * Sizes that can differ by screen width in Elementor: CSS property => array( label, min, max, unit ).
	 * The style sheet reads the property and has the default.
	 */
	public function sizes(): array {
		return array();
	}

	public function output( array $settings, bool $first = false ): void {
		$this->first = $first;
		$defaults    = array();
		foreach ( $this->fields() as $key => $field ) {
			$defaults[ $key ] = $field[2] ?? ( $field[0] === 'repeater' ? array() : '' );
		}
		$this->render( array_merge( $defaults, $settings ) );
	}

	protected function open( string $class = '', array $s = array() ): void {
		$tint = ! empty( $s['tint'] ) ? ' is-tinted' : '';
		echo '<section class="la-sec la-sec-' . esc_attr( $this->id() . ( $class !== '' ? ' ' . $class : '' ) . $tint ) . '"><div class="la-container">';
	}

	protected function close(): void {
		echo '</div></section>';
	}

	protected function head( array $s, string $link_text = '', string $link = '' ): void {
		if ( ( $s['title'] ?? '' ) === '' && ( $s['text'] ?? '' ) === '' ) {
			return;
		}
		echo '<div class="la-sec-head"><div>';
		if ( ( $s['title'] ?? '' ) !== '' ) {
			echo '<h2>' . esc_html( $s['title'] ) . '</h2>';
		}
		if ( ( $s['text'] ?? '' ) !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		echo '</div>';
		if ( $link !== '' && $link_text !== '' ) {
			echo '<a class="la-more" href="' . esc_url( $link ) . '">' . esc_html( $link_text ) . Icons::get( 'chevron', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
	}

	/** A template that is only previewed still has unresolved @links. */
	protected static function url( string $url ): string {
		return $url === '' || $url[0] === '@' ? '#' : $url;
	}

	protected function button( string $text, string $url, string $class = 'la-btn' ): void {
		if ( $text !== '' ) {
			echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( self::url( $url ) ) . '">' . esc_html( $text ) . '</a>';
		}
	}

	/** @param string|array $image Address, or array( id, url ) from the media library. */
	protected function image( $image, string $alt = '', string $size = 'large' ): void {
		$id   = is_array( $image ) ? (int) ( $image['id'] ?? 0 ) : 0;
		$url  = is_array( $image ) ? (string) ( $image['url'] ?? '' ) : (string) $image;
		$load = $this->first ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy' );
		if ( $id && wp_attachment_is_image( $id ) ) {
			echo wp_get_attachment_image( $id, $size, false, $load + ( $alt !== '' ? array( 'alt' => $alt ) : array() ) );
		} elseif ( $url !== '' ) {
			echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" decoding="async"';
			foreach ( $load as $name => $value ) {
				echo ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
			}
			echo '>';
		}
	}

	protected function has_image( $image ): bool {
		return is_array( $image ) ? ! empty( $image['url'] ) || ! empty( $image['id'] ) : (string) $image !== '';
	}
}
