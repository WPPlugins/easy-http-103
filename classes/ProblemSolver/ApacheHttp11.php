<?php
/**
 * Problem solved for Apache & HTTP 1.1.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

/**
 * Problem solved for Apache & HTTP 1.1.
 */
class ApacheHttp11 implements ProblemSolved {

	/**
	 * Returns advice for this problem.
	 */
	public function get_advice(): string {
		return __(
			'Your website serves pages using HTTP/1.1. Using HTTP/2 is crucial to be able to output HTTP 103 headers. Please ask your hosting service to set it up.',
			'easy-http-103'
		);
	}
}
