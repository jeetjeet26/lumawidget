# LumaLeasing WordPress Plugin - Installation Guide

**Complete step-by-step installation and configuration guide**

---

## 📋 Prerequisites

Before installing, ensure you have:

- ✅ WordPress 5.8 or higher installed
- ✅ PHP 7.4 or higher
- ✅ Active LumaLeasing account with P11 Platform
- ✅ Admin access to your WordPress site
- ✅ HTTPS enabled (recommended for security)

---

## 🚀 Installation Methods

### Method 1: WordPress Admin Upload (Easiest)

**Step 1: Download Plugin**
- Download `lumaleasing-wordpress-v1.0.0.zip` from your source

**Step 2: Upload to WordPress**
1. Log in to your WordPress admin panel
2. Navigate to **Plugins → Add New**
3. Click the **Upload Plugin** button at the top
4. Click **Choose File** and select the .zip file
5. Click **Install Now**

**Step 3: Activate**
1. After installation completes, click **Activate Plugin**
2. You'll see "Plugin activated" confirmation

---

### Method 2: FTP/File Manager Upload

**Step 1: Extract Files**
1. Extract `lumaleasing-wordpress-v1.0.0.zip` on your computer
2. You'll get a folder named `lumaleasing-wordpress`

**Step 2: Upload via FTP**
1. Connect to your server via FTP (FileZilla, etc.)
2. Navigate to `/wp-content/plugins/`
3. Upload the entire `lumaleasing-wordpress` folder
4. Verify all files uploaded successfully

**Step 3: Activate in WordPress**
1. Go to **Plugins** in WordPress admin
2. Find **LumaLeasing AI Assistant**
3. Click **Activate**

---

### Method 3: WP-CLI (Advanced)

```bash
# Navigate to WordPress root
cd /path/to/wordpress

# Install and activate
wp plugin install /path/to/lumaleasing-wordpress-v1.0.0.zip --activate

# Verify installation
wp plugin list | grep lumaleasing
```

---

## ⚙️ Configuration

### Step 1: Access P11 Platform Dashboard

1. Open https://p11platform.vercel.app (or your custom domain)
2. Log in with your credentials
3. Select your property from the dropdown

### Step 2: Get Your API Key

1. In P11 Dashboard, navigate to **Settings → LumaLeasing**
2. You'll see your widget configuration page
3. Scroll to **Embed Code** section
4. Your API key is visible in the embed code
5. Click **Copy** or manually copy the key
   - Format: `abc123def456ghi789...` (64 characters)

**Screenshot:** API key location in P11 Dashboard

### Step 3: Configure WordPress Plugin

1. In WordPress admin, go to **Settings → LumaLeasing**
2. Enter configuration:

**API URL:**
```
https://p11platform.vercel.app
```
(Or your custom P11 Platform domain)

**API Key:**
```
[Paste the key you copied from P11 Dashboard]
```

**Widget Position:**
- Choose "Bottom Right" (default) or "Bottom Left"

3. Click **Test Connection**
   - You should see: "Connected successfully! - [Your Property Name]"
   - If error appears, verify API key and URL

4. Ensure **Enable Widget** toggle is ON

5. Click **Save Settings**

### Step 4: Verify Knowledge Base

1. In P11 Dashboard, go to **Community Overview**
2. Check **Knowledge Base** section
3. Ensure you have documents uploaded:
   - Property information
   - Amenities list
   - Pet policy
   - Pricing information
   - FAQ documents

**If no documents:**
1. Go to **Settings → Knowledge Base**
2. Upload documents (PDF, DOCX, TXT)
3. Wait for processing (1-2 minutes)
4. Verify documents appear in list

### Step 5: Test on Your Website

1. Open your website in a new tab (not logged in as admin)
2. Look for the chat button in bottom corner
3. Click to open the chat
4. You should see the welcome message
5. Send a test message: "What amenities do you have?"
6. AI should respond with information from your knowledge base

---

## ✅ Verification Checklist

After installation, verify each item:

- [ ] Plugin appears in **Plugins** list as activated
- [ ] Settings page loads at **Settings → LumaLeasing**
- [ ] API key is saved (dots shown for security)
- [ ] Test Connection shows success with property name
- [ ] Chat button appears on website frontend
- [ ] Chat button is in correct position
- [ ] Clicking button opens chat window
- [ ] Welcome message displays
- [ ] Can send and receive messages
- [ ] AI responds with relevant information
- [ ] Widget works on mobile devices
- [ ] No JavaScript errors in console (F12 → Console tab)

---

## 🎨 First-Time Setup Tips

### 1. Customize Your Branding

In P11 Dashboard → Settings → LumaLeasing:
- Upload your property logo
- Set brand colors
- Customize welcome message
- Set business hours

### 2. Test Different Scenarios

Send test messages:
- "What amenities do you have?"
- "Do you allow pets?"
- "What's the rent for a 2 bedroom?"
- "Can I schedule a tour?"

### 3. Configure Lead Capture

In P11 Dashboard, configure:
- When to prompt for contact info (after X messages)
- Which fields to collect (name, email, phone)
- Lead capture message

### 4. Set Up Tour Booking

1. Create tour slots in P11 Dashboard → Tours
2. Set available dates and times
3. Test booking flow in widget

---

## 🔄 Updates

### Automatic Updates (P11 Platform)

The chatbot features update automatically:
- AI improvements
- New capabilities
- Bug fixes
- UI enhancements

**No action needed on your part!**

### Plugin Updates (WordPress)

When plugin updates are available:
1. You'll see notification in WordPress admin
2. Click **Update Now**
3. Plugin updates without losing settings

---

## 🗑️ Uninstalling

### To Temporarily Disable

1. Go to **Settings → LumaLeasing**
2. Turn off **Enable Widget** toggle
3. Save settings
(Keeps all settings for re-enabling later)

### To Deactivate

1. Go to **Plugins**
2. Find **LumaLeasing AI Assistant**
3. Click **Deactivate**
(Keeps settings, can reactivate anytime)

### To Completely Remove

1. Deactivate the plugin first
2. Click **Delete**
3. Confirm deletion

**Note:** WordPress settings are removed, but your conversations and leads remain in P11 Platform and are accessible through your P11 Dashboard.

---

## 🆘 Getting Help

### Before Contacting Support

1. Check the [Troubleshooting Guide](TROUBLESHOOTING.md)
2. Verify API key is correct
3. Test connection in settings
4. Check browser console for errors (F12 → Console)
5. Try in different browser or incognito mode

### Contact Support

**Email:** support@p11creative.com

**Include:**
- WordPress version
- PHP version
- Theme name
- Other active plugins
- Screenshot of error (if any)
- Browser console errors (if any)

**Response Time:** Within 24-48 hours (business days)

---

## 📚 Additional Resources

- **Developer Guide:** [DEVELOPER.md](DEVELOPER.md)
- **Troubleshooting:** [TROUBLESHOOTING.md](TROUBLESHOOTING.md)
- **P11 Platform Docs:** https://p11creative.com/docs
- **Video Tutorial:** https://youtube.com/watch?v=... (coming soon)

---

**Last Updated:** December 2025  
**Plugin Version:** 1.0.0




