<?php
/**
 * Homepage Hero section (fully editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_hero', true ) ) {
	return;
}

$badge          = get_theme_mod( 'velorax_hero_badge', __( 'Velorax AI Engine 2.4 is live', 'velorax' ) );
$title          = get_theme_mod( 'velorax_hero_title', __( 'Ship autonomous workflows at enterprise velocity.', 'velorax' ) );
$subtitle       = get_theme_mod( 'velorax_hero_subtitle', __( 'Orchestrate AI agents, real-time telemetry, and customer pipelines from one unified control plane designed for modern product teams.', 'velorax' ) );
$cta_text       = get_theme_mod( 'velorax_hero_cta_text', __( 'Start Free Trial', 'velorax' ) );
$cta_url        = get_theme_mod( 'velorax_hero_cta_url', home_url( '/pricing/' ) );
$secondary_text = get_theme_mod( 'velorax_hero_secondary_text', __( 'Book Live Demo', 'velorax' ) );
$secondary_url  = get_theme_mod( 'velorax_hero_secondary_url', home_url( '/contact/' ) );
$hero_img       = get_theme_mod( 'velorax_hero_image', '' );
$hero_img_url   = $hero_img ? $hero_img : VELORAX_URI . '/assets/images/hero-dashboard.webp';

$stat_defaults = array(
	1 => array( '14,000+', __( 'Active engineering teams', 'velorax' ) ),
	2 => array( '99.99%', __( 'Global edge uptime SLA', 'velorax' ) ),
	3 => array( '< 28ms', __( 'Median inference latency', 'velorax' ) ),
);
?>
<section class="nx-hero">
	<div class="nx-hero-glow" aria-hidden="true"></div>
	<div class="nx-grid-bg" aria-hidden="true"></div>

	<div class="nx-container nx-hero-container">
		<div class="nx-hero-content">
			<?php if ( $badge ) : ?>
				<div class="nx-eyebrow-pill">
					<span class="nx-pill-dot"></span>
					<span><?php echo esc_html( $badge ); ?></span>
					<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

			<h1 class="nx-hero-title">
				<?php echo esc_html( $title ); ?>
			</h1>

			<p class="nx-hero-subtitle">
				<?php echo esc_html( $subtitle ); ?>
			</p>

			<div class="nx-hero-actions">
				<?php if ( $cta_text ) : ?>
					<a class="nx-btn nx-btn-primary nx-btn-lg" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_text ); ?>
						<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
				<?php if ( $secondary_text ) : ?>
					<a class="nx-btn nx-btn-ghost nx-btn-lg" href="<?php echo esc_url( $secondary_url ); ?>">
						<?php echo esc_html( $secondary_text ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="nx-hero-proof">
				<?php foreach ( $stat_defaults as $i => $def ) : ?>
					<?php if ( $i > 1 ) : ?>
						<div class="nx-proof-sep" aria-hidden="true"></div>
					<?php endif; ?>
					<div class="nx-proof-item">
						<strong><?php echo esc_html( get_theme_mod( "velorax_hero_stat_{$i}_val", $def[0] ) ); ?></strong>
						<span><?php echo esc_html( get_theme_mod( "velorax_hero_stat_{$i}_label", $def[1] ) ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="nx-hero-visual">
			<div class="nx-dashboard-frame">
				<div class="nx-window-bar">
					<div class="nx-window-dots">
						<span></span><span></span><span></span>
					</div>
					<div class="nx-window-url">app.velorax.cloud/workspace/prod-cluster</div>
					<div class="nx-window-badge">LIVE</div>
				</div>
				<div class="nx-dashboard-media">
					<img src="<?php echo esc_url( $hero_img_url ); ?>" alt="<?php esc_attr_e( 'Velorax AI Orchestration Control Plane', 'velorax' ); ?>" loading="eager">
					<div class="nx-float-metric nx-float-left">
						<span class="nx-metric-label"><?php esc_html_e( 'Throughput', 'velorax' ); ?></span>
						<strong class="nx-metric-val">48.2k req/s</strong>
						<span class="nx-metric-delta">+24.6%</span>
					</div>
					<div class="nx-float-metric nx-float-right">
						<span class="nx-metric-label"><?php esc_html_e( 'Agent Accuracy', 'velorax' ); ?></span>
						<strong class="nx-metric-val">99.4%</strong>
						<span class="nx-metric-delta"><?php esc_html_e( 'Verified', 'velorax' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
