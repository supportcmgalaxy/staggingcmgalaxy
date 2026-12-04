<?php
/**
 * Elementor Widget: CM Enterprise Security
 * Responsive compliance & security strip matching the Enterprise-grade everything layout.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CMG_Enterprise_Security_Widget extends Widget_Base {

    public function get_name() {
        return 'cm_enterprise_security';
    }

    public function get_title() {
        return esc_html__( 'CM Enterprise Security', 'hello-elementor' );
    }

    public function get_icon() {
        return 'eicon-lock-user';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_style_depends() {
        return array( 'cmg-enterprise-security' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            array(
                'label' => esc_html__( 'Content', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'heading',
            array(
                'label'   => esc_html__( 'Heading', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => "Enterprise-grade\neverything",
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => esc_html__( 'Subtitle', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => "Out of the box security & AI that's even more private than AI Models",
                'label_block' => true,
            )
        );

        $this->add_control(
            'support_text',
            array(
                'label'   => esc_html__( 'Bottom Support Label', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => '24/7 SUPPORT',
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'label',
            array(
                'label'   => esc_html__( 'Badge Label', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'SOC 2 TYPE II',
            )
        );

        $repeater->add_control(
            'preset',
            array(
                'label'   => esc_html__( 'Built-in Icon Preset', 'hello-elementor' ),
                'type'    => Controls_Manager::SELECT,
                'default' => 'soc2',
                'options' => cmg_es_get_preset_labels(),
            )
        );

        $repeater->add_control(
            'image',
            array(
                'label'       => esc_html__( 'Custom Badge Image (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::MEDIA,
                'description' => esc_html__( 'Overrides built-in icon preset when selected.', 'hello-elementor' ),
            )
        );

        $repeater->add_control(
            'url',
            array(
                'label'       => esc_html__( 'Link URL (Optional)', 'hello-elementor' ),
                'type'        => Controls_Manager::URL,
                'placeholder' => 'https://your-link.com',
            )
        );

        $defaults       = cmg_es_get_defaults();
        $default_badges = array();
        foreach ( $defaults['badges'] as $b ) {
            $default_badges[] = array(
                'label'  => $b['label'],
                'preset' => $b['preset'],
            );
        }

        $this->add_control(
            'badges',
            array(
                'label'       => esc_html__( 'Compliance Badges', 'hello-elementor' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => $default_badges,
                'title_field' => '{{{ label || "Badge" }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $badges = array();
        if ( ! empty( $settings['badges'] ) && is_array( $settings['badges'] ) ) {
            foreach ( $settings['badges'] as $item ) {
                $badges[] = array(
                    'label'  => isset( $item['label'] ) ? $item['label'] : '',
                    'preset' => isset( $item['preset'] ) ? $item['preset'] : '',
                    'image'  => isset( $item['image']['url'] ) ? $item['image']['url'] : '',
                    'url'    => isset( $item['url']['url'] ) ? $item['url']['url'] : '',
                );
            }
        }

        echo cmg_es_render_markup(
            array(
                'heading'      => isset( $settings['heading'] ) ? $settings['heading'] : '',
                'subtitle'     => isset( $settings['subtitle'] ) ? $settings['subtitle'] : '',
                'support_text' => isset( $settings['support_text'] ) ? $settings['support_text'] : '',
                'badges'       => $badges,
            )
        ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
