<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/** Settings as CSS custom properties, plus the @font-face rules of the one chosen family. */
final class Css {

	public static function build(): string {
		$font  = self::font();
		$rules = '';
		foreach ( Schema::css_vars() as $key => $var ) {
			$value  = Options::get( $key );
			$rules .= $var['name'] . ':' . $value . $var['unit'] . ';';
			if ( ! empty( $var['contrast'] ) ) {
				$rules .= $var['name'] . '-ink:' . self::ink( (string) $value ) . ';';
			}
		}

		$shapes = array( 'square' => '0', 'pill' => '99px' );
		$rules .= '--la-btn-r:' . ( $shapes[ Options::get( 'btn_shape' ) ] ?? 'min(var(--la-radius),14px)' ) . ';';

		return $font['face'] . ':root{' . $rules . '--la-font:' . $font['stack'] . '}' . trim( (string) Options::get( 'custom_css' ) );
	}

	/** Black or white, whichever is easier to read on the colour (WCAG relative luminance). */
	public static function ink( string $hex ): string {
		$hex = ltrim( $hex, '#' );
		if ( strlen( $hex ) === 3 ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		$light = 0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
			$c      = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
			$light += $weight * ( $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 ) );
		}

		return $light > 0.36 ? '#14181f' : '#ffffff';
	}

	/** @return array{face:string,stack:string,preload:string} */
	public static function font(): array {
		$system = 'system-ui,-apple-system,"Segoe UI",Roboto,"Noto Sans",Tahoma,sans-serif';
		$choice = Options::get( Theme::is_persian() ? 'font_fa' : 'font_latin' );
		$dir    = LOYALAXIS_URI . '/assets/fonts/';
		$face   = static function ( $family, $url, $weight ) {
			return '@font-face{font-family:"' . $family . '";src:url("' . esc_url_raw( $url ) . '") format("woff2");font-weight:' . $weight . ';font-style:normal;font-display:swap}';
		};

		if ( $choice === 'vazirmatn' ) {
			$url = $dir . 'vazirmatn-variable.woff2';

			return array( 'face' => $face( 'Vazirmatn', $url, '100 900' ), 'stack' => 'Vazirmatn,' . $system, 'preload' => $url );
		}
		if ( $choice === 'iransans' ) {
			$url = $dir . 'iransans-regular.woff2';

			return array(
				'face'    => $face( 'IRANSans', $url, '100 500' ) . $face( 'IRANSans', $dir . 'iransans-bold.woff2', '600 900' ),
				'stack'   => 'IRANSans,' . $system,
				'preload' => $url,
			);
		}
		if ( $choice === 'custom' && Options::get( 'font_custom_url' ) ) {
			$url = Options::get( 'font_custom_url' );

			return array( 'face' => $face( 'LoyalAxis Custom', $url, '100 900' ), 'stack' => '"LoyalAxis Custom",' . $system, 'preload' => $url );
		}
		if ( $choice === 'serif' ) {
			return array( 'face' => '', 'stack' => 'Charter,"Bitstream Charter","Sitka Text",Cambria,Georgia,serif', 'preload' => '' );
		}

		return array( 'face' => '', 'stack' => $system, 'preload' => '' );
	}
}
