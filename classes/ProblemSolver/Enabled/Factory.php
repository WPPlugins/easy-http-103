<?php
/**
 * Problem solver factory when HTTP 103 sending is enabled.
 *
 * @package http-103
 */

namespace HTTP103\ProblemSolver\Enabled;

use HTTP103\Output\Checker;
use HTTP103\ProblemSolver\ProblemSolved;
use HTTP103\Server\ServerInterface;

/**
 * Problem solver factory when HTTP 103 sending is enabled.
 */
class Factory {
	/**
	 * Get the solver according to the problem with the $server.
	 *
	 * @param ServerInterface $server  Instance of ServerInterface.
	 * @param Checker         $checker Instance of Checker.
	 */
	public static function create( ServerInterface $server, Checker $checker ): ProblemSolved {
		$check = $checker->is_http_103_sent();

		if ( null === $check ) {
			return new OldCurl();
		}

		if ( false === $check && 'Apache' === $server->get_name() ) {
			return new EarlyHintsNotEnabled();
		}

		return new Unknown();
	}
}
