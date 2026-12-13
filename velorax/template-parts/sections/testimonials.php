<?php
/**
 * Customer Testimonials Section (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_testimonials', true ) ) {
	return;
}

$quote_defaults = array(
	1 => array(
		__( '“Velorax cut our AI pipeline latency by 64% in the first week. Having evals, guardrails, and cost attribution in one place completely transformed how our squad ships.”', 'velorax' ),
		'Elena Rostova',
		__( 'VP of Engineering, LinearOps', 'velorax' ),
	),
	2 => array(
		__( '“We migrated off three separate orchestration tools onto Velorax. Our deployment cadence doubled while monthly token spend dropped by over forty percent.”', 'velorax' ),
		'Marcus Chen',
		__( 'CTO, Quantix Cloud', 'velorax' ),
	),
	3 => array(
		__( '“The TypeScript SDK and instant canary rollbacks feel like Vercel for AI agents. Security review passed SOC 2 compliance in under 48 hours.”', 'velorax' ),
		'Sophia Lindqvist',
		__( 'Head of Platform, Veloce FinTech', 'velorax' ),
	),
);
?>
<section class="nx-section">
	<div class="nx-container">
		<div class="nx-section-head">
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_testimonials_kicker', __( 'Testimonials', 'velorax' ) ) ); ?></span>
			<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_testimonials_title', __( 'Loved by product & infrastructure leaders.', 'velorax' ) ) ); ?></h2>
		</div>

		<div class="nx-cards-grid nx-grid-3">
			<?php
			foreach ( $quote_defaults as $i => $def ) :
				$quote  = get_theme_mod( "velorax_quote_{$i}_text", $def[0] );
				$author = get_theme_mod( "velorax_quote_{$i}_author", $def[1] );
				$role   = get_theme_mod( "velorax_quote_{$i}_role", $def[2] );
				$parts  = preg_split( '/\s+/', trim( $author ) );
				$init   = strtoupper( substr( $parts[0], 0, 1 ) . ( isset( $parts[1] ) ? substr( $parts[1], 0, 1 ) : '' ) );
				?>
				<blockquote class="nx-testimonial-card">
					<div class="nx-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'velorax' ); ?>">★★★★★</div>
					<p class="nx-quote-text"><?php echo esc_html( $quote ); ?></p>
					<footer class="nx-quote-author">
						<span class="nx-avatar"><?php echo esc_html( $init ); ?></span>
						<div>
							<strong><?php echo esc_html( $author ); ?></strong>
							<span><?php echo esc_html( $role ); ?></span>
						</div>
					</footer>
				</blockquote>
			<?php endforeach; ?>
		</div>
	</div>
</section>
