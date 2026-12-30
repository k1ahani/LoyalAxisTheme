<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Settings\Options;

defined( 'ABSPATH' ) || exit;

/** Product list with its filters. Used by the shop template and by the Elementor widget. */
final class Archive {

	public static function render( string $layout = '' ): void {
		$layout  = $layout !== '' ? $layout : (string) Options::get( 'shop_layout' );
		$filters = (bool) Options::get( 'shop_filters' );
		?>
		<div data-la-shop>
		<div data-la-part="strip"><?php CategoryStrip::render(); ?></div>
		<div class="la-shop la-shop-<?php echo esc_attr( $layout ); ?>">
			<?php if ( $filters ) : ?>
				<dialog class="la-filters la-drawer" id="la-filters" aria-labelledby="la-filters-title">
					<div class="la-dialog-head">
						<h2 id="la-filters-title"><?php esc_html_e( 'Filters', 'loyalaxis' ); ?></h2>
						<button type="button" class="la-act" data-la-close aria-label="<?php esc_attr_e( 'Close', 'loyalaxis' ); ?>"><?php echo Icons::get( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
					</div>
					<div class="la-dialog-body" data-la-part="filters"><?php Filters::render(); ?></div>
					<?php dynamic_sidebar( 'shop' ); ?>
					<button type="button" class="la-btn la-filters-done" data-la-close><?php esc_html_e( 'Show products', 'loyalaxis' ); ?></button>
				</dialog>
			<?php endif; ?>
			<div class="la-shop-main" data-la-part="list">
				<div class="la-shop-bar">
					<?php if ( $filters ) : ?>
						<button type="button" class="la-btn is-outline la-filters-open" data-la-open="la-filters"><?php echo Icons::get( 'filter', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Filters', 'loyalaxis' ); ?></button>
					<?php endif; ?>
					<?php
					if ( woocommerce_product_loop() ) {
						woocommerce_result_count();
						woocommerce_catalog_ordering();
					}
					?>
				</div>
				<?php
				Filters::chips();
				if ( woocommerce_product_loop() ) {
					do_action( 'woocommerce_before_shop_loop' );
					woocommerce_product_loop_start();
					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();
							do_action( 'woocommerce_shop_loop' );
							wc_get_template_part( 'content', 'product' );
						}
					}
					woocommerce_product_loop_end();
					do_action( 'woocommerce_after_shop_loop' );
				} else {
					do_action( 'woocommerce_no_products_found' );
				}
				?>
			</div>
		</div>
		</div>
		<?php
		CategoryText::render_rest();
	}
}
