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
			<article <?php post_class( 'la-article' ); ?>>
				<header class="la-page-head">
					<h1><?php the_title(); ?></h1>
					<p class="la-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php if ( Options::get( 'blog_author' ) ) : ?>
							<span><?php the_author_posts_link(); ?></span>
						<?php endif; ?>
						<?php the_category( ' ' ); ?>
					</p>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="la-cover"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
				<?php endif; ?>
				<div class="la-content"><?php the_content(); ?></div>
				<?php
				wp_link_pages();
				the_tags( '<p class="la-tags">', ' ', '</p>' );
				?>
			</article>
			<?php
			if ( Options::get( 'blog_related' ) && $post->post_type === 'post' ) {
				get_template_part( 'template-parts/related-posts' );
			}
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</main>
		<?php
	endwhile;
endif;
get_footer();
