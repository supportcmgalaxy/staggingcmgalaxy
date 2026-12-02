<?php
/**
 * Elementor Widget: CM Case Study Showcase
 * Expanding hover + auto-rotating case study cards where image, logo, metric,
 * rich text, author, button text, link, height, and autoplay speed are all editable.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CMG_Case_Study_Accordion_Widget extends Widget_Base {

    public function get_name() {
        return 'cm_case_studies';
    }

    public function get_title() {
        return esc_html__( 'CM Case Study Showcase', 'hello-elementor' );
    }

    public function get_icon() {
        return 'eicon-gallery-justified';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_style_depends() {
        return array( 'cmg-case-study-accordion' );
    }

    public function get_script_depends() {
        return array( 'cmg-case-study-accordion' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_cards',
            array(
                'label' => esc_html__( 'Case Study Cards', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'bg_image',
            array(
                'label' => esc_html__( 'Background Image', 'hello-elementor' ),
                'type'  => Controls_Manager::MEDIA,
            )
        );

        $repeater->add_control(
            'bg_color',
            array(
                'label'   => esc_html__( 'Fallback Background Color', 'hello-elementor' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#0f172a',
            )
        );

        $repeater->add_control(
            'brand_name',
            array(
                'label'       => esc_html__( 'Brand Name', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'NAMJOSH',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'logo_image',
            array(
                'label'       => esc_html__( 'Brand Logo Image (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::MEDIA,
                'description' => esc_html__( 'Agar logo image nahi upload karenge to Brand Name text dikhega.', 'hello-elementor' ),
            )
        );

        $repeater->add_control(
            'metric_value',
            array(
                'label'   => esc_html__( 'Top Right Metric Value', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => '+54%',
            )
        );

        $repeater->add_control(
            'metric_label',
            array(
                'label'   => esc_html__( 'Top Right Metric Label', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Conversion Rate',
            )
        );

        $repeater->add_control(
            'quote',
            array(
                'label'   => esc_html__( 'Case Study Text / Description', 'hello-elementor' ),
                'type'    => Controls_Manager::WYSIWYG,
                'default' => '<p>Scaling across five regions with opaque cross-platform performance, Namjosh got a single source of truth across Meta and Google.</p>',
            )
        );

        $repeater->add_control(
            'author',
            array(
                'label'       => esc_html__( 'Author / Role', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '- Ecommerce Content Manager',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'btn_text',
            array(
                'label'   => esc_html__( 'Button Text', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Read case study',
            )
        );

        $repeater->add_control(
            'btn_url',
            array(
                'label'       => esc_html__( 'Button Link', 'hello-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
                'default'     => array( 'url' => '#' ),
            )
        );

        $defaults      = cmg_cs_get_defaults();
        $default_cards = array();
        foreach ( $defaults['cards'] as $c ) {
            $default_cards[] = array(
                'brand_name'   => $c['brand_name'],
                'bg_color'     => $c['bg_color'],
                'metric_value' => $c['metric_value'],
                'metric_label' => $c['metric_label'],
                'quote'        => '<p>' . $c['quote'] . '</p>',
                'author'       => $c['author'],
                'btn_text'     => $c['btn_text'],
                'btn_url'      => array( 'url' => $c['btn_url'] ),
            );
        }

        $this->add_control(
            'cards',
            array(
                'label'       => esc_html__( 'Cards', 'hello-elementor' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => $default_cards,
                'title_field' => '{{{ brand_name || "Case Study" }}}',
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style_playback',
            array(
                'label' => esc_html__( 'Layout & Hover Animation', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'height',
            array(
                'label'   => esc_html__( 'Desktop Card Height (px)', 'hello-elementor' ),
                'type'    => Controls_Manager::SLIDER,
                'range'   => array(
                    'px' => array( 'min' => 300, 'max' => 720, 'step' => 10 ),
                ),
                'default' => array( 'size' => 480 ),
            )
        );

        $this->add_control(
            'gap',
            array(
                'label'   => esc_html__( 'Gap Between Cards (px)', 'hello-elementor' ),
                'type'    => Controls_Manager::SLIDER,
                'range'   => array(
                    'px' => array( 'min' => 4, 'max' => 40, 'step' => 2 ),
                ),
                'default' => array( 'size' => 16 ),
            )
        );

        $this->add_control(
            'radius',
            array(
                'label'   => esc_html__( 'Card Border Radius (px)', 'hello-elementor' ),
                'type'    => Controls_Manager::SLIDER,
                'range'   => array(
                    'px' => array( 'min' => 0, 'max' => 48, 'step' => 2 ),
                ),
                'default' => array( 'size' => 26 ),
            )
        );

        $this->add_control(
            'expanded_flex',
            array(
                'label'   => esc_html__( 'Expanded Card Width Ratio', 'hello-elementor' ),
                'type'    => Controls_Manager::SLIDER,
                'range'   => array(
                    'px' => array( 'min' => 2, 'max' => 6, 'step' => 0.2 ),
                ),
                'default' => array( 'size' => 3.6 ),
            )
        );

        $this->add_control(
            'default_active',
            array(
                'label'   => esc_html__( 'Initial Expanded Card Index (0 = 1st)', 'hello-elementor' ),
                'type'    => Controls_Manager::NUMBER,
                'min'     => 0,
                'max'     => 20,
                'default' => 1,
            )
        );

        $this->add_control(
            'autoplay',
            array(
                'label'        => esc_html__( 'Auto Rotate When Not Hovered', 'hello-elementor' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'hello-elementor' ),
                'label_off'    => esc_html__( 'Off', 'hello-elementor' ),
                'return_value' => 'true',
                'default'      => 'true',
            )
        );

        $this->add_control(
            'speed',
            array(
                'label'     => esc_html__( 'Auto Rotate Interval (ms)', 'hello-elementor' ),
                'type'      => Controls_Manager::NUMBER,
                'min'       => 1500,
                'max'       => 15000,
                'step'      => 500,
                'default'   => 4000,
                'condition' => array( 'autoplay' => 'true' ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $cards = array();
        if ( ! empty( $settings['cards'] ) && is_array( $settings['cards'] ) ) {
            foreach ( $settings['cards'] as $item ) {
                $cards[] = array(
                    'brand_name'   => isset( $item['brand_name'] ) ? $item['brand_name'] : '',
                    'logo_image'   => isset( $item['logo_image']['url'] ) ? $item['logo_image']['url'] : '',
                    'bg_image'     => isset( $item['bg_image']['url'] ) ? $item['bg_image']['url'] : '',
                    'bg_color'     => isset( $item['bg_color'] ) ? $item['bg_color'] : '#0f172a',
                    'btn_text'     => isset( $item['btn_text'] ) ? $item['btn_text'] : '',
                    'btn_url'      => isset( $item['btn_url']['url'] ) ? $item['btn_url']['url'] : '',
                    'btn_target'   => ! empty( $item['btn_url']['is_external'] ) ? '_blank' : '_self',
                    'metric_value' => isset( $item['metric_value'] ) ? $item['metric_value'] : '',
                    'metric_label' => isset( $item['metric_label'] ) ? $item['metric_label'] : '',
                    'quote'        => isset( $item['quote'] ) ? $item['quote'] : '',
                    'author'       => isset( $item['author'] ) ? $item['author'] : '',
                );
            }
        }

        echo cmg_cs_render_accordion_markup(
            array(
                'cards'          => $cards,
                'height'         => isset( $settings['height']['size'] ) ? $settings['height']['size'] : 480,
                'gap'            => isset( $settings['gap']['size'] ) ? $settings['gap']['size'] : 16,
                'radius'         => isset( $settings['radius']['size'] ) ? $settings['radius']['size'] : 26,
                'expanded_flex'  => isset( $settings['expanded_flex']['size'] ) ? $settings['expanded_flex']['size'] : 3.6,
                'default_active' => isset( $settings['default_active'] ) ? $settings['default_active'] : 1,
                'autoplay'       => ( isset( $settings['autoplay'] ) && 'true' === $settings['autoplay'] ) ? 'true' : 'false',
                'speed'          => ! empty( $settings['speed'] ) ? $settings['speed'] : 4000,
            )
        ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
