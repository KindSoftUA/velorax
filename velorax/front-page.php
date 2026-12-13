<?php
/**
 * Front Page template for Velorax SaaS & AI Flagship Landing Page.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary-main" class="nx-main">
	<?php
	$homepage_mode = get_theme_mod( 'velorax_homepage_mode', 'sections' );
	if ( 'blocks' === $homepage_mode && have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<div class="nx-container nx-section">
				<div class="nx-prose nx-prose-wide">
					<?php the_content(); ?>
				</div>
			</div>
			<?php
		endwhile;
	else :
		get_template_part( 'template-parts/sections/hero' );
		get_template_part( 'template-parts/sections/logos' );
		get_template_part( 'template-parts/sections/features-bento' );
		get_template_part( 'template-parts/sections/showcase-tabs' );
		get_template_part( 'template-parts/sections/case-studies' );
		get_template_part( 'template-parts/sections/pricing' );
		get_template_part( 'template-parts/sections/testimonials' );
		get_template_part( 'template-parts/sections/faq' );
		get_template_part( 'template-parts/sections/latest-posts' );
		get_template_part( 'template-parts/sections/cta-banner' );
	endif;
	?>
</main>

<?php
get_footer();
