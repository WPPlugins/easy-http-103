<?php
/**
 * Problem solved for nginx.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

/**
 * Problem solved for nginx.
 */
class Nginx implements ProblemSolved {
	/**
	 * Returns advice for this problem.
	 */
	public function get_advice(): string {
		return __(
			'Your nginx version is recent enough, and should support HTTP 103, but at the moment, there is no elegant way of sending that header from WP to nginx. We\'re keeping an eye for possibilites that may arise. Check for new versions of this plugin in the future.',
			'easy-http-103'
		);
	}
}
