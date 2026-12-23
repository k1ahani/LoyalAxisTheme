<?php
/** Header design: contact details above the menu row. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;

ob_start();
Elements::phone();
Elements::social();
$has_contact = trim( (string) ob_get_clean() ) !== '' || Options::get( 'footer_address' );
if ( $has_contact ) :
?>
<div class="la-topbar">
	<div class="la-container la-bar">
		<?php Elements::phone(); ?>
		<?php if ( Options::get( 'footer_address' ) ) : ?>
			<span class="la-topbar-address"><?php echo LoyalAxisTheme\Icons::get( 'pin', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( Options::get( 'footer_address' ) ); ?></span>
		<?php endif; ?>
		<?php Elements::social(); ?>
	</div>
</div>
<?php endif; ?>
<div class="la-container la-bar">
	<?php Elements::burger(); ?>
	<?php Elements::logo(); ?>
	<nav class="la-nav" aria-label="<?php esc_attr_e( 'Main menu', 'loyalaxis' ); ?>"><?php Elements::menu( 'primary' ); ?></nav>
	<?php if ( Options::get( 'header_search' ) ) { Elements::search_button(); } ?>
	<?php Elements::actions(); ?>
</div>
