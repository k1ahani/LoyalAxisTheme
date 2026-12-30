<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Payment methods beside a drawn bank card. */
final class Payments extends Section {

	public function id(): string {
		return 'payments';
	}

	public function title(): string {
		return __( 'Payment methods', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-credit-card';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'source' => array( 'select', __( 'Methods', 'loyalaxis' ), 'list', array( 'list' => __( 'The list below', 'loyalaxis' ), 'shop' => __( 'Active payment methods of WooCommerce', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Payment methods', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'image' => array( 'image', __( 'Logo instead of the icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Title', 'loyalaxis' ) ),
				'text'  => array( 'textarea', __( 'Text', 'loyalaxis' ) ),
			) ),
			'color'  => array( 'color', __( 'Background color', 'loyalaxis' ), '' ),
			'motif'  => array( 'icon', __( 'Symbol on the card', 'loyalaxis' ), '' ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	/** Enabled gateways, in the shape of the list. Whether one is offered for an order is decided at checkout. */
	private static function gateways(): array {
		if ( ! function_exists( 'WC' ) || ! WC()->payment_gateways() ) {
			return array();
		}
		$list = array();
		foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
			if ( $gateway->enabled === 'yes' ) {
				$list[] = array( 'icon' => in_array( $gateway->id, array( 'bacs', 'cheque' ), true ) ? 'transfer' : ( $gateway->id === 'cod' ? 'box' : 'card' ), 'title' => wp_strip_all_tags( $gateway->get_title() ), 'text' => wp_strip_all_tags( $gateway->get_description() ) );
			}
		}

		return $list;
	}

	protected function render( array $s ): void {
		$items = $s['source'] === 'shop' ? self::gateways() : array();
		$items = $items ?: (array) $s['items'];
		if ( ! $items ) {
			return;
		}
		$this->open();
		echo '<div class="la-pay"' . \LoyalAxisTheme\Settings\Css::panel( (string) $s['color'] ) . '><div class="la-pay-side">'; // phpcs:ignore WordPress.Security.EscapeOutput
		if ( $s['title'] !== '' ) {
			echo '<h2>' . esc_html( $s['title'] ) . '</h2>';
		}
		if ( $s['text'] !== '' ) {
			echo '<p>' . esc_html( $s['text'] ) . '</p>';
		}
		$this->button( (string) $s['button'], (string) $s['url'] );
		echo '<div class="la-pay-card" aria-hidden="true"><b></b><i></i><i></i><i></i><i></i>' . Icons::get( $s['motif'] !== '' ? $s['motif'] : 'card', 56 ) . '</div></div><ul>'; // phpcs:ignore WordPress.Security.EscapeOutput
		foreach ( $items as $item ) {
			$item += array_fill_keys( array( 'icon', 'image', 'title', 'text' ), '' );
			echo '<li><span class="la-pay-icon">';
			if ( $this->has_image( $item['image'] ) ) {
				$this->image( $item['image'], '', 'thumbnail' );
			} else {
				echo Icons::get( $item['icon'] !== '' ? $item['icon'] : 'card', 30 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			echo '</span><div><h3>' . esc_html( $item['title'] ) . '</h3>' . ( $item['text'] !== '' ? '<p>' . nl2br( esc_html( $item['text'] ) ) . '</p>' : '' ) . '</div></li>';
		}
		echo '</ul></div>';
		$this->close();
	}
}
