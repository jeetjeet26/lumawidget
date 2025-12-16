# LumaLeasing WordPress Plugin - Distribution Guide

**How to package and distribute the plugin to clients and WordPress.org**

---

## 📦 Creating Distribution Package

### Step 1: Prepare for Release

**Update version numbers in:**
- [ ] `lumaleasing.php` (Plugin header + LUMALEASING_VERSION)
- [ ] `readme.txt` (Stable tag)
- [ ] `README.md` (Badge)
- [ ] `CHANGELOG.md` (New entry)
- [ ] `PACKAGE_INFO.md` (Version)

**Verify files:**
- [ ] All PHP files have proper headers
- [ ] All strings are translatable
- [ ] No hardcoded credentials
- [ ] No debug code or console.logs
- [ ] Comments are accurate

### Step 2: Create ZIP Archive

**Using Command Line (Mac/Linux):**
```bash
# Navigate to project root
cd /path/to/oneClick

# Create clean archive
zip -r lumaleasing-wordpress-v1.0.0.zip lumaleasing-wordpress/ \
  -x "*.git*" \
  -x "*.DS_Store" \
  -x "*__MACOSX*" \
  -x "*/node_modules/*" \
  -x "*/tests/*" \
  -x "*/.env*"

# Verify contents
unzip -l lumaleasing-wordpress-v1.0.0.zip | head -20
```

**Using Command Line (Windows PowerShell):**
```powershell
# Navigate to project root
cd C:\Users\...\oneClick

# Create archive
Compress-Archive -Path .\lumaleasing-wordpress\* -DestinationPath lumaleasing-wordpress-v1.0.0.zip

# Test extraction
Expand-Archive -Path lumaleasing-wordpress-v1.0.0.zip -DestinationPath test-extract
```

**Using GUI:**
1. Right-click `lumaleasing-wordpress` folder
2. Choose "Compress" or "Send to → Compressed folder"
3. Rename to `lumaleasing-wordpress-v1.0.0.zip`

### Step 3: Verify Package

**Test installation:**
1. Set up fresh WordPress locally
2. Upload the .zip file
3. Activate plugin
4. Configure with test API key
5. Verify all functionality works

**Checklist:**
- [ ] Plugin activates without errors
- [ ] Settings page loads correctly
- [ ] Test Connection works
- [ ] Widget loads on frontend
- [ ] Shortcode works
- [ ] Widget (sidebar) works
- [ ] No PHP warnings/errors
- [ ] No JavaScript console errors

---

## 🌐 Distribution Channels

### 1. Direct Client Distribution

**Create Client Package:**
```
LumaLeasing_WordPress_Package_v1.0.0/
├── lumaleasing-wordpress-v1.0.0.zip       # The plugin
├── Quick_Start_Guide.pdf                  # PDF version of QUICKSTART.md
├── Installation_Instructions.pdf          # PDF version of INSTALLATION.md
├── Getting_Your_API_Key.pdf               # Screenshot guide
└── Support_Contact.txt                    # Support information
```

**Delivery Methods:**
- Email attachment (< 10MB)
- Dropbox/Google Drive link
- Client portal download
- Direct from P11 Dashboard

**Email Template:**
```
Subject: Your LumaLeasing WordPress Plugin is Ready!

Hi [Client Name],

Great news! Your LumaLeasing AI chatbot is ready to install on your WordPress website.

WHAT'S INCLUDED:
• WordPress plugin (lumaleasing-wordpress-v1.0.0.zip)
• Quick Start Guide (5-minute setup)
• Complete installation instructions
• Your unique API key: [API_KEY_HERE]

INSTALLATION (5 MINUTES):
1. Upload plugin to WordPress (Plugins → Add New → Upload)
2. Activate plugin
3. Go to Settings → LumaLeasing
4. Enter API key: [API_KEY_HERE]
5. Click "Test Connection"
6. Save settings

Your AI chatbot will appear on your website immediately!

SUPPORT:
• Email: support@p11creative.com
• Dashboard: https://p11platform.vercel.app
• Phone: (555) 123-4567

Need help? Reply to this email or check the installation guide.

Best regards,
P11 Creative Team
```

---

### 2. GitHub Release

**Create GitHub Release:**

1. **Create Tag:**
```bash
git tag -a v1.0.0 -m "Release version 1.0.0"
git push origin v1.0.0
```

2. **Create Release on GitHub:**
   - Go to Releases → New Release
   - Choose tag: v1.0.0
   - Title: "LumaLeasing WordPress Plugin v1.0.0"
   - Description: (Copy from CHANGELOG.md)
   - Attach: `lumaleasing-wordpress-v1.0.0.zip`
   - Mark as latest release
   - Publish

3. **Update README:**
   - Add download badge
   - Link to releases page

---

### 3. WordPress.org Submission (Future)

**Preparation:**

1. **Create WordPress.org Account:**
   - Sign up at https://wordpress.org
   - Verify email

2. **Prepare Assets:**
   - Banner: 1544×500px and 772×250px
   - Icon: 256×256px and 128×128px
   - Screenshots: 1200×900px (at least 3)

3. **Submit Plugin:**
   - Go to https://wordpress.org/plugins/developers/add/
   - Upload .zip file
   - Fill out submission form
   - Wait for review (2-4 weeks typical)

4. **After Approval:**
   - Set up SVN repository
   - Commit plugin files
   - Add assets to /assets/ directory
   - Tag releases via SVN

**SVN Commands:**
```bash
# Checkout SVN repo
svn co https://plugins.svn.wordpress.org/lumaleasing lumaleasing-svn

# Add plugin files to trunk
cp -r lumaleasing-wordpress/* lumaleasing-svn/trunk/

# Add assets
cp assets/*.png lumaleasing-svn/assets/

# Commit
cd lumaleasing-svn
svn add trunk/* assets/*
svn ci -m "Initial commit of LumaLeasing v1.0.0"

# Tag release
svn cp trunk tags/1.0.0
svn ci -m "Tagging version 1.0.0"
```

---

### 4. P11 Creative Website

**Create Download Page:**

**URL:** https://p11creative.com/downloads/lumaleasing-wordpress

**Page Content:**
- Product description
- Feature list
- Requirements
- Installation video embed
- Download button (gated or open)
- Documentation links
- Support information

**Download Tracking:**
```php
// Track downloads
function track_plugin_download($email) {
    // Log to database or analytics
    $download_id = uniqid('dl_');
    
    // Send notification
    wp_mail(
        'downloads@p11creative.com',
        'LumaLeasing Plugin Downloaded',
        "Email: $email\nDownload ID: $download_id\nDate: " . date('Y-m-d H:i:s')
    );
    
    return $download_id;
}
```

---

## 🔐 Secure Distribution

### Option 1: Time-Limited Download Links

```php
// Generate expiring download link
function generate_download_link($api_key, $expires_in_hours = 48) {
    $hash = hash_hmac('sha256', $api_key, 'secret-key');
    $expires = time() + ($expires_in_hours * 3600);
    
    return add_query_arg([
        'key' => $api_key,
        'hash' => $hash,
        'expires' => $expires
    ], 'https://p11creative.com/download-plugin');
}
```

### Option 2: Client Portal

- Client logs into P11 Dashboard
- Downloads from authenticated portal
- Tracks download per client
- Can revoke access if needed

### Option 3: Email Delivery

- Send directly to client email
- Unique download link per client
- Expires after 7 days
- Requires email verification

---

## 📊 Post-Release Monitoring

### Track Key Metrics

**Installation Metrics:**
- Total downloads
- Active installations
- Installation success rate
- Average setup time

**Usage Metrics:**
- Conversations per day
- Lead captures per day
- Tour bookings per day
- API requests per day

**Support Metrics:**
- Support tickets opened
- Average response time
- Common issues
- Resolution rate

**Quality Metrics:**
- User ratings (if on WordPress.org)
- Reviews/feedback
- Bug reports
- Feature requests

### Monitoring Tools

**Google Analytics:**
```javascript
// Track plugin downloads
gtag('event', 'download', {
  'event_category': 'Plugin',
  'event_label': 'LumaLeasing WordPress v1.0.0'
});
```

**Mixpanel/Amplitude:**
- Track plugin activations
- Monitor API key validations
- Track support requests

---

## 🔄 Update Process

### Releasing Updates

1. **Develop Update:**
   - Create feature branch
   - Make changes
   - Test thoroughly
   - Update version numbers
   - Update CHANGELOG.md

2. **Create New Package:**
   ```bash
   zip -r lumaleasing-wordpress-v1.1.0.zip lumaleasing-wordpress/
   ```

3. **Distribute:**
   - GitHub release (new tag)
   - Email to existing users
   - WordPress.org (if listed)
   - Update P11 website

4. **Notify Users:**
   - Email announcement
   - Update notification in WP admin
   - Blog post (optional)

### Backward Compatibility

**Breaking Changes Policy:**
- Major versions (2.0.0): Can break compatibility
- Minor versions (1.1.0): Maintain compatibility
- Patch versions (1.0.1): Must maintain compatibility

**Migration Scripts:**
```php
// In activator class
public static function migrate_from_old_version() {
    $old_version = get_option('lumaleasing_version', '0.0.0');
    
    if (version_compare($old_version, '1.1.0', '<')) {
        // Migrate settings from 1.0.0 to 1.1.0
        // ...
    }
    
    update_option('lumaleasing_version', LUMALEASING_VERSION);
}
```

---

## 📋 Distribution Checklist

### Before Each Release

**Code Quality:**
- [ ] All features working
- [ ] No PHP errors or warnings
- [ ] No JavaScript console errors
- [ ] Follows WordPress coding standards
- [ ] Security audit completed

**Documentation:**
- [ ] README updated
- [ ] CHANGELOG updated
- [ ] Version numbers bumped
- [ ] Installation guide accurate
- [ ] API changes documented

**Testing:**
- [ ] Tested on WordPress 5.8+
- [ ] Tested on PHP 7.4+
- [ ] Theme compatibility verified
- [ ] Plugin compatibility verified
- [ ] Mobile devices tested

**Assets:**
- [ ] Plugin icons created
- [ ] Banners created
- [ ] Screenshots captured
- [ ] Video tutorial recorded

**Legal:**
- [ ] License file included
- [ ] Attribution correct
- [ ] No copyright violations
- [ ] Terms of service link

**Support:**
- [ ] Support channels ready
- [ ] FAQ updated
- [ ] Known issues documented
- [ ] Team trained

---

## 🎬 Launch Day Checklist

**Morning:**
- [ ] Final testing on staging
- [ ] Create distribution packages
- [ ] Upload to GitHub
- [ ] Update P11 website
- [ ] Prepare support inbox

**Launch:**
- [ ] Announce on social media
- [ ] Send email to clients
- [ ] Update documentation site
- [ ] Monitor for issues

**Post-Launch:**
- [ ] Monitor support requests
- [ ] Track downloads
- [ ] Gather feedback
- [ ] Fix critical issues immediately

---

## 📞 Contact

**Development Team:** dev@p11creative.com  
**Support Team:** support@p11creative.com  
**Sales/Partnerships:** sales@p11creative.com

---

**Package Prepared by:** P11 Creative Development Team  
**Last Updated:** December 15, 2025  
**Version:** 1.0.0




