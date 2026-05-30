<?php
/**
 * Watcher class.
 *
 * @package HTTP 103
 */

namespace HTTP103\Resources;

/**
 * Provides hooks to collect and cache the CSS and JavaScript links, then sends 103 Early Hints when the page next loads.
 */
class Watcher {
	const LIMIT = 2;

	/**
	 * Keeps track of the number of styles or scripts that were collected on the page.
	 *
	 * @var int
	 */
	private static int $count = 0;

	/**
	 * Contains hints data collected on the page.
	 *
	 * @var array<string, array{
	 *     href: string,
	 *     as: string,
	 * }>
	 */
	private static array $hints = array();

	/**
	 * Hooked to style_loader_tag filter.
	 *
	 * @param string $html   The link tag for the enqueued style.
	 * @param string $handle The style's registered handle.
	 * @param string $href   The stylesheet's source URL.
	 * @param string $media  The stylesheet's media attribute.
	 * @return string
	 */
	public static function add_style( $html, $handle, $href, $media ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
		if ( ! $href ) {
			return $html;
		}

		self::$hints[ $href ] = array(
			'href' => $href,
			'as'   => 'style',
		);

		self::maybe_remove_filters();

		return $html;
	}

	/**
	 * Hooked to script_loader_tag filter.
	 *
	 * @param string $tag    The script tag for the enqueued script.
	 * @param string $handle The script's registered handle.
	 * @param string $src    The script's source URL.
	 * @return string
	 */
	public static function add_script( $tag, $handle, $src ) {
		if ( ! $src ) {
			return $tag;
		}

		// Skip async scripts, those should not be preloaded.
		if ( stripos( $tag, 'async' ) !== false ) {
			return $tag;
		}

		global $wp_scripts;

		$obj = $wp_scripts->registered[ $handle ] ?? null;

		// Group 1 = footer. Shouldn't preload those scripts.
		if ( $obj && ! empty( $obj->extra['group'] ) ) {
			return $tag;
		}

		self::$hints[ $src ] = array(
			'href' => $src,
			'as'   => 'script',
		);

		self::maybe_remove_filters();

		return $tag;
	}

	/**
	 * If we already have LIMIT hints, no need to collect any more.
	 *
	 * @return void
	 */
	public static function maybe_remove_filters(): void {
		++self::$count;

		if ( self::$count < self::LIMIT ) {
			return;
		}

		self::remove_filters();
	}

	/**
	 * Removes hooks to filters.
	 *
	 * @return void
	 */
	private static function remove_filters(): void {
		remove_filter( 'style_loader_tag', array( self::class, 'add_style' ) );
		remove_filter( 'script_loader_tag', array( self::class, 'add_script' ) );
	}

	/**
	 * Hooked to the shutdown action. Saves transient with collected hints.
	 *
	 * @return void
	 */
	public static function save_transient(): void {
		set_transient( self::key(), self::$hints, DAY_IN_SECONDS );
	}

	/**
	 * Creates the key for the cache.
	 *
	 * @return string
	 */
	public static function key(): string {
		$url = sanitize_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) );

		$variant = ( is_user_logged_in() ? 'logged-in' : 'guest' ) . '|' . ( wp_is_mobile() ? 'mobile' : 'desktop' );

		return 'eh_' . md5( $url . '|' . $variant );
	}

	/**
	 * For now, this only works with FrankenPHP server, because that's the only one that can send headers twice.
	 *
	 * @return void
	 */
	public static function send_103(): void {
		// Precaution - no point trying to send HTTP 103 if something already sent headers. Shouldn't happen, but...
		if ( headers_sent() ) {
			return;
		}

		$hints = get_transient( self::key() );

		if ( ! $hints ) {
			return;
		}

		// If we have the hints, we can send the header. And we should remove collection filters and hint saving action.
		self::remove_filters();
		remove_action( 'shutdown', array( self::class, 'save_transient' ) );

		foreach ( $hints as $hint ) {
			header( "Link: <{$hint['href']}>; rel=preload; as={$hint['as']}", false );
		}

		headers_send( 103 );
	}
}
