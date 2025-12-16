# LumaLeasing WordPress Plugin - Developer Guide

**Technical documentation for developers customizing or extending the plugin**

---

## 🏗️ Architecture Overview

### Plugin Structure

```
lumaleasing-wordpress/
├── lumaleasing.php              # Main plugin file, handles activation
├── uninstall.php                # Cleanup on uninstall
├── includes/
│   ├── class-lumaleasing.php    # Core plugin class
│   ├── class-loader.php         # Hooks loader
│   ├── class-i18n.php           # Internationalization
│   ├── class-activator.php      # Activation logic
│   ├── class-deactivator.php    # Deactivation logic
│   ├── class-public.php         # Frontend widget loader
│   ├── class-shortcode.php      # [lumaleasing] shortcode
│   ├── class-widget.php         # WordPress widget
│   └── class-api-validator.php  # API connection tester
├── admin/
│   ├── class-admin.php          # Admin functionality
│   ├── views/
│   │   └── admin-page.php       # Settings page template
│   ├── css/
│   │   └── admin-styles.css     # Admin styles
│   └── js/
│       └── admin-scripts.js     # Admin JavaScript
└── languages/
    └── lumaleasing.pot          # Translation template
```

### Data Flow

```
WordPress Frontend
      ↓
Loads: lumaleasing.js (from P11 Platform)
      ↓
Widget initializes with API key
      ↓
User sends message
      ↓
POST to: /api/lumaleasing/chat
      ↓
P11 Platform (Next.js API)
      ↓
Validates API key against Supabase
      ↓
Queries knowledge base (vector search)
      ↓
Calls OpenAI GPT-4o-mini
      ↓
Saves to Supabase (messages, sessions, leads)
      ↓
Returns response to widget
      ↓
Widget displays AI response
```

---

## 🔌 Hooks & Filters

### Filters

#### `lumaleasing_api_url`
Modify the API URL dynamically.

```php
add_filter('lumaleasing_api_url', function($url) {
    // Use different URL for staging
    if (wp_get_environment_type() === 'staging') {
        return 'https://staging.p11platform.com';
    }
    return $url;
});
```

#### `lumaleasing_load_widget`
Control whether widget loads on specific pages.

```php
add_filter('lumaleasing_load_widget', function($load, $post_id) {
    // Don't load on checkout or cart pages
    if (is_checkout() || is_cart()) {
        return false;
    }
    
    // Only load on specific pages
    if (is_page(['contact', 'floor-plans', 'amenities'])) {
        return true;
    }
    
    return $load;
}, 10, 2);
```

#### `lumaleasing_widget_position`
Override widget position per page.

```php
add_filter('lumaleasing_widget_position', function($position, $post_id) {
    // Use bottom-left on specific pages
    if (is_page('floor-plans')) {
        return 'bottom-left';
    }
    return $position;
}, 10, 2);
```

#### `lumaleasing_shortcode_output`
Modify shortcode output.

```php
add_filter('lumaleasing_shortcode_output', function($output, $atts) {
    // Add custom HTML wrapper
    return '<div class="my-custom-wrapper">' . $output . '</div>';
}, 10, 2);
```

### Actions

#### `lumaleasing_before_widget_load`
Fires before widget script is enqueued.

```php
add_action('lumaleasing_before_widget_load', function() {
    // Track widget load in analytics
    if (function_exists('ga')) {
        ga('send', 'event', 'LumaLeasing', 'Widget Load');
    }
});
```

#### `lumaleasing_after_widget_load`
Fires after widget script is enqueued.

```php
add_action('lumaleasing_after_widget_load', function() {
    // Add custom initialization code
    wp_add_inline_script('lumaleasing-widget', 
        "console.log('LumaLeasing widget loaded');"
    );
});
```

#### `lumaleasing_settings_saved`
Fires when settings are saved (future implementation).

```php
add_action('lumaleasing_settings_saved', function($settings) {
    // Clear related caches
    wp_cache_delete('site_header', 'fragments');
});
```

---

## 🔧 Programmatic Configuration

### Set API Key via Code

```php
// In wp-config.php or functions.php
define('LUMALEASING_API_KEY', 'your-api-key-here');
define('LUMALEASING_API_URL', 'https://p11platform.vercel.app');

// In plugin, check for constant first
$api_key = defined('LUMALEASING_API_KEY') 
    ? LUMALEASING_API_KEY 
    : get_option('lumaleasing_api_key');
```

### Disable Widget Programmatically

```php
// Completely disable widget
add_filter('lumaleasing_load_widget', '__return_false');

// Disable on specific post types
add_filter('lumaleasing_load_widget', function($load) {
    return !is_singular('product'); // Don't load on WooCommerce products
});
```

---

## 🎨 Styling & CSS

### Custom CSS for Widget Button

```css
/* Target the widget button - add to your theme's custom CSS */
.lumaleasing-widget .ll-button {
    /* Custom styles */
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .lumaleasing-widget {
        bottom: 10px !important;
        right: 10px !important;
    }
}
```

### Custom Sidebar Widget Styles

```css
/* Style the sidebar widget */
.lumaleasing-sidebar-widget {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
}

.lumaleasing-sidebar-widget button {
    /* Custom button styles */
}
```

---

## 🔐 Security Considerations

### API Key Security

**The API key is safe to expose** because:
- It only grants access to one property's data
- It cannot access other properties
- It cannot delete data
- It cannot modify system settings
- It's rate-limited on the API side

However, best practices:
- Store in database (default behavior)
- Use HTTPS for all requests
- Regularly rotate keys if compromised

### Data Storage

**WordPress stores:**
- API key (hashed in options table)
- API URL
- Widget position preference
- Enable/disable state

**WordPress does NOT store:**
- Conversation data
- Lead information
- Analytics
- Session data

All sensitive data resides in P11 Platform (Supabase).

---

## 🧩 Integration Examples

### WooCommerce Integration

```php
// Open widget on add to cart
add_action('woocommerce_add_to_cart', function() {
    ?>
    <script>
    if (typeof lumaleasing !== 'undefined') {
        lumaleasing('open');
    }
    </script>
    <?php
});
```

### Contact Form 7 Integration

```php
// Open widget after form submission
add_action('wpcf7_mail_sent', function() {
    ?>
    <script>
    if (typeof lumaleasing !== 'undefined') {
        lumaleasing('open');
    }
    </script>
    <?php
});
```

### Elementor Integration

```php
// Add custom widget control in Elementor
add_action('elementor/widgets/register', function($widgets_manager) {
    // Register custom Elementor widget here
});
```

---

## 🌐 Multi-Site Support

### WordPress Multisite

The plugin works on WordPress multisite networks:

**Network Activation:**
- Each site needs its own API key
- Configure per-site in each site's admin

**Site-Specific Configuration:**
```php
// functions.php in child theme
add_filter('lumaleasing_api_key', function($key) {
    $site_id = get_current_blog_id();
    $keys = [
        1 => 'key-for-site-1',
        2 => 'key-for-site-2',
    ];
    return $keys[$site_id] ?? $key;
});
```

---

## 📊 Analytics Integration

### Google Analytics

```php
add_action('lumaleasing_after_widget_load', function() {
    ?>
    <script>
    // Track widget impressions
    if (typeof gtag !== 'undefined') {
        gtag('event', 'widget_loaded', {
            'event_category': 'LumaLeasing',
            'event_label': 'Widget Impression'
        });
    }
    </script>
    <?php
});
```

### Facebook Pixel

```php
add_action('lumaleasing_after_widget_load', function() {
    ?>
    <script>
    if (typeof fbq !== 'undefined') {
        fbq('trackCustom', 'LumaLeasingWidgetLoaded');
    }
    </script>
    <?php
});
```

---

## 🧪 Testing

### Local Testing Setup

1. **Install Local WordPress:**
   ```bash
   # Using Local by Flywheel or similar
   # Or Docker:
   docker run -d -p 8080:80 wordpress:latest
   ```

2. **Install Plugin:**
   ```bash
   wp plugin install /path/to/plugin.zip --activate
   ```

3. **Configure:**
   ```bash
   wp option update lumaleasing_api_key "test-key-123"
   wp option update lumaleasing_api_url "http://localhost:3000"
   ```

### Unit Testing

```bash
# Install PHPUnit
composer require --dev phpunit/phpunit

# Run tests (if test suite is added)
phpunit
```

### Browser Testing

Test in:
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Android)

---

## 🔨 Extending the Plugin

### Add Custom Settings

```php
// In your theme's functions.php
add_action('admin_init', function() {
    register_setting(
        'lumaleasing_options',
        'lumaleasing_custom_option',
        ['sanitize_callback' => 'sanitize_text_field']
    );
});
```

### Create Child Plugin

```php
/**
 * Plugin Name: LumaLeasing Extended
 * Description: Custom extensions for LumaLeasing
 * Depends: LumaLeasing AI Assistant
 */

// Add your custom functionality
add_filter('lumaleasing_load_widget', function($load) {
    // Your logic
    return $load;
});
```

---

## 🐛 Debugging

### Enable WordPress Debug Mode

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### Check Plugin Logs

```bash
# View WordPress error log
tail -f wp-content/debug.log | grep -i lumaleasing
```

### JavaScript Console

```javascript
// Check if widget loaded
console.log(window.lumaleasing);

// Check API base
console.log(window.LUMALEASING_API_BASE);
```

### AJAX Debugging

```php
// In admin-scripts.js, enable verbose logging
$.ajax({
    // ... config
    success: function(response) {
        console.log('API Response:', response);
    }
});
```

---

## 📦 Building for Distribution

### Create Release Package

```bash
# Clean development files
rm -rf .git .gitignore node_modules tests

# Create zip
zip -r lumaleasing-wordpress-v1.0.0.zip lumaleasing-wordpress/ \
    -x "*.DS_Store" -x "__MACOSX" -x "*.git*"

# Verify zip contents
unzip -l lumaleasing-wordpress-v1.0.0.zip
```

### Version Bump Checklist

When releasing new version:

1. Update version in:
   - [ ] `lumaleasing.php` (header comment)
   - [ ] `lumaleasing.php` (LUMALEASING_VERSION constant)
   - [ ] `readme.txt` (Stable tag)
   - [ ] `README.md` (badge)
   
2. Update changelog:
   - [ ] `readme.txt` (== Changelog ==)
   - [ ] `README.md` (if applicable)
   
3. Test thoroughly:
   - [ ] Fresh install
   - [ ] Upgrade from previous version
   - [ ] All features work
   
4. Tag release:
   ```bash
   git tag -a v1.0.0 -m "Release version 1.0.0"
   git push origin v1.0.0
   ```

---

## 🌍 Internationalization (i18n)

### Text Domain

All strings use text domain: `lumaleasing`

### Making Strings Translatable

```php
// Use WordPress i18n functions
__('Text to translate', 'lumaleasing');
_e('Text to translate and echo', 'lumaleasing');
esc_html__('Text to translate and escape', 'lumaleasing');
esc_attr__('Attribute text to translate', 'lumaleasing');

// With variables
sprintf(__('Hello %s', 'lumaleasing'), $name);
```

### Generate POT File

```bash
# Install i18n tools
composer require wp-cli/i18n-command

# Generate translation template
wp i18n make-pot . languages/lumaleasing.pot --domain=lumaleasing
```

### Adding Translations

1. Use Poedit or similar tool
2. Load `languages/lumaleasing.pot`
3. Translate strings
4. Save as `lumaleasing-{locale}.po` and `.mo`
5. Upload to `languages/` folder

---

## 🔗 API Integration Details

### Endpoints Used

**1. Config Endpoint**
```
GET /api/lumaleasing/config
Headers:
  X-API-Key: {api_key}

Response:
{
  "config": {
    "widgetName": "Luma",
    "primaryColor": "#6366f1",
    "welcomeMessage": "...",
    "toursEnabled": true,
    ...
  },
  "isOnline": true
}
```

**2. Chat Endpoint**
```
POST /api/lumaleasing/chat
Headers:
  X-API-Key: {api_key}
  X-Visitor-ID: {visitor_id}
  Content-Type: application/json

Body:
{
  "messages": [
    {"role": "user", "content": "Hello"}
  ],
  "sessionId": "...",
  "leadInfo": {...}
}

Response:
{
  "content": "AI response here",
  "sessionId": "...",
  "conversationId": "...",
  "shouldPromptLeadCapture": false
}
```

### CORS Headers

All API endpoints return CORS headers:
```
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, OPTIONS
Access-Control-Allow-Headers: Content-Type, X-API-Key, X-Visitor-ID
```

This allows cross-origin requests from WordPress sites.

---

## 🛠️ Advanced Customizations

### Custom Widget Initialization

```php
add_action('wp_footer', function() {
    $api_key = get_option('lumaleasing_api_key');
    if (empty($api_key)) return;
    ?>
    <script>
    // Wait for widget to load
    if (typeof lumaleasing !== 'undefined') {
        // Custom initialization
        lumaleasing('init', '<?php echo esc_js($api_key); ?>', {
            position: 'bottom-right',
            // Add custom properties if needed
        });
    }
    </script>
    <?php
}, 100);
```

### Pre-fill Lead Information

If you have logged-in users, pre-fill their info:

```php
add_action('wp_footer', function() {
    if (!is_user_logged_in()) return;
    
    $user = wp_get_current_user();
    ?>
    <script>
    // This would require widget API extension
    // Currently not supported, but structure for future
    window.lumaleasingUserData = {
        firstName: '<?php echo esc_js($user->first_name); ?>',
        lastName: '<?php echo esc_js($user->last_name); ?>',
        email: '<?php echo esc_js($user->user_email); ?>'
    };
    </script>
    <?php
});
```

### Custom CSS Injection

```php
add_action('wp_head', function() {
    ?>
    <style>
    /* Override widget styles */
    .lumaleasing-widget .ll-button {
        background: <?php echo get_theme_mod('primary_color', '#6366f1'); ?> !important;
    }
    </style>
    <?php
});
```

---

## 🧩 Third-Party Integration Examples

### Zapier Webhook

```php
// Trigger Zapier when widget loads
add_action('lumaleasing_after_widget_load', function() {
    $webhook_url = 'https://hooks.zapier.com/hooks/catch/xxx/yyy/';
    
    wp_remote_post($webhook_url, [
        'body' => json_encode([
            'event' => 'widget_loaded',
            'site' => get_site_url(),
            'timestamp' => current_time('mysql')
        ]),
        'headers' => ['Content-Type' => 'application/json']
    ]);
});
```

### Google Tag Manager

```php
add_action('wp_footer', function() {
    ?>
    <script>
    // Push widget load event to dataLayer
    if (typeof dataLayer !== 'undefined') {
        dataLayer.push({
            'event': 'lumaleasing_loaded',
            'eventCategory': 'Engagement',
            'eventAction': 'Widget Load'
        });
    }
    </script>
    <?php
}, 999);
```

---

## 📱 Mobile Optimization

### Detect Mobile and Adjust Position

```php
add_filter('lumaleasing_widget_position', function($position) {
    if (wp_is_mobile()) {
        // Always use bottom-right on mobile for better UX
        return 'bottom-right';
    }
    return $position;
});
```

### Disable on Mobile (if needed)

```php
add_filter('lumaleasing_load_widget', function($load) {
    // Don't load on mobile to save bandwidth
    if (wp_is_mobile()) {
        return false;
    }
    return $load;
});
```

---

## 🔍 Code Examples

### Check if Plugin is Active

```php
if (function_exists('run_lumaleasing')) {
    // Plugin is active
}

// Or
if (class_exists('LumaLeasing')) {
    // Plugin is active
}
```

### Get Plugin Version

```php
if (defined('LUMALEASING_VERSION')) {
    echo LUMALEASING_VERSION;
}
```

### Programmatically Update Settings

```php
// Update API key
update_option('lumaleasing_api_key', 'new-key-here');

// Update position
update_option('lumaleasing_position', 'bottom-left');

// Enable/disable widget
update_option('lumaleasing_enabled', true);
```

---

## 🚨 Common Issues & Solutions

### Widget Not Loading

**Debug steps:**
```php
// Add debug function
function lumaleasing_debug() {
    if (!current_user_can('manage_options')) return;
    
    echo '<pre>Debug Info:';
    echo 'API Key: ' . (get_option('lumaleasing_api_key') ? 'Set' : 'Not Set') . "\n";
    echo 'API URL: ' . get_option('lumaleasing_api_url') . "\n";
    echo 'Enabled: ' . (get_option('lumaleasing_enabled') ? 'Yes' : 'No') . "\n";
    echo 'Version: ' . LUMALEASING_VERSION . "\n";
    echo '</pre>';
}
add_action('wp_footer', 'lumaleasing_debug');
```

### JavaScript Conflicts

```php
// Load widget in no-conflict mode
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script('lumaleasing-widget', '...', [], '1.0.0', true);
    wp_script_add_data('lumaleasing-widget', 'defer', true);
}, 999);
```

---

## 📚 Resources

- **P11 Platform API Docs:** https://p11creative.com/api-docs
- **WordPress Plugin Handbook:** https://developer.wordpress.org/plugins/
- **WordPress Coding Standards:** https://developer.wordpress.org/coding-standards/
- **WordPress i18n:** https://developer.wordpress.org/apis/internationalization/

---

## 🤝 Contributing

### Reporting Bugs

1. Check existing issues: https://github.com/p11creative/lumaleasing-wordpress/issues
2. Create new issue with:
   - WordPress version
   - PHP version
   - Theme name
   - Steps to reproduce
   - Expected vs actual behavior
   - Screenshots or error logs

### Submitting Pull Requests

1. Fork the repository
2. Create feature branch: `git checkout -b feature/my-feature`
3. Make changes following WordPress coding standards
4. Test thoroughly
5. Submit pull request with description

---

## 📞 Support

**Technical Support:**
- Email: dev-support@p11creative.com
- GitHub: https://github.com/p11creative/lumaleasing-wordpress

**General Support:**
- Email: support@p11creative.com
- Dashboard: https://p11platform.vercel.app/support

---

**Last Updated:** December 2025  
**Plugin Version:** 1.0.0  
**Maintained by:** P11 Creative Development Team




