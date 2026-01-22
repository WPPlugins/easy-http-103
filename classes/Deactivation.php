<?php
/**
 * Deactivation class.
 *
 * @package http-103
 */

namespace HTTP103;

/**
 * Deactivation class.
 */
class Deactivation {
	/**
	 * Cleans .htaccess file if needed, and updates config, so that everything is disabled.
	 */
	public static function deactivate(): void {
		$config = Config\Factory::get();

		if ( $config->enabled && $config->htaccess_generated ) {
			$writer = new Htaccess\Writer();
			$writer->write( '' );
		}

		$config->enabled            = false;
		$config->htaccess_generated = false;
		$config->collect_metrics    = false;

		Config\Factory::save( $config );

		if ( wp_cache_supports( 'flush_group' ) ) {
			wp_cache_flush_group( 'http_103' );
		}
	}
}
