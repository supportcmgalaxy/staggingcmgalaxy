<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Typography;

class CM_Sticky_Deck_Widget extends Widget_Base {

    public function get_name() {
        return 'cm_sticky_deck';
    }

    public function get_title() {
        return esc_html__( 'CM Sticky Deck Cards', 'cm-sticky-deck-cards' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'cmgalaxy-addons', 'general' ];
    }

    public function get_script_depends() {
        return [ 'gsap', 'gsap-scrolltrigger', 'cm-gsap-sections' ];
    }

    public function get_style_depends() {
        return [ 'cm-sticky-deck-css' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_cards_content',
            [
                'label' => esc_html__( 'Cards & Top Tabs', 'cm-sticky-deck-cards' ),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'tab_name',
            [
                'label'       => esc_html__( 'Tab Name (Top Navigation)', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'See Everything',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'badge_text',
            [
                'label'       => esc_html__( 'Badge Text', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::TEXT,
                'default'     => 'See Everything',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__( 'Title Heading', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => 'Every touchpoint, tracked. First click to last, fully credited.',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => esc_html__( 'Description', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => 'Down to the exact click — platform, device, and timestamp, every step of the way',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'checklist',
            [
                'label'   => esc_html__( 'Checklist Items (One per line)', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::TEXTAREA,
                'default' => "Campaign and UTM detail at every step\nSession-level detail — pages viewed, time on page, exit point\nFirst Source vs. Last Source, side by side, on every conversion",
            ]
        );

        $repeater->add_control(
            'visual_image',
            [
                'label'   => esc_html__( 'Right Side Image (Max 550px)', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'card_bg_color',
            [
                'label'   => esc_html__( 'Card Background Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#ffffff',
            ]
        );

        $repeater->add_control(
            'card_border_color',
            [
                'label'   => esc_html__( 'Card Border Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#e2e8f0',
            ]
        );

        $repeater->add_control(
            'card_border_width',
            [
                'label'      => esc_html__( 'Border Width (px)', 'cm-sticky-deck-cards' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [ 'px' => [ 'min' => 0, 'max' => 10, 'step' => 1 ] ],
                'default'    => [ 'unit' => 'px', 'size' => 1 ],
            ]
        );

        $repeater->add_control(
            'card_box_shadow',
            [
                'label'   => esc_html__( 'Card Box Shadow', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::TEXT,
                'default' => '0px 12px 38px rgba(15, 23, 42, 0.05)',
            ]
        );

        $repeater->add_control(
            'image_box_bg_color',
            [
                'label'       => esc_html__( 'Image Box Background Color', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::COLOR,
                'default'     => '',
                'description' => esc_html__( 'Right side me image ke peeche ka background tint/color.', 'cm-sticky-deck-cards' ),
            ]
        );

        $repeater->add_control(
            'image_box_border_color',
            [
                'label'   => esc_html__( 'Image Box Border Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '',
            ]
        );

        $repeater->add_control(
            'badge_bg_color',
            [
                'label'   => esc_html__( 'Badge Background Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#e0f2fe',
            ]
        );

        $repeater->add_control(
            'badge_text_color',
            [
                'label'   => esc_html__( 'Badge Text Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#0284c7',
            ]
        );

        $repeater->add_control(
            'badge_border_color',
            [
                'label'   => esc_html__( 'Badge Border Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '#bae6fd',
            ]
        );

        $repeater->add_control(
            'check_icon_color',
            [
                'label'   => esc_html__( 'Checkmark Icon Color', 'cm-sticky-deck-cards' ),
                'type'    => Controls_Manager::COLOR,
                'default' => '',
            ]
        );

        $this->add_control(
            'cards',
            [
                'label'       => esc_html__( 'Cards & Tabs List', 'cm-sticky-deck-cards' ),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'tab_name'           => 'See Everything',
                        'badge_text'         => 'See Everything',
                        'badge_bg_color'     => '#e0f2fe',
                        'badge_text_color'   => '#0284c7',
                        'badge_border_color' => '#bae6fd',
                        'card_border_color'  => '#bae6fd',
                        'title'              => 'Every touchpoint, tracked. First click to last, fully credited.',
                        'description'        => 'Down to the exact click — platform, device, and timestamp, every step of the way',
                        'checklist'          => "Campaign and UTM detail at every step\nSession-level detail — pages viewed, time on page, exit point\nFirst Source vs. Last Source, side by side, on every conversion",
                    ],
                    [
                        'tab_name'           => 'Down to the creative',
                        'badge_text'         => 'Down to the creative',
                        'badge_bg_color'     => '#eefcf5',
                        'badge_text_color'   => '#10b981',
                        'badge_border_color' => '#d1fae5',
                        'card_border_color'  => '#d1fae5',
                        'title'              => 'Know which ad actually sold the product — not just which campaign.',
                        'description'        => 'Every creative plotted by engagement and intent. See your Star Performers, and know what to scale, rework, or drop.',
                        'checklist'          => "Four quadrants, every creative mapped\nSized by impressions, colored by objective\nOne glance replaces a week of manual creative review",
                    ],
                    [
                        'tab_name'           => 'Know Who\'s Converting',
                        'badge_text'         => 'Know Who\'s Converting',
                        'badge_bg_color'     => '#eef5ff',
                        'badge_text_color'   => '#2563eb',
                        'badge_border_color' => '#dbeafe',
                        'card_border_color'  => '#dbeafe',
                        'title'              => 'Not who clicked. Who bought — and who\'s next.',
                        'description'        => 'Every customer, automatically sorted into the segment they actually belong to – Loyal, High LTV, High Potential, Dormant, and more.',
                        'checklist'          => "10 ICP segments, built from real purchase behavior\nRevenue share, AOV, and repeat-order data per segment\nSee who to nurture, who to win back, who to leave alone",
                    ],
                    [
                        'tab_name'           => 'Meet Lex',
                        'badge_text'         => 'Meet Lex',
                        'badge_bg_color'     => '#fbf0ff',
                        'badge_text_color'   => '#9333ea',
                        'badge_border_color' => '#f3e8ff',
                        'card_border_color'  => '#f3e8ff',
                        'title'              => 'Your AI Assistant for Deep Marketing Insights.',
                        'description'        => 'Ask Lex any question about your revenue, campaigns, or retention, and get actionable answers in seconds.',
                        'checklist'          => "Instant natural-language queries\nAutomated anomaly alerts and opportunity detection\nTailored growth playbooks for your business",
                    ],
                ],
                'title_field' => '{{{ tab_name || badge_text || "Card" }}}',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_layout_style',
            [
                'label' => esc_html__( 'Stack Layout & Scroll', 'cm-sticky-deck-cards' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'sticky_top_offset',
            [
                'label'          => esc_html__( 'Sticky Top Offset (px)', 'cm-sticky-deck-cards' ),
                'type'           => Controls_Manager::SLIDER,
                'size_units'     => [ 'px' ],
                'range'          => [ 'px' => [ 'min' => 0, 'max' => 220, 'step' => 2 ] ],
                'default'        => [ 'unit' => 'px', 'size' => 84 ],
                'tablet_default' => [ 'unit' => 'px', 'size' => 74 ],
                'mobile_default' => [ 'unit' => 'px', 'size' => 64 ],
                'selectors'      => [
                    '{{WRAPPER}} .cm-sd-wrapper' => '--cm-sd-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'stack_step',
            [
                'label'          => esc_html__( 'Stack Peek Offset Per Card (px)', 'cm-sticky-deck-cards' ),
                'type'           => Controls_Manager::SLIDER,
                'size_units'     => [ 'px' ],
                'range'          => [ 'px' => [ 'min' => 0, 'max' => 36, 'step' => 1 ] ],
                'default'        => [ 'unit' => 'px', 'size' => 14 ],
                'tablet_default' => [ 'unit' => 'px', 'size' => 10 ],
                'mobile_default' => [ 'unit' => 'px', 'size' => 8 ],
                'selectors'      => [
                    '{{WRAPPER}} .cm-sd-wrapper' => '--cm-sd-step: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'scroll_per_card',
            [
                'label'      => esc_html__( 'Scroll Distance Per Card (px)', 'cm-sticky-deck-cards' ),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range'      => [ 'px' => [ 'min' => 200, 'max' => 900, 'step' => 20 ] ],
                'default'    => [ 'unit' => 'px', 'size' => 420 ],
            ]
        );

        $this->add_control(
            'pin_parent_container',
            [
                'label'        => esc_html__( 'Freeze Parent Section / Heading Above Tabs', 'cm-sticky-deck-cards' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'cm-sticky-deck-cards' ),
                'label_off'    => esc_html__( 'No', 'cm-sticky-deck-cards' ),
                'return_value' => 'yes',
                'default'      => 'no',
                'description'  => esc_html__( 'Pins the parent Elementor container/section so headings above the tabs also stay frozen while scrolling.', 'cm-sticky-deck-cards' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => esc_html__( 'Title Typography', 'cm-sticky-deck-cards' ),
                'selector' => '{{WRAPPER}} .cm-sd-title',
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'desc_typography',
                'label'    => esc_html__( 'Description Typography', 'cm-sticky-deck-cards' ),
                'selector' => '{{WRAPPER}} .cm-sd-desc',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['cards'] ) ) {
            return;
        }

        $scroll_per_card = isset( $settings['scroll_per_card']['size'] ) ? intval( $settings['scroll_per_card']['size'] ) : 420;
        if ( $scroll_per_card < 180 ) {
            $scroll_per_card = 420;
        }
        $pin_parent = ( isset( $settings['pin_parent_container'] ) && 'yes' === $settings['pin_parent_container'] ) ? 'yes' : 'no';
        ?>
        <div class="cm-sd-wrapper" data-scroll-per-card="<?php echo esc_attr( $scroll_per_card ); ?>" data-pin-parent="<?php echo esc_attr( $pin_parent ); ?>">
            <div class="cm-sd-stage">
                <div class="cm-sd-tabs-wrap">
                    <div class="cm-sd-tabs-nav" role="tablist">
                        <?php foreach ( $settings['cards'] as $index => $item ) :
                            $tab_label = ! empty( $item['tab_name'] ) ? $item['tab_name'] : ( ! empty( $item['badge_text'] ) ? $item['badge_text'] : 'Card ' . ( $index + 1 ) );
                            $is_active = ( 0 === $index ) ? 'is-active' : '';
                            ?>
                            <button type="button"
                                    role="tab"
                                    aria-selected="<?php echo ( 0 === $index ) ? 'true' : 'false'; ?>"
                                    class="cm-sd-tab <?php echo esc_attr( $is_active ); ?>">
                                <?php echo esc_html( $tab_label ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="cm-sd-deck">
                    <?php foreach ( $settings['cards'] as $index => $item ) :
                        $card_bg          = ! empty( $item['card_bg_color'] ) ? $item['card_bg_color'] : '#ffffff';
                        $card_border      = ! empty( $item['card_border_color'] ) ? $item['card_border_color'] : '#e2e8f0';
                        $border_width     = isset( $item['card_border_width']['size'] ) ? intval( $item['card_border_width']['size'] ) : 1;
                        $card_shadow      = ! empty( $item['card_box_shadow'] ) ? $item['card_box_shadow'] : '0px 12px 38px rgba(15, 23, 42, 0.05)';
                        $img_box_bg       = ! empty( $item['image_box_bg_color'] ) ? $item['image_box_bg_color'] : '';
                        $img_box_border   = ! empty( $item['image_box_border_color'] ) ? $item['image_box_border_color'] : '';
                        $badge_bg         = ! empty( $item['badge_bg_color'] ) ? $item['badge_bg_color'] : '#e0f2fe';
                        $badge_col        = ! empty( $item['badge_text_color'] ) ? $item['badge_text_color'] : '#0284c7';
                        $badge_border     = ! empty( $item['badge_border_color'] ) ? $item['badge_border_color'] : '#bae6fd';
                        $check_col        = ! empty( $item['check_icon_color'] ) ? $item['check_icon_color'] : $badge_col;
                        $checklist        = ! empty( $item['checklist'] ) ? explode( "\n", str_replace( "\r", '', $item['checklist'] ) ) : [];

                        $img_box_style = '';
                        if ( '' !== $img_box_bg ) {
                            $img_box_style .= 'background-color: ' . esc_attr( $img_box_bg ) . '; padding: 16px; border-radius: 20px;';
                        }
                        if ( '' !== $img_box_border ) {
                            $img_box_style .= ' border: 1px solid ' . esc_attr( $img_box_border ) . ';';
                        }
                        ?>
                        <div class="cm-sd-card"
                             style="background-color: <?php echo esc_attr( $card_bg ); ?>; border: <?php echo esc_attr( $border_width ); ?>px solid <?php echo esc_attr( $card_border ); ?>; box-shadow: <?php echo esc_attr( $card_shadow ); ?>;">
                            <div class="cm-sd-card-inner">
                                <div class="cm-sd-content">
                                    <?php if ( ! empty( $item['badge_text'] ) ) : ?>
                                        <div class="cm-sd-badge" style="background: <?php echo esc_attr( $badge_bg ); ?>; color: <?php echo esc_attr( $badge_col ); ?>; border: 1px solid <?php echo esc_attr( $badge_border ); ?>;">
                                            <span>&#10022;</span> <?php echo esc_html( $item['badge_text'] ); ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['title'] ) ) : ?>
                                        <h2 class="cm-sd-title"><?php echo esc_html( $item['title'] ); ?></h2>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $item['description'] ) ) : ?>
                                        <p class="cm-sd-desc"><?php echo esc_html( $item['description'] ); ?></p>
                                    <?php endif; ?>

                                    <?php if ( ! empty( $checklist ) ) : ?>
                                        <ul class="cm-sd-checklist">
                                            <?php foreach ( $checklist as $feat ) :
                                                $clean_feat = trim( $feat );
                                                if ( '' === $clean_feat ) {
                                                    continue;
                                                }
                                                ?>
                                                <li>
                                                    <span class="cm-sd-check-icon" style="color: <?php echo esc_attr( $check_col ); ?>; background-color: <?php echo esc_attr( $badge_bg ); ?>;">
                                                        <svg width="11" height="11" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="2.5 6.5 5 9 9.5 3.5"/></svg>
                                                    </span>
                                                    <span><?php echo esc_html( $clean_feat ); ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>

                                <div class="cm-sd-visual"<?php echo ( '' !== $img_box_style ) ? ' style="' . esc_attr( $img_box_style ) . '"' : ''; ?>>
                                    <?php if ( ! empty( $item['visual_image']['url'] ) ) : ?>
                                        <img src="<?php echo esc_url( $item['visual_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
