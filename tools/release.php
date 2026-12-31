<?php
/**
 * Builds the theme package and publishes its version.
 *
 *   composer release                       builds the current version
 *   composer release -- version=1.1.0      sets a new version first
 *   composer release -- protect=1          encodes the files in protected-files.txt
 *   composer release -- build=0            keeps the settings application as it was built last
 *   composer wporg                         builds the package for the WordPress.org theme directory
 *   composer check                         compares the manifests with the built package
 *
 * The package goes to <WordPress>/info/themes/loyalaxis.zip. The version, size and checksum are
 * written to the "loyalaxis-theme" entry of info/update.json and info/update_fa_IR.json, where
 * la24core reads them.
 *
 * The package for WordPress.org goes to build/loyalaxis.zip and changes no manifest. It leaves out the
 * features that the directory's rules reserve for plugins; see docs/standards-and-release.md.
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

const THEME_SLUG   = 'loyalaxis';
const MANIFEST_KEY = 'loyalaxis-theme';

// Not part of the package. A name with a dot in front never is.
const LEFT_OUT = '#^(tools|docs|vendor|build|node_modules)(/|$)|^languages/.*\.(bak|csv|json|pending\.po)$|(^|/)\.|^(website-templates/README\.md|README\.md|composer\.(json|lock)|x)$#';

// The settings application's source is needed only where the package is the one place to find it.
const LEFT_OUT_FULL = '#^(src(/|$)|package(-lock)?\.json$|webpack\.config\.js$)#';

// Plugin features by the rules of the WordPress.org directory, and what only LoyalAxis ERP uses.
const LEFT_OUT_WPORG = '#^(CHANGELOG\.md$|child-theme(/|$)|la24(woopanel)?-page\.php$|assets/img/pay(/|$)|inc/(Pwa|SeoData|Updates)\.php$|inc/Settings/Scripts\.php$|inc/Templates/ProductImport\.php$|inc/Woo/Installments(Product)?\.php$|src/settings/(Promo|Snippets)\.js$)#';

$root    = dirname( __DIR__ );
$plugin  = dirname( $root, 2 ) . '/plugins/la24core';
$info    = dirname( $root, 3 ) . '/info';
$package = $info . '/themes/' . THEME_SLUG . '.zip';
$args    = array();
foreach ( array_slice( $argv, 1 ) as $arg ) {
	list( $name, $value )       = array_pad( explode( '=', ltrim( $arg, '-' ), 2 ), 2, true );
	$args[ $name ] = $value;
}
$wporg = isset( $args['wporg'] );
if ( $wporg ) {
	$package = $root . '/build/' . THEME_SLUG . '.zip';
}

function fail( $message ) {
	fwrite( STDERR, $message . "\n" );
	exit( 1 );
}

/** Texts of the settings application, as arguments of t(). */
function app_texts( $files ) {
	preg_match_all( "/\bt\(\s*'((?:[^'\\\\]|\\\\.)*)'/", implode( "\n", array_map( 'file_get_contents', $files ) ), $m );

	return array_map( 'stripslashes', $m[1] );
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

$manifests = $wporg ? array() : array( $info . '/update.json', $info . '/update_fa_IR.json' );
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
if ( preg_match( '/^Stable tag:\s*(\S+)/m', file_get_contents( $root . '/readme.txt' ), $m ) && $m[1] !== $version ) {
	file_put_contents( $root . '/readme.txt', preg_replace( '/^(Stable tag:\s*)\S+/m', '${1}' . $version, file_get_contents( $root . '/readme.txt' ) ) );
}

if ( ( $args['build'] ?? '' ) !== '0' ) {
	chdir( $root );
	run( 'composer run-script build' );
}
if ( ! is_file( $root . '/assets/settings/settings.min.js' ) ) {
	fail( 'The settings application is not built. Run `composer build`.' );
}

// Without --keep-review, "compile" would take over translations nobody has reviewed yet.
$translator = escapeshellarg( PHP_BINARY ) . ' ' . escapeshellarg( __DIR__ . '/i18n-translator/bin/translate' );
run( $translator . ' po' );
run( $translator . ' compile --keep-review' );

// The minified copies are made outside the theme folder, so the working copy keeps using the sources.
$work = sys_get_temp_dir() . '/loyalaxis-theme-' . getmypid();
$files = array();
if ( is_dir( $work ) ) {
	fail( 'Left over from a build that stopped: ' . $work );
}
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $root, FilesystemIterator::SKIP_DOTS ) ) as $file ) {
	$path = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) + 1 ) );
	if ( preg_match( LEFT_OUT, $path ) || preg_match( $wporg ? LEFT_OUT_WPORG : LEFT_OUT_FULL, $path ) || preg_match( '#^assets/(css|js)/.*\.min\.#', $path ) ) {
		continue;
	}
	$target = $work . '/' . $path;
	if ( ! is_dir( dirname( $target ) ) ) {
		mkdir( dirname( $target ), 0777, true );
	}
	copy( $file->getPathname(), $target );
	// The directory accepts one style of line endings per file.
	if ( $wporg && preg_match( '/\.(php|css|js|json|txt|md|po|pot)$/', $path ) ) {
		file_put_contents( $target, str_replace( "\r\n", "\n", file_get_contents( $target ) ) );
	}
}
if ( $wporg ) {
	$edition = file_get_contents( $work . '/inc/Edition.php' );
	file_put_contents( $work . '/inc/Edition.php', str_replace( "NAME = 'full'", "NAME = 'wporg'", $edition, $changed ) );
	if ( $changed !== 1 ) {
		fail( 'inc/Edition.php does not name the edition.' );
	}
	// The settings application without the parts of the full edition and without their texts.
	$app  = glob( $root . '/src/settings/*.js' );
	$kept = glob( $work . '/src/settings/*.js' );
	$only = array_diff( app_texts( array_filter( $app, static function ( $file ) use ( $work ) {
		return ! is_file( $work . '/src/settings/' . basename( $file ) );
	} ) ), app_texts( $kept ) );
	foreach ( glob( $work . '/src/settings/locales/*.json' ) as $file ) {
		file_put_contents( $file, json_encode( array_diff_key( json_decode( file_get_contents( $file ), true ), array_flip( $only ) ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "\n" );
	}
	foreach ( array( 'development', 'production' ) as $mode ) {
		run( 'node ' . escapeshellarg( $root . '/node_modules/webpack/bin/webpack.js' ) . ' --config ' . escapeshellarg( $root . '/webpack.config.js' ) . ' --mode ' . $mode . ' --stats errors-only --env source=' . escapeshellarg( $work . '/src/settings' ) . ' --output-path ' . escapeshellarg( $work . '/assets/settings' ) );
	}
	// A plain picture of a website, 1200 x 900. The directory refuses artwork.
	copy( __DIR__ . '/wporg/screenshot.png', $work . '/screenshot.png' );
	// Only for copies that come from elsewhere.
	file_put_contents( $work . '/style.css', preg_replace( '/^Update URI:.*\n/m', '', file_get_contents( $work . '/style.css' ) ) );
}
run( 'node ' . escapeshellarg( __DIR__ . '/minify.js' ) . ' ' . escapeshellarg( $work . '/assets' ) . ' ' . escapeshellarg( $root . '/node_modules' ) );
if ( ! $wporg && ( $args['protect'] ?? '' ) === '1' ) {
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
if ( ! $zip->close() ) {
	fail( 'Could not create ' . $package );
}
// Windows refuses to rename over a file that another program has open, such as a browser after an upload.
if ( ! @rename( $package . '.tmp', $package ) ) {
	if ( ! copy( $package . '.tmp', $package ) ) {
		fail( 'Could not write ' . $package );
	}
	unlink( $package . '.tmp' );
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

if ( $manifests ) {
	require_once $plugin . '/tools/release/JalaliDate.php';
}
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

echo ( $wporg ? 'build/' : '' ) . "loyalaxis.zip {$version}: " . count( $files ) . ' files, ' . round( filesize( $package ) / 1024 ) . " KB\n";
