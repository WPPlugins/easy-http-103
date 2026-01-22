<?php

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
