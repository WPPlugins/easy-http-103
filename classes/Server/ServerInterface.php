<?php
/**
 * Interface for server describing classes.
 *
 * @package http-103
 */

namespace HTTP103\Server;

interface ServerInterface {
	/**
	 * Constructor.
	 *
	 * @param string $server $_SERVER['SERVER_SOFTWARE'] contents.
	 * @param string $protocol $_SERVER['SERVER_PROTOCOL'] contents.
	 */
	public function __construct( string $server = '', string $protocol = '' );

	/**
	 * Server name getter.
	 */
	public function get_name(): string;

	/**
	 * Server version getter.
	 */
	public function get_version(): string;

	/**
	 * HTTP protocol getter.
	 */
	public function get_protocol(): string;

	/**
	 * PHP SAPI getter.
	 */
	public function get_php_sapi(): string;

	/**
	 * Is the server version good?
	 */
	public function is_version_good(): ?bool;

	/**
	 * Is everything ready?
	 */
	public function is_ready(): bool;

	/**
	 * Is the PHP SAPI good?
	 */
	public function is_good_php_sapi(): bool;

	/**
	 * Is the HTTP protocol good?
	 */
	public function is_good_protocol(): bool;

	/**
	 * Text describing how the plugin will enable HTTP 103 for the specific server.
	 */
	public function enablement_approach_text(): string;
}
