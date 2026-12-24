<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Search suggestions, the cities of a state for the checkout, free lessons of a course, and deleting one's own saved address. */
final class Rest {

	public static function boot(): void {
		add_action( 'rest_api_init', array( __CLASS__, 'register' ) );
	}

	public static function register(): void {
		register_rest_route( 'loyalaxis/v1', '/search', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'search' ),
			'permission_callback' => '__return_true',
			'args'                => array( 'q' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ) ),
		) );
		register_rest_route( 'loyalaxis/v1', '/cities', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'cities' ),
			'permission_callback' => '__return_true',
			'args'                => array(
				'country' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
				'state'   => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			),
		) );
		register_rest_route( 'loyalaxis/v1', '/course-preview', array(
			'methods'             => 'GET',
			'callback'            => static function ( \WP_REST_Request $request ) {
				$lesson   = (array) apply_filters( 'loyalaxis_course_preview', array(), (int) $request['lesson'] );
				$response = new \WP_REST_Response( $lesson ?: array( 'message' => __( 'This lesson is not free.', 'loyalaxis' ) ), $lesson ? 200 : 404 );
				// The address of a file is signed for a few hours.
				$response->header( 'Cache-Control', 'no-store' );

				return $response;
			},
			'permission_callback' => '__return_true',
			'args'                => array( 'lesson' => array( 'required' => true, 'sanitize_callback' => 'absint' ) ),
		) );
		register_rest_route( 'loyalaxis/v1', '/address', array(
			'methods'             => 'DELETE',
			'callback'            => static function ( \WP_REST_Request $request ) {
				$deleted = apply_filters( 'loyalaxis_delete_address', false, get_current_user_id(), (string) $request['id'] );

				return new \WP_REST_Response( array( 'deleted' => (bool) $deleted ), $deleted ? 200 : 404 );
			},
			'permission_callback' => 'is_user_logged_in',
			'args'                => array( 'id' => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ) ),
		) );
	}

	public static function search( \WP_REST_Request $request ): \WP_REST_Response {
		$term = trim( (string) $request['q'] );
		if ( mb_strlen( $term ) < 2 || mb_strlen( $term ) > 80 ) {
			return new \WP_REST_Response( array( 'products' => array(), 'terms' => array(), 'posts' => array() ) );
		}

		$products_only = Options::get( 'search_scope' ) === 'product';
		$result        = array( 'products' => array(), 'terms' => array(), 'posts' => array() );
		if ( class_exists( 'WooCommerce' ) ) {
			$result = array_merge( $result, Woo\Search::suggestions( $term ) );
		}
		if ( ! $products_only || ! class_exists( 'WooCommerce' ) ) {
			foreach ( get_posts( array( 's' => $term, 'post_type' => array( 'post', 'page' ), 'numberposts' => 4, 'suppress_filters' => false ) ) as $post ) {
				$result['posts'][] = array( 'title' => wp_strip_all_tags( get_the_title( $post ) ), 'url' => get_permalink( $post ) );
			}
		}
		$response = new \WP_REST_Response( $result );
		$response->header( 'Cache-Control', 'public, max-age=300' );

		return $response;
	}

	/** The LoyalAxis core answers through the filter. An empty list keeps the city a text field. */
	public static function cities( \WP_REST_Request $request ): \WP_REST_Response {
		$cities   = (array) apply_filters( 'loyalaxis_cities', array(), strtoupper( (string) $request['country'] ), (string) $request['state'] );
		$response = new \WP_REST_Response( array_values( $cities ) );
		$response->header( 'Cache-Control', 'public, max-age=86400' );

		return $response;
	}
}
