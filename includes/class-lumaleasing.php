<?php
/**
 * The core plugin class
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/includes
 */

class LumaLeasing {

    /**
     * The loader that's responsible for maintaining and registering all hooks.
     *
     * @since    1.0.0
     * @access   protected
     * @var      LumaLeasing_Loader    $loader
     */
    protected $loader;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     */
    public function __construct() {
        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies() {
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-loader.php';
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-i18n.php';
        require_once LUMALEASING_PLUGIN_DIR . 'admin/class-admin.php';
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-public.php';
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-shortcode.php';
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-widget.php';
        require_once LUMALEASING_PLUGIN_DIR . 'includes/class-api-validator.php';

        $this->loader = new LumaLeasing_Loader();
        
        // Initialize API validator
        new LumaLeasing_API_Validator();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale() {
        $plugin_i18n = new LumaLeasing_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks() {
        $plugin_admin = new LumaLeasing_Admin();

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_plugin_admin_menu');
        $this->loader->add_action('admin_init', $plugin_admin, 'register_settings');
    }

    /**
     * Register all of the hooks related to the public-facing functionality.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks() {
        $plugin_public = new LumaLeasing_Public();

        $this->loader->add_action('wp_enqueue_scripts', $plugin_public, 'enqueue_scripts');
        
        // Register shortcode
        $shortcode = new LumaLeasing_Shortcode();
        add_shortcode('lumaleasing', array($shortcode, 'render'));
        
        // Register widget
        $this->loader->add_action('widgets_init', $this, 'register_widget');
    }

    /**
     * Register the widget
     *
     * @since    1.0.0
     */
    public function register_widget() {
        register_widget('LumaLeasing_Widget');
    }

    /**
     * Run the loader to execute all hooks.
     *
     * @since    1.0.0
     */
    public function run() {
        $this->loader->run();
    }
}

