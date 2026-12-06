<?php
/** Durable, site-wide wp_mail queue. Transport acceptance is not mailbox delivery. */
defined('ABSPATH') || exit;
const TKCMQ_GAP = 60;
function tkcmq_table() { global $wpdb; return $wpdb->prefix.'tkc_mail_queue'; }
function tkcmq_install() {
    global $wpdb;
    if (get_option('tkcmq_schema') === '1') return;
    require_once ABSPATH.'wp-admin/includes/upgrade.php';
    $table = tkcmq_table();
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        state varchar(20) NOT NULL DEFAULT 'queued',
        payload longtext NOT NULL,
        subject text NOT NULL,
        attempts int NOT NULL DEFAULT 0,
        available bigint(20) NOT NULL,
        created bigint(20) NOT NULL,
        updated bigint(20) NOT NULL,
        PRIMARY KEY  (id),
        KEY ready (state,available)
    ) ".$wpdb->get_charset_collate().';');
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table)) === $table) {
        add_option('tkcmq_paused', 1, '', false);
        update_option('tkcmq_schema', '1', false);
    }
}
add_action('admin_init', 'tkcmq_install');
add_filter('cron_schedules', function ($schedules) {
    $schedules['tkcmq_minute'] = ['interval' => 60, 'display' => 'TKC mail queue: every minute'];
    return $schedules;
});
add_action('init', function () {
    if (get_option('tkcmq_schema') === '1' && !wp_next_scheduled('tkcmq_tick')) {
        wp_schedule_event(time() + 60, 'tkcmq_minute', 'tkcmq_tick');
    }
});
function tkcmq_failure() {
    update_option('tkcmq_enqueue_error', time(), false);
    do_action('wp_mail_failed', new WP_Error('tkc_mail_queue', 'The message could not be saved to the mail queue.'));
    return false;
}
function tkcmq_capture($pre, $atts) {
    global $wpdb;
    if ($pre !== null) return $pre;
    if (!empty($GLOBALS['tkcmq_sending'])) { $GLOBALS['tkcmq_sending'] = false; return null; }
    if (get_option('tkcmq_schema') !== '1') return tkcmq_failure();
    $atts = wp_parse_args($atts, ['to' => '', 'subject' => '', 'message' => '', 'headers' => [], 'attachments' => []]);
    $headers = is_array($atts['headers']) ? $atts['headers'] : explode("\n", str_replace("\r\n", "\n", $atts['headers']));
    $header_text = implode("\n", $headers);
    // Preserve temporary per-call HTML/from filters (e.g. Events Manager).
    if (!preg_match('/^Content-Type:/mi', $header_text)) {
        $headers[] = 'Content-Type: '.apply_filters('wp_mail_content_type', 'text/plain').'; charset='.get_bloginfo('charset');
    }
    if (!preg_match('/^From:/mi', $header_text)) {
        $from = apply_filters('wp_mail_from', 'wordpress@'.wp_parse_url(home_url(), PHP_URL_HOST));
        $name = apply_filters('wp_mail_from_name', 'WordPress');
        $headers[] = 'From: '.str_replace(["\r", "\n"], '', $name).' <'.str_replace(["\r", "\n"], '', $from).'>';
    }
    $atts['headers'] = $headers;
    $files = $atts['attachments'];
    if (!is_array($files)) $files = array_filter(explode("\n", str_replace("\r\n", "\n", $files)));
    $saved = [];
    foreach ($files as $file) {
        $root = tkcq_private_dir(true);
        if (is_wp_error($root) || !is_readable($file)) { tkcmq_remove_files($saved); return tkcmq_failure(); }
        $dir = $root.'/mail-queue/'.bin2hex(random_bytes(16));
        if (!wp_mkdir_p($dir)) { tkcmq_remove_files($saved); return tkcmq_failure(); }
        @chmod($dir, 0700);
        $target = $dir.'/'.sanitize_file_name(basename($file));
        if (!copy($file, $target)) { @rmdir($dir); tkcmq_remove_files($saved); return tkcmq_failure(); }
        @chmod($target, 0600);
        $saved[] = $target;
    }
    $atts['attachments'] = $saved;
    $json = wp_json_encode($atts);
    if ($json === false) { tkcmq_remove_files($saved); return tkcmq_failure(); }
    $now = time();
    $ok = $wpdb->insert(tkcmq_table(), ['payload' => $json, 'subject' => $atts['subject'], 'state' => 'queued', 'available' => $now, 'created' => $now, 'updated' => $now]);
    if (!$ok) { tkcmq_remove_files($saved); return tkcmq_failure(); }
    return true; // Persisted, not delivered. The admin screen makes this distinction explicit.
}
add_filter('pre_wp_mail', 'tkcmq_capture', PHP_INT_MAX, 2);
function tkcmq_remove_files($files) {
    foreach ($files as $file) { wp_delete_file($file); @rmdir(dirname($file)); }
}
function tkcmq_process() {
    global $wpdb;
    if (get_option('tkcmq_schema') !== '1' || get_option('tkcmq_paused', 1)) return;
    // MySQL named lock serialises workers across cron, admin, and concurrent requests.
    $lock = 'tkcmq_'.md5($wpdb->prefix.home_url());
    if ((int)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s,0)', $lock)) !== 1) return;
    try {
        $now = time();
        if ($now - (int)get_option('tkcmq_last_attempt', 0) < TKCMQ_GAP) return;
        $table = tkcmq_table();
        // A killed worker may already have handed off its message. Never auto-resend it.
        $wpdb->query($wpdb->prepare("UPDATE $table SET state='uncertain', updated=%d WHERE state='processing' AND updated<%d", $now, $now - 600));
        $row = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE state='queued' AND available<=%d ORDER BY id ASC LIMIT 1", $now));
        if (!$row) return;
        $atts = json_decode($row->payload, true);
        if (!is_array($atts)) { $wpdb->update($table, ['state' => 'failed', 'updated' => $now], ['id' => $row->id]); return; }
        if ($wpdb->update($table, ['state' => 'processing', 'attempts' => $row->attempts + 1, 'updated' => $now], ['id' => $row->id]) !== 1) return;
        if (!update_option('tkcmq_last_attempt', $now, false)) {
            $wpdb->update($table, ['state' => 'uncertain', 'updated' => $now], ['id' => $row->id]);
            return; // Cannot persist the rate guard: do not hand off any message.
        }
        $GLOBALS['tkcmq_sending'] = true;
        try {
            $ok = wp_mail($atts['to'], $atts['subject'], $atts['message'], $atts['headers'], $atts['attachments']);
        } catch (Throwable $e) {
            // Exceptions may happen after a handoff. Require manual investigation, no duplicate retry.
            $wpdb->update($table, ['state' => 'uncertain', 'updated' => time()], ['id' => $row->id]);
            return;
        } finally {
            $GLOBALS['tkcmq_sending'] = false;
            update_option('tkcmq_last_attempt', time(), false);
        }
        if ($ok) {
            tkcmq_remove_files($atts['attachments']);
            $wpdb->update($table, ['state' => 'handed_off', 'payload' => '', 'updated' => time()], ['id' => $row->id]);
        } else {
            $wpdb->update($table, ['state' => $row->attempts >= 2 ? 'failed' : 'queued', 'available' => time() + 300, 'updated' => time()], ['id' => $row->id]);
        }
        // Keep only brief handoff metadata for seven days; pending/failed contents remain private.
        $wpdb->query($wpdb->prepare("DELETE FROM $table WHERE state='handed_off' AND updated<%d", time() - 7 * DAY_IN_SECONDS));
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
}
add_action('tkcmq_tick', 'tkcmq_process');
add_action('admin_menu', function () { add_management_page('Mail queue', 'Mail queue / 邮件队列', 'manage_options', 'tkc-mail-queue', 'tkcmq_admin'); });
function tkcmq_admin() {
    if (!current_user_can('manage_options')) return;
    global $wpdb;
    $paused = (bool)get_option('tkcmq_paused', 1);
    echo '<div class="wrap"><h1>Mail queue / 邮件队列</h1><p><strong>'.($paused ? 'PAUSED — messages are saved, not sent / 暂停，邮件保留待发' : 'RUNNING — at most one message per 60 seconds / 每60秒最多一封').'</strong></p>';
    echo '<p>Handed off means WordPress accepted the send request, not that Zone or a mailbox accepted delivery. Check Zone logs and the actual mailbox. Do not resume until Zone confirms unblocking. Do not resend uncertain messages without checking the logs.</p>';
    echo '<p>Queued means the website saved the notification. Photo submissions with skip_mail remain unaffected. Attachments are copied to protected storage; sent payloads and attachment copies are cleared. Failed or uncertain messages require technical review.</p>';
    if (get_option('tkcmq_enqueue_error')) echo '<div class="notice notice-error"><p>A message could not be queued. Check database and protected storage before continuing.</p></div>';
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('tkcmq_control');
    echo '<input type="hidden" name="action" value="tkcmq_control"><button class="button" name="mode" value="'.($paused ? 'resume' : 'pause').'">'.($paused ? 'Resume after Zone unblocks / 解封后恢复' : 'Pause sending / 暂停发送').'</button></form>';
    echo '<p>Scheduling: WordPress cron runs with site traffic. Configure a hosting cron every minute to call wp-cron.php for reliable processing. This queue covers wp_mail; a plugin using an independent SMTP/API transport is outside its limit. Do not run independent bulk mail while relying on this queue.</p>';
    $rows = $wpdb->get_results('SELECT id,state,subject,attempts,created,updated FROM '.tkcmq_table().' ORDER BY id DESC LIMIT 50');
    echo '<table class="widefat striped"><thead><tr><th>ID</th><th>Status</th><th>Subject</th><th>Attempts</th><th>Created</th><th>Updated</th></tr></thead><tbody>';
    foreach ($rows as $r) echo '<tr><td>'.(int)$r->id.'</td><td>'.esc_html($r->state).'</td><td>'.esc_html($r->subject).'</td><td>'.(int)$r->attempts.'</td><td>'.esc_html(wp_date('Y-m-d H:i:s', $r->created)).'</td><td>'.esc_html(wp_date('Y-m-d H:i:s', $r->updated)).'</td></tr>';
    echo '</tbody></table></div>';
}
add_action('admin_post_tkcmq_control', function () {
    if (!current_user_can('manage_options')) wp_die('Not authorised.');
    check_admin_referer('tkcmq_control');
    $mode = sanitize_key($_POST['mode'] ?? '');
    if (in_array($mode, ['pause', 'resume'], true)) update_option('tkcmq_paused', $mode === 'pause' ? 1 : 0, false);
    wp_safe_redirect(admin_url('tools.php?page=tkc-mail-queue')); exit;
});
