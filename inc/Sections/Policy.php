<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Text of a legal page in parts, with a table of contents that follows the reader. */
final class Policy extends Section {

	public function id(): string {
		return 'policy';
	}

	public function title(): string {
		return __( 'Legal page: text with contents', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-table-of-contents';
	}

	public function fields(): array {
		return array(
			'layout'     => array( 'select', __( 'Design', 'loyalaxis' ), 'contents', array( 'contents' => __( 'Table of contents beside the text', 'loyalaxis' ), 'plain' => __( 'Text only', 'loyalaxis' ), 'folded' => __( 'Parts that open on click', 'loyalaxis' ) ) ),
			'numbers'    => array( 'toggle', __( 'Number the parts', 'loyalaxis' ), true ),
			'print'      => array( 'toggle', __( 'Show a print button', 'loyalaxis' ), true ),
			'items'      => array( 'repeater', __( 'Parts', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'body'  => array( 'textarea', __( 'Text. Lines that start with a hyphen become a list.', 'loyalaxis' ) ),
				'note'  => array( 'textarea', __( 'Highlighted note', 'loyalaxis' ) ),
			) ),
			'help_title' => array( 'text', __( 'Title of the contact box', 'loyalaxis' ), '' ),
			'help_text'  => array( 'textarea', __( 'Text of the contact box', 'loyalaxis' ), '' ),
			'button'     => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'        => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
		);
	}

	private static function body( string $text ): string {
		$text = preg_replace_callback( '/(?:^[ \t]*-[ \t]+.+(?:\R|\z))+/mu', static function ( $list ) {
			return "\n<ul>" . preg_replace( '/^[ \t]*-[ \t]+(.+)$/mu', '<li>$1</li>', trim( $list[0] ) ) . "</ul>\n\n";
		}, $text );

		return wp_kses_post( wpautop( (string) $text ) );
	}

	protected function render( array $s ): void {
		static $count = 0;
		$prefix = 'la-part-' . ( ++$count > 1 ? $count . '-' : '' );
		$items  = array_values( (array) $s['items'] );
		$aside  = $s['layout'] === 'contents' && count( $items ) > 1;
		$this->open( 'is-' . $s['layout'] . ( $s['numbers'] ? ' has-numbers' : '' ) . ( $aside ? '' : ' is-single' ) );
		echo '<div class="la-policy">';
		if ( $aside ) {
			echo '<nav class="la-policy-nav" data-la-contents aria-label="' . esc_attr__( 'On this page', 'loyalaxis' ) . '"><strong>' . esc_html__( 'On this page', 'loyalaxis' ) . '</strong><ol>';
			foreach ( $items as $i => $item ) {
				echo '<li><a href="#' . esc_attr( $prefix . ( $i + 1 ) ) . '">' . esc_html( $item['title'] ?? '' ) . '</a></li>';
			}
			echo '</ol>';
			$this->print_button( $s );
			echo '</nav>';
		}
		echo '<div class="la-policy-text">';
		foreach ( $items as $i => $item ) {
			$item += array_fill_keys( array( 'icon', 'title', 'body', 'note' ), '' );
			$id    = esc_attr( $prefix . ( $i + 1 ) );
			$head  = ( $item['icon'] !== '' ? '<span>' . Icons::get( $item['icon'], 24 ) . '</span>' : '' ) . '<h2>' . esc_html( $item['title'] ) . '</h2>';
			$text  = self::body( (string) $item['body'] ) . ( $item['note'] !== '' ? '<p class="la-policy-note">' . Icons::get( 'info', 20 ) . '<span>' . nl2br( esc_html( $item['note'] ) ) . '</span></p>' : '' );
			if ( $s['layout'] === 'folded' ) {
				echo '<details id="' . $id . '"' . ( $i === 0 ? ' open' : '' ) . '><summary>' . $head . Icons::get( 'chevron', 20 ) . '</summary><div>' . $text . '</div></details>'; // phpcs:ignore WordPress.Security.EscapeOutput
			} else {
				echo '<article id="' . $id . '"><header>' . $head . '</header>' . $text . '</article>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
		}
		if ( $s['help_title'] !== '' || $s['help_text'] !== '' ) {
			echo '<aside class="la-policy-help"><span>' . Icons::get( 'support', 28 ) . '</span><div><h2>' . esc_html( $s['help_title'] ) . '</h2><p>' . esc_html( $s['help_text'] ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			$this->button( (string) $s['button'], (string) $s['url'] );
			echo '</aside>';
		}
		if ( ! $aside ) {
			$this->print_button( $s );
		}
		echo '</div></div>';
		$this->close();
	}

	private function print_button( array $s ): void {
		if ( $s['print'] ) {
			echo '<button type="button" class="la-policy-print" data-la-print hidden>' . Icons::get( 'printer', 18 ) . esc_html__( 'Print this page', 'loyalaxis' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
