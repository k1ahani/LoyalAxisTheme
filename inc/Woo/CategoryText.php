<?php

namespace LoyalAxisTheme\Woo;

defined( 'ABSPATH' ) || exit;

/** A long category description: its first paragraph stays above the products, the rest goes below them. */
final class CategoryText {

	private static $rest = '';

	public static function boot(): void {
		add_filter( 'woocommerce_taxonomy_archive_description_raw', array( __CLASS__, 'intro' ), 20 );
	}

	public static function intro( $text ) {
		if ( ! is_string( $text ) || ! preg_match( '/^\s*(<p\b[^>]*>.*?<\/p>)\s*(<.+)$/is', $text, $parts ) ) {
			return $text;
		}
		self::$rest = $parts[2];

		return $parts[1];
	}

	/** Prints nothing where the page shows the description in another way, such as a Theme Builder template. */
	public static function render_rest(): void {
		if ( self::$rest !== '' ) {
			echo '<div class="la-term-more">' . wc_format_content( wp_kses_post( self::$rest ) ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
			self::$rest = '';
		}
	}
}
