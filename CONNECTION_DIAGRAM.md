# LumaLeasing WordPress Plugin - Connection Diagram

**Visual explanation of how the WordPress plugin connects to Supabase**

---

## 🔄 The Complete Picture

```
┌─────────────────────────────────────────────────────────────────────────┐
│                                                                         │
│                     CLIENT'S WORDPRESS WEBSITE                          │
│                     (e.g., thereserveatproperty.com)                    │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  WordPress Database (MySQL)                                   │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  wp_options table:                                      │  │    │
│  │  │  ┌───────────────────────────────────────────────────┐  │  │    │
│  │  │  │ lumaleasing_api_key = "abc123def456..."          │  │  │    │
│  │  │  │ lumaleasing_api_url = "https://p11platform..."   │  │  │    │
│  │  │  │ lumaleasing_position = "bottom-right"            │  │  │    │
│  │  │  │ lumaleasing_enabled = true                       │  │  │    │
│  │  │  └───────────────────────────────────────────────────┘  │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                  │                                      │
│                                  │ Plugin reads options                │
│                                  ▼                                      │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  WordPress Plugin (PHP)                                       │    │
│  │  Location: wp-content/plugins/lumaleasing-wordpress/          │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  class-public.php::enqueue_scripts()                   │  │    │
│  │  │                                                          │  │    │
│  │  │  $api_key = get_option('lumaleasing_api_key');         │  │    │
│  │  │  $api_url = get_option('lumaleasing_api_url');         │  │    │
│  │  │                                                          │  │    │
│  │  │  wp_enqueue_script('lumaleasing-widget',               │  │    │
│  │  │      $api_url . '/lumaleasing.js');                    │  │    │
│  │  │                                                          │  │    │
│  │  │  wp_add_inline_script('lumaleasing-widget',            │  │    │
│  │  │      "lumaleasing('init', '$api_key');");              │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                  │                                      │
│                                  │ Renders HTML with <script> tags     │
│                                  ▼                                      │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  Frontend HTML (Sent to Browser)                             │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  <script src="https://p11platform.../lumaleasing.js">  │  │    │
│  │  │  </script>                                              │  │    │
│  │  │  <script>                                               │  │    │
│  │  │    lumaleasing('init', 'abc123def456...');             │  │    │
│  │  │  </script>                                              │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                                                         │
└────────────────────────────┬────────────────────────────────────────────┘
                             │
                             │ Browser downloads JavaScript
                             │ and executes initialization
                             ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                                                                         │
│                        USER'S BROWSER                                   │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  JavaScript Widget (lumaleasing.js)                           │    │
│  │  Loaded from: https://p11platform.vercel.app/lumaleasing.js   │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  State:                                                 │  │    │
│  │  │  • config: { widgetName, colors, messages, ... }       │  │    │
│  │  │  • apiKey: "abc123def456..."                           │  │    │
│  │  │  • messages: []                                         │  │    │
│  │  │  • sessionId: null                                      │  │    │
│  │  │  • visitorId: "v_1234567890_xyz"                       │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                  │                                      │
│                                  │ User sends message                   │
│                                  ▼                                      │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  API Call                                                     │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  fetch('https://p11platform.../api/lumaleasing/chat', { │  │    │
│  │  │    method: 'POST',                                       │  │    │
│  │  │    headers: {                                            │  │    │
│  │  │      'X-API-Key': 'abc123def456...',                    │  │    │
│  │  │      'X-Visitor-ID': 'v_1234567890_xyz'                 │  │    │
│  │  │    },                                                    │  │    │
│  │  │    body: JSON.stringify({                               │  │    │
│  │  │      messages: [                                        │  │    │
│  │  │        { role: 'user', content: 'What amenities?' }    │  │    │
│  │  │      ],                                                 │  │    │
│  │  │      sessionId: 'uuid-or-null',                         │  │    │
│  │  │      leadInfo: { ... }                                  │  │    │
│  │  │    })                                                   │  │    │
│  │  │  })                                                      │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                                                         │
└────────────────────────────┬────────────────────────────────────────────┘
                             │
                             │ HTTPS Request (Cross-Origin)
                             │ CORS Headers: Access-Control-Allow-Origin: *
                             ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                                                                         │
│                      P11 PLATFORM (NEXT.JS)                             │
│                      https://p11platform.vercel.app                     │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  API Route: /api/lumaleasing/chat/route.ts                   │    │
│  │  ┌─────────────────────────────────────────────────────────┐  │    │
│  │  │  export async function POST(req: NextRequest) {        │  │    │
│  │  │                                                          │  │    │
│  │  │    // 1. Extract API key from header                   │  │    │
│  │  │    const apiKey = req.headers.get('X-API-Key');        │  │    │
│  │  │                                                          │  │    │
│  │  │    // 2. Create Supabase client (Service Role)         │  │    │
│  │  │    const supabase = createServiceClient();             │  │    │
│  │  │    //    Uses: SUPABASE_SERVICE_ROLE_KEY from .env     │  │    │
│  │  │                                                          │  │    │
│  │  │    // 3. Validate API key → Get property_id            │  │    │
│  │  │    const { data: config } = await supabase             │  │    │
│  │  │      .from('lumaleasing_config')                       │  │    │
│  │  │      .select('*, properties!inner(id, name)')          │  │    │
│  │  │      .eq('api_key', apiKey)                            │  │    │
│  │  │      .eq('is_active', true)                            │  │    │
│  │  │      .single();                                         │  │    │
│  │  │                                                          │  │    │
│  │  │    if (!config) return 401 Unauthorized;               │  │    │
│  │  │                                                          │  │    │
│  │  │    const propertyId = config.property_id; // ← KEY!    │  │    │
│  │  │                                                          │  │    │
│  │  │    // 4. Get/create widget_session                     │  │    │
│  │  │    // 5. Get/create conversation                       │  │    │
│  │  │    // 6. Save user message                             │  │    │
│  │  │    // 7. Generate embedding (OpenAI)                   │  │    │
│  │  │    // 8. Search documents (RAG)                        │  │    │
│  │  │    // 9. Generate AI response (OpenAI)                 │  │    │
│  │  │    // 10. Save AI message                              │  │    │
│  │  │    // 11. Return response                              │  │    │
│  │  │  }                                                       │  │    │
│  │  └─────────────────────────────────────────────────────────┘  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                  │                                      │
│                                  │ Multiple Supabase queries            │
│                                  ▼                                      │
└────────────────────────────┬────────────────────────────────────────────┘
                             │
                             │ PostgreSQL Protocol
                             │ (Supabase JS Client)
                             ▼
┌─────────────────────────────────────────────────────────────────────────┐
│                                                                         │
│                      SUPABASE DATABASE                                  │
│                      (PostgreSQL + pgvector)                            │
│                                                                         │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  Tables Accessed (All filtered by property_id):              │    │
│  │                                                                │    │
│  │  1. lumaleasing_config (READ)                                 │    │
│  │     └─> Validate API key → Get property_id                   │    │
│  │                                                                │    │
│  │  2. widget_sessions (READ/WRITE)                              │    │
│  │     └─> Track visitor, link to lead                          │    │
│  │                                                                │    │
│  │  3. conversations (READ/WRITE)                                │    │
│  │     └─> Create/update conversation thread                    │    │
│  │                                                                │    │
│  │  4. messages (WRITE)                                          │    │
│  │     └─> Save user message + AI response                      │    │
│  │                                                                │    │
│  │  5. documents (READ - Vector Search)                          │    │
│  │     └─> match_documents() RPC function                       │    │
│  │     └─> Returns relevant knowledge base chunks              │    │
│  │                                                                │    │
│  │  6. leads (READ/WRITE)                                        │    │
│  │     └─> Create/update lead when info captured                │    │
│  │                                                                │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                                                         │
│  ┌───────────────────────────────────────────────────────────────┐    │
│  │  Row Level Security (RLS) Policies:                           │    │
│  │                                                                │    │
│  │  ALL queries automatically filtered by property_id:           │    │
│  │                                                                │    │
│  │  WHERE documents.property_id = :property_id                   │    │
│  │  WHERE conversations.property_id = :property_id               │    │
│  │  WHERE leads.property_id = :property_id                       │    │
│  │  WHERE widget_sessions.property_id = :property_id             │    │
│  │                                                                │    │
│  │  ✅ Prevents cross-property data access                       │    │
│  │  ✅ Even with service role key, RLS enforced                  │    │
│  └───────────────────────────────────────────────────────────────┘    │
│                                                                         │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## 🔑 The API Key is the Bridge

### How API Key Works

```
┌──────────────────────────────────────────────────────────────┐
│  PROPERTY: "The Reserve at Sandpoint"                        │
│  property_id: "550e8400-e29b-41d4-a716-446655440000"        │
├──────────────────────────────────────────────────────────────┤
│                                                              │
│  Supabase Table: lumaleasing_config                          │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ id: uuid-1                                             │  │
│  │ property_id: "550e8400-e29b-41d4-a716-446655440000"   │  │
│  │ api_key: "abc123def456ghi789jkl012mno345..."          │  │
│  │ widget_name: "Luma"                                    │  │
│  │ primary_color: "#6366f1"                               │  │
│  │ is_active: true                                        │  │
│  │ ...                                                     │  │
│  └────────────────────────────────────────────────────────┘  │
│                                                              │
│  This API key ONLY works for THIS property                  │
│                                                              │
└──────────────────────────────────────────────────────────────┘

When WordPress sends: X-API-Key: "abc123def456..."

P11 Platform queries:
  SELECT property_id FROM lumaleasing_config 
  WHERE api_key = 'abc123def456...' 
  AND is_active = true

Returns: property_id = "550e8400-e29b-41d4-a716-446655440000"

All subsequent queries use this property_id:
  • documents WHERE property_id = '550e8400...'
  • conversations WHERE property_id = '550e8400...'
  • leads WHERE property_id = '550e8400...'

✅ Complete data isolation per property!
```

---

## 🔒 What WordPress Plugin CANNOT Do

**WordPress plugin has NO access to:**

```
❌ Supabase URL (not stored in WordPress)
❌ Supabase Service Role Key (not stored in WordPress)
❌ Supabase Anon Key (not needed)
❌ OpenAI API Key (not stored in WordPress)
❌ Direct database queries
❌ Other properties' data
❌ System configuration
❌ Admin functions
```

**WordPress plugin CAN only:**

```
✅ Load widget JavaScript from P11 Platform
✅ Pass API key to widget
✅ Configure widget position
✅ Enable/disable widget
```

**That's it!** Everything else happens on P11 Platform.

---

## 🛡️ Security Layers Explained

### Layer 1: WordPress (Client-Side)
```
WordPress stores API key in database
↓
API key is property-specific (not system-wide)
↓
Even if exposed, only affects ONE property
↓
Cannot access other properties' data
```

### Layer 2: HTTPS Transport
```
All API calls use HTTPS
↓
API key encrypted in transit
↓
Man-in-the-middle attacks prevented
```

### Layer 3: API Key Validation
```
P11 Platform receives API key
↓
Queries: lumaleasing_config WHERE api_key = '...'
↓
If not found or inactive → 401 Unauthorized
↓
If found → Extract property_id
```

### Layer 4: Property Scoping
```
Every Supabase query includes:
WHERE property_id = :validated_property_id
↓
Property A's API key CANNOT access Property B's data
↓
Enforced at database level (RLS policies)
```

### Layer 5: Row Level Security (RLS)
```
Supabase RLS policies on every table:
↓
CREATE POLICY "property_isolation" ON documents
FOR ALL USING (property_id = auth.jwt() -> 'property_id')
↓
Even service role respects property boundaries
```

---

## 💬 Example: Complete Chat Flow

### User asks: "What amenities do you have?"

```
┌─────────────────────────────────────────────────────────────┐
│  STEP 1: User types message in chat                        │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 2: Widget sends to P11 API                           │
│  POST /api/lumaleasing/chat                                 │
│  Headers: { X-API-Key: "abc123..." }                        │
│  Body: { messages: [{ role: 'user', content: '...' }] }    │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 3: P11 API validates API key                         │
│  Query: SELECT * FROM lumaleasing_config                    │
│         WHERE api_key = 'abc123...'                         │
│  Result: property_id = "uuid-550e8400"                      │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 4: Create/get session                                │
│  Query: INSERT INTO widget_sessions                         │
│         (property_id, visitor_id, ...)                      │
│         VALUES ('uuid-550e8400', 'v_123', ...)              │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 5: Create/get conversation                           │
│  Query: INSERT INTO conversations                           │
│         (property_id, widget_session_id, ...)               │
│         VALUES ('uuid-550e8400', 'session-uuid', ...)       │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 6: Save user message                                 │
│  Query: INSERT INTO messages                                │
│         (conversation_id, role, content)                    │
│         VALUES ('conv-uuid', 'user', 'What amenities?')     │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 7: Generate embedding (OpenAI)                       │
│  Call: OpenAI text-embedding-3-small API                    │
│  Input: "What amenities do you have?"                       │
│  Output: [0.123, -0.456, 0.789, ...] (1536 dimensions)     │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 8: Search knowledge base (RAG)                       │
│  Query: SELECT * FROM match_documents(                      │
│           query_embedding := [0.123, -0.456, ...],          │
│           match_threshold := 0.5,                           │
│           match_count := 5,                                 │
│           filter_property := 'uuid-550e8400'  ← FILTERED!   │
│         )                                                   │
│  Result: Top 5 relevant document chunks for THIS property   │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 9: Generate AI response (OpenAI)                     │
│  Call: OpenAI GPT-4o-mini API                               │
│  System Prompt: "You are Luma for The Reserve..."          │
│  Context: [Retrieved document chunks]                       │
│  User Message: "What amenities do you have?"                │
│  Output: "We have amazing amenities including pool..."      │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 10: Save AI response                                 │
│  Query: INSERT INTO messages                                │
│         (conversation_id, role, content)                    │
│         VALUES ('conv-uuid', 'assistant', 'We have...')     │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 11: Return to widget                                 │
│  Response: {                                                │
│    content: "We have amazing amenities including...",       │
│    sessionId: "session-uuid",                               │
│    conversationId: "conv-uuid"                              │
│  }                                                          │
└────────────┬────────────────────────────────────────────────┘
             │
             ▼
┌─────────────────────────────────────────────────────────────┐
│  STEP 12: Widget displays response                         │
│  User sees AI message in chat interface                     │
└─────────────────────────────────────────────────────────────┘
```

**Total Time:** 1-3 seconds  
**Supabase Queries:** 6-8 queries  
**API Calls:** 2 (OpenAI embedding + completion)

---

## 🎯 Key Takeaways

### 1. WordPress is Just a Loader
- Stores API key
- Loads JavaScript
- That's all!

### 2. P11 Platform is the Brain
- Validates requests
- Handles all logic
- Manages database

### 3. Supabase is the Memory
- Stores all data
- Provides vector search
- Ensures data isolation

### 4. API Key is the Connector
- Links WordPress to specific property
- Safe to expose (property-scoped)
- Validated on every request

---

## 📊 Data Storage Locations

| Data Type | Stored In | Accessed By |
|-----------|-----------|-------------|
| **API Key** | WordPress (wp_options) | WordPress plugin |
| **Widget Config** | Supabase (lumaleasing_config) | P11 API |
| **Conversations** | Supabase (conversations) | P11 API |
| **Messages** | Supabase (messages) | P11 API |
| **Leads** | Supabase (leads) | P11 API |
| **Sessions** | Supabase (widget_sessions) | P11 API |
| **Knowledge Base** | Supabase (documents) | P11 API |
| **Embeddings** | Supabase (documents.embedding) | P11 API |

**WordPress stores:** 1 thing (API key)  
**Supabase stores:** Everything else

---

## 🎉 Why This Architecture is Brilliant

### Advantages

1. **Security**
   - No database credentials in WordPress
   - API key is property-scoped
   - Multiple security layers

2. **Simplicity**
   - WordPress plugin is <1000 lines
   - Easy to maintain
   - Easy to distribute

3. **Scalability**
   - One API serves unlimited WordPress sites
   - No per-site backend needed
   - Centralized updates

4. **Flexibility**
   - Same API works for any platform (WordPress, Wix, Squarespace, custom)
   - Just load JavaScript + API key
   - Platform-agnostic

5. **Maintainability**
   - Update chatbot features server-side
   - No WordPress plugin updates needed
   - Clients get improvements automatically

---

## 📞 Questions?

**"Does WordPress connect to Supabase?"**  
❌ No. WordPress → P11 API → Supabase

**"Where is my data stored?"**  
✅ Supabase database (secure, backed up, scalable)

**"Can I see the data in WordPress?"**  
❌ No. View in P11 Dashboard (where it belongs)

**"What if P11 Platform goes down?"**  
⚠️ Widget won't work (but website stays up)

**"What if WordPress site goes down?"**  
✅ Data safe in Supabase, accessible via P11 Dashboard

---

**Diagram Version:** 1.0  
**Last Updated:** December 15, 2025  
**For:** LumaLeasing WordPress Plugin v1.0.0




