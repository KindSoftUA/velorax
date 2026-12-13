<?php
/**
 * Standard Page template.
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="primary-main" class="nx-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<section class="nx-page-hero">
			<div class="nx-container nx-container-narrow">
				<?php velorax_breadcrumbs(); ?>
				<h1 class="nx-page-title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="nx-section">
			<div class="nx-container nx-container-narrow">
				<div class="nx-prose">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
