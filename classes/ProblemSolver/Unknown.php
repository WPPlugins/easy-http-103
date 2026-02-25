<?php
/**
 * Unknown problem.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

/**
 * Unknown problem.
 */
class Unknown implements ProblemSolved {

	/**
	 * We don't know a solution to this problem.
	 */
	public function get_advice(): string {
		return __(
			"Unfortunately, we don't have a solution for your server setup at this time.",
			'easy-http-103'
		);
	}
}
