<?php
/**
 * Velorax functions and definitions.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VELORAX_VERSION', '1.3.3' );
define( 'VELORAX_DIR', get_template_directory() );
define( 'VELORAX_URI', get_template_directory_uri() );

$velorax_includes = array(
	'/inc/theme-setup.php',
	'/inc/enqueue.php',
	'/inc/template-tags.php',
	'/inc/customizer.php',
	'/inc/block-patterns.php',
	'/inc/forms.php',
	'/inc/demo-import.php',
);

foreach ( $velorax_includes as $velorax_file ) {
	$velorax_path = VELORAX_DIR . $velorax_file;
	if ( file_exists( $velorax_path ) ) {
		require_once $velorax_path;
	}
}
