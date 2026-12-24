<?php
/**
 * Builds the theme package and publishes its version.
 *
 *   composer release                       builds the current version
 *   composer release -- version=1.1.0      sets a new version first
 *   composer release -- protect=0          leaves the files in protected-files.txt readable
 *   composer check                         compares the manifests with the built package
 *
 * The package goes to <WordPress>/info/themes/loyalaxis.zip. The version, size and checksum are
 * written to the "loyalaxis-theme" entry of info/update.json and info/update_fa_IR.json, where
 * la24core reads them.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

const THEME_SLUG   = 'loyalaxis';
const MANIFEST_KEY = 'loyalaxis-theme';

// Not part of the package.
const LEFT_OUT = '#^(tools|docs|vendor|node_modules|languages/work|\.git|\.idea)(/|$)|^(website-templates/README\.md|composer\.(json|lock)|\.gitignore)$#';

$root    = dirname( __DIR__ );
$plugin  = dirname( $root, 2 ) . '/plugins/la24core';
$info    = dirname( $root, 3 ) . '/info';
$package = $info . '/themes/' . THEME_SLUG . '.zip';
$args    = array();
foreach ( array_slice( $argv, 1 ) as $arg ) {
	list( $name, $value )       = array_pad( explode( '=', ltrim( $arg, '-' ), 2 ), 2, true );
	$args[ $name ] = $value;
}

function fail( $message ) {
	fwrite( STDERR, $message . "\n" );
	exit( 1 );
}

function run( $command ) {
	passthru( $command, $code );
	if ( $code !== 0 ) {
		fail( 'Failed: ' . $command );
	}
}

function style_header( $css, $name ) {
	return preg_match( '/^' . preg_quote( $name, '/' ) . ':\s*(.+?)\s*$/m', $css, $m ) ? $m[1] : '';
}

function package_version( $package ) {
	$zip = new ZipArchive();
	if ( $zip->open( $package ) !== true ) {
		return '';
	}
	$version = style_header( (string) $zip->getFromName( THEME_SLUG . '/style.css' ), 'Version' );
	$zip->close();

	return $version;
}

/** Files in the package that do not belong there. */
function stray_files( $package ) {
	$zip   = new ZipArchive();
	$stray = array();
	if ( $zip->open( $package ) === true ) {
		for ( $i = 0; $i < $zip->numFiles; $i++ ) {
			$name = $zip->getNameIndex( $i );
			if ( strpos( $name, THEME_SLUG . '/' ) !== 0 || preg_match( LEFT_OUT, substr( $name, strlen( THEME_SLUG ) + 1 ) ) ) {
				$stray[] = $name;
			}
		}
		$zip->close();
	}
	return $stray;
}

/** Same layout as la24core's release tool: two spaces per level. */
function write_manifest( $file, $data ) {
	$json = json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	$json = preg_replace_callback( '/^(?: {4})+/m', static function ( $m ) {
		return str_repeat( ' ', strlen( $m[0] ) / 2 );
	}, $json );
	if ( file_put_contents( $file . '.tmp', $json . "\n" ) === false || ! rename( $file . '.tmp', $file ) ) {
		fail( 'Could not write ' . $file );
	}
}

$manifests = array( $info . '/update.json', $info . '/update_fa_IR.json' );
foreach ( $manifests as $file ) {
	if ( ! is_file( $file ) || ! isset( json_decode( file_get_contents( $file ), true )['update']['la24-core'] ) ) {
		fail( 'Not a release manifest: ' . $file );
	}
}

if ( isset( $args['check'] ) ) {
	$wrong = array();
	$hash  = is_file( $package ) ? hash_file( 'sha256', $package ) : '';
	foreach ( $manifests as $file ) {
		$entry = json_decode( file_get_contents( $file ), true )['update'][ MANIFEST_KEY ] ?? array();
		if ( $hash === '' || ( $entry['version'] ?? '' ) !== package_version( $package ) || ( $entry['checksums']['sha256'] ?? '' ) !== $hash || ( $entry['size'] ?? 0 ) !== filesize( $package ) ) {
			$wrong[] = basename( $file );
		}
	}
	if ( $wrong ) {
		fail( 'Does not match the package: ' . implode( ', ', $wrong ) );
	}
	if ( $stray = stray_files( $package ) ) {
		fail( 'Development files in the package: ' . implode( ', ', $stray ) );
	}
	echo 'Both manifests match loyalaxis.zip, version ' . package_version( $package ) . ".\n";
	exit;
}

$style = file_get_contents( $root . '/style.css' );
if ( ! empty( $args['version'] ) ) {
	$new = (string) $args['version'];
	if ( ! preg_match( '/^\d+\.\d+\.\d+$/', $new ) || version_compare( $new, style_header( $style, 'Version' ), '<' ) ) {
		fail( 'The version must look like 1.2.3 and must not be lower than the current one.' );
	}
	$style = preg_replace( '/^(Version:\s*).+?$/m', '${1}' . $new, $style );
	file_put_contents( $root . '/style.css', $style );
	$functions = file_get_contents( $root . '/functions.php' );
	file_put_contents( $root . '/functions.php', preg_replace( "/(LOYALAXIS_VERSION', ')[^']+/", '${1}' . $new, $functions ) );
}
$version = style_header( $style, 'Version' );
if ( strpos( file_get_contents( $root . '/functions.php' ), "'LOYALAXIS_VERSION', '$version'" ) === false ) {
	fail( 'style.css and functions.php have different versions.' );
}

run( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/make-pot.php' ) );
run( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/make-mo.php' ) );

// The minified copies are made outside the theme folder, so the working copy keeps using the sources.
$work = sys_get_temp_dir() . '/loyalaxis-theme-' . getmypid();
$files = array();
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	$path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) + 1 ) );
	if ( preg_match( LEFT_OUT, $path ) || strpos( $path, '.min.' ) !== false ) {
		continue;
	}
	$target = $work . '/' . $path;
	if ( ! is_dir( dirname( $target ) ) ) {
		mkdir( dirname( $target ), 0777, true );
	}
	copy( $file->getPathname(), $target );
}
run( 'node ' . escapeshellarg( __DIR__ . '/minify.js' ) . ' ' . escapeshellarg( $work . '/assets' ) . ' ' . escapeshellarg( $plugin . '/node_modules' ) );
if ( ( $args['protect'] ?? '' ) !== '0' ) {
	run( escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/protect.php' ) . ' ' . escapeshellarg( $work ) );
}

foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $work, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	$files[] = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $work ) + 1 ) );
}
sort( $files );

if ( ! is_dir( dirname( $package ) ) ) {
	mkdir( dirname( $package ), 0777, true );
}
$zip = new ZipArchive();
if ( $zip->open( $package . '.tmp', ZipArchive::CREATE | ZipArchive::OVERWRITE ) !== true ) {
	fail( 'Could not create ' . $package );
}
foreach ( $files as $path ) {
	$zip->addFile( $work . '/' . $path, THEME_SLUG . '/' . $path );
}
if ( ! $zip->close() || ! rename( $package . '.tmp', $package ) ) {
	fail( 'Could not write ' . $package );
}
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $work, FilesystemIterator::SKIP_DOTS ), RecursiveIteratorIterator::CHILD_FIRST ) as $file ) {
	$file->isDir() ? rmdir( $file->getPathname() ) : unlink( $file->getPathname() );
}
rmdir( $work );

if ( package_version( $package ) !== $version ) {
	fail( 'The package does not contain version ' . $version . '.' );
}
if ( $stray = stray_files( $package ) ) {
	fail( 'Development files in the package: ' . implode( ', ', $stray ) );
}

require_once $plugin . '/tools/release/JalaliDate.php';
$today = ( new DateTime( 'now', new DateTimeZone( 'Asia/Tehran' ) ) )->format( 'Y-m-d' );
$hash  = hash_file( 'sha256', $package );
foreach ( $manifests as $file ) {
	$persian = strpos( basename( $file ), '_fa' ) !== false;
	$data    = json_decode( file_get_contents( $file ), true );
	// After la24-core: tools that want the plugin's version read the first entry.
	$data['update'][ MANIFEST_KEY ] = array(
		'version'          => $version,
		'type'             => 'stable',
		'package_type'     => 'theme',
		'date_release'     => $persian ? La24_Jalali_Date::fromGregorianString( $today ) : $today,
		'description'      => $persian ? 'پوسته سایت لویال اکسیس' : 'LoyalAxis website theme',
		'download_url'     => THEME_SLUG . '.zip',
		'name_plugin'      => THEME_SLUG,
		'changelog'        => $data['update']['la24-core']['changelog'] ?? '',
		'master_name_file' => 'functions',
		'requires_php'     => style_header( $style, 'Requires PHP' ),
		'requires_wp'      => style_header( $style, 'Requires at least' ),
		'size'             => filesize( $package ),
		'checksums'        => array( 'sha256' => $hash ),
		'checksum'         => 'sha256:' . $hash,
	);
	write_manifest( $file, $data );
}

echo "loyalaxis.zip {$version}: " . count( $files ) . ' files, ' . round( filesize( $package ) / 1024 ) . " KB\n";
