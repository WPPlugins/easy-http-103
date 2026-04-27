<?php

namespace HTTP103\ProblemSolver;

class NginxLowVersion implements ProblemSolved {

	/**
	 * @inheritDoc
	 */
	public function get_advice(): string {
		return __(
			'Your nginx version is too low. Please upgrade to 1.29.0 or higher.',
			'easy-http-103'
		);
	}
}
