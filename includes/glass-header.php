<?php
/**
 * CMGalaxy Transparent Glassmorphic Mega Header Elementor Widget Loader
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register CM Glass Header Elementor Widget.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
 */
function cm_glass_header_register_widget( $widgets_manager ) {
	$widget_file = get_template_directory() . '/includes/widgets/class-cm-glass-header-widget.php';
	if ( file_exists( $widget_file ) ) {
		require_once $widget_file;
		if ( class_exists( 'CM_Glass_Header_Widget' ) ) {
			$widgets_manager->register( new \CM_Glass_Header_Widget() );
		}
	}
}
add_action( 'elementor/widgets/register', 'cm_glass_header_register_widget' );
