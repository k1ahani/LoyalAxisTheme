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
			<header class="la-page-head">
				<h1>
					<?php
					if ( is_search() ) {
						/* translators: %s: search phrase */
						printf( esc_html__( 'Search results for “%s”', 'loyalaxis' ), esc_html( get_search_query( false ) ) );
					} elseif ( is_home() ) {
						echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'loyalaxis' ) );
					} else {
						the_archive_title();
					}
					?>
				</h1>
				<?php the_archive_description( '<div class="la-lead">', '</div>' ); ?>
			</header>
			<?php if ( have_posts() ) : ?>
				<div class="la-posts la-posts-<?php echo esc_attr( Options::get( 'blog_layout' ) ); ?>">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/post-card', null, array( 'eager' => $wp_query->current_post === 0 ) );
					}
					?>
				</div>
				<?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => esc_html__( 'Previous', 'loyalaxis' ), 'next_text' => esc_html__( 'Next', 'loyalaxis' ) ) ); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Nothing was found. Try another word.', 'loyalaxis' ); ?></p>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</div>
		<?php if ( $loyalaxis_sidebar !== 'none' ) : ?>
			<aside class="la-sidebar"><?php dynamic_sidebar( 'blog' ); ?></aside>
		<?php endif; ?>
	</main>
	<?php
endif;
get_footer();
