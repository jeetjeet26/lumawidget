<?php
/**
 * Fired during plugin deactivation
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_Deactivator {

    /**
     * Plugin deactivation logic
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // Clear any transients
        delete_transient('lumaleasing_config_cache');
        delete_transient('lumaleasing_connection_status');
    }
}




