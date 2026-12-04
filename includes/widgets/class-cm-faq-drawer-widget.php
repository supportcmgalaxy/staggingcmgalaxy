<?php
/**
 * Elementor Widget: CM FAQ Drawer
 * Collapsed by default ("Need to know more? | View FAQs"); expands on click
 * to reveal unlimited editable FAQ items.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CMG_FAQ_Drawer_Widget extends Widget_Base {

    public function get_name() {
        return 'cm_faq_drawer';
    }

    public function get_title() {
        return esc_html__( 'CM FAQ Drawer', 'hello-elementor' );
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return array( 'general' );
    }

    public function get_style_depends() {
        return array( 'cmg-faq-drawer' );
    }

    public function get_script_depends() {
        return array( 'cmg-faq-drawer' );
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_faq_drawer',
            array(
                'label' => esc_html__( 'FAQ Drawer', 'hello-elementor' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'   => esc_html__( 'Left Title', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Need to know more?',
            )
        );

        $this->add_control(
            'open_label',
            array(
                'label'   => esc_html__( 'Right Label (Collapsed)', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'View FAQs',
            )
        );

        $this->add_control(
            'close_label',
            array(
                'label'   => esc_html__( 'Right Label (Expanded)', 'hello-elementor' ),
                'type'    => Controls_Manager::TEXT,
                'default' => 'Hide FAQs',
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'question',
            array(
                'label'       => esc_html__( 'Question', 'hello-elementor' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'Your FAQ question here?',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'answer',
            array(
                'label'   => esc_html__( 'Answer', 'hello-elementor' ),
                'type'    => Controls_Manager::WYSIWYG,
                'default' => '<p>Write your detailed answer here.</p>',
            )
        );

        $defaults = cmg_fq_get_defaults();
        $this->add_control(
            'faqs',
            array(
                'label'       => esc_html__( 'FAQ Items', 'hello-elementor' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => $defaults['faqs'],
                'title_field' => '{{{ question || "FAQ Item" }}}',
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $faqs = array();
        if ( ! empty( $settings['faqs'] ) && is_array( $settings['faqs'] ) ) {
            foreach ( $settings['faqs'] as $item ) {
                $faqs[] = array(
                    'question' => isset( $item['question'] ) ? $item['question'] : '',
                    'answer'   => isset( $item['answer'] ) ? $item['answer'] : '',
                );
            }
        }

        echo cmg_fq_render_markup(
            array(
                'title'       => isset( $settings['title'] ) ? $settings['title'] : 'Need to know more?',
                'open_label'  => isset( $settings['open_label'] ) ? $settings['open_label'] : 'View FAQs',
                'close_label' => isset( $settings['close_label'] ) ? $settings['close_label'] : 'Hide FAQs',
                'faqs'        => $faqs,
            )
        ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
