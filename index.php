<?php
/**
 * Lists of posts: blog, archives and search results.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Layout;
use LoyalAxisTheme\Seo;
use LoyalAxisTheme\Settings\Options;

get_header();
if ( ! Layout::builder( 'archive' ) ) :
	$loyalaxis_sidebar = is_active_sidebar( 'blog' ) ? Options::get( 'blog_sidebar' ) : 'none';
	?>
	<main id="content" class="la-container la-page<?php echo $loyalaxis_sidebar !== 'none' ? ' has-sidebar-' . esc_attr( $loyalaxis_sidebar ) : ''; ?>">
		<div class="la-main">
			<?php Seo::breadcrumb(); ?>
			<?php get_template_part( 'template-parts/post-list', null, array( 'design' => Options::get( 'blog_layout' ) ) ); ?>
		</div>
		<?php if ( $loyalaxis_sidebar !== 'none' ) : ?>
			<aside class="la-sidebar"><?php dynamic_sidebar( 'blog' ); ?></aside>
		<?php endif; ?>
	</main>
	<?php
endif;
get_footer();
