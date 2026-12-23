<?php
/** Header design: logo, menu and actions in one row. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-container la-bar">
	<?php Elements::burger(); ?>
	<?php Elements::logo(); ?>
	<nav class="la-nav" aria-label="<?php esc_attr_e( 'Main menu', 'loyalaxis' ); ?>"><?php Elements::menu( 'primary' ); ?></nav>
	<?php Elements::phone(); ?>
	<?php if ( Options::get( 'header_search' ) ) { Elements::search_button(); } ?>
	<?php Elements::actions(); ?>
</div>
