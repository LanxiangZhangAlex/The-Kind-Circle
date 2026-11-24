<?php
defined('ABSPATH') || exit;

// Newsletter expects this setting even on sites using its free features.
function tkc_newsletter_license_default($options) {
    return is_array($options) ? $options + ['contract_key' => ''] : $options;
}

add_action('admin_init', function () {
    if (!defined('NEWSLETTER_LICENSE_KEY') && current_user_can('manage_options')) {
        remove_filter('option_newsletter_main', 'tkc_newsletter_license_default');
        $options = get_option('newsletter_main');
        $normalized = tkc_newsletter_license_default($options);
        if ($normalized !== $options) {
            update_option('newsletter_main', $normalized);
        }
        add_filter('option_newsletter_main', 'tkc_newsletter_license_default');
    }
}, 0);

// Also handle requests before an administrator has saved the default.
add_filter('option_newsletter_main', 'tkc_newsletter_license_default');
