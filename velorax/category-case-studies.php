<?php
/**
 * Category Archive template for Case Studies (category slug: case-studies).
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
			<span class="nx-kicker"><?php esc_html_e( 'Customer Impact', 'velorax' ); ?></span>
			<h1 class="nx-page-title"><?php single_cat_title(); ?></h1>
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
						$client = get_post_meta( get_the_ID(), '_velorax_client_name', true );
						$metric = get_post_meta( get_the_ID(), '_velorax_key_metric', true );
						?>
						<article class="nx-case-card">
							<a class="nx-case-thumb" href="<?php the_permalink(); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'velorax-case-study' ); ?>
								<?php else : ?>
									<img src="<?php echo esc_url( VELORAX_URI . '/assets/images/case-study-1.webp' ); ?>" alt="<?php the_title_attribute(); ?>">
								<?php endif; ?>
								<?php if ( $metric ) : ?>
									<span class="nx-case-metric-badge"><?php echo esc_html( $metric ); ?></span>
								<?php endif; ?>
							</a>
							<div class="nx-case-body">
								<?php if ( $client ) : ?>
									<span class="nx-case-client"><?php echo esc_html( $client ); ?></span>
								<?php endif; ?>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="nx-pagination"><?php the_posts_pagination(); ?></div>
			<?php else : ?>
				<p><?php esc_html_e( 'No case studies published yet.', 'velorax' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
