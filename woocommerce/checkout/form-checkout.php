<?php
/**
 * Checkout form in steps.
 *
 * @package LoyalAxis
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Icons;
use LoyalAxisTheme\Woo\Checkout;

if ( ! Checkout::enabled() ) {
	include WC()->plugin_path() . '/templates/checkout/form-checkout.php';

	return;
}

Checkout::steps( 'address' );
do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'loyalaxis' ) ) );

	return;
}

// Payment has a step of its own; anything else on this hook stays with the summary.
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
?>
<form name="checkout" method="post" class="checkout woocommerce-checkout la-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" data-la-required="<?php echo esc_attr( Checkout::forced_fields() ); ?>" aria-label="<?php esc_attr_e( 'Checkout', 'loyalaxis' ); ?>">
	<div class="la-checkout-main">
		<section class="la-panel" data-la-panel="address">
			<?php if ( $checkout->get_checkout_fields() ) : ?>
				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
				<?php Checkout::address_picker(); ?>
				<div id="customer_details">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php Checkout::save_option(); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			<?php endif; ?>
			<div class="la-panel-nav"><button type="button" class="la-btn" data-la-next="delivery"><?php esc_html_e( 'Continue to delivery', 'loyalaxis' ); ?></button></div>
		</section>
		<section class="la-panel" data-la-panel="delivery">
			<h2><?php echo Icons::get( 'truck', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Delivery', 'loyalaxis' ); ?></h2>
			<div class="la-ship-to" data-la-ship-to></div>
			<?php echo Checkout::shipping(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div class="la-panel-nav">
				<button type="button" class="la-btn is-outline" data-la-go="address"><?php esc_html_e( 'Back', 'loyalaxis' ); ?></button>
				<button type="button" class="la-btn" data-la-next="payment"><?php esc_html_e( 'Continue to payment', 'loyalaxis' ); ?></button>
			</div>
		</section>
		<section class="la-panel" data-la-panel="payment">
			<h2><?php echo Icons::get( 'card', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Payment', 'loyalaxis' ); ?></h2>
			<?php woocommerce_checkout_payment(); ?>
			<div class="la-panel-nav"><button type="button" class="la-btn is-outline" data-la-go="delivery"><?php esc_html_e( 'Back', 'loyalaxis' ); ?></button></div>
		</section>
	</div>
	<aside class="la-summary">
		<button type="button" class="la-summary-toggle" data-la-summary aria-expanded="false" aria-controls="la-summary-body"><?php echo Icons::get( 'cart', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Your order', 'loyalaxis' ); ?></span><b><?php echo wp_kses_post( WC()->cart->get_total() ); ?></b><?php echo Icons::get( 'chevron', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
		<div id="la-summary-body">
		<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
		<div class="la-summary-head"><h2 id="order_review_heading"><?php esc_html_e( 'Your order', 'loyalaxis' ); ?></h2><a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Edit cart', 'loyalaxis' ); ?></a></div>
		<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
		<div id="order_review" class="woocommerce-checkout-review-order"><?php do_action( 'woocommerce_checkout_order_review' ); ?></div>
		<?php Checkout::coupon(); ?>
		<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
		</div>
	</aside>
</form>
<?php
Checkout::map_dialog();
do_action( 'woocommerce_after_checkout_form', $checkout );
