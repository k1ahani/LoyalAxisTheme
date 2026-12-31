<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/** Settings as CSS custom properties, plus the @font-face rules of the one chosen family and of local digits. */
final class Css {

	public static function build(): string {
		$font  = self::font();
		$rules = '';
		foreach ( Schema::css_vars() as $key => $var ) {
			$rules .= $var['name'] . ':' . Options::get( $key ) . $var['unit'] . ';';
		}

		$shapes = array( 'square' => '0', 'pill' => '99px' );
		$rules .= '--la-btn-r:' . ( $shapes[ Options::get( 'btn_shape' ) ] ?? 'min(var(--la-radius),14px)' ) . ';';

		$digits = self::digits();
		$stack  = ( $digits !== '' ? '"LA Digits",' : '' ) . $font['stack'];

		return $digits . $font['face'] . self::slogan_font( $font['face'] ) . ':root{' . $rules . '--la-font:' . $stack . '}' . Palettes::css() . self::elementor() . trim( (string) Options::get( 'custom_css' ) );
	}

	/**
	 * A 2 KB font that draws 0-9 in their Persian or Arabic shape. The text itself keeps ordinary
	 * digits, so prices, quantities and form values stay what scripts and gateways expect.
	 */
	private static function digits(): string {
		$script = Theme::digits();
		if ( $script === '' || Options::get( 'digits' ) !== 'local' ) {
			return '';
		}

		return '@font-face{font-family:"LA Digits";src:url("' . esc_url_raw( LOYALAXIS_URI . '/assets/fonts/digits-' . $script . '.woff' ) . '") format("woff");font-weight:100 900;font-display:swap;unicode-range:U+30-39}';
	}

	/**
	 * Elementor's global colors and fonts follow the theme until someone changes them in
	 * Elementor's Site Settings.
	 */
	private static function elementor(): string {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return '';
		}
		$kit      = (array) get_post_meta( (int) get_option( 'elementor_active_kit' ), '_elementor_page_settings', true );
		$colors   = array_map( 'strtoupper', array_column( (array) ( $kit['system_colors'] ?? array() ), 'color', '_id' ) );
		$defaults = array( 'primary' => '#6EC1E4', 'secondary' => '#54595F', 'text' => '#7A7A7A', 'accent' => '#61CE70' );
		$fonts    = array_unique( array_filter( array_column( (array) ( $kit['system_typography'] ?? array() ), 'typography_font_family' ) ) );
		$rules    = '';
		if ( ! array_diff_assoc( $colors, $defaults ) ) {
			$rules .= '--e-global-color-primary:var(--la-primary);--e-global-color-secondary:var(--la-secondary);--e-global-color-text:var(--la-text);--e-global-color-accent:var(--la-btn);';
		}
		if ( ! array_diff( $fonts, array( 'Roboto', 'Roboto Slab' ) ) ) {
			foreach ( array_keys( $defaults ) as $name ) {
				$rules .= '--e-global-typography-' . $name . '-font-family:var(--la-font);';
			}
		}

		return $rules === '' ? '' : 'body[class*="elementor-kit-"]{' . $rules . '}';
	}

	/** Archivo for the slogan, unless the whole website uses it already. */
	private static function slogan_font( string $loaded ): string {
		if ( Options::get( 'slogan_font' ) !== 'archivo' || trim( (string) Options::get( 'slogan_text' ) ) === '' || strpos( $loaded, '"Archivo"' ) !== false ) {
			return '';
		}

		return self::archivo()['face'];
	}

	/** Style attribute of a panel in a color of its own, with a text color that is readable on it. */
	public static function panel( string $color ): string {
		$color = sanitize_hex_color( $color );

		return $color ? ' style="--hero:' . esc_attr( $color ) . ';--hero-ink:' . esc_attr( self::ink( $color ) ) . '"' : '';
	}

	/** Black or white, whichever is readable on the color. */
	public static function ink( string $hex ): string {
		return Palettes::ink( $hex );
	}

	private static function face( string $family, string $url, string $weight ): string {
		return '@font-face{font-family:"' . $family . '";src:url("' . esc_url_raw( $url ) . '") format("woff2");font-weight:' . $weight . ';font-style:normal;font-display:swap}';
	}

	/** @return array{face:string,stack:string,preload:string} */
	private static function archivo( string $system = 'sans-serif' ): array {
		$dir   = LOYALAXIS_URI . '/assets/fonts/';
		$url   = $dir . 'archivo-latin.woff2';
		$range = static function ( $face, $range ) {
			return str_replace( 'font-display:swap', 'font-display:swap;unicode-range:' . $range, $face );
		};

		return array(
			'face'    => $range( self::face( 'Archivo', $url, '400 800' ), 'U+0-FF,U+131,U+152-153,U+2BB-2BC,U+2C6,U+2DA,U+2DC,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD' )
				. $range( self::face( 'Archivo', $dir . 'archivo-latin-ext.woff2', '400 800' ), 'U+100-130,U+132-151,U+154-2BA,U+2BD-2C5,U+2C7-2CC,U+2CE-2D7,U+2DD-2FF,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+20A0-20AB,U+20AD-20C4,U+2113' ),
			'stack'   => 'Archivo,' . $system,
			'preload' => $url,
		);
	}

	/** @return array{face:string,stack:string,preload:string} */
	public static function font(): array {
		$system = 'system-ui,-apple-system,"Segoe UI",Roboto,"Noto Sans",Tahoma,sans-serif';
		$choice = Options::get( Theme::digits() !== '' ? 'font_fa' : 'font_latin' );
		// A font that an earlier version offered and this one no longer has.
		if ( Theme::digits() !== '' && $choice !== 'system' ) {
			$choice = 'vazirmatn';
		}
		$dir    = LOYALAXIS_URI . '/assets/fonts/';

		if ( $choice === 'vazirmatn' ) {
			$url = $dir . 'vazirmatn-variable.woff2';

			return array( 'face' => self::face( 'Vazirmatn', $url, '100 900' ), 'stack' => 'Vazirmatn,' . $system, 'preload' => $url );
		}
		if ( $choice === 'archivo' ) {
			return self::archivo( $system );
		}
		if ( $choice === 'custom' && Options::get( 'font_custom_url' ) ) {
			$url = Options::get( 'font_custom_url' );

			return array( 'face' => self::face( 'LoyalAxis Custom', $url, '100 900' ), 'stack' => '"LoyalAxis Custom",' . $system, 'preload' => $url );
		}
		if ( $choice === 'serif' ) {
			return array( 'face' => '', 'stack' => 'Charter,"Bitstream Charter","Sitka Text",Cambria,Georgia,serif', 'preload' => '' );
		}

		return array( 'face' => '', 'stack' => $system, 'preload' => '' );
	}
}
