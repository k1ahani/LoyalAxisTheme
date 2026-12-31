<?php
/** Footer design: contact strip, menus and trust badges. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
?>
<div class="la-footer-strip"><?php Elements::logo( true ); ?><?php Elements::contact(); ?></div>
<div class="la-footer-cols">
	<div class="la-footer-about">
		<?php Elements::about(); ?>
		<?php Elements::social(); ?>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
	<nav aria-label="<?php esc_attr_e( 'Footer, more links', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-2', 'la-footer-menu', 1 ); ?></nav>
	<div><?php Elements::newsletter(); ?><?php Elements::badges(); ?></div>
</div>
<?php Elements::copyright(); ?>
