<?php
/**
 * Page not found.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Layout;

get_header();
if ( ! Layout::builder( 'single' ) ) :
	?>
	<main id="content" class="la-container la-page la-empty">
		<h1><?php esc_html_e( 'This page does not exist', 'loyalaxis' ); ?></h1>
		<p><?php esc_html_e( 'It may have been moved or removed. Search for what you need, or go back to the home page.', 'loyalaxis' ); ?></p>
		<?php Elements::search( 'la-search-404' ); ?>
		<p><a class="la-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home page', 'loyalaxis' ); ?></a></p>
	</main>
	<?php
endif;
get_footer();
