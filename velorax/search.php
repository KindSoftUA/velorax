<?php
/**
 * Search Results template.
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
			<h1 class="nx-page-title">
				<?php
				/* translators: %s: search query */
				printf( esc_html__( 'Search results for: %s', 'velorax' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
				?>
			</h1>
			<div class="nx-search-inline">
				<?php get_search_form(); ?>
			</div>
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
				<p><?php esc_html_e( 'No matching results found. Try a broader keyword.', 'velorax' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
