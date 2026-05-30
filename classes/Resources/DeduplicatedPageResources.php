<?php
/**
 * Deduplicated page resources class.
 *
 * @package http-103
 */

namespace HTTP103\Resources;

/**
 * The difference between this and PageResources is that this class can have multiple URLs, representing multiple pages
 * that share the same resources.
 */
class DeduplicatedPageResources extends PageResources {
	/**
	 * Array of URLs.
	 *
	 * @var string[]
	 */
	private array $urls;

	/**
	 * URLs getter.
	 *
	 * @return string[]
	 */
	public function get_urls(): array {
		return $this->urls;
	}

	/**
	 * URLs setter.
	 *
	 * @param string[] $urls Array of URLs.
	 */
	public function set_urls( array $urls ): DeduplicatedPageResources {
		$this->urls = $urls;

		return $this;
	}

	/**
	 * Set all the resources.
	 *
	 * @param PageResource[] $resources Array of resources.
	 */
	public function set_resources( array $resources ): DeduplicatedPageResources {
		$this->resources = $resources;

		return $this;
	}

	/**
	 * This is a no-op because this class can have multiple URLs.
	 *
	 * @return string Returns empty string.
	 */
	public function get_url(): string {
		return '';
	}
}
