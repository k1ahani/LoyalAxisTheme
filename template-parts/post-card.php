<?php
/**
 * One post in a list.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_eager = ! empty( $args['eager'] );
?>
<article <?php post_class( 'la-post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="la-post-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'medium_large', $loyalaxis_eager ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array() ); ?></a>
	<?php endif; ?>
	<div class="la-post-body">
		<h2 class="la-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="la-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?></p>
	</div>
</article>
