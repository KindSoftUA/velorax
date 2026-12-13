<?php
/**
 * Latest Blog Posts Grid on Front Page (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_latest_posts', true ) ) {
	return;
}

$latest_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	)
);
?>
<section class="nx-section">
	<div class="nx-container">
		<div class="nx-section-head nx-section-head-row">
			<div>
				<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_blog_kicker', __( 'Engineering Journal', 'velorax' ) ) ); ?></span>
				<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_blog_title', __( 'Latest insights & architecture notes.', 'velorax' ) ) ); ?></h2>
			</div>
			<a class="nx-btn nx-btn-ghost" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) ); ?>">
				<?php esc_html_e( 'Read All Articles', 'velorax' ); ?>
				<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="nx-cards-grid nx-grid-3">
			<?php
			if ( $latest_posts->have_posts() ) :
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				wp_reset_postdata();
			else :
				$demo_articles = array(
					array(
						'cat'   => 'Architecture',
						'read'  => '6 min read',
						'title' => 'Designing Deterministic Fallback Chains for Multi-LLM Gateways',
						'desc'  => 'How circuit breakers and semantic caching keep p95 latency under 30ms during provider brownouts.',
						'img'   => VELORAX_URI . '/assets/images/telemetry-network.webp',
					),
					array(
						'cat'   => 'Product',
						'read'  => '4 min read',
						'title' => 'Introducing Velorax 2.4: Live Canary Prompt Deployments',
						'desc'  => 'Ship prompt revisions with automated eval gates and traffic splitting right from your CI pipeline.',
						'img'   => VELORAX_URI . '/assets/images/hero-dashboard.webp',
					),
					array(
						'cat'   => 'Security',
						'read'  => '5 min read',
						'title' => 'Zero-Trust PII Redaction at the Inference Edge',
						'desc'  => 'A deep dive into sub-millisecond token masking before payloads ever leave your compliance boundary.',
						'img'   => VELORAX_URI . '/assets/images/case-study-1.webp',
					),
				);
				foreach ( $demo_articles as $art ) :
					?>
					<article class="nx-post-card">
						<a class="nx-post-thumb" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">
							<img src="<?php echo esc_url( $art['img'] ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>">
						</a>
						<div class="nx-post-body">
							<div class="nx-post-meta">
								<span class="nx-tag"><?php echo esc_html( $art['cat'] ); ?></span>
								<span><?php echo esc_html( $art['read'] ); ?></span>
							</div>
							<h3><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php echo esc_html( $art['title'] ); ?></a></h3>
							<p><?php echo esc_html( $art['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
