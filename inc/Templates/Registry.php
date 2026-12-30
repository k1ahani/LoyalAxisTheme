<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Settings\Palettes;

defined( 'ABSPATH' ) || exit;

/**
 * Website templates: each folder in website-templates/ with a template.php that returns an array.
 * A child theme or plugin can add folders with the `loyalaxis_template_dirs` filter. See README.md
 * in that folder for the format.
 */
final class Registry {

	private static $templates;

	public static function all(): array {
		if ( self::$templates !== null ) {
			return self::$templates;
		}
		self::$templates = array();
		$dirs            = array( LOYALAXIS_DIR . '/website-templates' );
		if ( is_child_theme() ) {
			$dirs[] = get_stylesheet_directory() . '/website-templates';
		}
		foreach ( apply_filters( 'loyalaxis_template_dirs', $dirs ) as $dir ) {
			foreach ( (array) glob( $dir . '/*/template.php' ) as $file ) {
				$template = include $file;
				if ( is_array( $template ) && ! empty( $template['name'] ) ) {
					$id                      = sanitize_key( basename( dirname( $file ) ) );
					self::$templates[ $id ] = CommonPages::add( array_merge( array( 'description' => '', 'type' => 'service', 'settings' => array(), 'home' => array(), 'pages' => array(), 'menus' => array(), 'categories' => array(), 'attributes' => array(), 'products' => array(), 'group' => '', 'for' => '', 'features' => array() ), $template, array( 'id' => $id, 'dir' => dirname( $file ) ) ) );
				}
			}
		}

		return self::$templates;
	}

	/** Address of a file in the folder of a template, which can be in the theme, a child theme or a plugin. */
	public static function url( string $dir, string $file ): string {
		$dir     = wp_normalize_path( $dir );
		$content = wp_normalize_path( WP_CONTENT_DIR );
		$theme   = wp_normalize_path( LOYALAXIS_DIR );

		return strpos( $dir, $theme . '/' ) === 0
			? LOYALAXIS_URI . substr( $dir, strlen( $theme ) ) . '/' . $file
			: content_url( substr( $dir, strlen( $content ) ) . '/' . $file );
	}

	/** Which group of the settings screen a template is in. */
	private static function group( array $template ): string {
		return $template['group'] !== '' ? $template['group'] : ( $template['type'] === 'shop' ? 'shop' : 'business' );
	}

	/** @return array<string,string> */
	public static function groups(): array {
		return array(
			'creative' => __( 'Creative and one-page websites', 'loyalaxis' ),
			'personal' => __( 'Portfolio and resume', 'loyalaxis' ),
			'shop'     => __( 'Online stores', 'loyalaxis' ),
			'courses'  => __( 'Courses and training', 'loyalaxis' ),
			'business' => __( 'Companies and services', 'loyalaxis' ),
		);
	}

	public static function get( string $id ): ?array {
		return self::all()[ $id ] ?? null;
	}

	public static function for_client(): array {
		$applied = (string) ( Importer::state()['template'] ?? '' );
		$woo     = class_exists( 'WooCommerce' );
		$list    = array();
		foreach ( self::all() as $id => $template ) {
			$colors = Palettes::colors( 'light', $template['settings'] );
			$pages  = array( array( 'key' => 'home', 'title' => __( 'Home', 'loyalaxis' ), 'nav' => 'none' ) );
			foreach ( $template['pages'] as $key => $page ) {
				$pages[] = array( 'key' => $key, 'title' => $page['title'], 'nav' => Importer::default_place( $template, $key ) );
			}
			$list[] = array(
				'id'          => $id,
				'name'        => $template['name'],
				'description' => $template['description'],
				'type'        => $template['type'],
				'group'       => self::group( $template ),
				'for'         => $template['for'],
				'features'    => $template['features'],
				'image'       => is_file( $template['dir'] . '/previews/template.webp' ) ? self::url( $template['dir'], 'previews/template.webp' ) : '',
				'preview'     => Preview::url( '', $id ),
				'colors'      => array( $colors['primary'], $colors['accent'], $colors['surface'], $colors['footer_bg'] ),
				'pages'       => $pages,
				'scheme'      => $template['settings']['scheme_default'] ?? 'light',
				'header'      => $template['settings']['header_layout'] ?? '',
				'footer'      => $template['settings']['footer_layout'] ?? '',
				'applied'     => $id === $applied,
				'available'   => $template['type'] !== 'shop' || $woo,
				'counts'      => array(
					'pages'      => count( $template['pages'] ) + 1,
					'categories' => count( $template['categories'] ) + array_sum( array_map( static function ( $category ) {
						return count( $category['children'] ?? array() );
					}, $template['categories'] ) ),
					'products'   => count( $template['products'] ),
				),
			);
		}

		return array( 'items' => $list, 'groups' => self::groups(), 'parts' => Importer::parts(), 'can_undo' => (bool) Importer::state(), 'elementor' => (bool) did_action( 'elementor/loaded' ), 'theme_builder' => defined( 'ELEMENTOR_PRO_VERSION' ) );
	}
}
