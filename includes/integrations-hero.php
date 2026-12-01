<?php
/**
 * CMGalaxy Integrations Hero Shortcode & Settings
 *
 * Renders the floating-logo integrations hero section via [cmg_integrations_hero]
 * (or [integrations_hero]) and loads css/integrations-hero.css ONLY on pages
 * where the shortcode is used.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'CMG_IH_OPTION_KEY', 'cmg_integrations_hero_settings' );

/**
 * Default configuration and 17 default scattered logos.
 *
 * @return array
 */
function cmg_ih_get_defaults() {
    return array(
        'subtitle'       => 'Showcase what matters to you most',
        'title'          => 'Bring it all together in',
        'gradient_title' => 'one simple dashboard.',
        'title_tag'      => 'h2',
        'btn_text'       => 'Start free trial',
        'btn_url'        => '#',
        'btn_target'     => '_self',
        'bg_class'       => '',
        'speed'          => '4',
        'logos'          => array(
            array(
                'name'   => 'Google',
                'preset' => 'google',
                'image'  => '',
                'url'    => '',
                'top'    => '6%',
                'left'   => '16%',
                'group'  => '1',
            ),
            array(
                'name'   => 'Microsoft',
                'preset' => 'microsoft',
                'image'  => '',
                'url'    => '',
                'top'    => '23%',
                'left'   => '6%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Salesforce',
                'preset' => 'salesforce',
                'image'  => '',
                'url'    => '',
                'top'    => '29%',
                'left'   => '21%',
                'group'  => '1',
            ),
            array(
                'name'   => 'Meta',
                'preset' => 'meta',
                'image'  => '',
                'url'    => '',
                'top'    => '47%',
                'left'   => '13%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Google Ads',
                'preset' => 'google-ads',
                'image'  => '',
                'url'    => '',
                'top'    => '71%',
                'left'   => '6%',
                'group'  => '1',
            ),
            array(
                'name'   => 'LinkedIn',
                'preset' => 'linkedin',
                'image'  => '',
                'url'    => '',
                'top'    => '66%',
                'left'   => '23%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Google Marketing Platform',
                'preset' => 'dv360',
                'image'  => '',
                'url'    => '',
                'top'    => '89%',
                'left'   => '16%',
                'group'  => '1',
            ),
            array(
                'name'   => 'Messenger',
                'preset' => 'messenger',
                'image'  => '',
                'url'    => '',
                'top'    => '94%',
                'left'   => '28%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Amazon',
                'preset' => 'amazon',
                'image'  => '',
                'url'    => '',
                'top'    => '88%',
                'left'   => '43%',
                'group'  => '1',
            ),
            array(
                'name'   => 'TikTok',
                'preset' => 'tiktok',
                'image'  => '',
                'url'    => '',
                'top'    => '91%',
                'left'   => '58%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Shopify',
                'preset' => 'shopify',
                'image'  => '',
                'url'    => '',
                'top'    => '5%',
                'left'   => '77%',
                'group'  => '1',
            ),
            array(
                'name'   => 'Pinterest',
                'preset' => 'pinterest',
                'image'  => '',
                'url'    => '',
                'top'    => '21%',
                'left'   => '89%',
                'group'  => '2',
            ),
            array(
                'name'   => 'Instagram',
                'preset' => 'instagram',
                'image'  => '',
                'url'    => '',
                'top'    => '27%',
                'left'   => '73%',
                'group'  => '1',
            ),
            array(
                'name'   => 'Facebook',
                'preset' => 'facebook',
                'image'  => '',
                'url'    => '',
                'top'    => '49%',
                'left'   => '81%',
                'group'  => '2',
            ),
            array(
                'name'   => 'YouTube',
                'preset' => 'youtube',
                'image'  => '',
                'url'    => '',
                'top'    => '72%',
                'left'   => '70%',
                'group'  => '1',
            ),
            array(
                'name'   => 'X',
                'preset' => 'x',
                'image'  => '',
                'url'    => '',
                'top'    => '88%',
                'left'   => '72%',
                'group'  => '2',
            ),
            array(
                'name'   => 'WhatsApp',
                'preset' => 'whatsapp',
                'image'  => '',
                'url'    => '',
                'top'    => '75%',
                'left'   => '85%',
                'group'  => '1',
            ),
        ),
    );
}

/**
 * Retrieve saved settings merged with defaults.
 *
 * @return array
 */
function cmg_ih_get_settings() {
    $defaults = cmg_ih_get_defaults();
    $saved    = get_option( CMG_IH_OPTION_KEY, array() );

    if ( ! is_array( $saved ) ) {
        return $defaults;
    }

    $settings = wp_parse_args( $saved, $defaults );

    if ( ! isset( $saved['logos'] ) || ! is_array( $saved['logos'] ) ) {
        $settings['logos'] = $defaults['logos'];
    }

    return $settings;
}

/**
 * Available built-in SVG logo presets.
 *
 * @return array
 */
function cmg_ih_get_preset_labels() {
    return array(
        ''           => '-- Custom Image Only --',
        'google'     => 'Google',
        'microsoft'  => 'Microsoft',
        'salesforce' => 'Salesforce',
        'meta'       => 'Meta',
        'google-ads' => 'Google Ads',
        'linkedin'   => 'LinkedIn',
        'dv360'      => 'Google Marketing (DV360)',
        'messenger'  => 'Messenger',
        'amazon'     => 'Amazon',
        'tiktok'     => 'TikTok',
        'shopify'    => 'Shopify',
        'pinterest'  => 'Pinterest',
        'instagram'  => 'Instagram',
        'facebook'   => 'Facebook',
        'youtube'    => 'YouTube',
        'x'          => 'X (Twitter)',
        'whatsapp'   => 'WhatsApp',
    );
}

/**
 * Built-in crisp SVG icons matching the reference brand logos.
 *
 * @param string $preset Preset key.
 * @return string
 */
function cmg_ih_get_preset_svg( $preset ) {
    static $uid = 0;
    $uid++;

    switch ( $preset ) {
        case 'google':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59a14.5 14.5 0 0 1 0-9.18l-7.98-6.19a24.01 24.01 0 0 0 0 21.56l7.98-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';

        case 'microsoft':
            return '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="1" y="1" width="10" height="10" fill="#F25022"/><rect x="13" y="1" width="10" height="10" fill="#7FBA00"/><rect x="1" y="13" width="10" height="10" fill="#00A4EF"/><rect x="13" y="13" width="10" height="10" fill="#FFB900"/></svg>';

        case 'salesforce':
            return '<svg viewBox="0 0 48 34" aria-hidden="true"><path fill="#00A1E0" d="M20.2 5.4c1.7-1.8 4.1-2.9 6.8-2.9 4.2 0 7.7 2.8 8.8 6.6 1.2-.5 2.5-.8 3.9-.8 5.2 0 9.3 4.2 9.3 9.4 0 5.1-4 9.3-9.1 9.4H11.4C6.2 27.1 2 22.9 2 17.7c0-4.6 3.3-8.5 7.7-9.2.9-3.9 4.4-6.8 8.6-6.8.7 0 1.3.1 1.9.3v3.4z"/></svg>';

        case 'meta':
            return '<svg viewBox="0 0 48 32" aria-hidden="true"><path fill="none" stroke="#0081FB" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" d="M13.5 6.5c-4.7 0-8.5 5.4-8.5 11.5 0 4.6 2.7 7.5 6.3 7.5 3.6 0 6.5-3.3 10.6-10.2l2.1-3.5c3.5-5.7 6.3-8.3 9.9-8.3 4.9 0 9.1 5.3 9.1 12.1 0 6.1-3.4 9.9-7.8 9.9-3.8 0-6.7-2.8-10.3-9.1l-1.9-3.3C19.5 7.7 16.9 6.5 13.5 6.5z"/></svg>';

        case 'google-ads':
            return '<svg viewBox="0 0 48 44" aria-hidden="true"><path fill="#FBBC04" d="M4.2 33.4L18.4 8.8a4.7 4.7 0 0 1 8.1 4.7L12.3 38.1a4.7 4.7 0 0 1-8.1-4.7z"/><path fill="#4285F4" d="M29.6 8.8l14.2 24.6a4.7 4.7 0 1 1-8.1 4.7L21.5 13.5a4.7 4.7 0 0 1 8.1-4.7z"/><circle cx="8.3" cy="35.8" r="4.8" fill="#34A853"/></svg>';

        case 'linkedin':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><rect width="48" height="48" rx="8" fill="#0A66C2"/><path fill="#FFFFFF" d="M14.5 19.5h5v16h-5v-16zm2.5-8a2.9 2.9 0 1 1 0 5.8 2.9 2.9 0 0 1 0-5.8zm6.5 8h4.8v2.2h.1c.7-1.3 2.3-2.6 4.8-2.6 5.1 0 6.1 3.4 6.1 7.8v8.6h-5v-7.6c0-1.8 0-4.2-2.5-4.2s-2.9 2-2.9 4v7.8h-5v-16z"/></svg>';

        case 'dv360':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#81C995" d="M11 7.5c0-2.7 2.9-4.4 5.3-3.1l22.4 12.9c2.4 1.4 2.4 4.8 0 6.2L16.3 36.4c-2.4 1.4-5.3-.3-5.3-3.1V7.5z"/><path fill="#34A853" d="M11 24v16.5c0 2.7 2.9 4.4 5.3 3.1l15.5-8.9-14.6-8.4L11 24z"/><path fill="#1E8E3E" d="M11 7.5c0-2.7 2.9-4.4 5.3-3.1l9.1 5.2L11 18V7.5z"/></svg>';

        case 'messenger':
            $grad_id = 'cmg-ih-msg-' . $uid;
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="' . esc_attr( $grad_id ) . '" x1="15%" y1="85%" x2="85%" y2="15%"><stop offset="0%" stop-color="#0099FF"/><stop offset="60%" stop-color="#A033FF"/><stop offset="100%" stop-color="#FF5280"/></linearGradient></defs><path fill="url(#' . esc_attr( $grad_id ) . ')" d="M24 4C12.95 4 4 12.3 4 22.54c0 5.83 2.91 11.03 7.45 14.43V44l6.8-3.73c1.82.5 3.75.77 5.75.77 11.05 0 20-8.3 20-18.54S35.05 4 24 4z"/><path fill="#FFFFFF" d="M25.98 27.47l-5.1-5.44-9.95 5.44 10.94-11.61 5.22 5.44 9.83-5.44-10.94 11.61z"/></svg>';

        case 'amazon':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#111111" d="M29.4 27.6c-1.5 1.1-3.5 1.7-5.6 1.7-3.4 0-6-1.9-6-5.2 0-4.2 3.8-6.4 9.3-6.4h1.7v-1.2c0-2.3-1.4-3.3-3.7-3.3-2 0-3.5.7-4.5 1.8l-2.4-2.5c1.7-1.8 4.2-2.8 7.3-2.8 4.8 0 7.7 2.4 7.7 6.9v9c0 1.4.4 2.3 1.1 3l-3.4 1.6c-.7-.7-1.1-1.5-1.5-2.6zm-.6-6.8h-1.4c-3.3 0-5.1 1.1-5.1 3.1 0 1.6 1.1 2.5 2.8 2.5 2.1 0 3.7-1.3 3.7-3.4v-2.2z"/><path fill="#FF9900" d="M37.8 35.1c-4.2 3.1-10.3 4.8-15.6 4.8-7.4 0-14-2.7-19-7.3-.4-.4-.1-.9.4-.6 5.4 3.1 12.1 5 19 5 4.7 0 9.8-1 14.5-3 .7-.3 1.3.5.7 1.1zm1.8-2c-.5-.7-3.5-.3-4.9-.2-.4.1-.5-.3-.1-.6 2.4-1.7 6.3-1.2 6.8-.6.5.6-.1 4.5-2.4 6.4-.3.3-.7.1-.5-.3.5-1.2 1.6-4 1.1-4.7z"/></svg>';

        case 'tiktok':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#25F4EE" d="M31.5 7.5h-4.7v21.2a5.8 5.8 0 1 1-4.1-5.5v-4.8a10.6 10.6 0 1 0 8.8 10.4V17.4c2.1 1.5 4.6 2.4 7.4 2.4v-4.7c-3.9-.2-7-3.4-7.4-7.6z"/><path fill="#FE2C55" d="M33.2 9.2h-4.7v21.2a5.8 5.8 0 1 1-4.1-5.5v-4.8a10.6 10.6 0 1 0 8.8 10.4V19.1c2.1 1.5 4.6 2.4 7.4 2.4v-4.7c-3.9-.2-7-3.4-7.4-7.6z"/><path fill="#000000" d="M32.3 8.3h-4.7v21.2a5.8 5.8 0 1 1-4.1-5.5v-4.8a10.6 10.6 0 1 0 8.8 10.4V18.2c2.1 1.5 4.6 2.4 7.4 2.4v-4.7c-3.9-.2-7-3.4-7.4-7.6z"/></svg>';

        case 'shopify':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#95BF47" d="M38.2 11.4c-.1-.6-.6-1-1.2-1h-4.3c-.4-3-2.9-5.4-6-5.4-.5 0-1 .1-1.5.2-.9-1.1-2.2-1.7-3.6-1.7-3.2 0-5.9 2.9-6.3 6.9h-3.4c-.6 0-1.1.4-1.2 1L7.3 40.3c-.1.7.4 1.3 1.2 1.3h31c.7 0 1.3-.6 1.2-1.3l-2.5-28.9z"/><path fill="#5E8E3E" d="M37 10.4h-4.3c-.1 0-.2 0-.3.1v31.1h7.1c.7 0 1.3-.6 1.2-1.3l-2.5-28.9c-.1-.6-.6-1-1.2-1z"/><path fill="#FFFFFF" d="M25.6 20.6c-.9-.4-2.1-.7-3-.4-1.1.3-1.4 1.1-1.2 1.8.3 1 1.7 1.4 2.8 1.9 2.2 1 3.3 2.5 2.8 4.8-.6 2.6-3.1 4.2-6 3.9-1.6-.2-3.1-.8-4-1.6l1.1-2.6c.9.7 2.1 1.2 3.2 1.3 1.2.1 2.2-.4 2.4-1.3.2-.8-.4-1.4-1.8-2-2.2-.9-3.6-2.2-3.2-4.6.4-2.5 2.8-4.1 5.6-3.8 1.3.1 2.5.6 3.3 1.1l-2 1.5z"/></svg>';

        case 'pinterest':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="21" fill="#E60023"/><path fill="#FFFFFF" d="M24.8 12.2c-6.8 0-10.3 4.9-10.3 9 0 2.5.9 4.7 3 5.5.3.1.6 0 .7-.4l.3-1.4c.1-.3 0-.5-.2-.8-.6-.7-1-1.7-1-3 0-3.9 2.9-7.4 7.6-7.4 4.1 0 6.4 2.5 6.4 5.9 0 4.5-2 8.2-4.9 8.2-1.6 0-2.8-1.3-2.4-3 .5-2 1.3-4.1 1.3-5.5 0-1.3-.7-2.3-2.1-2.3-1.7 0-3 1.7-3 4 0 1.5.5 2.5.5 2.5l-2 8.5c-.6 2.5-.1 5.6 0 5.9.1.2.3.2.4.1.2-.2 2.4-3 3.2-5.7.2-.8 1.3-5 1.3-5 .6 1.2 2.5 2.2 4.5 2.2 5.9 0 9.9-5.4 9.9-12.6 0-5.4-4.6-10.5-11.2-10.5z"/></svg>';

        case 'instagram':
            $grad_id = 'cmg-ih-ig-' . $uid;
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="' . esc_attr( $grad_id ) . '" x1="10%" y1="90%" x2="90%" y2="10%"><stop offset="0%" stop-color="#FD5"/><stop offset="45%" stop-color="#FF543E"/><stop offset="100%" stop-color="#C837AB"/></linearGradient></defs><rect x="4" y="4" width="40" height="40" rx="11" fill="url(#' . esc_attr( $grad_id ) . ')"/><rect x="11" y="11" width="26" height="26" rx="7" fill="none" stroke="#FFFFFF" stroke-width="3"/><circle cx="24" cy="24" r="6" fill="none" stroke="#FFFFFF" stroke-width="3"/><circle cx="32.5" cy="15.5" r="2" fill="#FFFFFF"/></svg>';

        case 'facebook':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="4" y="4" width="40" height="40" rx="9" fill="#1877F2"/><path fill="#FFFFFF" d="M31.5 25.5l1-6.5h-6.2v-4.2c0-1.8.9-3.5 3.7-3.5h2.9V5.8S30.3 5.3 27.8 5.3c-5.2 0-8.6 3.1-8.6 8.8V19h-5.7v6.5h5.7V44h7.1V25.5h5.2z"/></svg>';

        case 'youtube':
            return '<svg viewBox="0 0 48 34" aria-hidden="true"><rect x="1" y="1" width="46" height="32" rx="8" fill="#FF0000"/><path fill="#FFFFFF" d="M19.5 10.5l12 6.5-12 6.5v-13z"/></svg>';

        case 'x':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#111111" d="M35.6 8h5.7L28.8 22.3 43.5 40H32l-9-11.2L12.7 40H7l13.3-15.2L6.2 8H18l8.1 10.3L35.6 8zm-2 28.6h3.2L16.2 11.2h-3.4l20.8 25.4z"/></svg>';

        case 'whatsapp':
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><path fill="#25D366" d="M24 4C13 4 4 12.8 4 23.6c0 3.7 1.1 7.2 3 10.2L4.2 44l10.5-2.7c2.9 1.6 6.1 2.4 9.3 2.4 11 0 20-8.8 20-19.6S35 4 24 4z"/><path fill="#FFFFFF" d="M34.2 29.7c-.4 1.2-2.3 2.2-3.3 2.4-.9.1-2 .2-3.2-.2-.8-.3-1.8-.6-3.1-1.2-5.4-2.3-8.9-7.8-9.2-8.2-.3-.4-2.2-2.9-2.2-5.6s1.4-4 1.9-4.5c.5-.5 1.1-.7 1.5-.7h1.1c.4 0 .8-.1 1.2.9.4 1.1 1.5 3.7 1.6 4 .1.3.2.6 0 1-.2.4-.3.6-.6 1-.3.3-.6.7-.8 1-.3.3-.6.6-.3 1.2.3.6 1.5 2.5 3.2 4 2.2 1.9 4 2.6 4.6 2.9.6.3 1 .2 1.3-.1.4-.4 1.5-1.7 1.9-2.3.4-.6.8-.5 1.4-.3.6.2 3.6 1.7 4.2 2 .6.3 1 .5 1.1.7.2.3.2 1.4-.2 2.6z"/></svg>';

        default:
            return '';
    }
}

/**
 * Register stylesheet without loading it globally.
 * Enqueue in <head> ONLY if post_content explicitly contains the shortcode.
 */
function cmg_ih_register_assets() {
    $css_path = get_template_directory() . '/css/integrations-hero.css';
    $css_url  = get_template_directory_uri() . '/css/integrations-hero.css';
    $version  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    wp_register_style( 'cmg-integrations-hero', $css_url, array(), $version );

    if ( is_singular() ) {
        global $post;
        if ( $post instanceof WP_Post && (
            has_shortcode( $post->post_content, 'cmg_integrations_hero' ) ||
            has_shortcode( $post->post_content, 'integrations_hero' )
        ) ) {
            wp_enqueue_style( 'cmg-integrations-hero' );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'cmg_ih_register_assets', 20 );

/**
 * Enqueue in Elementor editor preview only (admin preview context).
 */
function cmg_ih_register_elementor_preview_assets() {
    $css_path = get_template_directory() . '/css/integrations-hero.css';
    $css_url  = get_template_directory_uri() . '/css/integrations-hero.css';
    $version  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';

    wp_enqueue_style( 'cmg-integrations-hero', $css_url, array(), $version );
}
add_action( 'elementor/preview/enqueue_styles', 'cmg_ih_register_elementor_preview_assets', 20 );

/**
 * Nested child shortcode [cmg_hero_logo] for custom per-page logo overrides.
 *
 * @param array $atts Logo attributes.
 * @return string
 */
function cmg_ih_logo_child_shortcode( $atts ) {
    if ( ! isset( $GLOBALS['cmg_ih_nested_logos'] ) || ! is_array( $GLOBALS['cmg_ih_nested_logos'] ) ) {
        return '';
    }

    $atts = shortcode_atts(
        array(
            'name'   => '',
            'preset' => '',
            'image'  => '',
            'url'    => '',
            'top'    => '50%',
            'left'   => '50%',
            'group'  => '1',
        ),
        $atts,
        'cmg_hero_logo'
    );

    $GLOBALS['cmg_ih_nested_logos'][] = array(
        'name'   => sanitize_text_field( $atts['name'] ),
        'preset' => sanitize_key( $atts['preset'] ),
        'image'  => esc_url_raw( $atts['image'] ),
        'url'    => esc_url_raw( $atts['url'] ),
        'top'    => sanitize_text_field( $atts['top'] ),
        'left'   => sanitize_text_field( $atts['left'] ),
        'group'  => ( '2' === (string) $atts['group'] ) ? '2' : '1',
    );

    return '';
}
add_shortcode( 'cmg_hero_logo', 'cmg_ih_logo_child_shortcode' );

/**
 * Normalize CSS percentage/coordinate strings (e.g. "16" -> "16%", "16%" -> "16%").
 *
 * @param string $value Position value.
 * @return string
 */
function cmg_ih_format_pos( $value ) {
    $value = trim( (string) $value );
    if ( '' === $value ) {
        return '50%';
    }
    if ( is_numeric( $value ) ) {
        return $value . '%';
    }
    if ( preg_match( '/^-?\d+(\.\d+)?(%|px|rem|em|vw|vh)$/', $value ) ) {
        return $value;
    }
    return '50%';
}

/**
 * Main shortcode renderer: [cmg_integrations_hero] / [integrations_hero].
 *
 * @param array       $atts    Shortcode attributes.
 * @param string|null $content Optional nested [cmg_hero_logo] shortcodes.
 * @return string
 */
function cmg_render_integrations_hero_shortcode( $atts, $content = null ) {
    static $printed_inline_link = false;

    // Ensure CSS is loaded ONLY on pages where this shortcode is rendered.
    if ( ! wp_style_is( 'cmg-integrations-hero', 'registered' ) ) {
        $css_path = get_template_directory() . '/css/integrations-hero.css';
        $css_url  = get_template_directory_uri() . '/css/integrations-hero.css';
        $version  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';
        wp_register_style( 'cmg-integrations-hero', $css_url, array(), $version );
    }
    wp_enqueue_style( 'cmg-integrations-hero' );

    $saved = cmg_ih_get_settings();

    $atts = shortcode_atts(
        array(
            'subtitle'       => $saved['subtitle'],
            'title'          => $saved['title'],
            'gradient_title' => $saved['gradient_title'],
            'title_tag'      => $saved['title_tag'],
            'btn_text'       => $saved['btn_text'],
            'btn_url'        => $saved['btn_url'],
            'btn_target'     => $saved['btn_target'],
            'class'          => $saved['bg_class'],
            'speed'          => $saved['speed'],
        ),
        $atts,
        'cmg_integrations_hero'
    );

    // Collect nested [cmg_hero_logo] items if provided inside shortcode body.
    $logos = $saved['logos'];
    if ( ! empty( $content ) && strpos( $content, 'cmg_hero_logo' ) !== false ) {
        $GLOBALS['cmg_ih_nested_logos'] = array();
        do_shortcode( $content );
        if ( ! empty( $GLOBALS['cmg_ih_nested_logos'] ) ) {
            $logos = $GLOBALS['cmg_ih_nested_logos'];
        }
        unset( $GLOBALS['cmg_ih_nested_logos'] );
    }

    $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'p', 'div' );
    $title_tag    = in_array( strtolower( $atts['title_tag'] ), $allowed_tags, true )
        ? strtolower( $atts['title_tag'] )
        : 'h2';

    $speed = floatval( $atts['speed'] );
    if ( $speed <= 0 ) {
        $speed = 4;
    }

    $extra_classes = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $atts['class'] ) ) );
    $section_class = trim( 'cmg-ih-section ' . implode( ' ', $extra_classes ) );

    $btn_target = ( '_blank' === $atts['btn_target'] ) ? '_blank' : '_self';
    $btn_rel    = ( '_blank' === $btn_target ) ? ' rel="noopener noreferrer"' : '';

    ob_start();

    // Support Elementor AJAX widget re-render where wp_footer does not re-run.
    if ( wp_doing_ajax() && ! $printed_inline_link && ! wp_style_is( 'cmg-integrations-hero', 'done' ) ) {
        $css_path = get_template_directory() . '/css/integrations-hero.css';
        $css_url  = get_template_directory_uri() . '/css/integrations-hero.css';
        $version  = file_exists( $css_path ) ? filemtime( $css_path ) : '1.0.0';
        echo '<link rel="stylesheet" href="' . esc_url( add_query_arg( 'ver', $version, $css_url ) ) . '" />';
        $printed_inline_link = true;
    }
    ?>
    <section class="<?php echo esc_attr( $section_class ); ?>" style="--cmg-ih-duration: <?php echo esc_attr( $speed ); ?>s;">
        <div class="cmg-ih-container">
            <div class="cmg-ih-content">
                <?php if ( '' !== trim( (string) $atts['subtitle'] ) ) : ?>
                    <p class="cmg-ih-subtitle"><?php echo esc_html( $atts['subtitle'] ); ?></p>
                <?php endif; ?>

                <?php if ( '' !== trim( (string) $atts['title'] ) || '' !== trim( (string) $atts['gradient_title'] ) ) : ?>
                    <<?php echo tag_escape( $title_tag ); ?> class="cmg-ih-title">
                        <?php if ( '' !== trim( (string) $atts['title'] ) ) : ?>
                            <span class="cmg-ih-title-line"><?php echo esc_html( $atts['title'] ); ?></span>
                        <?php endif; ?>
                        <?php if ( '' !== trim( (string) $atts['gradient_title'] ) ) : ?>
                            <span class="cmg-ih-title-line"><span class="text-gradient"><?php echo esc_html( $atts['gradient_title'] ); ?></span></span>
                        <?php endif; ?>
                    </<?php echo tag_escape( $title_tag ); ?>>
                <?php endif; ?>

                <?php if ( '' !== trim( (string) $atts['btn_text'] ) ) : ?>
                    <div class="cmg-ih-cta-wrap">
                        <a class="cmg-ih-cta" href="<?php echo esc_url( $atts['btn_url'] ); ?>" target="<?php echo esc_attr( $btn_target ); ?>"<?php echo $btn_rel; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <?php echo esc_html( $atts['btn_text'] ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $logos ) && is_array( $logos ) ) : ?>
                <div class="cmg-ih-logos" aria-label="Integrated platforms">
                    <?php
                    foreach ( $logos as $index => $logo ) :
                        $name      = isset( $logo['name'] ) ? $logo['name'] : '';
                        $image     = isset( $logo['image'] ) ? trim( (string) $logo['image'] ) : '';
                        $preset    = isset( $logo['preset'] ) ? sanitize_key( $logo['preset'] ) : '';
                        $logo_url  = isset( $logo['url'] ) ? trim( (string) $logo['url'] ) : '';
                        $top       = cmg_ih_format_pos( isset( $logo['top'] ) ? $logo['top'] : '50%' );
                        $left      = cmg_ih_format_pos( isset( $logo['left'] ) ? $logo['left'] : '50%' );
                        $group     = isset( $logo['group'] ) && in_array( (string) $logo['group'], array( '1', '2' ), true )
                            ? (string) $logo['group']
                            : ( ( 0 === $index % 2 ) ? '1' : '2' );

                        $svg_markup = ( '' === $image && '' !== $preset ) ? cmg_ih_get_preset_svg( $preset ) : '';
                        if ( '' === $image && '' === $svg_markup ) {
                            continue;
                        }

                        $item_class = 'cmg-ih-logo cmg-ih-logo--group-' . $group;
                        $item_style = 'top: ' . $top . '; left: ' . $left . ';';
                        $inner_html = '<span class="cmg-ih-logo-inner">';

                        if ( '' !== $image ) {
                            $inner_html .= '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $name ) . '" loading="lazy" decoding="async" />';
                        } else {
                            $inner_html .= $svg_markup;
                        }

                        $inner_html .= '</span>';

                        if ( '' !== $logo_url ) :
                            ?>
                            <a class="<?php echo esc_attr( $item_class ); ?>"
                               href="<?php echo esc_url( $logo_url ); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               title="<?php echo esc_attr( $name ); ?>"
                               aria-label="<?php echo esc_attr( $name ); ?>"
                               style="<?php echo esc_attr( $item_style ); ?>">
                                <?php echo $inner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                            <?php
                        else :
                            ?>
                            <span class="<?php echo esc_attr( $item_class ); ?>"
                                  title="<?php echo esc_attr( $name ); ?>"
                                  role="img"
                                  aria-label="<?php echo esc_attr( $name ); ?>"
                                  style="<?php echo esc_attr( $item_style ); ?>">
                                <?php echo $inner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </span>
                            <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode( 'cmg_integrations_hero', 'cmg_render_integrations_hero_shortcode' );
add_shortcode( 'integrations_hero', 'cmg_render_integrations_hero_shortcode' );

/* ==========================================================================
   WORDPRESS ADMIN SETTINGS PAGE (Appearance -> Integrations Hero)
   ========================================================================== */

if ( is_admin() ) {
    add_action( 'admin_menu', 'cmg_ih_add_admin_menu' );
    add_action( 'admin_enqueue_scripts', 'cmg_ih_admin_enqueue_assets' );
}

/**
 * Register submenu under Appearance.
 */
function cmg_ih_add_admin_menu() {
    add_theme_page(
        'Integrations Hero',
        'Integrations Hero',
        'manage_options',
        'cmg-integrations-hero',
        'cmg_ih_render_admin_page'
    );
}

/**
 * Enqueue WP Media library only on Integrations Hero admin screen.
 *
 * @param string $hook Current admin hook.
 */
function cmg_ih_admin_enqueue_assets( $hook ) {
    if ( 'appearance_page_cmg-integrations-hero' !== $hook ) {
        return;
    }
    wp_enqueue_media();
}

/**
 * Handle save/reset form submissions and render admin UI.
 */
function cmg_ih_render_admin_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $notice = '';

    if ( isset( $_POST['cmg_ih_action'] ) && check_admin_referer( 'cmg_ih_save_settings', 'cmg_ih_nonce' ) ) {
        if ( 'reset' === $_POST['cmg_ih_action'] ) {
            delete_option( CMG_IH_OPTION_KEY );
            $notice = 'Default settings and logos restored.';
        } elseif ( 'save' === $_POST['cmg_ih_action'] ) {
            $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'p', 'div' );
            $title_tag    = isset( $_POST['title_tag'] ) ? sanitize_key( wp_unslash( $_POST['title_tag'] ) ) : 'h2';
            if ( ! in_array( $title_tag, $allowed_tags, true ) ) {
                $title_tag = 'h2';
            }

            $raw_logos = isset( $_POST['logos'] ) && is_array( $_POST['logos'] ) ? wp_unslash( $_POST['logos'] ) : array();
            $logos     = array();

            foreach ( $raw_logos as $row ) {
                if ( ! is_array( $row ) ) {
                    continue;
                }
                $image  = isset( $row['image'] ) ? esc_url_raw( trim( $row['image'] ) ) : '';
                $preset = isset( $row['preset'] ) ? sanitize_key( $row['preset'] ) : '';
                if ( '' === $image && '' === $preset ) {
                    continue;
                }
                $logos[] = array(
                    'name'   => isset( $row['name'] ) ? sanitize_text_field( $row['name'] ) : '',
                    'preset' => $preset,
                    'image'  => $image,
                    'url'    => isset( $row['url'] ) ? esc_url_raw( trim( $row['url'] ) ) : '',
                    'top'    => cmg_ih_format_pos( isset( $row['top'] ) ? $row['top'] : '50%' ),
                    'left'   => cmg_ih_format_pos( isset( $row['left'] ) ? $row['left'] : '50%' ),
                    'group'  => ( isset( $row['group'] ) && '2' === (string) $row['group'] ) ? '2' : '1',
                );
            }

            $speed = isset( $_POST['speed'] ) ? floatval( wp_unslash( $_POST['speed'] ) ) : 4;
            if ( $speed <= 0 ) {
                $speed = 4;
            }

            $new_settings = array(
                'subtitle'       => isset( $_POST['subtitle'] ) ? sanitize_text_field( wp_unslash( $_POST['subtitle'] ) ) : '',
                'title'          => isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '',
                'gradient_title' => isset( $_POST['gradient_title'] ) ? sanitize_text_field( wp_unslash( $_POST['gradient_title'] ) ) : '',
                'title_tag'      => $title_tag,
                'btn_text'       => isset( $_POST['btn_text'] ) ? sanitize_text_field( wp_unslash( $_POST['btn_text'] ) ) : '',
                'btn_url'        => isset( $_POST['btn_url'] ) ? esc_url_raw( trim( wp_unslash( $_POST['btn_url'] ) ) ) : '#',
                'btn_target'     => ( isset( $_POST['btn_target'] ) && '_blank' === $_POST['btn_target'] ) ? '_blank' : '_self',
                'bg_class'       => isset( $_POST['bg_class'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_class'] ) ) : '',
                'speed'          => (string) $speed,
                'logos'          => $logos,
            );

            update_option( CMG_IH_OPTION_KEY, $new_settings );
            $notice = 'Integrations Hero settings saved.';
        }
    }

    $settings = cmg_ih_get_settings();
    $presets  = cmg_ih_get_preset_labels();
    ?>
    <div class="wrap">
        <h1>Integrations Hero Shortcode Settings</h1>

        <?php if ( '' !== $notice ) : ?>
            <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
        <?php endif; ?>

        <div class="card" style="max-width: 100%; margin: 16px 0; padding: 14px 18px;">
            <p style="margin: 0 0 8px;"><strong>Shortcode Usage (CSS loads ONLY on pages where this shortcode is added):</strong></p>
            <code>[cmg_integrations_hero]</code>
            <p style="margin: 10px 0 4px;"><strong>Optional Per-Page Overrides:</strong></p>
            <code>[cmg_integrations_hero subtitle="Showcase what matters to you most" title="Bring it all together in" gradient_title="one simple dashboard." btn_text="Start free trial" btn_url="/signup" class="bg-gradient" speed="4"]</code>
        </div>

        <form method="post">
            <?php wp_nonce_field( 'cmg_ih_save_settings', 'cmg_ih_nonce' ); ?>
            <input type="hidden" name="cmg_ih_action" value="save" />

            <h2>Text &amp; CTA Settings</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="cmg_ih_subtitle">Subtitle</label></th>
                    <td><input type="text" id="cmg_ih_subtitle" name="subtitle" class="regular-text" value="<?php echo esc_attr( $settings['subtitle'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_title">Main Title (Line 1)</label></th>
                    <td><input type="text" id="cmg_ih_title" name="title" class="regular-text" value="<?php echo esc_attr( $settings['title'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_gradient_title">Gradient Title (Line 2 — uses .text-gradient)</label></th>
                    <td><input type="text" id="cmg_ih_gradient_title" name="gradient_title" class="regular-text" value="<?php echo esc_attr( $settings['gradient_title'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_title_tag">Heading HTML Tag</label></th>
                    <td>
                        <select id="cmg_ih_title_tag" name="title_tag">
                            <?php foreach ( array( 'h1', 'h2', 'h3', 'h4', 'p', 'div' ) as $tag ) : ?>
                                <option value="<?php echo esc_attr( $tag ); ?>" <?php selected( $settings['title_tag'], $tag ); ?>><?php echo esc_html( strtoupper( $tag ) ); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_btn_text">Button Text</label></th>
                    <td><input type="text" id="cmg_ih_btn_text" name="btn_text" class="regular-text" value="<?php echo esc_attr( $settings['btn_text'] ); ?>" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_btn_url">Button Link URL</label></th>
                    <td><input type="text" id="cmg_ih_btn_url" name="btn_url" class="regular-text" value="<?php echo esc_attr( $settings['btn_url'] ); ?>" placeholder="https://example.com/signup" /></td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_btn_target">Button Link Target</label></th>
                    <td>
                        <select id="cmg_ih_btn_target" name="btn_target">
                            <option value="_self" <?php selected( $settings['btn_target'], '_self' ); ?>>Same Tab (_self)</option>
                            <option value="_blank" <?php selected( $settings['btn_target'], '_blank' ); ?>>New Tab (_blank)</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_bg_class">Extra Section CSS Class</label></th>
                    <td>
                        <input type="text" id="cmg_ih_bg_class" name="bg_class" class="regular-text" value="<?php echo esc_attr( $settings['bg_class'] ); ?>" placeholder="e.g. bg-gradient" />
                        <p class="description">Optional: enter <code>bg-gradient</code> to apply the gradient background class from custom.css.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="cmg_ih_speed">Blink Cycle Duration (seconds)</label></th>
                    <td>
                        <input type="number" step="0.5" min="1" max="20" id="cmg_ih_speed" name="speed" class="small-text" value="<?php echo esc_attr( $settings['speed'] ); ?>" />
                        <p class="description">Group 1 is visible while Group 2 blurs &amp; blinks, alternating every half cycle.</p>
                    </td>
                </tr>
            </table>

            <h2>Floating Logos</h2>
            <p class="description">Upload a custom image or keep a built-in SVG preset. Leave Link URL empty if a logo shouldn't be clickable.</p>

            <table class="widefat striped" id="cmg-ih-logos-table" style="margin-top: 12px;">
                <thead>
                    <tr>
                        <th style="width: 48px;">Preview</th>
                        <th>Name</th>
                        <th>Built-in Preset</th>
                        <th>Custom Image URL</th>
                        <th>Link URL (Optional)</th>
                        <th style="width: 80px;">Top</th>
                        <th style="width: 80px;">Left</th>
                        <th style="width: 145px;">Blink Group</th>
                        <th style="width: 75px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $settings['logos'] as $idx => $logo ) : ?>
                        <?php
                        $img_url = isset( $logo['image'] ) ? $logo['image'] : '';
                        $preset  = isset( $logo['preset'] ) ? $logo['preset'] : '';
                        ?>
                        <tr class="cmg-ih-logo-row">
                            <td class="cmg-ih-preview-cell">
                                <?php if ( '' !== $img_url ) : ?>
                                    <img src="<?php echo esc_url( $img_url ); ?>" alt="" style="width:28px;height:28px;object-fit:contain;" />
                                <?php elseif ( '' !== $preset ) : ?>
                                    <span style="display:inline-block;width:28px;height:28px;"><?php echo cmg_ih_get_preset_svg( $preset ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                                <?php endif; ?>
                            </td>
                            <td><input type="text" name="logos[<?php echo esc_attr( $idx ); ?>][name]" value="<?php echo esc_attr( $logo['name'] ); ?>" class="regular-text" style="width:100%;" /></td>
                            <td>
                                <select name="logos[<?php echo esc_attr( $idx ); ?>][preset]" style="width:100%;">
                                    <?php foreach ( $presets as $key => $label ) : ?>
                                        <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $preset, $key ); ?>><?php echo esc_html( $label ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <div style="display:flex;gap:4px;">
                                    <input type="text" name="logos[<?php echo esc_attr( $idx ); ?>][image]" value="<?php echo esc_attr( $img_url ); ?>" class="cmg-ih-img-input" style="width:100%;" placeholder="https://..." />
                                    <button type="button" class="button cmg-ih-upload-btn">Upload</button>
                                </div>
                            </td>
                            <td><input type="text" name="logos[<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_attr( isset( $logo['url'] ) ? $logo['url'] : '' ); ?>" style="width:100%;" placeholder="https://..." /></td>
                            <td><input type="text" name="logos[<?php echo esc_attr( $idx ); ?>][top]" value="<?php echo esc_attr( $logo['top'] ); ?>" style="width:100%;" /></td>
                            <td><input type="text" name="logos[<?php echo esc_attr( $idx ); ?>][left]" value="<?php echo esc_attr( $logo['left'] ); ?>" style="width:100%;" /></td>
                            <td>
                                <select name="logos[<?php echo esc_attr( $idx ); ?>][group]" style="width:100%;">
                                    <option value="1" <?php selected( $logo['group'], '1' ); ?>>1 (Visible First)</option>
                                    <option value="2" <?php selected( $logo['group'], '2' ); ?>>2 (Blur Blink First)</option>
                                </select>
                            </td>
                            <td><button type="button" class="button-link-delete cmg-ih-remove-row">Remove</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 12px;">
                <button type="button" class="button" id="cmg-ih-add-row">+ Add Logo</button>
            </p>

            <p class="submit" style="display:flex;gap:12px;align-items:center;">
                <?php submit_button( 'Save Changes', 'primary', 'submit', false ); ?>
            </p>
        </form>

        <form method="post" onsubmit="return confirm('Restore all default logos and text?');">
            <?php wp_nonce_field( 'cmg_ih_save_settings', 'cmg_ih_nonce' ); ?>
            <input type="hidden" name="cmg_ih_action" value="reset" />
            <button type="submit" class="button button-secondary">Reset to Defaults</button>
        </form>
    </div>

    <script>
    jQuery(function($) {
        var rowIndex = <?php echo (int) count( $settings['logos'] ); ?>;
        var presetOptions = <?php echo wp_json_encode( $presets ); ?>;

        $('#cmg-ih-add-row').on('click', function() {
            var optionsHtml = '';
            $.each(presetOptions, function(key, label) {
                optionsHtml += '<option value="' + key + '">' + $('<div>').text(label).html() + '</option>';
            });

            var row = '<tr class="cmg-ih-logo-row">' +
                '<td class="cmg-ih-preview-cell"></td>' +
                '<td><input type="text" name="logos[' + rowIndex + '][name]" value="" style="width:100%;" /></td>' +
                '<td><select name="logos[' + rowIndex + '][preset]" style="width:100%;">' + optionsHtml + '</select></td>' +
                '<td><div style="display:flex;gap:4px;"><input type="text" name="logos[' + rowIndex + '][image]" value="" class="cmg-ih-img-input" style="width:100%;" placeholder="https://..." /><button type="button" class="button cmg-ih-upload-btn">Upload</button></div></td>' +
                '<td><input type="text" name="logos[' + rowIndex + '][url]" value="" style="width:100%;" placeholder="https://..." /></td>' +
                '<td><input type="text" name="logos[' + rowIndex + '][top]" value="50%" style="width:100%;" /></td>' +
                '<td><input type="text" name="logos[' + rowIndex + '][left]" value="50%" style="width:100%;" /></td>' +
                '<td><select name="logos[' + rowIndex + '][group]" style="width:100%;"><option value="1">1 (Visible First)</option><option value="2">2 (Blur Blink First)</option></select></td>' +
                '<td><button type="button" class="button-link-delete cmg-ih-remove-row">Remove</button></td>' +
            '</tr>';

            $('#cmg-ih-logos-table tbody').append(row);
            rowIndex++;
        });

        $(document).on('click', '.cmg-ih-remove-row', function() {
            $(this).closest('tr').remove();
        });

        $(document).on('click', '.cmg-ih-upload-btn', function(e) {
            e.preventDefault();
            var $row = $(this).closest('tr');
            var $input = $row.find('.cmg-ih-img-input');
            var frame = wp.media({
                title: 'Select Logo Image',
                button: { text: 'Use This Logo' },
                multiple: false
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                $input.val(attachment.url);
                $row.find('.cmg-ih-preview-cell').html('<img src="' + attachment.url + '" alt="" style="width:28px;height:28px;object-fit:contain;" />');
            });
            frame.open();
        });
    });
    </script>
    <?php
}
