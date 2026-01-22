<?php
namespace HTTP103\Config;

/**
 * Configuration Data Transfer Object.
 */
class DTO {
	/**
	 * HTTP 103 header sending enabled.
	 *
	 * @var bool
	 */
	public bool $enabled = false;

	/**
	 * Has .htaccess been generated?
	 *
	 * @var bool
	 */
	public bool $htaccess_generated = false;

	/**
	 * What is the testing page to see HTTP 103 in action?
	 *
	 * @var string
	 */
	public string $test_page = '';

	/**
	 * Should metrics be collected? (null = temporarily paused)
	 *
	 * @var bool|null
	 */
	public ?bool $collect_metrics = false;
}
