<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Breadcrumbs, and structured data and a meta description for sites without an SEO plugin. */
final class Seo {

	public static function boot(): void {
		add_action( 'wp_head', array( __CLASS__, 'head' ), 5 );
	}

	/** Whether another plugin prints this data. The LoyalAxis SEO module answers through the filter. */
	public static function has_plugin(): bool {
		$found = defined( 'RANK_MATH_VERSION' ) || defined( 'WPSEO_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );

		return (bool) apply_filters( 'loyalaxis_has_seo_plugin', $found );
	}

	public static function head(): void {
		if ( Theme::is_panel_page() || self::has_plugin() || ! Options::get( 'seo_schema' ) ) {
			return;
		}

		$description = self::description();
		if ( $description !== '' ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		}

		$graph = array();
		if ( is_front_page() ) {
			$home    = home_url( '/' );
			$graph[] = array_filter( array(
				'@type'     => 'Organization',
				'@id'       => $home . '#organization',
				'name'      => get_bloginfo( 'name' ),
				'url'       => $home,
				'logo'      => Elements::logo_url(),
				'telephone' => Options::get( 'footer_phone' ),
				'sameAs'    => array_values( array_filter( array_map( array( Options::class, 'get' ), array( 'social_instagram', 'social_telegram', 'social_linkedin', 'social_x' ) ) ) ),
			) );
			$graph[] = array(
				'@type'     => 'WebSite',
				'@id'       => $home . '#website',
				'name'      => get_bloginfo( 'name' ),
				'url'       => $home,
				'publisher' => array( '@id' => $home . '#organization' ),
			);
		}
		if ( is_singular( 'post' ) ) {
			$post    = get_queried_object();
			$graph[] = array_filter( array(
				'@type'            => 'Article',
				'headline'         => get_the_title( $post ),
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'image'            => get_the_post_thumbnail_url( $post, 'large' ),
				'author'           => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', $post->post_author ) ),
				'mainEntityOfPage' => get_permalink( $post ),
			) );
		}
		// WooCommerce prints its own breadcrumb data on shop pages.
		if ( ! self::is_shop() && Options::get( 'seo_breadcrumbs' ) ) {
			$items = array();
			foreach ( self::trail() as $i => $crumb ) {
				$items[] = array_filter( array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1] ) );
			}
			if ( count( $items ) > 1 ) {
				$graph[] = array( '@type' => 'BreadcrumbList', 'itemListElement' => $items );
			}
		}

		if ( $graph ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
		}
	}

	private static function description(): string {
		$text = '';
		if ( is_front_page() ) {
			$text = get_bloginfo( 'description' );
		} elseif ( is_singular() ) {
			$post = get_queried_object();
			$text = $post->post_excerpt !== '' ? $post->post_excerpt : strip_shortcodes( excerpt_remove_blocks( $post->post_content ) );
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$text = term_description();
		}
		$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( (string) $text ) ) );

		return $text === '' ? '' : wp_html_excerpt( $text, 155, '…' );
	}

	private static function is_shop(): bool {
		return function_exists( 'is_woocommerce' ) && is_woocommerce();
	}

	public static function breadcrumb(): void {
		if ( is_front_page() || ! Options::get( 'seo_breadcrumbs' ) ) {
			return;
		}
		$trail = self::is_shop() ? self::shop_trail() : self::trail();
		$last  = count( $trail ) - 1;
		echo '<nav class="la-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'loyalaxis' ) . '"><ol>';
		foreach ( $trail as $i => list( $name, $url ) ) {
			echo '<li>' . ( $i < $last && $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a>' : '<span aria-current="page">' . esc_html( $name ) . '</span>' ) . '</li>';
		}
		echo '</ol></nav>';
	}

	private static function shop_trail(): array {
		$breadcrumb = new \WC_Breadcrumb();
		$breadcrumb->add_crumb( __( 'Home', 'loyalaxis' ), home_url( '/' ) );
		$trail = $breadcrumb->generate();
		do_action( 'woocommerce_breadcrumb', $breadcrumb, array() );

		return $trail;
	}

	/** Name and address of each level, from the home page to the current page. */
	private static function trail(): array {
		$trail = array( array( __( 'Home', 'loyalaxis' ), home_url( '/' ) ) );
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post->post_type === 'post' ) {
				$category = current( get_the_category( $post->ID ) );
				if ( $category ) {
					$trail[] = array( $category->name, get_category_link( $category ) );
				}
			} else {
				foreach ( array_reverse( get_post_ancestors( $post ) ) as $id ) {
					$trail[] = array( get_the_title( $id ), get_permalink( $id ) );
				}
			}
			$trail[] = array( wp_strip_all_tags( get_the_title( $post ) ), get_permalink( $post ) );
		} elseif ( is_search() ) {
			/* translators: %s: search phrase */
			$trail[] = array( sprintf( __( 'Search: %s', 'loyalaxis' ), get_search_query( false ) ), '' );
		} elseif ( is_home() ) {
			$trail[] = array( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'loyalaxis' ), '' );
		} elseif ( is_404() ) {
			$trail[] = array( __( 'Page not found', 'loyalaxis' ), '' );
		} else {
			$trail[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
		}

		return $trail;
	}
}
