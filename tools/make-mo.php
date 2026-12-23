<?php
/**
 * Brings every languages/*.po file up to date with the .pot and compiles it.
 *
 * Usage: php tools/make-mo.php
 * Lists the strings that have no translation yet.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

require_once __DIR__ . '/lib/Po.php';

$dir     = dirname( __DIR__ ) . '/languages';
$strings = Po::read( $dir . '/loyalaxis.pot' );
$plurals = array( 'fa_IR' => 'nplurals=1; plural=0;' );

foreach ( glob( $dir . '/*.po' ) as $file ) {
	$locale  = basename( $file, '.po' );
	$headers = array(
		'Project-Id-Version' => 'LoyalAxis',
		'Language'           => $locale,
		'Plural-Forms'       => isset( $plurals[ $locale ] ) ? $plurals[ $locale ] : 'nplurals=2; plural=(n != 1);',
	);
	$old     = Po::read( $file );
	$entries = $strings;
	$missing = array();
	foreach ( $entries as $key => $entry ) {
		$entries[ $key ]['str'] = isset( $old[ $key ] ) ? $old[ $key ]['str'] : array( '' );
		if ( ( $entries[ $key ]['str'][0] ?? '' ) === '' ) {
			$missing[] = $entry['id'];
		}
	}
	Po::write( $file, $entries, $headers );
	Po::compile( $dir . '/' . $locale . '.mo', $entries, $headers );
	echo $locale . ': ' . ( count( $entries ) - count( $missing ) ) . ' of ' . count( $entries ) . " translated\n";
	foreach ( $missing as $id ) {
		echo "  missing: $id\n";
	}
}
