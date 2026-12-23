<?php
/**
 * Shop, product categories, tags, brands and product search.
 *
 * @package LoyalAxis
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Layout;

get_header( 'shop' );
if ( ! Layout::builder( 'archive' ) ) {
	do_action( 'woocommerce_before_main_content' );
	do_action( 'woocommerce_shop_loop_header' );
	LoyalAxisTheme\Woo\Archive::render();
	do_action( 'woocommerce_after_main_content' );
}
get_footer( 'shop' );
