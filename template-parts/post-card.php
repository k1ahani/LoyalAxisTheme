<?php
/**
 * One post in a list.
 *
 * @package LoyalAxis
 *
 * @var array $args eager: load the image first; featured: the large card at the start of a grid
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

$loyalaxis_shows = (array) Options::get( 'blog_card' );
$loyalaxis_has   = static function ( $part ) use ( $loyalaxis_shows ) {
	return in_array( $part, $loyalaxis_shows, true );
};

$loyalaxis_featured = ! empty( $args['featured'] );
$loyalaxis_class    = 'la-post' . ( $loyalaxis_featured ? ' is-featured' : '' ) . ( $loyalaxis_has( 'image' ) ? '' : ' has-no-media' );
$loyalaxis_excerpt  = $loyalaxis_has( 'excerpt' ) ? wp_trim_words( get_the_excerpt(), (int) Options::get( 'blog_excerpt' ), '…' ) : '';
$loyalaxis_terms    = $loyalaxis_has( 'categories' ) && get_post_type() === 'post' ? array_slice( get_the_category(), 0, 2 ) : array();
$loyalaxis_comments = $loyalaxis_has( 'comments' ) && ( comments_open() || get_comments_number() );
$loyalaxis_meta     = $loyalaxis_has( 'date' ) || $loyalaxis_has( 'author' ) || $loyalaxis_comments;
?>
<article <?php post_class( $loyalaxis_class ); ?>>
	<?php if ( $loyalaxis_has( 'image' ) ) : ?>
		<a class="la-post-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( $loyalaxis_featured ? 'large' : 'medium_large', ! empty( $args['eager'] ) ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array() );
			} else {
				echo Icons::get( 'file', 44 ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</a>
	<?php endif; ?>
	<div class="la-post-body">
		<?php if ( $loyalaxis_terms ) : ?>
			<p class="la-post-cats">
				<?php foreach ( $loyalaxis_terms as $loyalaxis_term ) : ?>
					<a href="<?php echo esc_url( get_category_link( $loyalaxis_term ) ); ?>"><?php echo esc_html( $loyalaxis_term->name ); ?></a>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
		<h2 class="la-post-title<?php echo $loyalaxis_has( 'title' ) ? '' : ' screen-reader-text'; ?>"><a href="<?php the_permalink(); ?>"><?php echo get_the_title() !== '' ? wp_kses_post( get_the_title() ) : esc_html__( 'Untitled', 'loyalaxis' ); ?></a></h2>
		<?php if ( $loyalaxis_excerpt !== '' ) : ?>
			<p class="la-post-text"><?php echo esc_html( $loyalaxis_excerpt ); ?></p>
		<?php endif; ?>
		<?php if ( $loyalaxis_meta || $loyalaxis_has( 'more' ) ) : ?>
			<div class="la-post-foot">
				<?php if ( $loyalaxis_meta ) : ?>
					<p class="la-meta">
						<?php if ( $loyalaxis_has( 'date' ) ) : ?>
							<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<?php endif; ?>
						<?php if ( $loyalaxis_has( 'author' ) ) : ?>
							<span><?php the_author(); ?></span>
						<?php endif; ?>
						<?php if ( $loyalaxis_comments ) : ?>
							<span>
								<?php
								/* translators: %s: number of comments */
								printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'loyalaxis' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
								?>
							</span>
						<?php endif; ?>
					</p>
				<?php endif; ?>
				<?php if ( $loyalaxis_has( 'more' ) ) : ?>
					<a class="la-post-more<?php echo Options::get( 'blog_more' ) === 'button' ? ' la-btn' : ''; ?>" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'loyalaxis' ); ?><span class="screen-reader-text">: <?php the_title(); ?></span><?php echo Icons::get( 'chevron', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
