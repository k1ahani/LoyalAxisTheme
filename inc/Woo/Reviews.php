<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Icons;

defined( 'ABSPATH' ) || exit;

/** Customer reviews: rating summary and the list. */
final class Reviews {

	public static function boot(): void {
		add_filter( 'woocommerce_product_review_list_args', static function ( $args ) {
			return array_merge( $args, array( 'callback' => array( __CLASS__, 'item' ) ) );
		} );
		add_filter( 'woocommerce_product_tabs', static function ( $tabs ) {
			if ( ( $tabs['reviews']['callback'] ?? '' ) === 'comments_template' ) {
				$tabs['reviews']['callback'] = array( __CLASS__, 'tab' );
			}

			return $tabs;
		}, 99 );
	}

	/** The reviews tab, with the rating summary above WooCommerce's own list and form. */
	public static function tab(): void {
		global $product;
		self::summary( $product );
		comments_template();
	}

	/** Average rating and how many reviews gave each number of stars. */
	public static function summary( \WC_Product $product ): void {
		$count = (int) $product->get_rating_count();
		if ( ! $count || ! wc_review_ratings_enabled() ) {
			return;
		}
		$average = (float) $product->get_average_rating();
		echo '<div class="la-review-summary"><div><strong>' . esc_html( number_format_i18n( $average, 1 ) ) . '</strong>' . wc_get_rating_html( $average ); // phpcs:ignore WordPress.Security.EscapeOutput
		/* translators: %s: number of reviews */
		echo '<span>' . esc_html( sprintf( _n( '%s rating', '%s ratings', $count, 'loyalaxis' ), number_format_i18n( $count ) ) ) . '</span></div><ul>';
		$counts = $product->get_rating_counts();
		for ( $stars = 5; $stars > 0; $stars-- ) {
			$share = (int) round( ( $counts[ $stars ] ?? 0 ) / $count * 100 );
			/* translators: %s: number of stars */
			echo '<li><span>' . esc_html( sprintf( __( '%s stars', 'loyalaxis' ), number_format_i18n( $stars ) ) ) . '</span><i style="--share:' . esc_attr( $share ) . '%"></i><small>' . esc_html( sprintf( __( '%s%%', 'loyalaxis' ), number_format_i18n( $share ) ) ) . '</small></li>';
		}
		echo '</ul></div>';
	}

	/** One review; the list closes the element. */
	public static function item( $comment, $args, $depth ): void {
		$GLOBALS['comment'] = $comment; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		$rating             = (int) get_comment_meta( $comment->comment_ID, 'rating', true );
		$name               = get_comment_author( $comment );
		?>
		<li <?php comment_class( 'la-review' ); ?> id="li-comment-<?php comment_ID(); ?>">
			<article id="comment-<?php comment_ID(); ?>">
				<?php do_action( 'woocommerce_review_before', $comment ); ?>
				<header>
					<strong class="la-review-name"><?php echo esc_html( $name ); ?></strong>
					<?php if ( get_option( 'woocommerce_review_rating_verification_label' ) === 'yes' && wc_review_is_from_verified_owner( $comment->comment_ID ) ) : ?>
						<span class="la-review-verified"><?php echo Icons::get( 'check', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Bought this product', 'loyalaxis' ); ?></span>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_comment_date( 'c', $comment ) ); ?>"><?php echo esc_html( \LoyalAxisTheme\Dates::format( (int) strtotime( $comment->comment_date_gmt . ' UTC' ) ) ); ?></time>
				</header>
				<?php
				if ( $rating && wc_review_ratings_enabled() ) {
					echo wc_get_rating_html( $rating ); // phpcs:ignore WordPress.Security.EscapeOutput
				}
				if ( $comment->comment_approved === '0' ) {
					echo '<p class="la-review-wait">' . esc_html__( 'Your review is shown to others after we have checked it.', 'loyalaxis' ) . '</p>';
				}
				do_action( 'woocommerce_review_before_comment_text', $comment );
				echo '<div class="la-review-text">';
				comment_text( $comment );
				echo '</div>';
				do_action( 'woocommerce_review_after_comment_text', $comment );
				?>
			</article>
		<?php
	}
}
