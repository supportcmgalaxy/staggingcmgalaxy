<?php
/**
 * CMGalaxy Collapsible FAQ Drawer ("Need to know more? | View FAQs")
 *
 * Collapsed by default; expands on click to show unlimited FAQ items.
 * Renders via [cmg_faq_drawer] / [faq_drawer] shortcode OR Elementor "CM FAQ Drawer" widget.
 * Loads css/faq-drawer.css and assets/js/faq-drawer.js ONLY on pages where used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CMG_FQ_OPTION_KEY', 'cmg_faq_drawer_settings' );

/**
 * Default FAQ drawer configuration.
 *
 * @return array
 */
function cmg_fq_get_defaults() {
    return array(
        'title'       => 'Need to know more?',
        'open_label'  => 'View FAQs',
        'close_label' => 'Hide FAQs',
        'bg_class'    => '',
        'faqs'        => array(
            array(
                'question' => 'How quickly can we connect our ad accounts and CRM?',
                'answer'   => '<p>You can connect Google Ads, Meta, Shopify, or HubSpot in under 5 minutes using one-click OAuth—no engineering work required.</p>',
            ),
            array(
                'question' => 'Does CMGalaxy rely on third-party cookies?',
                'answer'   => '<p>No. Tracking is powered by first-party data synced directly from your store and CRM, so attribution stays accurate in a cookieless world.</p>',
            ),
            array(
                'question' => 'Can I add as many team members and dashboards as needed?',
                'answer'   => '<p>Yes, you can invite unlimited stakeholders and customize views by channel, region, or creative performance.</p>',
            ),
        ),
    );
}

/**
 * Retrieve saved settings merged with defaults.
 *
 * @return array
 */
function cmg_fq_get_settings() {
    $defaults = cmg_fq_get_defaults();
    $saved    = get_option( CMG_FQ_OPTION_KEY, array() );

    if ( ! is_array( $saved ) ) {
        return $defaults;
    }

    $settings = wp_parse_args( $saved, $defaults );

    if ( ! isset( $saved['faqs'] ) || ! is_array( $saved['faqs'] ) || empty( $saved['faqs'] ) ) {
        $settings['faqs'] = $defaults['faqs'];
    }

    return $settings;
}

/**
 * Register CSS and JS without loading globally.
 */
function cmg_fq_register_assets() {
    $css_path = get_template_directory() . '/css/faq-drawer.css';
    $css_url  = get_template_directory_uri() . '/css/faq-drawer.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/faq-drawer.js';
    $js_url   = get_template_directory_uri() . '/assets/js/faq-drawer.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_register_style( 'cmg-faq-drawer', $css_url, array(), $css_ver );
    wp_register_script( 'cmg-faq-drawer', $js_url, array(), $js_ver, true );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post && (
            has_shortcode( $post->post_content, 'cmg_faq_drawer' ) ||
            has_shortcode( $post->post_content, 'faq_drawer' )
        ) ) {
            wp_enqueue_style( 'cmg-faq-drawer' );
            wp_enqueue_script( 'cmg-faq-drawer' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_fq_register_assets', 20 );

/**
 * Enqueue in Elementor preview only.
 */
function cmg_fq_elementor_preview_assets() {
    $css_path = get_template_directory() . '/css/faq-drawer.css';
    $css_url  = get_template_directory_uri() . '/css/faq-drawer.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/faq-drawer.js';
    $js_url   = get_template_directory_uri() . '/assets/js/faq-drawer.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    wp_enqueue_style( 'cmg-faq-drawer', $css_url, array(), $css_ver );
    wp_enqueue_script( 'cmg-faq-drawer', $js_url, array(), $js_ver, true );
}
add_action( 'elementor/preview/enqueue_styles', 'cmg_fq_elementor_preview_assets', 20 );
add_action( 'elementor/preview/enqueue_scripts', 'cmg_fq_elementor_preview_assets', 20 );

/**
 * Nested child shortcode [cmg_faq_item question="..."]Answer...[/cmg_faq_item].
 *
 * @param array       $atts    FAQ attributes.
 * @param string|null $content Answer HTML/text.
 * @return string
 */
function cmg_fq_child_item_shortcode( $atts, $content = null ) {
    if ( ! isset( $GLOBALS['cmg_fq_nested_items'] ) || ! is_array( $GLOBALS['cmg_fq_nested_items'] ) ) {
        return '';
    }

    $atts = shortcode_atts(
        array(
            'question' => '',
            'answer'   => '',
        ),
        $atts,
        'cmg_faq_item'
    );

    $answer = '' !== trim( (string) $atts['answer'] ) ? $atts['answer'] : trim( (string) $content );

    $GLOBALS['cmg_fq_nested_items'][] = array(
        'question' => sanitize_text_field( $atts['question'] ),
        'answer'   => wp_kses_post( $answer ),
    );

    return '';
}
add_shortcode( 'cmg_faq_item', 'cmg_fq_child_item_shortcode' );

/**
 * Shared HTML renderer for shortcode and Elementor widget.
 *
 * @param array $config Drawer configuration and FAQs array.
 * @return string
 */
function cmg_fq_render_markup( $config ) {
    static $printed_inline_assets = false;

    $css_path = get_template_directory() . '/css/faq-drawer.css';
    $css_url  = get_template_directory_uri() . '/css/faq-drawer.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    $js_path  = get_template_directory() . '/assets/js/faq-drawer.js';
    $js_url   = get_template_directory_uri() . '/assets/js/faq-drawer.js';
    $js_ver   = file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0';

    if ( ! wp_style_is( 'cmg-faq-drawer', 'registered' ) ) {
        wp_register_style( 'cmg-faq-drawer', $css_url, array(), $css_ver );
    }
    if ( ! wp_script_is( 'cmg-faq-drawer', 'registered' ) ) {
        wp_register_script( 'cmg-faq-drawer', $js_url, array(), $js_ver, true );
    }

    wp_enqueue_style( 'cmg-faq-drawer' );
    wp_enqueue_script( 'cmg-faq-drawer' );

    $title       = isset( $config['title'] ) ? trim( (string) $config['title'] ) : 'Need to know more?';
    $open_label  = isset( $config['open_label'] ) ? trim( (string) $config['open_label'] ) : 'View FAQs';
    $close_label = isset( $config['close_label'] ) ? trim( (string) $config['close_label'] ) : 'Hide FAQs';
    $faqs        = isset( $config['faqs'] ) && is_array( $config['faqs'] ) ? $config['faqs'] : array();

    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) ( isset( $config['class'] ) ? $config['class'] : '' ) ) ) );
    $section_class = trim( 'cm-fq-section ' . implode( ' ', $extra_classes ) );

    ob_start();

    if ( wp_doing_ajax() && ! $printed_inline_assets ) {
        if ( ! wp_style_is( 'cmg-faq-drawer', 'done' ) ) {
            echo '<link rel="stylesheet" href="' . esc_url( add_query_arg( 'ver', $css_ver, $css_url ) ) . '" />';
        }
        if ( ! wp_script_is( 'cmg-faq-drawer', 'done' ) ) {
            echo '<script src="' . esc_url( add_query_arg( 'ver', $js_ver, $js_url ) ) . '" defer></script>';
        }
        $printed_inline_assets = true;
    }
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>"
             data-open-label="<?php echo esc_attr( $open_label ); ?>"
             data-close-label="<?php echo esc_attr( $close_label ); ?>">
        <div class="cm-fq-container">
            <button type="button" class="cm-fq-trigger" aria-expanded="false">
                <span class="cm-fq-title"><?php echo esc_html( $title ); ?></span>
                <span class="cm-fq-action">
                    <span class="cm-fq-action-text"><?php echo esc_html( $open_label ); ?></span>
                    <svg class="cm-fq-chevron" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </span>
            </button>

            <div class="cm-fq-panel">
                <div class="cm-fq-panel-inner">
                    <div class="cm-fq-list">
                        <?php foreach ( $faqs as $item ) :
                            $q = isset( $item['question'] ) ? trim( (string) $item['question'] ) : '';
                            $a = isset( $item['answer'] ) ? trim( (string) $item['answer'] ) : '';
                            if ( '' === $q && '' === $a ) {
                                continue;
                            }
                            ?>
                            <div class="cm-fq-item">
                                <button type="button" class="cm-fq-q-btn" aria-expanded="false">
                                    <span><?php echo esc_html( $q ); ?></span>
                                    <svg class="cm-fq-q-icon" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                </button>
                                <div class="cm-fq-a-wrap">
                                    <div class="cm-fq-a-inner">
                                        <div class="cm-fq-a"><?php echo wp_kses_post( wpautop( do_shortcode( $a ) ) ); ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * Main shortcode renderer: [cmg_faq_drawer] / [faq_drawer].
 *
 * @param array       $atts    Shortcode attributes.
 * @param string|null $content Optional nested [cmg_faq_item] items.
 * @return string
 */
function cmg_render_faq_drawer_shortcode( $atts, $content = null ) {
    $saved = cmg_fq_get_settings();

    $atts = shortcode_atts(
        array(
            'title'       => $saved['title'],
            'open_label'  => $saved['open_label'],
            'close_label' => $saved['close_label'],
            'class'       => $saved['bg_class'],
        ),
        $atts,
        'cmg_faq_drawer'
    );

    $faqs = $saved['faqs'];
    if ( ! empty( $content ) && strpos( $content, 'cmg_faq_item' ) !== false ) {
        $GLOBALS['cmg_fq_nested_items'] = array();
        do_shortcode( $content );
        if ( ! empty( $GLOBALS['cmg_fq_nested_items'] ) ) {
            $faqs = $GLOBALS['cmg_fq_nested_items'];
        }
        unset( $GLOBALS['cmg_fq_nested_items'] );
    }

    $atts['faqs'] = $faqs;
    return cmg_fq_render_markup( $atts );
}
add_shortcode( 'cmg_faq_drawer', 'cmg_render_faq_drawer_shortcode' );
add_shortcode( 'faq_drawer', 'cmg_render_faq_drawer_shortcode' );

/**
 * Register native Elementor Widget ("CM FAQ Drawer").
 */
function cmg_fq_register_elementor_widget( $widgets_manager ) {
    $widget_file = get_template_directory() . '/includes/widgets/class-cm-faq-drawer-widget.php';
    if ( file_exists( $widget_file ) ) {
        require_once $widget_file;
        if ( class_exists( 'CMG_FAQ_Drawer_Widget' ) && method_exists( $widgets_manager, 'register' ) ) {
            $widgets_manager->register( new \CMG_FAQ_Drawer_Widget() );
        }
    }
}
add_action( 'elementor/widgets/register', 'cmg_fq_register_elementor_widget' );

/* ==========================================================================
   WORDPRESS ADMIN SETTINGS PAGE (Appearance -> FAQ Drawer)
   ========================================================================== */

if ( is_admin() ) {
    add_action( 'admin_menu', 'cmg_fq_add_admin_menu' );
}

/**
 * Register submenu under Appearance.
 */
function cmg_fq_add_admin_menu() {
    add_theme_page(
        'FAQ Drawer',
        'FAQ Drawer',
        'manage_options',
        'cmg-faq-drawer',
        'cmg_fq_render_admin_page'
    );
}

/**
 * Handle save/reset form submissions and render admin UI.
 */
function cmg_fq_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    if ( isset( $_POST['cmg_fq_action'] ) && check_admin_referer( 'cmg_fq_save_settings', 'cmg_fq_nonce' ) ) {
        if ( 'reset' === $_POST['cmg_fq_action'] ) {
            delete_option( CMG_FQ_OPTION_KEY );
            $notice = 'Default FAQs restored.';
        } elseif ( 'save' === $_POST['cmg_fq_action'] ) {
            $raw_faqs = isset( $_POST['faqs'] ) && is_array( $_POST['faqs'] ) ? wp_unslash( $_POST['faqs'] ) : array();
            $faqs     = array();

            foreach ( $raw_faqs as $row ) {
                if ( ! is_array( $row ) ) {
                    continue;
                }
                $q = isset( $row['question'] ) ? sanitize_text_field( $row['question'] ) : '';
                $a = isset( $row['answer'] ) ? wp_kses_post( $row['answer'] ) : '';
                if ( '' === $q && '' === $a ) {
                    continue;
                }
                $faqs[] = array(
                    'question' => $q,
                    'answer'   => $a,
                );
            }

            $new_settings = array(
                'title'       => isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : 'Need to know more?',
                'open_label'  => isset( $_POST['open_label'] ) ? sanitize_text_field( wp_unslash( $_POST['open_label'] ) ) : 'View FAQs',
                'close_label' => isset( $_POST['close_label'] ) ? sanitize_text_field( wp_unslash( $_POST['close_label'] ) ) : 'Hide FAQs',
                'bg_class'    => isset( $_POST['bg_class'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_class'] ) ) : '',
                'faqs'        => $faqs,
            );

            update_option( CMG_FQ_OPTION_KEY, $new_settings );
            $notice = 'FAQ Drawer settings saved.';
        }
    }

    $settings = cmg_fq_get_settings();
    ?>
    <div class="wrap">
        <h1>FAQ Drawer Settings</h1>

        <?php if ( '' !== $notice ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; margin: 16px 0; padding: 14px 18px;">
            <p style="margin: 0 0 8px;"><strong>Shortcode Usage (CSS &amp; JS load ONLY on pages where this shortcode is added):</strong></p>
            <code>[cmg_faq_drawer]</code>
            <p style="margin: 10px 0 4px;"><strong>Tip:</strong> Elementor ke andar <strong>CM FAQ Drawer</strong> widget use karke bhi unlimited FAQs seedhe sidebar se add/edit kar sakte hain.</p>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'cmg_fq_save_settings', 'cmg_fq_nonce' ); ?>
            <input type="hidden" name="cmg_fq_action" value="save" />

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cmg_fq_title">Left Title</label></th>
                    <td><input type="text" id="cmg_fq_title" name="title" class="regular-text" value="<?php echo esc_attr( $settings['title'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_fq_open">Right Label (Collapsed)</label></th>
                    <td><input type="text" id="cmg_fq_open" name="open_label" class="regular-text" value="<?php echo esc_attr( $settings['open_label'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_fq_close">Right Label (Expanded)</label></th>
                    <td><input type="text" id="cmg_fq_close" name="close_label" class="regular-text" value="<?php echo esc_attr( $settings['close_label'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_fq_bg_class">Extra CSS Class (Optional)</label></th>
                    <td><input type="text" id="cmg_fq_bg_class" name="bg_class" class="regular-text" value="<?php echo esc_attr( $settings['bg_class'] ); ?>" /></td>
                </tr>
            </table>

            <h2>FAQ Items</h2>
            <table class="widefat striped" id="cmg-fq-table" style="margin-top: 12px;">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer (HTML / Rich Text allowed)</th>
                        <th style="width: 75px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $settings['faqs'] as $idx => $item ) : ?>
                        <tr class="cmg-fq-row">
                            <td><input type="text" name="faqs[<?php echo esc_attr( $idx ); ?>][question]" value="<?php echo esc_attr( $item['question'] ); ?>" style="width:100%;" /></td>
                            <td><textarea name="faqs[<?php echo esc_attr( $idx ); ?>][answer]" rows="3" style="width:100%;"><?php echo esc_textarea( $item['answer'] ); ?></textarea></td>
                            <td><button type="button" class="button-link-delete cmg-fq-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 12px;">
                <button type="button" class="button" id="cmg-fq-add-row">+ Add FAQ</button>
            </p>

            <p class="submit">
                <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
            </p>
        </form>

        <form method="post" onsubmit="return confirm('Restore default FAQs?');">
            <?php wp_nonce_field( 'cmg_fq_save_settings', 'cmg_fq_nonce' ); ?>
            <input type="hidden" name="cmg_fq_action" value="reset" />
            <button type="submit" class="button button-secondary">Reset to Defaults</button>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var rowIndex = <?php echo (int) count( $settings['faqs'] ); ?>;

        $('#cmg-fq-add-row').on('click', function() {
            var row = '<tr class="cmg-fq-row">' +
                '<td><input type="text" name="faqs[' + rowIndex + '][question]" value="" style="width:100%;" placeholder="Question" /></td>' +
                '<td><textarea name="faqs[' + rowIndex + '][answer]" rows="3" style="width:100%;" placeholder="Answer"></textarea></td>' +
                '<td><button type="button" class="button-link-delete cmg-fq-remove-row">Remove</button></td>' +
            '</tr>';
            $('#cmg-fq-table tbody').append(row);
            rowIndex++;
        });

        $(document).on('click', '.cmg-fq-remove-row', function() {
            $(this).closest('tr').remove();
        });
    });
    </script>
    <?php
}
