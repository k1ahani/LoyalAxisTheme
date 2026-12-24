<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Panel under the account link: account pages for customers, a login form for guests. It is
 * requested when a visitor opens it, so cached pages hold no names and no security tokens.
 *
 * Accounts belong to WooCommerce and to the LoyalAxis login settings. The core describes the
 * enabled methods through the `loyalaxis_login` filter; without it only the password form shows.
 */
final class AccountMenu {

	const ACTION = 'loyalaxis_account';

	public static function boot(): void {
		add_action( 'wp_ajax_' . self::ACTION, array( __CLASS__, 'respond' ) );
		add_action( 'wp_ajax_nopriv_' . self::ACTION, array( __CLASS__, 'respond' ) );
	}

	public static function enabled(): bool {
		return Options::get( 'header_account_menu' ) && class_exists( 'WooCommerce' );
	}

	public static function respond(): void {
		nocache_headers();
		$back  = isset( $_POST['back'] ) ? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['back'] ) ), '' ) : '';
		$login = is_user_logged_in() ? array() : self::login();
		ob_start();
		get_template_part( 'template-parts/account-menu', null, array( 'login' => $login, 'links' => self::links(), 'back' => $back ) );
		wp_send_json( array(
			'html'  => ob_get_clean(),
			'login' => array_diff_key( $login, array_flip( array( 'methods', 'register_url', 'lost_url' ) ) ),
			'i18n'  => array(
				'sent'    => __( 'Enter the code we sent you.', 'loyalaxis' ),
				/* translators: %s: number of seconds */
				'wait'    => __( 'Send again in %s seconds', 'loyalaxis' ),
				'again'   => __( 'Send the code again', 'loyalaxis' ),
				'error'   => __( 'That did not work. Please try again.', 'loyalaxis' ),
				'number'  => __( 'Enter a valid phone number.', 'loyalaxis' ),
			),
		) );
	}

	private static function login(): array {
		return (array) apply_filters( 'loyalaxis_login', array(
			'methods'      => array( 'password' ),
			'register_url' => get_option( 'woocommerce_enable_myaccount_registration' ) === 'yes' ? wc_get_page_permalink( 'myaccount' ) : '',
			'lost_url'     => wc_lostpassword_url(),
		) );
	}

	/** Pages of My Account with an icon, in the order the shop has set. */
	private static function links(): array {
		$icons = array( 'dashboard' => 'grid', 'orders' => 'list', 'downloads' => 'device', 'edit-address' => 'pin', 'payment-methods' => 'card', 'edit-account' => 'user', 'customer-logout' => 'logout' );
		$links = array();
		foreach ( is_user_logged_in() ? wc_get_account_menu_items() : array() as $endpoint => $label ) {
			if ( isset( $icons[ $endpoint ] ) ) {
				$links[] = array( wc_get_account_endpoint_url( $endpoint ), wp_strip_all_tags( $label ), $icons[ $endpoint ] );
			}
		}

		return (array) apply_filters( 'loyalaxis_account_links', $links );
	}
}
