<?php
/**
 * Public functions of the theme: for child themes and for the LoyalAxis panel.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Palettes;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Templates\Homepage;
use LoyalAxisTheme\Templates\Importer;
use LoyalAxisTheme\Templates\Registry;

/** One theme setting, or the default the schema gives it. */
function loyalaxis_option( string $key ) {
	return Options::get( $key );
}

/**
 * Entry point for the settings screen. Permission checks belong to the caller.
 *
 * @return mixed|WP_Error
 */
function loyalaxis_api( string $method, array $args = array() ) {
	switch ( $method ) {
		case 'version':
			return LOYALAXIS_VERSION;
		case 'schema':
			return Schema::for_client();
		case 'values':
			return Options::for_client();
		case 'save':
			return Options::save( (array) ( $args['values'] ?? array() ) );
		case 'reset':
			return Options::reset( (array) ( $args['keys'] ?? array() ) );
		case 'draft':
			return Preview::store_draft( (array) ( $args['values'] ?? array() ) );
		case 'palettes':
			return Palettes::for_client();
		case 'homepage':
			return Homepage::get();
		case 'save_homepage':
			return Homepage::save( $args );
		case 'preview_url':
			return Preview::url( (string) ( $args['url'] ?? '' ), (string) ( $args['template'] ?? '' ) );
		case 'templates':
			return Registry::for_client();
		case 'import':
			return Importer::import( (string) ( $args['template'] ?? '' ), (array) ( $args['parts'] ?? array() ), (array) ( $args['pages'] ?? array() ) );
		case 'undo_import':
			return Importer::undo();
		case 'builder_template':
			return Importer::create_builder_template( (string) ( $args['type'] ?? '' ), (string) ( $args['design'] ?? '' ) );
	}

	return new WP_Error( 'loyalaxis_method', 'Unknown method.' );
}
