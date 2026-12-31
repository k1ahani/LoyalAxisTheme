<?php
/** Footer design: everything on one axis. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
?>
<?php Elements::logo( true ); ?>
<div class="la-footer-about"><?php Elements::about(); ?></div>
<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
<?php Elements::contact(); ?>
<?php Elements::newsletter(); ?>
<?php Elements::social(); ?>
<?php Elements::badges(); ?>
<?php Elements::copyright(); ?>
