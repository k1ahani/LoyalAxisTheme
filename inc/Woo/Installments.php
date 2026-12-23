<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Installment amounts of Torob Pay and SnappPay on product pages. The theme only shows the plan;
 * payment stays with the gateway's own plugin. Other services: `loyalaxis_installment_providers`.
 */
final class Installments {

	private static $providers;

	public static function boot(): void {
		add_action( 'wp', array( __CLASS__, 'attach' ) );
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
		if ( isset( self::providers()['snapppay'] ) ) {
			remove_action( 'woocommerce_single_variation', 'snapppay_variation_product_page_widget_price', 31 );
			remove_action( 'woocommerce_single_product_summary', 'snapppay_product_page_widget_price', 31 );
		}
	}

	/** Services whose gateway is switched on in WooCommerce. */
	public static function providers(): array {
		if ( self::$providers === null ) {
			self::$providers = array();
			$known           = apply_filters( 'loyalaxis_installment_providers', array(
				'snapppay' => array( 'name' => __( 'SnappPay', 'loyalaxis' ), 'match' => '/snapp?_?pay/i', 'color' => '#008eff' ),
				'torobpay' => array( 'name' => __( 'Torob Pay', 'loyalaxis' ), 'match' => '/torob/i', 'color' => '#d73948' ),
			) );
			foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
				if ( $gateway->enabled !== 'yes' ) {
					continue;
				}
				foreach ( $known as $id => $provider ) {
					if ( preg_match( $provider['match'], $gateway->id . ' ' . get_class( $gateway ) ) ) {
						self::$providers[ $id ] = $provider;
					}
				}
			}
		}

		return self::$providers;
	}

	/** How many units of the shop currency make one toman; 0 for other currencies. */
	private static function per_toman(): float {
		$rates = array( 'IRR' => 10, 'IRT' => 1, 'IRHR' => 0.01, 'IRHT' => 0.001 );

		return (float) ( $rates[ get_woocommerce_currency() ] ?? 0 );
	}

	/** Amount of one installment, or 0 when the price is outside the allowed range. */
	public static function amount( float $price ): float {
		$unit = self::per_toman();
		if ( ! $unit || $price <= 0 || $price / $unit < Options::get( 'inst_min' ) || $price / $unit > Options::get( 'inst_max' ) ) {
			return 0;
		}
		$precision = pow( 10, wc_get_price_decimals() );

		return ceil( $price / Options::get( 'inst_count' ) * $precision ) / $precision;
	}

	public static function product(): void {
		global $product;
		if ( ! $product instanceof \WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() || ! self::providers() ) {
			return;
		}
		$amount = self::amount( (float) wc_get_price_to_display( $product ) );
		if ( ! $amount && ! $product->is_type( 'variable' ) ) {
			return;
		}
		$count  = (int) Options::get( 'inst_count' );
		$config = array(
			'count' => $count,
			'price' => (float) wc_get_price_to_display( $product ),
			'min'   => Options::get( 'inst_min' ) * self::per_toman(),
			'max'   => Options::get( 'inst_max' ) * self::per_toman(),
		);
		?>
		<section class="la-installments" data-la-installments="<?php echo esc_attr( wp_json_encode( $config ) ); ?>"<?php echo $amount ? '' : ' hidden'; ?>>
			<p class="la-inst-main">
				<strong><?php esc_html_e( 'Pay in installments', 'loyalaxis' ); ?></strong>
				<span>
					<?php
					/* translators: 1: number of installments, 2: amount of each */
					printf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( $count ) ), '<b data-la-inst-amount>' . wp_kses_post( wc_price( $amount ) ) . '</b>' );
					?>
				</span>
			</p>
			<ul class="la-inst-services">
				<?php foreach ( self::providers() as $provider ) : ?>
					<li style="--c:<?php echo esc_attr( $provider['color'] ); ?>"><?php echo esc_html( $provider['name'] ); ?></li>
				<?php endforeach; ?>
			</ul>
			<details>
				<summary><?php esc_html_e( 'Payment schedule', 'loyalaxis' ); ?></summary>
				<ol>
					<?php for ( $i = 0; $i < $count; $i++ ) : ?>
						<li>
							<span>
								<?php
								echo esc_html( $i === 0
									? __( 'First installment, when you order', 'loyalaxis' )
									/* translators: %s: number of months */
									: sprintf( _n( '%s month later', '%s months later', $i, 'loyalaxis' ), number_format_i18n( $i ) ) );
								?>
							</span>
							<b data-la-inst-amount><?php echo wp_kses_post( wc_price( $amount ) ); ?></b>
						</li>
					<?php endfor; ?>
				</ol>
				<p><?php esc_html_e( 'Choose the service on the payment step. Approval and final terms are up to that service.', 'loyalaxis' ); ?></p>
			</details>
		</section>
		<?php
	}

	public static function card( \WC_Product $product ): string {
		if ( ! self::enabled() || ! Options::get( 'inst_card' ) || ! $product->is_in_stock() || ! self::providers() ) {
			return '';
		}
		$amount = self::amount( (float) wc_get_price_to_display( $product ) );
		if ( ! $amount ) {
			return '';
		}

		/* translators: 1: number of installments, 2: amount of each */
		return '<p class="la-card-inst">' . sprintf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( (int) Options::get( 'inst_count' ) ) ), wp_kses_post( wc_price( $amount ) ) ) . '</p>';
	}
}
