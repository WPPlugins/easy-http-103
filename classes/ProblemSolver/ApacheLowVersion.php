<?php

namespace HTTP103\ProblemSolver;

class ApacheLowVersion implements ProblemSolved {
	public function get_advice(): string {
		return __(
			'Your Apache version is too low. Please upgrade to 2.4.58 or higher.',
			'easy-http-103'
		);
	}
}
