<?php
/** Header design: centered logo with the menu below. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-container la-bar">
	<?php Elements::burger(); ?>
	<div class="la-side"><?php if ( Options::get( 'header_search' ) ) { Elements::search_button(); } ?><?php Elements::phone(); ?></div>
	<?php Elements::logo(); ?>
	<?php Elements::actions(); ?>
</div>
<div class="la-subbar">
	<nav class="la-container la-nav" aria-label="<?php esc_attr_e( 'Main menu', 'loyalaxis' ); ?>"><?php Elements::menu( 'primary' ); ?></nav>
</div>
