# LumaLeasing WordPress Plugin - Troubleshooting Guide

**Solutions to common issues and error messages**

---

## 🔍 Quick Diagnostic Checklist

Before diving into specific issues, verify these basics:

- [ ] WordPress version is 5.8 or higher
- [ ] PHP version is 7.4 or higher
- [ ] Plugin is activated (Plugins → Installed Plugins)
- [ ] API key is entered and saved
- [ ] "Enable Widget" toggle is ON
- [ ] "Test Connection" shows success
- [ ] Your website uses HTTPS
- [ ] No JavaScript errors in browser console (F12 → Console)

---

## ❌ Common Issues & Solutions

### Issue 1: Widget Not Appearing

**Symptoms:**
- Chat button doesn't show on website
- No errors visible

**Possible Causes & Solutions:**

#### A. Plugin Not Configured
**Check:** Settings → LumaLeasing shows "Status: Not tested"

**Solution:**
1. Enter your API key
2. Click "Test Connection"
3. Ensure success message appears
4. Save settings

#### B. Widget Disabled
**Check:** "Enable Widget" toggle is OFF

**Solution:**
1. Turn toggle ON
2. Save settings
3. Refresh website

#### C. Cache Issue
**Check:** Using caching plugin or CDN

**Solution:**
1. Clear WordPress cache
2. Clear browser cache (Ctrl+F5 or Cmd+Shift+R)
3. Clear CDN cache (Cloudflare, etc.)
4. Visit website in incognito/private mode

#### D. JavaScript Error
**Check:** Browser console (F12 → Console tab)

**Solution:**
- Look for red error messages
- If you see errors related to "lumaleasing", screenshot and contact support
- Try disabling other plugins one by one to find conflict

#### E. Theme Conflict
**Check:** Switch to default WordPress theme temporarily

**Solution:**
1. Go to Appearance → Themes
2. Activate Twenty Twenty-Four
3. Check if widget appears
4. If yes, contact your theme developer

---

### Issue 2: "Invalid API Key" Error

**Symptoms:**
- Test Connection fails
- Error message: "Invalid or inactive API key"

**Solutions:**

#### A. API Key Copied Incorrectly
1. Go to P11 Dashboard → Settings → LumaLeasing
2. Click "Copy API Key" button (don't manually select)
3. Paste in WordPress (no extra spaces)
4. Save and test again

#### B. API Key Deactivated
1. Log in to P11 Dashboard
2. Go to Settings → LumaLeasing
3. Check if widget is marked as "Inactive"
4. Reactivate or regenerate API key
5. Update in WordPress

#### C. Wrong Property
1. Verify you're logged into correct property in P11 Dashboard
2. Each property has its own API key
3. Ensure API key matches the WordPress site's property

---

### Issue 3: "Connection Failed" Error

**Symptoms:**
- Test Connection times out or fails
- Error message varies

**Solutions:**

#### A. Incorrect API URL
**Check:** API URL field

**Common mistakes:**
- Has trailing slash: `https://p11platform.vercel.app/` ❌
- Missing HTTPS: `http://p11platform.vercel.app` ❌
- Typo in domain

**Correct format:**
```
https://p11platform.vercel.app
```
(No trailing slash, HTTPS, correct domain)

#### B. Firewall Blocking
**Check:** Your hosting firewall rules

**Solution:**
1. Contact hosting support
2. Ask to whitelist: `*.vercel.app` or your P11 Platform domain
3. Allow outbound HTTPS requests to P11 Platform

#### C. P11 Platform Down
**Check:** Visit P11 Platform directly in browser

**Solution:**
- If platform is down, contact P11 support
- Check status page: https://status.p11platform.com (if available)

---

### Issue 4: Widget Loads But Shows Error

**Symptoms:**
- Chat button appears
- Clicking shows error message
- Or chat opens but doesn't respond

**Solutions:**

#### A. No Knowledge Base
**Check:** P11 Dashboard → Community Overview → Knowledge Base

**Solution:**
1. Upload at least one document (PDF, DOCX, or TXT)
2. Wait 1-2 minutes for processing
3. Verify document appears in list
4. Test chat again

#### B. API Endpoint Issue
**Check:** Browser console for network errors

**Solution:**
1. Open browser DevTools (F12)
2. Go to Network tab
3. Send a chat message
4. Look for failed requests (red)
5. Check response for error details
6. Contact support with screenshot

---

### Issue 5: Widget Appears Twice

**Symptoms:**
- Two chat buttons on page
- Multiple widget instances

**Possible Causes:**

#### A. Shortcode + Auto-Load
**Solution:**
```php
// In functions.php, disable auto-load
add_filter('lumaleasing_load_widget', '__return_false');

// Then use [lumaleasing] shortcode only where needed
```

#### B. Widget + Auto-Load
**Solution:**
- Remove widget from sidebar/footer
- Keep auto-load enabled

#### C. Theme Includes Widget
**Solution:**
- Check if theme has built-in chat feature
- Disable theme's chat
- Or disable LumaLeasing auto-load

---

### Issue 6: Widget Styling Broken

**Symptoms:**
- Widget looks wrong
- Colors don't match
- Layout broken

**Solutions:**

#### A. Theme CSS Conflict
**Solution:** Add to theme's custom CSS:
```css
.lumaleasing-widget {
    all: initial;
    * {
        all: unset;
    }
}
```

#### B. Z-Index Issue (Widget Behind Elements)
**Solution:** Add to custom CSS:
```css
.lumaleasing-widget {
    z-index: 999999 !important;
}
```

#### C. Position Issue
**Solution:** Adjust position in settings or with custom CSS:
```css
.lumaleasing-widget {
    bottom: 20px !important;
    right: 20px !important;
}
```

---

### Issue 7: Widget Not Responding

**Symptoms:**
- Messages sent but no AI response
- Infinite "typing" indicator

**Solutions:**

#### A. OpenAI API Issue
**Check:** P11 Platform logs

**Solution:**
- This is a server-side issue
- Contact P11 support
- Check P11 Platform status

#### B. Rate Limiting
**Check:** Sending too many messages quickly

**Solution:**
- Wait 30 seconds
- Try again
- Rate limits protect the system

---

### Issue 8: Mobile Display Issues

**Symptoms:**
- Widget too large on mobile
- Button off-screen
- Can't scroll chat

**Solutions:**

#### A. Viewport Configuration
Add to theme:
```html
<meta name="viewport" content="width=device-width, initial-scale=1">
```

#### B. Mobile-Specific CSS
```css
@media (max-width: 768px) {
    .lumaleasing-widget .ll-window {
        width: 100vw !important;
        height: 100vh !important;
        bottom: 0 !important;
        right: 0 !important;
        border-radius: 0 !important;
    }
}
```

---

### Issue 9: Tour Booking Not Working

**Symptoms:**
- Can't see tour times
- Booking button doesn't work

**Solutions:**

#### A. Tours Not Configured
**Check:** P11 Dashboard → Tours

**Solution:**
1. Create tour slots
2. Set available dates/times
3. Ensure slots are active
4. Try booking in chat again

#### B. Tours Disabled
**Check:** P11 Dashboard → Settings → LumaLeasing

**Solution:**
- Ensure "Tours Enabled" is checked
- Save configuration

---

### Issue 10: "API Endpoint Not Found" Error

**Symptoms:**
- Error 404 when testing connection
- Widget fails to load

**Solutions:**

#### A. Wrong API URL
**Correct URLs:**
- Production: `https://p11platform.vercel.app`
- Custom domain: Your P11 Platform URL

**Common mistakes:**
- Adding `/api` at the end ❌
- Using incorrect subdomain
- Typo in domain name

#### B. P11 Platform Not Deployed
**Check:** Visit API URL in browser

**Solution:**
- Ensure P11 Platform is deployed
- Contact P11 support for deployment status

---

## 🐛 Error Messages Reference

| Error Message | Cause | Solution |
|--------------|-------|----------|
| "API key required" | No API key in request | Enter API key in settings |
| "Invalid or inactive API key" | Wrong key or deactivated | Verify key in P11 Dashboard |
| "Widget is not active" | Config disabled | Enable in P11 Dashboard |
| "Failed to load widget configuration" | API endpoint unreachable | Check API URL, firewall |
| "Failed to fetch config" | Network error | Check internet, firewall |
| "Insufficient permissions" | User not admin | Must be WordPress admin |
| "Connection failed" | Can't reach API | Check API URL, hosting firewall |

---

## 🔧 Advanced Debugging

### Enable Debug Mode

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('SCRIPT_DEBUG', true);
```

### Check PHP Error Log

```bash
# Location varies by host
tail -f /var/log/php-errors.log
# Or
tail -f wp-content/debug.log
```

### Check JavaScript Console

```javascript
// In browser console (F12)

// Check if widget loaded
console.log(window.lumaleasing);
// Should show: function()...

// Check API base
console.log(window.LUMALEASING_API_BASE);
// Should show: "https://p11platform.vercel.app"

// Check for errors
// Look for red messages in console
```

### Network Tab Inspection

1. Open DevTools (F12)
2. Go to Network tab
3. Filter by "lumaleasing"
4. Send a chat message
5. Check API call:
   - Status should be 200
   - Response should have "content" field
   - If 401/403: API key issue
   - If 500: Server error (contact support)

### Test API Directly

```bash
# Test config endpoint
curl -H "X-API-Key: YOUR_API_KEY" \
     https://p11platform.vercel.app/api/lumaleasing/config

# Should return JSON with config
```

---

## 🌐 Hosting-Specific Issues

### Cloudflare

**Issue:** API requests blocked

**Solution:**
1. Add firewall rule to allow API domain
2. Whitelist: `*.vercel.app`
3. Or disable "Browser Integrity Check"

### WP Engine

**Issue:** Outbound connections blocked

**Solution:**
- Contact WP Engine support
- Request whitelist for P11 Platform API
- Provide domain: `p11platform.vercel.app`

### SiteGround

**Issue:** Security plugin blocks widget

**Solution:**
1. Go to SiteGround Security → JavaScript
2. Whitelist `lumaleasing.js`
3. Clear cache

### Kinsta

**Issue:** APM blocks external scripts

**Solution:**
- Add exception in Kinsta APM settings
- Whitelist P11 Platform domain

---

## 📧 Contacting Support

### Information to Include

When contacting support@p11creative.com, include:

**System Information:**
```
WordPress Version: 6.4
PHP Version: 8.1
Plugin Version: 1.0.0
Theme: Astra (or your theme)
Active Plugins: 12 (list major ones)
Hosting: SiteGround (or your host)
```

**Configuration:**
- API URL used (sanitize API key)
- Widget position setting
- Enable/disable state

**Error Details:**
- Exact error message
- Screenshot of error
- Browser console errors (F12 → Console)
- Network tab screenshot showing failed request

**Steps Already Tried:**
- List what you've attempted
- Results of each attempt

### Debug Information Export

```php
// Add to functions.php temporarily
function lumaleasing_export_debug() {
    if (!current_user_can('manage_options')) return;
    
    $debug = [
        'wordpress_version' => get_bloginfo('version'),
        'php_version' => PHP_VERSION,
        'plugin_version' => LUMALEASING_VERSION,
        'theme' => wp_get_theme()->get('Name'),
        'api_key_set' => !empty(get_option('lumaleasing_api_key')),
        'api_url' => get_option('lumaleasing_api_url'),
        'position' => get_option('lumaleasing_position'),
        'enabled' => get_option('lumaleasing_enabled'),
        'active_plugins' => get_option('active_plugins'),
    ];
    
    echo '<pre>' . json_encode($debug, JSON_PRETTY_PRINT) . '</pre>';
}
add_action('wp_footer', 'lumaleasing_export_debug');
```

Copy and send output to support.

---

## 🛟 Emergency Fixes

### Disable Plugin Without Admin Access

**Via FTP:**
1. Connect via FTP
2. Navigate to `/wp-content/plugins/`
3. Rename `lumaleasing-wordpress` to `lumaleasing-wordpress-disabled`
4. Plugin will deactivate

**Via Database:**
```sql
-- In phpMyAdmin or similar
UPDATE wp_options 
SET option_value = REPLACE(option_value, 'lumaleasing-wordpress/', '') 
WHERE option_name = 'active_plugins';
```

### Reset All Settings

**Via WP-CLI:**
```bash
wp option delete lumaleasing_api_key
wp option delete lumaleasing_api_url
wp option delete lumaleasing_position
wp option delete lumaleasing_enabled
```

**Via Database:**
```sql
DELETE FROM wp_options WHERE option_name LIKE 'lumaleasing_%';
```

---

## 📞 Still Need Help?

If issues persist after trying these solutions:

**Email Support:**
support@p11creative.com

**Include:**
- Link to your website
- WordPress admin access (if willing)
- Description of issue
- Debug information (see above)
- Screenshots or video of issue

**Response Time:** 24-48 hours (business days)

**Urgent Issues:**
- Call: (555) 123-4567 (business hours)
- Or mark email as "URGENT"

---

## 📚 Additional Resources

- [Installation Guide](INSTALLATION.md)
- [Developer Guide](DEVELOPER.md)
- [Main README](../README.md)
- [P11 Platform Documentation](https://p11creative.com/docs)

---

**Last Updated:** December 2025  
**Plugin Version:** 1.0.0




