<?php
/**
 * Abstract server class. Implements methods that most final classes can inherit as-is.
 *
 * @package HTTP 103
 */

namespace HTTP103\Server;

/**
 * Abstract server class. Implements methods that most final classes can inherit as-is.
 */
abstract class ServerAbstract implements ServerInterface {
	/**
	 * Contains server string passed to this class in constructor.
	 *
	 * @var string
	 */
	protected string $server;

	/**
	 * Contains HTTP protocol passed to this class in constructor.
	 *
	 * @var string
	 */
	protected string $protocol;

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
	 * HTTP protocol.
	 */
	public function get_protocol(): string {
		return $this->protocol;
	}

	/**
	 * PHP SAPI.
	 */
	public function get_php_sapi(): string {
		return (string) php_sapi_name();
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
}
