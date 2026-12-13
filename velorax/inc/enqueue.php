<?php
/**
 * Enqueue scripts, fonts, and stylesheets.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end styles and scripts.
 */
function velorax_enqueue_assets() {
	// Google Fonts: Plus Jakarta Sans, Inter, and JetBrains Mono.
	wp_enqueue_style(
		'velorax-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	// Theme main stylesheet.
	wp_enqueue_style(
		'velorax-main',
		VELORAX_URI . '/assets/css/main.css',
		array( 'velorax-fonts' ),
		VELORAX_VERSION
	);

	// WordPress required style.css.
	wp_enqueue_style(
		'velorax-style',
		get_stylesheet_uri(),
		array( 'velorax-main' ),
		VELORAX_VERSION
	);

	// Dynamic CSS variables from Customizer.
	$accent_primary   = sanitize_hex_color( get_theme_mod( 'velorax_accent_primary', '#6366F1' ) );
	$accent_secondary = sanitize_hex_color( get_theme_mod( 'velorax_accent_secondary', '#06B6D4' ) );

	if ( $accent_primary || $accent_secondary ) {
		$custom_css = sprintf(
			':root { --nx-accent: %s; --nx-accent-2: %s; }',
			$accent_primary ? $accent_primary : '#6366F1',
			$accent_secondary ? $accent_secondary : '#06B6D4'
		);
		wp_add_inline_style( 'velorax-main', $custom_css );
	}

	// Main interactive bundle (vanilla JS, zero jQuery dependency).
	wp_enqueue_script(
		'velorax-main',
		VELORAX_URI . '/assets/js/main.js',
		array(),
		VELORAX_VERSION,
		true
	);

	wp_localize_script(
		'velorax-main',
		'veloraxConfig',
		array(
			'defaultMode' => sanitize_text_field( get_theme_mod( 'velorax_default_color_mode', 'dark' ) ),
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'formNonce'   => wp_create_nonce( 'velorax_form_nonce' ),
			'i18n'        => array(
				'copied'      => esc_html__( 'Copied!', 'velorax' ),
				'openMenu'    => esc_html__( 'Open navigation menu', 'velorax' ),
				'closeMenu'   => esc_html__( 'Close navigation menu', 'velorax' ),
				'lightMode'   => esc_html__( 'Switch to light mode', 'velorax' ),
				'darkMode'    => esc_html__( 'Switch to dark mode', 'velorax' ),
				'formSuccess' => esc_html__( 'Thanks! Your message has been received.', 'velorax' ),
				'sending'     => esc_html__( 'Sending...', 'velorax' ),
				'formError'   => esc_html__( 'Something went wrong. Please try again.', 'velorax' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'velorax_enqueue_assets' );
