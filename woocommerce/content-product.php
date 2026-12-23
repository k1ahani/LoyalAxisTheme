<?php
/**
 * Product card in lists.
 *
 * @package LoyalAxis
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( '', $product ); ?>><?php LoyalAxisTheme\Woo\Card::render( $product ); ?></li>
