<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Css;

defined( 'ABSPATH' ) || exit;

/** Opening with large photo panels side by side, one per kind of customer. The panel being pointed at grows. */
final class Duo extends Section {

	public function id(): string {
		return 'duo';
	}

	public function title(): string {
		return __( 'Opening with photo panels', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-columns';
	}

	public function opens_page(): bool {
		return true;
	}

	public function fields(): array {
		return array(
			'kicker'  => array( 'text', __( 'Small line above the title', 'loyalaxis' ), '' ),
			'title'   => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'    => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2' => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'    => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
			'items'   => array( 'repeater', __( 'Panels', 'loyalaxis' ), array(), array(
				'title'  => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'url'    => array( 'url', __( 'Link', 'loyalaxis' ) ),
				'image'  => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'alt'    => array( 'text', __( 'What the image shows', 'loyalaxis' ) ),
				'color'  => array( 'color', __( 'Background color', 'loyalaxis' ) ),
				'link1'  => array( 'text', __( 'Quick link 1', 'loyalaxis' ) ),
				'url1'   => array( 'url', __( 'Address of quick link 1', 'loyalaxis' ) ),
				'link2'  => array( 'text', __( 'Quick link 2', 'loyalaxis' ) ),
				'url2'   => array( 'url', __( 'Address of quick link 2', 'loyalaxis' ) ),
				'link3'  => array( 'text', __( 'Quick link 3', 'loyalaxis' ) ),
				'url3'   => array( 'url', __( 'Address of quick link 3', 'loyalaxis' ) ),
			) ),
		);
	}

	protected function render( array $s ): void {
		$tag = $this->first ? 'h1' : 'h2';
		$this->open();
		echo '<div class="la-duo-head"><div>';
		if ( $s['kicker'] !== '' ) {
			echo '<span class="la-kicker">' . esc_html( $s['kicker'] ) . '</span>';
		}
		if ( $s['title'] !== '' ) {
			echo "<$tag>" . esc_html( $s['title'] ) . "</$tag>"; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div><div>';
		if ( $s['text'] !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		if ( $s['button'] . $s['button2'] !== '' ) {
			echo '<div class="la-hero-actions">';
			$this->button( $s['button'], $s['url'] );
			$this->button( $s['button2'], $s['url2'], 'la-btn is-outline' );
			echo '</div>';
		}
		echo '</div></div><div class="la-duo">';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'title', 'text', 'url', 'image', 'alt', 'color', 'link1', 'url1', 'link2', 'url2', 'link3', 'url3' ), '' );
			echo '<div class="la-duo-panel"' . Css::panel( (string) $item['color'] ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput
			// Both photos are in view when the page opens, so none of them is lazy loaded.
			$this->image( $item['image'], (string) $item['alt'], 'large' );
			echo '<div class="la-duo-text"><h2><a href="' . esc_url( self::url( (string) $item['url'] ) ) . '">' . esc_html( $item['title'] ) . Icons::get( 'arrow', 26 ) . '</a></h2>'; // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $item['text'] !== '' ) {
				echo '<p>' . esc_html( $item['text'] ) . '</p>';
			}
			$links = '';
			foreach ( array( 1, 2, 3 ) as $n ) {
				if ( $item[ "link$n" ] !== '' ) {
					$links .= '<li><a href="' . esc_url( self::url( (string) $item[ "url$n" ] ) ) . '">' . esc_html( $item[ "link$n" ] ) . '</a></li>';
				}
			}
			echo $links !== '' ? '<ul>' . $links . '</ul>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</div></div>';
		}
		echo '</div>';
		$this->close();
	}
}
