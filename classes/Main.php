<?php
/**
 * Main class, setting up everything for this plugin.
 *
 * @package http-103
 */

namespace HTTP103;

use HTTP103\Htaccess\Generator;
use HTTP103\Htaccess\Writer;
use HTTP103\Performance\Metrics;
use HTTP103\Resources\Crawler;
use HTTP103\Resources\Watcher;
use HTTP103\Server\Apache;
use HTTP103\Server\FrankenPHP;
use HTTP103\Server\ServerFactory;
use HTTP103\Server\ServerInterface;

/**
 * Main class, setting up everything for this plugin.
 */
class Main {
	/**
	 * Configuration object.
	 *
	 * @var Config\DTO
	 */
	private Config\DTO $config;

	/**
	 * .htaccess writer instance. Or null, if this is not running on Apache.
	 *
	 * @var Writer|null
	 */
	private ?Writer $writer = null;

	/**
	 * Server instance.
	 *
	 * @var ServerInterface $server
	 */
	private ServerInterface $server;

	/**
	 * Crawler instance.
	 *
	 * @var Crawler|null
	 */
	private ?Crawler $crawler;

	/**
	 * .htaccess generator instance.
	 *
	 * @var Generator|null
	 */
	private ?Generator $generator;

	/**
	 * Has .htaccess been generated in this session?
	 *
	 * @var bool $generated_htaccess
	 */
	public bool $htaccess_just_generated = false;

	/**
	 * Initialize the plugin.
	 */
	public function init(): void {
		$this->config = Config\Factory::get();
		$metrics      = new Metrics( $this->config );
		$this->server = ServerFactory::create(
			isset( $_SERVER['SERVER_SOFTWARE'] )
				? sanitize_text_field( wp_unslash( $_SERVER['SERVER_SOFTWARE'] ) )
				: '',
			isset( $_SERVER['SERVER_PROTOCOL'] )
				? sanitize_text_field( wp_unslash( $_SERVER['SERVER_PROTOCOL'] ) )
				: ''
		);

		if ( $this->config->collect_metrics ) {
			add_action( 'wp_ajax_easy_http_103_log_performance_metric', array( $metrics, 'handle_ajax' ) );
			add_action(
				'wp_ajax_nopriv_easy_http_103_log_performance_metric',
				array( $metrics, 'handle_ajax' )
			);
		}

		// Any kind of request that publishes posts.
		if (
			$this->server->get_name() === Apache::NAME
			&& $this->config->enabled
			&& $this->config->htaccess_generated
		) {
			add_action(
				'transition_post_status',
				// phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.FoundAfterLastUsed
				function ( $new_status, $old_status, $post ): void {
					if (
						'publish' === $new_status
						&& 'publish' !== $old_status
					) {
						$this->config->htaccess_needs_regeneration = true;
						Config\Factory::save( $this->config );
					}
				},
				10,
				3
			);
		}

		// The frontend stuff below.
		if ( wp_doing_ajax() || wp_doing_cron() ) {
			return;
		}

		if ( $this->config->collect_metrics ) {
			add_action( 'wp_enqueue_scripts', 'HTTP103\Performance\Metrics::enqueue_script' );
		}

		if ( $this->server->get_name() === FrankenPHP::NAME && $this->config->enabled ) {
			// If we want to call send_103 earlier, we would need to add this action outside of this init block...
			add_action( 'init', array( Watcher::class, 'send_103' ), 20 );
			add_filter( 'style_loader_tag', array( Watcher::class, 'add_style' ), 10, 4 );
			add_filter( 'script_loader_tag', array( Watcher::class, 'add_script' ), 10, 3 );
			add_action( 'shutdown', array( Watcher::class, 'save_transient' ) );

			// With FrankenPHP, every page should work, so just add homepage as test page if it's not already set.
			if ( ! $this->config->test_page ) {
				$this->config->test_page = '/';
				Config\Factory::save( $this->config );
			}
		}

		// The admin stuff below.
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		add_filter(
			'plugin_action_links_easy-http-103/easy-http-103.php',
			array( $this, 'filter_plugin_action_links' )
		);

		$checker         = null;
		$this->crawler   = null;
		$this->generator = null;

		if ( $this->server->get_name() === Apache::NAME ) {
			$this->writer = new Writer();
		}

		$this->process_post();

		if ( $this->config->enabled ) {
			$checker       = new Output\Checker( $this->config );
			$this->crawler = new Crawler( $metrics );
			$solver        = ProblemSolver\Enabled\Factory::create( $this->server, $checker );
		} else {
			$solver = ProblemSolver\Factory::create( $this->server );
		}

		if ( $this->server->get_name() === Apache::NAME && $this->config->enabled ) {
			$this->generator = new Generator();

			add_action( 'admin_menu', array( $this, 'maybe_generate_htaccess' ) );
		}

		add_action(
			'admin_menu',
			fn() => (
				new Admin\Page(
					$this->server,
					$solver,
					$checker,
					$this->crawler,
					$this->config,
					$metrics,
					$this->htaccess_just_generated
				)
			)->init(),
			20
		);
	}

	/**
	 * Add action links to the "Plugins" page.
	 *
	 * @param array<string, string> $actions Actions.
	 * @return array<string, string>
	 */
	public function filter_plugin_action_links( $actions ): array {
		return array_merge(
			array(
				'settings' => '<a href="' . admin_url( 'admin.php?page=http-103-early-hints' ) . '">'
					. esc_html__( 'Settings', 'easy-http-103' ) . '</a>',
			),
			$actions
		);
	}

	/**
	 * On form submission, process what was POSTed and adjust configuration.
	 */
	private function process_post(): void {
		if ( empty( $_POST ) ) {
			return;
		}

		// If we're not on our admin page, bail.
		if (
			! isset( $_GET['page'] )
			|| 'http-103-early-hints' !== sanitize_text_field( wp_unslash( $_GET['page'] ) )
		) {
			return;
		}

		if (
			! array_key_exists( 'http_103_performance_admin', $_POST )
			|| ! wp_verify_nonce(
				sanitize_text_field( wp_unslash( $_POST['http_103_performance_admin'] ) ),
				'http_103_performance_admin'
			)
		) {
			exit( 403 );
		}

		if ( array_key_exists( 'button-enable', $_POST ) ) {
			$this->config->enabled = boolval( $_POST['button-enable'] );
		}
		if ( array_key_exists( 'button-regenerate', $_POST ) ) {
			$this->config->htaccess_generated = false;
		}
		if ( array_key_exists( 'button-metrics', $_POST ) ) {
			$this->config->collect_metrics = boolval( $_POST['button-metrics'] );
		}

		if (
			array_key_exists( 'button-enable', $_POST )
			&& ! boolval( $_POST['button-enable'] )
			&& $this->writer instanceof Writer
		) {
			add_action(
				'admin_init',
				function () {
					$this->writer?->write( '' );
				}
			);
			$this->config->htaccess_generated = false;
		}

		Config\Factory::save( $this->config );
	}

	/**
	 * If needed, generates .htaccess file.
	 */
	public function maybe_generate_htaccess(): void {
		if ( ! isset( $this->server ) || $this->server->get_name() !== Apache::NAME ) {
			return;
		}

		if ( $this->config->htaccess_generated ) {
			return;
		}

		if (
			! $this->crawler
			|| ! $this->writer
			|| ! $this->generator
		) {
			return;
		}

		$site_resources = $this->crawler->crawl();

		$this->config->htaccess_generated = $this->writer->write( $this->generator->get_text( $site_resources ) );
		$this->config->test_page          = $site_resources->get_pages()[0]->get_url();

		$this->config->htaccess_needs_regeneration = false;

		Config\Factory::save( $this->config );

		$this->htaccess_just_generated = true;

		wp_cache_delete( 'header_check_result', 'http_103' );
	}
}
