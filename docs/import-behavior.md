# Import Behavior - What Happens When You Re-Import

## Summary

**Yes, you can safely re-import the data!** The import script is designed to **update existing posts** rather than create duplicates.

## How It Works

### 1. **Park** (Single Post)
- **Checks**: Looks for any existing park post
- **If exists**: Updates the existing post (keeps same ID)
- **If new**: Creates new post
- **Result**: Only 1 park post will ever exist

### 2. **Trails** (6 Posts)
- **Checks**: Looks for trail with matching title/name
- **If exists**: Updates the existing trail (keeps same ID)
- **If new**: Creates new trail
- **Result**: Will maintain 6 trails, updating them if they already exist

### 3. **Interpretive Stops** (26 Posts)
- **Checks**: Looks for stop with matching `stop_number` meta field
- **If exists**: Updates the existing stop (keeps same ID)
- **If new**: Creates new stop
- **Result**: Will maintain 26 stops, updating them if they already exist

### 4. **Facilities** (Multiple Posts)
- **Checks**: Looks for facility with matching title/name
- **If exists**: Updates the existing facility (keeps same ID)
- **If new**: Creates new facility
- **Result**: Will maintain same number of facilities, updating them if they already exist

## What Gets Updated

When you re-import, the script will:

✅ **Update post title** (if changed in JSON)  
✅ **Update post content** (description)  
✅ **Update all ACF fields** (overwrites existing values)  
✅ **Preserve post ID** (important for relationships)  
✅ **Maintain post status** (keeps as "published")  

## What Does NOT Happen

❌ **No duplicates created** - Script checks for existing posts first  
❌ **No data loss** - Updates preserve existing data structure  
❌ **No broken relationships** - Post IDs stay the same, so trail-stop relationships remain intact  

## Example Scenario

**First Import:**
- Creates Trail "North Grove Trail" (ID: 12564)
- Creates Stop 1 linked to Trail 12564

**Second Import (after updating JSON):**
- Finds existing Trail 12564
- **Updates** Trail 12564 with new data
- Finds existing Stop 1
- **Updates** Stop 1 with new data
- Relationship between Stop 1 and Trail 12564 remains intact

## When to Re-Import

✅ **After updating `bigtrees_data.json`** - Re-import to sync changes  
✅ **After adding new ACF fields** - Re-import to populate new fields  
✅ **After fixing data errors** - Re-import to correct mistakes  
✅ **After plugin updates** - Re-import to ensure data structure matches  

## Important Notes

### ACF Fields
- **Simple fields** (text, number, select): Directly updated
- **Repeater fields**: Completely replaced (not merged)
- **Group fields**: Completely replaced (not merged)
- **Complex nested data** (historical_notes, ecology_notes): Stored as JSON strings

### Relationships
- **Trail-Stop relationships**: Maintained via `primary_trail` field
- If you change a stop's `primary_trail` in JSON, the relationship will update
- Post IDs remain stable, so relationships don't break

### Manual Edits
⚠️ **Warning**: If you manually edit posts in WordPress admin, those changes will be **overwritten** on next import.

## Best Practices

1. **Make changes in JSON file**, then re-import
2. **Or** make changes in WordPress admin, but know they'll be overwritten on import
3. **Test imports** on staging before production
4. **Backup database** before major imports (just in case)

## Troubleshooting

### Duplicate Posts Created?
- Check if the matching logic is working (title/name matching)
- Verify post status (script checks 'any' status)
- Check for typos in titles/names

### Fields Not Updating?
- Verify ACF field names match exactly (case-sensitive)
- Check if ACF fields exist (run field group registration first)
- Clear any caching

### Relationships Broken?
- Verify trail posts exist before importing stops
- Check that `primary_trail` field is set correctly
- Ensure trail names in JSON match trail titles in WordPress

## Summary

**Re-importing is safe and recommended!** The script intelligently updates existing content rather than creating duplicates, making it perfect for:
- Syncing JSON changes to WordPress
- Fixing data errors
- Updating field values
- Maintaining data consistency

