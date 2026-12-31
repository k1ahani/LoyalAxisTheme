<?php

namespace LoyalAxisTheme\Settings;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Settings that WordPress keeps in options of its own, such as the site title and the site icon, and
 * the scripts of the website. They are changed on the same screen, stay in step with WordPress and are
 * not touched when the theme settings are reset or a website template is undone.
 */
final class CoreOptions {

	/** @return array<string,array> Fields with an `option` key. */
	public static function fields(): array {
		return array_filter( Schema::fields(), static function ( $field ) {
			return ! empty( $field['option'] );
		} );
	}

	public static function values(): array {
		$values = array();
		foreach ( self::fields() as $key => $field ) {
			$value = self::raw( $field['option'] );
			if ( $field['type'] === 'media' ) {
				$values[ $key ] = self::media( (int) $value );
			} elseif ( $field['type'] === 'number' ) {
				$values[ $key ] = (int) $value;
			} elseif ( is_array( $field['default'] ) ) {
				$values[ $key ] = is_array( $value ) ? $value : $field['default'];
			} else {
				// WordPress stores these texts escaped.
				$values[ $key ] = html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' );
			}
		}

		return $values;
	}

	/** The stored value. get_option() can answer with the translation for the language of the request. */
	private static function raw( string $option ) {
		$all = wp_load_alloptions();

		return isset( $all[ $option ] ) ? maybe_unserialize( $all[ $option ] ) : get_option( $option );
	}

	/** @return array{id:int,url:string} */
	public static function media( int $id ): array {
		$url = $id > 0 && wp_attachment_is_image( $id ) ? wp_get_attachment_image_url( $id, 'full' ) : '';

		return array( 'id' => $url ? $id : 0, 'url' => (string) $url );
	}

	/**
	 * @param array $values Sanitized settings; others than those in fields() are ignored.
	 * @return true|WP_Error
	 */
	public static function save( array $values ) {
		$values = array_intersect_key( $values, self::fields() );
		if ( isset( $values['js_snippets'] ) ) {
			$valid = Scripts::validate( $values['js_snippets'] );
			if ( is_wp_error( $valid ) ) {
				return $valid;
			}
		}
		$current = self::values();
		foreach ( $values as $key => $value ) {
			if ( $value === $current[ $key ] ) {
				continue;
			}
			$field = Schema::fields()[ $key ];
			if ( $field['type'] === 'media' ) {
				$value = $field['option'] === 'site_icon' ? self::icon( $value['id'] ) : $value['id'];
			}
			update_option( $field['option'], $value );
		}

		return true;
	}

	/** Shows unsaved values in a preview request. */
	public static function preview( array $values ): void {
		foreach ( array_intersect_key( $values, self::fields() ) as $key => $value ) {
			$field = Schema::fields()[ $key ];
			if ( $field['type'] === 'snippets' ) {
				continue;
			}
			$value = $field['type'] === 'media' ? $value['id'] : esc_html( (string) $value );
			add_filter( 'pre_option_' . $field['option'], static function () use ( $value ) {
				return $value;
			}, 99 );
		}
	}

	/** A square copy in the sizes browsers and phones ask for, made the way the WordPress Customizer does it. */
	private static function icon( int $id ): int {
		if ( ! $id || get_post_meta( $id, '_wp_attachment_context', true ) === 'site-icon' ) {
			return $id;
		}
		$meta = wp_get_attachment_metadata( $id );
		$side = min( (int) ( $meta['width'] ?? 0 ), (int) ( $meta['height'] ?? 0 ) );
		if ( ! $side || ! function_exists( 'wp_copy_parent_attachment_properties' ) ) {
			return $id;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-site-icon.php';

		$size = min( 512, $side );
		$file = wp_crop_image( $id, (int) ( ( $meta['width'] - $side ) / 2 ), (int) ( ( $meta['height'] - $side ) / 2 ), $side, $side, $size, $size );
		if ( ! $file || is_wp_error( $file ) ) {
			return $id;
		}
		$file  = apply_filters( 'wp_create_file_in_uploads', $file, $id );
		$icon  = new \WP_Site_Icon();
		$sizes = array( $icon, 'additional_sizes' );
		add_filter( 'intermediate_image_sizes_advanced', $sizes );
		$new = $icon->insert_attachment( wp_copy_parent_attachment_properties( $file, $id, 'site-icon' ), $file );
		remove_filter( 'intermediate_image_sizes_advanced', $sizes );
		if ( ! $new || is_wp_error( $new ) ) {
			return $id;
		}
		update_post_meta( $new, '_wp_attachment_context', 'site-icon' );

		return (int) $new;
	}
}
