<?php
/**
 * Bento Grid Features Section (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_features', true ) ) {
	return;
}

$defaults = array(
	1 => array( 'nx-bento-wide', 'cpu', __( 'Core Engine', 'velorax' ), __( 'Autonomous Multi-Agent Pipelines', 'velorax' ), __( 'Chain specialized reasoning models, deterministic webhooks, and human-in-the-loop approvals inside a visual DAG canvas with full replay history.', 'velorax' ), '3.8x faster release cycles' ),
	2 => array( '', 'zap', __( 'Performance', 'velorax' ), __( 'Sub-30ms Edge Routing', 'velorax' ), __( 'Intelligent model fallback and semantic caching across 38 global PoPs ensure zero cold starts.', 'velorax' ), '28ms p95 latency' ),
	3 => array( '', 'shield', __( 'Governance', 'velorax' ), __( 'SOC 2 Type II & PII Guardrails', 'velorax' ), __( 'Automatic redaction, role-based access control, and immutable audit logs built into every API call.', 'velorax' ), 'Zero data retention' ),
	4 => array( '', 'layers', __( 'Observability', 'velorax' ), __( 'Real-Time Cost & Token Telemetry', 'velorax' ), __( 'Attribute spend per tenant, workflow, or feature flag with anomaly alerts before budgets spike.', 'velorax' ), '-42% inference spend' ),
	5 => array( 'nx-bento-wide', 'code', __( 'Developer Experience', 'velorax' ), __( 'Type-Safe SDKs & Instant Webhooks', 'velorax' ), __( 'Drop into TypeScript, Python, or Go in under five minutes. Local CLI sandboxing mirrors production environments down to every prompt version.', 'velorax' ), 'npm i @velorax/sdk' ),
);
?>
<section class="nx-section" id="features">
	<div class="nx-container">
		<div class="nx-section-head">
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_features_kicker', __( 'Capabilities', 'velorax' ) ) ); ?></span>
			<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_features_title', __( 'Everything required to ship production AI.', 'velorax' ) ) ); ?></h2>
			<p class="nx-section-subtitle"><?php echo esc_html( get_theme_mod( 'velorax_features_subtitle', __( 'Replace brittle glue scripts and fragmented monitoring dashboards with a cohesive engineering platform.', 'velorax' ) ) ); ?></p>
		</div>

		<div class="nx-bento-grid">
			<?php foreach ( $defaults as $i => $item ) : ?>
				<article class="nx-bento-card <?php echo esc_attr( $item[0] ); ?>">
					<div class="nx-bento-top">
						<span class="nx-icon-box"><?php echo velorax_icon( $item[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="nx-tag"><?php echo esc_html( get_theme_mod( "velorax_feat_{$i}_tag", $item[2] ) ); ?></span>
					</div>
					<h3><?php echo esc_html( get_theme_mod( "velorax_feat_{$i}_title", $item[3] ) ); ?></h3>
					<p><?php echo esc_html( get_theme_mod( "velorax_feat_{$i}_desc", $item[4] ) ); ?></p>
					<div class="nx-bento-foot">
						<code><?php echo esc_html( get_theme_mod( "velorax_feat_{$i}_stat", $item[5] ) ); ?></code>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
