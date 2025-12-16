# How to Distribute LumaLeasing WordPress Plugin

**Quick reference for packaging and sending to clients**

---

## ⚡ Quick Distribution (5 Minutes)

### Step 1: Create ZIP Package

**Windows PowerShell:**
```powershell
cd C:\Users\jasji\projects\oneClick
Compress-Archive -Path .\lumaleasing-wordpress\* -DestinationPath lumaleasing-wordpress-v1.0.0.zip -Force
```

**Mac/Linux:**
```bash
cd /path/to/oneClick
zip -r lumaleasing-wordpress-v1.0.0.zip lumaleasing-wordpress/ \
  -x "*.git*" "*.DS_Store"
```

### Step 2: Test the Package

1. Extract the .zip to verify contents
2. Upload to test WordPress site
3. Activate and configure
4. Verify widget works

### Step 3: Send to Client

**Email Template:**
```
Subject: LumaLeasing WordPress Plugin - Ready to Install

Hi [Client Name],

Your LumaLeasing AI chatbot is ready! Install it on your WordPress site in 5 minutes.

📦 ATTACHED:
• lumaleasing-wordpress-v1.0.0.zip (the plugin)

🔑 YOUR API KEY:
[COPY FROM P11 DASHBOARD]

📋 INSTALLATION (5 STEPS):
1. WordPress Admin → Plugins → Add New → Upload Plugin
2. Choose the .zip file → Install Now → Activate
3. Settings → LumaLeasing
4. Paste your API key (above)
5. Click "Test Connection" → Save Settings

✅ Done! The chat button will appear on your website.

📚 DOCUMENTATION:
Inside the plugin folder, you'll find:
• QUICKSTART.md (5-minute guide)
• docs/INSTALLATION.md (detailed steps)
• docs/TROUBLESHOOTING.md (if you need help)

🆘 NEED HELP?
• Email: support@p11creative.com
• Dashboard: https://p11platform.vercel.app
• Phone: (555) 123-4567

Best regards,
P11 Creative Team
```

---

## 📦 What's in the Package

```
lumaleasing-wordpress-v1.0.0.zip
└── lumaleasing-wordpress/
    ├── lumaleasing.php           ← Main plugin file
    ├── includes/                 ← 9 PHP classes
    ├── admin/                    ← Settings page
    ├── languages/                ← Translation template
    ├── docs/                     ← 3 guides
    ├── README.md                 ← Main documentation
    ├── QUICKSTART.md            ← 5-minute setup
    ├── LICENSE                   ← GPL-3.0
    └── uninstall.php            ← Cleanup script
```

---

## 🎯 Client Onboarding Checklist

**Before Sending:**
- [ ] Get client's API key from P11 Dashboard
- [ ] Create .zip package
- [ ] Test package on clean WordPress install
- [ ] Prepare welcome email with API key

**After Sending:**
- [ ] Confirm client received package
- [ ] Offer installation assistance
- [ ] Schedule follow-up call
- [ ] Add to support tracking

---

## 🔑 Getting Client's API Key

1. Log into P11 Platform Dashboard
2. Select client's property from dropdown
3. Go to Settings → LumaLeasing
4. Copy API key from embed code section
5. Or click "Regenerate API Key" if needed

**API Key Format:**
```
abc123def456ghi789jkl012mno345pqr678stu901vwx234yz567...
(64 characters, alphanumeric)
```

---

## 📧 Distribution Methods

### Method 1: Email Attachment
- Attach .zip file (< 500KB)
- Include API key in email body
- Include quick start instructions

### Method 2: Download Link
- Upload to Dropbox/Google Drive
- Share link with client
- Email API key separately

### Method 3: Client Portal
- Upload to P11 Dashboard
- Client downloads from their account
- API key auto-populated

### Method 4: Direct Support
- Schedule Zoom call
- Walk through installation
- Install together in real-time

---

## ✅ Pre-Distribution Checklist

**Every Time:**
- [ ] Version numbers are correct
- [ ] CHANGELOG.md is updated
- [ ] Test package installs successfully
- [ ] Test connection with real API key
- [ ] Widget appears and functions
- [ ] No PHP errors or warnings
- [ ] No JavaScript console errors

---

## 🚀 Bulk Distribution

**For Multiple Clients:**

```bash
# Create packages for multiple properties
for property in "PropertyA" "PropertyB" "PropertyC"; do
  zip -r lumaleasing-wordpress-${property}-v1.0.0.zip lumaleasing-wordpress/
  echo "Package created for ${property}"
done
```

Then email each client their specific package with their API key.

---

## 📊 Track Distributions

**Spreadsheet Template:**

| Date | Client Name | Property | API Key (last 8) | Status | Notes |
|------|------------|----------|------------------|--------|-------|
| 12/15/25 | Client A | The Reserve | ...xyz789 | ✅ Installed | Working great |
| 12/16/25 | Client B | AMLI Aero | ...abc123 | ⏳ Sent | Awaiting install |

---

## 🆘 Support After Distribution

**Common Questions:**

1. **"Where do I upload this?"**
   → WordPress Admin → Plugins → Add New → Upload Plugin

2. **"Where do I get the API key?"**
   → It's in the email we sent, or log into P11 Dashboard

3. **"It says 'Invalid API Key'"**
   → Make sure you copied the entire key, no spaces

4. **"I don't see the chat button"**
   → Check Settings → LumaLeasing, ensure "Enable Widget" is ON

5. **"Can I customize the colors?"**
   → Yes, but in P11 Dashboard (not WordPress), Settings → LumaLeasing

---

## 🎉 Success!

That's it! Your client now has a working AI chatbot on their WordPress site.

**They can:**
- ✅ Respond to prospects 24/7
- ✅ Capture leads automatically
- ✅ Book tours instantly
- ✅ Monitor everything in P11 Dashboard

**You can:**
- ✅ Manage their chatbot from P11 Dashboard
- ✅ Update knowledge base
- ✅ View conversations and leads
- ✅ Customize branding anytime

---

**Questions?** support@p11creative.com




