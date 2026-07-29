<?php
/**
 * Admin page template.
 *
 * @package http-103
 * @var HTTP103\Admin\Page $this
 */

use HTTP103\Server\Apache;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap http103-admin-page">
	<style>
		/* Scoped, responsive layout for cards on this plugin page only */
		.http103-admin-page .cards-row {
			display: flex;
			flex-wrap: wrap;
			gap: 16px;
			align-items: stretch;
			margin: 16px 0; /* vertical spacing between rows */
		}
		.http103-admin-page .cards-row .card {
			flex: 1 1 320px; /* grow, shrink, base width */
			margin: 0; /* override WP .card default margins to let gap control spacing */
			max-width: 100%;
			box-sizing: border-box;
		}
		@media (max-width: 600px) {
			.http103-admin-page .cards-row .card {
				flex-basis: 100%;
			}
		}
	</style>

	<h1 class="wp-heading-inline"><?php esc_html_e( 'Easy HTTP 103 Early Hints', 'easy-http-103' ); ?></h1>

	<!-- Top cards row -->
	<div class="cards-row">
		<!-- Checklist -->
		<div class="card">
			<h2><?php esc_html_e( 'Server status checklist', 'easy-http-103' ); ?></h2>
			<p>
				<?php
				printf(
					// translators: Is everything ready for HTTP 103 headers? Placeholder is for a checkmark or an x.
					esc_html__( 'Ready for HTTP 103: %s', 'easy-http-103' ),
					wp_kses_post( $this->render_is_ready() )
				)
				?>
			</p>
			<p>
				<?php
				printf(
					// translators: Server name. Placeholders are for the name and checkmark.
					esc_html__( 'Server: %1$s %2$s', 'easy-http-103' ),
					esc_html( $this->get_server()->get_name() ),
					wp_kses_post( $this->render_is_known_server() )
				)
				?>
			</p>
			<p>
				<?php
				printf(
					// translators: Server version. Placeholders are for the name and checkmark.
					esc_html__( 'Server version: %1$s %2$s', 'easy-http-103' ),
					esc_html( $this->get_server()->get_version() ),
					wp_kses_post( $this->render_is_server_version_good() )
				)
				?>
			</p>
			<p>
				<?php
				printf(
					// translators: HTTP protocol version. Placeholders are for the version and checkmark.
					esc_html__( 'HTTP protocol: %1$s %2$s', 'easy-http-103' ),
					esc_html( $this->get_server()->get_protocol() ),
					wp_kses_post( $this->render_is_good_protocol() )
				)
				?>
			</p>
			<p>
				<?php
				printf(
					// translators: PHP SAPI version. Placeholders are for the version and checkmark.
					esc_html__( 'PHP SAPI: %1$s %2$s', 'easy-http-103' ),
					esc_html( $this->get_server()->get_php_sapi() ),
					wp_kses_post( $this->render_is_good_php_sapi() )
				)
				?>
			</p>
			<?php if ( $this->get_checker() ) : ?>
				<p>
					<?php
					printf(
						// translators: Has HTTP 103 header been sent? Placeholder is for checkmark.
						esc_html__( 'HTTP 103 header sent: %s', 'easy-http-103' ),
						wp_kses_post( $this->render_is_header_sent() )
					)
					?>
				</p>
			<?php endif; ?>
		</div>
	</div><!-- /.cards-row -->

	<!-- 2nd cards row -->
	<div class="cards-row">
		<!-- HTTP 103 sending enabling or problem solver -->
		<div class="card">
			<?php if ( $this->get_server()->is_ready() ) : ?>
				<form name="enable" method="post" action="">
					<?php wp_nonce_field( 'http_103_performance_admin', 'http_103_performance_admin' ); ?>
					<?php if ( $this->get_config()->enabled ) : ?>
						<h2><?php esc_html_e( 'HTTP 103 Early Hints are enabled', 'easy-http-103' ); ?></h2>
						<?php if ( $this->get_server()->get_name() === Apache::NAME ) : ?>
						<p>
							<?php
							printf(
								// translators: Placeholders are for HTML.
								esc_html__(
									'If you have added more pages to your site, click the %1$sRegenerate .htaccess%2$s button to prepare early hints for these new pages.',
									'easy-http-103'
								),
								'<strong>',
								'</strong>'
							)
							?>
						</p>
						<?php endif; ?>
						<button class="button button-secondary" name="button-enable" type="submit" value="0" onclick="this.props.disabled = true;">
							<?php esc_html_e( 'Disable', 'easy-http-103' ); ?>
						</button>
						<?php if ( $this->get_server()->get_name() === Apache::NAME ) : ?>
						<button class="button button-primary" name="button-regenerate" type="submit" value="1" onclick="this.props.disabled = true;">
							<?php esc_html_e( 'Regenerate .htaccess', 'easy-http-103' ); ?>
						</button>
						<?php endif; ?>
					<?php else : ?>
						<h2><?php esc_html_e( 'Enable HTTP 103 header sending', 'easy-http-103' ); ?></h2>
						<p>
							<?php echo wp_kses_post( $this->get_server()->enablement_approach_text() ); ?>
						</p>
						<button class="button button-primary" name="button-enable" type="submit" value="1" onclick="this.props.disabled = true;">
							<?php esc_html_e( 'Enable', 'easy-http-103' ); ?>
						</button>
					<?php endif; ?>
				</form>
				<!-- Problem solver -->
			<?php else : ?>
				<h2><?php esc_html_e( 'Problem solver', 'easy-http-103' ); ?></h2>
				<p><?php echo wp_kses_post( $this->solver->get_advice() ); ?></p>
			<?php endif; ?>
		</div>

		<!-- Performance metrics -->
		<div class="card">
			<form name="metrics" method="post" action="">
				<?php wp_nonce_field( 'http_103_performance_admin', 'http_103_performance_admin' ); ?>
				<?php if ( $this->get_config()->collect_metrics ) : ?>
					<h2><?php esc_html_e( 'Metrics collection is enabled', 'easy-http-103' ); ?></h2>
					<p>
						<?php
						printf(
							// translators: placeholders are for the numbers.
							esc_html__(
								'Currently collected %1$d samples with HTTP 103 Early Hints disabled and %2$d samples with it enabled. For statistics to be relevant, a large enough sample size should be collected (at least a 1000 each).',
								'easy-http-103'
							),
							absint( $this->get_count_disabled() ),
							absint( $this->get_count_enabled() )
						)
						?>
					</p>
					<p>
						<?php
						esc_html_e(
							'Keep in mind that collecting metrics itself has a (very small) impact on performance, so you might want to disable this once you have a good understanding of HTTP 103 Early Hints impact.',
							'easy-http-103'
						)
						?>
					</p>
					<button class="button button-primary" name="button-metrics" type="submit" value="0" onclick="this.props.disabled = true;">
						<?php esc_html_e( 'Disable', 'easy-http-103' ); ?>
					</button>
				<?php else : ?>
					<h2><?php esc_html_e( 'Metrics collection is disabled', 'easy-http-103' ); ?></h2>
					<p>
						<?php
						esc_html_e(
							'Enable to measure two key parameters that HTTP 103 Early Hints should improve: First Contentful Paint and Largest Contentful Paint - performance metrics that measure the time it takes for the browser to render the first and largest bit of content for the user.',
							'easy-http-103'
						)
						?>
					</p>
					<button class="button button-primary" name="button-metrics" type="submit" value="1" onclick="this.props.disabled = true;">
						<?php esc_html_e( 'Enable', 'easy-http-103' ); ?>
					</button>
				<?php endif; ?>
			</form>
			<br/>
			<table>
				<thead>
				<tr>
					<th colspan="2" style="border: 1px solid">
						<?php esc_html_e( 'Average disabled', 'easy-http-103' ); ?>
					</th>
					<th colspan="2" style="border: 1px solid">
						<?php esc_html_e( 'Average enabled', 'easy-http-103' ); ?>
					</th>
				</tr>
				<tr>
					<th style="border: 1px solid"><?php esc_html_e( 'FCP', 'easy-http-103' ); ?></th>
					<th style="border: 1px solid"><?php esc_html_e( 'LCP', 'easy-http-103' ); ?></th>
					<th style="border: 1px solid"><?php esc_html_e( 'FCP', 'easy-http-103' ); ?></th>
					<th style="border: 1px solid"><?php esc_html_e( 'LCP', 'easy-http-103' ); ?></th>
				</tr>
				</thead>
				<tbody>
				<tr>
					<td style="border: 1px solid; text-align: right">
						<?php
						printf(
						// translators: placeholder is for the number in milliseconds.
							esc_html__( '%d ms', 'easy-http-103' ),
							absint( $this->get_average_fcp_disabled() )
						);
						?>
					</td>
					<td style="border: 1px solid; text-align: right">
						<?php
						printf(
						// translators: placeholder is for the number in milliseconds.
							esc_html__( '%d ms', 'easy-http-103' ),
							absint( $this->get_average_lcp_disabled() )
						);
						?>
					</td>
					<td style="border: 1px solid; text-align: right">
						<?php
						printf(
						// translators: placeholder is for the number in milliseconds.
							esc_html__( '%d ms', 'easy-http-103' ),
							absint( $this->get_average_fcp_enabled() )
						);
						?>
					</td>
					<td style="border: 1px solid; text-align: right">
						<?php
						printf(
						// translators: placeholder is for the number in milliseconds.
							esc_html__( '%d ms', 'easy-http-103' ),
							absint( $this->get_average_lcp_enabled() )
						);
						?>
					</td>
				</tr>
				</tbody>
			</table>
		</div>
	</div>

	<!-- 3rd cards row -->
	<?php if ( $this->get_config()->enabled && ! $this->get_checker()?->is_http_103_sent() ) : ?>
		<div class="cards-row">
			<!-- After enablement problem solver -->
			<div class="card">
				<h2><?php esc_html_e( 'After enablement problem solver', 'easy-http-103' ); ?></h2>
				<p><?php echo wp_kses_post( $this->solver->get_advice() ); ?></p>
			</div>
		</div>
	<?php endif; ?>

	<!-- .htaccess generated (or not) notice -->
	<?php if ( $this->htaccess_just_generated ) : ?>
		<?php if ( $this->get_config()->htaccess_generated ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong><?php esc_html_e( 'Write to .htaccess:', 'easy-http-103' ); ?></strong></p>
				<p>
					<?php
					printf(
					// translators: placeholders are for the numbers.
						esc_html__( 'Total pages processed: %1$d out of %2$d.', 'easy-http-103' ),
						absint( $this->get_crawler()?->crawl()->count() ),
						absint( $this->get_crawler()?->get_total_frontend_pages() )
					);
					?>
				</p>
				<p><?php esc_html_e( 'Write to .htaccess successful!', 'easy-http-103' ); ?></p>
			</div>
		<?php else : ?>
			<div class="notice notice-error is-dismissible">
				<p><strong><?php esc_html_e( 'Write to .htaccess:', 'easy-http-103' ); ?></strong></p>
				<p><?php esc_html_e( 'Write to .htaccess failed! Please check filesystem permissions and try again.', 'easy-http-103' ); ?></p>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<!-- .htaccess needs to be regenerated notice -->
	<?php if ( $this->get_config()->htaccess_needs_regeneration ) : ?>
		<div class="notice notice-warning is-dismissible">
			<p>
				<?php
				esc_html_e(
					'There are new pages on the site, and .htaccess needs to be regenerated.',
					'easy-http-103'
				);
				?>
			</p>
		</div>
	<?php endif; ?>
</div>
