<?php
/**
 * GitHub access token for the updates from private repositories.
 *
 * @link       https://www.joeszalai.org
 * @since      20261210
 *
 * @package    Exopite_Multifilter
 * @subpackage Exopite_Multifilter/includes
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * One token for all Exopite plugins: from wp-config.php (EXOPITE_GITHUB_TOKEN) or from the page
 * "Settings > Exopite Updates" (stored encrypted). Every Exopite plugin brings a copy of this class
 * under its own name; the page is added only once, by the first plugin that loads.
 *
 * Pattern: Shared registry (global "exopite_github_updaters"). Why: plugins with their own class
 * copies have to find each other for one common settings page.
 */
class Exopite_Multifilter_GitHub_Token {

	const OPTION   = 'exopite_github_token';
	const CONSTANT = 'EXOPITE_GITHUB_TOKEN';
	const PAGE     = 'exopite-github-updates';
	const NONCE    = 'exopite_github_token_save';
	const CIPHER   = 'aes-256-gcm';
	const PREFIX   = 'v1:';

	/**
	 * Adds an updater to the list of the settings page and registers the page (once for all plugins).
	 *
	 * @param object $updater Updater with get_label(), get_repository(), get_status(), clear_cache().
	 */
	public static function register( $updater ) {
		$GLOBALS['exopite_github_updaters'][ $updater->get_repository() ] = $updater;

		if ( empty( $GLOBALS['exopite_github_token_page'] ) ) {
			$GLOBALS['exopite_github_token_page'] = __CLASS__;
			add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		}
	}

	/**
	 * The token, or an empty string.
	 *
	 * @return string
	 */
	public static function get() {
		if ( defined( self::CONSTANT ) && is_string( constant( self::CONSTANT ) ) && '' !== constant( self::CONSTANT ) ) {
			return constant( self::CONSTANT );
		}

		return self::decrypt( (string) get_option( self::OPTION, '' ) );
	}

	/**
	 * Adds "Settings > Exopite Updates".
	 */
	public static function add_page() {
		$hook = add_options_page(
			__( 'Exopite Updates', 'exopite-multifilter' ),
			__( 'Exopite Updates', 'exopite-multifilter' ),
			'manage_options',
			self::PAGE,
			array( __CLASS__, 'render_page' )
		);

		if ( $hook ) {
			add_action( 'load-' . $hook, array( __CLASS__, 'save' ) );
		}
	}

	/**
	 * Saves or deletes the token (POST of the settings page).
	 */
	public static function save() {
		if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] || ! isset( $_POST['exopite_github_token_submit'] ) ) {
			return;
		}

		check_admin_referer( self::NONCE );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to manage options for this site.', 'exopite-multifilter' ), '', array( 'response' => 403 ) );
		}

		$message = 'unchanged';
		if ( ! empty( $_POST['exopite_github_token_delete'] ) ) {
			delete_option( self::OPTION );
			$message = 'deleted';
		} else {
			$token = isset( $_POST['exopite_github_token'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['exopite_github_token'] ) ) ) : '';
			if ( '' !== $token ) {
				if ( ! preg_match( '/^[A-Za-z0-9_]{20,255}$/', $token ) ) {
					$message = 'invalid';
				} else {
					$encrypted = self::encrypt( $token );
					if ( '' === $encrypted ) {
						$message = 'no_openssl';
					} else {
						update_option( self::OPTION, $encrypted, false );
						$message = 'saved';
					}
				}
			}
		}

		// A new token: ask GitHub again at the next update check.
		if ( in_array( $message, array( 'saved', 'deleted' ), true ) ) {
			foreach ( self::updaters() as $updater ) {
				$updater->clear_cache();
			}
			delete_site_transient( 'update_plugins' );
		}

		wp_safe_redirect( add_query_arg( 'exopite-github-token', $message, admin_url( 'options-general.php?page=' . self::PAGE ) ) );
		exit;
	}

	/**
	 * The settings page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$messages = array(
			'saved'      => array( 'success', __( 'The token was saved. The plugins ask GitHub again at the next update check.', 'exopite-multifilter' ) ),
			'deleted'    => array( 'success', __( 'The token was deleted.', 'exopite-multifilter' ) ),
			'unchanged'  => array( 'info', __( 'Nothing changed.', 'exopite-multifilter' ) ),
			'invalid'    => array( 'error', __( 'This is not a GitHub token (letters, digits and "_" only). Nothing was saved.', 'exopite-multifilter' ) ),
			'no_openssl' => array( 'error', __( 'The PHP extension OpenSSL is missing, the token can not be stored encrypted. Use the constant in wp-config.php instead.', 'exopite-multifilter' ) ),
		);
		// Only selects one of the fixed messages above.
		$message = isset( $_GET['exopite-github-token'] ) ? sanitize_key( wp_unslash( $_GET['exopite-github-token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$from_constant = defined( self::CONSTANT ) && is_string( constant( self::CONSTANT ) ) && '' !== constant( self::CONSTANT );
		$has_option    = '' !== self::decrypt( (string) get_option( self::OPTION, '' ) );

		echo '<div class="wrap"><h1>' . esc_html__( 'Exopite Updates', 'exopite-multifilter' ) . '</h1>';

		if ( isset( $messages[ $message ] ) ) {
			echo '<div class="notice notice-' . esc_attr( $messages[ $message ][0] ) . ' is-dismissible"><p>' . esc_html( $messages[ $message ][1] ) . '</p></div>';
		}

		echo '<p>' . esc_html__( 'The Exopite plugins update from the releases of their GitHub repositories. Public repositories need nothing. For private repositories enter a GitHub token (fine-grained, "Contents: Read-only", only the repositories of the plugins). One token is used for all Exopite plugins and is only sent to api.github.com.', 'exopite-multifilter' ) . '</p>';

		echo '<form method="post" action="">';
		wp_nonce_field( self::NONCE );
		echo '<table class="form-table" role="presentation"><tr><th scope="row"><label for="exopite_github_token">' . esc_html__( 'GitHub token', 'exopite-multifilter' ) . '</label></th><td>';

		if ( $from_constant ) {
			echo '<p>' . esc_html__( 'Set in wp-config.php (EXOPITE_GITHUB_TOKEN), it is used instead of a token saved here.', 'exopite-multifilter' ) . '</p>';
		}

		echo '<input type="password" class="regular-text" id="exopite_github_token" name="exopite_github_token" value="" autocomplete="off" placeholder="' . esc_attr( $has_option ? __( 'saved (enter a new one to replace it)', 'exopite-multifilter' ) : 'github_pat_...' ) . '">';

		if ( $has_option ) {
			echo '<p><label><input type="checkbox" name="exopite_github_token_delete" value="1"> ' . esc_html__( 'Delete the saved token', 'exopite-multifilter' ) . '</label></p>';
		}

		echo '<p class="description">' . esc_html__( 'Stored encrypted, never shown again. Alternative in wp-config.php:', 'exopite-multifilter' ) . ' <code>define( \'EXOPITE_GITHUB_TOKEN\', \'...\' );</code></p>';
		echo '</td></tr></table>';
		submit_button( __( 'Save', 'exopite-multifilter' ), 'primary', 'exopite_github_token_submit' );
		echo '</form>';

		echo '<h2>' . esc_html__( 'Plugins', 'exopite-multifilter' ) . '</h2>';
		echo '<table class="widefat striped"><thead><tr><th>' . esc_html__( 'Plugin', 'exopite-multifilter' ) . '</th><th>' . esc_html__( 'Repository', 'exopite-multifilter' ) . '</th><th>' . esc_html__( 'Last check', 'exopite-multifilter' ) . '</th></tr></thead><tbody>';
		foreach ( self::updaters() as $updater ) {
			$status = $updater->get_status();
			echo '<tr><td>' . esc_html( $updater->get_label() ) . '</td><td><code>' . esc_html( $updater->get_repository() ) . '</code></td><td>' . esc_html( self::status_text( $status ) ) . '</td></tr>';
		}
		echo '</tbody></table></div>';
	}

	/**
	 * Text for a check result.
	 *
	 * @param array $status Keys code and time (empty: not checked yet).
	 * @return string
	 */
	private static function status_text( $status ) {
		if ( empty( $status['code'] ) ) {
			return __( 'not checked yet', 'exopite-multifilter' );
		}

		$texts = array(
			'ok'         => __( 'OK', 'exopite-multifilter' ),
			'no_release' => __( 'no release with the zip file yet', 'exopite-multifilter' ),
			'not_found'  => __( 'not found: private repository without token, or no release yet', 'exopite-multifilter' ),
			'bad_token'  => __( 'the token is wrong or expired', 'exopite-multifilter' ),
			'forbidden'  => __( 'no access (token without this repository, or GitHub limit reached)', 'exopite-multifilter' ),
			'no_answer'  => __( 'GitHub did not answer', 'exopite-multifilter' ),
		);
		$text  = isset( $texts[ $status['code'] ] ) ? $texts[ $status['code'] ] : $status['code'];

		return $text . ' (' . get_date_from_gmt( gmdate( 'Y-m-d H:i:s', (int) $status['time'] ), get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) . ')';
	}

	/**
	 * Registered updaters of all Exopite plugins.
	 *
	 * @return array
	 */
	private static function updaters() {
		return ( isset( $GLOBALS['exopite_github_updaters'] ) && is_array( $GLOBALS['exopite_github_updaters'] ) ) ? $GLOBALS['exopite_github_updaters'] : array();
	}

	/**
	 * Encryption key from the WordPress salts of this site.
	 *
	 * @return string 32 bytes.
	 */
	private static function key() {
		return hash( 'sha256', wp_salt( 'auth' ) . '|' . self::OPTION, true );
	}

	/**
	 * Encrypts the token (AES-256-GCM).
	 *
	 * @param string $token Token.
	 * @return string Stored value, or an empty string without OpenSSL.
	 */
	private static function encrypt( $token ) {
		if ( ! function_exists( 'openssl_encrypt' ) ) {
			return '';
		}

		$iv     = random_bytes( 12 );
		$tag    = '';
		$cipher = openssl_encrypt( $token, self::CIPHER, self::key(), OPENSSL_RAW_DATA, $iv, $tag );

		return ( false === $cipher ) ? '' : self::PREFIX . base64_encode( $iv . $tag . $cipher ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- binary data in an option.
	}

	/**
	 * Decrypts a stored token.
	 *
	 * @param string $stored Stored value.
	 * @return string Token, or an empty string (nothing stored, other salts, damaged).
	 */
	private static function decrypt( $stored ) {
		if ( 0 !== strpos( $stored, self::PREFIX ) || ! function_exists( 'openssl_decrypt' ) ) {
			return '';
		}

		$raw = base64_decode( substr( $stored, strlen( self::PREFIX ) ), true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- binary data in an option.
		if ( false === $raw || strlen( $raw ) < 29 ) {
			return '';
		}

		$token = openssl_decrypt( substr( $raw, 28 ), self::CIPHER, self::key(), OPENSSL_RAW_DATA, substr( $raw, 0, 12 ), substr( $raw, 12, 16 ) );

		return ( false === $token ) ? '' : $token;
	}
}
