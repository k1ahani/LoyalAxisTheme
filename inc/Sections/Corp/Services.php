<?php

namespace LoyalAxisTheme\Sections\Corp;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Services and solutions: photo tiles of different sizes, rows, or cards. */
final class Services extends Base {

	public function id(): string {
		return 'corp-services';
	}

	public function title(): string {
		return __( 'Company: services', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-info-box';
	}

	protected function own_fields(): array {
		return array(
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'tiles', array( 'tiles' => __( 'Photo tiles', 'loyalaxis' ), 'rows' => __( 'Rows with a photo', 'loyalaxis' ), 'cards' => __( 'Cards', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Services', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
				'url'   => array( 'url', __( 'Link', 'loyalaxis' ) ),
			) ),
			'button' => array( 'text', __( 'Link below the title', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Address of that link', 'loyalaxis' ), '' ),
		);
	}

	public function sizes(): array {
		return array( '--corp-tile-h' => array( __( 'Height of the tiles', 'loyalaxis' ), 180, 560, 'px' ) ) + self::column_sizes() + parent::sizes();
	}

	protected function render( array $s ): void {
		$items  = $this->rows( $s );
		$layout = in_array( $s['layout'], array( 'tiles', 'rows', 'cards' ), true ) ? $s['layout'] : 'tiles';
		$this->start( $s );
		$this->heading( $s, (string) $s['button'], (string) $s['url'] );
		echo '<ul class="corp-services c-' . esc_attr( $layout ) . ' has-' . count( $items ) . '" data-la-steps>';
		foreach ( $items as $item ) {
			$photo = $this->has_image( $item['image'] );
			echo '<li' . ( $photo ? ' class="has-photo"' : '' ) . '>';
			if ( $photo ) {
				echo '<div class="corp-service-media">';
				$this->image( $item['image'] );
				echo '</div>';
			}
			echo '<div class="corp-service-text">' . Icons::get( (string) $item['icon'], 28 ); // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<h3>' . ( $item['url'] !== '' ? '<a href="' . esc_url( self::url( $item['url'] ) ) . '">' . esc_html( $item['title'] ) . '</a>' : esc_html( $item['title'] ) ) . '</h3>';
			echo '<p>' . esc_html( $item['text'] ) . '</p></div>' . ( $item['url'] !== '' ? '<span class="corp-go" aria-hidden="true">' . Icons::get( 'arrow', 22 ) . '</span>' : '' ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		$this->close();
	}
}
