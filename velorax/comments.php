<?php
/**
 * Comments template.
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || post_password_required() ) {
	return;
}
?>
<section id="comments" class="nx-comments">
	<?php if ( have_comments() ) : ?>
		<h3 class="nx-comments-title">
			<?php
			printf(
				/* translators: %d: comment count */
				esc_html( _n( '%d Discussion Comment', '%d Discussion Comments', get_comments_number(), 'velorax' ) ),
				(int) get_comments_number()
			);
			?>
		</h3>
		<ol class="nx-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
