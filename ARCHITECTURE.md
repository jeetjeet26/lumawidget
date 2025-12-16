# LumaLeasing WordPress Plugin - Architecture Documentation

**Technical architecture and data flow diagrams**

---

## 🏗️ System Architecture

### High-Level Overview

```
┌─────────────────────────────────────────────────────────────────────┐
│                         COMPLETE SYSTEM                             │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  ┌──────────────────┐         ┌──────────────────┐                │
│  │   WordPress      │         │   Next.js API    │                │
│  │   Website        │────────▶│   (P11 Platform) │                │
│  │                  │  HTTPS  │                  │                │
│  │  • Loads Widget  │         │  • Validates Key │                │
│  │  • Stores API Key│         │  • RAG Search    │                │
│  │  • Admin UI      │         │  • OpenAI Call   │                │
│  └──────────────────┘         │  • Data Storage  │                │
│                                └────────┬─────────┘                │
│                                         │                          │
│                                         ▼                          │
│                                ┌──────────────────┐                │
│                                │   Supabase DB    │                │
│                                │                  │                │
│                                │  • Config        │                │
│                                │  • Conversations │                │
│                                │  • Leads         │                │
│                                │  • Knowledge Base│                │
│                                └──────────────────┘                │
│                                                                     │
└─────────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Request Flow Diagram

### User Sends Chat Message

```
┌─────────────┐
│   Browser   │
│  (Prospect) │
└──────┬──────┘
       │ 1. Clicks chat button
       ▼
┌─────────────────────────────┐
│  WordPress Frontend         │
│  • Loaded: lumaleasing.js   │
│  • Has: API key             │
└──────┬──────────────────────┘
       │ 2. Widget initialized
       ▼
┌─────────────────────────────┐
│  JavaScript Widget          │
│  (lumaleasing.js)           │
│  • Handles UI               │
│  • Manages state            │
└──────┬──────────────────────┘
       │ 3. fetch('/api/lumaleasing/chat')
       │    Headers: { X-API-Key: '...' }
       │    Body: { messages: [...] }
       ▼
┌─────────────────────────────┐
│  P11 Platform API           │
│  (Next.js Route Handlers)   │
│  ┌─────────────────────────┐│
│  │ 1. Extract API key      ││
│  │ 2. Query Supabase:      ││
│  │    lumaleasing_config   ││
│  │ 3. Validate & get       ││
│  │    property_id          ││
│  │ 4. Create/get session   ││
│  │ 5. Save user message    ││
│  │ 6. Generate embedding   ││
│  │ 7. Search documents     ││
│  │    (vector search)      ││
│  │ 8. Call OpenAI API      ││
│  │ 9. Save AI response     ││
│  │ 10. Return to widget    ││
│  └─────────────────────────┘│
└──────┬──────────────────────┘
       │ Multiple Supabase queries
       ▼
┌─────────────────────────────┐
│  Supabase Database          │
│  (PostgreSQL + pgvector)    │
│  ┌─────────────────────────┐│
│  │ Tables Modified:        ││
│  │ • lumaleasing_config ®  ││
│  │ • widget_sessions (W)   ││
│  │ • conversations (W)     ││
│  │ • messages (W)          ││
│  │ • documents ®           ││
│  │ • leads (W)             ││
│  └─────────────────────────┘│
└──────┬──────────────────────┘
       │ Data returned
       ▼
┌─────────────────────────────┐
│  Response Chain             │
│  P11 API → Widget → Browser │
└─────────────────────────────┘
       │
       ▼
┌─────────────┐
│   Browser   │
│ (Shows AI   │
│  Response)  │
└─────────────┘
```

**Legend:**
- ® = Read operation
- W = Write operation

---

## 🗂️ WordPress Plugin Internal Structure

### Class Hierarchy

```
LumaLeasing (Main Class)
├── LumaLeasing_Loader
│   ├── Actions[] (WordPress hooks)
│   └── Filters[] (WordPress hooks)
├── LumaLeasing_i18n
│   └── load_plugin_textdomain()
├── LumaLeasing_Admin
│   ├── enqueue_styles()
│   ├── enqueue_scripts()
│   ├── add_plugin_admin_menu()
│   ├── register_settings()
│   └── display_plugin_admin_page()
├── LumaLeasing_Public
│   └── enqueue_scripts()
│       ├── Checks if enabled
│       ├── Gets API key & URL
│       ├── Loads lumaleasing.js from P11 Platform
│       └── Initializes widget with config
├── LumaLeasing_Shortcode
│   └── render($atts)
├── LumaLeasing_Widget (extends WP_Widget)
│   ├── widget() - Frontend display
│   ├── form() - Admin form
│   └── update() - Save widget settings
└── LumaLeasing_API_Validator
    └── test_connection() - AJAX handler
```

---

## 🔐 Security Architecture

### Authentication Flow

```
┌──────────────────────────────────────────────────────────┐
│  WORDPRESS SIDE                                          │
├──────────────────────────────────────────────────────────┤
│                                                          │
│  wp_options table:                                       │
│  ┌────────────────────────────────────────────┐         │
│  │ lumaleasing_api_key: "abc123def456..."    │         │
│  │ lumaleasing_api_url: "https://p11..."     │         │
│  └────────────────────────────────────────────┘         │
│                         │                                │
│                         │ Loaded into JavaScript         │
│                         ▼                                │
│  Widget sends: X-API-Key header                          │
│                                                          │
└────────────────────────┬─────────────────────────────────┘
                         │ HTTPS Request
                         ▼
┌──────────────────────────────────────────────────────────┐
│  P11 PLATFORM SIDE                                       │
├──────────────────────────────────────────────────────────┤
│                                                          │
│  /api/lumaleasing/chat route:                            │
│  ┌────────────────────────────────────────────┐         │
│  │ 1. Extract: req.headers.get('X-API-Key')  │         │
│  │                                            │         │
│  │ 2. Query Supabase:                         │         │
│  │    SELECT * FROM lumaleasing_config       │         │
│  │    WHERE api_key = 'abc123def456...'      │         │
│  │    AND is_active = true                   │         │
│  │                                            │         │
│  │ 3. If found:                               │         │
│  │    ✅ Valid! Get property_id              │         │
│  │    Continue processing...                 │         │
│  │                                            │         │
│  │ 4. If not found:                           │         │
│  │    ❌ Return 401 Unauthorized             │         │
│  └────────────────────────────────────────────┘         │
│                         │                                │
│                         ▼                                │
│  All subsequent queries filtered by property_id          │
│                                                          │
└──────────────────────────────────────────────────────────┘
```

### Data Isolation

```
Property A's API Key
        ↓
Only accesses Property A's data:
├── Property A's documents (knowledge base)
├── Property A's conversations
├── Property A's leads
├── Property A's widget config
└── Property A's sessions

❌ CANNOT access:
├── Property B's data
├── Property C's data
├── Admin functions
├── Other organizations
└── System settings
```

---

## 💾 Data Storage Locations

### WordPress Database (wp_options table)

```sql
-- Only configuration data
option_name                  | option_value
-----------------------------+---------------------------
lumaleasing_api_key          | abc123def456...
lumaleasing_api_url          | https://p11platform...
lumaleasing_position         | bottom-right
lumaleasing_enabled          | 1
```

**What WordPress DOES store:**
- ✅ API key (public-safe token)
- ✅ API URL
- ✅ User preferences (position, enabled)

**What WordPress DOES NOT store:**
- ❌ Conversations
- ❌ Lead information
- ❌ Session data
- ❌ Analytics
- ❌ Knowledge base content

---

### Supabase Database (P11 Platform)

**Tables Used:**

```sql
-- Widget configuration (1 row per property)
lumaleasing_config
├── id (uuid)
├── property_id (uuid) ← Property isolation
├── api_key (text) ← Validated by WordPress plugin
├── widget_name, colors, messages
└── business_hours, timezone

-- Visitor sessions (many per property)
widget_sessions
├── id (uuid)
├── property_id (uuid) ← Property isolation
├── visitor_id (text)
├── lead_id (uuid, nullable)
├── message_count, last_activity_at
└── user_agent, referrer_url

-- Conversations (many per property)
conversations
├── id (uuid)
├── property_id (uuid) ← Property isolation
├── lead_id (uuid, nullable)
├── widget_session_id (uuid)
├── channel ('widget')
└── is_human_mode, human_agent_id

-- Messages (many per conversation)
messages
├── id (uuid)
├── conversation_id (uuid)
├── role ('user' | 'assistant')
├── content (text)
└── created_at

-- Knowledge base (many per property)
documents
├── id (uuid)
├── property_id (uuid) ← Property isolation
├── content (text)
├── embedding (vector) ← For RAG search
└── metadata (jsonb)

-- Leads (many per property)
leads
├── id (uuid)
├── property_id (uuid) ← Property isolation
├── first_name, last_name, email, phone
├── source ('LumaLeasing Widget')
├── status, score, score_bucket
└── created_at, updated_at
```

---

## 🌐 Network Topology

### Production Environment

```
┌─────────────────────────────────────────────────────────────┐
│  CLIENT'S WORDPRESS SITE                                    │
│  Domain: clientproperty.com                                 │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  WordPress (PHP)                                    │   │
│  │  • Plugin files in wp-content/plugins/              │   │
│  │  • Settings in wp_options table                    │   │
│  └─────────────────────────────────────────────────────┘   │
│                           │                                 │
│                           │ Loads JavaScript                │
│                           ▼                                 │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  Browser (JavaScript)                             │   │
│  │  • lumaleasing.js loaded from P11 Platform        │   │
│  │  • Makes API calls with X-API-Key header          │   │
│  └─────────────────────────────────────────────────────┘   │
└──────────────────────────┬──────────────────────────────────┘
                           │ HTTPS API Requests
                           │ (Cross-Origin, CORS enabled)
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  P11 PLATFORM (NEXT.JS)                                     │
│  Domain: p11platform.vercel.app                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  Next.js App                                        │   │
│  │  ├── /api/lumaleasing/chat (POST)                  │   │
│  │  ├── /api/lumaleasing/config (GET)                 │   │
│  │  ├── /api/lumaleasing/lead (POST)                  │   │
│  │  └── /api/lumaleasing/tours (GET/POST)             │   │
│  │                                                      │   │
│  │  /public/lumaleasing.js                            │   │
│  │  • Widget JavaScript (standalone)                  │   │
│  └─────────────────────────────────────────────────────┘   │
│                           │                                 │
│                           │ Supabase Client (Service Role)  │
│                           ▼                                 │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  Supabase SDK                                       │   │
│  │  • createClient(URL, SERVICE_ROLE_KEY)             │   │
│  │  • All database operations                         │   │
│  └─────────────────────────────────────────────────────┘   │
└──────────────────────────┬──────────────────────────────────┘
                           │ PostgreSQL Protocol
                           ▼
┌─────────────────────────────────────────────────────────────┐
│  SUPABASE (DATABASE)                                        │
│  Domain: project.supabase.co                                │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  PostgreSQL Database                                │   │
│  │  ├── lumaleasing_config                            │   │
│  │  ├── widget_sessions                               │   │
│  │  ├── conversations                                  │   │
│  │  ├── messages                                       │   │
│  │  ├── documents (with pgvector)                     │   │
│  │  └── leads                                          │   │
│  └─────────────────────────────────────────────────────┘   │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  Row Level Security (RLS)                          │   │
│  │  • property_id filtering                           │   │
│  │  • Prevents cross-property access                  │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

---

## 📁 WordPress Plugin File Structure

```
lumaleasing-wordpress/
│
├── lumaleasing.php                 # Main plugin entry point
│   ├── Defines constants (VERSION, PLUGIN_DIR, etc.)
│   ├── Registers activation/deactivation hooks
│   └── Instantiates LumaLeasing class
│
├── uninstall.php                   # Runs on plugin deletion
│   └── Removes all wp_options entries
│
├── includes/                       # Core functionality
│   ├── class-lumaleasing.php       # Main orchestrator
│   │   ├── Loads all dependencies
│   │   ├── Sets up i18n
│   │   ├── Registers admin hooks
│   │   ├── Registers public hooks
│   │   └── Runs loader
│   │
│   ├── class-loader.php            # Hook manager
│   │   ├── Stores actions[]
│   │   ├── Stores filters[]
│   │   └── Registers with WordPress
│   │
│   ├── class-i18n.php              # Translations
│   │   └── load_plugin_textdomain()
│   │
│   ├── class-activator.php         # On activation
│   │   └── Sets default options
│   │
│   ├── class-deactivator.php       # On deactivation
│   │   └── Clears transients
│   │
│   ├── class-public.php            # Frontend loader
│   │   └── enqueue_scripts()
│   │       ├── Checks if enabled
│   │       ├── Gets API key
│   │       ├── Enqueues lumaleasing.js
│   │       └── Adds inline initialization
│   │
│   ├── class-shortcode.php         # [lumaleasing]
│   │   └── render($atts)
│   │
│   ├── class-widget.php            # WP_Widget subclass
│   │   ├── widget() - Display
│   │   ├── form() - Admin form
│   │   └── update() - Save settings
│   │
│   └── class-api-validator.php     # AJAX tester
│       └── test_connection()
│           ├── Validates nonce
│           ├── Checks capabilities
│           ├── Makes HTTP request
│           └── Returns JSON response
│
├── admin/                          # Admin interface
│   ├── class-admin.php             # Admin controller
│   │   ├── enqueue_styles()
│   │   ├── enqueue_scripts()
│   │   ├── add_plugin_admin_menu()
│   │   ├── register_settings()
│   │   └── display_plugin_admin_page()
│   │
│   ├── views/
│   │   └── admin-page.php          # Settings page HTML
│   │       ├── Configuration form
│   │       ├── API key input
│   │       ├── Test connection button
│   │       ├── Status indicator
│   │       └── Resource links
│   │
│   ├── css/
│   │   └── admin-styles.css        # Admin styling
│   │       ├── Card layouts
│   │       ├── Form styling
│   │       ├── Status indicators
│   │       └── Responsive design
│   │
│   └── js/
│       └── admin-scripts.js        # Admin JavaScript
│           ├── Toggle API key visibility
│           ├── Test connection (AJAX)
│           ├── Copy embed code
│           └── Update status UI
│
├── languages/                      # Translations
│   └── lumaleasing.pot             # Translation template
│
└── docs/                           # Documentation
    ├── INSTALLATION.md
    ├── DEVELOPER.md
    └── TROUBLESHOOTING.md
```

---

## 🔌 API Integration Details

### Endpoints Used by Plugin

#### 1. Configuration Endpoint

**Request:**
```http
GET /api/lumaleasing/config
Host: p11platform.vercel.app
X-API-Key: abc123def456...
```

**Response:**
```json
{
  "config": {
    "widgetName": "Luma",
    "primaryColor": "#6366f1",
    "secondaryColor": "#8b5cf6",
    "logoUrl": "https://...",
    "welcomeMessage": "Hello! How can I help you today?",
    "offlineMessage": "We're currently offline...",
    "autoPopupDelay": 30,
    "requireEmailBeforeChat": false,
    "collectName": true,
    "collectEmail": true,
    "collectPhone": true,
    "leadCapturePrompt": "Can I get your contact info?",
    "toursEnabled": true,
    "propertyName": "The Reserve at Sandpoint"
  },
  "isOnline": true,
  "businessHours": {
    "monday": { "start": "09:00", "end": "18:00" },
    "tuesday": { "start": "09:00", "end": "18:00" },
    ...
  },
  "timezone": "America/Chicago"
}
```

**Used by:** Plugin Test Connection, Widget initialization

---

#### 2. Chat Endpoint

**Request:**
```http
POST /api/lumaleasing/chat
Host: p11platform.vercel.app
Content-Type: application/json
X-API-Key: abc123def456...
X-Visitor-ID: v_1234567890_abc

{
  "messages": [
    { "role": "user", "content": "What amenities do you have?" }
  ],
  "sessionId": "uuid-or-null",
  "leadInfo": {
    "first_name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "phone": "555-1234"
  }
}
```

**Response:**
```json
{
  "content": "We have amazing amenities including...",
  "sessionId": "uuid-123",
  "conversationId": "uuid-456",
  "shouldPromptLeadCapture": false,
  "wantsTour": true
}
```

**Used by:** Widget when user sends chat message

---

## 🔄 State Management

### Widget State (JavaScript)

```javascript
// Managed in lumaleasing.js (on P11 Platform)
{
  config: { /* widget configuration */ },
  isOpen: false,                      // Chat window open/closed
  messages: [],                       // Chat history
  sessionId: 'uuid',                  // Persistent session
  conversationId: 'uuid',             // CRM conversation
  leadCaptured: false,                // Lead info collected
  leadInfo: { firstName, lastName, email, phone },
  isTyping: false,                    // AI is responding
  visitorId: 'v_123_abc'             // Anonymous visitor tracking
}
```

### WordPress State (PHP)

```php
// Stored in wp_options table
get_option('lumaleasing_api_key');      // string
get_option('lumaleasing_api_url');      // string (URL)
get_option('lumaleasing_position');     // 'bottom-right' | 'bottom-left'
get_option('lumaleasing_enabled');      // boolean
get_option('lumaleasing_version');      // string (semver)

// Transients (cached, expires after 5 minutes)
get_transient('lumaleasing_config_cache');        // API config response
get_transient('lumaleasing_connection_status');   // Last test result
```

---

## 🧩 Third-Party Dependencies

### WordPress Dependencies

| Dependency | Version | Purpose |
|-----------|---------|---------|
| WordPress Core | 5.8+ | Platform foundation |
| jQuery | 3.x | Admin JavaScript (bundled with WP) |
| Dashicons | - | Admin UI icons (bundled with WP) |

### External Dependencies

| Dependency | Purpose | Hosted By |
|-----------|---------|-----------|
| `lumaleasing.js` | Widget JavaScript | P11 Platform |
| P11 Platform API | Backend processing | Vercel |
| Supabase | Database | Supabase Cloud |
| OpenAI API | AI responses | OpenAI (called by P11 API) |

**Note:** Plugin has NO npm or composer dependencies. Pure PHP WordPress plugin.

---

## ⚡ Performance Characteristics

### Load Time Impact

**Page Load:**
- Plugin PHP execution: <5ms (just enqueues script)
- JavaScript download: ~25KB (async, non-blocking)
- Widget initialization: <50ms
- **Total impact:** <100ms, non-blocking

**API Response Time:**
- Config fetch: ~200ms (cached for 5 min)
- Chat response: 1-3 seconds (OpenAI processing)
- Lead capture: ~300ms
- Tour booking: ~400ms

### Caching Strategy

```
┌──────────────────────────────────────┐
│  WordPress Transient Cache          │
│  (Reduces API calls)                │
├──────────────────────────────────────┤
│                                      │
│  lumaleasing_config_cache            │
│  • Stores: Widget configuration     │
│  • Duration: 5 minutes               │
│  • Reduces: Config API calls         │
│                                      │
│  When cache exists:                  │
│  • No API call needed                │
│  • Widget loads instantly            │
│                                      │
│  When cache expires:                 │
│  • Widget fetches fresh config       │
│  • Cache updated                     │
│                                      │
└──────────────────────────────────────┘
```

---

## 🔍 Debugging Architecture

### Debug Points

```
1. WordPress Plugin Activation
   └─> class-activator.php::activate()
       └─> Sets default options

2. Frontend Page Load
   └─> class-public.php::enqueue_scripts()
       ├─> Checks if enabled
       ├─> Gets API key
       └─> Enqueues JavaScript

3. JavaScript Widget Loads
   └─> lumaleasing.js (from P11 Platform)
       ├─> Fetches config (GET /api/lumaleasing/config)
       ├─> Initializes UI
       └─> Ready for user interaction

4. User Sends Message
   └─> Widget JavaScript
       └─> POST /api/lumaleasing/chat
           └─> P11 API Route
               ├─> Validates API key
               ├─> Queries Supabase
               ├─> Calls OpenAI
               ├─> Saves to database
               └─> Returns response

5. Admin Tests Connection
   └─> admin-scripts.js::testConnection()
       └─> AJAX: lumaleasing_test_connection
           └─> class-api-validator.php::test_connection()
               ├─> Validates nonce
               ├─> Makes HTTP request
               └─> Returns JSON
```

### Error Handling

```
Error at WordPress Plugin:
├─> Log to debug.log (if WP_DEBUG enabled)
├─> Show admin notice
└─> Return gracefully (don't break site)

Error at JavaScript Widget:
├─> Console.error() for developers
├─> Show user-friendly message in chat
└─> Track error (if analytics enabled)

Error at P11 API:
├─> Log to server logs
├─> Return appropriate HTTP status code
└─> Return error JSON with message

Error at Supabase:
├─> Caught by P11 API
├─> Logged for monitoring
└─> Fallback behavior (graceful degradation)
```

---

## 🔒 Security Layers

```
┌────────────────────────────────────────────────────────────┐
│  LAYER 1: WordPress Security                               │
├────────────────────────────────────────────────────────────┤
│  • Nonce verification for AJAX requests                    │
│  • Capability checks (manage_options)                      │
│  • Input sanitization (sanitize_text_field, esc_url_raw)  │
│  • Output escaping (esc_html, esc_attr, esc_js)           │
└────────────────────┬───────────────────────────────────────┘
                     │
┌────────────────────▼───────────────────────────────────────┐
│  LAYER 2: HTTPS Transport                                  │
├────────────────────────────────────────────────────────────┤
│  • All API requests over HTTPS                             │
│  • API key encrypted in transit                            │
│  • Certificate validation                                  │
└────────────────────┬───────────────────────────────────────┘
                     │
┌────────────────────▼───────────────────────────────────────┐
│  LAYER 3: API Key Validation                               │
├────────────────────────────────────────────────────────────┤
│  • API key validated against lumaleasing_config table      │
│  • Must match and be active                                │
│  • Property ID extracted for scoping                       │
└────────────────────┬───────────────────────────────────────┘
                     │
┌────────────────────▼───────────────────────────────────────┐
│  LAYER 4: Row Level Security (RLS)                         │
├────────────────────────────────────────────────────────────┤
│  • All queries filtered by property_id                     │
│  • Policies prevent cross-property access                  │
│  • Service role still respects RLS policies                │
└────────────────────────────────────────────────────────────┘
```

---

## 🎯 Plugin Lifecycle

### Installation & Activation

```
1. User uploads lumaleasing-wordpress.zip
        ↓
2. WordPress extracts to wp-content/plugins/lumaleasing-wordpress/
        ↓
3. User clicks "Activate"
        ↓
4. WordPress runs: register_activation_hook()
        ↓
5. class-activator.php::activate() executes
        ↓
6. Default options added to wp_options:
   • lumaleasing_api_key: ''
   • lumaleasing_api_url: 'https://p11platform.vercel.app'
   • lumaleasing_position: 'bottom-right'
   • lumaleasing_enabled: true
   • lumaleasing_version: '1.0.0'
        ↓
7. Plugin active, ready for configuration
```

### Runtime Execution

```
Frontend Page Load:
├─> WordPress loads (wp-load.php)
├─> Plugins loaded (wp-settings.php)
├─> Our plugin instantiated (lumaleasing.php)
├─> Hooks registered (class-loader.php)
├─> wp_enqueue_scripts fires
├─> class-public.php::enqueue_scripts() executes
│   ├─> Check if enabled
│   ├─> Get API key & URL
│   ├─> wp_enqueue_script('lumaleasing-widget')
│   └─> wp_add_inline_script() for initialization
├─> WordPress renders page
├─> Browser receives HTML with <script> tags
├─> Browser downloads lumaleasing.js
└─> Widget initializes

Admin Page Load:
├─> admin_enqueue_scripts fires
├─> class-admin.php::enqueue_styles() executes
├─> class-admin.php::enqueue_scripts() executes
├─> Settings page renders (admin-page.php)
└─> Admin can configure plugin
```

### Deactivation & Uninstall

```
Deactivation:
├─> User clicks "Deactivate"
├─> register_deactivation_hook() fires
├─> class-deactivator.php::deactivate() executes
├─> Transients cleared
└─> Plugin inactive (options preserved)

Uninstall:
├─> User clicks "Delete"
├─> WordPress confirms
├─> uninstall.php executes
├─> All wp_options removed
├─> All transients removed
├─> Plugin files deleted
└─> Complete cleanup

Note: Supabase data NOT deleted (belongs to P11 Platform)
```

---

## 🌐 Multi-Tenancy Architecture

### Property Isolation

```
┌─────────────────────────────────────────────────┐
│  PROPERTY A                                     │
│  Domain: propertyA.com                          │
│  ┌─────────────────────────────────────────┐   │
│  │ WordPress Plugin                        │   │
│  │ API Key: KEY_AAA                        │   │
│  └────────────┬────────────────────────────┘   │
│               │                                 │
└───────────────┼─────────────────────────────────┘
                │
                ├─────────────────────────┐
                │                         │
┌───────────────▼─────────────────────┐  │
│  PROPERTY B                         │  │
│  Domain: propertyB.com              │  │
│  ┌─────────────────────────────┐   │  │
│  │ WordPress Plugin            │   │  │
│  │ API Key: KEY_BBB            │   │  │
│  └────────────┬────────────────┘   │  │
│               │                     │  │
└───────────────┼─────────────────────┘  │
                │                         │
                ▼                         ▼
┌─────────────────────────────────────────────────┐
│  P11 PLATFORM (Shared)                          │
│  ┌─────────────────────────────────────────┐   │
│  │ API Validates Keys:                     │   │
│  │ KEY_AAA → property_id_A                 │   │
│  │ KEY_BBB → property_id_B                 │   │
│  └─────────────────────────────────────────┘   │
└─────────────────────┬───────────────────────────┘
                      │
                      ▼
┌─────────────────────────────────────────────────┐
│  SUPABASE (Shared Database)                     │
│  ┌──────────────────┐  ┌──────────────────┐    │
│  │ Property A Data  │  │ Property B Data  │    │
│  │ (property_id_A)  │  │ (property_id_B)  │    │
│  │                  │  │                  │    │
│  │ • 10 documents   │  │ • 8 documents    │    │
│  │ • 19 convos      │  │ • 11 convos      │    │
│  │ • 50 messages    │  │ • 30 messages    │    │
│  └──────────────────┘  └──────────────────┘    │
│                                                  │
│  RLS ensures property_id filtering              │
└─────────────────────────────────────────────────┘
```

**Key Point:** Even though multiple properties use the same P11 Platform and Supabase database, data is completely isolated by `property_id` at the database level.

---

## 📈 Scalability

### Current Capacity

**Per WordPress Site:**
- Unlimited page views
- Unlimited widget impressions
- Concurrent users: Limited by P11 Platform API

**Per Property:**
- Conversations: Unlimited (Supabase scales)
- Documents: 1000+ (recommended < 100 for performance)
- Leads: Unlimited

### Bottlenecks & Solutions

**Potential Bottleneck:** OpenAI API rate limits
**Solution:** Queuing on P11 Platform side

**Potential Bottleneck:** Supabase connection pool
**Solution:** Connection pooling, Supabase auto-scales

**Potential Bottleneck:** WordPress hosting
**Solution:** Plugin is lightweight, no server-side processing

---

## 🔧 Maintenance & Monitoring

### Health Checks

**Plugin Health:**
```php
// Add to functions.php for monitoring
function lumaleasing_health_check() {
    return [
        'plugin_active' => is_plugin_active('lumaleasing-wordpress/lumaleasing.php'),
        'api_key_set' => !empty(get_option('lumaleasing_api_key')),
        'enabled' => get_option('lumaleasing_enabled'),
        'version' => get_option('lumaleasing_version'),
    ];
}
```

**API Health:**
- Monitor response times
- Track error rates
- Alert on failures

---

## 📞 Architecture Support

**Questions about architecture?**  
Email: architecture@p11creative.com

**Want to extend the plugin?**  
See: [DEVELOPER.md](../docs/DEVELOPER.md)

---

**Last Updated:** December 15, 2025  
**Plugin Version:** 1.0.0  
**Architecture Version:** 1.0




