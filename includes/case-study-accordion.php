<?php
/**
 * CMGalaxy Expanding Case Study Showcase (Hover + Autoplay Accordion)
 *
 * Renders via [cmg_case_studies] / [case_study_accordion] shortcode OR via the
 * Elementor "CM Case Study Showcase" widget.
 * Loads css/case-study-accordion.css and assets/js/case-study-accordion.js ONLY
 * on pages where the widget or shortcode is used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CMG_CS_OPTION_KEY', 'cmg_case_studies_settings' );

/**
 * Default showcase configuration and 5 sample cards matching the reference design.
 *
 * @return array
 */
function cmg_cs_get_defaults() {
    return array(
        'height'         => '480',
        'gap'            => '16',
        'radius'         => '26',
        'expanded_flex'  => '3.6',
        'default_active' => '2',
        'autoplay'       => 'false',
        'speed'          => '4000',
        'bg_class'       => '',
        'cards'          => array(
            array(
                'brand_name'   => 'OKANA',
                'logo_image'   => '',
                'bg_image'     => '',
                'bg_color'     => '#163840',
                'btn_text'     => 'Read case study',
                'btn_url'      => '#',
                'btn_target'   => '_self',
                'metric_value' => '+42%',
                'metric_label' => 'ROAS Lift',
                'quote'        => 'Okana unified paid social and search attribution into a single daily view, cutting wasted ad spend and scaling top creatives.',
                'author'       => '- Head of Growth',
            ),
            array(
                'brand_name'   => 'NAMJOSH',
                'logo_image'   => '',
                'bg_image'     => '',
                'bg_color'     => '#262335',
                'btn_text'     => 'Read case study',
                'btn_url'      => '#',
                'btn_target'   => '_self',
                'metric_value' => '+54%',
                'metric_label' => 'Conversion Rate',
                'quote'        => 'Scaling across five regions with opaque cross-platform performance, Namjosh got a single source of truth across Meta and Google. Creative-level attribution lifted Meta ROAS from 1.91 to 2.94x and revenue by 21.9%.',
                'author'       => '- Ecommerce Content Manager',
            ),
            array(
                'brand_name'   => 'GEMS B SCHOOL',
                'logo_image'   => '',
                'bg_image'     => '',
                'bg_color'     => '#1b3b36',
                'btn_text'     => 'Read case study',
                'btn_url'      => '#',
                'btn_target'   => '_self',
                'metric_value' => '2.4x',
                'metric_label' => 'Qualified Leads',
                'quote'        => 'First-party lead tracking connected ad clicks directly to enrollment milestones, doubling qualified student inquiries.',
                'author'       => '- Digital Marketing Lead',
            ),
            array(
                'brand_name'   => 'SUBURBAN JUNGLE',
                'logo_image'   => '',
                'bg_image'     => '',
                'bg_color'     => '#2b3a29',
                'btn_text'     => 'Read case study',
                'btn_url'      => '#',
                'btn_target'   => '_self',
                'metric_value' => '-31%',
                'metric_label' => 'Cost Per Acquisition',
                'quote'        => 'Automated cohort insights revealed high-intent regions and creative winners, lowering acquisition cost within weeks.',
                'author'       => '- VP of Marketing',
            ),
            array(
                'brand_name'   => 'LEXUS',
                'logo_image'   => '',
                'bg_image'     => '',
                'bg_color'     => '#18181b',
                'btn_text'     => 'Read case study',
                'btn_url'      => '#',
                'btn_target'   => '_self',
                'metric_value' => '+68%',
                'metric_label' => 'Pipeline Velocity',
                'quote'        => 'Connected offline showroom visits with digital touchpoints to optimize multi-channel media allocation.',
                'author'       => '- Regional Media Director',
            ),
        ),
    );
}

/**
 * Retrieve saved settings merged with defaults.
 *
 * @return array
 */
function cmg_cs_get_settings() {
    $defaults = cmg_cs_get_defaults();
    $saved    = get_option( CMG_CS_OPTION_KEY, array() );

    if ( ! is_array( $saved ) ) {
        return $defaults;
    }

    $settings = wp_parse_args( $saved, $defaults );

    if ( ! isset( $saved['cards'] ) || ! is_array( $saved['cards'] ) || empty( $saved['cards'] ) ) {
        $settings['cards'] = $defaults['cards'];
    }

    return $settings;
}

/**
 * Register CSS and JS without loading globally.
 */
function cmg_cs_register_assets() {
    $css_path = get_template_directory() . '/css/case-study-accordion.css';
    $css_url  = get_template_directory_uri() . '/css/case-study-accordion.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/case-study-accordion.js';
    $js_url   = get_template_directory_uri() . '/assets/js/case-study-accordion.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    if ( ! wp_script_is( 'gsap', 'registered' ) ) {
        wp_register_script( 'gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    }
    if ( ! wp_script_is( 'gsap-scrolltrigger', 'registered' ) ) {
        wp_register_script( 'gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'gsap' ), '3.12.5', true );
    }

    wp_register_style( 'cmg-case-study-accordion', $css_url, array(), $css_ver );
    wp_register_script( 'cmg-case-study-accordion', $js_url, array( 'gsap', 'gsap-scrolltrigger' ), $js_ver, true );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post && (
            has_shortcode( $post->post_content, 'cmg_case_studies' ) ||
            has_shortcode( $post->post_content, 'case_study_accordion' )
        ) ) {
            wp_enqueue_style( 'cmg-case-study-accordion' );
            wp_enqueue_script( 'cmg-case-study-accordion' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_cs_register_assets', 20 );

/**
 * Enqueue in Elementor preview only.
 */
function cmg_cs_elementor_preview_assets() {
    $css_path = get_template_directory() . '/css/case-study-accordion.css';
    $css_url  = get_template_directory_uri() . '/css/case-study-accordion.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/case-study-accordion.js';
    $js_url   = get_template_directory_uri() . '/assets/js/case-study-accordion.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_enqueue_style( 'cmg-case-study-accordion', $css_url, array(), $css_ver );
    wp_enqueue_script( 'cmg-case-study-accordion', $js_url, array(), $js_ver, true );
}
add_action( 'elementor/preview/enqueue_styles', 'cmg_cs_elementor_preview_assets', 20 );
add_action( 'elementor/preview/enqueue_scripts', 'cmg_cs_elementor_preview_assets', 20 );

/**
 * Nested child shortcode [cmg_case_study] for per-page shortcode customization.
 *
 * @param array       $atts    Card attributes.
 * @param string|null $content Optional quote content.
 * @return string
 */
function cmg_cs_child_card_shortcode( $atts, $content = null ) {
    if ( ! isset( $GLOBALS['cmg_cs_nested_cards'] ) || ! is_array( $GLOBALS['cmg_cs_nested_cards'] ) ) {
        return '';
    }

    $atts = shortcode_atts(
        array(
            'brand'        => '',
            'logo'         => '',
            'image'        => '',
            'bg_color'     => '#0f172a',
            'btn_text'     => 'Read case study',
            'btn_url'      => '',
            'btn_target'   => '_self',
            'metric_value' => '',
            'metric_label' => '',
            'quote'        => '',
            'author'       => '',
        ),
        $atts,
        'cmg_case_study'
    );

    $quote = '' !== trim( (string) $atts['quote'] ) ? $atts['quote'] : trim( (string) $content );

    $GLOBALS['cmg_cs_nested_cards'][] = array(
        'brand_name'   => sanitize_text_field( $atts['brand'] ),
        'logo_image'   => esc_url_raw( $atts['logo'] ),
        'bg_image'     => esc_url_raw( $atts['image'] ),
        'bg_color'     => sanitize_hex_color( $atts['bg_color'] ) ?: '#0f172a',
        'btn_text'     => sanitize_text_field( $atts['btn_text'] ),
        'btn_url'      => esc_url_raw( $atts['btn_url'] ),
        'btn_target'   => ( '_blank' === $atts['btn_target'] ) ? '_blank' : '_self',
        'metric_value' => sanitize_text_field( $atts['metric_value'] ),
        'metric_label' => sanitize_text_field( $atts['metric_label'] ),
        'quote'        => wp_kses_post( $quote ),
        'author'       => sanitize_text_field( $atts['author'] ),
    );

    return '';
}
add_shortcode( 'cmg_case_study', 'cmg_cs_child_card_shortcode' );

/**
 * Shared HTML renderer for both [cmg_case_studies] shortcode and Elementor widget.
 *
 * @param array $config Showcase configuration and cards array.
 * @return string
 */
function cmg_cs_render_accordion_markup( $config ) {
    static $printed_inline_assets = false;

    $css_path = get_template_directory() . '/css/case-study-accordion.css';
    $css_url  = get_template_directory_uri() . '/css/case-study-accordion.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/case-study-accordion.js';
    $js_url   = get_template_directory_uri() . '/assets/js/case-study-accordion.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    if ( ! wp_style_is( 'cmg-case-study-accordion', 'registered' ) ) {
        wp_register_style( 'cmg-case-study-accordion', $css_url, array(), $css_ver );
    }
    if ( ! wp_script_is( 'cmg-case-study-accordion', 'registered' ) ) {
        wp_register_script( 'cmg-case-study-accordion', $js_url, array(), $js_ver, true );
    }

    wp_enqueue_style( 'cmg-case-study-accordion' );
    wp_enqueue_script( 'cmg-case-study-accordion' );

    $cards = isset( $config['cards'] ) && is_array( $config['cards'] ) ? $config['cards'] : array();
    if ( empty( $cards ) ) {
        return '';
    }

    $height = isset( $config['height'] ) ? absint( $config['height'] ) : 480;
    if ( $height < 260 ) {
        $height = 480;
    }

    $gap = isset( $config['gap'] ) ? absint( $config['gap'] ) : 16;
    $radius = isset( $config['radius'] ) ? absint( $config['radius'] ) : 26;

    $expanded_flex = isset( $config['expanded_flex'] ) ? floatval( $config['expanded_flex'] ) : 3.6;
    if ( $expanded_flex < 1.5 || $expanded_flex > 8 ) {
        $expanded_flex = 3.6;
    }

    $default_active = isset( $config['default_active'] ) ? absint( $config['default_active'] ) : 0;
    if ( $default_active >= count( $cards ) ) {
        $default_active = 0;
    }

    $autoplay_raw = isset( $config['autoplay'] ) ? (string) $config['autoplay'] : 'true';
    $autoplay     = ( 'false' === strtolower( $autoplay_raw ) || '0' === $autoplay_raw || 'no' === strtolower( $autoplay_raw ) )
        ? 'false'
        : 'true';

    $speed = isset( $config['speed'] ) ? absint( $config['speed'] ) : 4000;
    if ( $speed < 1500 ) {
        $speed = 4000;
    }

    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) ( isset( $config['class'] ) ? $config['class'] : '' ) ) ) );
    $section_class = trim( 'cm-cs-section ' . implode( ' ', $extra_classes ) );

    $inline_style = sprintf(
        '--cm-cs-height: %dpx; --cm-cs-gap: %dpx; --cm-cs-radius: %dpx; --cm-cs-expanded-flex: %s;',
        $height,
        $gap,
        $radius,
        $expanded_flex
    );

    ob_start();

    if ( wp_doing_ajax() && ! $printed_inline_assets ) {
        if ( ! wp_style_is( 'cmg-case-study-accordion', 'done' ) ) {
            echo '<link rel="stylesheet" href="' . esc_url( add_query_arg( 'ver', $css_ver, $css_url ) ) . '" />';
        }
        if ( ! wp_script_is( 'cmg-case-study-accordion', 'done' ) ) {
            echo '<script src="' . esc_url( add_query_arg( 'ver', $js_ver, $js_url ) ) . '" defer></script>';
        }
        $printed_inline_assets = true;
    }
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>"
             aria-label="Case study showcase"
             data-default-active="<?php echo esc_attr( $default_active ); ?>"
             data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
             data-speed="<?php echo esc_attr( $speed ); ?>"
             style="<?php echo esc_attr( $inline_style ); ?>">
        <div class="cm-cs-track">
            <?php foreach ( $cards as $index => $card ) :
                $brand_name   = isset( $card['brand_name'] ) ? trim( (string) $card['brand_name'] ) : '';
                $logo_image   = isset( $card['logo_image'] ) ? trim( (string) $card['logo_image'] ) : '';
                $bg_image     = isset( $card['bg_image'] ) ? trim( (string) $card['bg_image'] ) : '';
                $bg_color     = ! empty( $card['bg_color'] ) ? sanitize_hex_color( $card['bg_color'] ) : '#0f172a';
                if ( ! $bg_color ) {
                    $bg_color = '#0f172a';
                }
                $btn_text     = isset( $card['btn_text'] ) ? trim( (string) $card['btn_text'] ) : '';
                $btn_url      = isset( $card['btn_url'] ) ? trim( (string) $card['btn_url'] ) : '';
                $btn_target   = ( isset( $card['btn_target'] ) && '_blank' === $card['btn_target'] ) ? '_blank' : '_self';
                $btn_rel      = ( '_blank' === $btn_target ) ? ' rel="noopener noreferrer"' : '';
                $metric_value = isset( $card['metric_value'] ) ? trim( (string) $card['metric_value'] ) : '';
                $metric_label = isset( $card['metric_label'] ) ? trim( (string) $card['metric_label'] ) : '';
                $quote        = isset( $card['quote'] ) ? trim( (string) $card['quote'] ) : '';
                $author       = isset( $card['author'] ) ? trim( (string) $card['author'] ) : '';
                $is_active    = ( $index === $default_active );
                ?>
                <article class="cm-cs-card<?php echo $is_active ? ' is-active' : ''; ?>"
                         tabindex="0"
                         aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>"
                         style="background-color: <?php echo esc_attr( $bg_color ); ?>;">
                    <?php if ( '' !== $bg_image ) : ?>
                        <img class="cm-cs-bg"
                             src="<?php echo esc_url( $bg_image ); ?>"
                             alt="<?php echo esc_attr( $brand_name ); ?>"
                             loading="lazy"
                             decoding="async" />
                    <?php endif; ?>

                    <div class="cm-cs-overlay"></div>

                    <!-- Collapsed state: Top centered logo / brand -->
                    <div class="cm-cs-collapsed-brand">
                        <?php if ( '' !== $logo_image ) : ?>
                            <img class="cm-cs-collapsed-logo" src="<?php echo esc_url( $logo_image ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" />
                        <?php elseif ( '' !== $brand_name ) : ?>
                            <span class="cm-cs-collapsed-name"><?php echo esc_html( $brand_name ); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Expanded state: CTA + Metric + Brand + Quote + Author -->
                    <div class="cm-cs-expanded">
                        <div class="cm-cs-expanded-inner-width">
                            <div class="cm-cs-top-row">
                                <?php if ( '' !== $btn_text && '' !== $btn_url ) : ?>
                                    <a class="cm-cs-btn"
                                       href="<?php echo esc_url( $btn_url ); ?>"
                                       target="<?php echo esc_attr( $btn_target ); ?>"<?php echo $btn_rel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                        <span><?php echo esc_html( $btn_text ); ?></span>
                                        <span class="cm-cs-btn-arrow" aria-hidden="true">&#8599;</span>
                                    </a>
                                <?php endif; ?>

                                <?php if ( '' !== $metric_value || '' !== $metric_label ) : ?>
                                    <div class="cm-cs-metric">
                                        <?php if ( '' !== $metric_value ) : ?>
                                            <span class="cm-cs-metric-value"><?php echo esc_html( $metric_value ); ?></span>
                                        <?php endif; ?>
                                        <?php if ( '' !== $metric_label ) : ?>
                                            <span class="cm-cs-metric-label"><?php echo esc_html( $metric_label ); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="cm-cs-bottom">
                                <?php if ( '' !== $logo_image || '' !== $brand_name ) : ?>
                                    <div class="cm-cs-brand-wrap">
                                        <?php if ( '' !== $logo_image ) : ?>
                                            <img class="cm-cs-expanded-logo" src="<?php echo esc_url( $logo_image ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" />
                                        <?php else : ?>
                                            <h3 class="cm-cs-brand-title"><?php echo esc_html( $brand_name ); ?></h3>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ( '' !== $quote ) : ?>
                                    <div class="cm-cs-quote"><?php echo wp_kses_post( wpautop( do_shortcode( $quote ) ) ); ?></div>
                                <?php endif; ?>

                                <?php if ( '' !== $author ) : ?>
                                    <p class="cm-cs-author"><?php echo esc_html( $author ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * Main shortcode renderer: [cmg_case_studies] / [case_study_accordion].
 *
 * @param array       $atts    Shortcode attributes.
 * @param string|null $content Optional nested [cmg_case_study] shortcodes.
 * @return string
 */
function cmg_render_case_studies_shortcode( $atts, $content = null ) {
    $saved = cmg_cs_get_settings();

    $atts = shortcode_atts(
        array(
            'height'         => $saved['height'],
            'gap'            => $saved['gap'],
            'radius'         => $saved['radius'],
            'expanded_flex'  => $saved['expanded_flex'],
            'default_active' => $saved['default_active'],
            'autoplay'       => $saved['autoplay'],
            'speed'          => $saved['speed'],
            'class'          => $saved['bg_class'],
        ),
        $atts,
        'cmg_case_studies'
    );

    $cards = $saved['cards'];
    if ( ! empty( $content ) && strpos( $content, 'cmg_case_study' ) !== false ) {
        $GLOBALS['cmg_cs_nested_cards'] = array();
        do_shortcode( $content );
        if ( ! empty( $GLOBALS['cmg_cs_nested_cards'] ) ) {
            $cards = $GLOBALS['cmg_cs_nested_cards'];
        }
        unset( $GLOBALS['cmg_cs_nested_cards'] );
    }

    $atts['cards'] = $cards;
    return cmg_cs_render_accordion_markup( $atts );
}
add_shortcode( 'cmg_case_studies', 'cmg_render_case_studies_shortcode' );
add_shortcode( 'case_study_accordion', 'cmg_render_case_studies_shortcode' );

/**
 * Register native Elementor Widget ("CM Case Study Showcase").
 */
function cmg_cs_register_elementor_widget( $widgets_manager ) {
    $widget_file = get_template_directory() . '/includes/widgets/class-cm-case-study-accordion-widget.php';
    if ( file_exists( $widget_file ) ) {
        require_once $widget_file;
        if ( class_exists( 'CMG_Case_Study_Accordion_Widget' ) && method_exists( $widgets_manager, 'register' ) ) {
            $widgets_manager->register( new \CMG_Case_Study_Accordion_Widget() );
        }
    }
}
add_action( 'elementor/widgets/register', 'cmg_cs_register_elementor_widget' );

/* ==========================================================================
   WORDPRESS ADMIN SETTINGS PAGE (Appearance -> Case Study Cards)
   ========================================================================== */

if ( is_admin() ) {
    add_action( 'admin_menu', 'cmg_cs_add_admin_menu' );
    add_action( 'admin_enqueue_scripts', 'cmg_cs_admin_enqueue_assets' );
}

/**
 * Register submenu under Appearance.
 */
function cmg_cs_add_admin_menu() {
    add_theme_page(
        'Case Study Cards',
        'Case Study Cards',
        'manage_options',
        'cmg-case-study-cards',
        'cmg_cs_render_admin_page'
    );
}

/**
 * Enqueue WP Media library only on Case Study Cards admin screen.
 *
 * @param string $hook Current admin hook.
 */
function cmg_cs_admin_enqueue_assets( $hook ) {
    if ( 'appearance_page_cmg-case-study-cards' !== $hook ) {
        return;
    }
    wp_enqueue_media();
}

/**
 * Handle save/reset form submissions and render admin UI.
 */
function cmg_cs_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    if ( isset( $_POST['cmg_cs_action'] ) && check_admin_referer( 'cmg_cs_save_settings', 'cmg_cs_nonce' ) ) {
        if ( 'reset' === $_POST['cmg_cs_action'] ) {
            delete_option( CMG_CS_OPTION_KEY );
            $notice = 'Default case study cards restored.';
        } elseif ( 'save' === $_POST['cmg_cs_action'] ) {
            $height = isset( $_POST['height'] ) ? absint( wp_unslash( $_POST['height'] ) ) : 480;
            if ( $height < 260 ) {
                $height = 480;
            }

            $gap    = isset( $_POST['gap'] ) ? absint( wp_unslash( $_POST['gap'] ) ) : 16;
            $radius = isset( $_POST['radius'] ) ? absint( wp_unslash( $_POST['radius'] ) ) : 26;

            $expanded_flex = isset( $_POST['expanded_flex'] ) ? floatval( wp_unslash( $_POST['expanded_flex'] ) ) : 3.6;
            if ( $expanded_flex < 1.5 || $expanded_flex > 8 ) {
                $expanded_flex = 3.6;
            }

            $speed = isset( $_POST['speed'] ) ? absint( wp_unslash( $_POST['speed'] ) ) : 4000;
            if ( $speed < 1500 ) {
                $speed = 4000;
            }

            $raw_cards = isset( $_POST['cards'] ) && is_array( $_POST['cards'] ) ? wp_unslash( $_POST['cards'] ) : array();
            $cards     = array();

            foreach ( $raw_cards as $row ) {
                if ( ! is_array( $row ) ) {
                    continue;
                }
                $brand_name = isset( $row['brand_name'] ) ? sanitize_text_field( $row['brand_name'] ) : '';
                $bg_image   = isset( $row['bg_image'] ) ? esc_url_raw( trim( $row['bg_image'] ) ) : '';
                $quote      = isset( $row['quote'] ) ? wp_kses_post( $row['quote'] ) : '';
                if ( '' === $brand_name && '' === $bg_image && '' === $quote ) {
                    continue;
                }
                $cards[] = array(
                    'brand_name'   => $brand_name,
                    'logo_image'   => isset( $row['logo_image'] ) ? esc_url_raw( trim( $row['logo_image'] ) ) : '',
                    'bg_image'     => $bg_image,
                    'bg_color'     => isset( $row['bg_color'] ) ? ( sanitize_hex_color( $row['bg_color'] ) ?: '#0f172a' ) : '#0f172a',
                    'btn_text'     => isset( $row['btn_text'] ) ? sanitize_text_field( $row['btn_text'] ) : '',
                    'btn_url'      => isset( $row['btn_url'] ) ? esc_url_raw( trim( $row['btn_url'] ) ) : '',
                    'btn_target'   => ( isset( $row['btn_target'] ) && '_blank' === $row['btn_target'] ) ? '_blank' : '_self',
                    'metric_value' => isset( $row['metric_value'] ) ? sanitize_text_field( $row['metric_value'] ) : '',
                    'metric_label' => isset( $row['metric_label'] ) ? sanitize_text_field( $row['metric_label'] ) : '',
                    'quote'        => $quote,
                    'author'       => isset( $row['author'] ) ? sanitize_text_field( $row['author'] ) : '',
                );
            }

            $new_settings = array(
                'height'         => (string) $height,
                'gap'            => (string) $gap,
                'radius'         => (string) $radius,
                'expanded_flex'  => (string) $expanded_flex,
                'default_active' => isset( $_POST['default_active'] ) ? (string) absint( wp_unslash( $_POST['default_active'] ) ) : '1',
                'autoplay'       => ( isset( $_POST['autoplay'] ) && 'true' === $_POST['autoplay'] ) ? 'true' : 'false',
                'speed'          => (string) $speed,
                'bg_class'       => isset( $_POST['bg_class'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_class'] ) ) : '',
                'cards'          => $cards,
            );

            update_option( CMG_CS_OPTION_KEY, $new_settings );
            $notice = 'Case Study Cards settings saved.';
        }
    }

    $settings = cmg_cs_get_settings();
    ?>
    <div class="wrap">
        <h1>Case Study Cards Settings</h1>

        <?php if ( '' !== $notice ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; margin: 16px 0; padding: 14px 18px;">
            <p style="margin: 0 0 8px;"><strong>Shortcode Usage (CSS &amp; JS load ONLY on pages where this shortcode is added):</strong></p>
            <code>[cmg_case_studies]</code>
            <p style="margin: 10px 0 4px;"><strong>Tip:</strong> Elementor ke andar <strong>CM Case Study Showcase</strong> widget use karke bhi har card seedhe sidebar se edit kar sakte hain.</p>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'cmg_cs_save_settings', 'cmg_cs_nonce' ); ?>
            <input type="hidden" name="cmg_cs_action" value="save" />

            <h2>Layout &amp; Animation</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cmg_cs_height">Card Height (px)</label></th>
                    <td><input type="number" min="260" max="800" id="cmg_cs_height" name="height" class="small-text" value="<?php echo esc_attr( $settings['height'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_gap">Gap Between Cards (px)</label></th>
                    <td><input type="number" min="0" max="48" id="cmg_cs_gap" name="gap" class="small-text" value="<?php echo esc_attr( $settings['gap'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_radius">Border Radius (px)</label></th>
                    <td><input type="number" min="0" max="60" id="cmg_cs_radius" name="radius" class="small-text" value="<?php echo esc_attr( $settings['radius'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_expanded_flex">Expanded Width Ratio</label></th>
                    <td><input type="number" step="0.2" min="1.5" max="8" id="cmg_cs_expanded_flex" name="expanded_flex" class="small-text" value="<?php echo esc_attr( $settings['expanded_flex'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_default_active">Initial Active Card Index (0-based)</label></th>
                    <td><input type="number" min="0" max="20" id="cmg_cs_default_active" name="default_active" class="small-text" value="<?php echo esc_attr( $settings['default_active'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_autoplay">Auto Change When Not Hovering</label></th>
                    <td>
                        <select id="cmg_cs_autoplay" name="autoplay">
                            <option value="true" <?php selected( $settings['autoplay'], 'true' ); ?>>Enabled</option>
                            <option value="false" <?php selected( $settings['autoplay'], 'false' ); ?>>Disabled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_speed">Auto Change Delay (ms)</label></th>
                    <td><input type="number" step="500" min="1500" max="15000" id="cmg_cs_speed" name="speed" class="small-text" value="<?php echo esc_attr( $settings['speed'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cs_bg_class">Extra Wrapper CSS Class (Optional)</label></th>
                    <td><input type="text" id="cmg_cs_bg_class" name="bg_class" class="regular-text" value="<?php echo esc_attr( $settings['bg_class'] ); ?>" /></td>
                </tr>
            </table>

            <h2>Case Study Cards</h2>
            <table class="widefat striped" id="cmg-cs-cards-table" style="margin-top: 12px;">
                <thead>
                    <tr>
                        <th>Brand Name / Logo</th>
                        <th>Background Image</th>
                        <th>Metric (+54% / Label)</th>
                        <th>Quote / Content</th>
                        <th>Author</th>
                        <th>Button Text &amp; Link</th>
                        <th style="width: 70px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $settings['cards'] as $idx => $card ) : ?>
                        <tr class="cmg-cs-row">
                            <td>
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][brand_name]" value="<?php echo esc_attr( $card['brand_name'] ); ?>" style="width:100%;margin-bottom:4px;" placeholder="Brand Name" />
                                <div style="display:flex;gap:4px;">
                                    <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][logo_image]" value="<?php echo esc_attr( isset( $card['logo_image'] ) ? $card['logo_image'] : '' ); ?>" class="cmg-cs-logo-input" style="width:100%;" placeholder="Logo URL (optional)" />
                                    <button type="button" class="button cmg-cs-upload-btn" data-target=".cmg-cs-logo-input">Logo</button>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex;gap:4px;margin-bottom:4px;">
                                    <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][bg_image]" value="<?php echo esc_attr( isset( $card['bg_image'] ) ? $card['bg_image'] : '' ); ?>" class="cmg-cs-bg-input" style="width:100%;" placeholder="Background image URL" />
                                    <button type="button" class="button cmg-cs-upload-btn" data-target=".cmg-cs-bg-input">Image</button>
                                </div>
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][bg_color]" value="<?php echo esc_attr( isset( $card['bg_color'] ) ? $card['bg_color'] : '#0f172a' ); ?>" style="width:90px;" placeholder="#0f172a" />
                            </td>
                            <td>
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][metric_value]" value="<?php echo esc_attr( isset( $card['metric_value'] ) ? $card['metric_value'] : '' ); ?>" style="width:100%;margin-bottom:4px;" placeholder="+54%" />
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][metric_label]" value="<?php echo esc_attr( isset( $card['metric_label'] ) ? $card['metric_label'] : '' ); ?>" style="width:100%;" placeholder="Conversion Rate" />
                            </td>
                            <td><textarea name="cards[<?php echo esc_attr( $idx ); ?>][quote]" rows="3" style="width:100%;"><?php echo esc_textarea( isset( $card['quote'] ) ? $card['quote'] : '' ); ?></textarea></td>
                            <td><input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][author]" value="<?php echo esc_attr( isset( $card['author'] ) ? $card['author'] : '' ); ?>" style="width:100%;" placeholder="- Role" /></td>
                            <td>
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][btn_text]" value="<?php echo esc_attr( isset( $card['btn_text'] ) ? $card['btn_text'] : '' ); ?>" style="width:100%;margin-bottom:4px;" placeholder="Read case study" />
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][btn_url]" value="<?php echo esc_attr( isset( $card['btn_url'] ) ? $card['btn_url'] : '' ); ?>" style="width:100%;margin-bottom:4px;" placeholder="https://..." />
                                <select name="cards[<?php echo esc_attr( $idx ); ?>][btn_target]" style="width:100%;">
                                    <option value="_self" <?php selected( isset( $card['btn_target'] ) ? $card['btn_target'] : '_self', '_self' ); ?>>Same Tab</option>
                                    <option value="_blank" <?php selected( isset( $card['btn_target'] ) ? $card['btn_target'] : '_self', '_blank' ); ?>>New Tab</option>
                                </select>
                            </td>
                            <td><button type="button" class="button-link-delete cmg-cs-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 12px;">
                <button type="button" class="button" id="cmg-cs-add-row">+ Add Card</button>
            </p>

            <p class="submit">
                <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
            </p>
        </form>

        <form method="post" onsubmit="return confirm('Restore default case study cards?');">
            <?php wp_nonce_field( 'cmg_cs_save_settings', 'cmg_cs_nonce' ); ?>
            <input type="hidden" name="cmg_cs_action" value="reset" />
            <button type="submit" class="button button-secondary">Reset to Defaults</button>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var rowIndex = <?php echo (int) count( $settings['cards'] ); ?>;

        $('#cmg-cs-add-row').on('click', function() {
            var row = '<tr class="cmg-cs-row">' +
                '<td><input type="text" name="cards[' + rowIndex + '][brand_name]" value="" style="width:100%;margin-bottom:4px;" placeholder="Brand Name" /><div style="display:flex;gap:4px;"><input type="text" name="cards[' + rowIndex + '][logo_image]" value="" class="cmg-cs-logo-input" style="width:100%;" placeholder="Logo URL (optional)" /><button type="button" class="button cmg-cs-upload-btn" data-target=".cmg-cs-logo-input">Logo</button></div></td>' +
                '<td><div style="display:flex;gap:4px;margin-bottom:4px;"><input type="text" name="cards[' + rowIndex + '][bg_image]" value="" class="cmg-cs-bg-input" style="width:100%;" placeholder="Background image URL" /><button type="button" class="button cmg-cs-upload-btn" data-target=".cmg-cs-bg-input">Image</button></div><input type="text" name="cards[' + rowIndex + '][bg_color]" value="#0f172a" style="width:90px;" /></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][metric_value]" value="" style="width:100%;margin-bottom:4px;" placeholder="+54%" /><input type="text" name="cards[' + rowIndex + '][metric_label]" value="" style="width:100%;" placeholder="Conversion Rate" /></td>' +
                '<td><textarea name="cards[' + rowIndex + '][quote]" rows="3" style="width:100%;"></textarea></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][author]" value="" style="width:100%;" placeholder="- Role" /></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][btn_text]" value="Read case study" style="width:100%;margin-bottom:4px;" /><input type="text" name="cards[' + rowIndex + '][btn_url]" value="" style="width:100%;margin-bottom:4px;" placeholder="https://..." /><select name="cards[' + rowIndex + '][btn_target]" style="width:100%;"><option value="_self">Same Tab</option><option value="_blank">New Tab</option></select></td>' +
                '<td><button type="button" class="button-link-delete cmg-cs-remove-row">Remove</button></td>' +
            '</tr>';
            $('#cmg-cs-cards-table tbody').append(row);
            rowIndex++;
        });

        $(document).on('click', '.cmg-cs-remove-row', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('click', '.cmg-cs-upload-btn', function(e) {
            e.preventDefault();
            var $row = $(this).closest('tr');
            var selector = $(this).data('target');
            var $input = $row.find(selector);
            var frame = wp.media({
                title: 'Select Image',
                button: { text: 'Use Image' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $input.val(attachment.url);
            });
            frame.open();
        });
    });
    </script>
    <?php
}
