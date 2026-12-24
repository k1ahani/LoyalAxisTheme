<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Preview;

defined( 'ABSPATH' ) || exit;

/**
 * Colors of the website. A palette fills every token for light and dark mode; a single token can
 * be changed on top of it (settings color_* and dark_*). Tokens become the CSS properties in
 * TOKENS, and colors that carry text also get a readable `-ink` counterpart.
 */
final class Palettes {

	const FALLBACK = 'loyalaxis';

	/** Token => array( CSS property, has text on it ). */
	const TOKENS = array(
		'primary'   => array( '--la-primary', true ),
		'secondary' => array( '--la-secondary', true ),
		'accent'    => array( '--la-accent', true ),
		'bg'        => array( '--la-bg', false ),
		'surface'   => array( '--la-surface', false ),
		'card'      => array( '--la-card', false ),
		'text'      => array( '--la-text', false ),
		'muted'     => array( '--la-muted', false ),
		'border'    => array( '--la-line', false ),
		'button'    => array( '--la-btn', true ),
		'link'      => array( '--la-link', false ),
		'success'   => array( '--la-success', true ),
		'warning'   => array( '--la-warning', true ),
		'error'     => array( '--la-error', true ),
		'header_bg' => array( '--la-header-bg', true ),
		'footer_bg' => array( '--la-footer-bg', true ),
	);

	/** Tokens that take over a changed color when the palette gives both the same one. */
	const FOLLOW = array( 'button' => 'primary', 'link' => 'primary', 'card' => 'bg' );

	/** Setting prefix of each scheme. */
	const SCHEMES = array( 'light' => 'color_', 'dark' => 'dark_' );

	private static $all;

	public static function labels(): array {
		return array(
			'primary'   => __( 'Main color', 'loyalaxis' ),
			'secondary' => __( 'Second color', 'loyalaxis' ),
			'accent'    => __( 'Accent color', 'loyalaxis' ),
			'bg'        => __( 'Page background', 'loyalaxis' ),
			'surface'   => __( 'Tinted areas', 'loyalaxis' ),
			'card'      => __( 'Cards and panels', 'loyalaxis' ),
			'text'      => __( 'Text', 'loyalaxis' ),
			'muted'     => __( 'Secondary text', 'loyalaxis' ),
			'border'    => __( 'Lines', 'loyalaxis' ),
			'button'    => __( 'Buttons', 'loyalaxis' ),
			'link'      => __( 'Links', 'loyalaxis' ),
			'success'   => __( 'Success', 'loyalaxis' ),
			'warning'   => __( 'Warning', 'loyalaxis' ),
			'error'     => __( 'Error', 'loyalaxis' ),
			'header_bg' => __( 'Header background', 'loyalaxis' ),
			'footer_bg' => __( 'Footer background', 'loyalaxis' ),
		);
	}

	/** Built-in palettes and those added with the `loyalaxis_palettes` filter. */
	public static function built_in(): array {
		if ( self::$all === null ) {
			self::$all = array();
			$base      = include __DIR__ . '/palette-colors.php';
			foreach ( (array) apply_filters( 'loyalaxis_palettes', $base ) as $id => $palette ) {
				$clean = self::sanitize( (array) $palette, $base[ self::FALLBACK ] );
				if ( $clean ) {
					self::$all[ sanitize_key( $id ) ] = $clean;
				}
			}
		}

		return self::$all;
	}

	/** Every palette that can be chosen, including the site's own. */
	public static function all( ?array $custom = null ): array {
		$list = self::built_in();
		foreach ( $custom ?? (array) Options::get( 'palettes_custom' ) as $palette ) {
			$list[ $palette['id'] ] = $palette;
		}

		return $list;
	}

	/** A palette with all tokens present and valid; missing ones come from $base. */
	private static function sanitize( array $palette, array $base ): array {
		$name = sanitize_text_field( (string) ( $palette['name'] ?? '' ) );
		if ( $name === '' ) {
			return array();
		}
		$clean = array( 'name' => mb_substr( $name, 0, 60 ) );
		foreach ( array_keys( self::SCHEMES ) as $scheme ) {
			foreach ( array_keys( self::TOKENS ) as $token ) {
				$clean[ $scheme ][ $token ] = sanitize_hex_color( (string) ( $palette[ $scheme ][ $token ] ?? '' ) ) ?: $base[ $scheme ][ $token ];
			}
		}

		return $clean;
	}

	/** The site's own palettes as the settings screen sends them. */
	public static function sanitize_custom( $value ): array {
		$clean = array();
		foreach ( array_slice( is_array( $value ) ? $value : array(), 0, 20 ) as $palette ) {
			$id   = sanitize_key( (string) ( $palette['id'] ?? '' ) );
			$item = strpos( $id, 'custom-' ) === 0 ? self::sanitize( (array) $palette, self::built_in()[ self::FALLBACK ] ) : array();
			if ( $item ) {
				$clean[ $id ] = array( 'id' => $id ) + $item;
			}
		}

		return array_values( $clean );
	}

	/** Colors of a scheme: the chosen palette with the single changes on top. */
	public static function colors( string $scheme, ?array $values = null ): array {
		$values  = $values ?? Options::all();
		$all     = self::all( (array) ( $values['palettes_custom'] ?? array() ) );
		$palette = $all[ $values[ 'palette_' . $scheme ] ?? '' ] ?? $all[ self::FALLBACK ];
		$own     = array();
		foreach ( array_keys( self::TOKENS ) as $token ) {
			$own[ $token ] = (string) ( $values[ self::SCHEMES[ $scheme ] . $token ] ?? '' );
		}
		foreach ( self::FOLLOW as $token => $leader ) {
			if ( $own[ $token ] === '' && $palette[ $scheme ][ $token ] === $palette[ $scheme ][ $leader ] ) {
				$own[ $token ] = $own[ $leader ];
			}
		}

		return array_merge( $palette[ $scheme ], array_filter( $own, 'strlen' ) );
	}

	/** Whether a visitor can get to see dark mode. */
	public static function has_dark(): bool {
		return Options::get( 'scheme_default' ) !== 'light' || Options::get( 'scheme_toggle' ) || Preview::active();
	}

	/** Custom properties of both schemes. */
	public static function css(): string {
		$css = ':root{color-scheme:light;' . self::rules( self::colors( 'light' ) ) . '}';
		if ( self::has_dark() ) {
			$dark = 'color-scheme:dark;' . self::rules( self::colors( 'dark' ) ) . '--la-blend:normal;--la-shade:.5;';
			$css .= ':root[data-la-scheme="dark"]{' . $dark . '}';
			if ( Options::get( 'scheme_default' ) === 'system' ) {
				// Without JavaScript the page has no data-la-scheme and follows the device.
				$css .= '@media (prefers-color-scheme:dark){:root:not([data-la-scheme]){' . $dark . '}}';
			}
		}

		return $css;
	}

	private static function rules( array $colors ): string {
		$rules = '';
		foreach ( self::TOKENS as $token => list( $property, $has_ink ) ) {
			$rules .= $property . ':' . $colors[ $token ] . ';';
			if ( $has_ink ) {
				$rules .= $property . '-ink:' . self::ink( $colors[ $token ] ) . ';';
			}
		}

		return $rules;
	}

	/** Relative luminance (WCAG). */
	public static function luminance( string $hex ): float {
		$hex = ltrim( $hex, '#' );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$light = 0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
			$c      = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
			$light += $weight * ( $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ) );
		}

		return $light;
	}

	public static function contrast( string $a, string $b ): float {
		$a = self::luminance( $a );
		$b = self::luminance( $b );

		return ( max( $a, $b ) + 0.05 ) / ( min( $a, $b ) + 0.05 );
	}

	/** White while it is readable on the color, otherwise near-black. */
	public static function ink( string $hex ): string {
		return self::contrast( $hex, '#ffffff' ) >= 4.5 ? '#ffffff' : '#14181f';
	}

	/** Everything the palette screen draws. */
	public static function for_client(): array {
		$built_in = array();
		foreach ( self::built_in() as $id => $palette ) {
			$built_in[] = array( 'id' => $id ) + $palette;
		}
		$tokens = array();
		foreach ( self::labels() as $token => $label ) {
			$tokens[] = array( 'id' => $token, 'label' => $label, 'css' => self::TOKENS[ $token ][0], 'ink' => self::TOKENS[ $token ][1] );
		}

		return array( 'built_in' => $built_in, 'tokens' => $tokens, 'prefix' => self::SCHEMES, 'follow' => self::FOLLOW, 'fallback' => self::FALLBACK );
	}
}
