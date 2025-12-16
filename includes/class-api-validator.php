<?php
/**
 * API Key Validation
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_API_Validator {

    /**
     * Initialize the class.
     *
     * @since    1.0.0
     */
    public function __construct() {
        add_action('wp_ajax_lumaleasing_test_connection', array($this, 'test_connection'));
    }

    /**
     * Test API connection via AJAX
     *
     * @since    1.0.0
     */
    public function test_connection() {
        // Verify nonce
        check_ajax_referer('lumaleasing_admin_nonce', 'nonce');

        // Verify user capabilities
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array(
                'message' => __('Insufficient permissions', 'lumaleasing')
            ));
        }

        $api_key = isset($_POST['api_key']) ? sanitize_text_field($_POST['api_key']) : '';
        $api_url = isset($_POST['api_url']) ? esc_url_raw($_POST['api_url']) : '';

        if (empty($api_key) || empty($api_url)) {
            wp_send_json_error(array(
                'message' => __('API key and URL are required', 'lumaleasing')
            ));
        }

        // Make request to config endpoint
        $response = wp_remote_get(
            trailingslashit($api_url) . 'api/lumaleasing/config',
            array(
                'headers' => array(
                    'X-API-Key' => $api_key
                ),
                'timeout' => 15,
                'sslverify' => true,
            )
        );

        // Check for WordPress errors
        if (is_wp_error($response)) {
            wp_send_json_error(array(
                'message' => sprintf(
                    __('Connection failed: %s', 'lumaleasing'),
                    $response->get_error_message()
                )
            ));
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);

        if ($response_code === 200) {
            $data = json_decode($response_body, true);
            
            if (json_last_error() === JSON_ERROR_NONE && isset($data['config'])) {
                // Cache the config for 5 minutes
                set_transient('lumaleasing_config_cache', $data, 300);
                
                wp_send_json_success(array(
                    'message' => __('Connected successfully!', 'lumaleasing'),
                    'property_name' => isset($data['config']['propertyName']) ? $data['config']['propertyName'] : '',
                    'widget_name' => isset($data['config']['widgetName']) ? $data['config']['widgetName'] : '',
                    'is_online' => isset($data['isOnline']) ? $data['isOnline'] : true,
                ));
            }
        }

        // Handle error responses
        $error_message = __('Invalid API key or configuration', 'lumaleasing');
        
        if ($response_code === 401) {
            $error_message = __('Invalid or inactive API key', 'lumaleasing');
        } elseif ($response_code === 404) {
            $error_message = __('API endpoint not found. Please check your API URL.', 'lumaleasing');
        } elseif ($response_code >= 500) {
            $error_message = __('Server error. Please try again later.', 'lumaleasing');
        }

        wp_send_json_error(array(
            'message' => $error_message,
            'response_code' => $response_code
        ));
    }
}

