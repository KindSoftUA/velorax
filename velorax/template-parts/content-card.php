<?php
/**
 * Reusable post card template part.
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'nx-post-card' ); ?>>
	<a class="nx-post-thumb" href="<?php the_permalink(); ?>">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'velorax-card' ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( VELORAX_URI . '/assets/images/case-study-1.webp' ); ?>" alt="<?php the_title_attribute(); ?>">
		<?php endif; ?>
	</a>
	<div class="nx-post-body">
		<div class="nx-post-meta">
			<?php if ( ! empty( $categories ) ) : ?>
				<span class="nx-tag"><?php echo esc_html( $categories[0]->name ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( velorax_get_reading_time() ); ?></span>
		</div>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<div class="nx-post-author-row">
			<span><?php echo esc_html( get_the_date() ); ?></span>
			<span>·</span>
			<span><?php the_author(); ?></span>
		</div>
	</div>
</article>
