<?php
/**
 * Config factory.
 *
 * @package HTTP 103
 */

namespace HTTP103\Config;

/**
 * Config factory.
 */
class Factory {
	/**
	 * Load & get config object.
	 */
	public static function get(): DTO {
		$dto = new DTO();

		/**
		 * It's always of the type HTTP103\Config\DTO.
		 *
		 * @var DTO $config
		 */
		$config = get_option( 'http_103_config', $dto );

		// In case the stored data is incomplete, fill missing properties with defaults.
		// E.g.: new properties added in an update.
		foreach ( get_object_vars( $dto ) as $property => $value ) {
			if ( ! property_exists( $config, $property ) ) {
				$config->$property = $value;
			}
		}

		return $config;
	}

	/**
	 * Save config.
	 *
	 * @param DTO $dto Config object.
	 */
	public static function save( DTO $dto ): void {
		update_option( 'http_103_config', $dto, true );
	}
}
