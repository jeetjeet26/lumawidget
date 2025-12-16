<?php
/**
 * Define the internationalization functionality
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_i18n {

    /**
     * Load the plugin text domain for translation.
     *
     * @since    1.0.0
     */
    public function load_plugin_textdomain() {
        load_plugin_textdomain(
            'lumaleasing',
            false,
            dirname(LUMALEASING_PLUGIN_BASENAME) . '/languages/'
        );
    }
}

