<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Palettes;

defined( 'ABSPATH' ) || exit;

/**
 * Light and dark appearance. The html element carries data-la-scheme="light|dark". A short inline
 * script sets it before anything is drawn, so a cached page never shows the wrong colors first.
 */
final class Scheme {

	const STORAGE = 'la-scheme';

	public static function boot(): void {
		add_filter( 'language_attributes', array( __CLASS__, 'attribute' ), 10, 2 );
		add_action( 'wp_head', array( __CLASS__, 'script' ), 0 );
	}

	public static function can_switch(): bool {
		return (bool) Options::get( 'scheme_toggle' );
	}

	/** For visitors without JavaScript, and until the script has run. */
	public static function attribute( string $attributes, string $doctype ): string {
		$scheme = (string) Options::get( 'scheme_default' );

		return $doctype !== 'html' || is_admin() || $scheme === 'system' || Theme::is_panel_page() ? $attributes : $attributes . ' data-la-scheme="' . esc_attr( $scheme ) . '"';
	}

	public static function script(): void {
		if ( Theme::is_panel_page() ) {
			return;
		}
		$colors = array( Palettes::colors( 'light' )['header_bg'], Palettes::colors( 'dark' )['header_bg'] );
		$scheme = (string) Options::get( 'scheme_default' );
		// The browser's address bar takes the color of the header.
		echo '<meta name="theme-color" content="' . esc_attr( $colors[ $scheme === 'dark' ? 1 : 0 ] ) . '">' . "\n";
		if ( ! Palettes::has_dark() ) {
			return;
		}
		?>
<script>
window.loyalaxisScheme=function(d,m,c,s,k){function g(){try{return s?localStorage.getItem(k):""}catch(e){}}
function a(){var v=g()||<?php echo wp_json_encode( $scheme ); ?>;v=v==="system"?m.matches?"dark":"light":v;d.setAttribute("data-la-scheme",v);var t=document.querySelector('meta[name="theme-color"]');t&&(t.content=c[v]);return v}
a();m.addEventListener("change",a);return{now:function(){return d.getAttribute("data-la-scheme")},set:function(v){try{localStorage.setItem(k,v)}catch(e){}s=1;return a()}}}(document.documentElement,matchMedia("(prefers-color-scheme:dark)"),<?php echo wp_json_encode( array( 'light' => $colors[0], 'dark' => $colors[1] ) ); ?>,<?php echo self::can_switch() ? 1 : 0; ?>,<?php echo wp_json_encode( self::STORAGE ); ?>);
</script>
		<?php
	}

	/** The switch in the header. Both icons are printed; the style sheet shows the one that applies. */
	public static function toggle(): void {
		if ( ! self::can_switch() ) {
			return;
		}
		echo '<button type="button" class="la-act la-scheme" data-la-scheme-switch aria-label="' . esc_attr__( 'Dark appearance', 'loyalaxis' ) . '" aria-pressed="false">' . Icons::get( 'moon' ) . Icons::get( 'sun' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
