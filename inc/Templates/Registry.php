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
					self::$templates[ $id ] = CommonPages::add( array_merge( array( 'description' => '', 'type' => 'service', 'settings' => array(), 'home' => array(), 'pages' => array(), 'menus' => array(), 'categories' => array(), 'attributes' => array(), 'products' => array() ), $template, array( 'id' => $id ) ) );
				}
			}
		}

		return self::$templates;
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
				'preview'     => Preview::url( '', $id ),
				'colors'      => array( $colors['primary'], $colors['accent'], $colors['surface'], $colors['footer_bg'] ),
				'pages'       => $pages,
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

		return array( 'items' => $list, 'can_undo' => (bool) Importer::state(), 'elementor' => (bool) did_action( 'elementor/loaded' ), 'theme_builder' => defined( 'ELEMENTOR_PRO_VERSION' ) );
	}
}
