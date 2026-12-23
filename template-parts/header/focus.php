<?php
/** Header design: checkout, without menus. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
?>
<header class="la-header la-header-focus">
	<div class="la-container la-bar">
		<?php Elements::logo(); ?>
		<?php Elements::phone(); ?>
		<a class="la-back" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Back to cart', 'loyalaxis' ); ?></a>
	</div>
</header>
