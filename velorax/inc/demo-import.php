<?php
/**
 * One Click Demo Import (OCDI) integration & Theme Setup admin helper.
 * Demo files are distributed separately in the package /demo-data/ folder
 * (excluded from the production theme ZIP per WordPress.org guidelines).
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register optional remote demo presets for One Click Demo Import plugin.
 *
 * @return array
 */
function velorax_ocdi_import_files() {
	$base_url = apply_filters( 'velorax_demo_data_base_url', 'https://kindsoftua.com/demos/velorax/' );

	return array(
		array(
			'import_file_name'           => 'Velorax AI & SaaS Flagship',
			'categories'                 => array( 'SaaS', 'AI Startup' ),
			'import_file_url'            => $base_url . 'velorax-demo-content.xml',
			'import_widget_file_url'     => $base_url . 'velorax-widgets.wie',
			'import_customizer_file_url' => $base_url . 'velorax-customizer.dat',
			'import_preview_image_url'   => VELORAX_URI . '/screenshot.png',
			'import_notice'              => esc_html__( 'Flagship SaaS & AI Startup layout. You can also import the local XML/WIE/DAT files from the package /demo-data/ folder manually.', 'velorax' ),
			'preview_url'                => 'https://kindsoftua.com/velorax-wordpress-theme.html',
		),
		array(
			'import_file_name'           => 'Velorax Digital & AI Agency',
			'categories'                 => array( 'Agency', 'Portfolio' ),
			'import_file_url'            => $base_url . 'velorax-demo-agency.xml',
			'import_widget_file_url'     => $base_url . 'velorax-widgets.wie',
			'import_customizer_file_url' => $base_url . 'velorax-customizer-agency.dat',
			'import_preview_image_url'   => VELORAX_URI . '/screenshot.png',
			'import_notice'              => esc_html__( 'Editorial Light-first studio preset tailored for software agencies and AI automation teams.', 'velorax' ),
			'preview_url'                => 'https://kindsoftua.com/velorax-wordpress-theme.html',
		),
		array(
			'import_file_name'           => 'Velorax FinTech & Cybersecurity',
			'categories'                 => array( 'FinTech', 'Security', 'Enterprise' ),
			'import_file_url'            => $base_url . 'velorax-demo-fintech.xml',
			'import_widget_file_url'     => $base_url . 'velorax-widgets.wie',
			'import_customizer_file_url' => $base_url . 'velorax-customizer-fintech.dat',
			'import_preview_image_url'   => VELORAX_URI . '/screenshot.png',
			'import_notice'              => esc_html__( 'Enterprise security & FinTech compliance preset featuring Sky/Emerald accents.', 'velorax' ),
			'preview_url'                => 'https://kindsoftua.com/velorax-wordpress-theme.html',
		),
	);
}
add_filter( 'ocdi/import_files', 'velorax_ocdi_import_files' );

/**
 * Assign front page, blog page, and menus automatically after OCDI import.
 */
function velorax_ocdi_after_import_setup() {
	$front_page = get_page_by_path( 'home' );
	$blog_page  = get_page_by_path( 'blog' );

	if ( $front_page ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_page->ID );
	}
	if ( $blog_page ) {
		update_option( 'page_for_posts', $blog_page->ID );
	}

	$primary_menu = get_term_by( 'name', 'Velorax Primary', 'nav_menu' );
	$footer_prod  = get_term_by( 'name', 'Footer Product', 'nav_menu' );
	$footer_comp  = get_term_by( 'name', 'Footer Company', 'nav_menu' );

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( $primary_menu ) {
		$locations['primary'] = $primary_menu->term_id;
	}
	if ( $footer_prod ) {
		$locations['footer-product'] = $footer_prod->term_id;
	}
	if ( $footer_comp ) {
		$locations['footer-company'] = $footer_comp->term_id;
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}
add_action( 'ocdi/after_import', 'velorax_ocdi_after_import_setup' );

/**
 * Add an Appearance -> Velorax Setup admin page with quick-start checklist.
 */
function velorax_add_setup_page() {
	add_theme_page(
		esc_html__( 'Velorax Setup', 'velorax' ),
		esc_html__( 'Velorax Setup', 'velorax' ),
		'manage_options',
		'velorax-setup',
		'velorax_render_setup_page'
	);
}
add_action( 'admin_menu', 'velorax_add_setup_page' );

/**
 * Render the Velorax Setup admin screen.
 */
function velorax_render_setup_page() {
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Welcome to Velorax — SaaS, AI & Agency WordPress Theme', 'velorax' ); ?></h1>
		<p><?php esc_html_e( 'Follow these quick steps to launch your site with any of our 3 niche demo presets:', 'velorax' ); ?></p>
		<ol style="font-size:14px;line-height:1.8;max-width:740px;">
			<li><strong><?php esc_html_e( 'Demo Data Import:', 'velorax' ); ?></strong> <?php esc_html_e( 'Import any XML file from the separate /demo-data/ folder via Tools → Import → WordPress, or use the "One Click Demo Import" plugin (Appearance → Import Demo Data → Manual Import).', 'velorax' ); ?></li>
			<li><strong><?php esc_html_e( 'Visual Block Editing (Optional):', 'velorax' ); ?></strong> <?php esc_html_e( 'In Appearance → Customize → Velorax Theme Options → Appearance & Colors, switch Homepage Layout Mode to "Gutenberg Block Editor Content" to compose pages with Velorax Block Patterns.', 'velorax' ); ?></li>
			<li><strong><?php esc_html_e( 'Permalinks:', 'velorax' ); ?></strong> <?php esc_html_e( 'Go to Settings → Permalinks, select "Post name", and save to enable clean /category/case-studies/ URLs.', 'velorax' ); ?></li>
		</ol>
		<p>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open Customizer', 'velorax' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'options-permalink.php' ) ); ?>"><?php esc_html_e( 'Configure Permalinks', 'velorax' ); ?></a>
		</p>
	</div>
	<?php
}
