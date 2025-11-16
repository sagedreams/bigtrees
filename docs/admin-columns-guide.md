# Custom Admin Columns Guide

## Overview

The plugin now adds custom columns to WordPress admin list tables to show important ACF field data directly in the list view.

## What's Been Added

### Interpretive Stops List

**New Columns:**
- **Stop #** - Shows the stop number (sortable)
- **Primary Trail** - Shows linked trail name (clickable link to edit trail)
- **Features** - Shows count of key features

**Columns Order:**
1. Checkbox
2. **Stop #** ← NEW
3. Title
4. **Primary Trail** ← NEW
5. **Features** ← NEW
6. Date

**Sortable:** Stop # column is sortable (click header to sort)

### Trails List

**New Columns:**
- **Type** - Trail type (loop, out-and-back, etc.) - sortable
- **Distance** - Distance in miles - sortable
- **Difficulty** - Color-coded badge (green=easy, yellow=moderate, red=strenuous) - sortable
- **Stops** - Count of linked interpretive stops

**Columns Order:**
1. Checkbox
2. Title
3. **Type** ← NEW
4. **Distance** ← NEW
5. **Difficulty** ← NEW
6. **Stops** ← NEW
7. Date

**Sortable:** Type, Distance, and Difficulty columns are sortable

### Facilities List

**New Columns:**
- **Type** - Facility type (visitor center, ranger station, etc.)
- **Area** - Area location

**Columns Order:**
1. Checkbox
2. Title
3. **Type** ← NEW
4. **Area** ← NEW
5. Date

## How It Works

The custom columns are added using WordPress filters:
- `manage_{post_type}_posts_columns` - Adds column headers
- `manage_{post_type}_posts_custom_column` - Populates column content
- `manage_edit-{post_type}_sortable_columns` - Makes columns sortable

## Customization

### Adding More Columns

To add more columns, edit the plugin file and add to the appropriate function:

**Example: Add "Historical Notes" column to Interpretive Stops**

```php
// In bigtrees_interpretive_stop_columns function
if ($key === 'title') {
    $new_columns['primary_trail'] = 'Primary Trail';
    $new_columns['key_features_count'] = 'Features';
    $new_columns['has_historical_notes'] = 'Has History'; // NEW
}

// Add content function
case 'has_historical_notes':
    $notes = get_field('historical_notes', $post_id);
    echo $notes ? '✓' : '—';
    break;
```

### Changing Column Order

Modify the `foreach` loop in the column function to change order:

```php
function bigtrees_interpretive_stop_columns($columns) {
    $new_columns = [];
    $new_columns['cb'] = $columns['cb']; // Checkbox first
    $new_columns['stop_number'] = 'Stop #'; // Then stop number
    $new_columns['title'] = $columns['title']; // Then title
    $new_columns['primary_trail'] = 'Primary Trail';
    // ... etc
    return $new_columns;
}
```

### Styling Columns

You can add CSS to style columns. Add to your theme or use WordPress admin styles:

```php
function bigtrees_admin_styles() {
    echo '<style>
        .column-stop_number { width: 80px; }
        .column-difficulty { width: 120px; }
        .column-stops_count { width: 80px; text-align: center; }
    </style>';
}
add_action('admin_head', 'bigtrees_admin_styles');
```

### Making Columns Sortable

To make a column sortable:

1. Add to sortable columns filter:
```php
function bigtrees_interpretive_stop_sortable_columns($columns) {
    $columns['stop_number'] = 'stop_number';
    $columns['primary_trail'] = 'primary_trail'; // NEW
    return $columns;
}
```

2. Add sorting logic:
```php
function bigtrees_interpretive_stop_orderby($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }
    
    if ($query->get('orderby') === 'stop_number') {
        $query->set('meta_key', 'stop_number');
        $query->set('orderby', 'meta_value_num');
    }
    
    if ($query->get('orderby') === 'primary_trail') {
        $query->set('meta_key', 'primary_trail');
        $query->set('orderby', 'meta_value');
    }
}
```

## Benefits

✅ **Quick Overview** - See important data without opening each post  
✅ **Better Organization** - Sort by stop number, difficulty, etc.  
✅ **Faster Navigation** - Click trail name to jump to trail edit page  
✅ **Visual Indicators** - Color-coded difficulty badges  
✅ **Data Validation** - Quickly see which stops have features, trails have stops, etc.  

## After Uploading Updated Plugin

1. **Upload** the updated `bigtrees-cms-plugin.php` file
2. **Refresh** the WordPress admin page
3. **Navigate** to Interpretive Stops, Trails, or Facilities
4. **See** the new columns appear automatically

No additional configuration needed!

