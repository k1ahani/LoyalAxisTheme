<?php

namespace LoyalAxisTheme\Woo;

defined( 'ABSPATH' ) || exit;

/** "Installments" tab of the product editor: a product's own number of installments and discount. */
final class InstallmentsProduct {

	public static function boot(): void {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
	}

	public static function tab( array $tabs ): array {
		if ( Installments::enabled() && Installments::plans() ) {
			$tabs['loyalaxis_installments'] = array( 'label' => __( 'Installments', 'loyalaxis' ), 'target' => 'loyalaxis_installments', 'class' => array( 'show_if_simple', 'show_if_variable' ), 'priority' => 25 );
		}

		return $tabs;
	}

	public static function panel(): void {
		global $product_object;
		if ( ! Installments::enabled() || ! Installments::plans() ) {
			return;
		}
		$own = $product_object instanceof \WC_Product ? (array) $product_object->get_meta( Installments::META ) : array();
		echo '<div id="loyalaxis_installments" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		wp_nonce_field( 'loyalaxis_installments', 'loyalaxis_installments_nonce' );
		woocommerce_wp_checkbox( array( 'id' => 'la_inst_off', 'name' => 'la_inst[off]', 'value' => empty( $own['off'] ) ? 'no' : 'yes', 'label' => __( 'No installments', 'loyalaxis' ), 'description' => __( 'Do not offer installments for this product.', 'loyalaxis' ) ) );
		echo '</div>';
		foreach ( Installments::plans() as $id => $plan ) {
			$change = (array) ( $own['plans'][ $id ] ?? array() );
			$name   = 'la_inst[plans][' . $id . ']';
			echo '<div class="options_group"><p class="form-field"><strong>' . esc_html( $plan['name'] ) . '</strong></p>';
			woocommerce_wp_checkbox( array( 'id' => 'la_inst_off_' . $id, 'name' => $name . '[off]', 'value' => empty( $change['off'] ) ? 'no' : 'yes', 'label' => __( 'Not available', 'loyalaxis' ) ) );
			woocommerce_wp_text_input( array( 'id' => 'la_inst_count_' . $id, 'name' => $name . '[count]', 'type' => 'number', 'value' => $change['count'] ?? '', 'placeholder' => $plan['count'], 'label' => __( 'Number of installments', 'loyalaxis' ), 'custom_attributes' => array( 'min' => 2, 'max' => 36 ) ) );
			woocommerce_wp_text_input( array( 'id' => 'la_inst_discount_' . $id, 'name' => $name . '[discount]', 'type' => 'number', 'value' => $change['discount'] ?? '', 'placeholder' => $plan['discount'], 'label' => __( 'Discount (%)', 'loyalaxis' ), 'desc_tip' => true, 'description' => __( 'Taken off this product when the customer pays with this service. Empty: the value from the theme settings.', 'loyalaxis' ), 'custom_attributes' => array( 'min' => 0, 'max' => 90, 'step' => '0.1' ) ) );
			echo '</div>';
		}
		echo '</div>';
	}

	public static function save( \WC_Product $product ): void {
		if ( ! isset( $_POST['loyalaxis_installments_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['loyalaxis_installments_nonce'] ), 'loyalaxis_installments' ) ) {
			return;
		}
		$posted = (array) wc_clean( wp_unslash( $_POST['la_inst'] ?? array() ) );
		$own    = empty( $posted['off'] ) ? array() : array( 'off' => true );
		foreach ( (array) ( $posted['plans'] ?? array() ) as $id => $plan ) {
			$change = array_filter( array(
				'off'      => ! empty( $plan['off'] ),
				'count'    => is_numeric( $plan['count'] ?? '' ) ? min( 36, max( 2, (int) $plan['count'] ) ) : '',
				'discount' => is_numeric( $plan['discount'] ?? '' ) ? min( 90, max( 0, (float) $plan['discount'] ) ) : '',
			), static function ( $value ) {
				return $value !== '' && $value !== false;
			} );
			if ( $change ) {
				$own['plans'][ sanitize_text_field( (string) $id ) ] = $change;
			}
		}
		if ( $own ) {
			$product->update_meta_data( Installments::META, $own );
		} else {
			$product->delete_meta_data( Installments::META );
		}
	}
}
