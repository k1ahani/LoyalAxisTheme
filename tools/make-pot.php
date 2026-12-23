<?php
/**
 * Collects the translatable strings of the theme into languages/loyalaxis.pot.
 *
 * Usage: php tools/make-pot.php
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

require __DIR__ . '/lib/Po.php';

$root    = dirname( __DIR__ );
$entries = Po::scan( $root, 'loyalaxis' );
preg_match( '/^Version:\s*(.+)$/m', file_get_contents( $root . '/style.css' ), $version );
Po::write( $root . '/languages/loyalaxis.pot', $entries, array(
	'Project-Id-Version' => 'LoyalAxis ' . trim( $version[1] ),
) );
echo count( $entries ) . " strings\n";
