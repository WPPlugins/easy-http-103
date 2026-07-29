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
	 * Type of resource. Can either be style or script.
	 *
	 * @var Type
	 */
	private Type $type;

	/**
	 * URL of the resource.
	 *
	 * @var string
	 */
	private string $url;

	/**
	 * Constructor.
	 *
	 * @param Type   $type Type of resource.
	 * @param string $url  URL of resource.
	 */
	public function __construct( Type $type, string $url ) {
		$this->type = $type;
		$this->url  = $url;
	}

	/**
	 * Type getter.
	 */
	public function get_type(): string {
		return $this->type->value;
	}

	/**
	 * URL getter.
	 */
	public function get_url(): string {
		return $this->url;
	}
}
