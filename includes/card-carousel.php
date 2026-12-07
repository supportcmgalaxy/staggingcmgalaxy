<?php
/**
 * CMGalaxy Centered Peek Card Carousel Shortcode & Settings
 *
 * Renders a centered peek carousel via [cmg_card_carousel] (or [card_carousel])
 * where the active center card is fully visible and left/right cards show at lower opacity.
 * Loads css/card-carousel.css and assets/js/card-carousel.js ONLY on pages using this shortcode.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CMG_CC_OPTION_KEY', 'cmg_card_carousel_settings' );

/**
 * Default carousel configuration and sample cards.
 *
 * @return array
 */
function cmg_cc_get_defaults() {
    return array(
        'card_bg'          => '#ffffff',
        'border_color'     => '#e2e8f0',
        'inactive_opacity' => '0.42',
        'left_width'       => '52',
        'autoplay'         => 'true',
        'speed'            => '4500',
        'bg_class'         => '',
        'cards'            => array(
            array(
                'eyebrow'   => '',
                'title'     => 'First-Party Tracking Built For A Cookieless World',
                'desc'      => 'Customizable dashboards, automated reports, and smart alerts — so your team spends time scaling campaigns, not cleaning spreadsheets.',
                'image'     => '',
                'card_bg'   => '#ffffff',
                'link_text' => '',
                'link_url'  => '',
            ),
            array(
                'eyebrow'   => 'Powered by CMGalaxy',
                'title'     => 'Attribution You Can Actually Trust Across Every Channel',
                'desc'      => 'Connect ad platforms, CRM, and store data in minutes — see which creatives and campaigns truly drive revenue.',
                'image'     => '',
                'card_bg'   => '#ffffff',
                'link_text' => '',
                'link_url'  => '',
            ),
            array(
                'eyebrow'   => '',
                'title'     => 'Real-Time ROAS Intelligence Without Manual Spreadsheets',
                'desc'      => 'Spot wasted ad spend early, track customer LTV by cohort, and act on AI-powered recommendations every week.',
                'image'     => '',
                'card_bg'   => '#ffffff',
                'link_text' => '',
                'link_url'  => '',
            ),
            array(
                'eyebrow'   => '',
                'title'     => 'One Unified View For Marketing & Revenue Teams',
                'desc'      => 'Align paid media, lifecycle marketing, and sales around a single source of truth built on verified first-party conversions.',
                'image'     => '',
                'card_bg'   => '#ffffff',
                'link_text' => '',
                'link_url'  => '',
            ),
        ),
    );
}

/**
 * Retrieve saved settings merged with defaults.
 *
 * @return array
 */
function cmg_cc_get_settings() {
    $defaults = cmg_cc_get_defaults();
    $saved    = get_option( CMG_CC_OPTION_KEY, array() );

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
 * Fallback preview SVG when a card does not have an image uploaded yet.
 *
 * @return string
 */
function cmg_cc_get_placeholder_svg() {
    return '<svg viewBox="0 0 360 260" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="width:100%;height:auto;border-radius:14px;">' .
        '<rect x="8" y="8" width="344" height="244" rx="18" fill="#F8FAFC" stroke="#E2E8F0" stroke-width="1.5"/>' .
        '<rect x="28" y="28" width="120" height="14" rx="7" fill="#E2E8F0"/>' .
        '<rect x="28" y="58" width="304" height="46" rx="12" fill="#FFFFFF" stroke="#E2E8F0"/>' .
        '<circle cx="52" cy="81" r="10" fill="#3A7DFF" fill-opacity="0.16"/>' .
        '<circle cx="52" cy="81" r="5" fill="#3A7DFF"/>' .
        '<rect x="74" y="73" width="96" height="8" rx="4" fill="#0F172A" fill-opacity="0.75"/>' .
        '<rect x="74" y="87" width="64" height="6" rx="3" fill="#94A3B8"/>' .
        '<rect x="28" y="114" width="304" height="46" rx="12" fill="#FFFFFF" stroke="#E2E8F0"/>' .
        '<circle cx="52" cy="137" r="10" fill="#00E7B0" fill-opacity="0.22"/>' .
        '<circle cx="52" cy="137" r="5" fill="#00B88C"/>' .
        '<rect x="74" y="129" width="118" height="8" rx="4" fill="#0F172A" fill-opacity="0.75"/>' .
        '<rect x="74" y="143" width="78" height="6" rx="3" fill="#94A3B8"/>' .
        '<rect x="28" y="182" width="304" height="44" rx="22" fill="#334155"/>' .
        '<rect x="144" y="200" width="72" height="8" rx="4" fill="#FFFFFF"/>' .
        '</svg>';
}

/**
 * Register CSS and JS without loading globally.
 * Enqueue in <head>/footer ONLY when post_content contains the shortcode.
 */
function cmg_cc_register_assets() {
    $css_path = get_template_directory() . '/css/card-carousel.css';
    $css_url  = get_template_directory_uri() . '/css/card-carousel.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/cm-gsap-sections.js';
    $js_url   = get_template_directory_uri() . '/assets/js/cm-gsap-sections.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    if ( ! wp_script_is( 'cm-gsap-core', 'registered' ) ) {
        wp_register_script( 'cm-gsap-core', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    }
    if ( ! wp_script_is( 'cm-gsap-scrolltrigger', 'registered' ) ) {
        wp_register_script( 'cm-gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'cm-gsap-core' ), '3.12.5', true );
    }

    wp_register_style( 'cmg-card-carousel', $css_url, array(), $css_ver );
    wp_register_script( 'cmg-card-carousel', $js_url, array( 'cm-gsap-core', 'cm-gsap-scrolltrigger' ), $js_ver, true );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post && (
            has_shortcode( $post->post_content, 'cmg_card_carousel' ) ||
            has_shortcode( $post->post_content, 'card_carousel' )
        ) ) {
            wp_enqueue_style( 'cmg-card-carousel' );
            wp_enqueue_script( 'cmg-card-carousel' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_cc_register_assets', 20 );

/**
 * Enqueue in Elementor editor preview only.
 */
function cmg_cc_elementor_preview_assets() {
    $css_path = get_template_directory() . '/css/card-carousel.css';
    $css_url  = get_template_directory_uri() . '/css/card-carousel.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/cm-gsap-sections.js';
    $js_url   = get_template_directory_uri() . '/assets/js/cm-gsap-sections.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_enqueue_style( 'cmg-card-carousel', $css_url, array(), $css_ver );
    wp_enqueue_script( 'cmg-card-carousel', $js_url, array(), $js_ver, true );
}
add_action( 'elementor/preview/enqueue_styles', 'cmg_cc_elementor_preview_assets', 20 );
add_action( 'elementor/preview/enqueue_scripts', 'cmg_cc_elementor_preview_assets', 20 );

/**
 * Nested child shortcode [cmg_carousel_card] for per-page custom cards.
 *
 * @param array       $atts    Card attributes.
 * @param string|null $content Optional card description content.
 * @return string
 */
function cmg_cc_child_card_shortcode( $atts, $content = null ) {
    if ( ! isset( $GLOBALS['cmg_cc_nested_cards'] ) || ! is_array( $GLOBALS['cmg_cc_nested_cards'] ) ) {
        return '';
    }

    $atts = shortcode_atts(
        array(
            'eyebrow'   => '',
            'title'     => '',
            'desc'      => '',
            'image'     => '',
            'card_bg'   => '',
            'link_text' => '',
            'link_url'  => '',
        ),
        $atts,
        'cmg_carousel_card'
    );

    $desc = '' !== trim( (string) $atts['desc'] ) ? $atts['desc'] : trim( (string) $content );

    $GLOBALS['cmg_cc_nested_cards'][] = array(
        'eyebrow'   => sanitize_text_field( $atts['eyebrow'] ),
        'title'     => wp_kses_post( $atts['title'] ),
        'desc'      => wp_kses_post( $desc ),
        'image'     => esc_url_raw( $atts['image'] ),
        'card_bg'   => sanitize_hex_color( $atts['card_bg'] ) ?: '',
        'link_text' => sanitize_text_field( $atts['link_text'] ),
        'link_url'  => esc_url_raw( $atts['link_url'] ),
    );

    return '';
}
add_shortcode( 'cmg_carousel_card', 'cmg_cc_child_card_shortcode' );

/**
 * Shared renderer for both [cmg_card_carousel] shortcode and Elementor widget.
 * Enqueues card-carousel CSS & JS ONLY when rendered.
 *
 * @param array $config Carousel configuration and cards array.
 * @return string
 */
function cmg_cc_render_carousel_markup( $config ) {
    static $printed_inline_assets = false;

    $css_path = get_template_directory() . '/css/card-carousel.css';
    $css_url  = get_template_directory_uri() . '/css/card-carousel.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/cm-gsap-sections.js';
    $js_url   = get_template_directory_uri() . '/assets/js/cm-gsap-sections.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    if ( ! wp_style_is( 'cmg-card-carousel', 'registered' ) ) {
        wp_register_style( 'cmg-card-carousel', $css_url, array(), $css_ver );
    }
    if ( ! wp_script_is( 'cm-gsap-core', 'registered' ) ) {
        wp_register_script( 'cm-gsap-core', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    }
    if ( ! wp_script_is( 'cm-gsap-scrolltrigger', 'registered' ) ) {
        wp_register_script( 'cm-gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'cm-gsap-core' ), '3.12.5', true );
    }
    if ( ! wp_script_is( 'cmg-card-carousel', 'registered' ) ) {
        wp_register_script( 'cmg-card-carousel', $js_url, array( 'cm-gsap-core', 'cm-gsap-scrolltrigger' ), $js_ver, true );
    }

    if ( ! wp_script_is( 'cm-gsap-core', 'registered' ) ) {
        wp_register_script( 'cm-gsap-core', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true );
    }
    if ( ! wp_script_is( 'cm-gsap-scrolltrigger', 'registered' ) ) {
        wp_register_script( 'cm-gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array( 'cm-gsap-core' ), '3.12.5', true );
    }

    wp_enqueue_style( 'cmg-card-carousel', $css_url, array(), $css_ver );
    wp_enqueue_script( 'cmg-card-carousel', $js_url, array( 'cm-gsap-core', 'cm-gsap-scrolltrigger' ), $js_ver, true );

    $cards = isset( $config['cards'] ) && is_array( $config['cards'] ) ? $config['cards'] : array();
    if ( empty( $cards ) ) {
        return '';
    }

    $default_card_bg = ! empty( $config['card_bg'] ) ? sanitize_hex_color( $config['card_bg'] ) : '#ffffff';
    if ( ! $default_card_bg ) {
        $default_card_bg = '#ffffff';
    }

    $border_color = ! empty( $config['border_color'] ) ? sanitize_hex_color( $config['border_color'] ) : '#e2e8f0';
    if ( ! $border_color ) {
        $border_color = '#e2e8f0';
    }

    $inactive_opacity = isset( $config['opacity'] ) ? floatval( $config['opacity'] ) : 0.42;
    if ( $inactive_opacity <= 0 || $inactive_opacity > 1 ) {
        $inactive_opacity = 0.42;
    }

    $left_width = isset( $config['left_width'] ) ? floatval( $config['left_width'] ) : 52;
    if ( $left_width < 25 || $left_width > 75 ) {
        $left_width = 52;
    }

    $autoplay_raw = isset( $config['autoplay'] ) ? (string) $config['autoplay'] : 'true';
    $autoplay     = ( 'false' === strtolower( $autoplay_raw ) || '0' === $autoplay_raw || 'no' === strtolower( $autoplay_raw ) )
        ? 'false'
        : 'true';

    $speed = isset( $config['speed'] ) ? absint( $config['speed'] ) : 4500;
    if ( $speed < 1500 ) {
        $speed = 4500;
    }

    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) ( isset( $config['class'] ) ? $config['class'] : '' ) ) ) );
    $section_class = trim( 'cm-cc-section ' . implode( ' ', $extra_classes ) );

    ob_start();

    if ( wp_doing_ajax() && ! $printed_inline_assets ) {
        if ( ! wp_style_is( 'cmg-card-carousel', 'done' ) ) {
            echo '<link rel="stylesheet" href="' . esc_url( add_query_arg( 'ver', $css_ver, $css_url ) ) . '" />';
        }
        if ( ! wp_script_is( 'cmg-card-carousel', 'done' ) ) {
            echo '<script src="' . esc_url( add_query_arg( 'ver', $js_ver, $js_url ) ) . '" defer></script>';
        }
        $printed_inline_assets = true;
    }
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>"
             tabindex="0"
             aria-roledescription="carousel"
             aria-label="Feature highlights"
             data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
             data-speed="<?php echo esc_attr( $speed ); ?>"
             style="--cm-cc-inactive-opacity: <?php echo esc_attr( $inactive_opacity ); ?>; --cm-cc-left-width: <?php echo esc_attr( $left_width ); ?>%;">

        <div class="cm-cc-viewport">
            <div class="cm-cc-track">
                <?php foreach ( $cards as $index => $card ) :
                    $eyebrow   = isset( $card['eyebrow'] ) ? trim( (string) $card['eyebrow'] ) : '';
                    $title     = isset( $card['title'] ) ? trim( (string) $card['title'] ) : '';
                    $desc      = isset( $card['desc'] ) ? trim( (string) $card['desc'] ) : '';
                    $image     = isset( $card['image'] ) ? trim( (string) $card['image'] ) : '';
                    $card_bg   = ! empty( $card['card_bg'] ) ? sanitize_hex_color( $card['card_bg'] ) : $default_card_bg;
                    if ( ! $card_bg ) {
                        $card_bg = $default_card_bg;
                    }
                    $link_text = isset( $card['link_text'] ) ? trim( (string) $card['link_text'] ) : '';
                    $link_url  = isset( $card['link_url'] ) ? trim( (string) $card['link_url'] ) : '';
                    ?>
                    <article class="cm-cc-card<?php echo ( 0 === $index ) ? ' is-active' : ''; ?>"
                             style="background-color: <?php echo esc_attr( $card_bg ); ?>; border-color: <?php echo esc_attr( $border_color ); ?>;">
                        <div class="cm-cc-card-inner">
                            <div class="cm-cc-content">
                                <?php if ( '' !== $eyebrow ) : ?>
                                    <p class="cm-cc-eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
                                <?php endif; ?>

                                <?php if ( '' !== $title ) : ?>
                                    <h3 class="cm-cc-title"><?php echo wp_kses_post( $title ); ?></h3>
                                <?php endif; ?>

                                <?php if ( '' !== $desc ) : ?>
                                    <div class="cm-cc-desc"><?php echo wp_kses_post( wpautop( do_shortcode( $desc ) ) ); ?></div>
                                <?php endif; ?>

                                <?php if ( '' !== $link_text && '' !== $link_url ) : ?>
                                    <a class="cm-cc-link" href="<?php echo esc_url( $link_url ); ?>">
                                        <?php echo esc_html( $link_text ); ?> &rarr;
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="cm-cc-visual">
                                <?php if ( '' !== $image ) : ?>
                                    <img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( wp_strip_all_tags( $title ) ); ?>" loading="lazy" decoding="async" />
                                <?php else : ?>
                                    <?php echo cmg_cc_get_placeholder_svg(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ( count( $cards ) > 1 ) : ?>
            <div class="cm-cc-controls">
                <div class="cm-cc-dots" role="tablist" aria-label="Carousel slides">
                    <?php foreach ( $cards as $index => $card ) : ?>
                        <button type="button"
                                role="tab"
                                class="cm-cc-dot<?php echo ( 0 === $index ) ? ' is-active' : ''; ?>"
                                aria-selected="<?php echo ( 0 === $index ) ? 'true' : 'false'; ?>"
                                aria-label="<?php echo esc_attr( 'Slide ' . ( $index + 1 ) ); ?>"></button>
                    <?php endforeach; ?>
                </div>

                <button type="button"
                        class="cm-cc-play-toggle"
                        aria-pressed="<?php echo ( 'false' === $autoplay ) ? 'true' : 'false'; ?>"
                        aria-label="<?php echo ( 'false' === $autoplay ) ? 'Play carousel' : 'Pause carousel'; ?>"></button>
            </div>
        <?php endif; ?>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * Main shortcode renderer: [cmg_card_carousel] / [card_carousel].
 *
 * @param array       $atts    Shortcode attributes.
 * @param string|null $content Optional nested [cmg_carousel_card] shortcodes.
 * @return string
 */
function cmg_render_card_carousel_shortcode( $atts, $content = null ) {
    $saved = cmg_cc_get_settings();

    $atts = shortcode_atts(
        array(
            'card_bg'      => $saved['card_bg'],
            'border_color' => $saved['border_color'],
            'opacity'      => $saved['inactive_opacity'],
            'left_width'   => $saved['left_width'],
            'autoplay'     => $saved['autoplay'],
            'speed'        => $saved['speed'],
            'class'        => $saved['bg_class'],
        ),
        $atts,
        'cmg_card_carousel'
    );

    $cards = $saved['cards'];
    if ( ! empty( $content ) && strpos( $content, 'cmg_carousel_card' ) !== false ) {
        $GLOBALS['cmg_cc_nested_cards'] = array();
        do_shortcode( $content );
        if ( ! empty( $GLOBALS['cmg_cc_nested_cards'] ) ) {
            $cards = $GLOBALS['cmg_cc_nested_cards'];
        }
        unset( $GLOBALS['cmg_cc_nested_cards'] );
    }

    $atts['cards'] = $cards;
    return cmg_cc_render_carousel_markup( $atts );
}
add_shortcode( 'cmg_card_carousel', 'cmg_render_card_carousel_shortcode' );
add_shortcode( 'card_carousel', 'cmg_render_card_carousel_shortcode' );

/**
 * Register native Elementor Widget ("CM Card Carousel") so cards, images, text,
 * and widths can also be edited directly inside the Elementor sidebar.
 */
function cmg_cc_register_elementor_widget( $widgets_manager ) {
    $widget_file = get_template_directory() . '/includes/widgets/class-cm-card-carousel-widget.php';
    if ( file_exists( $widget_file ) ) {
        require_once $widget_file;
        if ( class_exists( 'CMG_Card_Carousel_Widget' ) && method_exists( $widgets_manager, 'register' ) ) {
            $widgets_manager->register( new \CMG_Card_Carousel_Widget() );
        }
    }
}
add_action( 'elementor/widgets/register', 'cmg_cc_register_elementor_widget' );

/* ==========================================================================
   WORDPRESS ADMIN SETTINGS PAGE (Appearance -> Card Carousel)
   ========================================================================== */

if ( is_admin() ) {
    add_action( 'admin_menu', 'cmg_cc_add_admin_menu' );
    add_action( 'admin_enqueue_scripts', 'cmg_cc_admin_enqueue_assets' );
}

/**
 * Register submenu under Appearance.
 */
function cmg_cc_add_admin_menu() {
    add_theme_page(
        'Card Carousel',
        'Card Carousel',
        'manage_options',
        'cmg-card-carousel',
        'cmg_cc_render_admin_page'
    );
}

/**
 * Enqueue WP Media library only on Card Carousel admin screen.
 *
 * @param string $hook Current admin hook.
 */
function cmg_cc_admin_enqueue_assets( $hook ) {
    if ( 'appearance_page_cmg-card-carousel' !== $hook ) {
        return;
    }
    wp_enqueue_media();
}

/**
 * Handle save/reset form submissions and render admin UI.
 */
function cmg_cc_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    if ( isset( $_POST['cmg_cc_action'] ) && check_admin_referer( 'cmg_cc_save_settings', 'cmg_cc_nonce' ) ) {
        if ( 'reset' === $_POST['cmg_cc_action'] ) {
            delete_option( CMG_CC_OPTION_KEY );
            $notice = 'Default carousel cards and settings restored.';
        } elseif ( 'save' === $_POST['cmg_cc_action'] ) {
            $card_bg = isset( $_POST['card_bg'] ) ? sanitize_hex_color( wp_unslash( $_POST['card_bg'] ) ) : '#ffffff';
            if ( ! $card_bg ) {
                $card_bg = '#ffffff';
            }

            $border_color = isset( $_POST['border_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['border_color'] ) ) : '#e2e8f0';
            if ( ! $border_color ) {
                $border_color = '#e2e8f0';
            }

            $opacity = isset( $_POST['inactive_opacity'] ) ? floatval( wp_unslash( $_POST['inactive_opacity'] ) ) : 0.42;
            if ( $opacity <= 0 || $opacity > 1 ) {
                $opacity = 0.42;
            }

            $left_width = isset( $_POST['left_width'] ) ? floatval( wp_unslash( $_POST['left_width'] ) ) : 52;
            if ( $left_width < 25 || $left_width > 75 ) {
                $left_width = 52;
            }

            $speed = isset( $_POST['speed'] ) ? absint( wp_unslash( $_POST['speed'] ) ) : 4500;
            if ( $speed < 1500 ) {
                $speed = 4500;
            }

            $raw_cards = isset( $_POST['cards'] ) && is_array( $_POST['cards'] ) ? wp_unslash( $_POST['cards'] ) : array();
            $cards     = array();

            foreach ( $raw_cards as $row ) {
                if ( ! is_array( $row ) ) {
                    continue;
                }
                $title = isset( $row['title'] ) ? wp_kses_post( $row['title'] ) : '';
                $desc  = isset( $row['desc'] ) ? wp_kses_post( $row['desc'] ) : '';
                $image = isset( $row['image'] ) ? esc_url_raw( trim( $row['image'] ) ) : '';
                if ( '' === $title && '' === $desc && '' === $image ) {
                    continue;
                }
                $row_bg = isset( $row['card_bg'] ) ? sanitize_hex_color( $row['card_bg'] ) : '';
                $cards[] = array(
                    'eyebrow'   => isset( $row['eyebrow'] ) ? sanitize_text_field( $row['eyebrow'] ) : '',
                    'title'     => $title,
                    'desc'      => $desc,
                    'image'     => $image,
                    'card_bg'   => $row_bg ?: $card_bg,
                    'link_text' => isset( $row['link_text'] ) ? sanitize_text_field( $row['link_text'] ) : '',
                    'link_url'  => isset( $row['link_url'] ) ? esc_url_raw( trim( $row['link_url'] ) ) : '',
                );
            }

            $new_settings = array(
                'card_bg'          => $card_bg,
                'border_color'     => $border_color,
                'inactive_opacity' => (string) $opacity,
                'left_width'       => (string) $left_width,
                'autoplay'         => ( isset( $_POST['autoplay'] ) && 'true' === $_POST['autoplay'] ) ? 'true' : 'false',
                'speed'            => (string) $speed,
                'bg_class'         => isset( $_POST['bg_class'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_class'] ) ) : '',
                'cards'            => $cards,
            );

            update_option( CMG_CC_OPTION_KEY, $new_settings );
            $notice = 'Card Carousel settings saved.';
        }
    }

    $settings = cmg_cc_get_settings();
    ?>
    <div class="wrap">
        <h1>Card Carousel Shortcode Settings</h1>

        <?php if ( '' !== $notice ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; margin: 16px 0; padding: 14px 18px;">
            <p style="margin: 0 0 8px;"><strong>Shortcode Usage (CSS &amp; JS load ONLY on pages where this shortcode is added):</strong></p>
            <code>[cmg_card_carousel]</code>
            <p style="margin: 10px 0 4px;"><strong>Optional Overrides (or custom per-page cards):</strong></p>
            <code>[cmg_card_carousel autoplay="true" speed="4500" opacity="0.42" left_width="52" card_bg="#ffffff"]</code>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'cmg_cc_save_settings', 'cmg_cc_nonce' ); ?>
            <input type="hidden" name="cmg_cc_action" value="save" />

            <h2>Carousel Appearance &amp; Playback</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cmg_cc_card_bg">Default Card Background Color</label></th>
                    <td>
                        <input type="text" id="cmg_cc_card_bg" name="card_bg" class="small-text" value="<?php echo esc_attr( $settings['card_bg'] ); ?>" />
                        <p class="description">Sirf card ka background color set hoga (outer section transparent rahega).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_border_color">Card Border Color</label></th>
                    <td><input type="text" id="cmg_cc_border_color" name="border_color" class="small-text" value="<?php echo esc_attr( $settings['border_color'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_opacity">Left / Right Inactive Card Opacity</label></th>
                    <td>
                        <input type="number" step="0.05" min="0.1" max="1" id="cmg_cc_opacity" name="inactive_opacity" class="small-text" value="<?php echo esc_attr( $settings['inactive_opacity'] ); ?>" />
                        <p class="description">Center card <code>1</code> (full visible) rahega aur left/right side cards is opacity par dikhenge (default <code>0.42</code>).</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_left_width">Left Text Column Width (%)</label></th>
                    <td>
                        <input type="number" step="1" min="25" max="75" id="cmg_cc_left_width" name="left_width" class="small-text" value="<?php echo esc_attr( $settings['left_width'] ); ?>" /> %
                        <p class="description">Left text column ki width (25%–75%). Right image column automatically baki width (<code>100% - left</code>) le lega.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_autoplay">Autoplay</label></th>
                    <td>
                        <select id="cmg_cc_autoplay" name="autoplay">
                            <option value="true" <?php selected( $settings['autoplay'], 'true' ); ?>>Enabled</option>
                            <option value="false" <?php selected( $settings['autoplay'], 'false' ); ?>>Disabled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_speed">Autoplay Delay (ms)</label></th>
                    <td><input type="number" step="500" min="1500" max="15000" id="cmg_cc_speed" name="speed" class="small-text" value="<?php echo esc_attr( $settings['speed'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_cc_bg_class">Extra Wrapper CSS Class (Optional)</label></th>
                    <td><input type="text" id="cmg_cc_bg_class" name="bg_class" class="regular-text" value="<?php echo esc_attr( $settings['bg_class'] ); ?>" placeholder="Leave empty for no outer background" /></td>
                </tr>
            </table>

            <h2>Carousel Cards</h2>
            <p class="description">Left side text aur right side image har card ke liye edit/add kar sakte hain.</p>

            <table class="widefat striped" id="cmg-cc-cards-table" style="margin-top: 12px;">
                <thead>
                    <tr>
                        <th style="width: 56px;">Image</th>
                        <th>Eyebrow (Optional)</th>
                        <th>Heading (Left)</th>
                        <th>Description (Left)</th>
                        <th>Right Image URL</th>
                        <th style="width: 90px;">Card BG</th>
                        <th>Link Text / URL (Optional)</th>
                        <th style="width: 70px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $settings['cards'] as $idx => $card ) : ?>
                        <?php $img = isset( $card['image'] ) ? $card['image'] : ''; ?>
                        <tr class="cmg-cc-row">
                            <td class="cmg-cc-preview">
                                <?php if ( '' !== $img ) : ?>
                                    <img src="<?php echo esc_url( $img ); ?>" alt="" style="width:44px;height:36px;object-fit:contain;border-radius:4px;" />
                                <?php endif; ?>
                            </td>
                            <td><input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][eyebrow]" value="<?php echo esc_attr( isset( $card['eyebrow'] ) ? $card['eyebrow'] : '' ); ?>" style="width:100%;" placeholder="Optional label" /></td>
                            <td><input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][title]" value="<?php echo esc_attr( $card['title'] ); ?>" style="width:100%;" /></td>
                            <td><textarea name="cards[<?php echo esc_attr( $idx ); ?>][desc]" rows="3" style="width:100%;"><?php echo esc_textarea( $card['desc'] ); ?></textarea></td>
                            <td>
                                <div style="display:flex;gap:4px;align-items:center;">
                                    <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][image]" value="<?php echo esc_attr( $img ); ?>" class="cmg-cc-img-input" style="width:100%;" placeholder="https://..." />
                                    <button type="button" class="button cmg-cc-upload-btn">Upload</button>
                                </div>
                            </td>
                            <td><input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][card_bg]" value="<?php echo esc_attr( ! empty( $card['card_bg'] ) ? $card['card_bg'] : $settings['card_bg'] ); ?>" style="width:100%;" /></td>
                            <td>
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][link_text]" value="<?php echo esc_attr( isset( $card['link_text'] ) ? $card['link_text'] : '' ); ?>" style="width:100%;margin-bottom:4px;" placeholder="Link text" />
                                <input type="text" name="cards[<?php echo esc_attr( $idx ); ?>][link_url]" value="<?php echo esc_attr( isset( $card['link_url'] ) ? $card['link_url'] : '' ); ?>" style="width:100%;" placeholder="https://..." />
                            </td>
                            <td><button type="button" class="button-link-delete cmg-cc-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 12px;">
                <button type="button" class="button" id="cmg-cc-add-row">+ Add Card</button>
            </p>

            <p class="submit">
                <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
            </p>
        </form>

        <form method="post" onsubmit="return confirm('Restore default carousel cards?');">
            <?php wp_nonce_field( 'cmg_cc_save_settings', 'cmg_cc_nonce' ); ?>
            <input type="hidden" name="cmg_cc_action" value="reset" />
            <button type="submit" class="button button-secondary">Reset to Defaults</button>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var rowIndex = <?php echo (int) count( $settings['cards'] ); ?>;
        var defaultBg = <?php echo wp_json_encode( $settings['card_bg'] ); ?>;

        $('#cmg-cc-add-row').on('click', function() {
            var row = '<tr class="cmg-cc-row">' +
                '<td class="cmg-cc-preview"></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][eyebrow]" value="" style="width:100%;" placeholder="Optional label" /></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][title]" value="" style="width:100%;" /></td>' +
                '<td><textarea name="cards[' + rowIndex + '][desc]" rows="3" style="width:100%;"></textarea></td>' +
                '<td><div style="display:flex;gap:4px;align-items:center;"><input type="text" name="cards[' + rowIndex + '][image]" value="" class="cmg-cc-img-input" style="width:100%;" placeholder="https://..." /><button type="button" class="button cmg-cc-upload-btn">Upload</button></div></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][card_bg]" value="' + $('<div>').text(defaultBg).html() + '" style="width:100%;" /></td>' +
                '<td><input type="text" name="cards[' + rowIndex + '][link_text]" value="" style="width:100%;margin-bottom:4px;" placeholder="Link text" /><input type="text" name="cards[' + rowIndex + '][link_url]" value="" style="width:100%;" placeholder="https://..." /></td>' +
                '<td><button type="button" class="button-link-delete cmg-cc-remove-row">Remove</button></td>' +
            '</tr>';
            $('#cmg-cc-cards-table tbody').append(row);
            rowIndex++;
        });

        $(document).on('click', '.cmg-cc-remove-row', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('click', '.cmg-cc-upload-btn', function(e) {
            e.preventDefault();
            var $row = $(this).closest('tr');
            var $input = $row.find('.cmg-cc-img-input');
            var frame = wp.media({
                title: 'Select Card Image',
                button: { text: 'Use This Image' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $input.val(attachment.url);
                $row.find('.cmg-cc-preview').html('<img src="' + attachment.url + '" alt="" style="width:44px;height:36px;object-fit:contain;border-radius:4px;" />');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
