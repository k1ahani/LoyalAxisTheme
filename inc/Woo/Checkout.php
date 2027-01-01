<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Assets;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Cart and checkout in steps: cart, address, delivery, payment. The steps are one WooCommerce
 * checkout form, so validation, gateways and order creation stay with WooCommerce.
 *
 * Saved addresses, the map and the city list come from the LoyalAxis core through filters:
 *   loyalaxis_addresses( array, user id )       saved addresses
 *   loyalaxis_save_address( user id, address )  action, adds an address to the customer
 *   loyalaxis_skip_address( order )             action, the customer does not want the address saved
 *   loyalaxis_delete_address( bool, user id, address id )
 *   loyalaxis_map( array )                      map library, tiles and geocoder
 *   loyalaxis_order_point_meta( key )           order meta that holds the map point
 */
final class Checkout {

	const PARTS = array( 'first_name', 'last_name', 'company', 'phone', 'country', 'state', 'city', 'address_1', 'address_2', 'postcode' );

	public static function boot(): void {
		add_filter( 'pre_render_block', array( __CLASS__, 'replace_blocks' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ), 25 );
		add_action( 'woocommerce_before_cart', array( __CLASS__, 'cart_steps' ), 5 );
		add_filter( 'woocommerce_update_order_review_fragments', array( __CLASS__, 'fragments' ) );
		add_action( 'woocommerce_checkout_create_order', array( __CLASS__, 'save_point' ) );
		add_action( 'woocommerce_checkout_order_processed', array( __CLASS__, 'save_address' ), 20, 3 );
	}

	public static function enabled(): bool {
		return (bool) Options::get( 'checkout_steps' );
	}

	/** The block versions cannot be split into steps, so their pages show the classic form. */
	public static function replace_blocks( $html, array $block ) {
		if ( $html !== null || ! self::enabled() || is_admin() || wp_is_json_request() ) {
			return $html;
		}
		if ( $block['blockName'] === 'woocommerce/cart' ) {
			return do_shortcode( '[woocommerce_cart]' );
		}
		if ( $block['blockName'] === 'woocommerce/checkout' ) {
			return do_shortcode( '[woocommerce_checkout]' );
		}

		return $html;
	}

	public static function enqueue(): void {
		if ( ! is_cart() && ! is_checkout() ) {
			return;
		}
		Assets::style( 'checkout', array( 'loyalaxis', 'loyalaxis-woo' ) );
		if ( ! self::enabled() ) {
			return;
		}
		if ( is_cart() ) {
			wp_enqueue_script( 'wc-cart' );
			Assets::script( 'checkout', array( 'jquery', 'loyalaxis-theme' ) );
		} elseif ( ! is_order_received_page() && ! is_checkout_pay_page() ) {
			wp_enqueue_script( 'wc-checkout' );
			Assets::script( 'checkout', array( 'jquery', 'loyalaxis-theme' ) );
			wp_localize_script( 'loyalaxis-checkout', 'loyalaxisCheckout', array(
				'cities'    => rest_url( 'loyalaxis/v1/cities' ),
				'map'       => Options::get( 'checkout_map' ) ? (object) apply_filters( 'loyalaxis_map', array() ) : new \stdClass(),
				'addresses' => self::addresses(),
				'delete'    => rest_url( 'loyalaxis/v1/address' ),
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'lang'      => substr( determine_locale(), 0, 2 ),
				'i18n'      => array(
					'failed'    => __( 'That did not work. Please try again.', 'loyalaxis' ),
					'required'  => __( 'Fill in this field', 'loyalaxis' ),
					'email'     => __( 'Enter a valid email address', 'loyalaxis' ),
					'choose'    => __( 'Choose an option', 'loyalaxis' ),
					'tick'      => __( 'Tick this box to continue', 'loyalaxis' ),
					'phone'     => __( 'Enter a valid phone number', 'loyalaxis' ),
					'postcode'  => __( 'Enter a valid postcode', 'loyalaxis' ),
					'incomplete' => __( 'Complete these fields to continue:', 'loyalaxis' ),
					'shipping'  => __( 'Choose a delivery method to continue.', 'loyalaxis' ),
					'noShipping' => __( 'There is no delivery method for this address. Check the address or contact us.', 'loyalaxis' ),
					'pointSaved' => __( 'The point is saved with your order. Type the address in the form below.', 'loyalaxis' ),
					'locating'  => __( 'Finding your location…', 'loyalaxis' ),
					'denied'    => __( 'The browser did not share your location. Place the pin yourself.', 'loyalaxis' ),
					'looking'   => __( 'Reading the address…', 'loyalaxis' ),
					'notFound'  => __( 'No address was found here. You can still use this point and type the address.', 'loyalaxis' ),
					'noMap'     => __( 'The map could not be loaded. Type the address instead.', 'loyalaxis' ),
					'searching' => __( 'Searching…', 'loyalaxis' ),
					'change'    => __( 'Change address', 'loyalaxis' ),
					'loadingMap' => __( 'Loading the map…', 'loyalaxis' ),
					'confirm'   => __( 'Delete this address?', 'loyalaxis' ),
				),
			) );
		}
	}

	public static function addresses(): array {
		if ( ! Options::get( 'checkout_addresses' ) || ! is_user_logged_in() ) {
			return array();
		}
		$list = apply_filters( 'loyalaxis_addresses', null, get_current_user_id() );
		if ( is_array( $list ) ) {
			return array_values( $list );
		}

		// Without the LoyalAxis core a customer has the one address WooCommerce stores.
		$customer = new \WC_Customer( get_current_user_id() );
		$address  = array_intersect_key( $customer->get_billing(), array_flip( self::PARTS ) );

		return ( $address['address_1'] ?? '' ) !== '' ? array( $address + array( 'id' => 'wc', 'label' => '', 'is_default' => true ) ) : array();
	}

	public static function map_available(): bool {
		return Options::get( 'checkout_map' ) && ! empty( apply_filters( 'loyalaxis_map', array() )['js'] );
	}

	/** Progress bar. Finished steps are links or buttons back to that step. */
	public static function steps( string $current ): void {
		$steps = array(
			'cart'     => array( __( 'Cart', 'loyalaxis' ), 'cart' ),
			'address'  => array( __( 'Address', 'loyalaxis' ), 'pin' ),
			'delivery' => array( __( 'Delivery', 'loyalaxis' ), 'truck' ),
			'payment'  => array( __( 'Payment', 'loyalaxis' ), 'card' ),
		);
		$at    = array_search( $current, array_keys( $steps ), true );
		echo '<ol class="la-steps" data-la-steps>';
		foreach ( array_keys( $steps ) as $i => $key ) {
			$state = $i < $at ? 'done' : ( $i === $at ? 'current' : 'next' );
			$body  = Icons::get( $steps[ $key ][1], 20 ) . '<span>' . esc_html( $steps[ $key ][0] ) . '</span>';
			echo '<li data-step="' . esc_attr( $key ) . '" class="is-' . esc_attr( $state ) . '"' . ( $state === 'current' ? ' aria-current="step"' : '' ) . '>';
			echo $key === 'cart' && $current !== 'cart' ? '<a href="' . esc_url( wc_get_cart_url() ) . '">' . $body . '</a>' : '<button type="button"' . ( $current === 'cart' ? ' disabled' : ' data-la-go="' . esc_attr( $key ) . '"' ) . '>' . $body . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '</li>';
		}
		echo '</ol>';
	}

	public static function cart_steps(): void {
		if ( self::enabled() ) {
			self::steps( 'cart' );
		}
	}

	/**
	 * Address fields a plugin makes required although the settings of the country do not.
	 * WooCommerce's address script follows only those settings and would show them as optional.
	 */
	public static function forced_fields(): string {
		$locale = WC()->countries->get_country_locale();
		$names  = array();
		foreach ( array( 'billing', 'shipping' ) as $type ) {
			$country = (string) WC()->checkout()->get_value( $type . '_country' );
			foreach ( (array) WC()->checkout()->get_checkout_fields( $type ) as $name => $field ) {
				$key  = substr( $name, strlen( $type ) + 1 );
				$rule = array_merge( $locale['default'][ $key ] ?? array(), $locale[ $country ][ $key ] ?? array() );
				if ( ! empty( $field['required'] ) && empty( $rule['required'] ) && empty( $rule['hidden'] ) ) {
					$names[] = $name;
				}
			}
		}

		return implode( ',', $names );
	}

	/** Saved addresses above the form fields. */
	public static function address_picker(): void {
		// Some plugins take the address out of the checkout, for example for downloads and services.
		if ( ! isset( WC()->checkout()->get_checkout_fields( 'billing' )['billing_address_1'] ) ) {
			return;
		}
		$addresses = self::addresses();
		$names     = WC()->countries->get_countries();
		if ( $addresses ) {
			echo '<fieldset class="la-addresses"><legend>' . esc_html__( 'Deliver to', 'loyalaxis' ) . '</legend>';
			foreach ( $addresses as $i => $address ) {
				$state = WC()->countries->get_states( $address['country'] ?? '' )[ $address['state'] ?? '' ] ?? ( $address['state'] ?? '' );
				$line  = implode( '، ', array_filter( array( $state, $address['city'] ?? '', $address['address_1'] ?? '', $address['address_2'] ?? '' ) ) );
				if ( strpos( determine_locale(), 'fa' ) !== 0 && strpos( determine_locale(), 'ar' ) !== 0 ) {
					$line = str_replace( '، ', ', ', $line );
				}
				$title = ( $address['label'] ?? '' ) !== '' ? $address['label'] : ( ( $address['city'] ?? '' ) !== '' ? $address['city'] : ( $names[ $address['country'] ?? '' ] ?? '' ) );
				echo '<label class="la-address"><input type="radio" name="la_address" value="' . esc_attr( $i ) . '"' . checked( ! empty( $address['is_default'] ), true, false ) . '><span><strong>' . esc_html( $title ) . '</strong><span>' . esc_html( html_entity_decode( $line ) ) . '</span></span>'
				     . ( empty( $address['can_delete'] ) ? '' : '<button type="button" class="la-address-delete" data-la-address-delete="' . esc_attr( $address['id'] ) . '" aria-label="' . esc_attr( sprintf( /* translators: %s: name of a saved address */ __( 'Delete %s', 'loyalaxis' ), $title ) ) . '">' . Icons::get( 'close', 18 ) . '</button>' ) // phpcs:ignore WordPress.Security.EscapeOutput
				     . '</label>';
			}
			echo '<label class="la-address is-new"><input type="radio" name="la_address" value="new"><span><strong>' . esc_html__( 'New address', 'loyalaxis' ) . '</strong></span></label></fieldset>';
		}
		if ( self::map_available() ) {
			echo '<button type="button" class="la-btn is-outline la-map-open" data-la-map>' . Icons::get( 'pin', 20 ) . esc_html__( 'Choose on the map', 'loyalaxis' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
			echo '<div class="la-map-done" data-la-map-done hidden><span class="la-map-done-mark">' . Icons::get( 'check', 20 ) . '</span><div tabindex="-1"><strong>' . esc_html__( 'Location saved on the map', 'loyalaxis' ) . '</strong><span data-la-map-place></span></div><button type="button" class="la-btn is-outline" data-la-map>' . esc_html__( 'Change location', 'loyalaxis' ) . '</button></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '<input type="hidden" name="la_lat"><input type="hidden" name="la_lng">';
	}

	public static function save_option(): void {
		if ( isset( WC()->checkout()->get_checkout_fields( 'billing' )['billing_address_1'] ) && is_user_logged_in() && Options::get( 'checkout_addresses' ) && has_action( 'loyalaxis_save_address' ) ) {
			echo '<div class="la-save-address" data-la-save><label><input type="checkbox" name="la_save_address" value="1" checked> ' . esc_html__( 'Save this address for my next orders', 'loyalaxis' ) . '</label><label>' . esc_html__( 'Name of the address', 'loyalaxis' ) . '<input type="text" name="la_address_label" maxlength="60" placeholder="' . esc_attr__( 'Home, office…', 'loyalaxis' ) . '"></label></div>';
		}
	}

	public static function map_dialog(): void {
		if ( ! self::map_available() ) {
			return;
		}
		\LoyalAxisTheme\Elements::dialog_open( 'la-map-dialog', __( 'Choose on the map', 'loyalaxis' ), 'la-drawer la-map-dialog' );
		?>
		<form class="la-search" data-la-map-search>
			<?php echo Icons::get( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<input type="search" aria-label="<?php esc_attr_e( 'Search for a street or neighborhood', 'loyalaxis' ); ?>" placeholder="<?php esc_attr_e( 'Search for a street or neighborhood', 'loyalaxis' ); ?>">
		</form>
		<div class="la-map" data-la-map-canvas></div>
		<p class="la-map-note" role="status" data-la-map-note><?php esc_html_e( 'Move the pin to the delivery address.', 'loyalaxis' ); ?></p>
		<div class="la-map-actions">
			<button type="button" class="la-btn is-outline" data-la-map-locate><?php echo Icons::get( 'locate', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'My location', 'loyalaxis' ); ?></button>
			<button type="button" class="la-btn" data-la-map-use><?php esc_html_e( 'Use this address', 'loyalaxis' ); ?></button>
		</div>
		<?php
		\LoyalAxisTheme\Elements::dialog_close();
	}

	/** Coupon field in the summary. WooCommerce's own form stays above the steps for visitors without JavaScript. */
	public static function coupon(): void {
		if ( wc_coupons_enabled() ) {
			echo '<div class="la-coupon" data-la-coupon hidden><label for="la-coupon-code">' . esc_html__( 'Discount code', 'loyalaxis' ) . '</label><div><input type="text" id="la-coupon-code" autocomplete="off"><button type="button" class="la-btn is-outline">' . esc_html__( 'Apply', 'loyalaxis' ) . '</button></div><p role="status"></p></div>';
		}
	}

	/** Shipping methods on the delivery step, refreshed together with the order summary. */
	public static function shipping(): string {
		ob_start();
		echo '<div class="la-shipping"' . ( WC()->cart->needs_shipping() ? ' data-needs' : '' ) . '>';
		if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) {
			echo '<table>';
			do_action( 'woocommerce_review_order_before_shipping' );
			wc_cart_totals_shipping_html();
			do_action( 'woocommerce_review_order_after_shipping' );
			echo '</table>';
		} elseif ( WC()->cart->needs_shipping() ) {
			echo '<p>' . esc_html__( 'Enter your address to see the delivery options.', 'loyalaxis' ) . '</p>';
		} else {
			echo '<p>' . esc_html__( 'This order does not need delivery.', 'loyalaxis' ) . '</p>';
		}
		echo '</div>';

		return (string) ob_get_clean();
	}

	public static function fragments( $fragments ) {
		if ( self::enabled() ) {
			$fragments['.la-shipping'] = self::shipping();
		}

		return $fragments;
	}

	private static function posted_point(): ?array {
		// WooCommerce has already checked the checkout nonce when an order is created.
		$lat = wp_unslash( $_POST['la_lat'] ?? '' ); // phpcs:ignore WordPress.Security
		$lng = wp_unslash( $_POST['la_lng'] ?? '' ); // phpcs:ignore WordPress.Security
		if ( ! is_numeric( $lat ) || ! is_numeric( $lng ) || abs( (float) $lat ) > 90 || abs( (float) $lng ) > 180 ) {
			return null;
		}

		return array( 'lat' => round( (float) $lat, 7 ), 'lng' => round( (float) $lng, 7 ) );
	}

	public static function save_point( \WC_Order $order ): void {
		$point = self::posted_point();
		if ( $point ) {
			$order->update_meta_data( apply_filters( 'loyalaxis_order_point_meta', '_loyalaxis_delivery_point' ), $point );
		}
	}

	public static function save_address( $order_id, $data, $order = null ): void {
		$order = $order instanceof \WC_Order ? $order : wc_get_order( $order_id );
		// Set to a list position when the customer picked a saved address.
		$picked = sanitize_text_field( wp_unslash( $_POST['la_address'] ?? 'new' ) ); // phpcs:ignore WordPress.Security
		if ( ! $order || ! $order->get_customer_id() || ! Options::get( 'checkout_addresses' ) || $picked !== 'new' ) {
			return;
		}
		if ( empty( $_POST['la_save_address'] ) ) { // phpcs:ignore WordPress.Security
			do_action( 'loyalaxis_skip_address', $order );
			return;
		}
		$address          = array_intersect_key( $order->get_address( 'billing' ), array_flip( self::PARTS ) );
		$address['label'] = sanitize_text_field( wp_unslash( $_POST['la_address_label'] ?? '' ) ); // phpcs:ignore WordPress.Security
		do_action( 'loyalaxis_save_address', $order->get_customer_id(), $address + (array) self::posted_point() );
	}
}
