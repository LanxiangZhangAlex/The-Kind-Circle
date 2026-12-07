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
    $GLOBALS['tkcf_check_status'] = 'token rejected locally';
    $token = $_POST['tkc_turnstile_response'] ?? '';
    if (!is_string($token) || $token === '' || strlen($token) > 2048) return false;
    $service = tkcf_service();
    if (!$service) return false;
    $result = wp_remote_post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
        'timeout' => 10,
        'body' => ['secret' => $service->get_secret($service->get_sitekey()), 'response' => wp_unslash($token)],
    ]);
    if (is_wp_error($result) || wp_remote_retrieve_response_code($result) !== 200) {
        $GLOBALS['tkcf_check_status'] = 'verification service unavailable';
        return false;
    }
    $GLOBALS['tkcf_check_status'] = 'Siteverify returned HTTP 200';
    $data = json_decode(wp_remote_retrieve_body($result), true);
    return is_array($data) && ($data['success'] ?? false) === true
        && ($data['action'] ?? '') === $action
        && is_string($data['hostname'] ?? null)
        && strtolower($data['hostname'] ?? '') === strtolower(wp_parse_url(home_url('/'), PHP_URL_HOST));
}
function tkcf_enqueue() {
    $service = tkcf_service();
    if ($service) wp_enqueue_script('cloudflare-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', [], null, ['strategy' => 'async']);
    wp_enqueue_script('tkc-form-protection', plugins_url('form-protection.js', __FILE__), [], '1.9.2', true);
    wp_add_inline_script('tkc-form-protection', 'window.tkcFormProtection=' . wp_json_encode([
        'sitekey' => $service ? $service->get_sitekey() : '', 'message' => tkcf_message(),
    ]) . ';', 'before');
}
add_action('wp_enqueue_scripts', 'tkcf_enqueue', 20);
add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook === 'tools_page_tkc-form-protection') tkcf_enqueue();
});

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

add_action('admin_menu', function () {
    add_management_page('Form protection', 'Form protection / 表单防护', 'manage_options', 'tkc-form-protection', 'tkcf_admin');
});
function tkcf_admin() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>Form protection / 表单防护</h1>';
    echo '<p>Turnstile: <strong>' . (tkcf_service() ? 'ACTIVE' : 'INACTIVE — public submissions blocked') . '</strong></p>';
    echo '<p>CF7 enquiries and photo submissions use native server verification. New event bookings, newsletter subscriptions and community comments use server verification bound to this hostname and form action.</p>';
    echo '<p>Enquiry auto-replies must stay disabled in Contact → Mail (2). Administrator notifications remain enabled. Do not disable Site Tools or the CF7 Turnstile integration.</p>';
    if (isset($_POST['tkcf_verify'])) {
        check_admin_referer('tkcf_test');
        $passed = tkcf_verify('diagnostic');
        echo '<p>Live challenge: <strong>' . ($passed ? 'VERIFIED — hostname and action match' : 'NOT VERIFIED') . '</strong> (' . esc_html($GLOBALS['tkcf_check_status']) . '). No email or record created.</p>';
    }
    if (isset($_POST['tkcf_test'])) {
        check_admin_referer('tkcf_test');
        $saved = $_POST;
        $cases = ['Missing token' => '', 'Malformed token' => ['invalid'], 'Invalid token (live Siteverify)' => 'tkc-invalid-diagnostic-token'];
        echo '<ul>';
        foreach ($cases as $label => $token) {
            $_POST = ['tkc_turnstile_response' => $token];
            $rejected = !tkcf_verify('booking');
            echo '<li>' . esc_html($label) . ': <strong>' . ($rejected ? 'REJECTED (expected)' : 'UNEXPECTED ACCEPTANCE — investigate') . '</strong> (' . esc_html($GLOBALS['tkcf_check_status']) . ')</li>';
        }
        $_POST = $saved;
        echo '</ul><p>No booking, subscriber, comment or email was created by these checks. Rejection alone does not prove a successful legitimate submission.</p>';
    }
    echo '<form method="post">'; wp_nonce_field('tkcf_test');
    echo '<button class="button" name="tkcf_test" value="1">Run rejection checks (no mail)</button></form></div>';
    echo '<form method="post" class="tkcf-diagnostic">'; wp_nonce_field('tkcf_test');
    echo '<button type="submit" class="button" name="tkcf_verify" value="1">Verify real challenge (no mail)</button></form>';
}
