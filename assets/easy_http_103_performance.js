/**
 * Performance metrics collector.
 *
 * @package http-103
 */

/**
 * Performance metric collecting class.
 *
 * @var {Object} http_103_performance
 */
class PerformanceMetrics {
	constructor(reportCallback = null) {
		this.fcp            = null;
		this.lcp            = null;
		this.reportCallback = reportCallback;

		this.initFCP();
		this.initLCP();
	}

	initFCP() {
		const observer = new PerformanceObserver(
			list => {
				for (const entry of list.getEntries()) {
					if (entry.name === 'first-contentful-paint') {
						this.fcp = entry.startTime;
						this.report( 'fcp', this.fcp );
						observer.disconnect();
						break;
					}
				}
			}
		);
		observer.observe( { type: 'paint', buffered: true } );
	}

	initLCP() {
		const observer = new PerformanceObserver(
			list => {
				for (const entry of list.getEntries()) {
					this.lcp = entry.startTime;
				}
			}
		);

		observer.observe( { type: 'largest-contentful-paint', buffered: true } );

		const stop = () => {
			observer.disconnect();
			cleanupListeners();
			this.report( 'lcp', this.lcp );
		};

		const events = ['keydown', 'click', 'scroll', 'pointerdown'];

		const cleanupListeners = () => {
			events.forEach(	event => window.removeEventListener( event, stop, passiveOpts ) );
			document.removeEventListener( 'visibilitychange', onVisibilityChange );
		};

		const passiveOpts = { passive: true };
		events.forEach( event => window.addEventListener( event, stop, passiveOpts ) );

		const onVisibilityChange = () => {
			if (document.visibilityState === 'hidden') {
				stop();
			}
		};

		document.addEventListener( 'visibilitychange', onVisibilityChange );
	}


	report(metric, value) {
		if (value != null && typeof this.reportCallback === 'function') {
			this.reportCallback( metric, value );
		}
	}
}

const metrics = new PerformanceMetrics(
	(metric, value) => {
		// WP Should guarantee that this is available, but some sites do weird stuff, so check just in case.
		if ( !wp.ajax || !wp.ajax.post ) {
			return;
		}
		wp.ajax.post(
			'easy_http_103_log_performance_metric',
			{
				nonce: http_103_performance.nonce,
				metric: metric,
				value: value
			}
		);
	}
);
