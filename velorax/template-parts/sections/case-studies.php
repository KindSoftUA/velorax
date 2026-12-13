<?php
/**
 * Case Studies Showcase Section (editable heading/category via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_cases', true ) ) {
	return;
}

$cat_slug = sanitize_title( get_theme_mod( 'velorax_cases_cat', 'case-studies' ) );
$cases    = new WP_Query(
	array(
		'post_type'           => 'post',
		'category_name'       => $cat_slug,
		'posts_per_page'      => 3,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	)
);
?>
<section class="nx-section" id="case-studies">
	<div class="nx-container">
		<div class="nx-section-head nx-section-head-row">
			<div>
				<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_cases_kicker', __( 'Customer Impact', 'velorax' ) ) ); ?></span>
				<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_cases_title', __( 'Proven results across modern teams.', 'velorax' ) ) ); ?></h2>
			</div>
			<a class="nx-btn nx-btn-ghost" href="<?php echo esc_url( velorax_get_case_studies_url() ); ?>">
				<?php echo esc_html( get_theme_mod( 'velorax_cases_cta', __( 'Explore All Case Studies', 'velorax' ) ) ); ?>
				<?php echo velorax_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>

		<div class="nx-cards-grid nx-grid-3">
			<?php
			if ( $cases->have_posts() ) :
				while ( $cases->have_posts() ) :
					$cases->the_post();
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
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				$fallback_cases = array(
					array(
						'client' => 'LinearOps Inc.',
						'metric' => '+310% Pipeline Speed',
						'title'  => 'Automating enterprise onboarding with multi-agent verification',
						'desc'   => 'How LinearOps reduced manual compliance reviews from 4 days to 12 minutes globally.',
						'img'    => VELORAX_URI . '/assets/images/case-study-1.webp',
					),
					array(
						'client' => 'Quantix Cloud',
						'metric' => '-46% Inference Cost',
						'title'  => 'Scaling semantic caching across 18M daily developer queries',
						'desc'   => 'Migrating fragmented LLM gateways onto Velorax Edge Routing in two sprints.',
						'img'    => VELORAX_URI . '/assets/images/telemetry-network.webp',
					),
					array(
						'client' => 'Veloce FinTech',
						'metric' => '99.99% SLA Uptime',
						'title'  => 'Zero-PII real-time fraud scoring for European neo-banking',
						'desc'   => 'Deploying deterministic guardrails with sub-30ms inference across three regions.',
						'img'    => VELORAX_URI . '/assets/images/hero-dashboard.webp',
					),
				);
				foreach ( $fallback_cases as $item ) :
					?>
					<article class="nx-case-card">
						<a class="nx-case-thumb" href="<?php echo esc_url( velorax_get_case_studies_url() ); ?>">
							<img src="<?php echo esc_url( $item['img'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
							<span class="nx-case-metric-badge"><?php echo esc_html( $item['metric'] ); ?></span>
						</a>
						<div class="nx-case-body">
							<span class="nx-case-client"><?php echo esc_html( $item['client'] ); ?></span>
							<h3><a href="<?php echo esc_url( velorax_get_case_studies_url() ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h3>
							<p><?php echo esc_html( $item['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
