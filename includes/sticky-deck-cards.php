<?php
/**
 * CMGalaxy Sticky Deck Cards Elementor Widget Loader
 *
 * Registers GSAP ScrollTrigger, css/sticky-deck.css, assets/js/sticky-deck.js
 * conditionally ONLY on pages using the CM Sticky Deck Cards widget.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CM_STICKY_DECK_VERSION', '1.0.0' );

/**
 * Register Sticky Deck CSS and JS (loaded conditionally by Elementor widget).
 */
function cm_sticky_deck_register_assets() {
	$css_path = get_template_directory() . '/css/sticky-deck.css';
	$css_url  = get_template_directory_uri() . '/css/sticky-deck.css';
	$css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : CM_STICKY_DECK_VERSION;

	$js_path = get_template_directory() . '/assets/js/cm-gsap-sections.js';
	$js_url  = get_template_directory_uri() . '/assets/js/cm-gsap-sections.js';
	$js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : CM_STICKY_DECK_VERSION;

	if ( ! wp_script_is( 'gsap', 'registered' ) ) {
		wp_register_script(
			'gsap',
			'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
			[],
			'3.12.5',
			true
		);
	}

	if ( ! wp_script_is( 'gsap-scrolltrigger', 'registered' ) ) {
		wp_register_script(
			'gsap-scrolltrigger',
			'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
			[ 'gsap' ],
			'3.12.5',
			true
		);
	}

	wp_register_style(
		'cm-sticky-deck-css',
		$css_url,
		[],
		$css_ver
	);

	wp_register_script(
		'cm-sticky-deck-js',
		$js_url,
		[ 'gsap', 'gsap-scrolltrigger' ],
		$js_ver,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'cm_sticky_deck_register_assets' );
add_action( 'elementor/frontend/after_register_styles', 'cm_sticky_deck_register_assets' );
add_action( 'elementor/frontend/after_register_scripts', 'cm_sticky_deck_register_assets' );

/**
 * Register Elementor Widget.
 */
function cm_sticky_deck_register_widget( $widgets_manager ) {
	$widget_file = get_template_directory() . '/includes/widgets/class-cm-sticky-deck-widget.php';
	if ( file_exists( $widget_file ) ) {
		require_once $widget_file;
		if ( class_exists( 'CM_Sticky_Deck_Widget' ) ) {
			$widgets_manager->register( new \CM_Sticky_Deck_Widget() );
		}
	}
}
add_action( 'elementor/widgets/register', 'cm_sticky_deck_register_widget' );

