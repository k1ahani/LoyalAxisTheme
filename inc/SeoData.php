<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Structured data and a meta description for sites without an SEO plugin. Not in the WordPress.org edition. */
final class SeoData {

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
		if ( ! Seo::is_shop() && Options::get( 'seo_breadcrumbs' ) ) {
			$items = array();
			foreach ( Seo::trail() as $i => $crumb ) {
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
}
