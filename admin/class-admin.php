<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/admin
 */

class LumaLeasing_Admin {

    /**
     * Enqueue admin styles.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        wp_enqueue_style(
            'lumaleasing-admin',
            LUMALEASING_PLUGIN_URL . 'admin/css/admin-styles.css',
            array(),
            LUMALEASING_VERSION,
            'all'
        );
    }

    /**
     * Enqueue admin scripts.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        wp_enqueue_script(
            'lumaleasing-admin',
            LUMALEASING_PLUGIN_URL . 'admin/js/admin-scripts.js',
            array('jquery'),
            LUMALEASING_VERSION,
            true
        );

        // Localize script with AJAX URL and nonce
        wp_localize_script('lumaleasing-admin', 'lumaleasingAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('lumaleasing_admin_nonce'),
            'strings' => array(
                'testing' => __('Testing connection...', 'lumaleasing'),
                'success' => __('Success!', 'lumaleasing'),
                'error' => __('Connection failed', 'lumaleasing'),
                'copied' => __('Copied to clipboard!', 'lumaleasing'),
            )
        ));
    }

    /**
     * Add plugin admin menu.
     *
     * @since    1.0.0
     */
    public function add_plugin_admin_menu() {
        add_options_page(
            __('LumaLeasing Settings', 'lumaleasing'),
            __('LumaLeasing', 'lumaleasing'),
            'manage_options',
            'lumaleasing',
            array($this, 'display_plugin_admin_page')
        );
    }

    /**
     * Register plugin settings.
     *
     * @since    1.0.0
     */
    public function register_settings() {
        register_setting(
            'lumaleasing_options',
            'lumaleasing_api_key',
            array(
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default' => ''
            )
        );

        register_setting(
            'lumaleasing_options',
            'lumaleasing_api_url',
            array(
                'type' => 'string',
                'sanitize_callback' => 'esc_url_raw',
                'default' => 'https://p11platform.vercel.app'
            )
        );

        register_setting(
            'lumaleasing_options',
            'lumaleasing_position',
            array(
                'type' => 'string',
                'sanitize_callback' => array($this, 'sanitize_position'),
                'default' => 'bottom-right'
            )
        );

        register_setting(
            'lumaleasing_options',
            'lumaleasing_enabled',
            array(
                'type' => 'boolean',
                'sanitize_callback' => 'rest_sanitize_boolean',
                'default' => true
            )
        );
    }

    /**
     * Sanitize position value.
     *
     * @since    1.0.0
     */
    public function sanitize_position($value) {
        $valid = array('bottom-right', 'bottom-left');
        return in_array($value, $valid) ? $value : 'bottom-right';
    }

    /**
     * Render the settings page for this plugin.
     *
     * @since    1.0.0
     */
    public function display_plugin_admin_page() {
        include_once LUMALEASING_PLUGIN_DIR . 'admin/views/admin-page.php';
    }
}




