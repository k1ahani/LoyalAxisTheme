<?php
/**
 * A single post.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Seo;
use LoyalAxisTheme\Settings\Options;

get_header();
if ( ! Layout::builder( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		?>
		<main id="content" class="la-container la-page">
			<?php Seo::breadcrumb(); ?>
			<?php get_template_part( 'template-parts/post-single', null, array( 'design' => Options::get( 'post_layout' ) ) ); ?>
		</main>
		<?php
	endwhile;
endif;
get_footer();
