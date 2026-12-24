<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Elementor\Integration as Elementor;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Theme;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/** Which page is the home page, and the order and visibility of its sections. */
final class Homepage {

	/** Elementor's own "hide on" settings, so the editor shows the same state. */
	const HIDE = array( 'hide_desktop' => 'hidden-desktop', 'hide_tablet' => 'hidden-tablet', 'hide_mobile' => 'hidden-mobile' );

	public static function get(): array {
		$page_id = get_option( 'show_on_front' ) === 'page' ? (int) get_option( 'page_on_front' ) : 0;
		$pages   = array( array( 'id' => 0, 'title' => __( 'Latest articles', 'loyalaxis' ) ) );
		foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) ) as $page ) {
			if ( $page->ID !== (int) get_option( 'page_for_posts' ) ) {
				$pages[] = array( 'id' => $page->ID, 'title' => $page->post_title !== '' ? $page->post_title : '#' . $page->ID );
			}
		}
		$elementor = $page_id && Theme::is_elementor_page( $page_id );
		$sections  = array();
		foreach ( self::rows( $page_id, $elementor ) as $key => $row ) {
			$sections[] = array( 'key' => (string) $key, 'title' => $elementor ? self::element_title( $row ) : self::section_title( (string) $row[0], (array) $row[1] ), 'hidden' => $elementor ? ! array_diff_assoc( self::HIDE, (array) ( $row['settings'] ?? array() ) ) : ! empty( $row[2] ) );
		}
		$available = array();
		foreach ( $elementor ? Library::all() : array() as $id => $section ) {
			$available[] = array( 'id' => $id, 'title' => $section->title() );
		}

		return array(
			'page_id'   => $page_id,
			'pages'     => $pages,
			'elementor' => $elementor,
			'edit_url'  => $page_id ? ( $elementor ? add_query_arg( array( 'post' => $page_id, 'action' => 'elementor' ), admin_url( 'post.php' ) ) : (string) get_edit_post_link( $page_id, 'raw' ) ) : '',
			'sections'  => $sections,
			'available' => $available,
		);
	}

	/**
	 * @param array $args page_id, and sections: rows of key (from get()) or add (a section id), with hidden.
	 *                    A section that is not listed is removed.
	 * @return array|WP_Error
	 */
	public static function save( array $args ) {
		$current = get_option( 'show_on_front' ) === 'page' ? (int) get_option( 'page_on_front' ) : 0;
		$page_id = (int) ( $args['page_id'] ?? $current );
		if ( $page_id && ( get_post_type( $page_id ) !== 'page' || get_post_status( $page_id ) !== 'publish' ) ) {
			return new WP_Error( 'loyalaxis_homepage', __( 'This page does not exist or is not published.', 'loyalaxis' ) );
		}
		if ( $page_id !== $current ) {
			update_option( 'show_on_front', $page_id ? 'page' : 'posts' );
			update_option( 'page_on_front', $page_id );

			// The sections on the screen belong to the page that was shown before.
			return self::get();
		}
		if ( ! $page_id || ! isset( $args['sections'] ) || ! is_array( $args['sections'] ) ) {
			return self::get();
		}

		$elementor = Theme::is_elementor_page( $page_id );
		$rows      = self::rows( $page_id, $elementor );
		$next      = array();
		foreach ( $args['sections'] as $item ) {
			$key    = (string) ( $item['key'] ?? '' );
			$hidden = ! empty( $item['hidden'] );
			if ( isset( $rows[ $key ] ) ) {
				$row = $rows[ $key ];
				if ( $elementor ) {
					$row['settings'] = array_diff_key( (array) ( $row['settings'] ?? array() ), $hidden || ! array_diff_assoc( self::HIDE, (array) ( $row['settings'] ?? array() ) ) ? self::HIDE : array() ) + ( $hidden ? self::HIDE : array() );
				} else {
					$row[2] = $hidden;
				}
				$next[] = $row;
			} elseif ( $elementor && Library::get( (string) ( $item['add'] ?? '' ) ) ) {
				$next[] = Elementor::container( array( Elementor::widget( 'loyalaxis-' . $item['add'] ) ) );
			}
		}
		if ( ! $next && $rows ) {
			return new WP_Error( 'loyalaxis_homepage', __( 'Keep at least one section on the home page.', 'loyalaxis' ) );
		}
		if ( ! $elementor ) {
			if ( $rows ) {
				update_post_meta( $page_id, Library::META, wp_slash( $next ) );
			}

			return self::get();
		}
		$document = \Elementor\Plugin::$instance->documents->get( $page_id );
		if ( ! $document || ! $document->save( array( 'elements' => $next ) ) ) {
			return new WP_Error( 'loyalaxis_homepage', __( 'Elementor did not save the page. Check that you may edit it.', 'loyalaxis' ) );
		}

		return self::get();
	}

	/** Top-level sections by a key that stays the same while the screen is open. */
	private static function rows( int $page_id, bool $elementor ): array {
		if ( ! $page_id ) {
			return array();
		}
		if ( ! $elementor ) {
			return array_values( (array) ( get_post_meta( $page_id, Library::META, true ) ?: array() ) );
		}
		$document = \Elementor\Plugin::$instance->documents->get( $page_id );

		return $document ? array_column( (array) $document->get_elements_data(), null, 'id' ) : array();
	}

	private static function section_title( string $id, array $settings ): string {
		$section = Library::get( $id );
		$heading = (string) ( $settings['title'] ?? $settings['slides'][0]['title'] ?? '' );

		return ( $section ? $section->title() : $id ) . ( $heading !== '' ? ': ' . $heading : '' );
	}

	/** The first widget inside, because a container has no name of its own. */
	private static function element_title( array $element ): string {
		if ( ! empty( $element['settings']['_title'] ) ) {
			return (string) $element['settings']['_title'];
		}
		if ( ( $element['elType'] ?? '' ) === 'widget' ) {
			$type = (string) $element['widgetType'];
			if ( strpos( $type, 'loyalaxis-' ) === 0 && Library::get( substr( $type, 10 ) ) ) {
				return self::section_title( substr( $type, 10 ), (array) $element['settings'] );
			}
			$widget = \Elementor\Plugin::$instance->widgets_manager->get_widget_types( $type );

			return $widget ? $widget->get_title() : $type;
		}

		return empty( $element['elements'][0] ) ? __( 'Empty section', 'loyalaxis' ) : self::element_title( $element['elements'][0] );
	}
}
