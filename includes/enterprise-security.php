<?php
/**
 * CMGalaxy Enterprise Security / Compliance Strip
 *
 * Renders the "Enterprise-grade everything" responsive compliance section via
 * [cmg_enterprise_security] / [enterprise_security] shortcode OR via the
 * Elementor "CM Enterprise Security" widget.
 * Loads css/enterprise-security.css ONLY on pages where it is used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CMG_ES_OPTION_KEY', 'cmg_enterprise_security_settings' );

/**
 * Default configuration and 4 compliance badges.
 *
 * @return array
 */
function cmg_es_get_defaults() {
    return array(
        'heading'      => "Enterprise-grade\neverything",
        'subtitle'     => "Out of the box security & AI that's even more private than AI Models",
        'support_text' => '24/7 SUPPORT',
        'bg_class'     => '',
        'badges'       => array(
            array(
                'label'  => 'SOC 2 TYPE II',
                'preset' => 'soc2',
                'image'  => '',
                'url'    => '',
            ),
            array(
                'label'  => 'ISO 27001',
                'preset' => 'iso27001',
                'image'  => '',
                'url'    => '',
            ),
            array(
                'label'  => 'GDPR',
                'preset' => 'gdpr',
                'image'  => '',
                'url'    => '',
            ),
            array(
                'label'  => 'HIPAA',
                'preset' => 'hipaa',
                'image'  => '',
                'url'    => '',
            ),
        ),
    );
}

/**
 * Retrieve saved settings merged with defaults.
 *
 * @return array
 */
function cmg_es_get_settings() {
    $defaults = cmg_es_get_defaults();
    $saved    = get_option( CMG_ES_OPTION_KEY, array() );

    if ( ! is_array( $saved ) ) {
        return $defaults;
    }

    $settings = wp_parse_args( $saved, $defaults );

    if ( ! isset( $saved['badges'] ) || ! is_array( $saved['badges'] ) || empty( $saved['badges'] ) ) {
        $settings['badges'] = $defaults['badges'];
    }

    return $settings;
}

/**
 * Built-in crisp SVG icons matching the reference compliance badges.
 *
 * @param string $preset Preset key.
 * @return string
 */
function cmg_es_get_preset_svg( $preset ) {
    switch ( $preset ) {
        case 'soc2':
            return '<svg viewBox="0 0 96 96" aria-hidden="true">' .
                '<circle cx="48" cy="48" r="38" fill="none" stroke="#D4D4D8" stroke-width="2.5"/>' .
                '<path d="M18 72 A38 38 0 0 0 78 72" fill="none" stroke="#27272A" stroke-width="2.5" stroke-linecap="round"/>' .
                '<text x="48" y="45" text-anchor="middle" font-family="system-ui, -apple-system, sans-serif" font-size="11" font-weight="500" fill="#A1A1AA" letter-spacing="0.5">AICPA</text>' .
                '<text x="48" y="61" text-anchor="middle" font-family="system-ui, -apple-system, sans-serif" font-size="13.5" font-weight="700" fill="#27272A" letter-spacing="0.4">SOC 2</text>' .
                '</svg>';

        case 'iso27001':
            return '<svg viewBox="0 0 110 80" aria-hidden="true">' .
                '<path d="M8 40 C20 24, 38 24, 48 40 C38 56, 20 56, 8 40 Z" fill="none" stroke="#27272A" stroke-width="2.2"/>' .
                '<circle cx="28" cy="40" r="10.5" fill="#27272A"/>' .
                '<path d="M22.5 40.5 L26.5 44.5 L35 33.5" fill="none" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>' .
                '<text x="52" y="29" font-family="system-ui, -apple-system, sans-serif" font-size="10.5" font-weight="700" fill="#27272A">ISO 27001</text>' .
                '<rect x="52" y="33" width="52" height="16" rx="1.5" fill="#27272A"/>' .
                '<text x="78" y="44.5" text-anchor="middle" font-family="system-ui, -apple-system, sans-serif" font-size="9.5" font-weight="700" fill="#FFFFFF" letter-spacing="0.3">CERTIFIED</text>' .
                '<text x="52" y="59" font-family="system-ui, -apple-system, sans-serif" font-size="9" font-weight="500" fill="#52525B">by schellman</text>' .
                '</svg>';

        case 'gdpr':
            $stars = '';
            for ( $i = 0; $i < 12; $i++ ) {
                $angle = deg2rad( $i * 30 - 90 );
                $cx    = 48 + 33 * cos( $angle );
                $cy    = 48 + 33 * sin( $angle );
                $stars .= sprintf(
                    '<circle cx="%.2f" cy="%.2f" r="2.2" fill="#A1A1AA"/>',
                    $cx,
                    $cy
                );
            }
            return '<svg viewBox="0 0 96 96" aria-hidden="true">' .
                $stars .
                '<text x="48" y="53" text-anchor="middle" font-family="system-ui, -apple-system, sans-serif" font-size="15" font-weight="700" fill="#27272A" letter-spacing="0.8">GDPR</text>' .
                '</svg>';

        case 'hipaa':
            return '<svg viewBox="0 0 96 96" aria-hidden="true">' .
                '<line x1="48" y1="16" x2="48" y2="82" stroke="#3F3F46" stroke-width="2.8" stroke-linecap="round"/>' .
                '<circle cx="48" cy="14" r="3.5" fill="#3F3F46"/>' .
                '<path d="M48 24 C34 14, 18 18, 12 26 C22 28, 34 32, 46 34" fill="#3F3F46" opacity="0.92"/>' .
                '<path d="M48 24 C62 14, 78 18, 84 26 C74 28, 62 32, 50 34" fill="#3F3F46" opacity="0.92"/>' .
                '<path d="M48 36 C36 42, 36 50, 48 55 C60 60, 60 68, 48 74" fill="none" stroke="#3F3F46" stroke-width="2.4" stroke-linecap="round"/>' .
                '<path d="M48 36 C60 42, 60 50, 48 55 C36 60, 36 68, 48 74" fill="none" stroke="#52525B" stroke-width="2.4" stroke-linecap="round"/>' .
                '</svg>';

        default:
            return '';
    }
}

/**
 * Available preset labels.
 *
 * @return array
 */
function cmg_es_get_preset_labels() {
    return array(
        ''         => '-- Custom Image Only --',
        'soc2'     => 'AICPA SOC 2',
        'iso27001' => 'ISO 27001 Certified',
        'gdpr'     => 'GDPR',
        'hipaa'    => 'HIPAA',
    );
}

/**
 * Register CSS without loading globally.
 */
function cmg_es_register_assets() {
    $css_path = get_template_directory() . '/css/enterprise-security.css';
    $css_url  = get_template_directory_uri() . '/css/enterprise-security.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    wp_register_style( 'cmg-enterprise-security', $css_url, array(), $css_ver );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post && (
            has_shortcode( $post->post_content, 'cmg_enterprise_security' ) ||
            has_shortcode( $post->post_content, 'enterprise_security' )
        ) ) {
            wp_enqueue_style( 'cmg-enterprise-security' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_es_register_assets', 20 );

/**
 * Enqueue in Elementor preview only.
 */
function cmg_es_elementor_preview_assets() {
    $css_path = get_template_directory() . '/css/enterprise-security.css';
    $css_url  = get_template_directory_uri() . '/css/enterprise-security.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    wp_enqueue_style( 'cmg-enterprise-security', $css_url, array(), $css_ver );
}
add_action( 'elementor/preview/enqueue_styles', 'cmg_es_elementor_preview_assets', 20 );

/**
 * Nested child shortcode [cmg_security_badge] for per-page badge overrides.
 *
 * @param array $atts Badge attributes.
 * @return string
 */
function cmg_es_child_badge_shortcode( $atts ) {
    if ( ! isset( $GLOBALS['cmg_es_nested_badges'] ) || ! is_array( $GLOBALS['cmg_es_nested_badges'] ) ) {
        return '';
    }

    $atts = shortcode_atts(
        array(
            'label'  => '',
            'preset' => '',
            'image'  => '',
            'url'    => '',
        ),
        $atts,
        'cmg_security_badge'
    );

    $GLOBALS['cmg_es_nested_badges'][] = array(
        'label'  => sanitize_text_field( $atts['label'] ),
        'preset' => sanitize_key( $atts['preset'] ),
        'image'  => esc_url_raw( $atts['image'] ),
        'url'    => esc_url_raw( $atts['url'] ),
    );

    return '';
}
add_shortcode( 'cmg_security_badge', 'cmg_es_child_badge_shortcode' );

/**
 * Shared HTML renderer for shortcode and Elementor widget.
 *
 * @param array $config Configuration and badges array.
 * @return string
 */
function cmg_es_render_markup( $config ) {
    static $printed_inline_link = false;

    $css_path = get_template_directory() . '/css/enterprise-security.css';
    $css_url  = get_template_directory_uri() . '/css/enterprise-security.css';
    $css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    if ( ! wp_style_is( 'cmg-enterprise-security', 'registered' ) ) {
        wp_register_style( 'cmg-enterprise-security', $css_url, array(), $css_ver );
    }
    wp_enqueue_style( 'cmg-enterprise-security' );

    $heading      = isset( $config['heading'] ) ? trim( (string) $config['heading'] ) : '';
    $subtitle     = isset( $config['subtitle'] ) ? trim( (string) $config['subtitle'] ) : '';
    $support_text = isset( $config['support_text'] ) ? trim( (string) $config['support_text'] ) : '';
    $badges       = isset( $config['badges'] ) && is_array( $config['badges'] ) ? $config['badges'] : array();

    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) ( isset( $config['class'] ) ? $config['class'] : '' ) ) ) );
    $section_class = trim( 'cm-es-section ' . implode( ' ', $extra_classes ) );
    $cols_count    = max( 1, min( 6, count( $badges ) ) );

    ob_start();

    if ( wp_doing_ajax() && ! $printed_inline_link && ! wp_style_is( 'cmg-enterprise-security', 'done' ) ) {
        echo '<link rel="stylesheet" href="' . esc_url( add_query_arg( 'ver', $css_ver, $css_url ) ) . '" />';
        $printed_inline_link = true;
    }
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>">
        <div class="cm-es-container">
            <div class="cm-es-grid">
                <div class="cm-es-copy">
                    <?php if ( '' !== $heading ) : ?>
                        <h2 class="cm-es-heading"><?php echo nl2br( wp_kses_post( $heading ) ); ?></h2>
                    <?php endif; ?>

                    <?php if ( '' !== $subtitle ) : ?>
                        <p class="cm-es-subtitle"><?php echo esc_html( $subtitle ); ?></p>
                    <?php endif; ?>
                </div>

                <?php if ( '' !== $support_text ) : ?>
                    <div class="cm-es-support">
                        <svg viewBox="0 0 24 24" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9.5"/>
                            <ellipse cx="12" cy="12" rx="4.2" ry="9.5"/>
                            <line x1="2.5" y1="12" x2="21.5" y2="12"/>
                        </svg>
                        <span><?php echo esc_html( $support_text ); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $badges ) ) : ?>
                    <div class="cm-es-badges" style="--cm-es-cols: <?php echo esc_attr( $cols_count ); ?>;">
                        <?php foreach ( $badges as $badge ) :
                            $label  = isset( $badge['label'] ) ? trim( (string) $badge['label'] ) : '';
                            $preset = isset( $badge['preset'] ) ? sanitize_key( $badge['preset'] ) : '';
                            $image  = isset( $badge['image'] ) ? trim( (string) $badge['image'] ) : '';
                            $url    = isset( $badge['url'] ) ? trim( (string) $badge['url'] ) : '';

                            $svg = ( '' === $image && '' !== $preset ) ? cmg_es_get_preset_svg( $preset ) : '';
                            if ( '' === $image && '' === $svg && '' === $label ) {
                                continue;
                            }

                            $tag_open  = '' !== $url
                                ? '<a class="cm-es-badge" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">'
                                : '<div class="cm-es-badge">';
                            $tag_close = '' !== $url ? '</a>' : '</div>';

                            echo $tag_open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            ?>
                                <div class="cm-es-badge-visual">
                                    <?php if ( '' !== $image ) : ?>
                                        <img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $label ); ?>" loading="lazy" decoding="async" />
                                    <?php elseif ( '' !== $svg ) : ?>
                                        <?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    <?php endif; ?>
                                </div>
                                <?php if ( '' !== $label ) : ?>
                                    <div class="cm-es-badge-label"><?php echo esc_html( $label ); ?></div>
                                <?php endif; ?>
                            <?php
                            echo $tag_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}

/**
 * Main shortcode renderer: [cmg_enterprise_security] / [enterprise_security].
 *
 * @param array       $atts    Shortcode attributes.
 * @param string|null $content Optional nested [cmg_security_badge] items.
 * @return string
 */
function cmg_render_enterprise_security_shortcode( $atts, $content = null ) {
    $saved = cmg_es_get_settings();

    $atts = shortcode_atts(
        array(
            'heading'      => $saved['heading'],
            'subtitle'     => $saved['subtitle'],
            'support_text' => $saved['support_text'],
            'class'        => $saved['bg_class'],
        ),
        $atts,
        'cmg_enterprise_security'
    );

    $badges = $saved['badges'];
    if ( ! empty( $content ) && strpos( $content, 'cmg_security_badge' ) !== false ) {
        $GLOBALS['cmg_es_nested_badges'] = array();
        do_shortcode( $content );
        if ( ! empty( $GLOBALS['cmg_es_nested_badges'] ) ) {
            $badges = $GLOBALS['cmg_es_nested_badges'];
        }
        unset( $GLOBALS['cmg_es_nested_badges'] );
    }

    $atts['badges'] = $badges;
    return cmg_es_render_markup( $atts );
}
add_shortcode( 'cmg_enterprise_security', 'cmg_render_enterprise_security_shortcode' );
add_shortcode( 'enterprise_security', 'cmg_render_enterprise_security_shortcode' );

/**
 * Register native Elementor Widget ("CM Enterprise Security").
 */
function cmg_es_register_elementor_widget( $widgets_manager ) {
    $widget_file = get_template_directory() . '/includes/widgets/class-cm-enterprise-security-widget.php';
    if ( file_exists( $widget_file ) ) {
        require_once $widget_file;
        if ( class_exists( 'CMG_Enterprise_Security_Widget' ) && method_exists( $widgets_manager, 'register' ) ) {
            $widgets_manager->register( new \CMG_Enterprise_Security_Widget() );
        }
    }
}
add_action( 'elementor/widgets/register', 'cmg_es_register_elementor_widget' );

/* ==========================================================================
   WORDPRESS ADMIN SETTINGS PAGE (Appearance -> Enterprise Security)
   ========================================================================== */

if ( is_admin() ) {
    add_action( 'admin_menu', 'cmg_es_add_admin_menu' );
    add_action( 'admin_enqueue_scripts', 'cmg_es_admin_enqueue_assets' );
}

/**
 * Register submenu under Appearance.
 */
function cmg_es_add_admin_menu() {
    add_theme_page(
        'Enterprise Security',
        'Enterprise Security',
        'manage_options',
        'cmg-enterprise-security',
        'cmg_es_render_admin_page'
    );
}

/**
 * Enqueue WP Media library only on Enterprise Security admin screen.
 *
 * @param string $hook Current admin hook.
 */
function cmg_es_admin_enqueue_assets( $hook ) {
    if ( 'appearance_page_cmg-enterprise-security' !== $hook ) {
        return;
    }
    wp_enqueue_media();
}

/**
 * Handle save/reset form submissions and render admin UI.
 */
function cmg_es_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    if ( isset( $_POST['cmg_es_action'] ) && check_admin_referer( 'cmg_es_save_settings', 'cmg_es_nonce' ) ) {
        if ( 'reset' === $_POST['cmg_es_action'] ) {
            delete_option( CMG_ES_OPTION_KEY );
            $notice = 'Default Enterprise Security section restored.';
        } elseif ( 'save' === $_POST['cmg_es_action'] ) {
            $raw_badges = isset( $_POST['badges'] ) && is_array( $_POST['badges'] ) ? wp_unslash( $_POST['badges'] ) : array();
            $badges     = array();

            foreach ( $raw_badges as $row ) {
                if ( ! is_array( $row ) ) {
                    continue;
                }
                $label  = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
                $preset = isset( $row['preset'] ) ? sanitize_key( $row['preset'] ) : '';
                $image  = isset( $row['image'] ) ? esc_url_raw( trim( $row['image'] ) ) : '';
                if ( '' === $label && '' === $preset && '' === $image ) {
                    continue;
                }
                $badges[] = array(
                    'label'  => $label,
                    'preset' => $preset,
                    'image'  => $image,
                    'url'    => isset( $row['url'] ) ? esc_url_raw( trim( $row['url'] ) ) : '',
                );
            }

            $new_settings = array(
                'heading'      => isset( $_POST['heading'] ) ? wp_kses_post( wp_unslash( $_POST['heading'] ) ) : '',
                'subtitle'     => isset( $_POST['subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['subtitle'] ) ) : '',
                'support_text' => isset( $_POST['support_text'] ) ? sanitize_text_field( wp_unslash( $_POST['support_text'] ) ) : '',
                'bg_class'     => isset( $_POST['bg_class'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_class'] ) ) : '',
                'badges'       => $badges,
            );

            update_option( CMG_ES_OPTION_KEY, $new_settings );
            $notice = 'Enterprise Security settings saved.';
        }
    }

    $settings = cmg_es_get_settings();
    $presets  = cmg_es_get_preset_labels();
    ?>
    <div class="wrap">
        <h1>Enterprise Security Section Settings</h1>

        <?php if ( '' !== $notice ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; margin: 16px 0; padding: 14px 18px;">
            <p style="margin: 0 0 8px;"><strong>Shortcode Usage (CSS loads ONLY on pages where this shortcode is added):</strong></p>
            <code>[cmg_enterprise_security]</code>
            <p style="margin: 10px 0 4px;"><strong>Tip:</strong> Elementor ke andar <strong>CM Enterprise Security</strong> widget use karke bhi directly sidebar se edit kar sakte hain.</p>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'cmg_es_save_settings', 'cmg_es_nonce' ); ?>
            <input type="hidden" name="cmg_es_action" value="save" />

            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cmg_es_heading">Heading (Left)</label></th>
                    <td><textarea id="cmg_es_heading" name="heading" rows="2" class="regular-text"><?php echo esc_textarea( $settings['heading'] ); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_es_subtitle">Subtitle</label></th>
                    <td><input type="text" id="cmg_es_subtitle" name="subtitle" class="large-text" value="<?php echo esc_attr( $settings['subtitle'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_es_support">Bottom Support Text</label></th>
                    <td><input type="text" id="cmg_es_support" name="support_text" class="regular-text" value="<?php echo esc_attr( $settings['support_text'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_es_bg_class">Extra Wrapper CSS Class (Optional)</label></th>
                    <td><input type="text" id="cmg_es_bg_class" name="bg_class" class="regular-text" value="<?php echo esc_attr( $settings['bg_class'] ); ?>" /></td>
                </tr>
            </table>

            <h2>Compliance Badges</h2>
            <table class="widefat striped" id="cmg-es-badges-table" style="margin-top: 12px;">
                <thead>
                    <tr>
                        <th>Label</th>
                        <th>Built-in SVG Preset</th>
                        <th>Custom Image URL (Optional)</th>
                        <th>Link URL (Optional)</th>
                        <th style="width: 75px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $settings['badges'] as $idx => $badge ) : ?>
                        <tr class="cmg-es-row">
                            <td><input type="text" name="badges[<?php echo esc_attr( $idx ); ?>][label]" value="<?php echo esc_attr( $badge['label'] ); ?>" style="width:100%;" /></td>
                            <td>
                                <select name="badges[<?php echo esc_attr( $idx ); ?>][preset]" style="width:100%;">
                                    <?php foreach ( $presets as $key => $text ) : ?>
                                        <option value="<?php echo esc_attr( $key ); ?>" <?php selected( isset( $badge['preset'] ) ? $badge['preset'] : '', $key ); ?>><?php echo esc_html( $text ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <div style="display:flex;gap:4px;">
                                    <input type="text" name="badges[<?php echo esc_attr( $idx ); ?>][image]" value="<?php echo esc_attr( isset( $badge['image'] ) ? $badge['image'] : '' ); ?>" class="cmg-es-img-input" style="width:100%;" placeholder="https://..." />
                                    <button type="button" class="button cmg-es-upload-btn">Upload</button>
                                </div>
                            </td>
                            <td><input type="text" name="badges[<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_attr( isset( $badge['url'] ) ? $badge['url'] : '' ); ?>" style="width:100%;" placeholder="https://..." /></td>
                            <td><button type="button" class="button-link-delete cmg-es-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 12px;">
                <button type="button" class="button" id="cmg-es-add-row">+ Add Badge</button>
            </p>

            <p class="submit">
                <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
            </p>
        </form>

        <form method="post" onsubmit="return confirm('Restore default Enterprise Security settings?');">
            <?php wp_nonce_field( 'cmg_es_save_settings', 'cmg_es_nonce' ); ?>
            <input type="hidden" name="cmg_es_action" value="reset" />
            <button type="submit" class="button button-secondary">Reset to Defaults</button>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var rowIndex = <?php echo (int) count( $settings['badges'] ); ?>;
        var presets = <?php echo wp_json_encode( $presets ); ?>;

        $('#cmg-es-add-row').on('click', function() {
            var opts = '';
            $.each(presets, function(k, v) {
                opts += '<option value="' + k + '">' + $('<div>').text(v).html() + '</option>';
            });
            var row = '<tr class="cmg-es-row">' +
                '<td><input type="text" name="badges[' + rowIndex + '][label]" value="" style="width:100%;" /></td>' +
                '<td><select name="badges[' + rowIndex + '][preset]" style="width:100%;">' + opts + '</select></td>' +
                '<td><div style="display:flex;gap:4px;"><input type="text" name="badges[' + rowIndex + '][image]" value="" class="cmg-es-img-input" style="width:100%;" placeholder="https://..." /><button type="button" class="button cmg-es-upload-btn">Upload</button></div></td>' +
                '<td><input type="text" name="badges[' + rowIndex + '][url]" value="" style="width:100%;" placeholder="https://..." /></td>' +
                '<td><button type="button" class="button-link-delete cmg-es-remove-row">Remove</button></td>' +
            '</tr>';
            $('#cmg-es-badges-table tbody').append(row);
            rowIndex++;
        });

        $(document).on('click', '.cmg-es-remove-row', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('click', '.cmg-es-upload-btn', function(e) {
            e.preventDefault();
            var $input = $(this).closest('tr').find('.cmg-es-img-input');
            var frame = wp.media({
                title: 'Select Badge Image',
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
