<?php

namespace LoyalAxisTheme\Woo;

use Automattic\WooCommerce\Internal\ProductAttributesLookup\Filterer;
use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/**
 * Product filters. Attributes, price and rating use WooCommerce's own query arguments
 * (filter_*, min_price, max_price, rating_filter), so variations are matched by its attribute
 * lookup table. Categories (la_cats), stock (la_stock) and sale (la_sale) are added here.
 *
 * Every option is a plain link, so the filters work without JavaScript; shop.js loads the
 * same address in the background.
 */
final class Filters {

	const CATS  = 'la_cats';
	const STOCK = 'la_stock';
	const SALE  = 'la_sale';

	public static function boot(): void {
		add_action( 'woocommerce_product_query', array( __CLASS__, 'apply' ) );
		add_filter( 'wp_robots', array( __CLASS__, 'robots' ) );
	}

	public static function apply( \WP_Query $query ): void {
		$cats = self::selected_cats();
		if ( $cats ) {
			$tax_query   = (array) $query->get( 'tax_query' );
			$tax_query[] = array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $cats, 'include_children' => true );
			$query->set( 'tax_query', $tax_query );
		}
		if ( ! empty( $_GET[ self::SALE ] ) ) {
			$ids    = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
			$within = array_filter( (array) $query->get( 'post__in' ) );
			$query->set( 'post__in', $within ? array_merge( array( 0 ), array_intersect( $within, $ids ) ) : $ids );
		}
		if ( ! empty( $_GET[ self::STOCK ] ) ) {
			add_filter( 'posts_where', static function ( $where, $q ) use ( $query ) {
				global $wpdb;

				return $q === $query ? $where . " AND {$wpdb->posts}.ID IN ( SELECT product_id FROM {$wpdb->wc_product_meta_lookup} WHERE stock_status = 'instock' )" : $where;
			}, 10, 2 );
		}
	}

	/** Filtered lists repeat the content of the category, so search engines follow but do not index them. */
	public static function robots( array $robots ): array {
		if ( self::active() && ( is_shop() || is_product_taxonomy() ) ) {
			$robots['noindex'] = true;
			$robots['follow']  = true;
		}

		return $robots;
	}

	private static function selected_cats(): array {
		return array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET[ self::CATS ] ?? '' ) ) ) ) );
	}

	/** Query arguments of the current list, without paging. */
	private static function args(): array {
		$args = array();
		foreach ( wp_unslash( $_GET ) as $key => $value ) {
			if ( is_scalar( $value ) && $key !== 'paged' && $key !== 'product-page' && (string) $value !== '' ) {
				$args[ sanitize_key( $key ) ] = sanitize_text_field( (string) $value );
			}
		}

		return $args;
	}

	private static function base(): string {
		if ( is_product_taxonomy() ) {
			return (string) get_term_link( get_queried_object() );
		}

		return is_search() ? home_url( '/' ) : (string) wc_get_page_permalink( 'shop' );
	}

	private static function link( array $change ): string {
		$args = array_filter( array_merge( self::args(), $change ), static function ( $value ) {
			return $value !== null && $value !== '';
		} );

		return add_query_arg( array_map( 'rawurlencode', $args ), self::base() );
	}

	/** Adds a value to a comma-separated argument, or takes it out. */
	private static function toggle( string $key, string $value ): string {
		$values = array_filter( explode( ',', self::args()[ $key ] ?? '' ), 'strlen' );
		$values = in_array( $value, $values, true ) ? array_diff( $values, array( $value ) ) : array_merge( $values, array( $value ) );

		return self::link( array( $key => implode( ',', $values ) ) );
	}

	/** Chosen filters as label => address without that filter. */
	public static function active(): array {
		$active = array();
		foreach ( self::selected_cats() as $id ) {
			$term = get_term( $id, 'product_cat' );
			if ( $term instanceof \WP_Term ) {
				$active[] = array( $term->name, self::toggle( self::CATS, (string) $id ) );
			}
		}
		foreach ( \WC_Query::get_layered_nav_chosen_attributes() as $taxonomy => $data ) {
			foreach ( $data['terms'] as $slug ) {
				$term = get_term_by( 'slug', $slug, $taxonomy );
				if ( $term ) {
					$active[] = array( $term->name, self::toggle( 'filter_' . wc_attribute_taxonomy_slug( $taxonomy ), urldecode( $slug ) ) );
				}
			}
		}
		$args = self::args();
		if ( isset( $args['min_price'] ) || isset( $args['max_price'] ) ) {
			$min      = isset( $args['min_price'] ) ? wp_strip_all_tags( wc_price( (float) $args['min_price'] ) ) : '';
			$max      = isset( $args['max_price'] ) ? wp_strip_all_tags( wc_price( (float) $args['max_price'] ) ) : '';
			$active[] = array( html_entity_decode( trim( $min . ' – ' . $max, ' –' ) ), self::link( array( 'min_price' => null, 'max_price' => null ) ) );
		}
		if ( ! empty( $args['rating_filter'] ) ) {
			foreach ( explode( ',', $args['rating_filter'] ) as $rating ) {
				/* translators: %s: number of stars */
				$active[] = array( sprintf( __( '%s stars', 'loyalaxis' ), number_format_i18n( (int) $rating ) ), self::toggle( 'rating_filter', $rating ) );
			}
		}
		if ( ! empty( $args[ self::STOCK ] ) ) {
			$active[] = array( __( 'In stock', 'loyalaxis' ), self::link( array( self::STOCK => null ) ) );
		}
		if ( ! empty( $args[ self::SALE ] ) ) {
			$active[] = array( __( 'On sale', 'loyalaxis' ), self::link( array( self::SALE => null ) ) );
		}

		return $active;
	}

	public static function chips(): void {
		$active = self::active();
		if ( ! $active ) {
			return;
		}
		echo '<div class="la-chips">';
		foreach ( $active as list( $label, $url ) ) {
			/* translators: %s: name of the filter */
			echo '<a href="' . esc_url( $url ) . '" rel="nofollow" data-la-filter aria-label="' . esc_attr( sprintf( __( 'Remove filter: %s', 'loyalaxis' ), $label ) ) . '">' . esc_html( $label ) . Icons::get( 'close', 14 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		$keep = array_intersect_key( self::args(), array_flip( array( 's', 'post_type', 'orderby' ) ) );
		echo '<a class="la-chips-clear" href="' . esc_url( add_query_arg( array_map( 'rawurlencode', $keep ), self::base() ) ) . '" rel="nofollow" data-la-filter>' . esc_html__( 'Clear all', 'loyalaxis' ) . '</a></div>';
	}

	public static function render(): void {
		$enabled = (array) Options::get( 'shop_filters' );
		if ( in_array( 'categories', $enabled, true ) ) {
			self::categories();
		}
		$switches = array_filter( array(
			self::STOCK => in_array( 'stock', $enabled, true ) ? __( 'Only products in stock', 'loyalaxis' ) : '',
			self::SALE  => in_array( 'sale', $enabled, true ) ? __( 'Only products on sale', 'loyalaxis' ) : '',
		) );
		if ( $switches ) {
			echo '<div class="la-filter la-filter-switches">';
			foreach ( $switches as $key => $label ) {
				$on = ! empty( self::args()[ $key ] );
				self::option( self::link( array( $key => $on ? null : '1' ) ), $label, $on, null, 'la-switch' );
			}
			echo '</div>';
		}
		if ( in_array( 'price', $enabled, true ) ) {
			self::price();
		}
		if ( in_array( 'attributes', $enabled, true ) ) {
			self::attributes();
		}
		if ( in_array( 'rating', $enabled, true ) ) {
			self::group( __( 'Rating', 'loyalaxis' ), ! empty( self::args()['rating_filter'] ), static function () {
				$chosen = explode( ',', self::args()['rating_filter'] ?? '' );
				foreach ( array( 5, 4, 3, 2, 1 ) as $rating ) {
					/* translators: %s: number of stars */
					self::option( self::toggle( 'rating_filter', (string) $rating ), sprintf( __( '%s stars', 'loyalaxis' ), number_format_i18n( $rating ) ), in_array( (string) $rating, $chosen, true ) );
				}
			} );
		}
	}

	private static function group( string $title, bool $open, callable $body ): void {
		echo '<details class="la-filter"' . ( $open ? ' open' : '' ) . '><summary>' . esc_html( $title ) . Icons::get( 'chevron', 18 ) . '</summary><div class="la-filter-body">'; // phpcs:ignore WordPress.Security.EscapeOutput
		$body();
		echo '</div></details>';
	}

	private static function option( string $url, string $label, bool $on, ?int $count = null, string $class = 'la-check' ): void {
		echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '" rel="nofollow" role="checkbox" aria-checked="' . ( $on ? 'true' : 'false' ) . '" data-la-filter><span>' . esc_html( $label ) . '</span>' . ( $count !== null ? '<small>' . esc_html( number_format_i18n( $count ) ) . '</small>' : '' ) . '</a>';
	}

	/** On a category page its subcategories; elsewhere the main categories, several at a time. */
	private static function categories(): void {
		$current = is_product_category() ? get_queried_object() : null;
		$chosen  = self::selected_cats();
		$parent  = $current ? $current->term_id : 0;
		$terms   = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => true, 'orderby' => 'menu_order', 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
		if ( is_wp_error( $terms ) || ( ! $terms && ! $current ) ) {
			return;
		}
		self::group( __( 'Categories', 'loyalaxis' ), true, static function () use ( $terms, $chosen, $current ) {
			if ( $current ) {
				$up = $current->parent ? get_term( $current->parent, 'product_cat' ) : null;
				echo '<a class="la-filter-up" href="' . esc_url( $up instanceof \WP_Term ? get_term_link( $up ) : wc_get_page_permalink( 'shop' ) ) . '">' . Icons::get( 'chevron', 16 ) . esc_html( $up instanceof \WP_Term ? $up->name : __( 'All categories', 'loyalaxis' ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
			}
			foreach ( $terms as $term ) {
				self::option( self::toggle( self::CATS, (string) $term->term_id ), $term->name, in_array( $term->term_id, $chosen, true ), (int) $term->count );
				$children = in_array( $term->term_id, $chosen, true ) || array_intersect( $chosen, get_term_children( $term->term_id, 'product_cat' ) )
					? get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $term->term_id, 'hide_empty' => true, 'orderby' => 'menu_order' ) ) : array();
				if ( $children && ! is_wp_error( $children ) ) {
					echo '<div class="la-filter-children">';
					foreach ( $children as $child ) {
						// A subcategory narrows its parent instead of being added to it.
						$rest = array_diff( $chosen, array( $term->term_id ) );
						$on   = in_array( $child->term_id, $chosen, true );
						$next = $on ? array_diff( $rest, array( $child->term_id ) ) : array_merge( $rest, array( $child->term_id ) );
						self::option( self::link( array( self::CATS => implode( ',', $next ?: ( $on ? array( $term->term_id ) : array() ) ) ) ), $child->name, $on, (int) $child->count );
					}
					echo '</div>';
				}
			}
		} );
	}

	private static function price(): void {
		$bounds = self::price_bounds();
		if ( $bounds[1] <= $bounds[0] ) {
			return;
		}
		$args = self::args();
		self::group( __( 'Price', 'loyalaxis' ), isset( $args['min_price'] ) || isset( $args['max_price'] ), static function () use ( $bounds, $args ) {
			echo '<form class="la-price-filter" method="get" action="' . esc_url( self::base() ) . '" data-la-price>';
			foreach ( array_diff_key( $args, array( 'min_price' => 1, 'max_price' => 1 ) ) as $key => $value ) {
				echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '">';
			}
			foreach ( array( 'min_price' => array( __( 'From', 'loyalaxis' ), $bounds[0] ), 'max_price' => array( __( 'To', 'loyalaxis' ), $bounds[1] ) ) as $name => list( $label, $bound ) ) {
				echo '<label>' . esc_html( $label ) . '<input type="number" inputmode="numeric" name="' . esc_attr( $name ) . '" min="' . esc_attr( $bounds[0] ) . '" max="' . esc_attr( $bounds[1] ) . '" step="any" placeholder="' . esc_attr( $bound ) . '" value="' . esc_attr( $args[ $name ] ?? '' ) . '"></label>';
			}
			echo '<button type="submit" class="la-btn is-outline">' . esc_html__( 'Apply', 'loyalaxis' ) . '</button></form>';
		} );
	}

	/** Lowest and highest price in the current category, cached until a product changes. */
	private static function price_bounds(): array {
		global $wpdb;

		$term   = is_product_taxonomy() ? get_queried_object() : null;
		$key    = 'la_price_' . ( $term ? $term->term_id : 0 ) . '_' . \WC_Cache_Helper::get_transient_version( 'product' );
		$bounds = get_transient( $key );
		if ( ! is_array( $bounds ) ) {
			$where = '';
			if ( $term ) {
				$ids   = array_map( 'intval', array_merge( array( $term->term_taxonomy_id ), get_terms( array( 'taxonomy' => $term->taxonomy, 'child_of' => $term->term_id, 'fields' => 'tt_ids', 'hide_empty' => false ) ) ) );
				$where = "AND l.product_id IN ( SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id IN (" . implode( ',', $ids ) . ') )';
			}
			$row    = $wpdb->get_row( "SELECT MIN( l.min_price ) lo, MAX( l.max_price ) hi FROM {$wpdb->wc_product_meta_lookup} l INNER JOIN {$wpdb->posts} p ON p.ID = l.product_id AND p.post_type = 'product' AND p.post_status = 'publish' WHERE 1 = 1 $where" ); // phpcs:ignore WordPress.DB
			$bounds = array( floor( (float) ( $row->lo ?? 0 ) ), ceil( (float) ( $row->hi ?? 0 ) ) );
			set_transient( $key, $bounds, DAY_IN_SECONDS );
		}

		return $bounds;
	}

	private static function attributes(): void {
		$chosen = \WC_Query::get_layered_nav_chosen_attributes();
		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
			$terms    = taxonomy_exists( $taxonomy ) ? get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) ) : array();
			if ( ! $terms || is_wp_error( $terms ) ) {
				continue;
			}
			$counts   = self::counts( $terms, $taxonomy );
			$selected = $chosen[ $taxonomy ]['terms'] ?? array();
			$terms    = array_filter( $terms, static function ( $term ) use ( $counts, $selected ) {
				return ! empty( $counts[ $term->term_id ] ) || in_array( $term->slug, $selected, true );
			} );
			if ( ! $terms ) {
				continue;
			}
			$key = 'filter_' . $attribute->attribute_name;
			self::group( wc_attribute_label( $taxonomy ), (bool) $selected, static function () use ( $terms, $counts, $selected, $key, $attribute ) {
				foreach ( $terms as $term ) {
					$url = self::toggle( $key, urldecode( $term->slug ) );
					// Several values of one attribute widen the list: red or blue.
					self::option( add_query_arg( 'query_type_' . $attribute->attribute_name, 'or', $url ), $term->name, in_array( $term->slug, $selected, true ), (int) ( $counts[ $term->term_id ] ?? 0 ) );
				}
			} );
		}
	}

	/** Products per term within the current list, counted by WooCommerce. */
	private static function counts( array $terms, string $taxonomy ): array {
		$ids = wp_list_pluck( $terms, 'term_id' );
		try {
			return (array) wc_get_container()->get( Filterer::class )->get_filtered_term_product_counts( $ids, $taxonomy, 'or' );
		} catch ( \Throwable $e ) {
			return wp_list_pluck( $terms, 'count', 'term_id' );
		}
	}
}
