<?php
/**
 * Posts from the same categories.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_related = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => 3,
	'post__not_in'        => array( get_the_ID() ),
	'category__in'        => wp_get_post_categories( get_the_ID() ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( ! $loyalaxis_related->have_posts() ) {
	return;
}
?>
<section class="la-related">
	<h2><?php esc_html_e( 'Related articles', 'loyalaxis' ); ?></h2>
	<div class="la-posts la-posts-grid" style="--la-post-cols:3">
		<?php
		while ( $loyalaxis_related->have_posts() ) {
			$loyalaxis_related->the_post();
			get_template_part( 'template-parts/post-card' );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
