<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_Public {

    /**
     * Enqueue the widget script on the frontend.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        // Check if plugin is enabled
        if (!get_option('lumaleasing_enabled', true)) {
            return;
        }

        $api_key = get_option('lumaleasing_api_key', '');
        $api_url = get_option('lumaleasing_api_url', '');
        $position = get_option('lumaleasing_position', 'bottom-right');

        // Don't load if no API key configured
        if (empty($api_key) || empty($api_url)) {
            return;
        }

        // Allow filtering
        $load_widget = apply_filters('lumaleasing_load_widget', true, get_the_ID());
        if (!$load_widget) {
            return;
        }

        // Fire before loading
        do_action('lumaleasing_before_widget_load');

        // Enqueue the widget script from the P11 Platform
        wp_enqueue_script(
            'lumaleasing-widget',
            trailingslashit($api_url) . 'lumaleasing.js',
            array(),
            LUMALEASING_VERSION,
            true
        );

        // Initialize the widget with configuration
        $init_script = sprintf(
            "window.LUMALEASING_API_BASE = '%s';\nlumaleasing('init', '%s', { position: '%s' });",
            esc_js(rtrim($api_url, '/')),
            esc_js($api_key),
            esc_js($position)
        );

        wp_add_inline_script('lumaleasing-widget', $init_script);

        // Fire after loading
        do_action('lumaleasing_after_widget_load');
    }
}




