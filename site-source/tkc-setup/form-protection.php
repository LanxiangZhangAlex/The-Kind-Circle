<?php
/** Shared protection for public forms outside CF7. Keys stay in CF7's native integration. */
defined('ABSPATH') || exit;

function tkcf_service() {
    if (!class_exists('WPCF7_Turnstile')) return null;
    $service = WPCF7_Turnstile::get_instance();
    return $service->is_active() ? $service : null;
}
function tkcf_message() {
    return 'Security verification failed or expired. Please refresh the page and try again. / Turvakontroll ebaõnnestus või aegus. Palun värskenda lehte ja proovi uuesti.';
}
function tkcf_verify($action) {
    $token = $_POST['tkc_turnstile_response'] ?? '';
    if (!is_string($token) || $token === '' || strlen($token) > 2048) return false;
    $service = tkcf_service();
    if (!$service) return false;
    $result = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        'timeout' => 10,
        'body' => ['secret' => $service->get_secret($service->get_sitekey()), 'response' => wp_unslash($token)],
    ]);
    if (is_wp_error($result) || wp_remote_retrieve_response_code($result) !== 200) return false;
    $data = json_decode(wp_remote_retrieve_body($result), true);
    return is_array($data) && ($data['success'] ?? false) === true
        && ($data['action'] ?? '') === $action
        && strtolower($data['hostname'] ?? '') === strtolower(wp_parse_url(home_url('/'), PHP_URL_HOST));
}
add_action('wp_enqueue_scripts', function () {
    $service = tkcf_service();
    if ($service) wp_enqueue_script('cloudflare-turnstile');
    wp_enqueue_script('tkc-form-protection', plugins_url('form-protection.js', __FILE__), [], '1.9.2', true);
    wp_add_inline_script('tkc-form-protection', 'window.tkcFormProtection=' . wp_json_encode([
        'sitekey' => $service ? $service->get_sitekey() : '', 'message' => tkcf_message(),
    ]) . ';', 'before');
}, 20);

function tkcf_booking($valid, $booking) {
    // Validate new public bookings only; preserve back-office edits, cancellation and reminders.
    if (($_REQUEST['action'] ?? '') !== 'booking_add') return $valid;
    if (!$valid) return false;
    if (!tkcf_verify('booking')) { $booking->add_error(tkcf_message()); return false; }
    return $valid;
}
add_filter('em_booking_validate', 'tkcf_booking', 20, 2);

function tkcf_subscription($subscription) {
    // Trusted background/admin imports do not originate from a public subscription form.
    if ((defined('WP_CLI') && WP_CLI) || wp_doing_cron()
        || (is_admin() && !wp_doing_ajax() && current_user_can('manage_options'))) return $subscription;
    return tkcf_verify('newsletter') ? $subscription : false;
}
add_filter('newsletter_subscription', 'tkcf_subscription', 1);

add_filter('wpcf7_spam', function ($spam) {
    // CF7 verifies its own token. Do not silently allow submissions if its integration is disabled.
    return $spam || !tkcf_service();
}, 20);

function tkcf_comment_guard() {
    if (($_POST['operation'] ?? '') === 'reply' && !tkcf_verify('comment')) {
        wp_send_json_error(['message' => tkcf_message()], 403);
    }
}
add_action('wp_ajax_tkci_public', 'tkcf_comment_guard', 1);
add_action('wp_ajax_nopriv_tkci_public', 'tkcf_comment_guard', 1);
