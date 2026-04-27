<?php
/**
 * Problem solver factory.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

use HTTP103\Server\ServerInterface;

/**
 * Problem solver factory.
 */
class Factory {
	/**
	 * Get the solver according to the problem with the $server.
	 *
	 * @param ServerInterface $server Instance of ServerInterface.
	 */
	public static function create( ServerInterface $server ): ProblemSolved {
		if ( $server->is_ready() ) {
			return new NoProblem();
		}

		if ( $server->get_protocol() === 'HTTP/1.1' ) {
			return new Http11();
		}

		if ( $server->get_name() === 'Apache' ) {
			if ( $server->is_version_good() === false ) {
				return new ApacheLowVersion();
			}
		}

		if ( $server->get_name() === 'nginx' ) {
			if ( $server->is_version_good() === false ) {
				return new NginxLowVersion();
			}
			return new Nginx();
		}

		return new Unknown();
	}
}
