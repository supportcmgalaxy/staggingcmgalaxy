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
        'speed'          => '10',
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
            return '<svg width="43" height="31" viewBox="0 0 43 31" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_35479_6974)">
<mask id="mask0_35479_6974" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="43" height="30">
<path d="M0.00888062 0.0791016H42.7861V29.9603H0.00888062V0.0791016Z" fill="white"/>
</mask>
<g mask="url(#mask0_35479_6974)">
<path d="M17.7712 3.34994C19.152 1.9125 21.0738 1.02235 23.1969 1.02235C26.0278 1.02235 28.4812 2.59505 29.8022 4.93836C30.9749 4.41414 32.245 4.1435 33.5295 4.14415C38.625 4.14415 42.7612 8.31179 42.7612 13.4545C42.7612 18.5972 38.625 22.7649 33.5295 22.7649C32.9067 22.7649 32.2997 22.7023 31.7052 22.584C30.5493 24.6442 28.3396 26.0439 25.8233 26.0439C24.7989 26.046 23.7875 25.8136 22.8667 25.3645C21.695 28.1167 18.9664 30.0512 15.7896 30.0512C12.4712 30.0512 9.65607 27.9595 8.57091 25.0185C8.08794 25.1205 7.59564 25.1717 7.10202 25.1714C3.15457 25.1714 -0.0379944 21.9316 -0.0379944 17.9527C-0.0379944 15.2791 1.39944 12.9516 3.53201 11.6934C3.07959 10.6512 2.84671 9.52693 2.84789 8.39074C2.84789 3.79847 6.57517 0.0869141 11.1674 0.0869141C13.8567 0.0869141 16.2629 1.36866 17.7727 3.35812" fill-rule="evenodd" clip-rule="evenodd" fill="#00A1E0"/>
</g>
<path d="M6.19634 15.6168C6.16945 15.687 6.20593 15.7016 6.21458 15.714C6.29495 15.7722 6.37657 15.8144 6.45835 15.8617C6.89556 16.0929 7.30761 16.1605 7.73852 16.1605C8.61608 16.1605 9.16181 15.6934 9.16181 14.9417V14.9269C9.16181 14.2318 8.54531 13.9786 7.96971 13.7977L7.89438 13.7733C7.45874 13.6321 7.08287 13.5091 7.08287 13.2229V13.2083C7.08287 12.9629 7.30304 12.7821 7.64275 12.7821C8.02019 12.7821 8.46998 12.9077 8.75778 13.0667C8.75778 13.0667 8.84302 13.1218 8.874 13.0395C8.89083 12.995 9.03757 12.6023 9.05329 12.5583C9.06996 12.5122 9.04071 12.4774 9.01067 12.4595C8.68041 12.2582 8.22433 12.1214 7.75252 12.1214L7.66492 12.1217C6.86128 12.1217 6.29982 12.6077 6.29982 13.3028V13.3177C6.29982 14.0506 6.91946 14.2896 7.49822 14.4548L7.59132 14.4837C8.0128 14.6133 8.37766 14.7259 8.37766 15.0216V15.0364C8.37766 15.3084 8.14019 15.5113 7.7596 15.5113C7.61161 15.5113 7.13996 15.5088 6.62883 15.1858C6.56702 15.1498 6.5318 15.1238 6.48414 15.0947C6.45898 15.0795 6.39607 15.0519 6.36871 15.1343L6.19571 15.6156M19.0446 15.6156C19.0177 15.6857 19.0542 15.7004 19.0632 15.7128C19.1432 15.771 19.2251 15.8131 19.3069 15.8605C19.7441 16.0916 20.1562 16.1593 20.5871 16.1593C21.4647 16.1593 22.0104 15.6922 22.0104 14.9404V14.9256C22.0104 14.2305 21.3955 13.9773 20.8183 13.7965L20.7429 13.7721C20.3073 13.6308 19.9314 13.5079 19.9314 13.2216V13.207C19.9314 12.9617 20.1516 12.7808 20.4913 12.7808C20.8688 12.7808 21.317 12.9065 21.6064 13.0655C21.6064 13.0655 21.6916 13.1205 21.7227 13.0383C21.7394 12.9937 21.8863 12.601 21.9004 12.557C21.9173 12.5109 21.8879 12.4762 21.858 12.4582C21.5277 12.2569 21.0716 12.1201 20.5998 12.1201L20.5121 12.1204C19.7084 12.1204 19.147 12.6064 19.147 13.3015V13.3165C19.147 14.0493 19.7666 14.2884 20.3454 14.4535L20.4383 14.4825C20.8614 14.6121 21.2247 14.7247 21.2247 15.0203V15.0351C21.2247 15.3072 20.9872 15.5101 20.6066 15.5101C20.4583 15.5101 19.9854 15.5075 19.4758 15.1845C19.414 15.1485 19.3778 15.1236 19.331 15.0935C19.3151 15.0834 19.241 15.0544 19.2157 15.1331L19.0427 15.6143M27.8183 14.1423C27.8183 14.5669 27.7391 14.9019 27.584 15.1394C27.4292 15.3737 27.1955 15.4885 26.87 15.4885C26.5444 15.4885 26.3117 15.3747 26.1591 15.1409C26.0055 14.905 25.9279 14.5685 25.9279 14.1439C25.9279 13.7192 26.006 13.3858 26.1591 13.1515C26.3114 12.9187 26.5429 12.8071 26.87 12.8071C27.1971 12.8071 27.4299 12.9198 27.584 13.1515C27.74 13.3858 27.8183 13.7192 27.8183 14.1439M28.5512 13.3559C28.479 13.1122 28.3672 12.8983 28.2178 12.719C28.0682 12.5397 27.8797 12.395 27.6548 12.2912C27.4314 12.1866 27.1672 12.134 26.8684 12.134C26.5696 12.134 26.307 12.187 26.0821 12.2912C25.8588 12.3957 25.6685 12.5397 25.5191 12.719C25.37 12.8983 25.258 13.1122 25.1856 13.3559C25.1141 13.5981 25.0778 13.8623 25.0778 14.1439C25.0778 14.4254 25.1141 14.6896 25.1856 14.9318C25.2575 15.1755 25.3696 15.3894 25.5191 15.5687C25.6686 15.748 25.8588 15.8911 26.0821 15.9933C26.307 16.0953 26.5712 16.1472 26.8684 16.1472C27.1657 16.1472 27.4299 16.0953 27.6532 15.9933C27.8765 15.8914 28.0668 15.748 28.2162 15.5687C28.3655 15.3894 28.4773 15.1755 28.5496 14.9318C28.621 14.6896 28.6574 14.4254 28.6574 14.1439C28.6574 13.8639 28.621 13.5981 28.5496 13.3559M34.573 15.369C34.549 15.2977 34.4795 15.3246 34.4795 15.3246C34.373 15.3654 34.2593 15.4031 34.1382 15.422C34.0161 15.4412 33.8803 15.4508 33.7371 15.4508C33.3833 15.4508 33.1002 15.3452 32.8989 15.1362C32.696 14.9271 32.5828 14.5905 32.5844 14.1344C32.5855 13.7192 32.6858 13.4078 32.8659 13.1688C33.0436 12.9329 33.3172 12.8102 33.679 12.8102C33.9809 12.8102 34.2121 12.8453 34.4543 12.9211C34.4543 12.9211 34.5117 12.9461 34.5392 12.8704C34.6035 12.6927 34.651 12.5653 34.7201 12.3703C34.7396 12.3145 34.6918 12.2909 34.6743 12.2841C34.5793 12.247 34.3551 12.1862 34.1852 12.1605C34.0264 12.1363 33.8424 12.1237 33.6348 12.1237C33.3265 12.1237 33.0529 12.1764 32.8185 12.2808C32.5842 12.3851 32.386 12.5293 32.2288 12.7086C32.0715 12.8879 31.952 13.1018 31.8718 13.3456C31.7924 13.5878 31.7523 13.8535 31.7523 14.1351C31.7523 14.7421 31.9158 15.2344 32.2398 15.5945C32.5638 15.9562 33.0513 16.1387 33.6867 16.1387C34.0625 16.1387 34.4478 16.0627 34.7246 15.9531C34.7246 15.9531 34.7775 15.9276 34.7545 15.866L34.5737 15.369M35.8554 13.7334C35.8905 13.4975 35.9551 13.3009 36.0567 13.1483C36.2088 12.9156 36.4404 12.7882 36.766 12.7882C37.0915 12.7882 37.307 12.9162 37.4611 13.1483C37.5633 13.3017 37.608 13.5053 37.6247 13.7334L35.8475 13.7331L35.8554 13.7334ZM38.3245 13.2144C38.2621 12.9801 38.1075 12.7426 38.0068 12.6341C37.8464 12.4626 37.6907 12.3416 37.535 12.2755C37.3103 12.1799 37.0684 12.1309 36.8242 12.1313C36.5144 12.1313 36.2329 12.1837 36.0048 12.2901C35.7768 12.3974 35.5849 12.5433 35.4339 12.7258C35.2831 12.9082 35.1697 13.1237 35.0974 13.3706C35.025 13.6143 34.9885 13.8817 34.9885 14.1616C34.9885 14.4479 35.0264 14.7136 35.101 14.9543C35.1763 15.1965 35.2976 15.4088 35.4611 15.5849C35.6247 15.7626 35.8339 15.901 36.0855 15.9985C36.3355 16.0953 36.6391 16.1454 36.9866 16.1443C37.7038 16.142 38.0812 15.9823 38.2354 15.8958C38.2629 15.8804 38.2888 15.8538 38.2564 15.7773L38.0944 15.3228C38.0696 15.255 38.001 15.2795 38.001 15.2795C37.8233 15.3459 37.5717 15.4651 36.9819 15.4635C36.5966 15.4629 36.312 15.3492 36.1327 15.171C35.9502 14.9886 35.859 14.7228 35.8449 14.3453L38.3297 14.3472C38.3297 14.3472 38.3951 14.3466 38.4019 14.2827C38.4046 14.2563 38.487 13.7732 38.3278 13.2149L38.3245 13.2144ZM15.9923 13.7334C16.0274 13.4975 16.0922 13.3009 16.1936 13.1483C16.3459 12.9156 16.5774 12.7882 16.9029 12.7882C17.2285 12.7882 17.4439 12.9162 17.598 13.1483C17.7001 13.3017 17.7448 13.5053 17.7616 13.7334L15.9845 13.7331L15.9923 13.7334ZM18.4614 13.2144C18.3992 12.9801 18.2444 12.7426 18.1438 12.6341C17.9833 12.4626 17.8276 12.3416 17.672 12.2755C17.4472 12.1799 17.2054 12.1309 16.9611 12.1313C16.6513 12.1313 16.3698 12.1837 16.1417 12.2901C15.9137 12.3974 15.7218 12.5433 15.5708 12.7258C15.4203 12.9082 15.3066 13.1237 15.2343 13.3706C15.1621 13.6143 15.1258 13.8817 15.1258 14.1616C15.1258 14.4479 15.1634 14.7136 15.2384 14.9543C15.3135 15.1965 15.435 15.4088 15.5969 15.5849C15.7605 15.7626 15.9697 15.901 16.2213 15.9985C16.4714 16.0953 16.7733 16.1454 17.1225 16.1443C17.8396 16.142 18.217 15.9823 18.3712 15.8958C18.3985 15.8804 18.4246 15.8538 18.3921 15.7773L18.2301 15.3228C18.2051 15.255 18.1365 15.2795 18.1365 15.2795C17.9588 15.3459 17.7072 15.4651 17.1174 15.4635C16.7337 15.4629 16.4475 15.3492 16.2682 15.171C16.0857 14.9886 15.9945 14.7228 15.9804 14.3453L18.4652 14.3472C18.4652 14.3472 18.5306 14.3466 18.5374 14.2827C18.5401 14.2563 18.6225 13.7732 18.4632 13.2149L18.4614 13.2144ZM10.6294 15.3533C10.5321 15.2756 10.5186 15.2565 10.4863 15.2061C10.4371 15.1301 10.4119 15.0221 10.4119 14.8837C10.4119 14.6666 10.4843 14.5094 10.6337 14.404C10.6321 14.4043 10.8476 14.2184 11.354 14.2247C11.5794 14.2287 11.8043 14.2479 12.0271 14.2821V15.4097H12.0274C12.0274 15.4097 11.7129 15.4775 11.3574 15.4989C10.8526 15.5292 10.6293 15.3536 10.6309 15.354L10.6294 15.3533ZM11.6171 13.6076C11.5164 13.6002 11.3859 13.5966 11.2302 13.5966C11.0179 13.5966 10.8119 13.623 10.62 13.6749C10.4266 13.7271 10.252 13.8079 10.1026 13.9155C9.95278 14.0224 9.82955 14.1623 9.74245 14.3244C9.65453 14.488 9.60971 14.6798 9.60971 14.8969C9.60971 15.117 9.64793 15.3073 9.72342 15.463C9.79739 15.6175 9.90875 15.751 10.0474 15.8515C10.1853 15.9518 10.3556 16.0261 10.5522 16.0701C10.7472 16.1146 10.9674 16.1371 11.2096 16.1371C11.4644 16.1371 11.7176 16.1157 11.9629 16.0743C12.1719 16.0383 12.3801 15.9978 12.5873 15.9529C12.67 15.9339 12.7619 15.9089 12.7619 15.9089C12.8232 15.8933 12.8185 15.8277 12.8185 15.8277L12.8171 13.5631C12.8171 13.0661 12.6843 12.6965 12.4223 12.4685C12.1612 12.2404 11.7791 12.1256 11.2837 12.1256C11.0981 12.1256 10.7977 12.1508 10.6184 12.1868C10.6184 12.1868 10.0774 12.2919 9.85411 12.4667C9.85411 12.4667 9.80504 12.4969 9.83177 12.5653L10.0079 13.0372C10.0298 13.0983 10.0894 13.0774 10.0894 13.0774C10.0894 13.0774 10.1081 13.07 10.1301 13.057C10.6066 12.7975 11.2106 12.8053 11.2106 12.8053C11.4779 12.8053 11.6855 12.8596 11.8239 12.9658C11.9593 13.0697 12.0284 13.2268 12.0284 13.5571V13.662C11.816 13.6312 11.6195 13.6134 11.6195 13.6134L11.6171 13.6076ZM31.5903 12.329C31.5938 12.3207 31.5957 12.3117 31.5958 12.3027C31.5958 12.2937 31.5941 12.2847 31.5906 12.2764C31.5871 12.2681 31.582 12.2605 31.5755 12.2542C31.5691 12.2479 31.5614 12.2429 31.553 12.2396C31.5107 12.2236 31.2998 12.1791 31.1378 12.169C30.8264 12.1495 30.6534 12.2021 30.4977 12.2719C30.3439 12.3412 30.1737 12.4527 30.0794 12.5817L30.0791 12.2797C30.0791 12.2382 30.0497 12.2047 30.0078 12.2047H29.3725C29.3313 12.2047 29.3014 12.2382 29.3014 12.2797V15.9756C29.3014 15.9955 29.3094 16.0147 29.3235 16.0288C29.3376 16.0429 29.3567 16.0509 29.3767 16.0509H30.0278C30.0478 16.0509 30.0669 16.0429 30.081 16.0288C30.0951 16.0147 30.103 15.9955 30.103 15.9756V14.1198C30.103 13.8713 30.1303 13.6244 30.1849 13.4687C30.2387 13.3147 30.3118 13.1919 30.4019 13.1038C30.4879 13.0188 30.5931 12.9557 30.7086 12.9198C30.817 12.8887 30.9292 12.8729 31.042 12.873C31.1718 12.873 31.3141 12.9063 31.3141 12.9063C31.3619 12.9117 31.3885 12.8824 31.4047 12.8393C31.4473 12.7259 31.5683 12.3864 31.5918 12.3187" fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFE"/>
<path d="M25.5086 10.6235C25.4281 10.5991 25.3462 10.5797 25.2634 10.5653C25.152 10.5467 25.0391 10.5379 24.9262 10.5392C24.4775 10.5392 24.1238 10.6659 23.8755 10.9163C23.6289 11.1648 23.4611 11.5433 23.3769 12.0414L23.3466 12.2095H22.7834C22.7834 12.2095 22.7147 12.2067 22.7002 12.2817L22.6077 12.7976C22.6013 12.8469 22.6225 12.8778 22.6886 12.8775H23.2368L22.6806 15.9824C22.637 16.2325 22.5871 16.4382 22.5319 16.594C22.4775 16.7479 22.4244 16.8631 22.3589 16.9468C22.2956 17.0278 22.2355 17.0874 22.1318 17.1222C22.0463 17.1509 21.9478 17.1641 21.84 17.1641C21.7799 17.1641 21.7 17.1541 21.641 17.1423C21.582 17.1307 21.5514 17.1174 21.5072 17.0989C21.5072 17.0989 21.4428 17.0743 21.4175 17.1388C21.3969 17.1915 21.2508 17.5933 21.2335 17.643C21.2159 17.6921 21.2406 17.7308 21.2717 17.742C21.3447 17.7681 21.399 17.7847 21.4984 17.8082C21.6364 17.8407 21.7528 17.8428 21.8618 17.8428C22.0902 17.8428 22.2982 17.8107 22.4708 17.7484C22.6444 17.6857 22.7955 17.5764 22.9292 17.4284C23.0737 17.2687 23.1646 17.1016 23.2516 16.8735C23.3376 16.6475 23.4109 16.3669 23.4696 16.04L24.0285 12.8775H24.8457C24.8457 12.8775 24.9146 12.88 24.9289 12.8053L25.0213 12.2894C25.0278 12.24 25.0067 12.2092 24.9404 12.2095H24.1472C24.1512 12.1916 24.1872 11.9126 24.2783 11.65C24.3171 11.5378 24.3902 11.4474 24.4522 11.3853C24.51 11.3261 24.5813 11.2818 24.6599 11.256C24.7461 11.2294 24.836 11.2164 24.9262 11.2176C25.0009 11.2176 25.0742 11.2266 25.13 11.2382C25.2069 11.2546 25.2368 11.2632 25.2569 11.2692C25.3378 11.2939 25.3486 11.27 25.3645 11.2308L25.5542 10.71C25.5737 10.654 25.5262 10.6304 25.5086 10.6235ZM14.4252 15.989C14.4252 16.0306 14.3956 16.0644 14.3541 16.0644H13.6962C13.6546 16.0644 13.625 16.0306 13.625 15.989V10.6941C13.625 10.6527 13.6546 10.6192 13.6962 10.6192H14.3541C14.3956 10.6192 14.4252 10.6527 14.4252 10.6941V15.989Z" fill-rule="evenodd" clip-rule="evenodd" fill="#FFFFFE"/>
</g>
<defs>
<clipPath id="clip0_35479_6974">
<rect width="42.9345" height="30.0384" fill="white"/>
</clipPath>
</defs>
</svg>
';

        case 'meta':
            return '<svg viewBox="0 0 48 32" aria-hidden="true"><path fill="none" stroke="#0081FB" stroke-width="4.2" stroke-linecap="round" stroke-linejoin="round" d="M13.5 6.5c-4.7 0-8.5 5.4-8.5 11.5 0 4.6 2.7 7.5 6.3 7.5 3.6 0 6.5-3.3 10.6-10.2l2.1-3.5c3.5-5.7 6.3-8.3 9.9-8.3 4.9 0 9.1 5.3 9.1 12.1 0 6.1-3.4 9.9-7.8 9.9-3.8 0-6.7-2.8-10.3-9.1l-1.9-3.3C19.5 7.7 16.9 6.5 13.5 6.5z"/></svg>';

        case 'google-ads':
            return '<svg viewBox="0 0 48 44" aria-hidden="true"><path fill="#FBBC04" d="M4.2 33.4L18.4 8.8a4.7 4.7 0 0 1 8.1 4.7L12.3 38.1a4.7 4.7 0 0 1-8.1-4.7z"/><path fill="#4285F4" d="M29.6 8.8l14.2 24.6a4.7 4.7 0 1 1-8.1 4.7L21.5 13.5a4.7 4.7 0 0 1 8.1-4.7z"/><circle cx="8.3" cy="35.8" r="4.8" fill="#34A853"/></svg>';

        case 'linkedin':
            return '<svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M0 6.66667C0 2.98477 2.97989 0 6.65577 0H32.5109C36.1868 0 39.1667 2.98477 39.1667 6.66667V33.3333C39.1667 37.0152 36.1868 40 32.5109 40H6.65578C2.97989 40 0 37.0152 0 33.3333V6.66667Z" fill="#0077B5"/>
<path d="M27.5704 34.3772H33.4682V22.4628C33.4682 16.5786 29.9119 14.5716 26.621 14.5716C23.578 14.5716 21.5108 16.5962 20.9401 17.7822V15.113H15.2681V34.3772H21.1659V23.9328C21.1659 21.148 22.8814 19.7936 24.6315 19.7936C26.2867 19.7936 27.5704 20.7511 27.5704 23.8555V34.3772Z" fill="white"/>
<path d="M5.37598 8.94813C5.37598 10.9593 6.8983 12.429 8.77615 12.429C10.6543 12.429 12.1766 10.9593 12.1766 8.94813C12.1766 6.93723 10.6543 5.46582 8.77615 5.46582C6.8983 5.46582 5.37598 6.93723 5.37598 8.94813Z" fill="white"/>
<path d="M5.82739 34.3624H11.7249V15.0982H5.82739V34.3624Z" fill="white"/>
</svg>
';

        case 'dv360':
            return '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 17.5L13.5 4.5C14.3 3.3 15.9 3 17.1 3.8C18.3 4.6 18.6 6.2 17.8 7.4L9.3 20.4C8.5 21.6 6.9 21.9 5.7 21.1C4.5 20.3 4.2 18.7 5 17.5Z" fill="#81C995"/><path d="M5.7 13.5L14.2 20.4C15.3 21.3 16.9 21.1 17.8 20C18.7 18.9 18.5 17.3 17.4 16.4L8.9 9.5C7.8 8.6 6.2 8.8 5.3 9.9C4.4 11 4.6 12.6 5.7 13.5Z" fill="#34A853"/><circle cx="7.2" cy="18.8" r="2.6" fill="#1E8E3E"/></svg>';
';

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
            return '<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_35479_7008)">
<mask id="mask0_35479_7008" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="36" height="36">
<path d="M36 0H0V36H36V0Z" fill="white"/>
</mask>
<g mask="url(#mask0_35479_7008)">
<path d="M35.4701 17.9509C35.4701 27.6309 27.6202 35.4809 17.9402 35.4809C8.26013 35.4809 0.410156 27.6309 0.410156 17.9509C0.410156 8.27089 8.26013 0.420898 17.9402 0.420898C27.6202 0.420898 35.4701 8.27089 35.4701 17.9509Z" fill="#CA2127"/>
<path d="M16.4697 6.28968C11.5297 6.81968 6.60968 10.6197 6.40967 16.0597C6.27968 19.3797 7.66965 21.8697 10.9897 22.5697C11.3697 20.9997 11.4397 20.1496 11.4397 20.1496C11.4397 20.1496 9.97965 18.7497 9.82965 17.8597C8.6097 10.6996 18.4997 5.80968 23.6897 10.8097C27.2697 14.2797 24.9097 24.9496 19.1297 23.8396C13.5897 22.7797 21.8397 14.2897 17.4197 12.6196C13.8297 11.2597 11.9197 16.7697 13.6197 19.4997C12.6197 24.1996 10.4697 28.6297 11.3397 34.5196C14.1697 32.5696 15.1197 28.8297 15.8997 24.9297C17.3197 25.7497 18.0797 26.6097 19.8897 26.7397C26.5697 27.2297 30.2997 20.3896 29.3897 14.0697C28.5697 8.46967 22.7097 5.61968 16.4697 6.28968Z" fill="white"/>
</g>
</g>
<defs>
<clipPath id="clip0_35479_7008">
<rect width="36" height="36" fill="white"/>
</clipPath>
</defs>
</svg>
';

        case 'instagram':
            $grad_id = 'cmg-ih-ig-' . $uid;
            return '<svg viewBox="0 0 48 48" aria-hidden="true"><defs><linearGradient id="' . esc_attr( $grad_id ) . '" x1="10%" y1="90%" x2="90%" y2="10%"><stop offset="0%" stop-color="#FD5"/><stop offset="45%" stop-color="#FF543E"/><stop offset="100%" stop-color="#C837AB"/></linearGradient></defs><rect x="4" y="4" width="40" height="40" rx="11" fill="url(#' . esc_attr( $grad_id ) . ')"/><rect x="11" y="11" width="26" height="26" rx="7" fill="none" stroke="#FFFFFF" stroke-width="3"/><circle cx="24" cy="24" r="6" fill="none" stroke="#FFFFFF" stroke-width="3"/><circle cx="32.5" cy="15.5" r="2" fill="#FFFFFF"/></svg>';

        case 'facebook':
            return '<svg width="37" height="36" viewBox="0 0 37 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_35479_7017)">
<path d="M42.375 18C42.375 4.7438 31.6312 -6 18.375 -6C5.1188 -6 -5.625 4.7438 -5.625 18C-5.625 29.9813 3.15 39.9094 14.625 41.7094V24.9375H8.5312V18H14.625V12.7125C14.625 6.6984 18.2063 3.375 23.6906 3.375C26.3156 3.375 29.0625 3.84375 29.0625 3.84375V9.75H26.0344C23.0531 9.75 22.125 11.6016 22.125 13.5V18H28.7812L27.7172 24.9375H22.125V41.7094C33.6 39.9094 42.375 29.9813 42.375 18Z" fill="#1877F2"/>
<path d="M27.7173 24.9375L28.7812 18H22.125V13.5C22.125 11.6016 23.0532 9.75 26.0345 9.75H29.0625V3.84375C29.0625 3.84375 26.3157 3.375 23.6906 3.375C18.2064 3.375 14.6251 6.6984 14.6251 12.7125V18H8.53125V24.9375H14.6251V41.7094C15.8485 41.9016 17.1 42 18.375 42C19.65 42 20.9016 41.9016 22.125 41.7094V24.9375H27.7173Z" fill="white"/>
</g>
<defs>
<clipPath id="clip0_35479_7017">
<rect width="36.75" height="36" fill="white"/>
</clipPath>
</defs>
</svg>
';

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
        $speed = 10;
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
                <?php
                // Compute left-to-right zig-zag order from top to bottom for cascading animation.
                $left_indices  = array();
                $right_indices = array();
                foreach ( $logos as $i => $logo_item ) {
                    $l_val = isset( $logo_item['left'] ) ? floatval( $logo_item['left'] ) : 50;
                    if ( $l_val < 50 ) {
                        $left_indices[] = $i;
                    } else {
                        $right_indices[] = $i;
                    }
                }
                $sort_by_top = function( $a, $b ) use ( $logos ) {
                    $ta = isset( $logos[ $a ]['top'] ) ? floatval( $logos[ $a ]['top'] ) : 50;
                    $tb = isset( $logos[ $b ]['top'] ) ? floatval( $logos[ $b ]['top'] ) : 50;
                    if ( $ta === $tb ) {
                        return $a - $b;
                    }
                    return ( $ta < $tb ) ? -1 : 1;
                };
                usort( $left_indices, $sort_by_top );
                usort( $right_indices, $sort_by_top );

                $zig_map  = array();
                $zig_step = 0;
                $max_side = max( count( $left_indices ), count( $right_indices ) );
                for ( $s = 0; $s < $max_side; $s++ ) {
                    if ( isset( $left_indices[ $s ] ) ) {
                        $zig_map[ $left_indices[ $s ] ] = $zig_step++;
                    }
                    if ( isset( $right_indices[ $s ] ) ) {
                        $zig_map[ $right_indices[ $s ] ] = $zig_step++;
                    }
                }
                ?>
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
                        $zig_index = isset( $zig_map[ $index ] ) ? (int) $zig_map[ $index ] : (int) $index;

                        $svg_markup = ( '' === $image && '' !== $preset ) ? cmg_ih_get_preset_svg( $preset ) : '';
                        if ( '' === $image && '' === $svg_markup ) {
                            continue;
                        }

                        $item_class = 'cmg-ih-logo cmg-ih-logo--group-' . $group;
                        $item_style = 'top: ' . $top . '; left: ' . $left . '; --cmg-ih-zig: ' . $zig_index . ';';
                        $inner_html = '<span class="cmg-ih-logo-float"><span class="cmg-ih-logo-inner">';

                        if ( '' !== $image ) {
                            $inner_html .= '<img src="' . esc_url( $image ) . '" alt="' . esc_attr( $name ) . '" loading="lazy" decoding="async" />';
                        } else {
                            $inner_html .= $svg_markup;
                        }

                        $inner_html .= '</span></span>';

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

            $speed = isset( $_POST['speed'] ) ? floatval( wp_unslash( $_POST['speed'] ) ) : 10;
            if ( $speed <= 0 ) {
                $speed = 10;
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
            <code>[cmg_integrations_hero subtitle="Showcase what matters to you most" title="Bring it all together in" gradient_title="one simple dashboard." btn_text="Start free trial" btn_url="/signup" class="bg-gradient" speed="10"]</code>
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
                        <input type="number" step="0.5" min="0.5" max="30" id="cmg_ih_speed" name="speed" class="small-text" value="<?php echo esc_attr( $settings['speed'] ); ?>" />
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
