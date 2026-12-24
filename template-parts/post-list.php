<?php
/**
 * Title, posts and page numbers of the current list.
 *
 * @package LoyalAxis
 *
 * @var array $args design: grid or list
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;
?>
<header class="la-page-head">
	<h1>
		<?php
		if ( is_search() ) {
			/* translators: %s: search phrase */
			printf( esc_html__( 'Search results for “%s”', 'loyalaxis' ), esc_html( get_search_query( false ) ) );
		} elseif ( is_archive() ) {
			the_archive_title();
		} else {
			echo esc_html( get_option( 'page_for_posts' ) ? get_the_title( (int) get_option( 'page_for_posts' ) ) : __( 'Blog', 'loyalaxis' ) );
		}
		?>
	</h1>
	<?php the_archive_description( '<div class="la-lead">', '</div>' ); ?>
</header>
<?php if ( have_posts() ) : ?>
	<div class="la-posts la-posts-<?php echo esc_attr( $args['design'] ); ?>">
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
