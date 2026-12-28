<?php

namespace LoyalAxisTheme\Templates;

use LoyalAxisTheme\Elementor\Integration as Elementor;
use LoyalAxisTheme\Sections\Categories;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Schema;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Applies a website template. Existing pages, menus, categories and products are never changed:
 * what the site already has under the same name is reused. What was replaced (theme settings,
 * front page, menu places) is kept, and undo() puts it back and removes untouched new content.
 */
final class Importer {

	const STATE = 'loyalaxis_import';

	/** Marks content a template created. */
	const FLAG = '_loyalaxis_template';

	const PARTS = array( 'settings', 'header', 'footer', 'blog', 'pages', 'menus', 'categories', 'products' );

	/** Settings that belong to a part of their own; "settings" covers all others. */
	const GROUPS = array( 'header' => '/^(header_|topbar_)/', 'footer' => '/^(footer_|social_)/', 'blog' => '/^(blog_|post_)/' );

	/** Which pages were created or reused for a template: page key, on the page itself. */
	const PAGE = '_loyalaxis_template_page';

	public static function state(): array {
		return (array) get_option( self::STATE, array() );
	}

	/** Where the menus of a template show a page: primary, footer, both or none. */
	public static function default_place( array $template, string $page ): string {
		$in = array();
		foreach ( $template['menus'] as $location => $items ) {
			if ( in_array( $page, array_column( $items, 'page' ), true ) ) {
				$in[ $location === 'primary' ? 'primary' : 'footer' ] = true;
			}
		}

		return count( $in ) === 2 ? 'both' : (string) ( key( $in ) ?? 'none' );
	}

	/**
	 * @param string[]             $parts Parts to import; empty means all.
	 * @param array<string,string> $pages Page key => primary, footer, both or none. Pages left out
	 *                                    are not created. Empty means all, in their usual menus.
	 * @return array|WP_Error Numbers of created items.
	 */
	public static function import( string $id, array $parts, array $pages = array() ) {
		$template = Registry::get( $id );
		if ( ! $template ) {
			return new WP_Error( 'loyalaxis_template', __( 'This website template does not exist.', 'loyalaxis' ) );
		}
		if ( $template['type'] === 'shop' && ! class_exists( 'WooCommerce' ) ) {
			return new WP_Error( 'loyalaxis_woocommerce', __( 'This template needs WooCommerce. Activate it first.', 'loyalaxis' ) );
		}
		$parts   = array_intersect( self::PARTS, $parts ?: self::PARTS );
		$places  = array_intersect( $pages, array( 'primary', 'footer', 'both', 'none' ) );
		if ( $places ) {
			$template = self::arrange( $template, $places );
		}
		$created = array( 'posts' => array(), 'terms' => array(), 'menus' => array(), 'attributes' => array() );

		// Applying a second template must not make the first one the state undo() returns to.
		$previous = self::state();
		$state    = array(
			'template' => $id,
			'before'   => $previous['before'] ?? array(
				'options'        => (array) get_option( Options::OPTION, array() ),
				'show_on_front'  => get_option( 'show_on_front' ),
				'page_on_front'  => (int) get_option( 'page_on_front' ),
				'page_for_posts' => (int) get_option( 'page_for_posts' ),
				'wp_page_for_privacy_policy' => (int) get_option( 'wp_page_for_privacy_policy' ),
				'locations'      => (array) get_theme_mod( 'nav_menu_locations', array() ),
			),
			'created'  => $previous['created'] ?? $created,
		);

		$categories = array();
		if ( class_exists( 'WooCommerce' ) ) {
			if ( in_array( 'categories', $parts, true ) ) {
				$categories = self::categories( $template['categories'], $created );
			}
			if ( in_array( 'products', $parts, true ) ) {
				$categories = self::products( $template, $id, $created );
			}
		}
		$settings = self::settings( $template['settings'], $parts );
		if ( $settings ) {
			Options::save( $settings );
		}
		$pages = array();
		if ( in_array( 'pages', $parts, true ) ) {
			$pages = self::pages( $template, $id, $categories, $created );
			if ( ! empty( $template['cta_page'] ) && ! empty( $pages[ $template['cta_page'] ] ) && in_array( 'header', $parts, true ) ) {
				Options::save( array( 'header_cta_url' => get_permalink( $pages[ $template['cta_page'] ] ) ) );
			}
		}
		if ( in_array( 'menus', $parts, true ) ) {
			self::menus( $template['menus'], $pages, $id, $created );
		}

		foreach ( $created as $type => $ids ) {
			$state['created'][ $type ] = array_values( array_unique( array_merge( $state['created'][ $type ] ?? array(), $ids ) ) );
		}
		update_option( self::STATE, $state, false );
		do_action( 'loyalaxis_template_applied', $id, $created );

		return array( 'pages_and_products' => count( $created['posts'] ), 'categories' => count( $created['terms'] ), 'menus' => count( $created['menus'] ) );
	}

	/** The settings of the chosen parts. */
	private static function settings( array $settings, array $parts ): array {
		return array_filter( $settings, static function ( $key ) use ( $parts ) {
			foreach ( self::GROUPS as $part => $pattern ) {
				if ( preg_match( $pattern, $key ) ) {
					return in_array( $part, $parts, true );
				}
			}

			return in_array( 'settings', $parts, true );
		}, ARRAY_FILTER_USE_KEY );
	}

	/** Keeps only the chosen pages and moves them between the main menu and the footer. */
	private static function arrange( array $template, array $places ): array {
		$template['home']  = isset( $places['home'] ) ? $template['home'] : null;
		$template['pages'] = array_intersect_key( $template['pages'], $places );
		foreach ( $template['menus'] as $location => $items ) {
			$template['menus'][ $location ] = array_values( array_filter( $items, static function ( $item ) use ( $places, $location ) {
				$page = $item['page'] ?? '';

				return $page === '' || in_array( $places[ $page ] ?? 'none', array( 'both', $location === 'primary' ? 'primary' : 'footer' ), true );
			} ) );
		}
		foreach ( $places as $key => $place ) {
			$title = $key === 'home' ? __( 'Home', 'loyalaxis' ) : ( $template['pages'][ $key ]['title'] ?? '' );
			$now   = self::default_place( $template, $key );
			if ( $title === '' ) {
				continue;
			}
			$item = array( 'title' => $title, 'page' => $key );
			if ( in_array( $place, array( 'primary', 'both' ), true ) && ! in_array( $now, array( 'primary', 'both' ), true ) ) {
				$template['menus']['primary'] = $key === 'home' ? array_merge( array( $item ), $template['menus']['primary'] ?? array() ) : array_merge( $template['menus']['primary'] ?? array(), array( $item ) );
			}
			if ( in_array( $place, array( 'footer', 'both' ), true ) && ! in_array( $now, array( 'footer', 'both' ), true ) ) {
				$template['menus']['footer-2'][] = $item;
			}
		}

		return $template;
	}

	/** @return array|WP_Error */
	public static function undo() {
		$state = self::state();
		if ( ! $state ) {
			return new WP_Error( 'loyalaxis_undo', __( 'There is no applied template to undo.', 'loyalaxis' ) );
		}
		$before = $state['before'];
		update_option( Options::OPTION, $before['options'], true );
		foreach ( array( 'show_on_front', 'page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy' ) as $option ) {
			if ( isset( $before[ $option ] ) ) {
				update_option( $option, $before[ $option ] );
			}
		}
		set_theme_mod( 'nav_menu_locations', $before['locations'] );

		$kept = 0;
		foreach ( $state['created']['posts'] as $post_id ) {
			$post = get_post( $post_id );
			if ( ! $post || ! get_post_meta( $post_id, self::FLAG, true ) ) {
				continue;
			}
			// Content someone edited after the import is theirs now.
			if ( get_post_meta( $post_id, self::FLAG . '_hash', true ) === self::hash( $post ) ) {
				$product = $post->post_type === 'product' ? wc_get_product( $post_id ) : null;
				if ( $product && ! $product->get_total_sales() ) {
					$product->delete( true );
				} else {
					wp_trash_post( $post_id );
				}
			} else {
				$kept++;
			}
		}
		foreach ( $state['created']['menus'] as $menu_id ) {
			wp_delete_nav_menu( $menu_id );
		}
		// Children first, so an emptied parent can go too.
		foreach ( array_reverse( $state['created']['terms'] ) as $term_id ) {
			clean_term_cache( $term_id, 'product_cat' );
			$term = get_term( $term_id, 'product_cat' );
			if ( $term instanceof \WP_Term && ! get_objects_in_term( $term_id, 'product_cat' ) && ! get_term_children( $term_id, 'product_cat' ) ) {
				wp_delete_term( $term_id, 'product_cat' );
			}
		}
		foreach ( $state['created']['attributes'] ?? array() as $attribute_id ) {
			$taxonomy = wc_attribute_taxonomy_name_by_id( $attribute_id );
			$terms    = $taxonomy !== '' ? get_terms( array( 'taxonomy' => $taxonomy, 'fields' => 'ids', 'hide_empty' => false ) ) : array();
			if ( $taxonomy !== '' && ( ! $terms || is_wp_error( $terms ) || ! get_objects_in_term( $terms, $taxonomy ) ) ) {
				wc_delete_attribute( $attribute_id );
			}
		}
		delete_option( self::STATE );

		return array( 'kept' => $kept );
	}

	private static function hash( \WP_Post $post ): string {
		return md5( $post->post_title . '|' . $post->post_content . '|' . get_post_meta( $post->ID, '_elementor_data', true ) . '|' . wp_json_encode( get_post_meta( $post->ID, Library::META, true ) ) . '|' . get_post_meta( $post->ID, '_price', true ) );
	}

	private static function mark( int $post_id, string $template, array &$created ): void {
		update_post_meta( $post_id, self::FLAG, $template );
		update_post_meta( $post_id, self::FLAG . '_hash', self::hash( get_post( $post_id ) ) );
		$created['posts'][] = $post_id;
	}

	/** @return array<string,int> Category slug => id. */
	private static function categories( array $list, array &$created, int $parent = 0 ): array {
		$ids = array();
		foreach ( $list as $order => $category ) {
			$found = get_terms( array( 'taxonomy' => 'product_cat', 'name' => $category['name'], 'parent' => $parent, 'hide_empty' => false, 'number' => 1 ) );
			if ( $found && ! is_wp_error( $found ) ) {
				$term_id = $found[0]->term_id;
			} else {
				$term = wp_insert_term( $category['name'], 'product_cat', array( 'parent' => $parent, 'description' => $category['description'] ?? '' ) );
				if ( is_wp_error( $term ) ) {
					continue;
				}
				$term_id            = $term['term_id'];
				$created['terms'][] = $term_id;
				update_term_meta( $term_id, 'order', $order );
			}
			if ( ! empty( $category['icon'] ) && ! get_term_meta( $term_id, '_loyalaxis_icon', true ) ) {
				update_term_meta( $term_id, '_loyalaxis_icon', sanitize_key( $category['icon'] ) );
			}
			if ( ! empty( $category['photo'] ) && ! get_term_meta( $term_id, Categories::PHOTO, true ) ) {
				update_term_meta( $term_id, Categories::PHOTO, sanitize_text_field( $category['photo'] ) );
			}
			$ids[ $category['slug'] ?? $category['name'] ] = $term_id;
			$ids += self::categories( $category['children'] ?? array(), $created, $term_id );
		}

		return $ids;
	}

	/**
	 * Sample products, with variations where the template describes options.
	 *
	 * @return array<string,int> Category slug => id.
	 */
	private static function products( array $template, string $id, array &$created ): array {
		// The attribute filters read this table; WooCommerce would otherwise fill it later, in the background.
		add_filter( 'pre_option_woocommerce_attribute_lookup_direct_updates', static function () {
			return 'yes';
		} );
		$categories = self::categories( $template['categories'], $created );
		foreach ( $template['products'] as $item ) {
			$existing = get_posts( array( 'post_type' => 'product', 'title' => $item['name'], 'post_status' => array( 'publish', 'draft', 'private' ), 'fields' => 'ids', 'numberposts' => 1 ) );
			if ( $existing ) {
				continue;
			}
			$product = Samples::product( $item );
			$product->set_category_ids( array_filter( array( $categories[ $item['category'] ] ?? 0 ) ) );
			if ( empty( $item['options'] ) ) {
				self::mark( $product->save(), $id, $created );
				continue;
			}
			$attribute = self::attribute( $item['options']['slug'], $item['options']['name'], $created );
			$slugs     = array();
			$term_ids  = array();
			foreach ( $item['options']['values'] as $order => $value ) {
				$term = get_term_by( 'name', $value['name'], $attribute->get_name() );
				$term = $term ?: get_term( wp_insert_term( $value['name'], $attribute->get_name() )['term_id'] ?? 0, $attribute->get_name() );
				if ( get_term_meta( $term->term_id, 'order', true ) === '' ) {
					update_term_meta( $term->term_id, 'order', $order );
				}
				$term_ids[]              = $term->term_id;
				$slugs[ $value['name'] ] = $term->slug;
			}
			$attribute->set_options( $term_ids );
			$attribute->set_visible( true );
			$attribute->set_variation( true );
			$product->set_attributes( array( $attribute ) );
			$product_id = $product->save();
			foreach ( $item['options']['values'] as $value ) {
				$variation = new \WC_Product_Variation();
				$variation->set_parent_id( $product_id );
				$variation->set_attributes( array( $attribute->get_name() => $slugs[ $value['name'] ] ) );
				$variation->set_regular_price( Samples::price( $value, 'price' ) );
				$variation->set_sale_price( Samples::price( $value, 'sale' ) );
				$variation->save();
			}
			\WC_Product_Variable::sync( $product_id );
			self::mark( $product_id, $id, $created );
		}

		return $categories;
	}

	/** A shared attribute, so the product filters can use it. */
	private static function attribute( string $slug, string $label, array &$created ): \WC_Product_Attribute {
		$name         = wc_attribute_taxonomy_name( $slug );
		$attribute_id = wc_attribute_taxonomy_id_by_name( $slug );
		if ( ! $attribute_id ) {
			$attribute_id = (int) wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'order_by' => 'menu_order' ) );
			$created['attributes'][] = $attribute_id;
		}
		if ( ! taxonomy_exists( $name ) ) {
			// WooCommerce registers a new attribute on the next request; its terms are needed now.
			register_taxonomy( $name, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		}
		$attribute = new \WC_Product_Attribute();
		$attribute->set_id( $attribute_id );
		$attribute->set_name( $name );

		return $attribute;
	}

	/** Category slugs and @links a template uses in its sections, as ids and addresses of this site. */
	private static function resolve( array $sections, array $categories, array $pages ): array {
		foreach ( $sections as &$row ) {
			if ( isset( $row[1]['ids'] ) ) {
				$row[1]['ids'] = array_values( array_intersect_key( $categories, array_flip( $row[1]['ids'] ) ) );
			}
			if ( isset( $row[1] ) ) {
				array_walk_recursive( $row[1], static function ( &$value ) use ( $categories, $pages ) {
					if ( is_string( $value ) && strpos( $value, '@' ) === 0 ) {
						list( $type, $key ) = array_pad( explode( ':', substr( $value, 1 ), 2 ), 2, '' );
						if ( $type === 'cat' && isset( $categories[ $key ] ) ) {
							$link  = get_term_link( (int) $categories[ $key ], 'product_cat' );
							$value = is_string( $link ) ? $link : self::link( 'shop' );
						} elseif ( $type === 'page' && isset( $pages[ $key ] ) ) {
							$value = (string) get_permalink( $pages[ $key ] );
						} else {
							$value = self::link( $type === 'cat' ? 'shop' : $type );
						}
					}
				} );
			}
		}

		return $sections;
	}

	/** @return array<string,int> Page key => id. */
	private static function pages( array $template, string $id, array $categories, array &$created ): array {
		$home  = $template['home'] === null ? array() : array( 'home' => array( 'title' => __( 'Home', 'loyalaxis' ), 'sections' => $template['home'] ) );
		$pages = $home + $template['pages'];
		$ids   = array();
		$new   = array();
		foreach ( $pages as $key => $page ) {
			$existing = self::existing_page( $id, $key, $page['title'] );
			if ( $existing ) {
				$ids[ $key ] = $existing;
				continue;
			}
			$post_id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $page['title'], 'post_content' => wp_slash( $page['content'] ?? '' ), 'comment_status' => 'closed' ), true );
			if ( is_wp_error( $post_id ) ) {
				continue;
			}
			$ids[ $key ] = $post_id;
			$new[ $key ] = $post_id;
		}
		// Sections can link to any page of the template, so they are filled in once all pages exist.
		foreach ( $new as $key => $post_id ) {
			if ( ! empty( $pages[ $key ]['sections'] ) ) {
				$sections = self::resolve( $pages[ $key ]['sections'], $categories, $ids );
				// Kept next to the Elementor data: the page still shows if Elementor is switched off.
				update_post_meta( $post_id, Library::META, wp_slash( $sections ) );
				if ( did_action( 'elementor/loaded' ) ) {
					self::elementor_meta( $post_id, Elementor::page_data( $sections ), 'wp-page' );
				}
			}
			update_post_meta( $post_id, self::PAGE, $key );
			self::mark( $post_id, $id, $created );
		}
		if ( ! empty( $ids['privacy'] ) && get_post_status( (int) get_option( 'wp_page_for_privacy_policy' ) ) !== 'publish' ) {
			update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );
		}
		if ( ! empty( $ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $ids['home'] );
			if ( ! empty( $ids['blog'] ) && ! get_option( 'page_for_posts' ) ) {
				update_option( 'page_for_posts', $ids['blog'] );
			}
		}

		return $ids;
	}

	/** A page of an earlier import of this template, or any published page with that title. */
	private static function existing_page( string $id, string $key, string $title ): int {
		$query = array( 'post_type' => 'page', 'post_status' => 'publish', 'fields' => 'ids', 'numberposts' => 1 );
		$found = get_posts( $query + array( 'meta_query' => array( array( 'key' => self::FLAG, 'value' => $id ), array( 'key' => self::PAGE, 'value' => $key ) ) ) );
		// Two templates have different home pages under the same title, so a title is not enough there.
		if ( ! $found && $key !== 'home' ) {
			$found = get_posts( $query + array( 'title' => $title ) );
		}
		if ( ! $found && $key === 'privacy' && get_post_status( (int) get_option( 'wp_page_for_privacy_policy' ) ) === 'publish' ) {
			$found = array( get_option( 'wp_page_for_privacy_policy' ) );
		}

		return (int) ( $found[0] ?? 0 );
	}

	private static function elementor_meta( int $post_id, array $data, string $type ): void {
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', $type );
		update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
	}

	/** A menu this importer made earlier for the same place, if nobody has changed it since. */
	private static function own_menu( string $location ): int {
		foreach ( get_terms( array( 'taxonomy' => 'nav_menu', 'hide_empty' => false, 'fields' => 'ids', 'meta_key' => self::FLAG, 'meta_value' => $location ) ) as $menu_id ) {
			if ( get_term_meta( $menu_id, self::FLAG . '_hash', true ) === self::menu_hash( $menu_id ) ) {
				return (int) $menu_id;
			}
		}

		return 0;
	}

	private static function menu_hash( int $menu_id ): string {
		return md5( (string) wp_json_encode( array_map( static function ( $item ) {
			return array( $item->ID, $item->title, $item->url, $item->menu_order, $item->menu_item_parent );
		}, (array) wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) ) ) ) );
	}

	private static function menus( array $menus, array $pages, string $id, array &$created ): void {
		$locations = (array) get_theme_mod( 'nav_menu_locations', array() );
		$names     = get_registered_nav_menus();
		foreach ( $menus as $location => $items ) {
			$menu_id = self::own_menu( $location );
			if ( $menu_id ) {
				foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
					wp_delete_post( $item->ID, true );
				}
			} else {
				$name = $names[ $location ] ?? $location;
				for ( $i = 2; wp_get_nav_menu_object( $name ); $i++ ) {
					$name = ( $names[ $location ] ?? $location ) . ' ' . $i;
				}
				$menu_id = wp_create_nav_menu( $name );
				if ( is_wp_error( $menu_id ) ) {
					continue;
				}
				$created['menus'][] = $menu_id;
				update_term_meta( $menu_id, self::FLAG, $location );
			}
			foreach ( $items as $item ) {
				$args = array( 'menu-item-title' => $item['title'], 'menu-item-status' => 'publish' );
				$page = $item['page'] ?? '';
				if ( $page !== '' && ! empty( $pages[ $page ] ) ) {
					$args += array( 'menu-item-object' => 'page', 'menu-item-object-id' => $pages[ $page ], 'menu-item-type' => 'post_type' );
				} else {
					$args += array( 'menu-item-type' => 'custom', 'menu-item-url' => self::link( $item['link'] ?? '' ) );
				}
				wp_update_nav_menu_item( $menu_id, 0, $args );
			}
			wp_cache_delete( $menu_id, 'nav_menu_relationships' );
			update_term_meta( $menu_id, self::FLAG . '_hash', self::menu_hash( $menu_id ) );
			$locations[ $location ] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	private static function link( string $link ): string {
		$woo = class_exists( 'WooCommerce' );
		if ( $link === 'shop' && $woo ) {
			return (string) wc_get_page_permalink( 'shop' );
		}
		if ( $link === 'sale' && $woo ) {
			return add_query_arg( \LoyalAxisTheme\Woo\Filters::SALE, '1', wc_get_page_permalink( 'shop' ) );
		}
		if ( $link === 'account' && $woo ) {
			return (string) wc_get_page_permalink( 'myaccount' );
		}

		return $link !== '' && $link[0] === '#' ? $link : home_url( '/' );
	}

	/** Elementor document type and display condition of each Theme Builder template. */
	const BUILDER = array(
		'header'          => array( 'header', 'include/general' ),
		'footer'          => array( 'footer', 'include/general' ),
		'archive'         => array( 'archive', 'include/archive' ),
		'single-post'     => array( 'single-post', 'include/singular/post' ),
		'product'         => array( 'product', 'include/product' ),
		'product-archive' => array( 'product-archive', 'include/product_archive' ),
	);

	/** Lists and single pages: one widget with the chosen design, below the breadcrumbs. */
	const BUILDER_WIDGETS = array(
		'archive'         => array( 'loyalaxis-post-list', 'blog_layout' ),
		'single-post'     => array( 'loyalaxis-post', 'post_layout' ),
		'product'         => array( 'loyalaxis-product', 'product_layout' ),
		'product-archive' => array( 'loyalaxis-product-archive', 'shop_layout' ),
	);

	/** @return array|WP_Error Edit address of the new template. */
	private static function create_page_template( string $type, string $design ) {
		list( $widget, $setting ) = self::BUILDER_WIDGETS[ $type ];
		if ( ! isset( Schema::fields()[ $setting ]['choices'][ $design ] ) ) {
			return new WP_Error( 'loyalaxis_builder', __( 'This design does not exist.', 'loyalaxis' ) );
		}
		$names    = array(
			'archive'         => __( 'LoyalAxis blog list', 'loyalaxis' ),
			'single-post'     => __( 'LoyalAxis article', 'loyalaxis' ),
			'product'         => __( 'LoyalAxis product page', 'loyalaxis' ),
			'product-archive' => __( 'LoyalAxis shop', 'loyalaxis' ),
		);
		$options  = array( 'design' => $design ) + ( $type === 'product-archive' ? array( 'heading' => 'yes' ) : array() );
		$widgets  = array( Elementor::widget( 'loyalaxis-breadcrumb' ), Elementor::widget( $widget, $options ) );
		$elements = array( Elementor::container( $widgets, array(
			'css_classes' => 'la-container la-page',
			'html_tag'    => 'main',
			'padding'     => array( 'unit' => 'px', 'top' => '20', 'right' => '16', 'bottom' => '56', 'left' => '16', 'isLinked' => false ),
		) ) );

		return self::save_builder_template( $type, $names[ $type ], $elements );
	}

	/** @return array|WP_Error */
	private static function save_builder_template( string $type, string $name, array $elements ) {
		list( $document, $condition ) = self::BUILDER[ $type ];
		$post_id                      = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'post_title' => $name ), true );
		if ( is_wp_error( $post_id ) ) {
			return $post_id;
		}
		self::elementor_meta( $post_id, $elements, $document );
		wp_set_object_terms( $post_id, $document, 'elementor_library_type' );
		update_post_meta( $post_id, '_elementor_conditions', array( $condition ) );
		if ( class_exists( '\ElementorPro\Modules\ThemeBuilder\Module' ) ) {
			\ElementorPro\Modules\ThemeBuilder\Module::instance()->get_conditions_manager()->get_cache()->regenerate();
		}

		return array( 'edit_url' => add_query_arg( array( 'post' => $post_id, 'action' => 'elementor' ), admin_url( 'post.php' ) ) );
	}

	/**
	 * Creates a template in Elementor Theme Builder and shows it wherever it applies. Headers and
	 * footers are made of separate widgets, so every part can be moved.
	 *
	 * @return array|WP_Error Edit address of the new template.
	 */
	public static function create_builder_template( string $type, string $design ) {
		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			return new WP_Error( 'loyalaxis_builder', __( 'Theme Builder is part of Elementor Pro. Activate it first.', 'loyalaxis' ) );
		}
		if ( isset( self::BUILDER_WIDGETS[ $type ] ) ) {
			return self::create_page_template( $type, $design );
		}
		$parts = array(
			'header' => array(
				'standard' => array( array( 'logo', 'menu', 'phone', 'search', 'scheme', 'account', 'cart' ) ),
				'floating' => array( array( 'logo', 'menu', 'phone', 'search', 'scheme', 'account', 'cart' ) ),
				'market'   => array( array( 'logo', 'search', 'phone', 'scheme', 'account', 'cart' ), array( 'menu' ) ),
				'centered' => array( array( 'search', 'logo', 'scheme', 'account', 'cart' ), array( 'menu' ) ),
				'stacked'  => array( array( 'phone', 'social' ), array( 'logo', 'menu', 'search', 'scheme', 'account', 'cart' ) ),
				'minimal'  => array( array( 'logo', 'menu', 'scheme', 'cart' ) ),
			),
			'footer' => array(
				'columns'  => array( array( 'logo', 'footer-1', 'footer-2', 'contact-list' ), array( 'social', 'badges' ), array( 'copyright' ) ),
				'statement' => array( array( 'tagline' ), array( 'logo', 'footer-1', 'footer-2', 'contact-list' ), array( 'social', 'badges' ), array( 'copyright' ) ),
				'store'    => array( array( 'logo', 'contact-list' ), array( 'footer-1', 'footer-2', 'newsletter', 'badges' ), array( 'copyright', 'social' ) ),
				'centered' => array( array( 'logo' ), array( 'footer-1' ), array( 'social' ), array( 'copyright' ) ),
				'simple'   => array( array( 'copyright', 'footer-1', 'social' ) ),
			),
		);
		if ( ! isset( $parts[ $type ][ $design ] ) ) {
			return new WP_Error( 'loyalaxis_builder', __( 'This design does not exist.', 'loyalaxis' ) );
		}
		$rows = array();
		foreach ( $parts[ $type ][ $design ] as $row ) {
			$widgets = array();
			foreach ( $row as $name ) {
				if ( ( $name === 'cart' && ( ! class_exists( 'WooCommerce' ) || ! Options::get( 'header_cart' ) ) ) || ( $name === 'account' && ! Options::get( 'header_account' ) ) || ( $name === 'scheme' && ! Options::get( 'scheme_toggle' ) ) ) {
					continue;
				}
				$widgets[] = strpos( $name, 'footer-' ) === 0
					? Elementor::widget( 'loyalaxis-menu', array( 'location' => $name, 'vertical' => 'yes' ) )
					: Elementor::widget( 'loyalaxis-' . $name, $name === 'logo' && $type === 'footer' ? array( 'footer' => 'yes' ) : array() );
			}
			$rows[] = Elementor::container( $widgets, array(
				'content_width'        => 'boxed',
				'flex_direction'       => 'row',
				'flex_align_items'     => $type === 'header' ? 'center' : 'flex-start',
				'flex_justify_content' => count( $widgets ) > 1 ? 'space-between' : 'center',
				'padding'              => array( 'unit' => 'px', 'top' => '10', 'right' => '16', 'bottom' => '10', 'left' => '16', 'isLinked' => false ),
			), true );
		}
		$names   = array( 'header' => __( 'LoyalAxis header', 'loyalaxis' ), 'footer' => __( 'LoyalAxis footer', 'loyalaxis' ) );

		return self::save_builder_template( $type, $names[ $type ], array( Elementor::container( $rows, array( 'html_tag' => $type, 'css_classes' => 'la-' . $type . ' la-' . $type . '-builder' ) ) ) );
	}
}
