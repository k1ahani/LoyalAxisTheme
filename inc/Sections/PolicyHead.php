<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Dates;
use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Top of a legal page: title, date, main points, and links to the other legal pages. */
final class PolicyHead extends Section {

	public function id(): string {
		return 'policy-head';
	}

	public function title(): string {
		return __( 'Legal page: header', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-header';
	}

	public function fields(): array {
		return array(
			'badge'   => array( 'icon', __( 'Icon', 'loyalaxis' ), 'shield' ),
			'title'   => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'    => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'updated' => array( 'toggle', __( 'Show when the page was last changed', 'loyalaxis' ), true ),
			'motif'   => array( 'icon', __( 'Background pattern', 'loyalaxis' ), '' ),
			'items'   => array( 'repeater', __( 'Main points', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'links'   => array( 'repeater', __( 'Links to the legal pages', 'loyalaxis' ), array(), array(
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
		);
	}

	/** The date and the current link depend on the page that shows it. */
	public function is_static(): bool {
		return false;
	}

	protected function render( array $s ): void {
		$page = (int) get_queried_object_id();
		$here = $page ? (string) get_permalink( $page ) : '';
		$this->open();
		if ( $s['links'] ) {
			echo '<nav class="la-policy-tabs" aria-label="' . esc_attr__( 'Legal pages', 'loyalaxis' ) . '">';
			foreach ( (array) $s['links'] as $link ) {
				$link += array( 'title' => '', 'url' => '' );
				$url   = self::url( (string) $link['url'] );
				echo '<a href="' . esc_url( $url ) . '"' . ( $here !== '' && untrailingslashit( $url ) === untrailingslashit( $here ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $link['title'] ) . '</a>';
			}
			echo '</nav>';
		}
		echo '<header class="la-policy-head">';
		Hero::motif( (string) $s['motif'] );
		if ( $s['badge'] !== '' ) {
			echo '<span class="la-policy-badge">' . Icons::get( $s['badge'], 34 ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<div><h1>' . esc_html( $s['title'] ) . '</h1>' . ( $s['text'] !== '' ? wp_kses_post( wpautop( $s['text'] ) ) : '' );
		$time = $s['updated'] && $page ? (int) get_post_modified_time( 'U', true, $page ) : 0;
		if ( $time > 0 ) {
			/* translators: %s: date */
			echo '<p class="la-policy-date">' . Icons::get( 'calendar', 18 ) . esc_html( sprintf( __( 'Last changed on %s', 'loyalaxis' ), Dates::format( $time ) ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div></header>';
		if ( $s['items'] ) {
			echo '<ul class="la-policy-points">';
			foreach ( (array) $s['items'] as $item ) {
				$item += array_fill_keys( array( 'icon', 'title', 'text' ), '' );
				echo '<li><span>' . Icons::get( $item['icon'] !== '' ? $item['icon'] : 'check', 24 ) . '</span><div><h2>' . esc_html( $item['title'] ) . '</h2><p>' . esc_html( $item['text'] ) . '</p></div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		$this->close();
	}
}
