<?php
/**
 * Interface that makes sure that the implementing class has a get_url() method.
 *
 * @package http-103
 */

namespace HTTP103\Resources;

interface HasURL {
	/**
	 * Returns a URL.
	 */
	public function get_url(): string;
}
