<?php
/**
 * Returns the right server class, based on giver $_SERVER.
 *
 * @package http-103
 */

namespace HTTP103\Server;

/**
 * Returns the right server class, based on giver $_SERVER.
 */
class ServerFactory {
	/**
	 * Returns a class satisfying ServerInterface.
	 *
	 * @param string $server $_SERVER['SERVER_SOFTWARE'] contents.
	 * @param string $protocol $_SERVER['SERVER_PROTOCOL'] contents.
	 */
	public static function create( string $server, string $protocol ): ServerInterface {
		switch ( explode( '/', $server )[0] ) {
			case 'Apache':
				return new Apache( $server, $protocol );
			default:
				return new Unknown( '', $protocol );
		}
	}
}
