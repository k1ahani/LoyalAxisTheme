<?php
/** Footer design: copyright, menu and social links in one row. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
?>
<?php Elements::copyright(); ?>
<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
<?php Elements::social(); ?>
