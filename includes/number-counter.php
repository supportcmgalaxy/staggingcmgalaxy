<?php
/**
 * CMGalaxy Number Count-Up Animation Utility
 *
 * Add class "cmg-counter" (or "count-up") to any Elementor widget, list,
 * heading, or HTML element containing numbers to animate them from 0 to
 * their target value when scrolled into view.
 * Loads assets/js/cmg-counter.js ONLY on pages where the class is used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if a string contains either counter class name.
 *
 * @param mixed $haystack Content or settings string.
 * @return bool
 */
function cmg_counter_has_class( $haystack ) {
    if ( ! is_string( $haystack ) || '' === $haystack ) {
        return false;
    }
    return ( false !== strpos( $haystack, 'cmg-counter' ) || false !== strpos( $haystack, 'count-up' ) );
}

/**
 * Register counter JS globally and enqueue if present in post content or Elementor data.
 */
function cmg_counter_register_assets() {
    $js_path = get_template_directory() . '/assets/js/cmg-counter.js';
    $js_url  = get_template_directory_uri() . '/assets/js/cmg-counter.js';
    $js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_register_script( 'cmg-counter', $js_url, array(), $js_ver, true );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post ) {
            if ( cmg_counter_has_class( $post->post_content ) ) {
                wp_enqueue_script( 'cmg-counter' );
                return;
            }
            $elementor_data = get_post_meta( $post->ID, '_elementor_data', true );
            if ( cmg_counter_has_class( $elementor_data ) ) {
                wp_enqueue_script( 'cmg-counter' );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_counter_register_assets', 20 );

/**
 * Fallback detection for Elementor templates/headers/popups/widgets rendered via hooks.
 *
 * @param \Elementor\Element_Base $element Elementor element instance.
 */
function cmg_counter_detect_elementor_widget( $element ) {
    if ( wp_script_is( 'cmg-counter', 'enqueued' ) ) {
        return;
    }
    if ( ! method_exists( $element, 'get_settings' ) ) {
        return;
    }

    $css_classes = $element->get_settings( '_css_classes' );
    if ( cmg_counter_has_class( $css_classes ) ) {
        wp_enqueue_script( 'cmg-counter' );
        return;
    }

    $alt_classes = $element->get_settings( 'css_classes' );
    if ( cmg_counter_has_class( $alt_classes ) ) {
        wp_enqueue_script( 'cmg-counter' );
        return;
    }

    $atomic_classes = $element->get_settings( 'classes' );
    if ( is_array( $atomic_classes ) ) {
        $atomic_classes = implode( ' ', $atomic_classes );
    }
    if ( cmg_counter_has_class( $atomic_classes ) ) {
        wp_enqueue_script( 'cmg-counter' );
    }
}
add_action( 'elementor/frontend/before_render', 'cmg_counter_detect_elementor_widget' );

/**
 * Fallback detection for classic content / archive posts containing inline counter class.
 *
 * @param string $content Post content.
 * @return string
 */
function cmg_counter_detect_content( $content ) {
    if ( ! wp_script_is( 'cmg-counter', 'enqueued' ) && cmg_counter_has_class( $content ) ) {
        wp_enqueue_script( 'cmg-counter' );
    }
    return $content;
}
add_filter( 'the_content', 'cmg_counter_detect_content', 20 );

/**
 * Enqueue in Elementor editor preview.
 */
function cmg_counter_elementor_preview_assets() {
    $js_path = get_template_directory() . '/assets/js/cmg-counter.js';
    $js_url  = get_template_directory_uri() . '/assets/js/cmg-counter.js';
    $js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_enqueue_script( 'cmg-counter', $js_url, array(), $js_ver, true );
}
add_action( 'elementor/preview/enqueue_scripts', 'cmg_counter_elementor_preview_assets', 20 );
