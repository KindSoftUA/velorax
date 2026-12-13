<?php
/**
 * Template Name: About & Studio
 *
 * Multi-page template combining editable About content with
 * Trusted Logos, Case Studies, Testimonials, and CTA Banner.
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
			<span class="nx-kicker"><?php esc_html_e( 'Company & Engineering', 'velorax' ); ?></span>
			<h1 class="nx-page-title"><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?>
				<p class="nx-page-subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	while ( have_posts() ) :
		the_post();
		if ( trim( get_the_content() ) !== '' ) :
			?>
			<section class="nx-section">
				<div class="nx-container nx-container-narrow">
					<div class="nx-prose"><?php the_content(); ?></div>
				</div>
			</section>
			<?php
		endif;
	endwhile;

	get_template_part( 'template-parts/sections/logos' );
	get_template_part( 'template-parts/sections/case-studies' );
	get_template_part( 'template-parts/sections/testimonials' );
	get_template_part( 'template-parts/sections/cta-banner' );
	?>
</main>
<?php
get_footer();
