<?php
/**
 * Shortcode functionality
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing_Shortcode {

    /**
     * Render the [lumaleasing] shortcode
     *
     * Usage:
     * [lumaleasing]
     * [lumaleasing position="bottom-left"]
     *
     * @since    1.0.0
     * @param    array    $atts    Shortcode attributes
     * @return   string            HTML output
     */
    public function render($atts) {
        // Parse attributes
        $atts = shortcode_atts(
            array(
                'position' => get_option('lumaleasing_position', 'bottom-right'),
            ),
            $atts,
            'lumaleasing'
        );

        // Widget loads globally via enqueue_scripts
        // This shortcode just confirms activation
        $message = sprintf(
            '<!-- LumaLeasing Widget Active (Position: %s, Version: %s) -->',
            esc_attr($atts['position']),
            LUMALEASING_VERSION
        );

        return apply_filters('lumaleasing_shortcode_output', $message, $atts);
    }
}




