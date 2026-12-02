<?php
/**
 * Elementor Widget: CM Card Carousel
 * Lets the user add/edit cards, upload right-side images, edit left-side text,
 * control Left Column Width %, Inactive Side Opacity, Card BG Color, and Autoplay
 * directly inside the Elementor sidebar.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CMG_Card_Carousel_Widget extends Widget_Base {

    public function get_name() {
        return 'cm_card_carousel';
    }

    public function get_title() {
        return esc_html__( 'CM Card Carousel', 'hello-elementor' );
    }

    public function get_icon() {
        return 'eicon-slides';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_style_depends() {
        return array( 'cmg-card-carousel' );
    }

    public function get_script_depends() {
        return array( 'cmg-card-carousel' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_cards',
            array(
                'label' => esc_html__( 'Carousel Cards', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'eyebrow',
            array(
                'label'       => esc_html__( 'Eyebrow / Small Label (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'title',
            array(
                'label'       => esc_html__( 'Heading (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => 'First-Party Tracking Built For A Cookieless World',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'desc',
            array(
                'label'       => esc_html__( 'Left Content (Rich Text / Bullets / Buttons / HTML)', 'hello-elementor' ),
                'type'        => Controls_Manager::WYSIWYG,
                'default'     => '<p>Customizable dashboards, automated reports, and smart alerts — so your team spends time scaling campaigns, not cleaning spreadsheets.</p>',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'image',
            array(
                'label' => esc_html__( 'Right Side Image', 'hello-elementor' ),
                'type'  => Controls_Manager::MEDIA,
            )
        );

        $repeater->add_control(
            'card_bg',
            array(
                'label'   => esc_html__( 'Card Background Color', 'hello-elementor' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#ffffff',
            )
        );

        $repeater->add_control(
            'link_text',
            array(
                'label'       => esc_html__( 'Link Text (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'link_url',
            array(
                'label'         => esc_html__( 'Link URL (Optional)', 'hello-elementor' ),
                'type'          => Controls_Manager::URL,
                'show_external' => false,
            )
        );

        $defaults = cmg_cc_get_defaults();
        $default_cards = array();
        foreach ( $defaults['cards'] as $c ) {
            $default_cards[] = array(
                'eyebrow' => $c['eyebrow'],
                'title'   => $c['title'],
                'desc'    => $c['desc'],
                'card_bg' => $c['card_bg'],
            );
        }

        $this->add_control(
            'cards',
            array(
                'label'       => esc_html__( 'Cards', 'hello-elementor' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => $default_cards,
                'title_field' => '{{{ title || "Carousel Card" }}}',
            )
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_layout_style',
            array(
                'label' => esc_html__( 'Layout & Playback', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'left_width',
            array(
                'label'      => esc_html__( 'Left Text Column Width (%)', 'hello-elementor' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( '%' ),
                'range'      => array(
                    '%' => array( 'min' => 25, 'max' => 75, 'step' => 1 ),
                ),
                'default'    => array( 'unit' => '%', 'size' => 52 ),
            )
        );

        $this->add_control(
            'inactive_opacity',
            array(
                'label'   => esc_html__( 'Left / Right Inactive Card Opacity', 'hello-elementor' ),
                'type'    => Controls_Manager::SLIDER,
                'range'   => array(
                    'px' => array( 'min' => 0.1, 'max' => 1, 'step' => 0.05 ),
                ),
                'default' => array( 'size' => 0.42 ),
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'   => esc_html__( 'Default Card Background Color', 'hello-elementor' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#ffffff',
            )
        );

        $this->add_control(
            'border_color',
            array(
                'label'   => esc_html__( 'Card Border Color', 'hello-elementor' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#e2e8f0',
            )
        );

        $this->add_control(
            'autoplay',
            array(
                'label'        => esc_html__( 'Autoplay', 'hello-elementor' ),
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
                'label'     => esc_html__( 'Autoplay Delay (ms)', 'hello-elementor' ),
                'type'      => Controls_Manager::NUMBER,
                'min'       => 1500,
                'max'       => 15000,
                'step'      => 500,
                'default'   => 4500,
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
                    'eyebrow'   => isset( $item['eyebrow'] ) ? $item['eyebrow'] : '',
                    'title'     => isset( $item['title'] ) ? $item['title'] : '',
                    'desc'      => isset( $item['desc'] ) ? $item['desc'] : '',
                    'image'     => isset( $item['image']['url'] ) ? $item['image']['url'] : '',
                    'card_bg'   => isset( $item['card_bg'] ) ? $item['card_bg'] : '',
                    'link_text' => isset( $item['link_text'] ) ? $item['link_text'] : '',
                    'link_url'  => isset( $item['link_url']['url'] ) ? $item['link_url']['url'] : '',
                );
            }
        }

        echo cmg_cc_render_carousel_markup(
            array(
                'cards'        => $cards,
                'card_bg'      => ! empty( $settings['card_bg'] ) ? $settings['card_bg'] : '#ffffff',
                'border_color' => ! empty( $settings['border_color'] ) ? $settings['border_color'] : '#e2e8f0',
                'opacity'      => isset( $settings['inactive_opacity']['size'] ) ? $settings['inactive_opacity']['size'] : 0.42,
                'left_width'   => isset( $settings['left_width']['size'] ) ? $settings['left_width']['size'] : 52,
                'autoplay'     => ( isset( $settings['autoplay'] ) && 'true' === $settings['autoplay'] ) ? 'true' : 'false',
                'speed'        => ! empty( $settings['speed'] ) ? $settings['speed'] : 4500,
            )
        ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
