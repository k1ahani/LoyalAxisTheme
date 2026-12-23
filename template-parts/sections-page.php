<?php
/**
 * Sections of a website template, or of a page built without Elementor.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Preview;
use LoyalAxisTheme\Sections\Library;

get_header();
$loyalaxis_template = Preview::template();
echo '<main id="content" class="la-sections">';
Library::render_all( $loyalaxis_template ? $loyalaxis_template['home'] : (array) get_post_meta( get_the_ID(), Library::META, true ) );
echo '</main>';
get_footer();
