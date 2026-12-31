<?php

namespace LoyalAxisTheme;

use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Breadcrumbs. */
final class Seo {

	public static function is_shop(): bool {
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
	public static function trail(): array {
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
