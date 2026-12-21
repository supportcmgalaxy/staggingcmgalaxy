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
	$js_path = get_template_directory() . '/assets/js/cm-gsap-sections.js';
	$js_url  = get_template_directory_uri() . '/assets/js/cm-gsap-sections.js';
	$js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : CM_SIDEBAR_CARDS_VERSION;

	if ( ! wp_script_is( 'gsap', 'registered' ) ) {
		wp_register_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true );
	}
	if ( ! wp_script_is( 'gsap-scrolltrigger', 'registered' ) ) {
		wp_register_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', [ 'gsap' ], '3.12.5', true );
	}

	wp_register_script( 'cm-sidebar-cards-js', $js_url, [ 'gsap', 'gsap-scrolltrigger' ], $js_ver, true );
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
