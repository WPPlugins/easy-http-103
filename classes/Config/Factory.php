<?php
namespace HTTP103\Config;

/**
 * Config factory.
 */
class Factory {
	/**
	 * Load & get config config.
	 */
	public static function get(): DTO {
		return get_option( 'http_103_config', new DTO() );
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
