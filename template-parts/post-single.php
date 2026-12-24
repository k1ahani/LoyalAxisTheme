<?php
/**
 * The article being viewed, with related articles and comments.
 *
 * @package LoyalAxis
 *
 * @var array $args design: classic, cover or sidebar
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Settings\Options;

$loyalaxis_design  = $args['design'];
$loyalaxis_cover   = $loyalaxis_design === 'cover' && has_post_thumbnail();
$loyalaxis_sidebar = $loyalaxis_design === 'sidebar' && is_active_sidebar( 'blog' );
?>
<div class="la-post-page<?php echo $loyalaxis_sidebar ? ' has-sidebar' : ''; ?>">
	<div class="la-main">
		<article <?php post_class( 'la-article' ); ?>>
			<header class="la-page-head<?php echo $loyalaxis_cover ? ' is-cover' : ''; ?>">
				<?php
				if ( $loyalaxis_cover ) {
					the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) );
				}
				?>
				<div>
					<h1><?php the_title(); ?></h1>
					<p class="la-meta">
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php if ( Options::get( 'blog_author' ) ) : ?>
							<span><?php the_author_posts_link(); ?></span>
						<?php endif; ?>
						<?php the_category( ' ' ); ?>
					</p>
				</div>
			</header>
			<?php if ( has_post_thumbnail() && ! $loyalaxis_cover ) : ?>
				<figure class="la-cover"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
			<?php endif; ?>
			<div class="la-content"><?php the_content(); ?></div>
			<?php
			wp_link_pages();
			the_tags( '<p class="la-tags">', ' ', '</p>' );
			?>
		</article>
		<?php
		if ( Options::get( 'blog_related' ) && get_post_type() === 'post' ) {
			get_template_part( 'template-parts/related-posts' );
		}
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
	<?php if ( $loyalaxis_sidebar ) : ?>
		<aside class="la-sidebar"><?php dynamic_sidebar( 'blog' ); ?></aside>
	<?php endif; ?>
</div>
