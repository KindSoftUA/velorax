<?php
/**
 * 404 Not Found template.
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary-main" class="nx-main">
	<section class="nx-section nx-404-section">
		<div class="nx-container nx-container-narrow nx-text-center">
			<span class="nx-kicker">404</span>
			<h1 class="nx-page-title"><?php esc_html_e( 'Endpoint not found.', 'velorax' ); ?></h1>
			<p class="nx-page-subtitle"><?php esc_html_e( 'The page you requested has moved or no longer exists. Try searching or return to the homepage.', 'velorax' ); ?></p>
			<div class="nx-search-inline">
				<?php get_search_form(); ?>
			</div>
			<p style="margin-top:2rem;">
				<a class="nx-btn nx-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Homepage', 'velorax' ); ?>
				</a>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
