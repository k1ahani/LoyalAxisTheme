<?php
/**
 * Test of the settings that live outside the theme option: site identity, logos and scripts.
 *
 *     php tools/test-settings.php [path to WordPress]
 *
 * Options are kept in memory and not written. Two test images are added to the media library and
 * deleted again.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}
$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['REQUEST_URI'] = '/';
define( 'DISABLE_WP_CRON', true );
require ( $argv[1] ?? dirname( __DIR__, 4 ) ) . '/wp-load.php';

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Settings\Options;
use LoyalAxisTheme\Settings\Schema;
use LoyalAxisTheme\Settings\Scripts;

$failed = 0;
$check  = static function ( string $name, bool $ok ) use ( &$failed ) {
	echo ( $ok ? 'ok    ' : 'FAIL  ' ) . $name . "\n";
	$failed += $ok ? 0 : 1;
};

$memory = array( 'blogname' => 'Test &amp; Co', 'blogdescription' => 'Old line', 'site_icon' => 0, 'loyalaxis_scripts' => array(), 'loyalaxis_options' => array() );
foreach ( array_keys( $memory ) as $name ) {
	add_filter( 'pre_option_' . $name, static function () use ( $name, &$memory ) {
		return $memory[ $name ] === 0 ? '0' : $memory[ $name ];
	}, 1 );
	add_filter( 'pre_update_option_' . $name, static function ( $value, $old ) use ( $name, &$memory ) {
		$memory[ $name ] = $value;

		return $old;
	}, 999, 2 );
}
add_filter( 'alloptions', static function ( $all ) use ( &$memory ) {
	return array_map( 'maybe_serialize', $memory ) + $all;
} );
$fresh = static function () {
	Options::overlay( array() );
};
$allow = true;
add_filter( 'loyalaxis_can_edit_scripts', static function () use ( &$allow ) {
	return $allow;
} );
$fresh();

$check( 'title is decoded for the screen', Options::for_client()['site_title'] === 'Test & Co' );
Options::save( array( 'site_title' => 'Müller & Söhne', 'site_tagline' => 'از طراحی تا تحویل', 'logo' => 'https://example.com/light.png' ) );
$fresh();
$check( 'title and tagline go to WordPress', wp_specialchars_decode( $memory['blogname'] ) === 'Müller & Söhne' && $memory['blogdescription'] === 'از طراحی تا تحویل' );
$check( 'they are not in the theme option', ! array_intersect_key( $memory['loyalaxis_options'], array( 'site_title' => 1, 'site_tagline' => 1 ) ) && $memory['loyalaxis_options']['logo'] === 'https://example.com/light.png' );
Options::reset( array( 'site_title', 'logo' ) );
$fresh();
$check( 'reset leaves the title and clears the logo', Options::get( 'site_title' ) === 'Müller & Söhne' && Options::get( 'logo' ) === '' );

// Logos.
$urls = static function () use ( $fresh ) {
	$fresh();

	return array( Elements::logo_url(), Elements::logo_url( false, true ), Elements::logo_url( true ), Elements::logo_url( true, true ) );
};
$html = static function ( bool $footer = false ) {
	ob_start();
	Elements::logo( $footer );

	return ob_get_clean();
};
Options::save( array( 'logo' => 'https://example.com/l.png' ) );
$check( 'one logo is used in all four places', $urls() === array_fill( 0, 4, 'https://example.com/l.png' ) && substr_count( $html(), '<img' ) === 1 );
Options::save( array( 'logo_dark' => 'https://example.com/d.png' ) );
$check( 'dark logo in header and footer', $urls() === array( 'https://example.com/l.png', 'https://example.com/d.png', 'https://example.com/l.png', 'https://example.com/d.png' ) );
Options::save( array( 'logo_footer' => 'https://example.com/fl.png' ) );
$check( 'a footer logo of its own wins in both modes', array_slice( $urls(), 2 ) === array( 'https://example.com/fl.png', 'https://example.com/fl.png' ) );
Options::save( array( 'logo_footer_dark' => 'https://example.com/fd.png' ) );
$check( 'four separate logos', $urls() === array( 'https://example.com/l.png', 'https://example.com/d.png', 'https://example.com/fl.png', 'https://example.com/fd.png' ) );
$header = $html();
$check( 'both images, the hidden one with low priority', substr_count( $header, '<img' ) === 2 && preg_match( '/la-logo-dark"[^>]+fetchpriority="low"/', $header ) && preg_match( '/la-logo-light"[^>]+fetchpriority="high"/', $header ) );

// Site icon.
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
$made = array();
add_action( 'add_attachment', static function ( $id ) use ( &$made ) {
	$made[] = $id;
} );
register_shutdown_function( static function () use ( &$made ) {
	foreach ( array_unique( $made ) as $id ) {
		wp_delete_attachment( $id, true );
	}
	echo 'removed ' . count( array_unique( $made ) ) . " test images\n";
} );
$canvas = imagecreatetruecolor( 800, 600 );
ob_start();
imagepng( $canvas );
$file = wp_upload_bits( 'la-test-icon.png', null, ob_get_clean() );
$id   = wp_insert_attachment( array( 'post_mime_type' => 'image/png', 'post_title' => 'la-test-icon' ), $file['file'] );
wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );
Options::save( array( 'site_icon' => array( 'id' => $id, 'url' => 'https://evil.example/x.png' ) ) );
$icon = (int) $memory['site_icon'];
$meta = wp_get_attachment_metadata( $icon );
$check( 'the icon is a square copy of 512 pixels', $icon && $icon !== $id && $meta['width'] === 512 && $meta['height'] === 512 );
$check( 'it has the sizes WordPress asks for', isset( $meta['sizes']['site_icon-180'], $meta['sizes']['site_icon-32'] ) );
$fresh();
$check( 'the screen gets the address of the attachment', strpos( Options::get( 'site_icon' )['url'], 'evil' ) === false && Options::get( 'site_icon' )['id'] === $icon );
Options::save( array( 'site_icon' => array( 'id' => $icon ) ) );
$check( 'saving again does not make another copy', (int) $memory['site_icon'] === $icon && count( array_unique( $made ) ) === 2 );
Options::save( array( 'site_icon' => array( 'id' => 0 ) ) );
$check( 'the icon can be removed', (int) $memory['site_icon'] === 0 );

// Scripts.
$row   = static function ( string $code, array $more = array() ) {
	return $more + array( 'name' => 'x', 'on' => true, 'place' => 'head', 'pages' => 'all', 'paths' => '', 'code' => $code );
};
$print = static function ( array $rows, string $place = 'head' ) use ( &$memory ) {
	$memory['loyalaxis_scripts'] = $rows;
	foreach ( array( 'printed', 'placed' ) as $name ) {
		$property = new ReflectionProperty( Scripts::class, $name );
		$property->setAccessible( true );
		$property->setValue( null, array() );
	}
	$method = new ReflectionMethod( Scripts::class, 'output' );
	$method->setAccessible( true );
	ob_start();
	$method->invoke( null, $place );

	return ob_get_clean();
};
$tag = '<script async src="https://www.googletagmanager.com/gtag/js?id=G-TEST12345"></script><script>gtag("config","G-TEST12345")</script>';
Options::save( array( 'js_snippets' => array( $row( $tag . "\n" ), $row( 'let a = "\\\\d";' ) ) ) );
$check( 'code is stored unchanged', $memory['loyalaxis_scripts'][0]['code'] === $tag && $memory['loyalaxis_scripts'][1]['code'] === 'let a = "\\\\d";' );
$check( 'code is not in the theme option', ! isset( $memory['loyalaxis_options']['js_snippets'] ) );
$bad = Options::save( array( 'site_title' => 'Not saved', 'js_snippets' => array( $row( '<script>a()' ) ) ) );
$check( 'an unclosed tag is refused and nothing is saved', is_wp_error( $bad ) && $memory['blogname'] !== 'Not saved' );
$check( 'the same script is printed once', substr_count( $print( array( $row( $tag ), $row( $tag ) ) ), 'gtag/js' ) === 1 );
$check( 'the same inline code is printed once', substr_count( $print( array( $row( 'hello()' ), $row( ' hello( )' ) ) ), '<script>' ) === 1 );
$check( 'a script printed in one place is not repeated in another', ( static function () use ( $print, $row, $tag ) {
	$rows  = array( $row( $tag ), $row( $tag, array( 'place' => 'footer' ) ) );
	$print( $rows );
	$method = new ReflectionMethod( Scripts::class, 'output' );
	$method->setAccessible( true );
	ob_start();
	$method->invoke( null, 'footer' );

	return trim( ob_get_clean() ) === '';
} )() );
wp_enqueue_script( 'la-test', 'https://www.googletagmanager.com/gtag/js?id=G-TEST12345', array(), null );
$check( 'a script a plugin loads is not loaded again', strpos( $print( array( $row( $tag ) ) ), 'gtag/js' ) === false );
wp_dequeue_script( 'la-test' );
$check( 'plain code cannot close its tag', substr_count( $print( array( $row( 'a("</script><b>")' ) ) ), '</script' ) === 1 );
$check( 'a script that is off is not printed', $print( array( $row( 'a()', array( 'on' => false ) ) ) ) === '' );
$_SERVER['REQUEST_URI'] = wp_parse_url( home_url( '/contact/?a=1' ), PHP_URL_PATH ) . '?a=1';
$paths = static function ( string $list ) use ( $print, $row ) {
	return $print( array( $row( 'a()', array( 'pages' => 'paths', 'paths' => $list ) ) ) ) !== '';
};
$check( 'addresses match', $paths( '/contact' ) && $paths( "/x\n/cont*" ) && $paths( home_url( '/contact/' ) ) && ! $paths( '/contact/more' ) && ! $paths( '' ) );
$_GET['elementor-preview'] = '1';
$check( 'nothing runs in the Elementor editor', $print( array( $row( 'a()' ) ) ) === '' );
unset( $_GET['elementor-preview'] );

$allow  = false;
$before = $memory['loyalaxis_scripts'];
Options::save( array( 'js_snippets' => array( $row( 'evil()' ) ) ) );
$fresh();
$sections = array_column( Schema::for_client(), 'id' );
$check( 'without permission the code is neither shown nor changed', $memory['loyalaxis_scripts'] === $before && ! isset( Options::for_client()['js_snippets'] ) && ! in_array( 'scripts', $sections, true ) && in_array( 'site', $sections, true ) );

echo $failed ? "$failed failed\n" : "All passed\n";
exit( $failed ? 1 : 0 );
