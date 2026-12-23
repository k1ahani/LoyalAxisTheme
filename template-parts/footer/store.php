<?php
/** Footer design: contact strip, menus and trust badges. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-footer-strip"><?php Elements::logo( true ); ?><?php Elements::contact(); ?></div>
<div class="la-footer-cols">
	<div class="la-footer-about">
		<p><?php echo nl2br( esc_html( Options::get( 'footer_about' ) ) ); ?></p>
		<?php Elements::social(); ?>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
	<nav aria-label="<?php esc_attr_e( 'Footer, more links', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-2', 'la-footer-menu', 1 ); ?></nav>
	<div class="la-badges"><?php echo wp_kses_post( Options::get( 'footer_badges' ) ); ?></div>
</div>
<?php Elements::copyright(); ?>
