<?php
/**
 * Describes an unknown server.
 *
 * @package HTTP 103
 */

namespace HTTP103\Server;

/**
 * Describes an unknown server.
 */
class Unknown implements ServerInterface {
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
		$this->protocol = $protocol;
	}

	/**
	 * It's 'Unknown'.
	 */
	public function get_name(): string {
		return 'Unknown';
	}

	/**
	 * HTTP protocol getter.
	 */
	public function get_protocol(): string {
		return $this->protocol;
	}

	/**
	 * No, it can't be ready.
	 */
	public function is_ready(): bool {
		return false;
	}

	/**
	 * No version.
	 */
	public function get_version(): string {
		return '';
	}

	/**
	 * PHP SAPI doesn't matter.
	 */
	public function get_php_sapi(): string {
		return '';
	}

	/**
	 * No, the version can't be good.
	 */
	public function is_version_good(): bool {
		return false;
	}

	/**
	 * No, PHP SAPI can't be good.
	 */
	public function is_good_php_sapi(): bool {
		return false;
	}

	/**
	 * HTTP protocol doesn't matter, so we're just returning false.
	 */
	public function is_good_protocol(): bool {
		return false;
	}

	public function enablement_approach_text(): string {
		return '';
	}
}
