<?php
/**
 * Main plugin file for Easy HTTP 103.
 *
 * @package http-103
 * @wordpress-plugin
 */

/**
 * Easy HTTP 103
 *
 * Plugin Name: Easy HTTP 103
 * Plugin URI: https://http-103.com/
 * Description: Improves the speed of your site by sending HTTP 103 Early Hints header.
 * Author: Ivan Čurdinjaković
 * Version: 1.1.0
 * Requires PHP: 7.4
 * Requires at least: 6.8
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: easy-http-103
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once 'vendor/autoload.php';

use HTTP103\Main;

const HTTP103_FILE = __FILE__;
define( 'HTTP103_DIR', plugin_dir_url( __FILE__ ) );

register_activation_hook( HTTP103_FILE, 'HTTP103\Performance\Metrics::create_database_table' );
register_deactivation_hook( HTTP103_FILE, 'HTTP103\Deactivation::deactivate' );

add_action( 'init', fn() => ( new Main() )->init() );
