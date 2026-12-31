<?php
/**
 * LoyalAxis theme bootstrap.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

define( 'LOYALAXIS_VERSION', '1.4.1' );
define( 'LOYALAXIS_DIR', get_template_directory() );
define( 'LOYALAXIS_URI', get_template_directory_uri() );

spl_autoload_register(
	static function ( $class ) {
		if ( strpos( $class, 'LoyalAxisTheme\\' ) !== 0 ) {
			return;
		}
		$file = LOYALAXIS_DIR . '/inc/' . str_replace( '\\', '/', substr( $class, 15 ) ) . '.php';
		if ( is_file( $file ) ) {
			require $file;
		}
	}
);

require LOYALAXIS_DIR . '/inc/api.php';

LoyalAxisTheme\Theme::boot();
