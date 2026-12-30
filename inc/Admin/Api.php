<?php

namespace LoyalAxisTheme\Admin;

use LoyalAxisTheme\Preview;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;

defined( 'ABSPATH' ) || exit;

/**
 * REST routes of the settings screen: loyalaxis/v1/settings/*. Each one checks the permission and
 * passes the call on to loyalaxis_api(). WordPress checks the nonce that comes with the request.
 */
final class Api {

	const NAMESPACE = 'loyalaxis/v1';

	/** Route => method of loyalaxis_api(). */
	const ACTIONS = array(
		'save'             => 'save',
		'reset'            => 'reset',
		'draft'            => 'draft',
		'import'           => 'import',
		'undo-import'      => 'undo_import',
		'builder-template' => 'builder_template',
		'homepage'         => 'save_homepage',
		'section-page'     => 'section_page',
	);

	/** Images for logos, banners and badges. SVG is left out because it can carry scripts. */
	const UPLOAD_TYPES = array(
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
		'webp'     => 'image/webp',
		'gif'      => 'image/gif',
		'avif'     => 'image/avif',
	);

	const UPLOAD_MAX = 5 * MB_IN_BYTES;

	public static function boot(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'register' ) );
	}

	public static function register(): void {
		self::route( 'state', 'GET', static function () {
			return self::success( self::snapshot() );
		} );
		self::route( 'upload', 'POST', array( __CLASS__, 'upload' ) );
		self::route( 'plugins', 'GET', static function () {
			return self::success( Plugins::state() );
		} );
		self::route( 'plugins/install', 'POST', static function ( WP_REST_Request $request ) {
			return self::answer( Plugins::install( sanitize_key( $request['plugin'] ?? '' ) ) );
		} );
		self::route( 'plugins/dismiss', 'POST', static function ( WP_REST_Request $request ) {
			return self::answer( Plugins::dismiss( sanitize_key( $request['plugin'] ?? '' ), rest_sanitize_boolean( $request['dismissed'] ?? true ) ) );
		} );
		foreach ( self::ACTIONS as $path => $method ) {
			self::route( $path, 'POST', static function ( WP_REST_Request $request ) use ( $method ) {
				return self::call( $method, (array) $request->get_json_params() );
			} );
		}
	}

	private static function route( string $path, string $methods, callable $callback ): void {
		register_rest_route( self::NAMESPACE, '/settings/' . $path, array(
			'methods'             => $methods,
			'callback'            => static function ( WP_REST_Request $request ) use ( $callback ) {
				nocache_headers();

				return $callback( $request );
			},
			'permission_callback' => array( Preview::class, 'can_manage' ),
		) );
	}

	private static function call( string $method, array $args ) {
		try {
			$result = loyalaxis_api( $method, $args );
		} catch ( \Throwable $e ) {
			error_log( 'LoyalAxis theme, ' . $method . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions

			return new WP_Error( 'loyalaxis_settings', __( 'Something went wrong. The error was written to the log.', 'loyalaxis' ), array( 'status' => 500 ) );
		}
		if ( is_wp_error( $result ) ) {
			return new WP_Error( $result->get_error_code(), $result->get_error_message(), array( 'status' => 400 ) );
		}

		// A template replaces settings, menus and the home page, so the screen reloads all of it.
		return self::success( in_array( $method, array( 'import', 'undo_import' ), true ) ? array( 'result' => $result, 'state' => self::snapshot() ) : $result );
	}

	/** Adds an image (multipart field "file") to the media library. */
	public static function upload( WP_REST_Request $request ) {
		$file = $request->get_file_params()['file'] ?? array();
		if ( empty( $file['name'] ) || ! is_string( $file['name'] ) || empty( $file['tmp_name'] ) ) {
			return self::refuse( __( 'No file was received. Choose a file and try again.', 'loyalaxis' ) );
		}
		if ( (int) ( $file['size'] ?? 0 ) > self::UPLOAD_MAX ) {
			/* translators: %s: file size, such as 5 MB */
			return self::refuse( sprintf( __( 'The image is larger than %s.', 'loyalaxis' ), size_format( self::UPLOAD_MAX ) ) );
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';

		// The extension alone does not make it an image.
		if ( ! wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], self::UPLOAD_TYPES )['type'] || ! wp_getimagesize( $file['tmp_name'] ) ) {
			return self::refuse( __( 'This file is not a valid image.', 'loyalaxis' ) );
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$id = media_handle_sideload( $file, 0, null, array( 'post_title' => sanitize_text_field( pathinfo( $file['name'], PATHINFO_FILENAME ) ) ) );
		if ( is_wp_error( $id ) ) {
			return self::refuse( $id->get_error_message() );
		}

		return self::success( array( 'id' => $id, 'url' => (string) wp_get_attachment_url( $id ) ) );
	}

	/** Everything the screen needs, in one request. */
	private static function snapshot(): array {
		return array(
			'version'   => loyalaxis_api( 'version' ),
			'sections'  => loyalaxis_api( 'schema' ),
			'values'    => (object) loyalaxis_api( 'values' ),
			'templates' => loyalaxis_api( 'templates' ),
			'library'   => loyalaxis_api( 'library' ),
			'palettes'  => loyalaxis_api( 'palettes' ),
			'homepage'  => loyalaxis_api( 'homepage' ),
			'plugins'   => Plugins::state(),
			'pages'     => self::pages(),
		);
	}

	/** Preview addresses for the pages a settings section belongs to. */
	private static function pages(): array {
		$pages = array( 'home' => '' );
		$blog  = (int) get_option( 'page_for_posts' );
		$post  = get_posts( array( 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $blog ) {
			$pages['blog'] = get_permalink( $blog );
		} elseif ( $post ) {
			$pages['blog'] = get_category_link( (int) ( wp_get_post_categories( $post[0] )[0] ?? 0 ) );
		}
		if ( class_exists( 'WooCommerce' ) ) {
			$product       = wc_get_products( array( 'limit' => 1, 'status' => 'publish', 'orderby' => 'date', 'return' => 'ids' ) );
			$pages['shop'] = wc_get_page_permalink( 'shop' );
			$pages['cart'] = wc_get_cart_url();
			if ( $product ) {
				$pages['product'] = get_permalink( $product[0] );
			}
		}

		return array_map( static function ( $url ) {
			return Preview::url( is_string( $url ) ? $url : '' );
		}, $pages );
	}

	private static function answer( $result ) {
		return is_wp_error( $result ) ? $result : self::success( $result );
	}

	private static function success( $data ): WP_REST_Response {
		return new WP_REST_Response( array( 'success' => true, 'data' => $data ), 200 );
	}

	private static function refuse( string $message ): WP_Error {
		return new WP_Error( 'loyalaxis_upload', $message, array( 'status' => 422 ) );
	}
}
