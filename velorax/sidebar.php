<?php
/**
 * Sidebar template.
 *
 * @package Velorax
 */

if ( ! defined( 'ABSPATH' ) || ! is_active_sidebar( 'sidebar-main' ) ) {
	return;
}
?>
<aside id="secondary" class="nx-sidebar" role="complementary">
	<?php dynamic_sidebar( 'sidebar-main' ); ?>
</aside>
