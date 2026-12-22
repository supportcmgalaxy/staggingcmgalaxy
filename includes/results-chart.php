<?php
/**
 * CMGalaxy 3D Results Chart Elementor Widget Loader (Tailwind + Local Three.js)
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_RESULTS_CHART_VERSION', '1.0.0' );

function cm_results_chart_register_assets() {
	$three_path = get_template_directory() . '/assets/js/vendor/three.min.js';
	$three_url  = get_template_directory_uri() . '/assets/js/vendor/three.min.js';
	$three_ver  = file_exists( $three_path ) ? filemtime( $three_path ) : CM_RESULTS_CHART_VERSION;

	$js_path = get_template_directory() . '/assets/js/results-chart.js';
	$js_url  = get_template_directory_uri() . '/assets/js/results-chart.js';
	$js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : CM_RESULTS_CHART_VERSION;

	if ( ! wp_script_is( 'gsap', 'registered' ) ) {
		wp_register_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', [], '3.12.5', true );
	}
	if ( ! wp_script_is( 'gsap-scrolltrigger', 'registered' ) ) {
		wp_register_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', [ 'gsap' ], '3.12.5', true );
	}
	if ( ! wp_script_is( 'cm-threejs', 'registered' ) ) {
		wp_register_script( 'cm-threejs', $three_url, [], $three_ver, true );
	}
	wp_register_script( 'cm-results-chart-js', $js_url, [ 'gsap', 'gsap-scrolltrigger', 'cm-threejs' ], $js_ver, true );
}
add_action( 'wp_enqueue_scripts', 'cm_results_chart_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'cm_results_chart_register_assets' );

function cm_results_chart_register_widget( $widgets_manager ) {
	$widget_file = get_template_directory() . '/includes/widgets/class-cm-results-chart-widget.php';
	if ( file_exists( $widget_file ) ) {
		require_once $widget_file;
		if ( class_exists( 'CM_Results_Chart_Widget' ) ) {
			$widgets_manager->register( new \CM_Results_Chart_Widget() );
		}
	}
}
add_action( 'elementor/widgets/register', 'cm_results_chart_register_widget' );
