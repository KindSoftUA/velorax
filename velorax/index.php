<?php
/**
 * Main blog index template.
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
			<span class="nx-kicker"><?php esc_html_e( 'Editorial & Engineering', 'velorax' ); ?></span>
			<h1 class="nx-page-title">
				<?php
				if ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Insights, Guides & Release Notes', 'velorax' );
				}
				?>
			</h1>
			<p class="nx-page-subtitle"><?php esc_html_e( 'Deep dives on distributed AI systems, product craft, and modern developer tooling.', 'velorax' ); ?></p>
		</div>
	</section>

	<section class="nx-section">
		<div class="nx-container nx-content-with-sidebar">
			<div class="nx-primary-col">
				<?php if ( have_posts() ) : ?>
					<div class="nx-cards-grid nx-grid-2">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						?>
					</div>
					<div class="nx-pagination">
						<?php
						the_posts_pagination(
							array(
								'mid_size'  => 2,
								'prev_text' => esc_html__( '← Previous', 'velorax' ),
								'next_text' => esc_html__( 'Next →', 'velorax' ),
							)
						);
						?>
					</div>
				<?php else : ?>
					<div class="nx-empty-state">
						<h2><?php esc_html_e( 'Nothing published yet', 'velorax' ); ?></h2>
						<p><?php esc_html_e( 'Import the demo content or publish your first post to see articles here.', 'velorax' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( is_active_sidebar( 'sidebar-main' ) ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
