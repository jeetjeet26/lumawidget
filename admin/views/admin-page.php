<?php
/**
 * Admin settings page view
 *
 * @package    LumaLeasing
 * @subpackage LumaLeasing/admin/views
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

$api_key = get_option('lumaleasing_api_key', '');
$api_url = get_option('lumaleasing_api_url', 'https://p11platform.vercel.app');
$position = get_option('lumaleasing_position', 'bottom-right');
$enabled = get_option('lumaleasing_enabled', true);

// Get cached config if available
$cached_config = get_transient('lumaleasing_config_cache');
$property_name = $cached_config && isset($cached_config['config']['propertyName']) 
    ? $cached_config['config']['propertyName'] 
    : '';
?>

<div class="wrap lumaleasing-admin">
    <h1>
        <?php echo esc_html(get_admin_page_title()); ?>
        <span class="lumaleasing-version">v<?php echo LUMALEASING_VERSION; ?></span>
    </h1>

    <div class="lumaleasing-admin-grid">
        <!-- Main Settings -->
        <div class="lumaleasing-card lumaleasing-card-main">
            <form method="post" action="options.php">
                <?php
                settings_fields('lumaleasing_options');
                do_settings_sections('lumaleasing_options');
                ?>

                <div class="lumaleasing-section">
                    <h2><?php _e('Configuration', 'lumaleasing'); ?></h2>
                    
                    <!-- Enable/Disable Toggle -->
                    <div class="lumaleasing-field">
                        <label class="lumaleasing-toggle">
                            <input 
                                type="checkbox" 
                                name="lumaleasing_enabled" 
                                value="1" 
                                <?php checked($enabled, true); ?>
                            >
                            <span class="lumaleasing-toggle-slider"></span>
                            <span class="lumaleasing-toggle-label">
                                <?php _e('Enable Widget', 'lumaleasing'); ?>
                            </span>
                        </label>
                        <p class="description">
                            <?php _e('Turn the widget on or off without removing your API key', 'lumaleasing'); ?>
                        </p>
                    </div>

                    <!-- API URL -->
                    <div class="lumaleasing-field">
                        <label for="lumaleasing_api_url">
                            <?php _e('API URL', 'lumaleasing'); ?>
                        </label>
                        <input 
                            type="url" 
                            id="lumaleasing_api_url" 
                            name="lumaleasing_api_url" 
                            value="<?php echo esc_attr($api_url); ?>"
                            class="regular-text"
                            required
                        >
                        <p class="description">
                            <?php _e('The URL of your P11 Platform instance (no trailing slash)', 'lumaleasing'); ?>
                        </p>
                    </div>

                    <!-- API Key -->
                    <div class="lumaleasing-field">
                        <label for="lumaleasing_api_key">
                            <?php _e('API Key', 'lumaleasing'); ?>
                            <span class="required">*</span>
                        </label>
                        <div class="lumaleasing-api-key-wrapper">
                            <input 
                                type="password" 
                                id="lumaleasing_api_key" 
                                name="lumaleasing_api_key" 
                                value="<?php echo esc_attr($api_key); ?>"
                                class="regular-text"
                                placeholder="<?php _e('Enter your API key', 'lumaleasing'); ?>"
                                required
                            >
                            <button 
                                type="button" 
                                class="button lumaleasing-toggle-key"
                                aria-label="<?php _e('Show/Hide API Key', 'lumaleasing'); ?>"
                            >
                                <span class="dashicons dashicons-visibility"></span>
                            </button>
                        </div>
                        <p class="description">
                            <?php _e('Get your API key from your P11 Platform dashboard at Settings → LumaLeasing', 'lumaleasing'); ?>
                        </p>
                    </div>

                    <!-- Connection Status -->
                    <div class="lumaleasing-field">
                        <div id="lumaleasing-status" class="lumaleasing-status lumaleasing-status-unknown">
                            <span class="lumaleasing-status-icon"></span>
                            <span class="lumaleasing-status-text">
                                <?php _e('Status: Not tested', 'lumaleasing'); ?>
                            </span>
                            <?php if (!empty($property_name)): ?>
                                <span class="lumaleasing-property-name">
                                    <?php echo esc_html($property_name); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <button 
                            type="button" 
                            id="lumaleasing-test-connection" 
                            class="button button-secondary"
                        >
                            <?php _e('Test Connection', 'lumaleasing'); ?>
                        </button>
                    </div>

                    <!-- Widget Position -->
                    <div class="lumaleasing-field">
                        <label for="lumaleasing_position">
                            <?php _e('Widget Position', 'lumaleasing'); ?>
                        </label>
                        <select id="lumaleasing_position" name="lumaleasing_position">
                            <option value="bottom-right" <?php selected($position, 'bottom-right'); ?>>
                                <?php _e('Bottom Right', 'lumaleasing'); ?>
                            </option>
                            <option value="bottom-left" <?php selected($position, 'bottom-left'); ?>>
                                <?php _e('Bottom Left', 'lumaleasing'); ?>
                            </option>
                        </select>
                        <p class="description">
                            <?php _e('Where the chat button appears on your website', 'lumaleasing'); ?>
                        </p>
                    </div>
                </div>

                <?php submit_button(__('Save Settings', 'lumaleasing'), 'primary', 'submit', true); ?>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="lumaleasing-sidebar">
            <!-- Usage Instructions -->
            <div class="lumaleasing-card">
                <h3><?php _e('Usage Instructions', 'lumaleasing'); ?></h3>
                <p><?php _e('The widget loads automatically on all pages once configured.', 'lumaleasing'); ?></p>
                
                <h4><?php _e('Shortcode', 'lumaleasing'); ?></h4>
                <p><?php _e('You can also use the shortcode:', 'lumaleasing'); ?></p>
                <code class="lumaleasing-code">[lumaleasing]</code>
                
                <h4><?php _e('Widget Area', 'lumaleasing'); ?></h4>
                <p><?php _e('Add the "LumaLeasing AI Chat" widget to your sidebar from Appearance → Widgets.', 'lumaleasing'); ?></p>
            </div>

            <!-- Embed Code -->
            <?php if (!empty($api_key)): ?>
            <div class="lumaleasing-card">
                <h3><?php _e('Embed Code', 'lumaleasing'); ?></h3>
                <p class="description">
                    <?php _e('For non-WordPress pages or external sites:', 'lumaleasing'); ?>
                </p>
                <div class="lumaleasing-code-block">
                    <button 
                        type="button" 
                        class="lumaleasing-copy-button" 
                        data-clipboard-target="#lumaleasing-embed-code"
                        title="<?php _e('Copy to clipboard', 'lumaleasing'); ?>"
                    >
                        <span class="dashicons dashicons-clipboard"></span>
                    </button>
                    <pre id="lumaleasing-embed-code">&lt;script&gt;
  (function(w,d,s,o,f,js,fjs){
    w['LumaLeasing']=o;w[o]=w[o]||function(){(w[o].q=w[o].q||[]).push(arguments)};
    js=d.createElement(s);fjs=d.getElementsByTagName(s)[0];
    js.id=o;js.src=f;js.async=1;fjs.parentNode.insertBefore(js,fjs);
  }(window,document,'script','lumaleasing','<?php echo esc_js($api_url); ?>/lumaleasing.js'));
  lumaleasing('init', '<?php echo esc_js($api_key); ?>');
&lt;/script&gt;</pre>
                </div>
            </div>
            <?php endif; ?>

            <!-- Demo & Support -->
            <div class="lumaleasing-card">
                <h3><?php _e('Resources', 'lumaleasing'); ?></h3>
                <ul class="lumaleasing-resources">
                    <li>
                        <a href="<?php echo esc_url($api_url . '/lumaleasing/demo?apiKey=' . urlencode($api_key)); ?>" target="_blank" rel="noopener noreferrer">
                            <span class="dashicons dashicons-external"></span>
                            <?php _e('Open Demo Page', 'lumaleasing'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="https://p11creative.com/docs/lumaleasing" target="_blank" rel="noopener noreferrer">
                            <span class="dashicons dashicons-book"></span>
                            <?php _e('Documentation', 'lumaleasing'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="https://p11creative.com/support" target="_blank" rel="noopener noreferrer">
                            <span class="dashicons dashicons-sos"></span>
                            <?php _e('Get Support', 'lumaleasing'); ?>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url($api_url . '/dashboard/lumaleasing'); ?>" target="_blank" rel="noopener noreferrer">
                            <span class="dashicons dashicons-admin-settings"></span>
                            <?php _e('Manage in P11 Dashboard', 'lumaleasing'); ?>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- About -->
            <div class="lumaleasing-card lumaleasing-card-about">
                <h3><?php _e('About LumaLeasing', 'lumaleasing'); ?></h3>
                <p>
                    <?php _e('LumaLeasing is an AI-powered chatbot that provides instant, 24/7 responses to prospect questions using your property\'s knowledge base.', 'lumaleasing'); ?>
                </p>
                <p>
                    <strong><?php _e('Features:', 'lumaleasing'); ?></strong>
                </p>
                <ul>
                    <li><?php _e('RAG-powered responses from your documents', 'lumaleasing'); ?></li>
                    <li><?php _e('Automatic lead capture', 'lumaleasing'); ?></li>
                    <li><?php _e('Tour booking integration', 'lumaleasing'); ?></li>
                    <li><?php _e('Business hours awareness', 'lumaleasing'); ?></li>
                    <li><?php _e('Mobile responsive', 'lumaleasing'); ?></li>
                </ul>
                <p class="lumaleasing-branding">
                    <?php _e('Powered by P11 Creative', 'lumaleasing'); ?>
                </p>
            </div>
        </div>
    </div>
</div>




