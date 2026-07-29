<?php
/**
 * Describes FrankenPHP server.
 *
 * @package HTTP 103
 */

namespace HTTP103\Server;

/**
 * Describes FrankenPHP server.
 */
class FrankenPHP extends ServerAbstract implements ServerInterface {
	public const NAME = 'FrankenPHP';

	/**
	 * Server name getter.
	 */
	public function get_name(): string {
		return self::NAME;
	}

	/**
	 * Server version getter.
	 */
	public function get_version(): string {
		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec
		$franken_version = explode( ' ', (string) exec( 'frankenphp -v' ) );

		if ( array_key_exists( 1, $franken_version ) ) {
			return $franken_version[1];
		}

		return '';
	}

	/**
	 * Is the server version good?
	 */
	public function is_version_good(): ?bool {
		$version = $this->get_version();

		if ( '' === $version ) {
			return null;
		}

		return version_compare( $version, 'v1.2', '>=' );
	}

	/**
	 * Text describing how the plugin will enable HTTP 103 for the specific server.
	 */
	public function enablement_approach_text(): string {
		return esc_html__(
			'FrankenPHP supports direct sending of HTTP 103 header from PHP. When enabled, we will collect and cache the CSS and JavaScript links that should be preloaded, then send 103 Early Hints when the page next loads.',
			'easy-http-103'
		);
	}

	/**
	 * Is PHP SAPI good? (Is it frankenphp?)
	 */
	public function is_good_php_sapi(): bool {
		return php_sapi_name() === 'frankenphp';
	}
}
