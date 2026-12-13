<?php
/**
 * Theme header template.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary-main">
	<?php esc_html_e( 'Skip to content', 'velorax' ); ?>
</a>

<header class="nx-header" id="site-header">
	<div class="nx-container nx-header-inner">
		<div class="nx-brand">
			<?php velorax_render_brand(); ?>
		</div>

		<nav class="nx-nav" id="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'velorax' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'nx-nav-list',
					'container'      => false,
					'fallback_cb'    => 'velorax_primary_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="nx-header-actions">
			<button type="button" class="nx-theme-toggle" id="nx-theme-toggle" aria-label="<?php esc_attr_e( 'Toggle color theme', 'velorax' ); ?>">
				<span class="nx-icon-sun"><?php echo velorax_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="nx-icon-moon"><?php echo velorax_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</button>

			<?php
			$cta_label = get_theme_mod( 'velorax_header_cta_label', __( 'Get Started', 'velorax' ) );
			$cta_url   = get_theme_mod( 'velorax_header_cta_url', '#pricing' );
			if ( $cta_label ) :
				?>
				<a class="nx-btn nx-btn-primary nx-btn-sm nx-header-cta" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( $cta_label ); ?>
					<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>

			<button type="button" class="nx-mobile-toggle" id="nx-mobile-toggle" aria-expanded="false" aria-controls="primary-navigation" aria-label="<?php esc_attr_e( 'Open navigation menu', 'velorax' ); ?>">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>
