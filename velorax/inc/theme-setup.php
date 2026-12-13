<?php
/**
 * Theme setup, menus, sidebars, and image sizes.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function velorax_setup() {
	load_theme_textdomain( 'velorax', VELORAX_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'custom-header',
		array(
			'default-text-color' => 'f8fafc',
			'width'              => 1920,
			'height'             => 420,
			'flex-width'         => true,
			'flex-height'        => true,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => '090b10',
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	set_post_thumbnail_size( 1200, 675, true );
	add_image_size( 'velorax-card', 760, 480, true );
	add_image_size( 'velorax-case-study', 960, 640, true );

	register_nav_menus(
		array(
			'primary'        => esc_html__( 'Primary Navigation', 'velorax' ),
			'footer-product' => esc_html__( 'Footer: Product', 'velorax' ),
			'footer-company' => esc_html__( 'Footer: Company', 'velorax' ),
			'footer-legal'   => esc_html__( 'Footer: Legal', 'velorax' ),
		)
	);
}
add_action( 'after_setup_theme', 'velorax_setup' );

/**
 * Set the content width in pixels.
 */
function velorax_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'velorax_content_width', 1240 );
}
add_action( 'after_setup_theme', 'velorax_content_width', 0 );

/**
 * Register widget areas.
 */
function velorax_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog Sidebar', 'velorax' ),
			'id'            => 'sidebar-main',
			'description'   => esc_html__( 'Widgets shown on blog archives and single articles.', 'velorax' ),
			'before_widget' => '<section id="%1$s" class="widget velorax-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				'name'          => sprintf( esc_html__( 'Footer Column %d', 'velorax' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => esc_html__( 'Optional widget area displayed in the footer.', 'velorax' ),
				'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h4 class="footer-heading">',
				'after_title'   => '</h4>',
			)
		);
	}
}
add_action( 'widgets_init', 'velorax_widgets_init' );

/**
 * Add custom body classes for light/dark theme default and layout awareness.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function velorax_body_classes( $classes ) {
	$default_mode = get_theme_mod( 'velorax_default_color_mode', 'dark' );
	$classes[]    = 'velorax-theme-' . sanitize_html_class( $default_mode );

	if ( is_front_page() ) {
		$classes[] = 'velorax-front-page';
	}

	if ( is_active_sidebar( 'sidebar-main' ) && ( is_home() || is_archive() || is_single() ) ) {
		$classes[] = 'has-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'velorax_body_classes' );
