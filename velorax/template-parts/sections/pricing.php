<?php
/**
 * Interactive Monthly / Annual Pricing Section (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_pricing', true ) ) {
	return;
}

$plan_defaults = array(
	1 => array(
		'name'     => __( 'Starter', 'velorax' ),
		'desc'     => __( 'For early-stage startups and indie builders shipping their first AI product.', 'velorax' ),
		'monthly'  => '29',
		'annual'   => '23',
		'cta'      => __( 'Start Free Trial', 'velorax' ),
		'url'      => home_url( '/contact/' ),
		'badge'    => '',
		'features' => "Up to 250,000 workflow runs / mo\n3 team seats & Git prompt sync\nReal-time trace inspector (7-day retention)\nCommunity & email support",
	),
	2 => array(
		'name'     => __( 'Growth', 'velorax' ),
		'desc'     => __( 'For scaling SaaS teams needing multi-region edge routing and evals.', 'velorax' ),
		'monthly'  => '99',
		'annual'   => '79',
		'cta'      => __( 'Upgrade to Growth', 'velorax' ),
		'url'      => home_url( '/contact/' ),
		'badge'    => __( 'Most Popular', 'velorax' ),
		'features' => "Up to 2.5M workflow runs / mo\nUnlimited team seats & RBAC roles\nSemantic edge caching & auto-fallback\n90-day telemetry & OTLP export\nPriority Slack channel support",
	),
	3 => array(
		'name'     => __( 'Enterprise', 'velorax' ),
		'desc'     => __( 'Dedicated VPC deployment, custom SLAs, and compliance guarantees.', 'velorax' ),
		'monthly'  => '349',
		'annual'   => '279',
		'cta'      => __( 'Contact Sales', 'velorax' ),
		'url'      => home_url( '/contact/' ),
		'badge'    => '',
		'features' => "Unlimited runs & dedicated cluster\nSOC 2 Type II, HIPAA & BAA signing\nSAML SSO & SCIM directory sync\n99.99% uptime SLA & solutions architect",
	),
);
?>
<section class="nx-section nx-section-alt" id="pricing">
	<div class="nx-container">
		<div class="nx-section-head">
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_pricing_kicker', __( 'Transparent Pricing', 'velorax' ) ) ); ?></span>
			<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_pricing_title', __( 'Predictable plans that scale with you.', 'velorax' ) ) ); ?></h2>
			<p class="nx-section-subtitle"><?php echo esc_html( get_theme_mod( 'velorax_pricing_subtitle', __( 'Start free for 14 days. No credit card required. Switch or cancel anytime.', 'velorax' ) ) ); ?></p>

			<div class="nx-billing-toggle" role="group" aria-label="<?php esc_attr_e( 'Billing interval', 'velorax' ); ?>">
				<span class="nx-billing-label is-active" data-billing-label="monthly"><?php esc_html_e( 'Monthly', 'velorax' ); ?></span>
				<button type="button" class="nx-switch" id="nx-billing-switch" role="switch" aria-checked="false" aria-label="<?php esc_attr_e( 'Toggle annual billing', 'velorax' ); ?>">
					<span class="nx-switch-thumb"></span>
				</button>
				<span class="nx-billing-label" data-billing-label="annual">
					<?php esc_html_e( 'Annual', 'velorax' ); ?>
					<span class="nx-save-badge"><?php esc_html_e( 'Save 20%', 'velorax' ); ?></span>
				</span>
			</div>
		</div>

		<div class="nx-pricing-grid">
			<?php
			foreach ( $plan_defaults as $i => $def ) :
				$name     = get_theme_mod( "velorax_plan_{$i}_name", $def['name'] );
				$desc     = get_theme_mod( "velorax_plan_{$i}_desc", $def['desc'] );
				$monthly  = get_theme_mod( "velorax_plan_{$i}_monthly", $def['monthly'] );
				$annual   = get_theme_mod( "velorax_plan_{$i}_annual", $def['annual'] );
				$cta      = get_theme_mod( "velorax_plan_{$i}_cta", $def['cta'] );
				$url      = get_theme_mod( "velorax_plan_{$i}_url", $def['url'] );
				$badge    = get_theme_mod( "velorax_plan_{$i}_badge", $def['badge'] );
				$raw_feat = get_theme_mod( "velorax_plan_{$i}_features", $def['features'] );
				$features = array_filter( array_map( 'trim', explode( "\n", $raw_feat ) ) );
				$featured = ! empty( $badge );
				?>
				<div class="nx-price-card <?php echo $featured ? 'is-featured' : ''; ?>">
					<?php if ( $badge ) : ?>
						<span class="nx-popular-badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<h3><?php echo esc_html( $name ); ?></h3>
					<p class="nx-price-desc"><?php echo esc_html( $desc ); ?></p>

					<div class="nx-price-amount">
						<span class="nx-currency">$</span>
						<span class="nx-price-num" data-monthly="<?php echo esc_attr( $monthly ); ?>" data-annual="<?php echo esc_attr( $annual ); ?>">
							<?php echo esc_html( $monthly ); ?>
						</span>
						<span class="nx-period"><?php esc_html_e( '/ month', 'velorax' ); ?></span>
					</div>

					<a class="nx-btn <?php echo $featured ? 'nx-btn-primary' : 'nx-btn-ghost'; ?> nx-btn-block" href="<?php echo esc_url( $url ); ?>">
						<?php echo esc_html( $cta ); ?>
					</a>

					<ul class="nx-price-features">
						<?php foreach ( $features as $feat ) : ?>
							<li><?php echo velorax_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $feat ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
