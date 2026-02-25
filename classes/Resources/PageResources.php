<?php
/**
 * Page resources class.
 *
 * @package http-103
 */

namespace HTTP103\Resources;

/**
 * Class describing an array of PageResource. All the resources that are collected for a single page.
 */
class PageResources implements HasURL {
	/**
	 * Array of PageResource.
	 *
	 * @var PageResource[] $resources
	 */
	protected array $resources = array();

	/**
	 * URL of the page that contains these resources.
	 *
	 * @var string
	 */
	private string $url;

	/**
	 * Resources getter.
	 *
	 * @return PageResource[]
	 */
	public function get_resources(): array {
		return $this->resources;
	}

	/**
	 * Count of resources on the page.
	 */
	public function get_count(): int {
		return count( $this->resources );
	}

	/**
	 * Resource setter.
	 *
	 * @param string $type Type of resource.
	 * @param string $url URL of resource.
	 */
	public function set_resource( string $type, string $url ): PageResources {
		$this->resources[] = new PageResource( $type, $url );

		return $this;
	}

	/**
	 * URL getter.
	 */
	public function get_url(): string {
		return $this->url;
	}

	/**
	 * URL setter.
	 *
	 * @param string $url URL of the page.
	 */
	public function set_url( string $url ): PageResources {
		$this->url = $url;

		return $this;
	}
}
