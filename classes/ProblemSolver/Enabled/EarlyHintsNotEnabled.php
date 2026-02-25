<?php
/**
 * Perhaps EarlyHints are not enabled.
 *
 * @package HTTP 103
 */

namespace HTTP103\ProblemSolver\Enabled;

use HTTP103\ProblemSolver\ProblemSolved;

/**
 * Perhaps EarlyHints are not enabled.
 */
class EarlyHintsNotEnabled implements ProblemSolved {

	/**
	 * Perhaps EarlyHints are not enabled.
	 */
	public function get_advice(): string {
		return __(
			"We've generated Apache .htaccess instructions for Early Hints, but it doesn't seem to be working. Perhaps 'H2EarlyHints on' Apache directive is missing. Please ask your hosting service to enable it.",
			'easy-http-103'
		);
	}
}
