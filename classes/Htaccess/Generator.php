<?php
/**
 * Renders instructions for outputting HTTP 103 headers from .htaccess file.
 *
 * @package http-103
 */

namespace HTTP103\Htaccess;

use HTTP103\Resources\DeduplicatedPageResources;
use HTTP103\Resources\PageResource;
use HTTP103\Resources\PageResources;
use HTTP103\Resources\SiteResources;

/**
 * Renders instructions for outputting HTTP 103 headers from .htaccess file.
 */
class Generator {
	/**
	 * Is this the first If?
	 *
	 * @var bool
	 */
	private bool $first_if = true;

	/**
	 * Get the text to be written to .htaccess.
	 *
	 * @param SiteResources $site_resources Instance of SiteResources.
	 */
	public function get_text( SiteResources $site_resources ): string {
		$this->first_if = true;

		return implode(
			PHP_EOL,
			$this->render_page_blocks( $this->deduplicate_resources( $site_resources ) )
		);
	}

	/**
	 * Given a URL, return its path.
	 *
	 * @param string $url An URL.
	 */
	private function get_url_without_domain( string $url ): string {
		return substr( $url, strlen( site_url() ) );
	}

	/**
	 * On the first call, return If, on all others, return ElseIf.
	 */
	private function get_if_else_if(): string {
		if ( $this->first_if ) {
			$this->first_if = false;
			return 'If';
		}
		return 'ElseIf';
	}

	/**
	 * Render all the links for .htaccess.
	 *
	 * @param PageResources $page Instance of PageResources.
	 *
	 * @return string[]
	 */
	private function render_links( PageResources $page ): array {
		return array_map( array( $this, 'render_link' ), $page->get_resources() );
	}

	/**
	 * Render a single H2EarlyHint Link.
	 *
	 * @param PageResource $pr Instance of PageResource.
	 */
	private function render_link( PageResource $pr ): string {
		return "  H2EarlyHint Link \"<{$this->get_url_without_domain($pr->get_url())}>; rel=preload; as={$pr->get_type()}\"";
	}

	/**
	 * Render all the blocks specific to pages.
	 *
	 * @param SiteResources $site_resources Instance of SiteResources.
	 *
	 * @return string[]
	 */
	private function render_page_blocks( SiteResources $site_resources ): array {
		return array_map( array( $this, 'render_page_block' ), $site_resources->get_pages() );
	}

	/**
	 * Render a block of .htaccess instructions for a given page.
	 *
	 * @param PageResources $page Instance of PageResources or DeduplicatedPageResources.
	 */
	private function render_page_block( PageResources $page ): string {
		$if = $this->get_if_else_if();
		return $this->render_condition( $if, $page )
			. PHP_EOL
			. implode( PHP_EOL, $this->render_links( $page ) ) . PHP_EOL
			. "</$if>";
	}

	/**
	 * Renders the condition part of .htaccess instructions.
	 *
	 * @param string        $i If or ElseIf.
	 * @param PageResources $page Instance of PageResources or DeduplicatedPageResources.
	 */
	private function render_condition( string $i, PageResources $page ): string {
		if ( $page instanceof DeduplicatedPageResources ) {
			$first  = $this->url_2_path( $page->get_urls()[0] );
			$second = $this->url_2_path( $page->get_urls()[1] );
			return "<$i \"%{REQUEST_URI} == '$first' || %{REQUEST_URI} == '$second'\">";
		}
		return "<$i \"%{REQUEST_URI} == '{$this->url_2_path($page->get_url())}'\">";
	}

	/**
	 * Given a URL, return its path, and rewrite it to what WP will rewrite it to.
	 *
	 * @param string $url An URL.
	 */
	private function url_2_path( string $url ): string {
		return $this->get_url_without_domain( $url );
	}

	/**
	 * Deduplicate pages that have the same resources.
	 *
	 * @param SiteResources $site_resources Instance of SiteResources.
	 */
	private function deduplicate_resources( SiteResources $site_resources ): SiteResources {
		$deduplicated_site_resources = new SiteResources();
		$skip_keys                   = array();
		$pages                       = $site_resources->get_pages();

		foreach ( $pages as $page_key => $page ) {
			// Skip if already deduplicated.
			if ( in_array( $page_key, $skip_keys, true ) ) {
				continue;
			}
			foreach ( $pages as $other_page_key => $other_page ) {
				// Skip the current page, or if already deduplicated.
				if (
					$page->get_url() === $other_page->get_url()
					|| in_array( $other_page_key, $skip_keys, true )
				) {
					continue;
				}
				// We are intentionally loosely comparing the resources here.
				// phpcs:ignore Universal.Operators.StrictComparisons
				if ( $page->get_resources() == $other_page->get_resources() ) {
					$deduplicated_site_resources->set_page(
						( new DeduplicatedPageResources() )
							->set_urls( array( $page->get_url(), $other_page->get_url() ) )
							->set_resources( $page->get_resources() )
					);
					array_push( $skip_keys, $page_key, $other_page_key );
					continue 2;
				}
			}
			// If we got here, the page is not deduplicated because it has no other pages with the same resources.
			$deduplicated_site_resources->set_page( $page );
		}

		return $deduplicated_site_resources;
	}
}
