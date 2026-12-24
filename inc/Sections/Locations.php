<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Branches with address, hours, and a map that loads when the visitor asks for it. */
final class Locations extends Section {

	public function id(): string {
		return 'locations';
	}

	public function title(): string {
		return __( 'Branches and map', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-google-maps';
	}

	public function fields(): array {
		return array(
			'title' => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'items' => array( 'repeater', __( 'Branches', 'loyalaxis' ), array(), array(
				'title'   => array( 'text', __( 'Name', 'loyalaxis' ) ),
				'address' => array( 'textarea', __( 'Address', 'loyalaxis' ) ),
				'phone'   => array( 'text', __( 'Phone number', 'loyalaxis' ) ),
				'hours'   => array( 'textarea', __( 'Opening hours, one per line', 'loyalaxis' ) ),
				'image'   => array( 'image', __( 'Image', 'loyalaxis' ) ),
				'map'     => array( 'text', __( 'Embed address of the map', 'loyalaxis' ) ),
				'url'     => array( 'url', __( 'Link for directions', 'loyalaxis' ) ),
			) ),
			'tint'  => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	/** People paste the whole embed code as well as its address. */
	private static function map( string $value ): string {
		$value = preg_match( '/src=["\']([^"\']+)/', $value, $found ) ? html_entity_decode( $found[1] ) : trim( $value );

		return strpos( $value, 'https://' ) === 0 ? $value : '';
	}

	protected function render( array $s ): void {
		$this->open( '', $s );
		$this->head( $s );
		echo '<ul class="la-locations la-n' . count( (array) $s['items'] ) . '">';
		foreach ( (array) $s['items'] as $item ) {
			$item += array_fill_keys( array( 'title', 'address', 'phone', 'hours', 'image', 'map', 'url' ), '' );
			$map   = self::map( (string) $item['map'] );
			$tel   = \LoyalAxisTheme\Elements::tel( (string) $item['phone'] );
			echo '<li><div class="la-map">';
			$this->image( $item['image'] );
			if ( $map !== '' ) {
				echo '<button type="button" class="la-btn" data-la-map="' . esc_url( $map ) . '" data-title="' . esc_attr( $item['title'] ) . '">' . Icons::get( 'pin', 20 ) . esc_html__( 'Show the map', 'loyalaxis' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
			} elseif ( ! $this->has_image( $item['image'] ) ) {
				echo Icons::get( 'pin', 64 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</div><div class="la-location"><h3>' . esc_html( $item['title'] ) . '</h3><ul>';
			$rows = array_filter( array(
				'pin'   => nl2br( esc_html( $item['address'] ) ),
				'phone' => $tel !== '' ? '<a href="' . esc_url( 'tel:' . $tel ) . '"><bdi>' . esc_html( $item['phone'] ) . '</bdi></a>' : '',
				'clock' => nl2br( esc_html( $item['hours'] ) ),
			) );
			foreach ( $rows as $icon => $html ) {
				echo '<li>' . Icons::get( $icon, 20 ) . '<div>' . $html . '</div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</ul>';
			if ( $item['url'] !== '' ) {
				$this->button( __( 'Directions', 'loyalaxis' ), $item['url'], 'la-btn is-outline' );
			}
			echo '</div></li>';
		}
		echo '</ul>';
		$this->close();
	}
}
