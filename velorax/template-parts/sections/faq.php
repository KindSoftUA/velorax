<?php
/**
 * FAQ Accordion Section (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_faq', true ) ) {
	return;
}

$faq_defaults = array(
	1 => array(
		__( 'How long does it take to integrate Velorax into an existing stack?', 'velorax' ),
		__( 'Most teams connect their first workflow in under 10 minutes using our TypeScript, Python, or Go SDKs—or by pointing any OpenAI-compatible client to the Velorax Edge Gateway URL.', 'velorax' ),
	),
	2 => array(
		__( 'Does Velorax train models on our prompts or customer payloads?', 'velorax' ),
		__( 'Never. Enterprise and Growth workspaces run with strict zero-data-retention agreements, end-to-end TLS 1.3 encryption, and optional VPC peering.', 'velorax' ),
	),
	3 => array(
		__( 'Can we bring our own API keys or self-hosted open-weight models?', 'velorax' ),
		__( 'Yes. Velorax supports BYOK for major foundation model providers as well as custom vLLM, Ollama, and private Hugging Face endpoints.', 'velorax' ),
	),
	4 => array(
		__( 'Can I customize every page and module from WordPress Admin?', 'velorax' ),
		__( 'Yes! Every landing module, pricing plan, FAQ item, logo, and page template is editable directly via Appearance → Customize → Velorax Theme Options or the Gutenberg Block Editor.', 'velorax' ),
	),
);
?>
<section class="nx-section nx-section-alt" id="faq">
	<div class="nx-container nx-container-narrow">
		<div class="nx-section-head">
			<span class="nx-kicker"><?php echo esc_html( get_theme_mod( 'velorax_faq_kicker', __( 'FAQ', 'velorax' ) ) ); ?></span>
			<h2 class="nx-section-title"><?php echo esc_html( get_theme_mod( 'velorax_faq_title', __( 'Frequently asked questions.', 'velorax' ) ) ); ?></h2>
		</div>

		<div class="nx-faq-list">
			<?php
			foreach ( $faq_defaults as $i => $def ) :
				$question = get_theme_mod( "velorax_faq_{$i}_q", $def[0] );
				$answer   = get_theme_mod( "velorax_faq_{$i}_a", $def[1] );
				if ( empty( $question ) ) {
					continue;
				}
				?>
				<details class="nx-faq-item" <?php echo 1 === $i ? 'open' : ''; ?>>
					<summary>
						<span><?php echo esc_html( $question ); ?></span>
						<span class="nx-faq-plus" aria-hidden="true">+</span>
					</summary>
					<div class="nx-faq-answer">
						<p><?php echo esc_html( $answer ); ?></p>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
