<?php

namespace LoyalAxisTheme\Woo;

defined( 'ABSPATH' ) || exit;

/** "Installments" tab of the product editor: a product's own plans, and those of a variation. */
final class InstallmentsProduct {

	public static function boot(): void {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
		add_action( 'woocommerce_product_after_variable_attributes', array( __CLASS__, 'variation_panel' ), 10, 3 );
		add_action( 'woocommerce_admin_process_variation_object', array( __CLASS__, 'save_variation' ), 10, 2 );
	}

	public static function tab( array $tabs ): array {
		if ( Installments::enabled() && Installments::plans() ) {
			$tabs['loyalaxis_installments'] = array( 'label' => _x( 'Installments', 'product tab', 'loyalaxis' ), 'target' => 'loyalaxis_installments', 'class' => array( 'show_if_simple', 'show_if_variable' ), 'priority' => 25 );
		}

		return $tabs;
	}

	/** What the product already changes in a plan. Older products kept it under the id of the gateway. */
	private static function change( array $own, array $plan ): array {
		return (array) ( $own['plans'][ $plan['key'] ] ?? $own['plans'][ $plan['gateway'] ] ?? array() );
	}

	private static function number( string $id, string $name, $value, string $label, string $hint, array $attributes, string $class = '' ): void {
		woocommerce_wp_text_input( array( 'id' => $id, 'name' => $name, 'type' => 'number', 'value' => $value, 'label' => $label, 'desc_tip' => $hint !== '', 'description' => $hint, 'custom_attributes' => $attributes, 'wrapper_class' => $class ) );
	}

	public static function panel(): void {
		global $product_object;
		if ( ! Installments::enabled() || ! Installments::plans() ) {
			return;
		}
		$own = $product_object instanceof \WC_Product ? (array) $product_object->get_meta( Installments::META ) : array();
		echo '<div id="loyalaxis_installments" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		wp_nonce_field( 'loyalaxis_installments', 'loyalaxis_installments_nonce' );
		woocommerce_wp_checkbox( array( 'id' => 'la_inst_off', 'name' => 'la_inst[off]', 'value' => empty( $own['off'] ) ? 'no' : 'yes', 'label' => __( 'No installments', 'loyalaxis' ), 'description' => __( 'Do not show installments for this product.', 'loyalaxis' ) ) );
		echo '</div>';
		foreach ( Installments::plans() as $key => $plan ) {
			$change = self::change( $own, $plan );
			$name   = 'la_inst[plans][' . $key . ']';
			echo '<div class="options_group"><p class="form-field"><strong>' . esc_html( $plan['name'] ) . '</strong></p>';
			woocommerce_wp_checkbox( array( 'id' => 'la_inst_off_' . $key, 'name' => $name . '[off]', 'value' => empty( $change['off'] ) ? 'no' : 'yes', 'label' => __( 'Not available', 'loyalaxis' ) ) );
			self::number( 'la_inst_count_' . $key, $name . '[count]', $change['count'] ?? '', __( 'Number of installments', 'loyalaxis' ), '', array( 'min' => 1, 'max' => 60, 'placeholder' => $plan['count'] ) );
			/* translators: %s: currency symbol */
			self::number( 'la_inst_amount_' . $key, $name . '[amount]', $change['amount'] ?? '', sprintf( __( 'Amount of each (%s)', 'loyalaxis' ), get_woocommerce_currency_symbol() ), __( 'Empty: calculated from the price by the rules in the theme settings.', 'loyalaxis' ), array( 'min' => 0, 'step' => 'any' ), 'show_if_simple' );
			self::number( 'la_inst_discount_' . $key, $name . '[discount]', $change['discount'] ?? '', __( 'Discount (%)', 'loyalaxis' ), __( 'Taken off this product when the customer pays with this service. Empty: the value from the theme settings.', 'loyalaxis' ), array( 'min' => 0, 'max' => 90, 'step' => '0.1', 'placeholder' => $plan['discount'] ) );
			echo '</div>';
		}
		echo '<p class="show_if_variable" style="padding:0 12px">' . esc_html__( 'The amount of each installment is set in the variations, because their prices differ.', 'loyalaxis' ) . '</p></div>';
	}

	public static function variation_panel( $loop, $data, $post ): void {
		if ( ! Installments::enabled() || ! Installments::plans() ) {
			return;
		}
		$own = (array) get_post_meta( $post->ID, Installments::META, true );
		echo '<div class="form-row form-row-full"><strong>' . esc_html_x( 'Installments', 'product tab', 'loyalaxis' ) . '</strong></div>';
		foreach ( Installments::plans() as $key => $plan ) {
			$change = self::change( $own, $plan );
			$name   = 'la_inst_variation[' . (int) $loop . '][plans][' . $key . ']';
			/* translators: %s: name of the installment service */
			self::number( 'la_inst_v_count_' . $loop . '_' . $key, $name . '[count]', $change['count'] ?? '', sprintf( __( '%s: number of installments', 'loyalaxis' ), $plan['name'] ), '', array( 'min' => 1, 'max' => 60 ), 'form-row form-row-first' );
			/* translators: 1: name of the installment service, 2: currency symbol */
			self::number( 'la_inst_v_amount_' . $loop . '_' . $key, $name . '[amount]', $change['amount'] ?? '', sprintf( __( '%1$s: amount of each (%2$s)', 'loyalaxis' ), $plan['name'], get_woocommerce_currency_symbol() ), '', array( 'min' => 0, 'step' => 'any' ), 'form-row form-row-last' );
		}
	}

	public static function save( \WC_Product $product ): void {
		if ( ! isset( $_POST['loyalaxis_installments_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['loyalaxis_installments_nonce'] ), 'loyalaxis_installments' ) ) {
			return;
		}
		self::store( $product, (array) wc_clean( wp_unslash( $_POST['la_inst'] ?? array() ) ) );
	}

	/** WooCommerce has checked the nonce and the permission before this action. */
	public static function save_variation( \WC_Product $variation, $i ): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['la_inst_variation'][ $i ] ) ) {
			self::store( $variation, (array) wc_clean( wp_unslash( $_POST['la_inst_variation'][ $i ] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
	}

	private static function store( \WC_Product $product, array $posted ): void {
		$own = empty( $posted['off'] ) ? array() : array( 'off' => true );
		foreach ( (array) ( $posted['plans'] ?? array() ) as $key => $plan ) {
			$change = array_filter( array(
				'off'      => ! empty( $plan['off'] ),
				'count'    => is_numeric( $plan['count'] ?? '' ) ? min( 60, max( 1, (int) $plan['count'] ) ) : '',
				'amount'   => is_numeric( $plan['amount'] ?? '' ) && $plan['amount'] > 0 ? (float) $plan['amount'] : '',
				'discount' => is_numeric( $plan['discount'] ?? '' ) ? min( 90, max( 0, (float) $plan['discount'] ) ) : '',
			), static function ( $value ) {
				return $value !== '' && $value !== false;
			} );
			if ( $change ) {
				$own['plans'][ sanitize_text_field( (string) $key ) ] = $change;
			}
		}
		if ( $own ) {
			$product->update_meta_data( Installments::META, $own );
		} else {
			$product->delete_meta_data( Installments::META );
		}
	}
}
