<?php

namespace LoyalAxisTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Updates for copies of the theme that did not come from WordPress.org. The Update URI in style.css
 * keeps WordPress from replacing them with the edition of the theme directory. While la24core is
 * active it installs the updates.
 */
final class Updates {

	/** Release manifests, for websites in Persian and in other languages. */
	const MANIFEST_FA = 'https://fa.la24crm.com/info/update_fa_IR.json';

	const MANIFEST = 'https://la24crm.com/info/update.json';

	public static function boot(): void {
		$uri = wp_get_theme( get_template() )->get( 'UpdateURI' );
		if ( $uri ) {
			add_filter( 'update_themes_' . wp_parse_url( $uri, PHP_URL_HOST ), array( __CLASS__, 'check' ), 10, 3 );
		}
	}

	/**
	 * @param array|false $update
	 * @return array|false
	 */
	public static function check( $update, array $data, string $stylesheet ) {
		if ( $stylesheet !== get_template() || apply_filters( 'loyalaxis_core_active', false ) ) {
			return $update;
		}
		$manifest = Theme::site_is_persian() ? self::MANIFEST_FA : self::MANIFEST;
		$answer   = json_decode( wp_remote_retrieve_body( wp_safe_remote_get( $manifest, array( 'timeout' => 10 ) ) ), true );
		$release  = array();
		// By name, because the key of the entry is not the same in every manifest.
		foreach ( (array) ( $answer['update'] ?? array() ) as $entry ) {
			if ( ( $entry['package_type'] ?? '' ) === 'theme' && ( $entry['name_plugin'] ?? '' ) === $stylesheet ) {
				$release = $entry;
			}
		}
		if ( empty( $release['version'] ) || empty( $release['download_url'] ) ) {
			return $update;
		}

		return array(
			'theme'        => $stylesheet,
			'version'      => (string) $release['version'],
			'url'          => esc_url_raw( $release['changelog'] ?? '' ),
			'package'      => ( $release['mirrors'][0] ?? dirname( $manifest ) . '/themes/' ) . basename( $release['download_url'] ),
			'requires'     => (string) ( $release['requires_wp'] ?? '' ),
			'requires_php' => (string) ( $release['requires_php'] ?? '' ),
		);
	}
}
