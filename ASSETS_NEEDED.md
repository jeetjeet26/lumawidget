# LumaLeasing WordPress Plugin - Asset Requirements

**Graphics and media needed for complete distribution**

---

## 🎨 Plugin Icons

### Icon Sizes Required

**For WordPress Admin:**
- `assets/icon-128x128.png` - Standard resolution
- `assets/icon-256x256.png` - Retina display (@2x)

**Specifications:**
- Format: PNG with transparency
- Colors: P11 Creative brand colors
- Design: Chat bubble icon or "L" logo
- Style: Clean, modern, professional
- Background: Transparent or solid color

**Design Guidelines:**
```
┌─────────────┐
│             │
│     💬      │  Chat bubble icon
│             │  + "L" or "Luma" text (optional)
│             │  Brand color: #6366f1 (indigo)
└─────────────┘
```

---

## 🖼️ Plugin Banners

### Banner Sizes Required

**For WordPress.org:**
- `assets/banner-1544x500.png` - High resolution
- `assets/banner-772x250.png` - Standard resolution

**Specifications:**
- Format: PNG or JPG
- Ratio: 772:250 (approximately 3:1)
- Design elements:
  - LumaLeasing branding
  - Chat interface mockup
  - Tagline: "24/7 AI Leasing Assistant"
  - P11 Creative logo
  - Modern, professional look

**Layout Example:**
```
┌──────────────────────────────────────────────────────┐
│                                                      │
│  [Logo]  LumaLeasing                  [Chat UI     │
│          24/7 AI Leasing Assistant     Mockup]     │
│          Powered by P11 Creative                    │
│                                                      │
└──────────────────────────────────────────────────────┘
```

---

## 📸 Screenshots

### Required Screenshots (For readme.txt)

**1. Settings Page**
- File: `assets/screenshot-1.png`
- Size: 1200×900px (4:3 ratio)
- Caption: "Admin settings page with API configuration"
- Shows: Settings → LumaLeasing page with API key, test button, status

**2. Widget on Frontend**
- File: `assets/screenshot-2.png`
- Size: 1200×900px
- Caption: "Chat button on website frontend"
- Shows: Website homepage with chat button visible in corner

**3. Chat Interface Open**
- File: `assets/screenshot-3.png`
- Size: 1200×900px
- Caption: "Conversation with AI assistant"
- Shows: Chat window open with sample conversation

**4. Lead Capture Form**
- File: `assets/screenshot-4.png`
- Size: 1200×900px
- Caption: "Automatic lead capture during conversation"
- Shows: Lead capture form requesting name/email/phone

**5. Tour Booking**
- File: `assets/screenshot-5.png`
- Size: 1200×900px
- Caption: "Tour scheduling interface"
- Shows: Tour booking calendar/time selection

**6. Mobile View**
- File: `assets/screenshot-6.png`
- Size: 750×1334px (mobile ratio)
- Caption: "Mobile responsive design"
- Shows: Chat interface on mobile device

---

## 🎥 Video Tutorial

### Required Video

**File:** `assets/installation-tutorial.mp4` (or YouTube link)
**Length:** 3-5 minutes
**Format:** MP4, 1080p (1920×1080)

**Script Outline:**

```
[00:00-00:20] Introduction
- What is LumaLeasing
- What you'll accomplish

[00:20-00:50] Download Plugin
- Where to get plugin file
- What the .zip contains

[00:50-01:30] Install in WordPress
- Plugins → Add New
- Upload plugin
- Activate

[01:30-02:15] Get API Key
- Log into P11 Dashboard
- Navigate to Settings → LumaLeasing
- Copy API key

[02:15-03:00] Configure Plugin
- Settings → LumaLeasing in WordPress
- Enter API URL
- Paste API key
- Test connection

[03:00-03:30] Verify Installation
- Visit website frontend
- See chat button
- Open and test chat

[03:30-04:00] Next Steps
- Customize branding in P11 Dashboard
- Upload knowledge base
- Monitor conversations

[04:00-04:15] Outro
- Support information
- Thank you
```

**Recording Tips:**
- Use professional screen recording (Camtasia, ScreenFlow)
- Clear, friendly narration
- Show cursor movements
- Highlight important buttons
- Keep pace steady (not too fast)
- Include captions/subtitles

---

## 📄 PDF Documents

### Quick Start Guide PDF

**Convert:** `QUICKSTART.md` → PDF
**Design:** Professional layout with P11 branding
**Pages:** 2-3 pages
**Include:**
- P11 Creative header/logo
- Step numbers with icons
- Screenshots inline
- Contact info footer

### Installation Guide PDF

**Convert:** `docs/INSTALLATION.md` → PDF
**Design:** Professional layout
**Pages:** 8-10 pages
**Include:**
- Table of contents
- Step-by-step screenshots
- Troubleshooting section
- Support contacts

### Tools for PDF Creation

**Online:**
- Canva (design + export)
- Google Docs (format + export)

**Software:**
- Adobe InDesign
- Microsoft Word → Save as PDF
- Markdown → Pandoc → PDF

**Command Line:**
```bash
# Convert markdown to PDF using pandoc
pandoc QUICKSTART.md -o Quick_Start_Guide.pdf \
  --pdf-engine=xelatex \
  --variable geometry:margin=1in \
  --highlight-style=tango
```

---

## 🎨 Design Specifications

### Brand Colors (P11 Creative)

**Primary:**
- Indigo: `#6366f1` (RGB: 99, 102, 241)
- Purple: `#8b5cf6` (RGB: 139, 92, 246)

**Secondary:**
- Gray: `#64748b` (RGB: 100, 116, 139)
- White: `#ffffff`

**Accent:**
- Success Green: `#10b981`
- Error Red: `#ef4444`
- Warning Amber: `#f59e0b`

### Typography

**Headings:**
- Font: Inter or SF Pro Display
- Weight: 600-700 (Semi-bold to Bold)

**Body:**
- Font: Inter or -apple-system
- Weight: 400 (Regular)
- Size: 14-16px

### Logo Usage

**P11 Creative Logo:**
- Use official logo from brand guidelines
- Minimum size: 120px width
- Clear space: 20px around logo
- Acceptable formats: SVG, PNG (transparent)

---

## 🖼️ Asset Creation Tools

### Recommended Design Tools

**For Icons & Banners:**
- **Figma** - Free, web-based, collaborative
- **Adobe Illustrator** - Professional vector graphics
- **Canva Pro** - Easy templates, drag-and-drop
- **Sketch** - Mac-only, great for UI

**For Screenshots:**
- **CleanShot X** (Mac) - Professional screenshots with annotations
- **Snagit** (Windows/Mac) - Screen capture + editing
- **ShareX** (Windows, Free) - Feature-rich capture
- **Browser DevTools** - Mobile device simulation

**For Videos:**
- **Loom** - Quick screen recordings with narration
- **Camtasia** - Professional editing
- **ScreenFlow** (Mac) - High-quality recording
- **OBS Studio** (Free) - Advanced, open-source

---

## 📦 Complete Asset Package Structure

```
lumaleasing-assets/
├── icons/
│   ├── icon-128x128.png
│   ├── icon-256x256.png
│   └── source.fig or .ai (editable source file)
├── banners/
│   ├── banner-1544x500.png
│   ├── banner-772x250.png
│   └── source.fig or .ai
├── screenshots/
│   ├── screenshot-1-settings.png
│   ├── screenshot-2-frontend.png
│   ├── screenshot-3-chat.png
│   ├── screenshot-4-lead-capture.png
│   ├── screenshot-5-tour-booking.png
│   └── screenshot-6-mobile.png
├── video/
│   ├── installation-tutorial.mp4
│   └── installation-tutorial.srt (captions)
└── pdfs/
    ├── Quick_Start_Guide.pdf
    ├── Installation_Guide.pdf
    └── Troubleshooting_Guide.pdf
```

---

## ✅ Asset Checklist

**Before Distribution:**

**Icons:**
- [ ] icon-128x128.png created
- [ ] icon-256x256.png created
- [ ] Icons tested in WordPress admin
- [ ] Icons look good on dark/light backgrounds

**Banners:**
- [ ] banner-1544x500.png created
- [ ] banner-772x250.png created
- [ ] Banners reviewed for quality
- [ ] Text is readable at all sizes

**Screenshots:**
- [ ] All 6 screenshots captured
- [ ] High resolution (1200×900px)
- [ ] Annotated if helpful
- [ ] Consistent styling

**Video:**
- [ ] Tutorial recorded
- [ ] Audio clear and professional
- [ ] Captions added
- [ ] Uploaded to YouTube/Vimeo
- [ ] Embed code in documentation

**PDFs:**
- [ ] Quick Start Guide formatted
- [ ] Installation Guide formatted
- [ ] P11 branding applied
- [ ] Contact info included

---

## 🚀 Quick Asset Creation Script

**Automated Screenshots (using WP-CLI + Puppeteer):**

```javascript
// screenshot-generator.js
const puppeteer = require('puppeteer');

(async () => {
  const browser = await puppeteer.launch();
  const page = await browser.newPage();
  
  // Settings page
  await page.goto('http://localhost:8080/wp-admin/options-general.php?page=lumaleasing');
  await page.setViewport({ width: 1200, height: 900 });
  await page.screenshot({ path: 'screenshot-1-settings.png' });
  
  // Frontend
  await page.goto('http://localhost:8080');
  await page.screenshot({ path: 'screenshot-2-frontend.png' });
  
  // ... more screenshots
  
  await browser.close();
})();
```

---

## 💡 Tips for High-Quality Assets

### Icons
- Keep design simple (recognizable at small sizes)
- Use high contrast
- Test on light and dark backgrounds
- Avoid text (hard to read when small)

### Banners
- Use high-quality images
- Ensure text is readable
- Show actual UI when possible
- Match P11 brand aesthetic

### Screenshots
- Use clean, professional demo content
- Annotate with arrows or highlights
- Consistent resolution across all
- Real data preferred over lorem ipsum

### Videos
- Good lighting if showing face
- Clear audio (use external mic)
- Steady screen movement
- Edit out pauses/mistakes
- Add intro/outro slates

---

**Need Design Help?** Contact: design@p11creative.com




