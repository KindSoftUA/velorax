<?php
/**
 * Register Gutenberg Block Pattern Category and Custom Block Styles for Velorax.
 * WordPress 6.0+ automatically discovers pattern files in /patterns/*.php.
 *
 * @package Velorax
 * @since   1.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'velorax' block pattern category and custom block styles.
 */
function velorax_register_patterns_and_styles() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'velorax',
			array(
				'label'       => esc_html__( 'Velorax SaaS & Agency', 'velorax' ),
				'description' => esc_html__( 'Conversion-focused SaaS, AI startup, and agency sections.', 'velorax' ),
			)
		);
	}

	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/button',
			array(
				'name'  => 'velorax-glow',
				'label' => esc_html__( 'Velorax Indigo Glow', 'velorax' ),
			)
		);

		register_block_style(
			'core/group',
			array(
				'name'  => 'velorax-glass-card',
				'label' => esc_html__( 'Velorax Glass Card', 'velorax' ),
			)
		);

		register_block_style(
			'core/quote',
			array(
				'name'  => 'velorax-testimonial',
				'label' => esc_html__( 'Velorax Testimonial Card', 'velorax' ),
			)
		);
	}
}
add_action( 'init', 'velorax_register_patterns_and_styles' );
