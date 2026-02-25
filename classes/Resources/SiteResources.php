<?php
/**
 * Class describing an array of PageResources. All the resources collected for the site.
 *
 * @package http-103
 */

namespace HTTP103\Resources;

/**
 * Class describing an array of PageResources. All the resources collected for the site.
 */
class SiteResources {
	/**
	 * All the resources collected for the site.
	 *
	 * @var PageResources[] $pages
	 */
	private array $pages;

	/**
	 * All the pages' getter.
	 *
	 * @return PageResources[]
	 */
	public function get_pages(): array {
		return $this->pages;
	}

	/**
	 * Single page setter.
	 *
	 * @param PageResources $page A single page described by PageResources class.
	 */
	public function set_page( PageResources $page ): SiteResources {
		$this->pages[] = $page;

		return $this;
	}

	/**
	 * Return the count of pages.
	 */
	public function count(): int {
		return count( $this->pages );
	}
}
