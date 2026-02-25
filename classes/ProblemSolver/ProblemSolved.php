<?php
/**
 * Problem solved interface.
 *
 * @package http-103
 */

namespace HTTP103\ProblemSolver;

interface ProblemSolved {
	/**
	 * Returns advice for this problem.
	 */
	public function get_advice(): string;
}
