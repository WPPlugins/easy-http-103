<?php
/**
 * Performance metric handling class.
 *
 * @package http-103
 */

namespace HTTP103\Performance;

use HTTP103\Config;
use stdClass;

/**
 * Performance metric handling class.
 */
class Metrics {
	public const TABLE_NAME = 'http_103_performance_metrics';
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
	 * Creates database table to store performance metrics data.
	 *
	 * @return void
	 */
	public static function create_database_table(): void {
		global $wpdb;
		$table           = $wpdb->prefix . self::TABLE_NAME;
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "
        CREATE TABLE IF NOT EXISTS $table (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            timestamp DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            metric ENUM('fcp','lcp') NOT NULL,
            value MEDIUMINT UNSIGNED NOT NULL,
            enabled BOOLEAN NOT NULL DEFAULT FALSE,
            PRIMARY KEY (id),
            INDEX (metric)
        ) $charset_collate;
    ";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );
	}

	/**
	 * Enqueues the performance script.
	 */
	public static function enqueue_script(): void {
		wp_enqueue_script(
			'http_103_performance',
			HTTP103_DIR . 'assets/easy_http_103_performance.js',
			array( 'wp-util' ),
			get_plugin_data( HTTP103_FILE )['Version'],
			false
		);
		wp_localize_script(
			'http_103_performance',
			'http_103_performance',
			array(
				'nonce' => wp_create_nonce( 'http_103_performance_ajax' ),
			)
		);
	}

	/**
	 * Handle performance metric ajax.
	 */
	public function handle_ajax(): void {
		if (
			! array_key_exists( 'nonce', $_POST )
			|| ! wp_verify_nonce(
				sanitize_text_field( wp_unslash( $_POST['nonce'] ) ),
				'http_103_performance_ajax'
			)
		) {
			wp_send_json_error( null, 403 );
		}

		global $wpdb;
		$table = $wpdb->prefix . self::TABLE_NAME;

		$metric = sanitize_text_field( wp_unslash( $_POST['metric'] ?? '' ) );
		$value  = intval( $_POST['value'] ?? 0 );

		if ( ! $metric || $value <= 0 ) {
			wp_send_json_error( array( 'error' => 'Invalid data' ) );
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->insert(
			$table,
			array(
				'metric'  => $metric,
				'value'   => $value,
				'enabled' => $this->config->enabled,
			)
		);

		wp_send_json_success( array( 'saved' => true ) );
	}

	/**
	 * Get the performance stats from the database.
	 */
	public function get_performance_stats(): stdClass {
		$stats = wp_cache_get( 'performance_stats', 'http_103' );
		if ( $stats ) {
			return $stats;
		}

		global $wpdb;

		$table = $wpdb->prefix . self::TABLE_NAME;
		$sql   = "
			SELECT
			(
			    SELECT ROUND(AVG(value))
			    FROM $table
			    WHERE
			        metric='fcp'
			        AND enabled=FALSE
			) as average_fcp_disabled,
			(
			    SELECT ROUND(AVG(value))
			    FROM $table
			    WHERE
			        metric='fcp'
			        AND enabled=TRUE
			) as average_fcp_enabled,
			(
			    SELECT ROUND(AVG(value))
			    FROM $table
			    WHERE
			        metric='lcp'
			        AND enabled=FALSE
			) as average_lcp_disabled,
			(
			    SELECT ROUND(AVG(value))
			    FROM $table
			    WHERE
			        metric='lcp'
			        AND enabled=TRUE
			) as average_lcp_enabled,
			(
			    SELECT COUNT(*)
			    FROM $table
			    WHERE enabled=FALSE
			) as count_disabled,
			(
			    SELECT COUNT(*)
			    FROM $table
			    WHERE enabled=TRUE
			) as count_enabled;
		";

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.DirectDatabaseQuery
		$stats = $wpdb->get_row( $sql );

		wp_cache_set( 'performance_stats', $stats, 'http_103', 3600 );

		return $stats;
	}

	/**
	 * Pauses performance collection. (For example, when crawling the site for resources, should not collect.)
	 */
	public function pause_collection(): void {
		if ( ! $this->config->collect_metrics ) {
			return;
		}

		$this->config->collect_metrics = null;
		Config\Factory::save( $this->config );
	}

	/**
	 * Resumes performance collection.
	 */
	public function resume_collection(): void {
		if ( null === $this->config->collect_metrics ) {
			$this->config->collect_metrics = true;
			Config\Factory::save( $this->config );
		}
	}
}
