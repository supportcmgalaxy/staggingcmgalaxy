<?php
/**
 * CMGalaxy GSAP Scroll-Expand-to-Full-Width Utility
 *
 * Add class "cmg-scroll-expand" (or "scroll-expand") to any parent div /
 * Elementor container to smoothly expand its width to full edge-to-edge (100vw)
 * as the user scrolls.
 * Loads GSAP + ScrollTrigger + cmg-scroll-expand.js ONLY on pages where used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check if a string contains either scroll-expand class name.
 *
 * @param mixed $haystack Content or settings string.
 * @return bool
 */
function cmg_se_has_class( $haystack ) {
    if ( ! is_string( $haystack ) || '' === $haystack ) {
        return false;
    }
    return ( false !== strpos( $haystack, 'cmg-scroll-expand' ) || false !== strpos( $haystack, 'scroll-expand' ) || false !== strpos( $haystack, 'cm-scroll-shrink' ) || false !== strpos( $haystack, 'cm-text-reveal' ) );
}

/**
 * Enqueue GSAP + ScrollTrigger + cmg-scroll-expand.js.
 */
function cmg_se_enqueue_scripts() {
    if ( wp_script_is( 'cmg-scroll-expand', 'enqueued' ) ) {
        return;
    }

    if ( ! wp_script_is( 'cmg-gsap-core', 'registered' ) ) {
        wp_register_script(
            'cmg-gsap-core',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
            array(),
            '3.12.5',
            true
        );
    }

    if ( ! wp_script_is( 'cmg-gsap-scrolltrigger', 'registered' ) ) {
        wp_register_script(
            'cmg-gsap-scrolltrigger',
            'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
            array( 'cmg-gsap-core' ),
            '3.12.5',
            true
        );
    }

    $js_path = get_template_directory() . '/assets/js/cmg-scroll-expand.js';
    $js_url  = get_template_directory_uri() . '/assets/js/cmg-scroll-expand.js';
    $js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_enqueue_script(
        'cmg-scroll-expand',
        $js_url,
        array( 'cmg-gsap-core', 'cmg-gsap-scrolltrigger' ),
        $js_ver,
        true
    );
}

/**
 * Conditionally enqueue on singular pages containing the class.
 */
function cmg_se_register_assets() {
    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post ) {
            if ( cmg_se_has_class( $post->post_content ) ) {
                cmg_se_enqueue_scripts();
                return;
            }
            $elementor_data = get_post_meta( $post->ID, '_elementor_data', true );
            if ( cmg_se_has_class( $elementor_data ) ) {
                cmg_se_enqueue_scripts();
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_se_register_assets', 20 );

/**
 * Fallback detection for Elementor containers/widgets/templates.
 *
 * @param \Elementor\Element_Base $element Elementor element instance.
 */
function cmg_se_detect_elementor( $element ) {
    if ( wp_script_is( 'cmg-scroll-expand', 'enqueued' ) || ! method_exists( $element, 'get_settings' ) ) {
        return;
    }

    $css_classes = $element->get_settings( '_css_classes' );
    $alt_classes = $element->get_settings( 'css_classes' );
    $atomic      = $element->get_settings( 'classes' );
    if ( is_array( $atomic ) ) {
        $atomic = implode( ' ', $atomic );
    }

    if ( cmg_se_has_class( $css_classes ) || cmg_se_has_class( $alt_classes ) || cmg_se_has_class( $atomic ) ) {
        cmg_se_enqueue_scripts();
    }
}
add_action( 'elementor/frontend/before_render', 'cmg_se_detect_elementor' );

/**
 * Fallback detection for classic content.
 *
 * @param string $content Post content.
 * @return string
 */
function cmg_se_detect_content( $content ) {
    if ( cmg_se_has_class( $content ) ) {
        cmg_se_enqueue_scripts();
    }
    return $content;
}
add_filter( 'the_content', 'cmg_se_detect_content', 20 );

/**
 * Enqueue in Elementor editor preview.
 */
add_action( 'elementor/preview/enqueue_scripts', 'cmg_se_enqueue_scripts', 20 );
