<?php
/**
 * Plugin Name: LumaLeasing AI Assistant
 * Plugin URI: https://p11creative.com/lumaleasing
 * Description: 24/7 AI-powered chatbot for apartment leasing with RAG knowledge base. Provides instant responses to prospect questions, captures leads, and schedules tours automatically.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: P11 Creative
 * Author URI: https://p11creative.com
 * License: GPL-3.0+
 * License URI: http://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: lumaleasing
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Current plugin version.
 */
define('LUMALEASING_VERSION', '1.0.0');
define('LUMALEASING_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('LUMALEASING_PLUGIN_URL', plugin_dir_url(__FILE__));
define('LUMALEASING_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_lumaleasing() {
    require_once LUMALEASING_PLUGIN_DIR . 'includes/class-activator.php';
    LumaLeasing_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_lumaleasing() {
    require_once LUMALEASING_PLUGIN_DIR . 'includes/class-deactivator.php';
    LumaLeasing_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_lumaleasing');
register_deactivation_hook(__FILE__, 'deactivate_lumaleasing');

/**
 * The core plugin class
 */
require LUMALEASING_PLUGIN_DIR . 'includes/class-lumaleasing.php';

/**
 * Begins execution of the plugin.
 */
function run_lumaleasing() {
    $plugin = new LumaLeasing();
    $plugin->run();
}
run_lumaleasing();




