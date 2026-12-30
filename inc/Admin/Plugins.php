<?php

namespace LoyalAxisTheme\Admin;

use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Elementor and WooCommerce on the theme settings screen: their state, one-click installation from
 * WordPress.org with progress, and the choice of a user to hide a recommendation.
 *
 * The request that installs writes its progress to a transient, which the screen reads with
 * requests of its own.
 */
final class Plugins {

	const FILES = array(
		'elementor'   => 'elementor/elementor.php',
		'woocommerce' => 'woocommerce/woocommerce.php',
	);

	/** User meta: slugs whose recommendation the user hid. */
	const DISMISSED_META = 'loyalaxis_hidden_plugins';

	const PROGRESS = 'loyalaxis_plugin_';

	/** One installation at a time: both rewrite the list of active plugins. */
	const LOCK = 'loyalaxis_plugins';

	/** Seconds without progress after which an installation counts as interrupted. */
	const STALE = 300;

	/** @return array<int,array> State of each plugin, for the screen. */
	public static function state(): array {
		return array_map( array( __CLASS__, 'plugin_state' ), array_keys( self::FILES ) );
	}

	private static function plugin_state( string $slug ): array {
		$file     = self::FILES[ $slug ];
		$status   = self::is_active( $file ) ? 'active' : ( self::is_installed( $file ) ? 'inactive' : 'missing' );
		$progress = self::progress( $slug );

		return array(
			'slug'      => $slug,
			'status'    => $status,
			'allowed'   => self::allowed( $slug, $status ),
			'dismissed' => in_array( $slug, self::dismissed(), true ),
			'progress'  => $progress && $progress['phase'] !== 'done' ? array(
				'phase'   => $progress['phase'],
				'percent' => $progress['percent'],
				'message' => $progress['message'],
			) : null,
		);
	}

	private static function allowed( string $slug, string $status ): bool {
		return ( $status !== 'missing' || current_user_can( 'install_plugins' ) )
			&& current_user_can( 'activate_plugins' )
			&& current_user_can( 'activate_plugin', self::FILES[ $slug ] );
	}

	/** @return string[] */
	private static function dismissed(): array {
		return array_values( array_filter( (array) get_user_meta( get_current_user_id(), self::DISMISSED_META, true ) ) );
	}

	/** @return array|WP_Error */
	public static function dismiss( string $slug, bool $dismissed ) {
		if ( ! isset( self::FILES[ $slug ] ) ) {
			return self::unknown();
		}
		$list = array_diff( self::dismissed(), array( $slug ) );
		if ( $dismissed ) {
			$list[] = $slug;
		}
		update_user_meta( get_current_user_id(), self::DISMISSED_META, array_values( $list ) );

		return self::state();
	}

	/** @return array|WP_Error */
	public static function install( string $slug ) {
		if ( ! isset( self::FILES[ $slug ] ) ) {
			return self::unknown();
		}
		if ( ! self::plugin_state( $slug )['allowed'] ) {
			return new WP_Error( 'loyalaxis_plugin_forbidden', __( 'You do not have permission to install or activate plugins.', 'loyalaxis' ), array( 'status' => 403 ) );
		}
		if ( ! self::lock() ) {
			return new WP_Error( 'loyalaxis_plugin_busy', __( 'Another plugin is being installed. Try again when it has finished.', 'loyalaxis' ), array( 'status' => 409 ) );
		}

		// The installation goes on when the browser or a proxy gives up waiting.
		ignore_user_abort( true );
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 0 );
		}
		$finished = false;
		register_shutdown_function( static function () use ( $slug, &$finished ) {
			if ( ! $finished ) {
				self::write( $slug, 'failed', 0, self::interrupted() );
				\WP_Upgrader::release_lock( self::LOCK );
			}
		} );

		self::write( $slug, 'prepare', 3 );
		self::track( $slug );
		try {
			$result = self::install_and_activate( $slug );
		} catch ( \Throwable $e ) {
			error_log( 'LoyalAxis theme, ' . 'Installing ' . $slug . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			$result = new WP_Error( 'loyalaxis_plugin', __( 'Something went wrong. The error was written to the log.', 'loyalaxis' ) );
		}

		$done    = $result === true && self::is_active( self::FILES[ $slug ] );
		$message = $done ? '' : wp_strip_all_tags( is_wp_error( $result ) ? $result->get_error_message() : self::interrupted() );
		if ( $done ) {
			// Their welcome screens would open instead of the next WordPress page, such as the Elementor editor.
			delete_transient( 'elementor_activation_redirect' );
			delete_transient( '_wc_activation_redirect' );
		}
		self::write( $slug, $done ? 'done' : 'failed', $done ? 100 : 0, $message );
		$finished = true;
		\WP_Upgrader::release_lock( self::LOCK );

		return $done ? self::state() : new WP_Error( 'loyalaxis_plugin_failed', $message, array( 'status' => 500 ) );
	}

	private static function is_installed( string $file ): bool {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		return isset( get_plugins()[ $file ] );
	}

	private static function is_active( string $file ): bool {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		return is_plugin_active( $file );
	}

	/** @return true|WP_Error */
	private static function install_and_activate( string $slug ) {
		$file = self::FILES[ $slug ];
		if ( ! self::is_installed( $file ) ) {
			$installed = self::download( $slug );
			if ( is_wp_error( $installed ) ) {
				return $installed;
			}
		}
		$activated = activate_plugin( $file );

		// WordPress also returns an error when a plugin printed something while it was activated.
		return is_wp_error( $activated ) && ! self::is_active( $file ) ? $activated : true;
	}

	/** @return true|WP_Error */
	private static function download( string $slug ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

		$api = plugins_api( 'plugin_information', array( 'slug' => $slug, 'fields' => array( 'sections' => false ) ) );
		if ( is_wp_error( $api ) ) {
			return $api;
		}
		// Unlike Automatic_Upgrader_Skin it keeps the reason of a failed download or unpacking.
		$skin     = new \WP_Ajax_Upgrader_Skin();
		$upgrader = new \Plugin_Upgrader( $skin );
		// Without the plugin's main file, a folder of that name is what an interrupted installation left.
		$result   = $upgrader->install( $api->download_link, array( 'overwrite_package' => is_dir( WP_PLUGIN_DIR . '/' . $slug ) ) );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		if ( $skin->get_errors()->has_errors() ) {
			return new WP_Error( 'loyalaxis_plugin', __( 'The plugin could not be installed.', 'loyalaxis' ) . ' ' . $skin->get_error_messages() );
		}
		if ( ! $result ) {
			return new WP_Error( 'loyalaxis_plugin', get_filesystem_method() !== 'direct'
				? __( 'WordPress cannot write to the plugins folder on this server. Install the plugin from the Plugins screen of WordPress.', 'loyalaxis' )
				: __( 'The plugin could not be installed.', 'loyalaxis' ) );
		}

		return true;
	}

	private static function lock(): bool {
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		if ( \WP_Upgrader::create_lock( self::LOCK, DAY_IN_SECONDS ) ) {
			return true;
		}
		// Read past the option cache: WordPress writes the lock with a query of its own.
		global $wpdb;
		$since = (int) $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", self::LOCK . '.lock' ) );
		if ( time() - $since < self::STALE ) {
			return false;
		}
		foreach ( array_keys( self::FILES ) as $slug ) {
			if ( ! in_array( self::progress( $slug )['phase'] ?? 'failed', array( 'done', 'failed' ), true ) ) {
				return false;
			}
		}
		// The process that held it was killed.
		\WP_Upgrader::release_lock( self::LOCK );

		return \WP_Upgrader::create_lock( self::LOCK, DAY_IN_SECONDS );
	}

	/** Follows the installation through the hooks WordPress runs on the way. */
	private static function track( string $slug ): void {
		add_filter( 'upgrader_pre_download', static function ( $reply ) use ( $slug ) {
			self::write( $slug, 'download', 8 );
			self::track_download( $slug );

			return $reply;
		} );
		add_filter( 'unzip_file_use_ziparchive', static function ( $use ) use ( $slug ) {
			self::write( $slug, 'unpack', 65 );

			return $use;
		} );
		add_filter( 'upgrader_source_selection', static function ( $source ) use ( $slug ) {
			self::write( $slug, 'install', 80 );

			return $source;
		} );
		add_action( 'activate_plugin', static function ( $file ) use ( $slug ) {
			if ( $file === self::FILES[ $slug ] ) {
				self::write( $slug, 'activate', 92 );
			}
		} );
	}

	/** The download is 8 to 65 percent of the bar. Without cURL or a file size the bar waits at 8. */
	private static function track_download( string $slug ): void {
		$curl = null;
		$last = 0.0;
		add_action( 'http_api_curl', static function ( $handle, $args ) use ( &$curl ) {
			$curl = ! empty( $args['stream'] ) ? $handle : null;
		}, 10, 2 );
		add_action( 'requests-request.progress', static function ( $data, $bytes ) use ( $slug, &$curl, &$last ) {
			if ( ! $curl || microtime( true ) - $last < 0.5 ) {
				return;
			}
			$last = microtime( true );
			$size = (float) curl_getinfo( $curl, CURLINFO_CONTENT_LENGTH_DOWNLOAD );
			self::write( $slug, 'download', $size > 0 ? 8 + (int) round( 57 * min( 1, $bytes / $size ) ) : 8 );
		}, 10, 2 );
	}

	private static function write( string $slug, string $phase, int $percent, string $message = '' ): void {
		set_transient( self::PROGRESS . $slug, array( 'phase' => $phase, 'percent' => $percent, 'message' => $message, 'time' => time() ), HOUR_IN_SECONDS );
	}

	/** Progress of the last hour: phase (prepare, download, unpack, install, activate, done, failed), percent, message. */
	private static function progress( string $slug ): ?array {
		$progress = get_transient( self::PROGRESS . $slug );
		if ( ! is_array( $progress ) ) {
			return null;
		}
		if ( ! in_array( $progress['phase'], array( 'done', 'failed' ), true ) && time() - $progress['time'] > self::STALE ) {
			return array( 'phase' => 'failed', 'percent' => 0, 'message' => self::interrupted() ) + $progress;
		}

		return $progress;
	}

	private static function interrupted(): string {
		return __( 'The installation was interrupted. Try again.', 'loyalaxis' );
	}

	private static function unknown(): WP_Error {
		return new WP_Error( 'loyalaxis_plugin', __( 'Invalid request.', 'loyalaxis' ), array( 'status' => 400 ) );
	}
}
