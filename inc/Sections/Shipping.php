<?php

namespace LoyalAxisTheme\Sections;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Shipping methods by destination, and the hours in which orders leave with the current round marked. */
final class Shipping extends Section {

	public function id(): string {
		return 'shipping';
	}

	public function title(): string {
		return __( 'Shipping methods', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-shipping';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'source' => array( 'select', __( 'Methods', 'loyalaxis' ), 'list', array( 'list' => __( 'The list below', 'loyalaxis' ), 'shop' => __( 'Shipping zones of WooCommerce', 'loyalaxis' ) ) ),
			'items'  => array( 'repeater', __( 'Shipping methods', 'loyalaxis' ), array(), array(
				'icon'  => array( 'icon', __( 'Icon', 'loyalaxis' ) ),
				'title' => array( 'text', __( 'Destination', 'loyalaxis' ) ),
				'text'  => array( 'text', __( 'Shipping method', 'loyalaxis' ) ),
				'note'  => array( 'textarea', __( 'Note', 'loyalaxis' ) ),
			) ),
			'rounds_title' => array( 'text', __( 'Title of the dispatch hours', 'loyalaxis' ), '' ),
			'rounds' => array( 'textarea', __( 'Dispatch hours, one round per line, for example 12-15', 'loyalaxis' ), '' ),
			'after'  => array( 'textarea', __( 'Note below the hours', 'loyalaxis' ), '' ),
			'button' => array( 'text', __( 'Button text', 'loyalaxis' ), '' ),
			'url'    => array( 'url', __( 'Button link', 'loyalaxis' ), '' ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	/** Rows of array( start, end ) in minutes after midnight. Lines that are not a time range are left out. */
	public static function rounds( string $text ): array {
		$text = strtr( $text, array_combine( array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' ), array_merge( range( 0, 9 ), range( 0, 9 ) ) ) );
		$list = array();
		foreach ( explode( "\n", $text ) as $line ) {
			if ( preg_match( '/^\s*(\d{1,2})(?::(\d{2}))?\s*[-–—]\s*(\d{1,2})(?::(\d{2}))?\s*$/u', $line, $m ) ) {
				$start = (int) $m[1] * 60 + (int) ( $m[2] ?? 0 );
				$end   = (int) $m[3] * 60 + (int) ( $m[4] ?? 0 );
				if ( $start < $end && $end <= 1440 ) {
					$list[] = array( $start, $end );
				}
			}
		}
		sort( $list );

		return $list;
	}

	private static function clock( int $minutes ): string {
		return $minutes % 60 ? sprintf( '%d:%02d', intdiv( $minutes, 60 ), $minutes % 60 ) : (string) intdiv( $minutes, 60 );
	}

	/** Enabled methods of the shipping zones, in the shape of the list. */
	private static function zones(): array {
		if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
			return array();
		}
		$items = array();
		$rest  = new \WC_Shipping_Zone( 0 );
		foreach ( \WC_Shipping_Zones::get_zones() as $zone ) {
			$items[] = array( $zone['zone_name'], $zone['shipping_methods'] );
		}
		$items[] = array( __( 'Other places', 'loyalaxis' ), $rest->get_shipping_methods( true ) );
		$list    = array();
		foreach ( $items as list( $name, $methods ) ) {
			$titles = array();
			foreach ( $methods as $method ) {
				if ( $method->is_enabled() ) {
					$titles[] = $method->get_title();
				}
			}
			if ( $titles ) {
				$list[] = array( 'icon' => $list ? 'truck' : 'pin', 'title' => $name, 'text' => implode( ' · ', array_unique( $titles ) ), 'note' => '' );
			}
		}

		return $list;
	}

	protected function render( array $s ): void {
		$items  = $s['source'] === 'shop' ? self::zones() : array();
		$items  = $items ?: (array) $s['items'];
		$rounds = self::rounds( (string) $s['rounds'] );
		if ( ! $items && ! $rounds ) {
			return;
		}
		$this->open( '', $s );
		$this->head( $s );
		echo '<div class="la-ship' . ( $rounds ? ' has-rounds' : '' ) . '"><ul class="la-ship-list">';
		foreach ( $items as $item ) {
			$item += array_fill_keys( array( 'icon', 'title', 'text', 'note' ), '' );
			echo '<li><span class="la-ship-icon">' . Icons::get( $item['icon'] !== '' ? $item['icon'] : 'truck', 34 ) . '</span><div><span>' . esc_html( $item['title'] ) . '</span><h3>' . esc_html( $item['text'] ) . '</h3>' . ( $item['note'] !== '' ? '<p>' . nl2br( esc_html( $item['note'] ) ) . '</p>' : '' ) . '</div></li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		if ( $rounds ) {
			$this->hours( $s, $rounds );
		}
		echo '</div>';
		if ( $s['button'] !== '' ) {
			echo '<div class="la-hero-actions">';
			$this->button( $s['button'], $s['url'], 'la-btn is-outline' );
			echo '</div>';
		}
		$this->close();
	}

	/** The page may come from a cache, so sections.js marks the current round with the shop's own time. */
	private function hours( array $s, array $rounds ): void {
		/* translators: 1: start, 2: end of a time range, for example 12 to 15 */
		$range = __( '%1$s to %2$s', 'loyalaxis' );
		$data  = array(
			'data-la-rounds' => wp_json_encode( $rounds ),
			'data-offset'    => (string) ( wp_timezone()->getOffset( new \DateTimeImmutable() ) / 60 ),
			/* translators: %s: time range */
			'data-now'       => __( 'Orders are leaving now: %s', 'loyalaxis' ),
			/* translators: %s: time range */
			'data-next'      => __( 'Next round today: %s', 'loyalaxis' ),
			/* translators: %s: time range */
			'data-tomorrow'  => __( 'Next round tomorrow: %s', 'loyalaxis' ),
		);
		echo '<div class="la-rounds"';
		foreach ( $data as $name => $value ) {
			echo ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
		}
		echo '>';
		if ( $s['rounds_title'] !== '' ) {
			echo '<h3>' . Icons::get( 'clock', 22 ) . esc_html( $s['rounds_title'] ) . '</h3>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<p class="la-rounds-now" hidden></p><ol>';
		foreach ( $rounds as list( $start, $end ) ) {
			echo '<li style="flex-grow:' . (int) ( $end - $start ) . '"><i></i><span>' . esc_html( sprintf( $range, self::clock( $start ), self::clock( $end ) ) ) . '</span></li>';
		}
		echo '</ol>';
		if ( $s['after'] !== '' ) {
			echo '<p>' . nl2br( esc_html( $s['after'] ) ) . '</p>';
		}
		echo '</div>';
	}
}
