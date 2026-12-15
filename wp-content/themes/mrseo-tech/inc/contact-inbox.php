<?php
/** Administrator-only enquiry journal. Existing private records retain their IDs and content. */
if (!defined('ABSPATH')) exit;

add_action('init', static function () {
    $caps = array_fill_keys(array('edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'edit_private_posts', 'edit_published_posts', 'read'), 'manage_options');
    $caps['create_posts'] = 'do_not_allow';
    register_post_type('mrseo_enquiry', array(
        'labels' => array('name' => 'Заявки MrSeo', 'singular_name' => 'Заявка', 'menu_name' => 'Заявки MrSeo', 'edit_item' => 'Перегляд заявки'),
        'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true,
        'show_ui' => true, 'show_in_menu' => true, 'show_in_rest' => false, 'has_archive' => false,
        'rewrite' => false, 'query_var' => false, 'can_export' => false,
        'menu_icon' => 'dashicons-email-alt', 'supports' => array('title', 'editor'),
        'capabilities' => $caps, 'map_meta_cap' => false,
    ));
    if (!wp_next_scheduled('mrseo_enquiry_cleanup')) {
        wp_schedule_event(time() + DAY_IN_SECONDS, 'daily', 'mrseo_enquiry_cleanup');
    }
});

function mrseo_store_enquiry($body, $details, $fingerprint) {
    return wp_insert_post(wp_slash(array(
        'post_type' => 'mrseo_enquiry', 'post_status' => 'private',
        'post_title' => 'MR-' . strtoupper(wp_generate_uuid4()),
        'post_content' => $body, 'comment_status' => 'closed', 'ping_status' => 'closed',
        'meta_input' => array(
            '_mrseo_contact_details' => $details,
            '_mrseo_submission_key' => $fingerprint,
            '_mrseo_processing' => 'new',
            '_mrseo_mail_state' => 'pending',
        ),
    )), true);
}

/** Serialize claims across workers sharing this WordPress database. */
function mrseo_with_enquiry_lock($scope, $key, $callback) {
    global $wpdb;
    $lock = 'mrseo:' . substr(hash('sha256', $wpdb->options . ':' . $scope . ':' . $key), 0, 56);
    if ((string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', $lock)) !== '1') return null;
    try {
        return $callback();
    } finally {
        $wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)', $lock));
    }
}

function mrseo_recent_enquiry($fingerprint) {
    $ids = get_posts(array(
        'post_type' => 'mrseo_enquiry', 'post_status' => 'private', 'fields' => 'ids',
        'numberposts' => 1, 'meta_key' => '_mrseo_submission_key', 'meta_value' => $fingerprint,
        'date_query' => array(array('column' => 'post_date_gmt', 'after' => gmdate('Y-m-d H:i:s', time() - 600))),
    ));
    return (int) ($ids[0] ?? 0);
}

add_action('mrseo_enquiry_cleanup', static function () {
    $days = defined('MRSEO_ENQUIRY_RETENTION_DAYS') && is_int(MRSEO_ENQUIRY_RETENTION_DAYS)
        ? max(1, min(365, MRSEO_ENQUIRY_RETENTION_DAYS)) : 90;
    $ids = get_posts(array(
        'post_type' => 'mrseo_enquiry', 'post_status' => array('private', 'draft', 'trash'),
        'fields' => 'ids', 'numberposts' => 200,
        'date_query' => array(array('column' => 'post_date_gmt', 'before' => gmdate('Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS), 'inclusive' => true)),
    ));
    foreach ($ids as $id) wp_delete_post($id, true);
    if (count($ids) === 200 && !wp_next_scheduled('mrseo_enquiry_cleanup_backlog')) {
        wp_schedule_single_event(time() + HOUR_IN_SECONDS, 'mrseo_enquiry_cleanup_backlog');
    }
});
add_action('mrseo_enquiry_cleanup_backlog', static function () { do_action('mrseo_enquiry_cleanup'); });

/** Store coarse errors. Raw mailer errors can include personal data or credentials. */
function mrseo_send_enquiry($id, $post_lang, $email, $body, $retry = false) {
    return mrseo_with_enquiry_lock('mail', $id, static function () use ($id, $post_lang, $email, $body, $retry) {
        if (get_post_status($id) !== 'private') return false;
        $state = get_post_meta($id, '_mrseo_mail_state', true);
        if (!in_array($state, $retry ? array('failed', 'pending') : array('pending'), true)) return false;
        if (!update_post_meta($id, '_mrseo_mail_state', 'sending', $state)) return false;

        $subject = 'Заявка MrSeo.tech [' . strtoupper($post_lang) . '] ' . get_the_title($id);
        $recipient = in_array($post_lang, array('uk', 'ru', 'en'), true)
            ? array('mrseo.com.ua@gmail.com', 'chessnok@ukr.net') : 'hello@mrseo.tech';
        $code = 'wp_mail_false';
        try {
            $ok = wp_mail($recipient, $subject, $body, array('From: MrSeo.tech <hello@mrseo.tech>', 'Reply-To: ' . $email));
        } catch (Throwable $exception) {
            $ok = false;
            $code = 'transport_exception';
        }
        update_post_meta($id, '_mrseo_mail_state', $ok ? 'accepted' : 'failed');
        add_post_meta($id, '_mrseo_mail_attempt', array(
            'time' => gmdate('c'), 'result' => $ok ? 'accepted' : $code,
        ));
        return (bool) $ok;
    });
}

function mrseo_enquiry_processing_labels() {
    return array('new' => 'Нова', 'in_progress' => 'В роботі', 'closed' => 'Закрита');
}

add_filter('manage_mrseo_enquiry_posts_columns', static function ($columns) {
    $columns['mrseo_mail_state'] = 'Передача пошті';
    $columns['mrseo_processing'] = 'Стан заявки';
    return $columns;
});

add_action('manage_mrseo_enquiry_posts_custom_column', static function ($column, $id) {
    if ($column === 'mrseo_mail_state') {
        $labels = array('pending' => 'Очікує', 'sending' => 'Відправляється або результат невідомий',
            'accepted' => 'Передано пошті (доставку не підтверджено)', 'failed' => 'Помилка відправлення');
        echo esc_html($labels[get_post_meta($id, '_mrseo_mail_state', true)] ?? 'Невідомо');
    } elseif ($column === 'mrseo_processing') {
        echo esc_html(mrseo_enquiry_processing_labels()[get_post_meta($id, '_mrseo_processing', true)] ?? 'Нова');
    }
}, 10, 2);

add_action('add_meta_boxes_mrseo_enquiry', static function () {
    add_meta_box('mrseo-enquiry-details', 'Дані заявки та доставка', static function ($post) {
        $details = get_post_meta($post->ID, '_mrseo_contact_details', true);
        if (is_array($details)) {
            foreach ($details as $key => $value) {
                echo '<p><strong>' . esc_html($key) . '</strong> ' . esc_html(is_array($value) ? wp_json_encode($value) : $value) . '</p>';
            }
        }
        wp_nonce_field('mrseo_enquiry_state', 'mrseo_enquiry_state_nonce');
        $status = get_post_meta($post->ID, '_mrseo_processing', true) ?: 'new';
        echo '<label>Стан заявки <select name="mrseo_processing">';
        foreach (mrseo_enquiry_processing_labels() as $value => $label) {
            echo '<option value="' . esc_attr($value) . '"' . selected($status, $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select></label>';
        foreach (get_post_meta($post->ID, '_mrseo_mail_attempt') as $attempt) {
            echo '<p>' . esc_html($attempt['time'] . ' — ' . $attempt['result']) . '</p>';
        }
        if (in_array(get_post_meta($post->ID, '_mrseo_mail_state', true), array('failed', 'pending'), true)) {
            $link = wp_nonce_url(add_query_arg(array('action' => 'mrseo_retry_enquiry', 'enquiry' => $post->ID), admin_url('admin-post.php')), 'mrseo_retry_enquiry_' . $post->ID, 'mrseo_retry_nonce');
            echo '<p><button type="submit" class="button" formmethod="post" formaction="' . esc_url($link) . '">Повторити передачу пошті</button></p>';
        }
    }, 'mrseo_enquiry', 'side');
});

add_action('save_post_mrseo_enquiry', static function ($id) {
    if (!current_user_can('manage_options') || !wp_verify_nonce(mrseo_contact_input($_POST, 'mrseo_enquiry_state_nonce', 64), 'mrseo_enquiry_state')) return;
    $status = mrseo_contact_input($_POST, 'mrseo_processing', 24);
    if (isset(mrseo_enquiry_processing_labels()[$status])) update_post_meta($id, '_mrseo_processing', $status);
});

add_action('admin_post_mrseo_retry_enquiry', static function () {
    $id = absint(mrseo_contact_input($_GET, 'enquiry', 20));
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !current_user_can('manage_options')
        || get_post_type($id) !== 'mrseo_enquiry' || get_post_status($id) !== 'private') {
        wp_die('Forbidden', '', array('response' => 403));
    }
    check_admin_referer('mrseo_retry_enquiry_' . $id, 'mrseo_retry_nonce');
    $body = get_post_field('post_content', $id, 'raw');
    // The fixed header is compatible with the earlier private journal.
    $header = explode("\n\n", $body, 2)[0];
    if (preg_match('/^Язык заявки: ([a-z-]+)$/miu', $header, $locale)
        && preg_match('/^Email: ([^\r\n]+)$/m', $header, $reply)
        && (isset(mrseo_i18n_locale_codes()[strtolower($locale[1])]) || strtolower($locale[1]) === 'md-ru') && is_email($reply[1])) {
        mrseo_send_enquiry($id, strtolower($locale[1]), $reply[1], $body, true);
    }
    wp_safe_redirect(get_edit_post_link($id, 'raw'), 303);
    exit;
});

add_action('template_redirect', static function () {
    if (mrseo_slug() === 'contact') {
        if (!defined('DONOTCACHEPAGE')) define('DONOTCACHEPAGE', true);
        nocache_headers();
    }
}, -101);
