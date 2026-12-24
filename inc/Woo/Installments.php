<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Installment plans of Torob Pay, SnappPay and other gateways: the amounts on cards and product
 * pages, and the discount of a plan once its gateway is chosen at checkout. A plan is shown only
 * while its gateway is on. Payment itself stays with the gateway's own plugin.
 *
 * Plans come from the "Installment payment" settings, or are detected when that table is empty.
 * A product can change or switch off each plan (see InstallmentsProduct).
 */
final class Installments {

	/** Product meta: array( off, plans => array( gateway => array( off, count, discount ) ) ). */
	const META = '_loyalaxis_installments';

	private static $gateways;

	private static $plans;

	public static function boot(): void {
		add_action( 'wp', array( __CLASS__, 'attach' ) );
		add_action( 'woocommerce_cart_calculate_fees', array( __CLASS__, 'discount_fee' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'refresh_totals' ), 30 );
		InstallmentsProduct::boot();
	}

	public static function enabled(): bool {
		return Theme::is_persian() && Options::get( 'inst_enabled' );
	}

	public static function attach(): void {
		if ( ! self::enabled() || ! is_product() ) {
			return;
		}
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'product' ), 23 );
		// The SnappPay plugin has a box of its own; showing both would repeat the same amount.
		foreach ( self::plans() as $plan ) {
			if ( $plan['service'] === 'snapppay' ) {
				remove_action( 'woocommerce_single_variation', 'snapppay_variation_product_page_widget_price', 31 );
				remove_action( 'woocommerce_single_product_summary', 'snapppay_product_page_widget_price', 31 );
			}
		}
	}

	/** Known services: gateway id or class name => name and color. */
	public static function services(): array {
		return (array) apply_filters( 'loyalaxis_installment_providers', array(
			'snapppay' => array( 'name' => __( 'SnappPay', 'loyalaxis' ), 'match' => '/snapp?_?pay/i', 'color' => '#008eff' ),
			'torobpay' => array( 'name' => __( 'Torob Pay', 'loyalaxis' ), 'match' => '/torob/i', 'color' => '#d73948' ),
		) );
	}

	/** Gateways that are switched on: id => title and known service. */
	public static function gateways(): array {
		if ( self::$gateways === null ) {
			self::$gateways = array();
			foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
				if ( $gateway->enabled !== 'yes' ) {
					continue;
				}
				$service = '';
				foreach ( self::services() as $id => $known ) {
					if ( preg_match( $known['match'], $gateway->id . ' ' . get_class( $gateway ) ) ) {
						$service = $id;
					}
				}
				self::$gateways[ $gateway->id ] = array( 'title' => wp_strip_all_tags( $gateway->get_title() ?: $gateway->get_method_title() ), 'service' => $service );
			}
		}

		return self::$gateways;
	}

	/** Choices of the settings table. */
	public static function gateway_choices(): array {
		return array( '' => '—' ) + array_map( static function ( $gateway ) {
			return $gateway['title'];
		}, self::gateways() );
	}

	/** Plans of the whole shop, by gateway id. Prices are in the shop currency. */
	public static function plans(): array {
		if ( self::$plans !== null ) {
			return self::$plans;
		}
		$services = self::services();
		$unit     = self::per_toman();
		$rows     = (array) Options::get( 'inst_methods' );
		if ( ! $rows ) {
			foreach ( self::gateways() as $id => $gateway ) {
				if ( $gateway['service'] !== '' ) {
					$rows[] = array( 'gateway' => $id, 'name' => '', 'count' => Options::get( 'inst_count' ), 'discount' => 0, 'min' => Options::get( 'inst_min' ), 'max' => Options::get( 'inst_max' ) );
				}
			}
		}
		self::$plans = array();
		foreach ( $rows as $row ) {
			$gateway = self::gateways()[ $row['gateway'] ] ?? null;
			if ( ! $gateway || ! $unit ) {
				continue;
			}
			$service                         = $services[ $gateway['service'] ] ?? array();
			self::$plans[ $row['gateway'] ] = array(
				'gateway'  => $row['gateway'],
				'service'  => $gateway['service'],
				'name'     => $row['name'] !== '' ? $row['name'] : ( $service['name'] ?? $gateway['title'] ),
				'color'    => $service['color'] ?? 'var(--la-primary)',
				'count'    => max( 2, (int) $row['count'] ),
				'discount' => (float) $row['discount'],
				'min'      => $row['min'] * $unit,
				'max'      => $row['max'] * $unit,
			);
		}

		return self::$plans;
	}

	/** Plans of one product, with its own changes applied. */
	public static function product_plans( \WC_Product $product ): array {
		$source = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		$own    = $source ? (array) $source->get_meta( self::META ) : array();
		$plans  = empty( $own['off'] ) ? self::plans() : array();
		foreach ( $plans as $id => $plan ) {
			$change = (array) ( $own['plans'][ $id ] ?? array() );
			if ( ! empty( $change['off'] ) ) {
				unset( $plans[ $id ] );
				continue;
			}
			if ( ( $change['count'] ?? '' ) !== '' ) {
				$plans[ $id ]['count'] = max( 2, (int) $change['count'] );
			}
			if ( ( $change['discount'] ?? '' ) !== '' ) {
				$plans[ $id ]['discount'] = (float) $change['discount'];
			}
		}

		return (array) apply_filters( 'loyalaxis_installment_plans', $plans, $product );
	}

	/** How many units of the shop currency make one toman; 0 for other currencies. */
	private static function per_toman(): float {
		$rates = array( 'IRR' => 10, 'IRT' => 1, 'IRHR' => 0.01, 'IRHT' => 0.001 );

		return (float) ( $rates[ get_woocommerce_currency() ] ?? 0 );
	}

	private static function in_range( array $plan, float $price ): bool {
		return $price > 0 && $price >= $plan['min'] && $price <= $plan['max'];
	}

	/** Amount of one installment, or 0 when the plan does not cover the price. */
	public static function amount( array $plan, float $price ): float {
		if ( ! self::in_range( $plan, $price ) ) {
			return 0;
		}
		$precision = pow( 10, wc_get_price_decimals() );

		return ceil( round( $price * ( 1 - $plan['discount'] / 100 ) / $plan['count'] * $precision, 4 ) ) / $precision;
	}

	public static function product(): void {
		global $product;
		if ( ! $product instanceof \WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return;
		}
		$plans    = self::product_plans( $product );
		$price    = (float) wc_get_price_to_display( $product );
		$covered  = array_filter( $plans, static function ( $plan ) use ( $price ) {
			return self::in_range( $plan, $price );
		} );
		// A variation may be inside the range while the lowest price is not.
		if ( ! $plans || ( ! $covered && ! $product->is_type( 'variable' ) ) ) {
			return;
		}
		?>
		<section class="la-installments" data-la-installments="<?php echo esc_attr( (string) $price ); ?>" aria-labelledby="la-inst-title"<?php echo $covered ? '' : ' hidden'; ?>>
			<h2 id="la-inst-title"><?php esc_html_e( 'Pay in installments', 'loyalaxis' ); ?></h2>
			<ul class="la-inst-plans">
				<?php foreach ( $plans as $plan ) : ?>
					<?php $amount = self::amount( $plan, $price ); ?>
					<li style="--c:<?php echo esc_attr( $plan['color'] ); ?>" data-la-plan="<?php echo esc_attr( wp_json_encode( array_intersect_key( $plan, array_flip( array( 'count', 'discount', 'min', 'max' ) ) ) ) ); ?>"<?php echo $amount ? '' : ' hidden'; ?>>
						<details>
							<summary>
								<strong class="la-inst-name"><?php echo esc_html( $plan['name'] ); ?></strong>
								<span>
									<?php
									/* translators: 1: number of installments, 2: amount of each */
									printf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( $plan['count'] ) ), '<b data-la-inst-amount>' . wc_price( $amount ) . '</b>' ); // phpcs:ignore WordPress.Security.EscapeOutput
									?>
								</span>
								<?php if ( $plan['discount'] > 0 ) : ?>
									<em>
										<?php
										/* translators: %s: discount in percent */
										echo esc_html( sprintf( __( '%s%% off', 'loyalaxis' ), number_format_i18n( $plan['discount'], fmod( $plan['discount'], 1 ) ? 1 : 0 ) ) );
										?>
									</em>
								<?php endif; ?>
							</summary>
							<ol>
								<?php for ( $i = 0; $i < $plan['count']; $i++ ) : ?>
									<li>
										<span>
											<?php
											echo esc_html( $i === 0
												? __( 'First installment, when you order', 'loyalaxis' )
												/* translators: %s: number of months */
												: sprintf( _n( '%s month later', '%s months later', $i, 'loyalaxis' ), number_format_i18n( $i ) ) );
											?>
										</span>
										<b data-la-inst-amount><?php echo wc_price( $amount ); // phpcs:ignore WordPress.Security.EscapeOutput ?></b>
									</li>
								<?php endfor; ?>
								<li><span><?php esc_html_e( 'Left after the first installment', 'loyalaxis' ); ?></span><b data-la-inst-rest><?php echo wc_price( $amount * ( $plan['count'] - 1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></b></li>
							</ol>
						</details>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="la-inst-note"><?php esc_html_e( 'Choose the service on the payment step. Approval and final terms are up to that service.', 'loyalaxis' ); ?></p>
		</section>
		<?php
	}

	/** Lowest installment among the plans that cover the price. */
	public static function card( \WC_Product $product ): string {
		if ( ! self::enabled() || ! Options::get( 'inst_card' ) || ! $product->is_in_stock() ) {
			return '';
		}
		$price = (float) wc_get_price_to_display( $product );
		$best  = array();
		foreach ( self::product_plans( $product ) as $plan ) {
			$amount = self::amount( $plan, $price );
			if ( $amount && ( ! $best || $amount < $best[0] ) ) {
				$best = array( $amount, $plan['count'] );
			}
		}

		/* translators: 1: number of installments, 2: amount of each */
		return $best ? '<p class="la-card-inst">' . sprintf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( $best[1] ) ), wc_price( $best[0] ) ) . '</p>' : '';
	}

	/** Takes the plan's discount off the order while the customer pays with its gateway. */
	public static function discount_fee( \WC_Cart $cart ): void {
		if ( ( is_admin() && ! wp_doing_ajax() ) || ! self::enabled() || ! WC()->session ) {
			return;
		}
		$chosen = (string) WC()->session->get( 'chosen_payment_method' );
		$total  = 0;
		$name   = '';
		foreach ( $cart->get_cart() as $item ) {
			$plan = $chosen !== '' && $item['data'] instanceof \WC_Product ? ( self::product_plans( $item['data'] )[ $chosen ] ?? null ) : null;
			if ( $plan && $plan['discount'] > 0 && self::in_range( $plan, (float) wc_get_price_to_display( $item['data'] ) ) ) {
				$total += ( $item['line_total'] + $item['line_tax'] ) * $plan['discount'] / 100;
				$name   = $plan['name'];
			}
		}
		if ( $total > 0 ) {
			/* translators: %s: name of the installment service */
			$cart->add_fee( sprintf( __( 'Installment discount, %s', 'loyalaxis' ), $name ), -1 * round( $total, wc_get_price_decimals() ), false );
		}
	}

	/** WooCommerce does not recalculate the totals when only the payment method changes. */
	public static function refresh_totals(): void {
		if ( ! is_checkout() || ! self::enabled() ) {
			return;
		}
		wp_add_inline_script( 'wc-checkout', 'jQuery(function($){var last=$("input[name=payment_method]:checked").val();$(document.body).on("payment_method_selected",function(){var now=$("input[name=payment_method]:checked").val();if(now&&now!==last){last=now;$(document.body).trigger("update_checkout")}})});' );
	}
}
