<?php
/**
 * Updates from the GitHub releases of the plugin.
 *
 * @link       https://www.joeszalai.org
 * @since      20261209
 *
 * @package    Exopite_Multifilter
 * @subpackage Exopite_Multifilter/includes
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Shows new GitHub releases on the WordPress update screens and installs them.
 *
 * A release needs the tag "<version>" (or "v<version>") and the attached file
 * "exopite-multifilter.zip" that contains the folder "exopite-multifilter/".
 *
 * Pattern: Adapter. Why: maps the GitHub release API to the update data WordPress expects.
 */
class Exopite_Multifilter_GitHub_Updater {

	const CACHE_KEY      = 'exopite_multifilter_github_release';
	const CACHE_TIME     = 2 * DAY_IN_SECONDS; // GitHub is asked at most every 48 hours.
	const CACHE_TIME_ERR = DAY_IN_SECONDS; // No answer, private repo, no release: try again after 24 hours.

	/**
	 * Full path of the main plugin file.
	 *
	 * @var string
	 */
	private $plugin_file;

	/**
	 * Installed version.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * GitHub "owner/repository".
	 *
	 * @var string
	 */
	private $repository;

	/**
	 * File name of the release asset.
	 *
	 * @var string
	 */
	private $asset_name;

	/**
	 * Plain PHP 7.0 code (no constructor promotion): the plugin supports PHP 7.0+.
	 *
	 * @param string $plugin_file Full path of the main plugin file.
	 * @param string $version     Installed version.
	 * @param string $repository  GitHub "owner/repository".
	 * @param string $asset_name  File name of the release asset.
	 */
	public function __construct( $plugin_file, $version, $repository, $asset_name ) {
		$this->plugin_file = (string) $plugin_file;
		$this->version     = (string) $version;
		$this->repository  = (string) $repository;
		$this->asset_name  = (string) $asset_name;
	}

	/**
	 * Registers the WordPress hooks.
	 */
	public function register() {
		add_filter( 'pre_set_site_transient_update_plugins', array( $this, 'check_update' ) );
		add_filter( 'plugins_api', array( $this, 'plugin_information' ), 10, 3 );
		add_filter( 'upgrader_source_selection', array( $this, 'fix_source_folder' ), 10, 4 );
	}

	/**
	 * Adds the newest release to the plugin update list.
	 *
	 * @param mixed $transient Value of the update_plugins transient.
	 * @return mixed
	 */
	public function check_update( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$release = $this->get_release();
		if ( empty( $release ) ) {
			return $transient;
		}

		$item = (object) array(
			'id'          => $this->repository,
			'slug'        => $this->slug(),
			'plugin'      => plugin_basename( $this->plugin_file ),
			'new_version' => $release['version'],
			'url'         => $release['url'],
			'package'     => $release['package'],
		);

		if ( version_compare( $release['version'], $this->version, '>' ) ) {
			$transient->response[ $item->plugin ] = $item;
		} else {
			$transient->no_update[ $item->plugin ] = $item;
		}

		return $transient;
	}

	/**
	 * Data for the "View details" window of the plugin.
	 *
	 * @param false|object|array $result Result so far.
	 * @param string             $action The API action.
	 * @param object             $args   Request arguments.
	 * @return false|object|array
	 */
	public function plugin_information( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || ! isset( $args->slug ) || $this->slug() !== $args->slug ) {
			return $result;
		}

		$release = $this->get_release();
		if ( empty( $release ) ) {
			return $result;
		}

		$plugin = get_file_data(
			$this->plugin_file,
			array(
				'name'     => 'Plugin Name',
				'author'   => 'Author',
				'requires' => 'Requires at least',
			)
		);

		return (object) array(
			'name'          => $plugin['name'],
			'slug'          => $this->slug(),
			'version'       => $release['version'],
			'author'        => esc_html( $plugin['author'] ),
			'homepage'      => $release['url'],
			'requires'      => $plugin['requires'],
			'download_link' => $release['package'],
			'sections'      => array(
				'changelog' => wp_kses_post( nl2br( esc_html( $release['notes'] ) ) ),
			),
		);
	}

	/**
	 * Renames the unpacked folder to the plugin folder, if the zip used another name.
	 *
	 * @param string|WP_Error $source        Unpacked folder.
	 * @param string          $remote_source Parent folder.
	 * @param WP_Upgrader     $upgrader      Upgrader.
	 * @param array           $hook_extra    Extra data, "plugin" is the plugin being updated.
	 * @return string|WP_Error
	 */
	public function fix_source_folder( $source, $remote_source, $upgrader, $hook_extra = array() ) {
		global $wp_filesystem;

		if ( is_wp_error( $source ) || ! isset( $hook_extra['plugin'] ) || plugin_basename( $this->plugin_file ) !== $hook_extra['plugin'] ) {
			return $source;
		}

		$wanted = trailingslashit( $remote_source ) . $this->slug() . '/';
		if ( trailingslashit( $source ) === $wanted || ! $wp_filesystem ) {
			return $source;
		}

		return $wp_filesystem->move( $source, $wanted ) ? $wanted : $source;
	}

	/**
	 * Latest release, cached.
	 *
	 * @return array Keys version, url, package, notes; empty if there is none or GitHub failed.
	 */
	private function get_release(): array {
		$cached = get_site_transient( self::CACHE_KEY );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$response = wp_remote_get(
			'https://api.github.com/repos/' . $this->repository . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array(
					'Accept'     => 'application/vnd.github+json',
					'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . $this->slug(),
				),
			)
		);

		$release = $this->parse_release( json_decode( wp_remote_retrieve_body( $response ), true ) );

		set_site_transient( self::CACHE_KEY, $release, empty( $release ) ? self::CACHE_TIME_ERR : self::CACHE_TIME );

		return $release;
	}

	/**
	 * Takes the needed values from the GitHub API answer.
	 *
	 * @param mixed $data Decoded API answer.
	 * @return array
	 */
	private function parse_release( $data ): array {
		if ( ! is_array( $data ) || empty( $data['tag_name'] ) || ! is_string( $data['tag_name'] ) || empty( $data['assets'] ) || ! is_array( $data['assets'] ) ) {
			return array();
		}

		$version = ltrim( $data['tag_name'], 'vV' );
		if ( ! preg_match( '/^[0-9][0-9.]*$/', $version ) ) {
			return array();
		}

		// Only a file of this repository's releases.
		$download_prefix = 'https://github.com/' . $this->repository . '/releases/download/';
		foreach ( $data['assets'] as $asset ) {
			if ( isset( $asset['name'], $asset['browser_download_url'] ) && $this->asset_name === $asset['name']
				&& is_string( $asset['browser_download_url'] ) && 0 === strpos( $asset['browser_download_url'], $download_prefix ) ) {
				return array(
					'version' => $version,
					'url'     => 'https://github.com/' . $this->repository,
					'package' => $asset['browser_download_url'],
					'notes'   => isset( $data['body'] ) && is_string( $data['body'] ) ? $data['body'] : '',
				);
			}
		}

		return array();
	}

	/**
	 * Plugin folder name.
	 *
	 * @return string
	 */
	private function slug(): string {
		return dirname( plugin_basename( $this->plugin_file ) );
	}
}
