<?php
/**
 * CMGalaxy Sticky Sidebar Feature Cards Elementor Widget Loader
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_SIDEBAR_CARDS_VERSION', '1.0.0' );

function cm_sidebar_cards_register_assets() {
	if ( function_exists( 'cmg_register_gsap_scripts' ) ) {
		cmg_register_gsap_scripts();
	}
}
add_action( 'wp_enqueue_scripts', 'cm_sidebar_cards_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'cm_sidebar_cards_register_assets' );

function cm_sidebar_cards_register_widget( $widgets_manager ) {
	$widget_file = get_template_directory() . '/includes/widgets/class-cm-sidebar-cards-widget.php';
	if ( file_exists( $widget_file ) ) {
		require_once $widget_file;
		if ( class_exists( 'CM_Sidebar_Cards_Widget' ) ) {
			$widgets_manager->register( new \CM_Sidebar_Cards_Widget() );
		}
	}
}
add_action( 'elementor/widgets/register', 'cm_sidebar_cards_register_widget' );
