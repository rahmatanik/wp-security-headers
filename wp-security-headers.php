<?php
/**
 * Plugin Name:       Security Headers Lite
 * Description:       Adds safe, widely supported HTTP security headers. Conservative defaults that do not break normal sites; HSTS is opt-in.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Rahmat Ullah
 * Author URI:        https://rahmatanik.com
 * License:           GPL-2.0-or-later
 * Text Domain:       wp-security-headers
 */

defined('ABSPATH') || exit;

define('WPSH_OPTION', 'wpsh_settings');

require_once __DIR__ . '/includes/class-headers.php';

add_action('send_headers', static function () {
    $saved = get_option(WPSH_OPTION, []);
    $settings = WPSH\Headers::sanitize(is_array($saved) ? $saved : []);
    foreach (WPSH\Headers::build($settings, is_ssl()) as $name => $value) {
        header($name . ': ' . $value);
    }
});

add_action('admin_menu', static function () {
    add_options_page('Security Headers', 'Security Headers', 'manage_options', 'wpsh', static function () {
        if (!current_user_can('manage_options')) { return; }
        $s = WPSH\Headers::sanitize((array) get_option(WPSH_OPTION, []));
        echo '<div class="wrap"><h1>Security Headers</h1><form method="post" action="options.php">';
        settings_fields('wpsh');
        $rows = [
            'nosniff'  => 'X-Content-Type-Options: nosniff',
            'referrer' => 'Referrer-Policy: strict-origin-when-cross-origin',
            'frame'    => 'X-Frame-Options: SAMEORIGIN',
            'hsts'     => 'Strict-Transport-Security (only sent over HTTPS - enable once your whole site works on HTTPS)',
        ];
        echo '<table class="form-table">';
        foreach ($rows as $key => $label) {
            printf('<tr><th>%s</th><td><input type="checkbox" name="%s[%s]" value="1" %s></td></tr>',
                esc_html($label), esc_attr(WPSH_OPTION), esc_attr($key), checked(!empty($s[$key]), true, false));
        }
        printf('<tr><th>Permissions-Policy</th><td><input type="text" class="large-text" name="%s[permissions]" value="%s"><p class="description">Leave empty to disable. Default turns off camera, microphone and geolocation.</p></td></tr>',
            esc_attr(WPSH_OPTION), esc_attr($s['permissions']));
        echo '</table>';
        submit_button();
        echo '</form></div>';
    });
});

add_action('admin_init', static function () {
    register_setting('wpsh', WPSH_OPTION, ['sanitize_callback' => static fn($v) => WPSH\Headers::sanitize(is_array($v) ? $v : [], true)]);
});
