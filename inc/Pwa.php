<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Turns on the LoyalAxis PWA module for the public website. The module normally adds its
 * manifest, service worker and install banner to panel pages only; it hands them over through
 * the `loyalaxis_pwa` filter as callables named enqueue, head and footer.
 */
final class Pwa {

	public static function boot(): void {
		add_action( 'wp', array( __CLASS__, 'attach' ) );
	}

	public static function attach(): void {
		if ( ! Options::get( 'pwa_enabled' ) || Theme::is_panel_page() || Preview::active() ) {
			return;
		}
		$parts = apply_filters( 'loyalaxis_pwa', array() );
		foreach ( array( 'enqueue' => 'wp_enqueue_scripts', 'head' => 'wp_head', 'footer' => 'wp_footer' ) as $part => $hook ) {
			if ( ! empty( $parts[ $part ] ) && is_callable( $parts[ $part ] ) && ( $part !== 'footer' || Options::get( 'pwa_banner' ) ) ) {
				add_action( $hook, $parts[ $part ] );
			}
		}
	}
}
