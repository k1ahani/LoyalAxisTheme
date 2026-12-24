<?php

namespace LoyalAxisTheme\Woo;

use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Installment plans on cards and product pages, and the discount of a plan once its gateway is
 * chosen at checkout. Payment itself stays with the gateway's own plugin or the service.
 *
 * Two sources: the services in the "Installment payment" settings, and the installment module of
 * la24core, which answers `loyalaxis_native_installments` with the terms it sells the product on.
 * A product or a variation can change or switch off each plan (see InstallmentsProduct).
 */
final class Installments {

	/** Product meta: array( off, plans => array( plan key => array( off, count, amount, discount ) ) ). */
	const META = '_loyalaxis_installments';

	private static $gateways;

	private static $plans;

	public static function boot(): void {
		add_action( 'wp', array( __CLASS__, 'attach' ) );
		add_filter( 'woocommerce_available_variation', array( __CLASS__, 'variation' ), 10, 3 );
		add_action( 'woocommerce_cart_calculate_fees', array( __CLASS__, 'discount_fee' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'refresh_totals' ), 30 );
		InstallmentsProduct::boot();
	}

	public static function enabled(): bool {
		return (bool) Options::get( 'inst_enabled' );
	}

	public static function attach(): void {
		if ( ! self::enabled() || ! is_product() ) {
			return;
		}
		add_action( 'woocommerce_single_product_summary', array( __CLASS__, 'product' ), 23 );
		// The module's terms are part of this section, so its own box would repeat them.
		add_filter( 'la24_installments_show_product_plan', '__return_false' );
		// The SnappPay plugin has a box of its own; showing both would repeat the same amount.
		foreach ( self::plans() as $plan ) {
			if ( $plan['service'] === 'snapppay' ) {
				remove_action( 'woocommerce_single_variation', 'snapppay_variation_product_page_widget_price', 31 );
				remove_action( 'woocommerce_single_product_summary', 'snapppay_product_page_widget_price', 31 );
			}
		}
	}

	/** Known services of the website language: gateway id or class name => name, color and logo. */
	public static function services(): array {
		$logos    = LOYALAXIS_URI . '/assets/img/pay/';
		$services = (array) apply_filters( 'loyalaxis_installment_providers', array(
			'torobpay' => array( 'name' => __( 'Torob Pay', 'loyalaxis' ), 'match' => '/torob/i', 'color' => '#4c9a1c', 'logo' => $logos . 'torobpay.svg', 'language' => 'fa' ),
			'digipay'  => array( 'name' => __( 'DigiPay', 'loyalaxis' ), 'match' => '/digi_?-?pay/i', 'color' => '#1159fc', 'logo' => $logos . 'digipay.svg', 'language' => 'fa' ),
			'snapppay' => array( 'name' => __( 'SnappPay', 'loyalaxis' ), 'match' => '/snapp?_?pay/i', 'color' => '#008eff', 'logo' => $logos . 'snapppay.svg', 'language' => 'fa' ),
		) );

		return array_filter( $services, static function ( $service ) {
			return ( $service['language'] ?? 'fa' ) !== 'fa' || Theme::site_is_persian();
		} );
	}

	/** Whether the row names a service this website language does not offer. */
	private static function is_foreign( array $row ): bool {
		return ( $row['service'] ?? '' ) !== '' && ! isset( self::services()[ $row['service'] ] );
	}

	/** Rows the settings screen shows: without services of another website language. */
	public static function visible_rows( array $rows ): array {
		return array_values( array_filter( $rows, static function ( $row ) {
			return ! self::is_foreign( (array) $row );
		} ) );
	}

	/** Puts the rows visible_rows() left out back before saving. */
	public static function keep_hidden_rows( array $rows, array $stored ): array {
		return array_merge( $rows, array_values( array_filter( $stored, static function ( $row ) {
			return self::is_foreign( (array) $row );
		} ) ) );
	}

	/** The services a Persian website starts with. They appear once their payment gateway is active. */
	public static function default_rows(): array {
		$old  = (array) get_option( Options::OPTION, array() );
		$rows = array();
		foreach ( self::services() as $id => $service ) {
			if ( ( $service['language'] ?? 'fa' ) === 'fa' ) {
				$rows[] = array(
					'name'     => $service['name'],
					'show'     => 'auto',
					'service'  => $id,
					'gateway'  => '',
					'logo'     => '',
					'method'   => 'equal',
					'count'    => (int) ( $old['inst_count'] ?? 4 ),
					'down'     => 0,
					'fee'      => 0,
					'fee_type' => 'total',
					'round'    => 0,
					'discount' => 0,
					'min'      => $old['inst_min'] ?? 50000,
					'max'      => $old['inst_max'] ?? 100000000,
					'note'     => '',
				);
			}
		}

		return $rows;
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
					if ( ! empty( $known['match'] ) && preg_match( $known['match'], $gateway->id . ' ' . get_class( $gateway ) ) ) {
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
		return array( '' => __( 'Found by service, or none', 'loyalaxis' ) ) + array_map( static function ( $gateway ) {
			return $gateway['title'];
		}, self::gateways() );
	}

	/** Choices of the settings table. */
	public static function service_choices(): array {
		return array( '' => __( 'Other service', 'loyalaxis' ) ) + array_map( static function ( $service ) {
			return $service['name'];
		}, self::services() );
	}

	/** Plans of the whole shop, by a key that stays the same. Prices are in the shop currency. */
	public static function plans(): array {
		if ( self::$plans !== null ) {
			return self::$plans;
		}
		$services    = self::services();
		$gateways    = self::gateways();
		self::$plans = array();
		foreach ( self::visible_rows( (array) Options::get( 'inst_methods' ) ) as $row ) {
			$row    += array( 'name' => '', 'show' => 'on', 'service' => '', 'gateway' => '', 'logo' => '', 'method' => 'equal', 'count' => 4, 'down' => 0, 'fee' => 0, 'fee_type' => 'total', 'round' => 0, 'discount' => 0, 'min' => 0, 'max' => 0, 'note' => '' );
			$gateway = (string) $row['gateway'];
			$service = (string) $row['service'];
			if ( $gateway !== '' && ! isset( $gateways[ $gateway ] ) ) {
				continue;
			}
			if ( $gateway !== '' && $service === '' ) {
				$service = $gateways[ $gateway ]['service'];
			} elseif ( $gateway === '' && $service !== '' ) {
				foreach ( $gateways as $id => $item ) {
					$gateway = $gateway === '' && $item['service'] === $service ? (string) $id : $gateway;
				}
			}
			$known = $services[ $service ] ?? array();
			$unit  = self::unit( $known );
			if ( $row['show'] === 'off' || ( $row['show'] === 'auto' && $gateway === '' ) || ! $unit ) {
				continue;
			}
			$name = $row['name'] !== '' ? $row['name'] : ( $known['name'] ?? $gateways[ $gateway ]['title'] ?? '' );
			$base = $service !== '' ? $service : ( $gateway !== '' ? $gateway : 'x-' . substr( md5( $name ), 0, 10 ) );
			$key  = $base;
			for ( $i = 2; isset( self::$plans[ $key ] ); $i++ ) {
				$key = $base . '-' . $i;
			}
			self::$plans[ $key ] = array(
				'key'      => $key,
				'gateway'  => $gateway,
				'service'  => $service,
				'name'     => $name,
				'logo'     => $row['logo'] !== '' ? $row['logo'] : ( $known['logo'] ?? '' ),
				'color'    => $known['color'] ?? 'var(--la-primary)',
				'method'   => $row['method'],
				'count'    => max( 1, (int) $row['count'] ),
				'amount'   => 0,
				'down'     => $row['method'] === 'down' ? min( 99, max( 0, (float) $row['down'] ) ) : 0,
				'fee'      => (float) $row['fee'],
				'fee_type' => $row['fee_type'],
				'round'    => $row['round'] * $unit,
				'discount' => (float) $row['discount'],
				'min'      => $row['min'] * $unit,
				'max'      => $row['max'] * $unit,
				'note'     => (string) $row['note'],
			);
		}

		return self::$plans;
	}

	/** Plans of one product or variation, with its own changes applied. */
	public static function product_plans( \WC_Product $product ): array {
		$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : null;
		$own    = array();
		foreach ( array_filter( array( $parent, $product ) ) as $source ) {
			$own[] = (array) $source->get_meta( self::META );
		}
		$plans = array_filter( array_column( $own, 'off' ) ) ? array() : self::plans();
		foreach ( $plans as $key => $plan ) {
			foreach ( $own as $changes ) {
				// Older products kept their changes under the id of the gateway.
				$change = (array) ( $changes['plans'][ $key ] ?? $changes['plans'][ $plan['gateway'] ] ?? array() );
				if ( ! empty( $change['off'] ) ) {
					unset( $plans[ $key ] );
					continue 2;
				}
				if ( ( $change['count'] ?? '' ) !== '' ) {
					$plans[ $key ]['count'] = max( 1, (int) $change['count'] );
				}
				foreach ( array( 'amount', 'discount' ) as $field ) {
					if ( ( $change[ $field ] ?? '' ) !== '' ) {
						$plans[ $key ][ $field ] = (float) $change[ $field ];
					}
				}
			}
		}

		return (array) apply_filters( 'loyalaxis_installment_plans', $plans, $product );
	}

	/** How many units of the shop currency the amounts in the settings stand for; 0 when the service does not work with it. */
	private static function unit( array $service = array() ): float {
		$rates = array( 'IRR' => 10, 'IRT' => 1, 'IRHR' => 0.01, 'IRHT' => 0.001 );
		$other = ( $service['language'] ?? '' ) === 'fa' ? 0 : 1;

		return (float) ( $rates[ get_woocommerce_currency() ] ?? $other );
	}

	/**
	 * What the customer pays under a plan, or null when the plan does not cover the price.
	 *
	 * @return array{each:float,count:int,down:float,total:float,extra:float}|null
	 */
	public static function schedule( array $plan, float $price ): ?array {
		$plan += array( 'method' => 'equal', 'amount' => 0, 'down' => 0, 'fee' => 0, 'fee_type' => 'total', 'round' => 0, 'discount' => 0, 'min' => 0, 'max' => 0 );
		if ( $price <= 0 || $price < $plan['min'] || ( $plan['max'] > 0 && $price > $plan['max'] ) ) {
			return null;
		}
		$payable = $price * ( 1 - $plan['discount'] / 100 );
		$down    = self::round_up( $payable * $plan['down'] / 100, (float) $plan['round'] );
		$count   = max( 1, (int) $plan['count'] );
		if ( $plan['amount'] > 0 ) {
			$each = (float) $plan['amount'];
		} else {
			$rate = $plan['fee'] / 100 * ( $plan['fee_type'] === 'month' ? $count : 1 );
			$each = self::round_up( ( $payable - $down ) * ( 1 + $rate ) / $count, (float) $plan['round'] );
		}
		$total = $down + $each * $count;

		return array( 'each' => $each, 'count' => $count, 'down' => $down, 'total' => $total, 'extra' => $total - $payable );
	}

	private static function round_up( float $amount, float $step ): float {
		$step = $step > 0 ? $step : pow( 10, -wc_get_price_decimals() );

		return round( ceil( round( $amount / $step, 6 ) ) * $step, 6 );
	}

	/** Amount of one installment, or 0 when the plan does not cover the price. */
	public static function amount( array $plan, float $price ): float {
		$schedule = self::schedule( $plan, $price );

		return $schedule ? $schedule['each'] : 0;
	}

	/**
	 * Terms of la24core's installment module for this price, or an empty array.
	 *
	 * @return array{gateway:string,name:string,logo:string,options:array,guarantees:array,documents:string,terms:string}|array{}
	 */
	private static function native( \WC_Product $product, float $price ): array {
		$own = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		if ( ! $own || ! empty( ( (array) $own->get_meta( self::META ) )['off'] ) ) {
			return array();
		}
		$native = (array) apply_filters( 'loyalaxis_native_installments', array(), $product, $price );

		return empty( $native['options'] ) ? array() : $native + array( 'gateway' => '', 'name' => '', 'logo' => '', 'guarantees' => array(), 'documents' => '', 'terms' => '' );
	}

	public static function product(): void {
		global $product;
		if ( ! $product instanceof \WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
			return;
		}
		$html = self::rows( $product );
		// A variation may be inside the range while the lowest price is not.
		if ( $html === '' && ! $product->is_type( 'variable' ) ) {
			return;
		}
		?>
		<section class="la-installments" data-la-installments aria-labelledby="la-inst-title"<?php echo $html === '' ? ' hidden' : ''; ?>>
			<h2 id="la-inst-title"><?php esc_html_e( 'Pay in installments', 'loyalaxis' ); ?></h2>
			<ul class="la-inst-plans"><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput ?></ul>
			<?php if ( self::product_plans( $product ) ) : ?>
				<p class="la-inst-note"><?php esc_html_e( 'Approval and final terms are up to the payment service.', 'loyalaxis' ); ?></p>
			<?php endif; ?>
		</section>
		<?php
	}

	/** The plans of a variation, when they differ from those the page came with. */
	public static function variation( $data, $parent, $variation ) {
		if ( is_array( $data ) && self::enabled() && $variation instanceof \WC_Product ) {
			$html = self::rows( $variation );
			if ( $html !== self::rows( $parent ) ) {
				$data['la_installments'] = $html;
			}
		}

		return $data;
	}

	/** List items of all plans that cover the price of the product. */
	private static function rows( \WC_Product $product ): string {
		static $done = array();
		if ( isset( $done[ $product->get_id() ] ) ) {
			return $done[ $product->get_id() ];
		}
		$price  = (float) wc_get_price_to_display( $product );
		$native = self::native( $product, $price );
		$html   = $native ? self::native_row( $native ) : '';
		foreach ( self::product_plans( $product ) as $plan ) {
			$schedule = self::schedule( $plan, $price );
			// The module's own gateway already has a row with the terms the module calculates.
			if ( $schedule && ! ( $native && $plan['gateway'] !== '' && $plan['gateway'] === $native['gateway'] ) ) {
				$html .= self::plan_row( $plan, $schedule );
			}
		}

		return $done[ $product->get_id() ] = $html;
	}

	private static function row( string $name, string $logo, string $color, int $count, float $each, float $down, string $badge, string $details ): string {
		$mark = $logo !== '' ? '<img src="' . esc_url( $logo ) . '" alt="" width="36" height="36" loading="lazy">' : \LoyalAxisTheme\Icons::get( 'calendar', 24 );
		/* translators: %s: number of installments */
		$terms = esc_html( sprintf( _n( '%s installment', '%s installments', $count, 'loyalaxis' ), number_format_i18n( $count ) ) );
		if ( $down > 0 ) {
			/* translators: 1: number of installments, for example "4 installments", 2: down payment */
			$terms = sprintf( esc_html__( '%1$s, %2$s down', 'loyalaxis' ), $terms, wc_price( $down ) );
		}

		return '<li style="--c:' . esc_attr( $color ) . '"><details><summary><span class="la-inst-logo">' . $mark . '</span><span class="la-inst-name"><strong>' . esc_html( $name ) . '</strong><small>' . $terms . '</small></span>' . $badge
			. '<span class="la-inst-each"><small>' . esc_html__( 'Each installment', 'loyalaxis' ) . '</small><b>' . wc_price( $each ) . '</b></span></summary>' . $details . '</details></li>';
	}

	private static function line( string $label, string $value ): string {
		return '<li><span>' . esc_html( $label ) . '</span><b>' . $value . '</b></li>';
	}

	private static function plan_row( array $plan, array $schedule ): string {
		$lines = '';
		$now   = $plan['method'] === 'equal';
		if ( $schedule['down'] > 0 ) {
			$lines .= self::line( __( 'Down payment, when you order', 'loyalaxis' ), wc_price( $schedule['down'] ) );
		}
		$first = $now ? 0 : 1;
		$last  = $first + $schedule['count'] - 1;
		if ( $now ) {
			$lines .= self::line( __( 'First installment, when you order', 'loyalaxis' ), wc_price( $schedule['each'] ) );
			$first  = 1;
		}
		if ( $last > $first ) {
			/* translators: 1: number of months, 2: number of months */
			$lines .= self::line( sprintf( __( 'Monthly, from month %1$s to %2$s after the order', 'loyalaxis' ), number_format_i18n( $first ), number_format_i18n( $last ) ), number_format_i18n( $last - $first + 1 ) . ' × ' . wc_price( $schedule['each'] ) );
		} elseif ( $last === $first ) {
			/* translators: %s: number of months */
			$lines .= self::line( sprintf( _n( '%s month later', '%s months later', $first, 'loyalaxis' ), number_format_i18n( $first ) ), wc_price( $schedule['each'] ) );
		}
		$lines .= self::line( __( 'Total', 'loyalaxis' ), wc_price( $schedule['total'] ) );
		$badge  = '';
		if ( $plan['discount'] > 0 ) {
			/* translators: %s: discount in percent */
			$badge = '<em>' . esc_html( sprintf( __( '%s%% off', 'loyalaxis' ), number_format_i18n( $plan['discount'], fmod( $plan['discount'], 1 ) ? 1 : 0 ) ) ) . '</em>';
		}
		$note = $plan['note'] !== '' ? '<p>' . esc_html( $plan['note'] ) . '</p>' : '';

		return self::row( $plan['name'], $plan['logo'], $plan['color'], $schedule['count'], $schedule['each'], $schedule['down'], $badge, '<ol>' . $lines . '</ol>' . $note );
	}

	private static function native_row( array $native ): string {
		$lines = '';
		foreach ( $native['options'] as $option ) {
			/* translators: 1: number of installments, 2: amount of each */
			$text  = sprintf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( $option['count'] ) ), wc_price( $option['each'] ) );
			$small = $option['down'] > 0 ? '<small>' . esc_html__( 'Down payment', 'loyalaxis' ) . ' ' . wc_price( $option['down'] ) . '</small>' : '';
			$lines .= '<li><span>' . $text . $small . '</span><b><small>' . esc_html__( 'Total', 'loyalaxis' ) . '</small> ' . wc_price( $option['total'] ) . '</b></li>';
		}
		$notes = '';
		if ( $native['guarantees'] ) {
			$notes .= '<p><strong>' . esc_html__( 'Required guarantees', 'loyalaxis' ) . '</strong> ' . esc_html( implode( is_rtl() ? '، ' : ', ', $native['guarantees'] ) ) . '</p>';
		}
		if ( $native['documents'] !== '' ) {
			$notes .= '<p><strong>' . esc_html__( 'Documents', 'loyalaxis' ) . '</strong> ' . nl2br( esc_html( $native['documents'] ) ) . '</p>';
		}
		if ( $native['terms'] !== '' ) {
			$notes .= '<div class="la-inst-terms">' . wp_kses_post( wpautop( $native['terms'] ) ) . '</div>';
		}
		$main = $native['options'][0];
		foreach ( $native['options'] as $option ) {
			$main = ! empty( $option['default'] ) ? $option : $main;
		}

		return self::row( $native['name'] !== '' ? $native['name'] : __( 'Installments from the shop', 'loyalaxis' ), $native['logo'], 'var(--la-primary)', (int) $main['count'], (float) $main['each'], (float) $main['down'], '', '<ol>' . $lines . '</ol>' . $notes );
	}

	/** Lowest installment among the plans that cover the price. */
	public static function card( \WC_Product $product ): string {
		if ( ! self::enabled() || ! Options::get( 'inst_card' ) || ! $product->get_id() || ! $product->is_in_stock() ) {
			return '';
		}
		$price = (float) wc_get_price_to_display( $product );
		$best  = array();
		$logos = array();
		$note  = static function ( float $each, int $count, string $logo ) use ( &$best, &$logos ) {
			if ( ! $best || $each < $best[0] ) {
				$best = array( $each, $count );
			}
			if ( $logo !== '' && count( $logos ) < 3 ) {
				$logos[] = '<img src="' . esc_url( $logo ) . '" alt="" width="18" height="18" loading="lazy">';
			}
		};
		$native = self::native( $product, $price );
		foreach ( $native['options'] ?? array() as $i => $option ) {
			$note( (float) $option['each'], (int) $option['count'], $i === 0 ? $native['logo'] : '' );
		}
		foreach ( self::product_plans( $product ) as $plan ) {
			$schedule = self::schedule( $plan, $price );
			if ( $schedule ) {
				$note( $schedule['each'], $schedule['count'], $plan['logo'] );
			}
		}

		/* translators: 1: number of installments, 2: amount of each */
		return $best ? '<p class="la-card-inst">' . implode( '', $logos ) . '<span>' . sprintf( esc_html__( '%1$s installments of %2$s', 'loyalaxis' ), esc_html( number_format_i18n( $best[1] ) ), wc_price( $best[0] ) ) . '</span></p>' : '';
	}

	/** Takes the plan's discount off the order while the customer pays with its gateway. */
	public static function discount_fee( \WC_Cart $cart ): void {
		if ( ( is_admin() && ! wp_doing_ajax() ) || ! self::enabled() || ! WC()->session ) {
			return;
		}
		$chosen = (string) WC()->session->get( 'chosen_payment_method' );
		$total  = 0;
		$name   = '';
		foreach ( $chosen !== '' ? $cart->get_cart() : array() as $item ) {
			if ( ! $item['data'] instanceof \WC_Product ) {
				continue;
			}
			foreach ( self::product_plans( $item['data'] ) as $plan ) {
				if ( $plan['gateway'] === $chosen && $plan['discount'] > 0 && self::schedule( $plan, (float) wc_get_price_to_display( $item['data'] ) ) ) {
					$total += ( $item['line_total'] + $item['line_tax'] ) * $plan['discount'] / 100;
					$name   = $plan['name'];
					break;
				}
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
