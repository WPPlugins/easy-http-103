<?php
/**
 * Describes Apache server.
 *
 * @package HTTP 103
 */

namespace HTTP103\Server;

/**
 * Describes Apache server.
 */
class Apache implements ServerInterface {
	public const NAME = 'Apache';

	/**
	 * Contains server string passed to this class in constructor.
	 *
	 * @var string
	 */
	private string $server;

	/**
	 * Contains HTTP protocol passed to this class in constructor.
	 *
	 * @var string
	 */
	private string $protocol;

	/**
	 * Constructor.
	 *
	 * @param string $server $_SERVER['SERVER_SOFTWARE'] contents.
	 * @param string $protocol $_SERVER['SERVER_PROTOCOL'] contents.
	 */
	public function __construct( string $server = '', string $protocol = '' ) {
		$this->server   = $server;
		$this->protocol = $protocol;
	}

	/**
	 * It's Apache.
	 */
	public function get_name(): string {
		return self::NAME;
	}

	/**
	 * Apache version, if it's available.
	 */
	public function get_version(): string {
		$version_exploded = explode( '/', $this->server );
		if ( array_key_exists( 1, $version_exploded ) ) {
			return $version_exploded[1];
		}

		// On many productions servers, the Apache version is not exposed in $_SERVER. Try to get it from the command
		// line if shell_exec is available.
		if ( ! $this->is_shell_exec_available() ) {
			return '';
		}

		$commands = array(
			'apache2ctl -v',
			'apachectl -v',
			'httpd -v',
			'apache2 -v',
		);

		foreach ( $commands as $cmd ) {
			// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_shell_exec
			$output = shell_exec( $cmd . ' 2>&1' );
			if ( ! is_string( $output ) || '' === $output ) {
				continue;
			}

			// Look for lines like: "Server version: Apache/2.4.58 (Ubuntu)".
			if ( preg_match( '/Apache\/(\d+\.\d+\.\d+)/', $output, $m ) ) {
				return $m[1];
			}
			// Some builds report fewer components, e.g. Apache/2.4.
			if ( preg_match( '/Apache\/(\d+\.\d+)/', $output, $m ) ) {
				return $m[1];
			}
		}

		return '';
	}

	/**
	 * HTTP protocol.
	 */
	public function get_protocol(): string {
		return $this->protocol;
	}

	/**
	 * PHP SAPI.
	 */
	public function get_php_sapi(): string {
		return php_sapi_name();
	}

	/**
	 * Is the Apache version good? (On production environments, this is often unavailable, so in that case return null.)
	 */
	public function is_version_good(): ?bool {
		$version = $this->get_version();

		if ( '' === $version ) {
			return null;
		}

		return version_compare( $version, '2.4.57', '>' );
	}

	/**
	 * Is everything ready?
	 */
	public function is_ready(): bool {
		return $this->is_good_protocol()
			&& ( $this->is_version_good() !== false )
			&& $this->is_good_php_sapi();
	}

	/**
	 * Is PHP SAPI good? (Is it FPM?)
	 */
	public function is_good_php_sapi(): bool {
		return php_sapi_name() === 'fpm-fcgi';
	}

	/**
	 * Is HTTP protocol good?
	 */
	public function is_good_protocol(): bool {
		return $this->get_protocol() === 'HTTP/2.0';
	}

	/**
	 * Is shell_exec available?
	 *
	 * @return bool
	 */
	private function is_shell_exec_available(): bool {
		if ( ! function_exists( 'shell_exec' ) ) {
			return false;
		}

		$disabled = ini_get( 'disable_functions' );
		if ( $disabled ) {
			$disabled = explode( ',', $disabled );
			$disabled = array_map( 'trim', $disabled );
			return ! in_array( 'shell_exec', $disabled, true );
		}

		return true;
	}
}
