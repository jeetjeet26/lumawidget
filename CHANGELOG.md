# Changelog

All notable changes to the LumaLeasing WordPress Plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - December 2025

### Added
- Initial release of LumaLeasing WordPress plugin
- Core widget loading functionality
- Admin settings page with API key configuration
- API connection validator with real-time testing
- Widget position selector (bottom-right, bottom-left)
- Enable/disable toggle for widget
- `[lumaleasing]` shortcode support
- WordPress widget for sidebars/footer areas
- API key show/hide toggle in settings
- Embed code generator for non-WordPress pages
- AJAX-powered connection testing
- Automatic widget loading on all pages
- Mobile responsive admin interface
- Comprehensive documentation (README, INSTALLATION, DEVELOPER, TROUBLESHOOTING)
- Translation ready (POT file template)
- GPL-3.0 license
- Uninstall cleanup script

### Security
- API key stored securely in WordPress options
- Nonce verification for AJAX requests
- Capability checks for admin actions
- Sanitization of all user inputs
- Escaped output in admin views

### Performance
- Async script loading (doesn't block page render)
- Transient caching for config (5 minutes)
- Lightweight admin assets (<50KB total)
- No database queries on frontend

### Developer Features
- `lumaleasing_load_widget` filter for conditional loading
- `lumaleasing_before_widget_load` action hook
- `lumaleasing_after_widget_load` action hook
- `lumaleasing_api_url` filter for URL override
- `lumaleasing_widget_position` filter
- `lumaleasing_shortcode_output` filter

### Documentation
- Complete README with features and usage
- Installation guide with screenshots
- Developer guide with hooks and filters
- Troubleshooting guide with common issues
- WordPress.org compatible readme.txt

---

## [Unreleased]

### Planned for 1.1.0
- WordPress.org submission
- Translation files (Spanish, French)
- Gutenberg block for page builder
- Analytics widget for admin dashboard
- Advanced customization options
- White-label settings

### Planned for 1.2.0
- Multi-site network support
- WooCommerce integration
- Custom CSS editor in settings
- A/B testing capabilities
- Scheduled widget visibility

### Planned for 2.0.0
- Offline message capture
- Email fallback for offline hours
- Custom webhook integrations
- Advanced analytics dashboard
- Lead scoring display

---

## Version History

| Version | Release Date | Notes |
|---------|-------------|-------|
| 1.0.0 | December 2025 | Initial release |

---

**Maintained by P11 Creative**  
**Documentation:** https://p11creative.com/docs/lumaleasing




