<?php
/**
 * Public functions of the theme: for child themes and for the LoyalAxis panel.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Admin\Screen;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Palettes;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Templates\Homepage;
use LoyalAxisTheme\Templates\Importer;
use LoyalAxisTheme\Templates\Registry;
use LoyalAxisTheme\Templates\SectionLibrary;

/**
 * Prints the settings application and returns what the page has to load for it. For plugins that
 * show the settings on a page of their own; see Screen::assets().
 */
function loyalaxis_settings_screen( bool $print = true ): array {
	if ( $print ) {
		Screen::root();
	}

	return Screen::assets();
}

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
		case 'library':
			return SectionLibrary::for_client();
		case 'section_page':
			return SectionLibrary::add_to_page( (string) ( $args['section'] ?? '' ), (int) ( $args['page_id'] ?? 0 ) );
		case 'import':
			return Importer::import( (string) ( $args['template'] ?? '' ), (array) ( $args['parts'] ?? array() ), (array) ( $args['pages'] ?? array() ) );
		case 'undo_import':
			return Importer::undo();
		case 'builder_template':
			return Importer::create_builder_template( (string) ( $args['type'] ?? '' ), (string) ( $args['design'] ?? '' ) );
	}

	return new WP_Error( 'loyalaxis_method', 'Unknown method.' );
}
