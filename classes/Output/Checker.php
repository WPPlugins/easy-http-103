<?php
/**
 * HTTP 103 header output checker.
 *
 * @package http-103
 */

namespace HTTP103\Output;

use HTTP103\Config;

/**
 * HTTP 103 header output checker.
 */
class Checker {
	/**
	 * Config object.
	 *
	 * @var Config\DTO
	 */
	private Config\DTO $config;

	/**
	 * Constructor.
	 *
	 * @param Config\DTO $config Config object.
	 */
	public function __construct( Config\DTO $config ) {
		$this->config = $config;
	}

	/**
	 * Is HTTP 103 actually sent? The only way we can check this is to get a page that we know is enabled and see.
	 */
	public function is_http_103_sent(): ?bool {
		// Cached result, because this is expensive.
		$is_sent = wp_cache_get( 'header_check_result', 'http_103', false, $found );
		if ( $found ) {
			return $is_sent;
		}

		// If the server doesn't support fresh enough CURL, return null to signify that we can't check.
		if (
			! defined( 'CURL_VERSION_HTTP2' )
			|| ( curl_version()['features'] & CURL_VERSION_HTTP2 ) === 0
		) {
			return null;
		}

		if (
			$this->config->test_page
		) {
			// wp_remote_head can't do this, because WP API always forces HTTP/1.0 or 1.1. We need to use curl directly.
			// phpcs:disable WordPress.WP.AlternativeFunctions
			$ch = curl_init();

			curl_setopt_array(
				$ch,
				array(
					CURLOPT_URL            => $this->config->test_page,
					CURLOPT_HEADER         => true,
					CURLOPT_NOBODY         => true,
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_2_0,
				)
			);

			$response = curl_exec( $ch );
			// phpcs:enable

			if ( false !== $response && str_starts_with( $response, 'HTTP/2 103' ) ) {
				wp_cache_set( 'header_check_result', true, 'http_103', 60 );
				return true;
			}
		}

		wp_cache_set( 'header_check_result', false, 'http_103', 60 );
		return false;
	}
}
