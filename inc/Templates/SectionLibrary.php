<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Elementor\Integration as Elementor;
use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Theme;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * The filled-in sections of all website templates, each usable on any page: in the Elementor
 * library (Elementor\LibrarySource) and from the settings screen. A new template adds its
 * sections by itself.
 *
 * The id is <template>.<page>.<section>, with a number from the second section of that kind on.
 */
final class SectionLibrary {

	/** Section id => category. What is not listed belongs to "content". */
	const CATEGORIES = array(
		'hero'      => array( 'hero', 'corp-hero', 'course-hero', 'duo', 'spotlight', 'fx-hero', 'fx-scene', 'fx-profile' ),
		'services'  => array( 'services', 'features', 'corp-services', 'corp-benefits', 'corp-explorer', 'steps', 'corp-process', 'fx-stack' ),
		'portfolio' => array( 'corp-projects', 'corp-compare', 'fx-gallery', 'fx-resume' ),
		'shop'      => array( 'products', 'categories', 'banners', 'shipping', 'payments' ),
		'courses'   => array( 'courses', 'course-focus', 'course-player', 'learning-path' ),
		'proof'     => array( 'testimonials', 'corp-quotes', 'corp-clients', 'stats', 'corp-figures', 'team', 'corp-team' ),
		'pricing'   => array( 'pricing', 'corp-plans' ),
		'contact'   => array( 'cta', 'corp-cta', 'contact', 'channels', 'locations', 'faq', 'corp-faq' ),
	);

	/** Plain text and legal pages are of no use on another page. */
	const LEFT_OUT = array( 'text', 'policy-head', 'policy', 'data-use' );

	private static $items;

	/** @return array<string,array{id:string,template:string,row:array,title:string,category:string,thumbnail:string}> */
	public static function all(): array {
		if ( self::$items !== null ) {
			return self::$items;
		}
		self::$items = array();
		$seen        = array();
		$categories  = array();
		foreach ( self::CATEGORIES as $category => $ids ) {
			$categories += array_fill_keys( $ids, $category );
		}
		foreach ( Registry::all() as $template_id => $template ) {
			$pages = array( 'home' => $template['home'] );
			foreach ( $template['pages'] as $key => $page ) {
				$pages[ $key ] = $page['sections'] ?? array();
			}
			foreach ( $pages as $page => $rows ) {
				$count = array();
				foreach ( $rows as $row ) {
					$name           = (string) $row[0];
					$section        = Library::get( $name );
					$count[ $name ] = ( $count[ $name ] ?? 0 ) + 1;
					$hash           = md5( (string) wp_json_encode( $row ) );
					if ( ! $section || isset( $seen[ $hash ] ) || in_array( $name, self::LEFT_OUT, true ) ) {
						continue;
					}
					$seen[ $hash ] = true;
					$key           = $page . '-' . $name . ( $count[ $name ] > 1 ? '-' . $count[ $name ] : '' );
					$id            = $template_id . '.' . str_replace( $page . '-', $page . '.', $key );
					$image         = 'previews/' . $key . '.webp';

					self::$items[ $id ] = array(
						'id'        => $id,
						'template'  => $template_id,
						'row'       => $row,
						'title'     => $section->title() . ' · ' . $template['name'],
						'category'  => $categories[ $name ] ?? 'content',
						'thumbnail' => is_file( $template['dir'] . '/' . $image ) ? Registry::url( $template['dir'], $image ) : '',
					);
				}
			}
		}

		return self::$items;
	}

	public static function get( string $id ): ?array {
		return self::all()[ $id ] ?? null;
	}

	/** @return array<string,string> */
	public static function categories(): array {
		return array(
			'hero'      => __( 'Openings', 'loyalaxis' ),
			'services'  => __( 'Services and features', 'loyalaxis' ),
			'portfolio' => __( 'Portfolio', 'loyalaxis' ),
			'shop'      => __( 'Shop', 'loyalaxis' ),
			'courses'   => __( 'Courses', 'loyalaxis' ),
			'proof'     => __( 'Clients, figures and team', 'loyalaxis' ),
			'pricing'   => __( 'Prices', 'loyalaxis' ),
			'contact'   => __( 'Contact and questions', 'loyalaxis' ),
			'content'   => __( 'Text and articles', 'loyalaxis' ),
		);
	}

	public static function for_client(): array {
		$items = array();
		foreach ( self::all() as $item ) {
			unset( $item['row'] );
			$item['preview'] = Preview::section_url( $item['id'] );
			$items[]         = $item;
		}
		$pages = array();
		foreach ( get_posts( array( 'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'private' ), 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) ) as $page ) {
			if ( $page->ID !== (int) get_option( 'page_for_posts' ) && self::accepts( $page->ID ) ) {
				$pages[] = array( 'id' => $page->ID, 'title' => $page->post_title !== '' ? $page->post_title : '#' . $page->ID );
			}
		}

		return array( 'items' => $items, 'categories' => self::categories(), 'pages' => $pages );
	}

	/** Pages made of blocks have no list of sections to add to. */
	private static function accepts( int $page_id ): bool {
		return Theme::is_elementor_page( $page_id ) || get_post_meta( $page_id, Library::META, true ) || trim( (string) get_post_field( 'post_content', $page_id ) ) === '';
	}

	/** The section with its links pointing at pages of this site. */
	public static function row( array $item ): array {
		return Importer::local_links( array( $item['row'] ), $item['template'] )[0];
	}

	/**
	 * Adds a section to the end of a page, or to a new draft.
	 *
	 * @return array|WP_Error
	 */
	public static function add_to_page( string $id, int $page_id = 0 ) {
		$item = self::get( $id );
		if ( ! $item ) {
			return new WP_Error( 'loyalaxis_section', __( 'This section does not exist.', 'loyalaxis' ) );
		}
		$row = self::row( $item );
		if ( ! $page_id ) {
			$page_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'draft', 'post_title' => $item['title'], 'comment_status' => 'closed' ), true );
			if ( is_wp_error( $page_id ) ) {
				return $page_id;
			}
			update_post_meta( $page_id, Library::META, wp_slash( array( $row ) ) );
			if ( did_action( 'elementor/loaded' ) ) {
				Importer::elementor_meta( $page_id, Elementor::page_data( array( $row ) ), 'wp-page' );
			}
		} elseif ( get_post_type( $page_id ) !== 'page' || ! current_user_can( 'edit_post', $page_id ) || ! self::accepts( $page_id ) ) {
			return new WP_Error( 'loyalaxis_section', __( 'Sections cannot be added to this page.', 'loyalaxis' ) );
		} elseif ( Theme::is_elementor_page( $page_id ) ) {
			$document = \Elementor\Plugin::$instance->documents->get( $page_id );
			if ( ! $document || ! $document->save( array( 'elements' => array_merge( (array) $document->get_elements_data(), Elementor::page_data( array( $row ) ) ) ) ) ) {
				return new WP_Error( 'loyalaxis_section', __( 'Elementor did not save the page. Check that you may edit it.', 'loyalaxis' ) );
			}
		} else {
			$rows = array_values( array_filter( (array) get_post_meta( $page_id, Library::META, true ) ) );
			update_post_meta( $page_id, Library::META, wp_slash( array_merge( $rows, array( $row ) ) ) );
		}

		return array(
			'page_id'  => $page_id,
			'title'    => get_the_title( $page_id ),
			'edit_url' => Theme::is_elementor_page( $page_id ) ? add_query_arg( array( 'post' => $page_id, 'action' => 'elementor' ), admin_url( 'post.php' ) ) : (string) get_edit_post_link( $page_id, 'raw' ),
			'view_url' => (string) ( get_post_status( $page_id ) === 'publish' ? get_permalink( $page_id ) : get_preview_post_link( $page_id ) ),
		);
	}
}
