<?php
/**
 * Trusted Enterprise Logos strip (editable via Customizer).
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! get_theme_mod( 'velorax_show_logos', true ) ) {
	return;
}

$label_text = get_theme_mod( 'velorax_logos_label', __( 'Trusted by high-velocity software & AI teams worldwide', 'velorax' ) );
$raw_list   = get_theme_mod( 'velorax_logos_list', 'Veloce Cloud, LinearOps, Quantix AI, StrataGrid, Northstar, PulseDB' );
$partners   = array_filter( array_map( 'trim', explode( ',', $raw_list ) ) );
?>
<section class="nx-logos">
	<div class="nx-container">
		<?php if ( $label_text ) : ?>
			<p class="nx-logos-label"><?php echo esc_html( $label_text ); ?></p>
		<?php endif; ?>
		<div class="nx-logos-grid">
			<?php foreach ( $partners as $partner ) : ?>
				<div class="nx-logo-badge">
					<span class="nx-logo-glyph" aria-hidden="true"></span>
					<span><?php echo esc_html( $partner ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
