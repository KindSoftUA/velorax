<?php
/**
 * Template Name: Full Width Canvas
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
		<div class="nx-container nx-section">
			<div class="nx-prose nx-prose-wide">
				<?php the_content(); ?>
			</div>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
