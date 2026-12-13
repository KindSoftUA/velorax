<?php
/**
 * Custom template tags and UI helpers for Velorax.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Calculate estimated reading time in minutes.
 *
 * @param int|null $post_id Optional post ID.
 * @return string
 */
function velorax_get_reading_time( $post_id = null ) {
	$post_id    = $post_id ? $post_id : get_the_ID();
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 220 ) );

	/* translators: %d: number of minutes */
	return sprintf( _n( '%d min read', '%d min read', $minutes, 'velorax' ), $minutes );
}

/**
 * Resolve Case Studies category URL safely without requiring a custom post type.
 *
 * @return string
 */
function velorax_get_case_studies_url() {
	$term = get_category_by_slug( 'case-studies' );
	if ( $term && ! is_wp_error( $term ) ) {
		return get_category_link( $term->term_id );
	}
	$posts_page = get_option( 'page_for_posts' );
	return $posts_page ? get_permalink( $posts_page ) : home_url( '/#case-studies' );
}

/**
 * Display accessible breadcrumbs on inner pages.
 */
function velorax_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}

	echo '<nav class="nx-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'velorax' ) . '">';
	echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'velorax' ) . '</a>';
	echo '<span class="nx-bc-sep" aria-hidden="true">/</span>';

	if ( is_single() ) {
		$categories = get_the_category();
		if ( ! empty( $categories ) ) {
			echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
			echo '<span class="nx-bc-sep" aria-hidden="true">/</span>';
		}
		echo '<span class="nx-bc-current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_category() || is_tag() || is_tax() ) {
		echo '<span class="nx-bc-current">' . esc_html( single_term_title( '', false ) ) . '</span>';
	} elseif ( is_search() ) {
		echo '<span class="nx-bc-current">' . esc_html__( 'Search Results', 'velorax' ) . '</span>';
	} elseif ( is_404() ) {
		echo '<span class="nx-bc-current">' . esc_html__( '404 Not Found', 'velorax' ) . '</span>';
	} elseif ( is_page() ) {
		echo '<span class="nx-bc-current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_home() ) {
		echo '<span class="nx-bc-current">' . esc_html__( 'Blog', 'velorax' ) . '</span>';
	}

	echo '</nav>';
}

/**
 * Render crisp inline SVG icon by name.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function velorax_icon( $name ) {
	$icons = array(
		'arrow-right' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		'check'       => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
		'spark'       => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3L12 3Z"/></svg>',
		'sun'         => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>',
		'moon'        => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>',
		'shield'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>',
		'cpu'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/></svg>',
		'zap'         => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>',
		'layers'      => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/></svg>',
		'globe'       => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>',
		'code'        => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Render brand logo (Custom Logo from Site Identity or crisp SVG fallback + optional site title).
 */
function velorax_render_brand() {
	$logo_height = absint( get_theme_mod( 'velorax_logo_height', 36 ) );
	$show_text   = (bool) get_theme_mod( 'velorax_show_logo_text', true );

	echo '<a class="nx-logo-link" href="' . esc_url( home_url( '/' ) ) . '" rel="home">';

	if ( has_custom_logo() ) {
		$logo_id  = get_theme_mod( 'custom_logo' );
		$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
		if ( $logo_url ) {
			printf(
				'<img class="nx-custom-logo-img" src="%1$s" alt="%2$s" style="max-height:%3$dpx;width:auto;">',
				esc_url( $logo_url ),
				esc_attr( get_bloginfo( 'name' ) ),
				$logo_height
			);
		}
	} else {
		?>
		<span class="nx-logo-mark" aria-hidden="true">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none">
				<defs>
					<linearGradient id="nxBrandGrad" x1="0" y1="0" x2="24" y2="24" gradientUnits="userSpaceOnUse">
						<stop offset="0%" stop-color="#6366F1"/>
						<stop offset="100%" stop-color="#06B6D4"/>
					</linearGradient>
				</defs>
				<rect x="2" y="2" width="20" height="20" rx="6" fill="url(#nxBrandGrad)"/>
				<path d="M7.5 8.5L12 16L16.5 8.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>
		<?php
	}

	if ( ! has_custom_logo() || $show_text ) {
		echo '<span class="nx-logo-text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
	}

	echo '</a>';
}

/**
 * Fallback menu when no menu is assigned in Appearance -> Menus.
 */
function velorax_primary_menu_fallback() {
	?>
	<ul class="nx-nav-list">
		<li><a href="<?php echo esc_url( home_url( '/features/' ) ); ?>"><?php esc_html_e( 'Features', 'velorax' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'velorax' ); ?></a></li>
		<li><a href="<?php echo esc_url( velorax_get_case_studies_url() ); ?>"><?php esc_html_e( 'Case Studies', 'velorax' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/pricing/' ) ); ?>"><?php esc_html_e( 'Pricing', 'velorax' ); ?></a></li>
		<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blog', 'velorax' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'velorax' ); ?></a></li>
	</ul>
	<?php
}
