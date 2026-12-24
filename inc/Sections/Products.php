<?php

namespace LoyalAxisTheme\Sections;

defined( 'ABSPATH' ) || exit;

final class Products extends Section {

	public function id(): string {
		return 'products';
	}

	public function title(): string {
		return __( 'Products', 'loyalaxis' );
	}

	public function icon(): string {
		return 'eicon-products';
	}

	public function fields(): array {
		return array(
			'title'  => array( 'text', __( 'Title', 'loyalaxis' ), '' ),
			'text'   => array( 'textarea', __( 'Text', 'loyalaxis' ), '' ),
			'source' => self::source_field(),
			'ids'    => array( 'categories', __( 'From these categories', 'loyalaxis' ), array() ),
			'layout' => array( 'select', __( 'Design', 'loyalaxis' ), 'rail', array( 'rail' => __( 'Row to scroll', 'loyalaxis' ), 'grid' => __( 'Grid', 'loyalaxis' ), 'deal' => __( 'Colored offer strip', 'loyalaxis' ) ) ),
			'count'  => array( 'number', __( 'Number of products', 'loyalaxis' ), 12 ),
			'tint'   => array( 'toggle', __( 'Tinted background', 'loyalaxis' ), false ),
		);
	}

	public function is_static(): bool {
		return false;
	}

	public static function source_field(): array {
		return array( 'select', __( 'Show', 'loyalaxis' ), 'latest', array( 'latest' => __( 'Newest', 'loyalaxis' ), 'sale' => __( 'On sale', 'loyalaxis' ), 'popular' => __( 'Best selling', 'loyalaxis' ), 'featured' => __( 'Featured', 'loyalaxis' ), 'rated' => __( 'Best rated', 'loyalaxis' ) ) );
	}

	/** Matching product ids, cached until a product changes. */
	private static function ids( array $s ): array {
		$args = array(
			'status'     => 'publish',
			'visibility' => 'catalog',
			'limit'      => max( 1, min( 48, (int) $s['count'] ) ),
			'return'     => 'ids',
			'orderby'    => 'date',
			'order'      => 'DESC',
		);
		if ( get_option( 'woocommerce_hide_out_of_stock_items' ) === 'yes' ) {
			$args['stock_status'] = 'instock';
		}
		$cats = array_filter( array_map( 'intval', (array) $s['ids'] ) );
		if ( $cats ) {
			$args['product_category_id'] = $cats;
		}
		switch ( $s['source'] ) {
			case 'sale':
				$args['include'] = array_merge( array( 0 ), wc_get_product_ids_on_sale() );
				break;
			case 'featured':
				$args['featured'] = true;
				break;
			case 'popular':
				$args['meta_key'] = 'total_sales';
				$args['orderby']  = 'meta_value_num';
				break;
			case 'rated':
				$args['meta_key'] = '_wc_average_rating';
				$args['orderby']  = 'meta_value_num';
				break;
		}
		$key = 'la_products_' . md5( wp_json_encode( $args ) . determine_locale() . \WC_Cache_Helper::get_transient_version( 'product' ) );
		$ids = get_transient( $key );
		if ( ! is_array( $ids ) ) {
			$ids = wc_get_products( $args );
			set_transient( $key, $ids, 6 * HOUR_IN_SECONDS );
		}

		return $ids;
	}

	/** The products a section shows: samples in a template preview, products of the shop otherwise. */
	private static function find( array $s ): array {
		$template = \LoyalAxisTheme\Preview::template();
		$samples  = $template ? \LoyalAxisTheme\Templates\Samples::for_section( $template, $s ) : array();
		if ( $samples ) {
			return $samples;
		}
		$ids = self::ids( $s );
		_prime_post_caches( $ids );

		return array_filter( array_map( 'wc_get_product', $ids ), static function ( $product ) {
			return $product && $product->is_visible();
		} );
	}

	/** Prints the cards of a section as a list. */
	public static function cards( array $s, string $class ): void {
		$products = self::find( $s );
		if ( ! $products ) {
			return;
		}
		echo '<ul class="products ' . esc_attr( $class ) . '">';
		foreach ( $products as $product ) {
			$GLOBALS['product'] = $product;
			echo '<li class="' . esc_attr( implode( ' ', wc_get_product_class( '', $product ) ) ) . '">';
			\LoyalAxisTheme\Woo\Card::render( $product );
			echo '</li>';
		}
		echo '</ul>';
		unset( $GLOBALS['product'] );
	}

	protected function render( array $s ): void {
		if ( ! self::find( $s ) ) {
			return;
		}
		$cats = array_values( array_filter( array_map( 'intval', (array) $s['ids'] ) ) );
		$link = count( $cats ) === 1 ? get_term_link( $cats[0], 'product_cat' ) : wc_get_page_permalink( 'shop' );
		if ( $s['source'] === 'sale' && is_string( $link ) ) {
			$link = add_query_arg( \LoyalAxisTheme\Woo\Filters::SALE, '1', $link );
		}

		$this->open( 'is-' . $s['layout'], $s );
		$this->head( $s, __( 'See all', 'loyalaxis' ), is_string( $link ) ? $link : '' );
		self::cards( $s, $s['layout'] === 'grid' ? 'la-product-grid' : 'la-rail' );
		$this->close();
	}
}
