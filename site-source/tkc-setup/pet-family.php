<?php
defined('ABSPATH') || exit;

function tkcsky_is_pet($project) {
    return get_post_meta($project, '_tkcsky_kind', true) === 'pet';
}

function tkcpet_form($lang) {
    $et = $lang === 'et';
    $title = $et ? 'Minu lemmikloom on pereliige' : 'My Pet Family';
    $form = WPCF7_ContactForm::get_template(['title' => 'TKC '.$title, 'locale' => $et ? 'et' : 'en_GB']);
    $map = get_option('tkc_page_map', []);
    $fields = [
        [$et ? 'Hüüdnimi' : 'Nickname', '[text* sky-nickname maxlength:80]'],
        [$et ? 'E-post (ei avaldata)' : 'Email (not public)', '[email* sky-email maxlength:254 autocomplete:email]'],
        [$et ? 'Lemmiklooma nimi' : 'Pet’s name', '[text* sky-city maxlength:120]'],
        [$et ? 'Lemmiklooma foto (JPG, PNG, WebP, kuni 5 MB)' : 'Pet photo (JPG, PNG, WebP, up to 5 MB)', '[file* sky-photo filetypes:jpg|jpeg|png|webp limit:5242880]'],
        [$et ? 'Lemmiklooma lugu (kuni 1000 tähemärki)' : 'Pet’s story (up to 1,000 characters)', '[textarea* sky-message maxlength:1000]'],
    ];
    $markup = '';
    foreach ($fields as [$label, $tag]) {
        $markup .= '<p><label>'.esc_html($label).' * '.$tag.'</label></p>';
    }
    $consent = $et
        ? 'Kinnitan, et mul on õigus seda fotot jagada ning nõustun foto, hüüdnime, lemmiklooma nime ja loo avaldamisega pärast ülevaatamist. Minu e-posti aadress jääb privaatseks.'
        : 'I confirm that I can share this photo and agree to the public display of the photo, my nickname, my pet’s name and story after review. My email stays private.';
    $markup .= '<div class="tkc-honey" aria-hidden="true"><label>Leave empty [text tkc-website tabindex:-1 autocomplete:off]</label></div>';
    $markup .= '<p>[acceptance sky-public]'.esc_html($consent).'[/acceptance]</p>';
    $markup .= '<p><a href="'.esc_url(get_permalink($map['privacy-policy'][$lang] ?? 0)).'">'.($et ? 'Privaatsusteave' : 'Privacy notice').'</a></p>';
    $markup .= '<p>[submit "'.($et ? 'Saada foto ja lugu' : 'Submit photo and story').'"]</p>';
    $messages = array_merge($form->prop('messages'), [
        'mail_sent_ok' => $et ? 'Aitäh! Sinu foto ja lugu on saadetud ülevaatamiseks.' : 'Thank you! Your photo and story have been submitted for review.',
        'mail_sent_ng' => $et ? 'Salvestamine ei õnnestunud. Palun proovi uuesti.' : 'Your submission could not be saved. Please try again.',
    ]);
    $form->set_properties([
        'form' => $markup,
        'messages' => $messages,
        'additional_settings' => "skip_mail: on\nacceptance_as_validation: on",
    ]);
    $form->save();
    return (int) $form->id();
}

function tkcpet_setup_section() {
    $id = (int) get_option('tkcpet_project');
    echo '<h2>My Pet Family</h2>';
    if ($id && get_post_status($id) === 'publish') {
        echo '<p><a href="'.esc_url(get_edit_post_link($id)).'">Edit My Pet Family</a></p>';
        return;
    }
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('tkcpet_publish');
    echo '<input type="hidden" name="action" value="tkcpet_publish">';
    submit_button('Publish My Pet Family');
    echo '</form>';
}

add_action('admin_post_tkcpet_publish', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Not authorised.');
    }
    check_admin_referer('tkcpet_publish');
    $setup_url = admin_url('edit.php?post_type=tkc_online&page=tkcsky-setup');
    $id = (int) get_option('tkcpet_project');
    if ($id && get_post_status($id) === 'publish') {
        wp_safe_redirect($setup_url);
        exit;
    }
    if (!class_exists('WPCF7_ContactForm') || !class_exists('Flamingo_Inbound_Message') || is_wp_error(tkcq_private_dir(true))) {
        wp_die('Forms or protected photo storage unavailable.');
    }
    if (!$id) {
        $id = wp_insert_post(['post_type' => 'tkc_online', 'post_status' => 'draft', 'post_title' => '🐾 My Pet Family'], true);
        if (is_wp_error($id) || !$id) {
            wp_die('Could not create the project.');
        }
        update_option('tkcpet_project', $id, false);
    }
    $meta = [
        'kind' => 'pet',
        'state' => 'open',
        'title_et' => '🐾 Minu lemmikloom on pereliige',
        'summary' => 'Estonia is a country of pet lovers, and every pet has a story. 💙 Share a photo of your furry family member and tell us a little about them!',
        'summary_et' => 'Eestis armastatakse lemmikloomi ja igaühel neist on oma lugu. 💙 Jaga pilti oma karvasest pereliikmest ja räägi meile temast!',
    ];
    foreach ($meta as $key => $value) {
        update_post_meta($id, '_tkcsky_'.$key, $value);
    }
    if (!has_post_thumbnail($id)) {
        require_once ABSPATH.'wp-admin/includes/image.php';
        require_once ABSPATH.'wp-admin/includes/file.php';
        require_once ABSPATH.'wp-admin/includes/media.php';
        $temp = wp_tempnam('my-pet-family.png');
        if (!$temp || !copy(__DIR__.'/my-pet-family.png', $temp)) {
            wp_die('Could not prepare the cover image.');
        }
        $cover = media_handle_sideload(['name' => 'my-pet-family.png', 'tmp_name' => $temp], $id, 'My Pet Family');
        if (is_wp_error($cover)) {
            wp_delete_file($temp);
            wp_die(esc_html($cover->get_error_message()));
        }
        update_post_meta($cover, '_wp_attachment_image_alt', 'My Pet Family');
        set_post_thumbnail($id, $cover);
    }
    $forms = get_option('tkcpet_forms', []);
    foreach (['en', 'et'] as $lang) {
        if (empty($forms[$lang])) {
            $forms[$lang] = tkcpet_form($lang);
            if (!$forms[$lang]) {
                wp_die('Could not create the submission form.');
            }
            update_option('tkcpet_forms', $forms, false);
        }
    }
    $published = wp_update_post(['ID' => $id, 'post_status' => 'publish'], true);
    if (is_wp_error($published) || !$published) {
        wp_die('Could not publish the project.');
    }
    wp_safe_redirect($setup_url);
    exit;
});
