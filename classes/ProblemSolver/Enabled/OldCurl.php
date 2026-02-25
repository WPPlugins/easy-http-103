<?php
/**
 * Old version of CURL.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver\Enabled;

use HTTP103\ProblemSolver\ProblemSolved;

/**
 * Old version of CURL.
 */
class OldCurl implements ProblemSolved {

	/**
	 * Old version of CURL.
	 */
	public function get_advice(): string {
		return __(
			"The version of cURL you're using doesn't support the HTTP/2 protocol, so we can't check if HTTP-103 headers are sent. Please ask your hosting service to update cURL .",
			'easy-http-103'
		);
	}
}
