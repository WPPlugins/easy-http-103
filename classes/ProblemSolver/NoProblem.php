<?php
/**
 * There is no problem.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver;

/**
 * There is no problem.
 */
class NoProblem implements ProblemSolved {

	/**
	 * Everything is ready.
	 */
	public function get_advice(): string {
		return __( 'Everything is ready.', 'easy-http-103' );
	}
}
