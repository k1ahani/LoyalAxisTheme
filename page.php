<?php
/**
 * Pages. A page built with Elementor or with theme sections uses the full width.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Sections\Library;
use LoyalAxisTheme\Seo;
use LoyalAxisTheme\Theme;

if ( ! Theme::is_elementor_page() && get_post_meta( get_queried_object_id(), Library::META, true ) && ! post_password_required() ) {
	require __DIR__ . '/template-parts/sections-page.php';

	return;
}

get_header();
if ( ! Layout::builder( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		if ( Theme::is_elementor_page() ) :
			?>
			<main id="content"><?php the_content(); ?></main>
		<?php else : ?>
			<main id="content" class="la-container la-page">
				<?php
				if ( ! Theme::is_focus_page() ) {
					Seo::breadcrumb();
				}
				?>
				<header class="la-page-head"><h1><?php the_title(); ?></h1></header>
				<div class="la-content la-content-wide"><?php the_content(); ?></div>
				<?php
				wp_link_pages();
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</main>
			<?php
		endif;
	endwhile;
endif;
get_footer();
