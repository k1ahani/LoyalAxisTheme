<?php
/**
 * Translates the theme with la24core's i18n translator.
 *
 *   composer translate -- --lang=fa_IR                  strings without a translation, for review
 *   composer translate -- --lang=fa_IR --auto-approve   without the review step
 *   composer translate -- compile --lang=fa_IR          takes over a reviewed CSV file
 *
 * The translator names its files loyalaxis-<locale>.po; WordPress wants <locale>.po in a theme.
 * Work therefore happens in languages/work, and the result is copied back and compiled. Any
 * command and option of la24core/tools/i18n-translator can be given; "translate" is the default.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

$root       = dirname( __DIR__ );
$translator = dirname( $root, 2 ) . '/plugins/la24core/tools/i18n-translator/bin/translate';
$work       = $root . '/languages/work';
$args       = array_slice( $argv, 1 );
if ( ! is_file( $translator ) ) {
	fwrite( STDERR, "This needs a development copy of la24core in wp-content/plugins.\n" );
	exit( 1 );
}
if ( ! $args || $args[0][0] === '-' ) {
	array_unshift( $args, 'translate' );
}

if ( ! is_dir( $work ) ) {
	mkdir( $work );
}
foreach ( glob( $root . '/languages/*.po' ) as $file ) {
	copy( $file, $work . '/loyalaxis-' . basename( $file ) );
}
$command = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( $translator ) . ' ' . implode( ' ', array_map( 'escapeshellarg', $args ) ) . ' --config=' . escapeshellarg( __DIR__ . '/i18n.config.php' );
passthru( $command, $code );
if ( $code !== 0 || in_array( '--dry-run', $args, true ) ) {
	exit( $code );
}

foreach ( glob( $work . '/loyalaxis-*.po' ) as $file ) {
	if ( preg_match( '/loyalaxis-([A-Za-z_]+)\.po$/', $file, $m ) ) {
		copy( $file, $root . '/languages/' . $m[1] . '.po' );
	}
}
// A CSV file waits for review; "compile" needs it together with the .po file next to it.
if ( ! glob( $work . '/*.csv' ) ) {
	array_map( 'unlink', array_filter( glob( $work . '/*' ), 'is_file' ) );
	@rmdir( $work );
}
require __DIR__ . '/make-pot.php';
require __DIR__ . '/make-mo.php';
