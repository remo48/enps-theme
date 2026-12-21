<?php
/**
 * Theme updates from GitHub releases.
 *
 * style.css declares "Update URI: https://github.com/remo48/enps-theme", so
 * WordPress does not ask wordpress.org about this theme and instead runs the
 * update_themes_github.com filter below. It reads the latest release of the
 * repository; when its version is newer than the installed one, the update
 * shows up in Tableau de bord › Mises à jour like any other theme update.
 *
 * Releases are built by .github/workflows/release.yml and carry the theme as
 * the asset "enps.zip" (top-level folder "enps/").
 */

defined( 'ABSPATH' ) || exit;

const ENPS_UPDATE_REPO      = 'remo48/enps-theme';
const ENPS_UPDATE_ASSET     = 'enps.zip';
const ENPS_UPDATE_TRANSIENT = 'enps_theme_update';

/**
 * Latest release as an update offer, or null if none could be read.
 *
 * @return array<string, string>|null
 */
function enps_latest_release(): ?array {
	$cached = get_site_transient( ENPS_UPDATE_TRANSIENT );
	if ( is_array( $cached ) ) {
		return $cached ? $cached : null;
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . ENPS_UPDATE_REPO . '/releases/latest',
		array(
			'timeout' => 10,
			'headers' => array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'enps-theme-updater',
			),
		)
	);

	$release = null;
	if ( 200 === wp_remote_retrieve_response_code( $response ) ) {
		$data    = json_decode( wp_remote_retrieve_body( $response ), true );
		$version = ltrim( (string) ( $data['tag_name'] ?? '' ), 'v' );
		$prefix  = 'https://github.com/' . ENPS_UPDATE_REPO . '/releases/download/';
		foreach ( (array) ( $data['assets'] ?? array() ) as $asset ) {
			$url = (string) ( $asset['browser_download_url'] ?? '' );
			if ( ENPS_UPDATE_ASSET === ( $asset['name'] ?? '' ) && 0 === strpos( $url, $prefix ) ) {
				$release = array(
					'version' => $version,
					'package' => $url,
					'url'     => (string) ( $data['html_url'] ?? 'https://github.com/' . ENPS_UPDATE_REPO ),
				);
				break;
			}
		}
		if ( ! $release || ! preg_match( '/^\d+\.\d+\.\d+$/', $version ) ) {
			$release = null;
		}
	}

	// Cache misses for an hour, hits for six (GitHub allows 60 anonymous requests per hour).
	set_site_transient( ENPS_UPDATE_TRANSIENT, $release ? $release : array(), $release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $release;
}

add_filter(
	'update_themes_github.com',
	static function ( $update, array $theme_data, string $stylesheet ) {
		if ( 'enps' !== $stylesheet ) {
			return $update;
		}
		$release = enps_latest_release();
		if ( ! $release ) {
			return $update;
		}
		return array(
			'theme'   => $stylesheet,
			'version' => $release['version'],
			'url'     => $release['url'],
			'package' => $release['package'],
		);
	},
	10,
	3
);

// "Vérifier à nouveau" on the updates screen also re-reads the release.
add_action(
	'load-update-core.php',
	static function (): void {
		if ( isset( $_GET['force-check'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			delete_site_transient( ENPS_UPDATE_TRANSIENT );
		}
	}
);

// After an update the installed version changed: forget the cached offer.
add_action(
	'upgrader_process_complete',
	static function (): void {
		delete_site_transient( ENPS_UPDATE_TRANSIENT );
	}
);
