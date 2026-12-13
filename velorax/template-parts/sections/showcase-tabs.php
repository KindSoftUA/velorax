<?php
/**
 * Interactive Product Showcase Tabs (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_showcase', true ) ) {
	return;
}
?>
<section class="nx-section nx-section-alt" id="showcase">
	<div class="nx-container">
		<div class="nx-section-head">
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_showcase_kicker', __( 'Platform Architecture', 'velorax' ) ) ); ?></span>
			<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_showcase_title', __( 'Built for builders, trusted by leadership.', 'velorax' ) ) ); ?></h2>
		</div>

		<div class="nx-tabs-wrapper" data-nx-tabs>
			<div class="nx-tab-buttons" role="tablist" aria-label="<?php esc_attr_e( 'Platform modules', 'velorax' ); ?>">
				<button type="button" class="nx-tab-btn is-active" role="tab" aria-selected="true" data-tab="workflows">
					<?php echo velorax_icon( 'spark' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( get_theme_mod( 'velorax_tab_1_label', __( 'Workflow Studio', 'velorax' ) ) ); ?></span>
				</button>
				<button type="button" class="nx-tab-btn" role="tab" aria-selected="false" data-tab="telemetry">
					<?php echo velorax_icon( 'globe' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( get_theme_mod( 'velorax_tab_2_label', __( 'Edge Telemetry', 'velorax' ) ) ); ?></span>
				</button>
				<button type="button" class="nx-tab-btn" role="tab" aria-selected="false" data-tab="sdk">
					<?php echo velorax_icon( 'code' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( get_theme_mod( 'velorax_tab_3_label', __( 'SDK & API', 'velorax' ) ) ); ?></span>
				</button>
			</div>

			<div class="nx-tab-panels">
				<div class="nx-tab-panel is-active" data-panel="workflows">
					<div class="nx-showcase-split">
						<div class="nx-showcase-copy">
							<h3><?php echo esc_html( get_theme_mod( 'velorax_tab_1_title', __( 'Versioned prompts & deterministic branching', 'velorax' ) ) ); ?></h3>
							<p><?php echo esc_html( get_theme_mod( 'velorax_tab_1_desc', __( 'Deploy prompt updates with canary rollouts, compare evaluation scores side-by-side, and roll back any regression in a single click.', 'velorax' ) ) ); ?></p>
							<ul class="nx-check-list">
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Git-synced prompt templates with instant diffs', 'velorax' ); ?></span></li>
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Automated regression eval suites on every PR', 'velorax' ); ?></span></li>
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Zero-downtime traffic splitting across model providers', 'velorax' ); ?></span></li>
							</ul>
						</div>
						<div class="nx-showcase-media">
							<img src="<?php echo esc_url( VELORAX_URI . '/assets/images/case-study-1.webp' ); ?>" alt="<?php esc_attr_e( 'Workflow Studio visualization', 'velorax' ); ?>">
						</div>
					</div>
				</div>

				<div class="nx-tab-panel" data-panel="telemetry" hidden>
					<div class="nx-showcase-split">
						<div class="nx-showcase-copy">
							<h3><?php echo esc_html( get_theme_mod( 'velorax_tab_2_title', __( 'Real-time observability across every trace', 'velorax' ) ) ); ?></h3>
							<p><?php echo esc_html( get_theme_mod( 'velorax_tab_2_desc', __( 'Inspect full token trees, tool latency, and semantic cache hit rates across 38 edge locations with OpenTelemetry export.', 'velorax' ) ) ); ?></p>
							<ul class="nx-check-list">
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Native Datadog, Grafana, and OTLP connectors', 'velorax' ); ?></span></li>
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Per-customer unit economics & margin tracking', 'velorax' ); ?></span></li>
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Live Slack & PagerDuty anomaly routing', 'velorax' ); ?></span></li>
							</ul>
						</div>
						<div class="nx-showcase-media">
							<img src="<?php echo esc_url( VELORAX_URI . '/assets/images/telemetry-network.webp' ); ?>" alt="<?php esc_attr_e( 'Edge Telemetry network visualization', 'velorax' ); ?>">
						</div>
					</div>
				</div>

				<div class="nx-tab-panel" data-panel="sdk" hidden>
					<div class="nx-showcase-split">
						<div class="nx-showcase-copy">
							<h3><?php echo esc_html( get_theme_mod( 'velorax_tab_3_title', __( 'Ship in 4 lines of strongly-typed code', 'velorax' ) ) ); ?></h3>
							<p><?php echo esc_html( get_theme_mod( 'velorax_tab_3_desc', __( 'Automatic retries, streaming SSE responses, and structured JSON schema enforcement out of the box.', 'velorax' ) ) ); ?></p>
							<ul class="nx-check-list">
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'First-class TypeScript, Python & Go clients', 'velorax' ); ?></span></li>
								<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php esc_html_e( 'Signed webhook events with idempotency keys', 'velorax' ); ?></span></li>
							</ul>
						</div>
						<div class="nx-code-window">
							<div class="nx-code-head">
								<span>workflow.ts</span>
								<button type="button" class="nx-copy-btn" data-copy-target="nx-sdk-snippet"><?php esc_html_e( 'Copy', 'velorax' ); ?></button>
							</div>
<pre id="nx-sdk-snippet"><code>import { Velorax } from '@velorax/sdk';

const nx = new Velorax({ apiKey: process.env.VELORAX_KEY });

const result = await nx.workflows.run('lead-enrichment', {
  domain: 'linearops.io',
  guardrails: ['pii-redact', 'schema-strict'],
});

console.log(result.metrics.latencyMs); // 24ms</code></pre>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
