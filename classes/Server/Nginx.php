<?php
/**
 * Describes nginx server.
 *
 * @package HTTP 103
 */

namespace HTTP103\Server;

/**
 * Describes nginx server.
 */
class Nginx extends ServerAbstract implements ServerInterface {
	public const NAME = 'nginx';

	/**
	 * It's nginx.
	 */
	public function get_name(): string {
		return self::NAME;
	}

	/**
	 * Gets the nginx version.
	 */
	public function get_version(): string {
		$version_exploded = explode( '/', $this->server );
		if ( array_key_exists( 1, $version_exploded ) ) {
			return $version_exploded[1];
		}
		return '';
	}

	/**
	 * Nginx version is good if it's 1.29.0 or higher - that's when they introduced HTTP 103 support.
	 */
	public function is_version_good(): ?bool {
		$version = $this->get_version();

		if ( '' === $version ) {
			return null;
		}

		return version_compare( $version, '1.29.0', '>=' );
	}

	/**
	 * Text describing how the plugin will enable HTTP 103 for the specific server.
	 */
	public function enablement_approach_text(): string {
		return esc_html__(
			'For nginx, this is still a TODO!',
			'easy-http-103'
		);
	}

	/**
	 * Is everything ready? It's not, because there's still no way to send HTTP 103 header, from WP through nginx.
	 */
	public function is_ready(): bool {
		return false;
	}
}
