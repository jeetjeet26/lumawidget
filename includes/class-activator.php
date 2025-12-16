<?php
/**
 * Fired during plugin activation
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_Activator {

    /**
     * Plugin activation logic
     *
     * @since    1.0.0
     */
    public static function activate() {
        // Set default options
        add_option('lumaleasing_api_key', '');
        add_option('lumaleasing_api_url', 'https://p11platform.vercel.app');
        add_option('lumaleasing_position', 'bottom-right');
        add_option('lumaleasing_enabled', true);
        add_option('lumaleasing_version', LUMALEASING_VERSION);
    }
}




