# LumaLeasing WordPress Plugin - Testing Checklist

**Complete testing checklist before distribution**

---

## 🧪 Pre-Distribution Testing

### ✅ Phase 1: Fresh Installation Test

**Environment:** Clean WordPress install

- [ ] **Download/Extract**
  - [ ] .zip file extracts without errors
  - [ ] All files present (24 files)
  - [ ] No corrupted files

- [ ] **Upload to WordPress**
  - [ ] Plugins → Add New → Upload Plugin
  - [ ] Upload completes successfully
  - [ ] No upload errors

- [ ] **Activation**
  - [ ] Plugin activates without errors
  - [ ] No PHP warnings or notices
  - [ ] Plugin appears in Plugins list
  - [ ] Version number displays correctly

- [ ] **Default State**
  - [ ] Settings → LumaLeasing page loads
  - [ ] All form fields present
  - [ ] Default values correct:
    - [ ] API URL: https://p11platform.vercel.app
    - [ ] Position: bottom-right
    - [ ] Enable Widget: ON
  - [ ] Status shows "Not tested"

---

### ✅ Phase 2: Configuration Test

- [ ] **API URL Field**
  - [ ] Accepts valid URLs
  - [ ] Rejects invalid URLs
  - [ ] Saves correctly
  - [ ] Loads on page refresh

- [ ] **API Key Field**
  - [ ] Accepts text input
  - [ ] Show/Hide button works
  - [ ] Saves correctly (as password/hidden)
  - [ ] Loads on page refresh

- [ ] **Test Connection Button**
  - [ ] Button clickable
  - [ ] Shows "Testing..." state
  - [ ] With invalid key: Shows error
  - [ ] With valid key: Shows success + property name
  - [ ] Status indicator updates (colors change)
  - [ ] Button re-enables after test

- [ ] **Position Selector**
  - [ ] Dropdown shows both options
  - [ ] Selection saves
  - [ ] Affects widget position on frontend

- [ ] **Enable/Disable Toggle**
  - [ ] Toggle switches on/off
  - [ ] Saves state
  - [ ] When OFF: Widget doesn't load on frontend
  - [ ] When ON: Widget loads

- [ ] **Save Button**
  - [ ] Saves all settings
  - [ ] Shows success message
  - [ ] Settings persist after page refresh

---

### ✅ Phase 3: Frontend Widget Test

- [ ] **Widget Loading**
  - [ ] Chat button appears on homepage
  - [ ] Button in correct position
  - [ ] Button has correct color
  - [ ] Status indicator shows (online/offline dot)
  - [ ] No JavaScript console errors

- [ ] **Widget Interaction**
  - [ ] Clicking button opens chat window
  - [ ] Chat window displays correctly
  - [ ] Header shows widget name
  - [ ] Header shows online status
  - [ ] Welcome message displays
  - [ ] Close button works
  - [ ] Reopening preserves messages

- [ ] **Chat Functionality**
  - [ ] Can type in input field
  - [ ] Enter key sends message
  - [ ] Send button works
  - [ ] User message appears in chat
  - [ ] Typing indicator shows
  - [ ] AI response appears
  - [ ] Messages have timestamps
  - [ ] Chat scrolls automatically

- [ ] **Lead Capture**
  - [ ] Form appears after X messages
  - [ ] Can enter name, email, phone
  - [ ] Submit button works
  - [ ] "Maybe later" button works
  - [ ] Lead saves to P11 Platform
  - [ ] Confirmation message shows

- [ ] **Tour Booking**
  - [ ] Tour prompt appears when mentioned
  - [ ] "Schedule Tour" button works
  - [ ] Available dates show
  - [ ] Can select date
  - [ ] Available times show
  - [ ] Can select time
  - [ ] Contact form appears
  - [ ] Can confirm booking
  - [ ] Success message shows
  - [ ] Tour appears in P11 Dashboard

---

### ✅ Phase 4: Shortcode Test

- [ ] **Basic Shortcode**
  - [ ] Add `[lumaleasing]` to post
  - [ ] Publish post
  - [ ] View post on frontend
  - [ ] Widget loads (doesn't duplicate)
  - [ ] Comment visible in HTML source

- [ ] **Shortcode with Attributes**
  - [ ] `[lumaleasing position="bottom-left"]` works
  - [ ] Position attribute is respected
  - [ ] Invalid attributes ignored gracefully

---

### ✅ Phase 5: WordPress Widget Test

- [ ] **Widget Registration**
  - [ ] Appearance → Widgets shows "LumaLeasing AI Chat"
  - [ ] Can drag to sidebar
  - [ ] Widget settings form appears

- [ ] **Widget Configuration**
  - [ ] Can set custom title
  - [ ] Can set custom description
  - [ ] Can set custom button text
  - [ ] Settings save correctly

- [ ] **Widget Display**
  - [ ] Widget appears in sidebar on frontend
  - [ ] Title displays
  - [ ] Description displays
  - [ ] Button displays with custom text
  - [ ] Clicking button opens chat
  - [ ] Styling matches theme

---

### ✅ Phase 6: Compatibility Testing

#### WordPress Versions

- [ ] **WordPress 5.8** (minimum)
  - [ ] Installs
  - [ ] Activates
  - [ ] All features work

- [ ] **WordPress 6.0**
  - [ ] Installs
  - [ ] Activates
  - [ ] All features work

- [ ] **WordPress 6.4** (latest)
  - [ ] Installs
  - [ ] Activates
  - [ ] All features work

#### PHP Versions

- [ ] **PHP 7.4**
  - [ ] No errors
  - [ ] All features work

- [ ] **PHP 8.0**
  - [ ] No errors
  - [ ] All features work

- [ ] **PHP 8.1**
  - [ ] No errors
  - [ ] All features work

- [ ] **PHP 8.2**
  - [ ] No errors
  - [ ] All features work

#### Popular Themes

- [ ] **Twenty Twenty-Four** (default)
  - [ ] Widget displays correctly
  - [ ] No styling conflicts
  - [ ] Mobile responsive

- [ ] **Astra**
  - [ ] Widget displays correctly
  - [ ] No styling conflicts

- [ ] **GeneratePress**
  - [ ] Widget displays correctly
  - [ ] No styling conflicts

- [ ] **Kadence**
  - [ ] Widget displays correctly
  - [ ] No styling conflicts

- [ ] **OceanWP**
  - [ ] Widget displays correctly
  - [ ] No styling conflicts

#### Common Plugins

- [ ] **Yoast SEO**
  - [ ] No conflicts
  - [ ] Both work together

- [ ] **Contact Form 7**
  - [ ] No conflicts
  - [ ] Both work together

- [ ] **WooCommerce**
  - [ ] No conflicts
  - [ ] Widget works on product pages
  - [ ] Widget works on checkout

- [ ] **Elementor**
  - [ ] No conflicts
  - [ ] Widget loads on Elementor pages

- [ ] **WP Rocket** (Caching)
  - [ ] Widget still loads
  - [ ] No cache issues

---

### ✅ Phase 7: Mobile Testing

#### Devices

- [ ] **iPhone (iOS Safari)**
  - [ ] Chat button visible
  - [ ] Chat opens correctly
  - [ ] Can type and send messages
  - [ ] Scrolling works
  - [ ] No layout issues

- [ ] **Android (Chrome)**
  - [ ] Chat button visible
  - [ ] Chat opens correctly
  - [ ] Can type and send messages
  - [ ] Scrolling works
  - [ ] No layout issues

- [ ] **iPad (Tablet)**
  - [ ] Widget scales appropriately
  - [ ] Touch interactions work
  - [ ] No layout issues

#### Orientations

- [ ] **Portrait mode**
  - [ ] Widget fits screen
  - [ ] All buttons accessible

- [ ] **Landscape mode**
  - [ ] Widget adjusts
  - [ ] No overflow issues

---

### ✅ Phase 8: Performance Testing

- [ ] **Page Load Impact**
  - [ ] Test with GTmetrix or Pingdom
  - [ ] Before plugin: [baseline]
  - [ ] After plugin: [compare]
  - [ ] Impact < 100ms
  - [ ] No blocking resources

- [ ] **Widget Load Time**
  - [ ] lumaleasing.js downloads < 200ms
  - [ ] Widget initializes < 100ms
  - [ ] Total ready time < 500ms

- [ ] **API Response Time**
  - [ ] Config fetch: < 300ms
  - [ ] Chat response: 1-3 seconds (acceptable)
  - [ ] Lead capture: < 500ms

- [ ] **Memory Usage**
  - [ ] Check browser memory
  - [ ] No memory leaks
  - [ ] Reasonable footprint

---

### ✅ Phase 9: Security Testing

- [ ] **Input Validation**
  - [ ] SQL injection attempts blocked
  - [ ] XSS attempts escaped
  - [ ] Invalid API keys rejected

- [ ] **AJAX Security**
  - [ ] Nonce verification works
  - [ ] Requests without nonce fail
  - [ ] Non-admin users can't access AJAX

- [ ] **API Key Security**
  - [ ] Stored securely in database
  - [ ] Not exposed in HTML source
  - [ ] HTTPS enforced for API calls

- [ ] **Capability Checks**
  - [ ] Only admins can access settings
  - [ ] Non-admins can't modify config

---

### ✅ Phase 10: Edge Cases

- [ ] **No API Key**
  - [ ] Widget doesn't load
  - [ ] No errors thrown
  - [ ] Admin notice shown (optional)

- [ ] **Invalid API Key**
  - [ ] Test Connection shows error
  - [ ] Error message is helpful
  - [ ] Widget doesn't load on frontend

- [ ] **API Endpoint Down**
  - [ ] Widget shows error gracefully
  - [ ] Doesn't break website
  - [ ] User sees friendly message

- [ ] **Slow Network**
  - [ ] Widget shows loading state
  - [ ] Timeout handled gracefully
  - [ ] Retry option available

- [ ] **Deactivate & Reactivate**
  - [ ] Settings preserved
  - [ ] Widget stops loading when deactivated
  - [ ] Widget resumes when reactivated

- [ ] **Uninstall & Reinstall**
  - [ ] Settings removed on uninstall
  - [ ] Fresh install has defaults
  - [ ] No orphaned data

---

### ✅ Phase 11: Documentation Verification

- [ ] **README.md**
  - [ ] All links work
  - [ ] Code examples accurate
  - [ ] Screenshots placeholders noted

- [ ] **QUICKSTART.md**
  - [ ] Steps are accurate
  - [ ] Takes 5 minutes or less
  - [ ] Easy to follow

- [ ] **docs/INSTALLATION.md**
  - [ ] Comprehensive
  - [ ] Step-by-step accurate
  - [ ] Troubleshooting helpful

- [ ] **docs/DEVELOPER.md**
  - [ ] Hooks documented
  - [ ] Code examples work
  - [ ] API reference accurate

- [ ] **docs/TROUBLESHOOTING.md**
  - [ ] Common issues covered
  - [ ] Solutions work
  - [ ] Contact info correct

---

## 🎯 Acceptance Criteria

### Must Pass All:

**Functionality:**
- ✅ Plugin installs without errors
- ✅ Settings save correctly
- ✅ Test Connection validates API key
- ✅ Widget loads on frontend
- ✅ Chat works end-to-end
- ✅ Lead capture works
- ✅ Tour booking works (if enabled)

**Compatibility:**
- ✅ Works on WordPress 5.8+
- ✅ Works on PHP 7.4+
- ✅ Works with at least 3 popular themes
- ✅ No conflicts with common plugins

**Security:**
- ✅ No security vulnerabilities
- ✅ Input sanitized
- ✅ Output escaped
- ✅ Nonces verified

**Performance:**
- ✅ Page load impact < 100ms
- ✅ No blocking resources
- ✅ Mobile performance acceptable

**Documentation:**
- ✅ Installation guide accurate
- ✅ All features documented
- ✅ Troubleshooting covers common issues

---

## 📋 Testing Sign-Off

**Tested By:** ___________________  
**Date:** ___________________  
**WordPress Version:** ___________________  
**PHP Version:** ___________________  
**Theme Tested:** ___________________  

**Result:**
- [ ] ✅ PASS - Ready for distribution
- [ ] ⚠️ PASS WITH NOTES - See notes below
- [ ] ❌ FAIL - Issues must be fixed

**Notes:**
_________________________________
_________________________________
_________________________________

**Approved By:** ___________________  
**Date:** ___________________

---

## 🚀 Post-Testing Actions

**If All Tests Pass:**
1. ✅ Create distribution package
2. ✅ Update CHANGELOG.md with test results
3. ✅ Tag release in Git
4. ✅ Distribute to clients
5. ✅ Monitor for issues

**If Issues Found:**
1. ❌ Document all issues
2. ❌ Prioritize by severity
3. ❌ Fix critical issues
4. ❌ Re-test
5. ❌ Repeat until pass

---

**Testing Template Version:** 1.0  
**Last Updated:** December 15, 2025




