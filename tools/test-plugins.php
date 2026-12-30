<?php
/**
 * The Elementor and WooCommerce recommendations of the settings screen.
 *
 * Runs inside a WordPress site with the theme active. The list of active plugins is only simulated and
 * nothing is downloaded or activated; the user meta and transients it writes are put back.
 *
 *   php tools/test-plugins.php [path to WordPress]
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$_SERVER['HTTP_HOST'] = $_SERVER['HTTP_HOST'] ?? 'localhost';
require_once ( $argv[1] ?? dirname( __DIR__, 4 ) ) . '/wp-load.php';

use LoyalAxisTheme\Admin\Plugins;

$pass = 0;
$fail = 0;
function check( string $label, bool $ok ): void {
	global $pass, $fail;
	$ok ? $pass ++ : $fail ++;
	echo $ok ? '[ ok ]  ' : '[FAIL]  ', $label, "\n";
}

$admin = get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) )[0] ?? 0;
wp_set_current_user( (int) $admin );

$meta       = get_user_meta( $admin, Plugins::DISMISSED_META, true );
$active     = array();
$transients = array( Plugins::PROGRESS . 'elementor', Plugins::PROGRESS . 'woocommerce' );
$before     = array_map( 'get_transient', $transients );
register_shutdown_function( static function () use ( $admin, $meta, $transients, $before ) {
	$meta === '' ? delete_user_meta( $admin, Plugins::DISMISSED_META ) : update_user_meta( $admin, Plugins::DISMISSED_META, $meta );
	foreach ( $transients as $i => $name ) {
		$before[ $i ] === false ? delete_transient( $name ) : set_transient( $name, $before[ $i ], HOUR_IN_SECONDS );
	}
} );
delete_user_meta( $admin, Plugins::DISMISSED_META );
array_map( 'delete_transient', $transients );

// The list of active plugins is simulated below. Whatever goes wrong, it must not be saved, and nothing may be activated.
add_filter( 'pre_update_option_active_plugins', static function ( $value, $old ) {
	return $old;
}, 999, 2 );
add_action( 'activate_plugin', static function () {
	throw new RuntimeException( 'The test tried to activate a plugin.' );
}, 0 );
add_filter( 'option_active_plugins', static function () use ( &$active ) {
	return $active;
}, 999 );
add_filter( 'pre_http_request', static function () {
	return new WP_Error( 'http_request_failed', 'offline' );
}, 999 );

$installed = static function ( array $slugs ): void {
	wp_cache_set( 'plugins', array( '' => array_fill_keys( array_map( static function ( $slug ) {
		return Plugins::FILES[ $slug ];
	}, $slugs ), array( 'Name' => 'x' ) ) ), 'plugins' );
};
$state = static function (): array {
	return array_column( Plugins::state(), 'status', 'slug' );
};
$elementor   = Plugins::FILES['elementor'];
$woocommerce = Plugins::FILES['woocommerce'];

$installed( array() );
check( 'neither installed', $state() === array( 'elementor' => 'missing', 'woocommerce' => 'missing' ) );
$result = Plugins::install( 'elementor' );
check( 'no connection: error with a message', is_wp_error( $result ) && $result->get_error_message() !== '' );
check( 'the failure is kept for the screen', Plugins::state()[0]['progress']['phase'] === 'failed' );
$result = Plugins::install( 'woocommerce' );
check( 'WooCommerce fails on its own, and the lock was released', is_wp_error( $result ) && $result->get_error_code() === 'loyalaxis_plugin_failed' );

$installed( array( 'elementor' ) );
check( 'Elementor installed, not active', $state() === array( 'elementor' => 'inactive', 'woocommerce' => 'missing' ) );
$installed( array( 'elementor', 'woocommerce' ) );
$active = array( $elementor );
check( 'only Elementor active', $state() === array( 'elementor' => 'active', 'woocommerce' => 'inactive' ) );
$active = array( $woocommerce );
check( 'only WooCommerce active', $state() === array( 'elementor' => 'inactive', 'woocommerce' => 'active' ) );
$active = array( $elementor, $woocommerce );
check( 'both active', $state() === array( 'elementor' => 'active', 'woocommerce' => 'active' ) );
$active = array();

require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
WP_Upgrader::create_lock( Plugins::LOCK, HOUR_IN_SECONDS );
$result = Plugins::install( 'elementor' );
check( 'a second installation at the same time is refused', is_wp_error( $result ) && $result->get_error_data()['status'] === 409 );
WP_Upgrader::release_lock( Plugins::LOCK );

set_transient( Plugins::PROGRESS . 'elementor', array( 'phase' => 'download', 'percent' => 30, 'message' => '', 'time' => time() - Plugins::STALE - 1 ), HOUR_IN_SECONDS );
check( 'an installation without a sign of life counts as failed', Plugins::state()[0]['progress']['phase'] === 'failed' );

$dismissed = static function (): array {
	return array_column( Plugins::state(), 'dismissed', 'slug' );
};
Plugins::dismiss( 'elementor', true );
check( 'hiding one leaves the other', $dismissed() === array( 'elementor' => true, 'woocommerce' => false ) );
Plugins::dismiss( 'woocommerce', true );
Plugins::dismiss( 'elementor', false );
check( 'each can be shown again', $dismissed() === array( 'elementor' => false, 'woocommerce' => true ) );
check( 'an unknown plugin is refused', is_wp_error( Plugins::dismiss( 'akismet', true ) ) && is_wp_error( Plugins::install( 'akismet' ) ) );

wp_set_current_user( 0 );
$result = Plugins::install( 'elementor' );
check( 'installing needs the WordPress permission', is_wp_error( $result ) && $result->get_error_data()['status'] === 403 );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
