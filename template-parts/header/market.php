<?php
/** Header design: wide search with the menus in a second row. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-container la-bar">
	<?php Elements::burger(); ?>
	<?php Elements::logo(); ?>
	<?php if ( Options::get( 'header_search' ) ) { Elements::search(); } ?>
	<?php Elements::phone(); ?>
	<?php Elements::actions(); ?>
</div>
<div class="la-subbar">
	<div class="la-container la-bar">
		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<div class="la-cats">
				<button type="button" class="la-cats-toggle" aria-expanded="false" aria-controls="la-cats-menu"><?php echo LoyalAxisTheme\Icons::get( 'grid', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Categories', 'loyalaxis' ); ?></button>
				<div id="la-cats-menu" class="la-cats-panel"><?php Elements::menu( 'categories' ); ?></div>
			</div>
		<?php endif; ?>
		<nav class="la-nav" aria-label="<?php esc_attr_e( 'Main menu', 'loyalaxis' ); ?>"><?php Elements::menu( 'primary' ); ?></nav>
	</div>
</div>
