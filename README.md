# LumaLeasing AI Assistant - WordPress Plugin

**24/7 AI-powered chatbot for apartment leasing with intelligent knowledge base**

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.8+-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4+-purple.svg)
![License](https://img.shields.io/badge/license-GPL--3.0-green.svg)

---

## 🚀 Overview

LumaLeasing is an AI-powered chatbot that provides instant, accurate responses to prospect questions 24/7 using your property's knowledge base. It captures leads, books tours, and integrates seamlessly into your WordPress website.

### Key Features

- 🤖 **AI-Powered Responses** - RAG (Retrieval Augmented Generation) ensures accurate answers from your documents
- 💬 **Lead Capture** - Automatically collects prospect contact information
- 📅 **Tour Booking** - Prospects can schedule property tours directly in the chat
- ⏰ **Business Hours Aware** - Shows online/offline status based on your office hours
- 🎨 **Fully Customizable** - Colors, branding, messages, and positioning
- 📱 **Mobile Responsive** - Beautiful chat experience on all devices
- 🔒 **Secure** - API key authentication with property-level data isolation

---

## 📋 Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- Active LumaLeasing account with P11 Platform
- HTTPS enabled (recommended)

---

## 📦 Installation

### Method 1: Upload via WordPress Admin (Recommended)

1. Download `lumaleasing-wordpress.zip`
2. Go to **Plugins → Add New** in your WordPress admin
3. Click **Upload Plugin**
4. Choose the downloaded .zip file
5. Click **Install Now**
6. Click **Activate Plugin**

### Method 2: Manual Installation

1. Download and extract `lumaleasing-wordpress.zip`
2. Upload the `lumaleasing-wordpress` folder to `/wp-content/plugins/`
3. Go to **Plugins** in WordPress admin
4. Activate **LumaLeasing AI Assistant**

### Method 3: WP-CLI

```bash
wp plugin install lumaleasing-wordpress.zip --activate
```

---

## ⚙️ Configuration

### Step 1: Get Your API Key

1. Log in to your [P11 Platform Dashboard](https://p11platform.vercel.app)
2. Navigate to **Settings → LumaLeasing**
3. Copy your API key

### Step 2: Configure the Plugin

1. In WordPress admin, go to **Settings → LumaLeasing**
2. Enter your **API URL** (usually `https://p11platform.vercel.app`)
3. Enter your **API Key**
4. Click **Test Connection** to verify
5. Choose **Widget Position** (bottom-right or bottom-left)
6. Click **Save Settings**

### Step 3: Verify Installation

1. Visit your website's homepage
2. Look for the chat button in the bottom corner
3. Click to open and test the chat

---

## 💡 Usage

### Automatic Loading

The widget loads automatically on all pages once configured. No additional setup required!

### Shortcode

Use the shortcode to explicitly activate the widget on specific pages:

```
[lumaleasing]
```

With custom position:

```
[lumaleasing position="bottom-left"]
```

### WordPress Widget

Add the "LumaLeasing AI Chat" widget to your sidebar:

1. Go to **Appearance → Widgets**
2. Drag **LumaLeasing AI Chat** to your sidebar
3. Configure title, description, and button text
4. Save

---

## 🎨 Customization

### Widget Appearance

Customize colors, branding, and messages in your P11 Platform Dashboard:

1. Go to **Settings → LumaLeasing** in P11 Dashboard
2. Modify:
   - Widget name
   - Primary/secondary colors
   - Welcome message
   - Logo
   - Business hours
   - Lead capture settings

Changes sync automatically to your WordPress site.

### Advanced Customization (Developers)

#### Filters

**Modify API URL:**
```php
add_filter('lumaleasing_api_url', function($url) {
    return 'https://custom-domain.com';
});
```

**Control widget loading per page:**
```php
add_filter('lumaleasing_load_widget', function($load, $post_id) {
    // Don't load on checkout page
    if (is_page('checkout')) {
        return false;
    }
    return $load;
}, 10, 2);
```

#### Actions

**Before widget loads:**
```php
add_action('lumaleasing_before_widget_load', function() {
    // Your code here
});
```

**After widget loads:**
```php
add_action('lumaleasing_after_widget_load', function() {
    // Track in analytics
    ga('send', 'event', 'LumaLeasing', 'Widget Loaded');
});
```

See [DEVELOPER.md](docs/DEVELOPER.md) for complete API reference.

---

## 🔧 Troubleshooting

### Widget Not Appearing

**Check:**
- ✅ Plugin is activated
- ✅ API key is entered and saved
- ✅ "Enable Widget" toggle is ON
- ✅ "Test Connection" shows success
- ✅ You're viewing frontend (not admin)
- ✅ No JavaScript errors in browser console

**Solution:** Clear cache (site cache, browser cache, CDN cache)

### "Invalid API Key" Error

**Check:**
- ✅ API key copied correctly (no extra spaces)
- ✅ API key is active in P11 Dashboard
- ✅ API URL matches your P11 Platform instance

**Solution:** Regenerate API key in P11 Dashboard and update WordPress settings

### Widget Shows Error Message

**Check:**
- ✅ Your P11 Platform is accessible
- ✅ Property has knowledge base documents uploaded
- ✅ API URL uses HTTPS (not HTTP)

**Solution:** Contact P11 support at support@p11creative.com

### Widget Appears Twice

**Cause:** Both auto-load and shortcode/widget are active

**Solution:** Either remove shortcode/widget OR disable auto-load:
```php
add_filter('lumaleasing_load_widget', '__return_false');
// Then use [lumaleasing] shortcode where needed
```

For more issues, see [TROUBLESHOOTING.md](docs/TROUBLESHOOTING.md)

---

## 🔒 Security

### Data Privacy

- WordPress plugin **never** stores conversation data
- All conversations stored securely in Supabase (P11 Platform)
- API key is property-specific and rate-limited
- HTTPS required for production use
- No direct database connections from WordPress

### GDPR Compliance

- Prospect data stored in P11 Platform (data processor)
- Access data via P11 Dashboard
- Export/delete requests handled through P11 Platform
- See P11 Platform privacy policy for details

---

## 🆘 Support

### Documentation
- [Installation Guide](docs/INSTALLATION.md)
- [Developer Guide](docs/DEVELOPER.md)
- [Troubleshooting](docs/TROUBLESHOOTING.md)

### Get Help
- **Email:** support@p11creative.com
- **Dashboard:** https://p11platform.vercel.app/support
- **Documentation:** https://p11creative.com/docs/lumaleasing

### Report Bugs
- **GitHub Issues:** https://github.com/p11creative/lumaleasing-wordpress/issues

---

## 📈 What's Next?

After installation:

1. **Upload Knowledge Base** - Add property documents in P11 Dashboard
2. **Customize Branding** - Set colors, logo, messages
3. **Configure Business Hours** - Set availability schedule
4. **Test Conversations** - Have a few test chats
5. **Monitor Performance** - View analytics in P11 Dashboard

---

## 🔄 Updates

The WordPress plugin is a lightweight loader. Updates to the chatbot (features, UI, AI improvements) happen automatically on the P11 Platform side - no plugin updates needed!

**Plugin updates** are only needed for:
- WordPress compatibility changes
- New configuration options
- Admin UI improvements

---

## 📄 License

GPL-3.0+ - See [LICENSE](LICENSE) file for details.

---

## 👥 Credits

**Developed by:** [P11 Creative](https://p11creative.com)  
**Version:** 1.0.0  
**Last Updated:** December 2025

---

**Built with ❤️ for the multifamily real estate industry**




