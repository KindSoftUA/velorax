<?php
/**
 * Archive template for categories, tags, and dates.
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
			<h1 class="nx-page-title"><?php the_archive_title(); ?></h1>
			<?php the_archive_description( '<p class="nx-page-subtitle">', '</p>' ); ?>
		</div>
	</section>

	<section class="nx-section">
		<div class="nx-container">
			<?php if ( have_posts() ) : ?>
				<div class="nx-cards-grid nx-grid-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					?>
				</div>
				<div class="nx-pagination"><?php the_posts_pagination(); ?></div>
			<?php else : ?>
				<p><?php esc_html_e( 'No entries found in this archive.', 'velorax' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
