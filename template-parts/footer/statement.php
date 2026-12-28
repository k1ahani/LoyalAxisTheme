<?php
/** Footer design: the tagline in large type with a button, then menus and contact details. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;

$loyalaxis_about = (string) Options::get( 'footer_about' );
?>
<?php Elements::statement(); ?>
<div class="la-footer-cols">
	<div class="la-footer-about">
		<?php Elements::logo( true ); ?>
		<?php if ( $loyalaxis_about !== '' ) : ?>
			<p><?php echo nl2br( esc_html( $loyalaxis_about ) ); ?></p>
		<?php endif; ?>
		<?php Elements::social(); ?>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-1', 'la-footer-menu', 1 ); ?></nav>
	<nav aria-label="<?php esc_attr_e( 'Footer, more links', 'loyalaxis' ); ?>"><?php Elements::menu( 'footer-2', 'la-footer-menu', 1 ); ?></nav>
	<div><?php Elements::contact(); ?><?php Elements::newsletter(); ?><?php Elements::badges(); ?></div>
</div>
<?php Elements::copyright(); ?>
