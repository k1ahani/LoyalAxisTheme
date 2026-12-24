<?php
/**
 * Checks the contrast of every built-in palette (WCAG AA).
 *
 *   php tools/check-palettes.php
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
function __( $text ) {
	return $text;
}
require dirname( __DIR__ ) . '/inc/Settings/Palettes.php';

use LoyalAxisTheme\Settings\Palettes;

$failed = 0;
$pairs  = array();
foreach ( array( 'bg', 'surface', 'card' ) as $ground ) {
	$pairs[] = array( 'text', $ground, 7 );
	$pairs[] = array( 'muted', $ground, 4.5 );
	$pairs[] = array( 'link', $ground, 4.5 );
	$pairs[] = array( 'primary', $ground, 4.5 );
	$pairs[] = array( 'error', $ground, 4.5 );
	$pairs[] = array( 'success', $ground, 4.5 );
	$pairs[] = array( 'warning', $ground, 4.5 );
}
$list = include dirname( __DIR__ ) . '/inc/Settings/palette-colors.php';
foreach ( $list as $id => $palette ) {
	foreach ( array( 'light', 'dark' ) as $scheme ) {
		$colors = $palette[ $scheme ];
		foreach ( $pairs as list( $front, $back, $least ) ) {
			$ratio = Palettes::contrast( $colors[ $front ], $colors[ $back ] );
			if ( $ratio < $least ) {
				$failed++;
				printf( "%s %s: %s on %s is %.2f, needs %s\n", $id, $scheme, $front, $back, $ratio, $least );
			}
		}
		foreach ( Palettes::TOKENS as $token => $info ) {
			$ratio = $info[1] ? Palettes::contrast( $colors[ $token ], Palettes::ink( $colors[ $token ] ) ) : 21;
			if ( $ratio < 4.5 ) {
				$failed++;
				printf( "%s %s: text on %s is %.2f\n", $id, $scheme, $token, $ratio );
			}
		}
	}
}
echo $failed ? "$failed problems.\n" : count( $list ) . " palettes pass.\n";
exit( $failed ? 1 : 0 );
