<?php

namespace LoyalAxisTheme\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Theme settings, kept in one autoloaded option that holds only values that differ from the
 * defaults. A preview can lay values over them for the current request (see Preview).
 */
final class Options {

	const OPTION = 'loyalaxis_options';

	private static $values;

	private static $overlay = array();

	public static function get( string $key ) {
		$values = self::all();

		return apply_filters( 'loyalaxis_option_' . $key, $values[ $key ] ?? null );
	}

	public static function all(): array {
		if ( self::$values === null ) {
			self::$values = array_merge( Schema::defaults(), self::stored(), self::$overlay );
		}

		return self::$values;
	}

	/** Saved values with the defaults filled in, without any preview values. */
	public static function saved(): array {
		return array_merge( Schema::defaults(), self::stored() );
	}

	public static function overlay( array $values ): void {
		self::$overlay = array_merge( self::$overlay, self::sanitize( $values ) );
		self::$values  = null;
	}

	/** Changes the given settings and leaves the others as they are. */
	public static function save( array $values ): array {
		self::store( array_merge( self::saved(), self::sanitize( $values ) ) );

		return self::saved();
	}

	/** Back to the defaults: the given settings, or all of them for an empty list. */
	public static function reset( array $keys = array() ): array {
		self::store( $keys ? array_diff_key( self::saved(), array_flip( $keys ) ) : array() );

		return self::saved();
	}

	private static function stored(): array {
		$stored = get_option( self::OPTION, array() );

		return is_array( $stored ) ? array_intersect_key( $stored, Schema::fields() ) : array();
	}

	private static function store( array $values ): void {
		$defaults = Schema::defaults();
		// Settings that are not offered right now, such as those of a deactivated plugin, stay as they were.
		$changed  = $values ? array_diff_key( (array) get_option( self::OPTION, array() ), $defaults ) : array();
		foreach ( $values as $key => $value ) {
			if ( ! array_key_exists( $key, $defaults ) || $value !== $defaults[ $key ] ) {
				$changed[ $key ] = $value;
			}
		}
		update_option( self::OPTION, $changed, true );
		self::$values = null;
		do_action( 'loyalaxis_options_saved', $changed );
	}

	public static function sanitize( array $values ): array {
		$clean = array();
		foreach ( array_intersect_key( $values, Schema::fields() ) as $key => $value ) {
			$field = Schema::fields()[ $key ];
			switch ( $field['type'] ) {
				case 'toggle':
					$clean[ $key ] = (bool) filter_var( $value, FILTER_VALIDATE_BOOLEAN );
					break;
				case 'range':
				case 'number':
					$clean[ $key ] = is_numeric( $value ) ? min( $field['max'], max( $field['min'], $value + 0 ) ) : $field['default'];
					break;
				case 'color':
					$clean[ $key ] = sanitize_hex_color( (string) $value ) ?: $field['default'];
					break;
				case 'select':
				case 'visual':
					$clean[ $key ] = isset( $field['choices'][ $value ] ) ? (string) $value : $field['default'];
					break;
				case 'list':
					$clean[ $key ] = array_values( array_unique( array_intersect( array_map( 'strval', (array) $value ), array_map( 'strval', array_keys( $field['choices'] ) ) ) ) );
					break;
				case 'image':
				case 'url':
					$clean[ $key ] = esc_url_raw( (string) $value );
					break;
				case 'html':
					$clean[ $key ] = wp_kses_post( (string) $value );
					break;
				case 'css':
					// The value is printed inside a <style> element.
					$clean[ $key ] = str_replace( '<', '', (string) $value );
					break;
				default:
					$clean[ $key ] = sanitize_textarea_field( (string) $value );
			}
		}

		return $clean;
	}
}
