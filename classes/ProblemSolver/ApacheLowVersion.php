<?php
/**
 * Old version of CURL.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

/**
 * Old version of CURL.
 */
class ApacheLowVersion implements ProblemSolved {
	/**
	 * Returns advice for this problem.
	 *
	 * @return string
	 */
	public function get_advice(): string {
		return __(
			'Your Apache version is too low. Please upgrade to 2.4.58 or higher.',
			'easy-http-103'
		);
	}
}
