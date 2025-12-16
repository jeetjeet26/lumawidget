=== LumaLeasing AI Assistant ===
Contributors: p11creative
Tags: chatbot, ai, leasing, real estate, customer service, lead generation
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-3.0+
License URI: http://www.gnu.org/licenses/gpl-3.0.txt

24/7 AI-powered chatbot for apartment leasing with intelligent knowledge base. Instant responses, lead capture, and tour booking.

== Description ==

LumaLeasing is an AI-powered chatbot that provides instant, accurate responses to prospect questions 24/7 using your property's knowledge base.

= Key Features =

* **AI-Powered Responses** - Uses RAG (Retrieval Augmented Generation) to answer questions accurately from your documents
* **Lead Capture** - Automatically collects prospect contact information during conversations
* **Tour Booking** - Prospects can schedule property tours directly through the chat interface
* **Business Hours Aware** - Shows online/offline status based on your configured office hours
* **Fully Customizable** - Customize colors, branding, messages, and widget positioning
* **Mobile Responsive** - Beautiful chat experience on all devices
* **Property-Specific Knowledge** - Each property has its own isolated knowledge base
* **Secure** - API key authentication with property-level data isolation

= Perfect For =

* Apartment communities
* Student housing
* Senior living facilities
* Property management companies
* Real estate professionals

= How It Works =

1. Prospects click the chat button on your website
2. They ask questions about your property
3. AI searches your knowledge base and provides accurate answers
4. Chatbot captures lead information naturally during conversation
5. Prospects can book tours directly in the chat
6. All data syncs to your P11 Platform dashboard

= Requirements =

* Active LumaLeasing account with P11 Platform
* Knowledge base documents uploaded in P11 Dashboard
* HTTPS enabled on your website (recommended)

= Privacy =

* All conversation data is stored securely in the P11 Platform (Supabase database)
* WordPress plugin does NOT store conversation data locally
* API key is property-specific and rate-limited
* GDPR compliant - data export/delete available through P11 Dashboard

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins → Add New
3. Click Upload Plugin
4. Choose the lumaleasing-wordpress.zip file
5. Click Install Now
6. Click Activate Plugin

= Configuration =

1. Get your API key:
   * Log in to P11 Platform Dashboard
   * Go to Settings → LumaLeasing
   * Copy your API key

2. Configure the plugin:
   * In WordPress admin, go to Settings → LumaLeasing
   * Enter your API URL (default: https://p11platform.vercel.app)
   * Paste your API key
   * Click "Test Connection" to verify
   * Choose widget position (bottom-right or bottom-left)
   * Click "Save Settings"

3. Verify installation:
   * Visit your website's homepage
   * Look for the chat button in the bottom corner
   * Click to open and test the chat

= Manual Installation =

1. Download lumaleasing-wordpress.zip
2. Extract the zip file
3. Upload the `lumaleasing-wordpress` folder to `/wp-content/plugins/`
4. Activate the plugin through the Plugins menu in WordPress
5. Follow configuration steps above

== Frequently Asked Questions ==

= Where do I get an API key? =

You need an active LumaLeasing account with P11 Platform. Contact P11 Creative at sales@p11creative.com or visit https://p11creative.com to get started.

= Does this work with any WordPress theme? =

Yes! The widget is designed to work with any WordPress theme. It loads as a floating button that doesn't interfere with your theme's layout.

= Can I customize the appearance? =

Yes! Customize colors, branding, messages, and more in your P11 Platform Dashboard at Settings → LumaLeasing. Changes sync automatically.

= Will this slow down my website? =

No. The widget is lightweight (<50KB) and loads asynchronously, so it doesn't block your page from rendering.

= Can I use this on multiple websites? =

Yes, if you have multiple properties. Each property gets its own API key. Install the plugin on each site and use the corresponding API key.

= Does this work with caching plugins? =

Yes! The widget is compatible with all major caching plugins (WP Super Cache, W3 Total Cache, WP Rocket, etc.).

= What data is stored in WordPress? =

Only your API key and configuration settings. All conversations, leads, and analytics are stored in the P11 Platform (Supabase database), accessible through your P11 Dashboard.

= Can I disable the widget on specific pages? =

Yes! Use the `lumaleasing_load_widget` filter:

`add_filter('lumaleasing_load_widget', function($load, $post_id) {
    if (is_page('thank-you')) {
        return false;
    }
    return $load;
}, 10, 2);`

= Is this GDPR compliant? =

Yes. All prospect data is handled according to GDPR requirements. Data export and deletion requests can be processed through your P11 Platform dashboard.

= What happens to my data if I uninstall? =

The plugin only removes WordPress settings. All your conversations, leads, and analytics remain safe in the P11 Platform and are accessible through your P11 Dashboard.

== Screenshots ==

1. Settings page with API configuration
2. Chat widget on website frontend
3. Conversation with AI assistant
4. Lead capture form
5. Tour booking interface
6. Mobile view of chat widget

== Changelog ==

= 1.0.0 - December 2025 =
* Initial release
* AI-powered chat with RAG knowledge base
* Lead capture functionality
* Tour booking integration
* WordPress widget for sidebars
* Shortcode support
* API key validation
* Business hours detection
* Mobile responsive design
* Admin settings page

== Upgrade Notice ==

= 1.0.0 =
Initial release of LumaLeasing WordPress plugin.

== Additional Info ==

= About P11 Creative =

P11 Creative is building the first autonomous marketing agency for multifamily real estate. LumaLeasing is part of our AI Product Suite that helps properties:

* Respond to prospects instantly (24/7)
* Capture and score leads automatically
* Schedule tours without manual intervention
* Generate content at scale
* Analyze competitor intelligence
* Optimize marketing performance

Learn more at https://p11creative.com

= Support =

* Email: support@p11creative.com
* Documentation: https://p11creative.com/docs/lumaleasing
* Dashboard: https://p11platform.vercel.app

= Development =

* GitHub: https://github.com/p11creative/lumaleasing-wordpress
* Issues: https://github.com/p11creative/lumaleasing-wordpress/issues




