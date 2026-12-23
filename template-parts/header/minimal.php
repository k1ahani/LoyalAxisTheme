<?php
/** Header design: logo and a menu button at every width. */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
?>
<div class="la-container la-bar">
	<?php Elements::logo(); ?>
	<?php if ( Options::get( 'header_search' ) ) { Elements::search_button(); } ?>
	<?php Elements::actions(); ?>
	<?php Elements::burger(); ?>
</div>
