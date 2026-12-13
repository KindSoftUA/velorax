<?php
/**
 * Single blog post template.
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
		$categories = get_the_category();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'nx-single-article' ); ?>>
			<header class="nx-article-header">
				<div class="nx-container nx-container-narrow">
					<?php velorax_breadcrumbs(); ?>
					<div class="nx-post-meta">
						<?php if ( ! empty( $categories ) ) : ?>
							<span class="nx-tag"><?php echo esc_html( $categories[0]->name ); ?></span>
						<?php endif; ?>
						<span><?php echo esc_html( get_the_date() ); ?></span>
						<span>·</span>
						<span><?php echo esc_html( velorax_get_reading_time() ); ?></span>
					</div>
					<h1 class="nx-article-title"><?php the_title(); ?></h1>
					<div class="nx-article-author">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 44 ); ?>
						<div>
							<strong><?php the_author(); ?></strong>
							<span><?php echo esc_html( get_the_author_meta( 'description' ) ? wp_trim_words( get_the_author_meta( 'description' ), 12 ) : __( 'Engineering Team', 'velorax' ) ); ?></span>
						</div>
					</div>
				</div>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="nx-container">
					<figure class="nx-article-cover">
						<?php the_post_thumbnail( 'full' ); ?>
					</figure>
				</div>
			<?php endif; ?>

			<div class="nx-container nx-container-narrow">
				<div class="nx-prose">
					<?php
					the_content();
					wp_link_pages(
						array(
							'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'velorax' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>

				<?php if ( has_tag() ) : ?>
					<div class="nx-tag-list">
						<?php the_tags( '', '' ); ?>
					</div>
				<?php endif; ?>

				<nav class="nx-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'velorax' ); ?>">
					<div class="nx-post-nav-prev"><?php previous_post_link( '%link', '← %title' ); ?></div>
					<div class="nx-post-nav-next"><?php next_post_link( '%link', '%title →' ); ?></div>
				</nav>

				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
