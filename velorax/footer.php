<?php
/**
 * Theme footer template.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer class="nx-footer">
	<div class="nx-container">
		<div class="nx-footer-grid">
			<div class="nx-footer-brand">
				<?php velorax_render_brand(); ?>
				<p class="nx-footer-desc">
					<?php echo esc_html( get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : __( 'Autonomous AI workflows, live product telemetry, and developer-first infrastructure.', 'velorax' ) ); ?>
				</p>
				<div class="nx-footer-status">
					<span class="nx-status-dot"></span>
					<span><?php echo esc_html( get_theme_mod( 'velorax_footer_status', __( 'All Systems Operational · 99.99% SLA', 'velorax' ) ) ); ?></span>
				</div>
			</div>

			<div class="nx-footer-col">
				<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
					<?php dynamic_sidebar( 'footer-1' ); ?>
				<?php else : ?>
					<h4 class="footer-heading"><?php esc_html_e( 'Product', 'velorax' ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-product',
							'menu_class'     => 'nx-footer-links',
							'container'      => false,
							'fallback_cb'    => function() {
								echo '<ul class="nx-footer-links">';
								echo '<li><a href="' . esc_url( home_url( '/features/' ) ) . '">' . esc_html__( 'Features', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( home_url( '/pricing/' ) ) . '">' . esc_html__( 'Pricing Plans', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( velorax_get_case_studies_url() ) . '">' . esc_html__( 'Case Studies', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Blog', 'velorax' ) . '</a></li>';
								echo '</ul>';
							},
						)
					);
					?>
				<?php endif; ?>
			</div>

			<div class="nx-footer-col">
				<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				<?php else : ?>
					<h4 class="footer-heading"><?php esc_html_e( 'Company', 'velorax' ); ?></h4>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer-company',
							'menu_class'     => 'nx-footer-links',
							'container'      => false,
							'fallback_cb'    => function() {
								echo '<ul class="nx-footer-links">';
								echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">' . esc_html__( 'About Us', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( home_url( '/blog/' ) ) . '">' . esc_html__( 'Engineering Blog', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">' . esc_html__( 'Contact Sales', 'velorax' ) . '</a></li>';
								echo '<li><a href="' . esc_url( home_url( '/#faq' ) ) . '">' . esc_html__( 'FAQ', 'velorax' ) . '</a></li>';
								echo '</ul>';
							},
						)
					);
					?>
				<?php endif; ?>
			</div>

			<div class="nx-footer-col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h4 class="footer-heading"><?php echo esc_html( get_theme_mod( 'velorax_newsletter_heading', __( 'Stay in the loop', 'velorax' ) ) ); ?></h4>
					<p class="nx-footer-note"><?php echo esc_html( get_theme_mod( 'velorax_newsletter_note', __( 'Monthly product releases, benchmarks, and engineering notes.', 'velorax' ) ) ); ?></p>
					<?php
					global $wp;
					$nl_redirect = isset( $wp->request ) ? home_url( trailingslashit( $wp->request ) ) : home_url( '/' );
					$nl_status   = '';
					$nl_class    = '';
					if ( isset( $_GET['velorax_form'], $_GET['velorax_status'] ) && 'newsletter' === sanitize_key( wp_unslash( $_GET['velorax_form'] ) ) ) {
						$nl_ok     = 'success' === sanitize_key( wp_unslash( $_GET['velorax_status'] ) );
						$nl_class  = $nl_ok ? 'is-success' : 'is-error';
						$nl_status = $nl_ok
							? __( 'Subscribed! Thanks for joining our mailing list.', 'velorax' )
							: __( 'Please enter a valid email address.', 'velorax' );
					}
					?>
					<form class="nx-newsletter-wrap" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-nx-form="newsletter" data-nx-toast="<?php esc_attr_e( 'Subscribed! Thanks for joining our mailing list.', 'velorax' ); ?>">
						<input type="hidden" name="action" value="velorax_submit_form">
						<input type="hidden" name="form_type" value="newsletter">
						<input type="hidden" name="redirect_to" value="<?php echo esc_url( $nl_redirect ); ?>">
						<?php wp_nonce_field( 'velorax_form_nonce', 'nonce', false ); ?>
						<div class="nx-newsletter-form">
							<label class="screen-reader-text" for="nx-footer-email"><?php esc_html_e( 'Email address', 'velorax' ); ?></label>
							<input id="nx-footer-email" name="email" type="email" required placeholder="you@company.com">
							<input type="text" name="nx_website" class="screen-reader-text" tabindex="-1" autocomplete="off" aria-hidden="true">
							<button type="submit" class="nx-btn nx-btn-primary nx-btn-sm"><?php esc_html_e( 'Join', 'velorax' ); ?></button>
						</div>
						<div class="nx-form-status <?php echo esc_attr( $nl_class ); ?>" role="status" aria-live="polite"><?php echo esc_html( $nl_status ); ?></div>
					</form>
				<?php endif; ?>
			</div>
		</div>

		<div class="nx-footer-bottom">
			<div class="nx-footer-meta">
				<p class="nx-copyright">
					<?php echo esc_html( get_theme_mod( 'velorax_footer_copyright', __( '© 2026 Velorax Cloud Inc. Crafted for high-growth teams.', 'velorax' ) ) ); ?>
				</p>
				<?php if ( get_theme_mod( 'velorax_show_footer_credit', true ) ) : ?>
					<p class="nx-developer-credit">
						<?php esc_html_e( 'Designed by', 'velorax' ); ?>
						<a href="https://kindsoftua.com/" target="_blank" rel="noopener noreferrer">KindSoftUA</a>
					</p>
				<?php endif; ?>
			</div>
			<div class="nx-footer-legal">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-legal',
						'menu_class'     => 'nx-legal-links',
						'container'      => false,
						'fallback_cb'    => function() {
							echo '<ul class="nx-legal-links">';
							echo '<li><a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'Privacy', 'velorax' ) . '</a></li>';
							echo '<li><a href="' . esc_url( home_url( '/terms/' ) ) . '">' . esc_html__( 'Terms', 'velorax' ) . '</a></li>';
							echo '<li><a href="' . esc_url( home_url( '/security/' ) ) . '">' . esc_html__( 'Security', 'velorax' ) . '</a></li>';
							echo '</ul>';
						},
					)
				);
				?>
			</div>
		</div>
	</div>
</footer>

<div class="nx-toast" id="nx-toast" role="status" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
