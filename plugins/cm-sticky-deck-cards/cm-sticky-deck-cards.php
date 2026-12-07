<?php
/**
 * Plugin Name: CM Sticky Deck Cards for Elementor
 * Plugin URI: https://cmgalaxy.com/
 * Description: GSAP ScrollTrigger sticky card deck with sticky tabs, 550px max-width responsive image, and full Elementor controls.
 * Version: 1.0.0
 * Author: Support CMGalaxy
 * Author URI: https://cmgalaxy.com/
 * Text Domain: cm-sticky-deck-cards
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class CM_Sticky_Deck_Cards {

    const VERSION = '1.0.0';

    private static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        add_action( 'elementor/elements/categories_registered', [ $this, 'add_category' ] );
    }

    public function register_assets() {
        if ( ! wp_script_is( 'cm-gsap-core', 'registered' ) ) {
            wp_register_script(
                'cm-gsap-core',
                'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
                [],
                '3.12.5',
                true
            );
        }

        if ( ! wp_script_is( 'cm-gsap-scrolltrigger', 'registered' ) ) {
            wp_register_script(
                'cm-gsap-scrolltrigger',
                'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
                [ 'cm-gsap-core' ],
                '3.12.5',
                true
            );
        }

        wp_register_script(
            'cm-sticky-deck-js',
            plugins_url( 'assets/js/sticky-deck.js', __FILE__ ),
            [ 'cm-gsap-core', 'cm-gsap-scrolltrigger' ],
            self::VERSION,
            true
        );

        wp_register_style(
            'cm-sticky-deck-css',
            plugins_url( 'assets/css/sticky-deck.css', __FILE__ ),
            [],
            self::VERSION
        );
    }

    public function add_category( $elements_manager ) {
        $elements_manager->add_category(
            'cmgalaxy-addons',
            [
                'title' => esc_html__( 'CMGalaxy Addons', 'cm-sticky-deck-cards' ),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public function register_widgets( $widgets_manager ) {
        require_once __DIR__ . '/widgets/class-cm-sticky-deck-widget.php';
        if ( method_exists( $widgets_manager, 'register' ) ) {
            $widgets_manager->register( new \CM_Sticky_Deck_Widget() );
        }
    }
}

CM_Sticky_Deck_Cards::instance();
