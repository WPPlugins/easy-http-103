<?php
/**
 * Class describing a page resource.
 *
 * @package http-103
 */

namespace HTTP103\Resources;

/**
 * Class describing a page resource.
 */
class PageResource implements HasURL {
	/**
	 * If PHP 7.4 supported enums, this would be an enum. Can either be 'style' or 'script'.
	 *
	 * @var string
	 */
	private string $type;

	/**
	 * URL of the resource.
	 *
	 * @var string
	 */
	private string $url;

	/**
	 * Constructor.
	 *
	 * @param string $type Type of resource.
	 * @param string $url URL of resource.
	 */
	public function __construct( string $type, string $url ) {
		$this->type = $type;
		$this->url  = $url;
	}

	/**
	 * Type getter.
	 */
	public function get_type(): string {
		return $this->type;
	}

	/**
	 * URL getter.
	 */
	public function get_url(): string {
		return $this->url;
	}
}
