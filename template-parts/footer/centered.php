<?php
/** Footer design: everything on one axis. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<?php Elements::logo( true ); ?>
<div class="la-footer-about"><p><?php echo nl2br( esc_html( Options::get( 'footer_about' ) ) ); ?></p></div>
<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
<?php Elements::contact(); ?>
<?php Elements::newsletter(); ?>
<?php Elements::social(); ?>
<?php Elements::badges(); ?>
<?php Elements::copyright(); ?>
