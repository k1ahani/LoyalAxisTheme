<?php
/**
 * Encodes the files listed in protected-files.txt, with the encoder la24core's build uses:
 * ionCube when it is installed, else ERP_SYSTEM_ENCODER.
 *
 *   php tools/protect.php <copy of the theme>
 *
 * release.php runs it on its temporary copy. It refuses to touch the theme folder itself,
 * because encoding replaces the source.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

$root   = str_replace( '\\', '/', (string) realpath( dirname( __DIR__ ) ) );
$target = str_replace( '\\', '/', (string) realpath( $argv[1] ?? '' ) );
$plugin = dirname( $root, 2 ) . '/plugins/la24core';
if ( empty( $argv[1] ) || $target === '' || strcasecmp( $target, $root ) === 0 || stripos( $target, $root . '/' ) === 0 ) {
	fwrite( STDERR, "Give the path of a copy of the theme, outside the theme folder.\n" );
	exit( 1 );
}

require $plugin . '/includes/Runtime/Decoder.php';
require $plugin . '/tools/build/encoder.php';

$encoder = findEncoder();
$files   = array_filter( array_map( 'trim', file( __DIR__ . '/protected-files.txt' ) ), static function ( $line ) {
	return $line !== '' && $line[0] !== '#';
} );
foreach ( $files as $file ) {
	$path = $target . '/' . $file;
	if ( ! is_file( $path ) ) {
		fwrite( STDERR, "Listed in protected-files.txt but missing: $file\n" );
		exit( 1 );
	}
	if ( ! ( $encoder !== null ? encryptWithIoncube( $encoder, $path ) : ERP_SYSTEM_ENCODER::encode( $path ) ) ) {
		fwrite( STDERR, "Could not encode $file\n" );
		exit( 1 );
	}
}
echo count( $files ) . ' files encoded with ' . ( $encoder !== null ? 'ionCube' : 'the la24core encoder' ) . ".\n";
