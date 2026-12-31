<?php

namespace LoyalAxisTheme\Settings;

use LoyalAxisTheme\Templates\Importer;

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
			self::$values = array_merge( Schema::defaults(), self::stored(), CoreOptions::values(), self::$overlay );
		}

		return self::$values;
	}

	/** Saved values with the defaults filled in, without any preview values. */
	public static function saved(): array {
		return array_merge( Schema::defaults(), self::stored(), CoreOptions::values() );
	}

	/** Saved values for the settings screen, without what does not belong to the website language. */
	public static function for_client(): array {
		$values = self::saved();
		if ( isset( $values['inst_methods'] ) ) {
			$values['inst_methods'] = \LoyalAxisTheme\Woo\Installments::visible_rows( (array) $values['inst_methods'] );
		}

		return array_filter( $values, static function ( $key ) {
			return Schema::allows( Schema::fields()[ $key ] );
		}, ARRAY_FILTER_USE_KEY );
	}

	public static function overlay( array $values ): void {
		self::$overlay = array_merge( self::$overlay, self::sanitize( $values ) );
		self::$values  = null;
	}

	/**
	 * Changes the given settings and leaves the others as they are.
	 *
	 * @return array|\WP_Error
	 */
	public static function save( array $values ) {
		$values = self::sanitize( $values );
		$saved  = CoreOptions::save( $values );
		if ( is_wp_error( $saved ) ) {
			return $saved;
		}
		if ( isset( $values['inst_methods'] ) ) {
			$values['inst_methods'] = \LoyalAxisTheme\Woo\Installments::keep_hidden_rows( $values['inst_methods'], (array) ( self::stored()['inst_methods'] ?? array() ) );
		}
		self::store( array_merge( self::saved(), $values ) );

		return self::for_client();
	}

	/** Back to the defaults: the given settings, or all of them for an empty list. */
	public static function reset( array $keys = array() ): array {
		self::store( $keys ? array_diff_key( self::saved(), array_flip( $keys ) ) : array() );

		return self::for_client();
	}

	private static function stored(): array {
		$stored = get_option( self::OPTION, array() );

		return is_array( $stored ) ? array_intersect_key( $stored, Schema::fields() ) : array();
	}

	private static function store( array $values ): void {
		$defaults = Schema::defaults();
		$values   = array_diff_key( $values, CoreOptions::fields() );
		// Settings that are not offered right now, such as those of a deactivated plugin, stay as they were.
		$stored   = (array) get_option( self::OPTION, array() );
		$changed  = $values ? array_diff_key( $stored, $defaults ) : array_intersect_key( $stored, array( Importer::STATE => 1 ) );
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
			if ( ! Schema::allows( $field ) ) {
				continue;
			}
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
				case 'palettes':
					$clean[ $key ] = Palettes::sanitize_custom( $value );
					break;
				case 'palette':
					$custom        = isset( $values['palettes_custom'] ) ? Palettes::sanitize_custom( $values['palettes_custom'] ) : null;
					$clean[ $key ] = isset( Palettes::all( $custom )[ $value ] ) ? (string) $value : $field['default'];
					break;
				case 'rows':
					$clean[ $key ] = self::sanitize_rows( $field, $value );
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
				case 'media':
					$clean[ $key ] = CoreOptions::media( (int) ( is_array( $value ) ? $value['id'] ?? 0 : 0 ) );
					break;
				case 'snippets':
					$clean[ $key ] = Scripts::sanitize( $value );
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

	/** Rows of a table field. A row is dropped when the columns in `required` (the first one by default) are all empty. */
	private static function sanitize_rows( array $field, $rows ): array {
		$clean = array();
		$names = $field['required'] ?? array( key( $field['columns'] ) );
		foreach ( array_slice( is_array( $rows ) ? array_values( $rows ) : array(), 0, $field['max_items'] ?? 20 ) as $row ) {
			$item = array();
			foreach ( $field['columns'] as $key => $column ) {
				$value = is_array( $row ) ? ( $row[ $key ] ?? $column['default'] ) : $column['default'];
				if ( $column['type'] === 'number' ) {
					$item[ $key ] = is_numeric( $value ) ? min( $column['max'], max( $column['min'], $value + 0 ) ) : $column['default'];
				} elseif ( $column['type'] === 'select' ) {
					// Choices from a callback stay valid while their plugin is switched off.
					$item[ $key ] = is_callable( $column['choices'] ) ? sanitize_text_field( (string) $value ) : ( isset( $column['choices'][ $value ] ) ? (string) $value : $column['default'] );
				} elseif ( $column['type'] === 'url' || $column['type'] === 'image' ) {
					$item[ $key ] = esc_url_raw( (string) $value );
				} else {
					$item[ $key ] = sanitize_text_field( (string) $value );
				}
			}
			if ( implode( '', array_intersect_key( $item, array_flip( $names ) ) ) !== '' ) {
				$clean[] = $item;
			}
		}

		return $clean;
	}
}
