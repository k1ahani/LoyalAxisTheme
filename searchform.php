<?php
/**
 * Search form of the header, widgets, empty result pages and the course opening section.
 *
 * @package LoyalAxis
 */

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

if ( ( $args['loyalaxis_design'] ?? '' ) === 'courses' ) :
	?>
	<form class="la-ch-search" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="la-ch-search"><?php esc_html_e( 'Search the courses', 'loyalaxis' ); ?></label>
		<?php echo Icons::get( 'search', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<input id="la-ch-search" type="search" name="s" placeholder="<?php esc_attr_e( 'What do you want to learn?', 'loyalaxis' ); ?>" enterkeyhint="search">
		<input type="hidden" name="post_type" value="product">
		<button class="la-btn" type="submit"><?php esc_html_e( 'Search', 'loyalaxis' ); ?></button>
	</form>
	<?php
	return;
endif;

$loyalaxis_id    = $args['loyalaxis_id'] ?? wp_unique_id( 'la-search-' );
$loyalaxis_scope = Options::get( 'search_scope' ) === 'product' && class_exists( 'WooCommerce' ) ? 'product' : '';
?>
<form class="la-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-la-search>
	<label class="screen-reader-text" for="<?php echo esc_attr( $loyalaxis_id ); ?>"><?php esc_html_e( 'Search', 'loyalaxis' ); ?></label>
	<?php echo Icons::get( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<input id="<?php echo esc_attr( $loyalaxis_id ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php echo esc_attr( $loyalaxis_scope ? __( 'Search products, brands and categories', 'loyalaxis' ) : __( 'Search', 'loyalaxis' ) ); ?>" autocomplete="off" enterkeyhint="search">
	<?php if ( $loyalaxis_scope ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>
</form>
