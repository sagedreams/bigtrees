# Plan: Post Meta vs ACF for Big Trees CMS

## Current Situation (ACF Approach)

### What We Have:
- **Custom Post Types**: `park`, `trail`, `interpretive_stop`, `facility`
- **ACF Field Groups**: 4 groups with ~50+ fields total
- **Complexity**: Field group syncing, JSON vs DB storage, REST API exposure issues

### Current Problems:
1. ACF field groups not syncing properly to database
2. Fields not visible in admin panel
3. REST API returning empty `acf` arrays
4. Complex sync logic with JSON file conflicts

---

## Alternative: Post Meta Only (No ACF)

### Core Concept
Store all data as WordPress post meta, expose via REST API using `register_rest_field()`, create custom meta boxes for admin editing.

### Advantages ✅

1. **Simplicity**
   - No ACF dependency
   - No field group syncing
   - No JSON vs DB conflicts
   - Direct post meta storage

2. **Reliability**
   - Post meta always works
   - No plugin dependencies
   - No sync issues
   - Predictable behavior

3. **REST API Control**
   - Full control over what's exposed
   - Can structure response exactly as needed
   - No dependency on "ACF to REST API" plugin

4. **Performance**
   - Direct database queries
   - No ACF overhead
   - Simpler queries

5. **Maintainability**
   - All code in one plugin
   - No external dependencies
   - Easier to debug

### Disadvantages ❌

1. **Admin UI**
   - Need to build custom meta boxes
   - No built-in field validation
   - More code to write

2. **Field Types**
   - Need to implement text, textarea, select, etc.
   - No built-in repeaters (but can use JSON)
   - No built-in relationships (but can use post IDs)

3. **Initial Setup**
   - More code to write initially
   - Need to create meta box UI

---

## Implementation Plan: Post Meta Approach

### Phase 1: Data Storage Strategy

#### Simple Fields → Post Meta
Store directly as post meta:
- `grove` → `get_post_meta($post_id, 'grove', true)`
- `distance_miles` → `get_post_meta($post_id, 'distance_miles', true)`
- `stop_number` → `get_post_meta($post_id, 'stop_number', true)`

#### Complex/Nested Data → JSON in Post Meta
Store as JSON strings, parse in frontend:
- `historical_notes` → `get_post_meta($post_id, 'historical_notes', true)` (JSON string)
- `wayfinding` → `get_post_meta($post_id, 'wayfinding', true)` (JSON string)
- `contact` → `get_post_meta($post_id, 'contact', true)` (JSON string)

#### Arrays → JSON or Serialized
- `notable_features` → JSON array in post meta
- `visitor_guidelines` → JSON array in post meta

#### Relationships → Post IDs
- `primary_trail` → Store trail post ID, query in REST API

### Phase 2: REST API Exposure

#### Method: `register_rest_field()`

```php
// Register fields for each post type
register_rest_field('interpretive_stop', 'stop_number', [
    'get_callback' => function($post) {
        return get_post_meta($post['id'], 'stop_number', true);
    },
    'update_callback' => function($value, $post) {
        return update_post_meta($post->ID, 'stop_number', $value);
    },
    'schema' => [
        'type' => 'integer',
        'description' => 'Stop number',
    ],
]);

// For complex fields (JSON)
register_rest_field('interpretive_stop', 'historical_notes', [
    'get_callback' => function($post) {
        $json = get_post_meta($post['id'], 'historical_notes', true);
        return $json ? json_decode($json, true) : null;
    },
    'schema' => [
        'type' => 'object',
        'description' => 'Historical notes (JSON)',
    ],
]);
```

#### Benefits:
- Full control over response structure
- Can flatten nested data if needed
- Can add computed fields
- No dependency on ACF plugin

### Phase 3: Admin Meta Boxes

#### Create Custom Meta Boxes

```php
// Add meta boxes for each post type
add_action('add_meta_boxes', 'bigtrees_add_meta_boxes');

function bigtrees_add_meta_boxes() {
    add_meta_box(
        'stop_details',
        'Stop Details',
        'bigtrees_stop_details_meta_box',
        'interpretive_stop',
        'normal',
        'high'
    );
}

function bigtrees_stop_details_meta_box($post) {
    $stop_number = get_post_meta($post->ID, 'stop_number', true);
    $primary_trail = get_post_meta($post->ID, 'primary_trail', true);
    // ... render form fields
}
```

#### Options for Better UI:
1. **Use WordPress native fields** (simple but functional)
2. **Use a lightweight library** like CMB2 (meta box framework)
3. **Build custom React components** (if using Gutenberg)

### Phase 4: Import Script Updates

#### Current Import (ACF):
```php
update_field('stop_number', $data['stop_number'], $post_id);
update_field('historical_notes', json_encode($data['historical_notes']), $post_id);
```

#### New Import (Post Meta):
```php
update_post_meta($post_id, 'stop_number', $data['stop_number']);
update_post_meta($post_id, 'historical_notes', json_encode($data['historical_notes']));
```

**Much simpler!**

---

## Comparison Table

| Feature | ACF Approach | Post Meta Approach |
|---------|-------------|-------------------|
| **Setup Complexity** | High (field groups, syncing) | Medium (meta boxes) |
| **Dependencies** | ACF plugin required | None |
| **REST API** | Via ACF to REST API plugin | Via `register_rest_field()` |
| **Admin UI** | Built-in, nice | Need to build |
| **Data Storage** | Post meta (via ACF) | Post meta (direct) |
| **Field Validation** | Built-in | Need to implement |
| **Relationships** | Built-in (Post Object) | Manual (store IDs) |
| **Debugging** | Complex (ACF internals) | Simple (direct queries) |
| **Maintenance** | Plugin updates, sync issues | Full control |
| **Performance** | ACF overhead | Direct queries |

---

## Recommended Approach: **Post Meta**

### Why?
1. **Headless CMS Use Case**: You're using WordPress as headless CMS - admin UI is less critical
2. **Simplicity**: Fewer moving parts = fewer bugs
3. **Control**: Full control over data structure and API
4. **No Dependencies**: One less plugin to maintain
5. **Current Issues**: ACF is causing problems - post meta would solve them

### When ACF Makes Sense:
- Content editors need rich admin UI
- Complex field relationships
- Reusable field groups across sites
- Non-technical users editing content

### When Post Meta Makes Sense:
- **Headless CMS** (your case) ✅
- API-first approach ✅
- Programmatic content management ✅
- Simple field structures ✅

---

## Migration Path (If We Switch)

### Step 1: Keep ACF, Add Post Meta
- Update import script to save to both ACF and post meta
- Test REST API with post meta
- Verify data matches

### Step 2: Switch REST API to Post Meta
- Update `register_rest_field()` calls
- Test all endpoints
- Verify frontend still works

### Step 3: Remove ACF Dependency
- Remove ACF field group registration
- Remove ACF from import script
- Remove ACF plugin requirement
- Clean up old ACF data (optional)

### Step 4: Add Admin Meta Boxes (Optional)
- Build simple meta boxes for editing
- Or keep using import script for updates

---

## Recommendation

**Switch to Post Meta approach** because:

1. ✅ **Solves current problems** - No more sync issues
2. ✅ **Simpler architecture** - Fewer dependencies
3. ✅ **Better for headless CMS** - API control is more important than admin UI
4. ✅ **Easier maintenance** - All code in one place
5. ✅ **Faster development** - No fighting with ACF

The only trade-off is admin UI, but for a headless CMS where content is managed via import scripts, this is acceptable.

---

## Next Steps (If Approved)

1. Create new plugin version with post meta approach
2. Update import script to use `update_post_meta()`
3. Add `register_rest_field()` for all fields
4. Test REST API endpoints
5. Remove ACF dependency
6. (Optional) Add simple meta boxes for admin editing

