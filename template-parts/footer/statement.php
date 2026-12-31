<?php
/** Footer design: the tagline in large type with a button, then menus and contact details. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
?>
<?php Elements::statement(); ?>
<div class="la-footer-cols">
	<div class="la-footer-about">
		<?php Elements::logo( true ); ?>
		<?php Elements::about(); ?>
		<?php Elements::social(); ?>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
	<nav aria-label="<?php esc_attr_e( 'Footer, more links', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-2', 'la-footer-menu', 1 ); ?></nav>
	<div><?php Elements::contact(); ?><?php Elements::newsletter(); ?><?php Elements::badges(); ?></div>
</div>
<?php Elements::copyright(); ?>
