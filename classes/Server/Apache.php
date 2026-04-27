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
class Apache extends ServerAbstract implements ServerInterface {
	public const NAME = 'Apache';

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

	/**
	 * Text describing how the plugin will enable HTTP 103 for the specific server.
	 */
	public function enablement_approach_text(): string {
		return sprintf(
			esc_html__(
				"For your server configuration, the way we can enable HTTP 103 Early Hints is by writing the headers to the .htaccess file. When you press the %1\$sEnable%2\$s button, we'll analyze your sites' style and script resources and write the right configuration automatically.",
				'easy-http-103'
			),
			'<strong>',
			'</strong>'
		);
	}
}
