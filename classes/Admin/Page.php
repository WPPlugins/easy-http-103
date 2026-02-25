<?php
/**
 * Main plugin file for Easy HTTP 103.
 *
 * @package http-103
 */

namespace HTTP103\Admin;

use HTTP103\Htaccess\Generator;
use HTTP103\Htaccess\Writer;
use HTTP103\Output;
use HTTP103\Performance\Metrics;
use HTTP103\ProblemSolver\ProblemSolved;
use HTTP103\Resources\Crawler;
use HTTP103\Server\ServerInterface;
use HTTP103\Config;

/**
 * Admin page controller.
 */
class Page {
	/**
	 * Instance of a class implementing server interface.
	 *
	 * @var ServerInterface $server
	 */
	private ServerInterface $server;

	/**
	 * Instance of a class implementing ProblemSolved interface.
	 *
	 * @var ProblemSolved $solver
	 */
	public ProblemSolved $solver;

	/**
	 * Output checker instance or null.
	 *
	 * @var Output\Checker|null $checker
	 */
	private ?Output\Checker $checker;

	/**
	 * Crawler instance or null.
	 *
	 * @var Crawler|null $crawler
	 */
	private ?Crawler $crawler;

	/**
	 * .htaccess Generator instance or null.
	 *
	 * @var Generator|null $generator
	 */
	private ?Generator $generator;

	/**
	 * .htaccess Writer class or null.
	 *
	 * @var Writer|null $writer
	 */
	private ?Writer $writer;

	/**
	 * Config instance.
	 *
	 * @var Config\DTO $config
	 */
	private Config\DTO $config;

	/**
	 * Instance of Performance\Metrics.
	 *
	 * @var Metrics
	 */
	private Metrics $metrics;

	/**
	 * Has .htaccess been generated in this session?
	 *
	 * @var bool $generated_htaccess
	 */
	public bool $htaccess_just_generated = false;

	/**
	 * Gets the dependencies.
	 *
	 * @param ServerInterface     $server    Instance of a class implementing server interface.
	 * @param ProblemSolved       $solver    Instance of a class implementing ProblemSolved interface.
	 * @param Output\Checker|null $checker   Output checker instance or null.
	 * @param Crawler|null        $crawler   Crawler instance or null.
	 * @param Generator|null      $generator .htaccess Generator instance or null.
	 * @param Writer|null         $writer    .htaccess Writer class or null.
	 * @param Config\DTO          $config    Config instance.
	 * @param Metrics             $metrics   Performance\Metrics instance.
	 * @param bool                $htaccess_just_generated Has .htaccess been generated in this session.
	 */
	public function __construct(
		ServerInterface $server,
		ProblemSolved $solver,
		?Output\Checker $checker,
		?Crawler $crawler,
		?Generator $generator,
		?Writer $writer,
		Config\DTO $config,
		Metrics $metrics,
		bool $htaccess_just_generated
	) {
		$this->server                  = $server;
		$this->solver                  = $solver;
		$this->checker                 = $checker;
		$this->crawler                 = $crawler;
		$this->generator               = $generator;
		$this->writer                  = $writer;
		$this->config                  = $config;
		$this->metrics                 = $metrics;
		$this->htaccess_just_generated = $htaccess_just_generated;
	}


	/**
	 * Initializes admin page.
	 */
	public function init(): void {
		$this->register_admin_menu();
	}

	/**
	 * Registers the admin page for the plugin admin menu.
	 */
	public function register_admin_menu(): void {
		add_menu_page(
			'Easy HTTP 103 Early Hints',
			'Easy HTTP 103',
			'manage_options',
			'http-103-early-hints',
			array( $this, 'render' ),
			'dashicons-controls-skipforward',
		);
	}

	/**
	 * Renders the admin page.
	 */
	public function render(): void {
		include __DIR__ . '/../../templates/admin-page.php';
	}

	/**
	 * Render is server ready.
	 */
	public function render_is_ready(): string {
		return $this->server->is_ready() ? $this->render_yes_icon() : $this->render_no_icon();
	}

	/**
	 * Render if the server is known.
	 */
	public function render_is_known_server(): string {
		return $this->server->get_name() !== 'Unknown' ? $this->render_yes_icon() : $this->render_no_icon();
	}

	/**
	 * Render if the htt protocol is good.
	 */
	public function render_is_good_protocol(): string {
		return $this->server->is_good_protocol() ? $this->render_yes_icon() : $this->render_no_icon();
	}

	/**
	 * Render the yes icon.
	 */
	private function render_yes_icon(): string {
		return '<span class="dashicons dashicons-yes" style="color: green"></span>';
	}

	/**
	 * Render the no icon.
	 */
	private function render_no_icon(): string {
		return '<span class="dashicons dashicons-no" style="color: red"></span>';
	}

	/**
	 * Render the unknown (question mark) icon.
	 */
	private function render_unknown_icon(): string {
		return '<span class="dashicons dashicons-editor-help" style="color: orange"></span>';
	}

	/**
	 * Render a tri-state icon.
	 *
	 * @param bool|null $state State to render icon for.
	 */
	private function render_tri_state_icon( ?bool $state ): string {
		if ( true === $state ) {
			return $this->render_yes_icon();
		}
		if ( false === $state ) {
			return $this->render_no_icon();
		}
		return $this->render_unknown_icon();
	}

	/**
	 * Render if the http 103 header has been successfully sent.
	 */
	public function render_is_header_sent(): string {
		return $this->render_tri_state_icon( $this->checker->is_http_103_sent() );
	}

	/**
	 * Render if the server version is good.
	 */
	public function render_is_server_version_good(): string {
		return $this->render_tri_state_icon( $this->server->is_version_good() );
	}

	/**
	 * Render if the PHP SAPI is good.
	 */
	public function render_is_good_php_sapi(): string {
		return $this->server->is_good_php_sapi() ? $this->render_yes_icon() : $this->render_no_icon();
	}

	/**
	 * Get average FCP when HTTP 103 sending is disabled.
	 */
	public function get_average_fcp_disabled(): int {
		return absint( $this->metrics->get_performance_stats()->average_fcp_disabled );
	}

	/**
	 * Get average FCP when HTTP 103 sending is enabled.
	 */
	public function get_average_fcp_enabled(): int {
		return absint( $this->metrics->get_performance_stats()->average_fcp_enabled );
	}

	/**
	 * Get average LCP when HTTP 103 sending is disabled.
	 */
	public function get_average_lcp_disabled(): int {
		return absint( $this->metrics->get_performance_stats()->average_lcp_disabled );
	}

	/**
	 * Get average LCP when HTTP 103 sending is enabled.
	 */
	public function get_average_lcp_enabled(): int {
		return absint( $this->metrics->get_performance_stats()->average_lcp_enabled );
	}

	/**
	 * Get count of samples collected when HTTP 103 sending is disabled.
	 */
	public function get_count_disabled(): int {
		return $this->metrics->get_performance_stats()->count_disabled;
	}

	/**
	 * Get count of samples collected when HTTP 103 sending is enabled.
	 */
	public function get_count_enabled(): int {
		return $this->metrics->get_performance_stats()->count_enabled;
	}
}
