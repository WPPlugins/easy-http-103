<?php
/**
 * .htaccess writer class.
 *
 * @package http-103
 */

namespace HTTP103\Htaccess;

/**
 * .htaccess writer class.
 */
class Writer {
	const MARKER = 'HTTP 103 Early Hints';

	/**
	 * Writes to .htaccess using the WP API function.
	 *
	 * @param string $text Instructions to write.
	 */
	public function write( string $text ): bool {
		return insert_with_markers( '../.htaccess', self::MARKER, $text );
	}
}
