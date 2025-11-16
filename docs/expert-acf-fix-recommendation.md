# ACF Field Group / Field Linking Diagnosis & Fix

The good news is: your data and ACF values are fine. The bad news: the “field definitions” layer in ACF is not wired up correctly. Let’s fix that.

---

## 1. Mental model (why this is happening)

ACF has **two different layers**:

1. **Field definitions** (the stuff you see in ACF admin):
   - Stored as posts in `wp_posts`  
     - `post_type = acf-field-group` (groups)  
     - `post_type = acf-field` (fields)
   - Each has a **key**: `group_...` or `field_...`
   - Relationships:
     - Group key: `group_abc123`
     - Field key: `field_abc123`
     - Field **parent** = group **key** (`field['parent'] = 'group_abc123'`)
     - In DB: ACF also sets `post_parent` and `postmeta['parent']` for you

2. **Field values** (your actual content):
   - Stored in `wp_postmeta` as:
     - `my_field_name`  
     - `_my_field_name` = `field_abcdef123456` (field key)

Your REST API working means **layer 2 (postmeta) is correct**.  
Your ACF admin / Export showing `fields: []` means **layer 1 (definitions) is broken/missing/incorrectly linked**.

---

## 2. The *most likely* problems in your sync

From your description, one or more of these is probably true:

1. **Fields have wrong `parent`**  
   - You may be doing `parent => $group_id` (post ID) instead of `parent => $group_key` (`group_...`).

2. **Group `key` ≠ post_name**  
   - ACF expects:
     - `field_group['key']` = `group_abc123`
     - Corresponding DB post: `post_type = acf-field-group`, `post_name = group_abc123`
   - If you used a slug like `north-grove-trails` instead of `group_...`, field lookups fail.

3. **Fields have `key` that doesn’t match their post_name**  
   - ACF expects:  
     - `field['key'] = 'field_abc123'`  
     - Post: `post_type = acf-field`, `post_name = 'field_abc123'`

4. **You created groups via low-level WP functions, not ACF helpers**  
   - Using `wp_insert_post()` without `acf_update_field_group()` or `acf_import_field_group()` easily leaves meta/parent wrong.

---

## 3. Minimal *correct* pattern (ACF 5/6)

Use **ACF’s own functions**. This is the key.

### A. Create/update a field group

```php
add_action('acf/init', function () {
    // Define your field group
    $group = [
        'key'      => 'group_bigtree_trail',
        'title'    => 'Trail',
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'trail',
                ],
            ],
        ],
        // other group settings...
    ];

    // This writes a proper acf-field-group post and meta
    $group = acf_update_field_group($group);
});
```

**Important:**  
- `key` starts with `group_` and is unique.  
- ACF will ensure the `wp_posts` row uses `post_name = group_bigtree_trail`.

### B. Create/update fields *linked* to that group

```php
add_action('acf/init', function () {
    $group = acf_get_field_group('group_bigtree_trail');
    if (!$group) {
        return; // group didn't save yet
    }

    $group_key = $group['key'];

    $fields = [
        [
            'key'        => 'field_trail_length_miles',
            'label'      => 'Length (miles)',
            'name'       => 'length_miles',
            'type'       => 'number',
            'parent'     => $group_key,   // IMPORTANT: this is the group KEY, not ID
            'menu_order' => 0,
        ],
        [
            'key'        => 'field_trail_difficulty',
            'label'      => 'Difficulty',
            'name'       => 'difficulty',
            'type'       => 'select',
            'choices'    => [
                'easy'      => 'Easy',
                'moderate'  => 'Moderate',
                'strenuous' => 'Strenuous',
            ],
            'parent'     => $group_key,
            'menu_order' => 1,
        ],
        // etc.
    ];

    foreach ($fields as $field) {
        acf_update_field($field);
    }
});
```

ACF will:
- Insert `acf-field` posts.
- Set `post_parent` to the group post ID.
- Set meta `parent = group_bigtree_trail`.
- Make `acf_get_fields($group_key)` and the admin UI work.

---

## 4. Repair script for your *existing* broken definitions

You already have:

- Field groups in DB  
- Some number of `acf-field` posts / field meta  
- Postmeta values working

Let’s repair **parent links** so ACF can see them.

### Step 1: confirm fields exist as posts

Run this once (e.g., via WP-CLI `wp shell` or a temporary admin-only function):

```php
$fields = get_posts([
    'post_type'      => 'acf-field',
    'posts_per_page' => -1,
]);

error_log('ACF field posts: ' . count($fields));
```

If this logs `0`, then you **don’t actually have field definition posts**, you only have values; in that case, you must create field definitions as in §3B.

If you do have field posts, fix their parent relationships.

### Step 2: fix parent on existing field posts

Assuming:

- Each group has a proper `key` (e.g. `group_bigtrees_trail`)  
- Each field has a proper `key` (e.g. `field_bigtrees_trail_length`)  
- You know which fields belong to which group (either via your JSON config or naming convention)

You can do something like:

```php
function bigtrees_repair_acf_field_parents() {
    // 1. Get all field groups in ACF
    $groups = acf_get_field_groups();
    if (!$groups) {
        return;
    }

    foreach ($groups as $group) {
        $group_key = $group['key']; // e.g. group_bigtree_trail
        $group_id  = $group['ID'];

        // 2. Find all acf-field posts that probably belong to this group.
        //    You might tighten this with a naming convention filter.
        $field_posts = get_posts([
            'post_type'      => 'acf-field',
            'posts_per_page' => -1,
            'post_parent'    => 0, // likely "orphaned" fields
            // 's' => 'trail_', // optional: restrict by naming pattern
        ]);

        foreach ($field_posts as $post) {
            // Try to load the field as ACF understands it
            $field = acf_get_field($post->post_name); // post_name should be field key
            if (!$field) {
                continue;
            }

            // If this field is already linked, skip
            if (!empty($field['parent']) && $field['parent'] === $group_key) {
                continue;
            }

            // Here you need your own logic that decides which group this field belongs to.
            // Example: if field key starts with field_trail_, attach to trail group.
            if (str_starts_with($field['key'], 'field_trail_') && $group_key === 'group_bigtree_trail') {
                $field['parent'] = $group_key;

                acf_update_field($field); // This will set post_parent + parent meta correctly
            }

            // Repeat similar logic for other groups (park, interpretive_stop, facility)
        }
    }
}
// Run once (temporary hook)
add_action('acf/init', 'bigtrees_repair_acf_field_parents', 20);
```

**Key points:**

- Use `acf_get_field($post->post_name)` → ACF expects the **field key** as the lookup, which should match `post_name`.
- Set `$field['parent']` to the **group key** (not ID).
- `acf_update_field()` will take care of DB post + meta and clear caches.

After running this once:

- Check ACF admin → field groups should now show fields with labels.  
- Check **Tools → Export → Field Groups** → exported JSON should now have actual `"fields": [...]`.

---

## 5. Check for ACF Local JSON / programmatic definitions collisions

One more thing that can silently mess with you:

- If you’re also calling `acf_add_local_field_group()` **and** writing field groups to the DB,
- Or if you have `acf-json/` files in your theme/plugin,  
  Then ACF may treat some groups as “local only” and ignore DB linkages in the admin UI.

To rule that out:

- Temporarily **disable** any `acf_add_local_field_group` calls in your plugin.
- Temporarily **rename** your `acf-json` directory (if any).
- Reload ACF admin and see if fields appear.

If they suddenly show up, your sync is actually fine and the issue was ACF preferring local JSON / local PHP definitions over DB.

---

## 6. Easiest long-term strategy

Given everything you’ve built:

1. **Stop doing low-level DB/post juggling.**  
   Use ACF APIs only:
   - `acf_update_field_group()`
   - `acf_update_field()`
   - (Optionally) `acf_import_field_group()` if you export once from ACF and reuse that config.

2. Base your `bigtrees_sync_field_groups_to_database()` on something like:

```php
function bigtrees_register_acf_for_trails() {
    // 1. Create/update group
    $group = acf_update_field_group([
        'key'      => 'group_bigtree_trail',
        'title'    => 'Trail',
        'location' => [
            [
                [
                    'param'    => 'post_type',
                    'operator' => '==',
                    'value'    => 'trail',
                ],
            ],
        ],
    ]);

    // 2. Create/update fields with correct parent
    $group_key = $group['key'];

    $fields = [
        // ...define all your trail fields...
    ];

    foreach ($fields as $field) {
        $field['parent'] = $group_key;
        acf_update_field($field);
    }
}
add_action('acf/init', 'bigtrees_register_acf_for_trails');
```

That’s it. No manual postmeta surgery needed.

---

If you want, paste your current `bigtrees_sync_field_groups_to_database()` and one of your ACF group/field definitions, and I can rewrite it into a minimal, guaranteed-correct version tailored to your exact keys/naming.
