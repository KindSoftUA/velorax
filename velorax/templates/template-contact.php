<?php
/**
 * Template Name: Contact & Demo Request
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary-main" class="nx-main">
	<section class="nx-page-hero">
		<div class="nx-container">
			<?php velorax_breadcrumbs(); ?>
			<span class="nx-kicker"><?php esc_html_e( 'Contact Sales & Engineering', 'velorax' ); ?></span>
			<h1 class="nx-page-title"><?php the_title(); ?></h1>
			<p class="nx-page-subtitle"><?php esc_html_e( 'Schedule a tailored architecture walkthrough or request custom enterprise pricing.', 'velorax' ); ?></p>
		</div>
	</section>

	<section class="nx-section">
		<div class="nx-container nx-contact-grid">
			<div class="nx-contact-info">
				<h2><?php esc_html_e( 'Direct channels', 'velorax' ); ?></h2>
				<p><?php esc_html_e( 'Our solutions architects respond within 2 business hours across US and EU time zones.', 'velorax' ); ?></p>
				<div class="nx-contact-cards">
					<div class="nx-bento-card">
						<span class="nx-tag"><?php esc_html_e( 'Enterprise Sales', 'velorax' ); ?></span>
						<p><strong><?php echo esc_html( get_theme_mod( 'velorax_contact_display_email', 'sales@veloraxcloud.example' ) ); ?></strong></p>
					</div>
					<div class="nx-bento-card">
						<span class="nx-tag"><?php esc_html_e( 'Headquarters', 'velorax' ); ?></span>
						<p><?php echo esc_html( get_theme_mod( 'velorax_contact_address', '548 Market St, San Francisco, CA · Berlin · Warsaw' ) ); ?></p>
					</div>
				</div>
				<div class="nx-prose">
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				</div>
			</div>

			<div class="nx-contact-form-card">
				<?php
				$contact_status = '';
				$contact_class  = '';
				if ( isset( $_GET['velorax_form'], $_GET['velorax_status'] ) && 'contact' === sanitize_key( wp_unslash( $_GET['velorax_form'] ) ) ) {
					$ok             = 'success' === sanitize_key( wp_unslash( $_GET['velorax_status'] ) );
					$contact_class  = $ok ? 'is-success' : 'is-error';
					$contact_status = $ok
						? __( 'Request sent! We received your message and will reply shortly.', 'velorax' )
						: __( 'Unable to submit form. Please check your name and email.', 'velorax' );
				}
				?>
				<form class="nx-contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-nx-form="contact" data-nx-toast="<?php esc_attr_e( 'Request sent! We received your message and will reply shortly.', 'velorax' ); ?>">
					<input type="hidden" name="action" value="velorax_submit_form">
					<input type="hidden" name="form_type" value="contact">
					<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>">
					<?php wp_nonce_field( 'velorax_form_nonce', 'nonce', false ); ?>
					<input type="text" name="nx_website" class="screen-reader-text" tabindex="-1" autocomplete="off" aria-hidden="true">
					<div class="nx-field">
						<label for="nx-name"><?php esc_html_e( 'Full Name', 'velorax' ); ?></label>
						<input id="nx-name" name="name" type="text" required placeholder="Alex Morgan">
					</div>
					<div class="nx-field">
						<label for="nx-email"><?php esc_html_e( 'Work Email', 'velorax' ); ?></label>
						<input id="nx-email" name="email" type="email" required placeholder="alex@company.com">
					</div>
					<div class="nx-field">
						<label for="nx-team"><?php esc_html_e( 'Team Size', 'velorax' ); ?></label>
						<select id="nx-team" name="team_size">
							<option value="1-10 engineers">1–10 engineers</option>
							<option value="11-50 engineers">11–50 engineers</option>
							<option value="51-250 engineers">51–250 engineers</option>
							<option value="250+ enterprise">250+ enterprise</option>
						</select>
					</div>
					<div class="nx-field">
						<label for="nx-message"><?php esc_html_e( 'Project Notes', 'velorax' ); ?></label>
						<textarea id="nx-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about your latency, compliance, or volume goals...', 'velorax' ); ?>"></textarea>
					</div>
					<button type="submit" class="nx-btn nx-btn-primary nx-btn-block">
						<?php esc_html_e( 'Request Architecture Demo', 'velorax' ); ?>
					</button>
					<div class="nx-form-status <?php echo esc_attr( $contact_class ); ?>" role="status" aria-live="polite"><?php echo esc_html( $contact_status ); ?></div>
				</form>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
