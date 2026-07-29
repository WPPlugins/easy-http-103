<?php
/**
 * Crawler class.
 *
 * @package HTTP 103
 */

namespace HTTP103\Resources;

use DOMDocument;
use DOMElement;
use DOMXPath;
use HTTP103\Performance\Metrics;
use WP_Post;

/**
 * Crawls site pages and collects assets that can be hinted by HTTP 103.
 */
class Crawler {
	const FRONTEND_TYPES = array( 'page', 'post' );

	// Maximum number of posts to get. For 200 lines in .htaccess, that means 2 lines of condition and 2 lines of link
	// hints per post. No point in getting more than that.
	const MAX_POSTS = 50;

	// 200 lines in .htaccess are considered reasonable. Should not go over that unless on a powerful server.
	const LINE_BUDGET = 200;

	/**
	 * Performance metrics instance.
	 *
	 * @var Metrics
	 */
	private Metrics $metrics;

	/**
	 * Constructor.
	 *
	 * @param Metrics $metrics Performance metrics instance.
	 */
	public function __construct( Metrics $metrics ) {
		$this->metrics = $metrics;
	}

	/**
	 * Crawls the site.
	 */
	public function crawl(): SiteResources {
		$site_resources = wp_cache_get( 'site_resources', 'http_103' );
		if ( $site_resources ) {
			return $site_resources;
		}

		$site_resources = new SiteResources();
		$all_page_urls  = $this->get_all_frontend_page_urls();
		$link_budget    = $this->calculate_link_budget( $all_page_urls );

		$this->metrics->pause_collection();
		foreach ( $all_page_urls as $page_url ) {
			$page_resources = new PageResources();
			$page_resources->set_url( $page_url );

			$dom    = new DOMDocument();
			$loaded = $dom->loadHTMLFile( $page_url, LIBXML_NOERROR );

			// Sites should not report pages that actually crash and don't load, but in reality... Be careful and skip.
			if ( ! $loaded ) {
				continue;
			}

			$xpath       = new DOMXPath( $dom );
			$stylesheets = $xpath->query( '//link[@rel="stylesheet"][@href]' );

			if ( is_iterable( $stylesheets ) ) {
				$stylesheet_index = 0;
				foreach ( $stylesheets as $stylesheet ) {
					if ( ! ( $stylesheet instanceof DOMElement ) ) {
						continue;
					}

					$href = $stylesheet->getAttribute( 'href' );

					if ( $this->is_external_url( $href ) ) {
						continue;
					}

					$page_resources->set_resource( Type::STYLE, $href );

					if ( $stylesheet_index >= $link_budget ) {
						break;
					}
					++$stylesheet_index;
				}
			}

			$stylesheet_count = $page_resources->get_count();
			if ( $stylesheet_count < $link_budget ) {
				$scripts = $xpath->query( '//script[@src]' );

				if ( is_iterable( $scripts ) ) {
					$script_index = 0;
					foreach ( $scripts as $script ) {
						if ( ! ( $script instanceof DOMElement ) ) {
							continue;
						}

						$src = $script->getAttribute( 'src' );

						if ( $this->is_external_url( $src ) ) {
							continue;
						}

						$page_resources->set_resource( Type::SCRIPT, $src );

						if ( $script_index + $stylesheet_count >= $link_budget ) {
							break;
						}
						++$script_index;
					}
				}
			}

			$site_resources->set_page( $page_resources );
		}
		$this->metrics->resume_collection();

		wp_cache_set( 'site_resources', $site_resources, 'http_103', 60 );

		return $site_resources;
	}

	/**
	 * Gets the number of frontend pages on the site.
	 */
	public function get_total_frontend_pages(): int {
		$total = 0;
		foreach ( self::FRONTEND_TYPES as $type ) {
			$total += ( wp_count_posts( $type ) )->publish;
		}
		return $total;
	}

	/**
	 * Gets a specified number of a specified type of posts.
	 *
	 * @param string $type   Type of post.
	 * @param int    $number Number of posts to get.
	 *
	 * @return WP_Post[]
	 */
	private function get_posts( string $type = 'post', int $number = self::MAX_POSTS ): array {
		return get_posts(
			array(
				'post_type'   => $type,
				'numberposts' => $number,
			)
		);
	}

	/**
	 * Gets all frontend pages.
	 *
	 * @return WP_Post[]
	 */
	private function get_all_frontend_pages(): array {
		$got_pages = 0;
		$all_pages = array();

		foreach ( self::FRONTEND_TYPES as $type ) {
			if ( $got_pages >= self::MAX_POSTS ) {
				break;
			}

			$posts      = $this->get_posts( $type, self::MAX_POSTS - $got_pages );
			$got_pages += count( $posts );
			$all_pages  = array_merge( $all_pages, $posts );
		}
		return $all_pages;
	}

	/**
	 * Gets all frontend page URLs.
	 *
	 * @return string[]
	 */
	private function get_all_frontend_page_urls(): array {
		return array_map( fn( $page ) => get_permalink( $page ), $this->get_all_frontend_pages() );
	}

	/**
	 * Checks if a URL points to an external domain.
	 *
	 * @param string $url URL to check.
	 */
	private function is_external_url( string $url ): bool {
		$host = wp_parse_url( $url, PHP_URL_HOST );

		if ( empty( $host ) ) {
			return false;
		}

		$site_host = wp_parse_url( home_url(), PHP_URL_HOST );

		return $host !== $site_host;
	}

	/**
	 * Calculates how many links can be hinted based on the number of pages on the site.
	 *
	 * @param string[] $urls Array of URLs.
	 */
	private function calculate_link_budget( array $urls ): int {
		// Every page needs 2 lines in .htaccess for the condition that selects it. (Unless deduplicated, but here we
		// need to calculate the worst-case scenario).
		$condition_budget = count( $urls ) * 2;

		// Link budget is the remaining line budget after condition budget is subtracted divided by the number of pages.
		return intval( floor( ( self::LINE_BUDGET - $condition_budget ) / count( $urls ) ) );
	}
}
