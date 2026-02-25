<?php
/**
 * Unknown problem.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver\Enabled;

use HTTP103\ProblemSolver\ProblemSolved;

/**
 * Unknown problem.
 */
class Unknown implements ProblemSolved {

	/**
	 * We don't know a solution to this problem.
	 */
	public function get_advice(): string {
		return __(
			"We've enabled HTTP 103 header sending, but can't detect that it's working, and we don't know why. Please ask your hosting service to check the logs.",
			'easy-http-103'
		);
	}
}
