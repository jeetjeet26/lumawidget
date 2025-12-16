<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package    LumaLeasing
 */

// If uninstall not called from WordPress, exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * Remove all plugin options
 */
delete_option('lumaleasing_api_key');
delete_option('lumaleasing_api_url');
delete_option('lumaleasing_position');
delete_option('lumaleasing_enabled');
delete_option('lumaleasing_version');

/**
 * Remove all transients
 */
delete_transient('lumaleasing_config_cache');
delete_transient('lumaleasing_connection_status');

/**
 * Note: We do NOT delete any data from the Supabase database
 * because that data belongs to the P11 Platform, not WordPress.
 * Conversations, leads, and sessions remain accessible in the P11 Dashboard.
 */




