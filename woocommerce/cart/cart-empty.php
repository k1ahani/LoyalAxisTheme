<?php
/**
 * Empty cart, with products to go on with.
 *
 * @package LoyalAxis
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Sections\Products;

?>
<div class="la-cart-empty">
	<span><?php echo Icons::get( 'cart', 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
	<?php do_action( 'woocommerce_cart_is_empty' ); ?>
	<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
		<p class="return-to-shop"><a class="button wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Go to the shop', 'loyalaxis' ) ) ); ?></a></p>
	<?php endif; ?>
</div>
<?php
ob_start();
Products::cards( array( 'source' => 'popular', 'ids' => array(), 'count' => 4 ), 'la-product-grid' );
$la_products = ob_get_clean();
if ( $la_products !== '' ) {
	echo '<section class="la-cart-more"><h2>' . esc_html__( 'Best selling', 'loyalaxis' ) . '</h2>' . $la_products . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
