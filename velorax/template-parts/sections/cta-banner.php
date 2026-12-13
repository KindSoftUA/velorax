<?php
/**
 * High-conversion Pre-Footer CTA Banner (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_cta', true ) ) {
	return;
}
?>
<section class="nx-section nx-cta-section">
	<div class="nx-container">
		<div class="nx-cta-box">
			<div class="nx-cta-glow" aria-hidden="true"></div>
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_cta_kicker', __( 'Ready to launch?', 'velorax' ) ) ); ?></span>
			<h2><?php echo esc_html( get_theme_mod( 'velorax_cta_title', __( 'Build your next flagship product on Velorax.', 'velorax' ) ) ); ?></h2>
			<p><?php echo esc_html( get_theme_mod( 'velorax_cta_subtitle', __( 'Deploy in minutes with clean documentation, 3 niche demo presets, and enterprise-grade performance out of the box.', 'velorax' ) ) ); ?></p>
			<div class="nx-cta-actions">
				<a class="nx-btn nx-btn-primary nx-btn-lg" href="<?php echo esc_url( get_theme_mod( 'velorax_cta_btn1_url', home_url( '/pricing/' ) ) ); ?>">
					<?php echo esc_html( get_theme_mod( 'velorax_cta_btn1_text', __( 'Start 14-Day Free Trial', 'velorax' ) ) ); ?>
					<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a class="nx-btn nx-btn-ghost nx-btn-lg" href="<?php echo esc_url( get_theme_mod( 'velorax_cta_btn2_url', home_url( '/contact/' ) ) ); ?>">
					<?php echo esc_html( get_theme_mod( 'velorax_cta_btn2_text', __( 'Talk to Engineering', 'velorax' ) ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
