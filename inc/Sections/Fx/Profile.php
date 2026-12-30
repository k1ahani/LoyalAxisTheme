<?php

namespace LoyalAxisTheme\Sections\Fx;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Opening of a personal website: photo, name, occupation, facts and contact links. */
final class Profile extends Base {

	public function id(): string {
		return 'fx-profile';
	}

	public function title(): string {
		return __( 'Personal: profile', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-person';
	}

	public function opens_page(): bool {
		return true;
	}

	protected function own_fields(): array {
		return array(
			'image'   => array( 'image', __( 'Photo', 'loyalaxis' ) ),
			'status'  => array( 'text', __( 'Short note on the photo, such as "Free from May"', 'loyalaxis' ), '' ),
			'button'  => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'     => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'button2' => array( 'text', __( 'Second button', 'loyalaxis' ), '' ),
			'url2'    => array( 'url', __( 'Second button link', 'loyalaxis' ), '' ),
			'items'   => array( 'repeater', __( 'Contact details and facts', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Text', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
		);
	}

	protected function render( array $s ): void {
		$this->start( $s, 'fx' . ( $this->first ? ' c-opening' : '' ) );
		$image = $this->has_image( $s['image'] );
		echo '<div class="fx-profile' . ( $image ? ' has-image' : '' ) . '">';
		if ( $image ) {
			echo '<figure>';
			$this->image( $s['image'], str_replace( '*', '', $s['title'] ) );
			echo $s['status'] !== '' ? '<figcaption>' . esc_html( $s['status'] ) . '</figcaption>' : '';
			echo '</figure>';
		}
		echo '<div class="corp-hero">';
		$this->heading( $s );
		$items = $this->rows( $s );
		if ( $items ) {
			echo '<ul class="fx-facts">';
			foreach ( $items as $item ) {
				$text = '<span>' . esc_html( $item['title'] ) . '</span>';
				echo '<li>' . Icons::get( $item['icon'] !== '' ? $item['icon'] : 'check', 20 ) . ( $item['url'] !== '' ? '<a href="' . esc_url( self::url( $item['url'] ) ) . '">' . $text . '</a>' : $text ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
		}
		$this->buttons( $s );
		echo '</div></div>';
		$this->close();
	}
}
