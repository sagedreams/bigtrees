# Creating ACF Field Groups Programmatically

## Overview

Instead of manually creating field groups in the WordPress admin, you can define them programmatically using PHP. This approach has several advantages:

✅ **Version Control**: Field definitions are in code, tracked in git  
✅ **Repeatable**: Easy to deploy to multiple environments  
✅ **Automated**: No manual setup required  
✅ **Consistent**: Same fields across all installations  

## How It Works

ACF provides the `acf_add_local_field_group()` function that allows you to register field groups in code. These are called "Local Field Groups" and work exactly like manually created ones.

## Implementation Location

You can add this code to:
1. Your custom plugin (`bigtrees-cms-plugin.php`)
2. Your theme's `functions.php`
3. A separate file included in your plugin

**Recommended**: Add to your plugin file so it's portable.

## Field Group Structure

Each field group is an array with these keys:
- `key` - Unique identifier (usually `group_` + name)
- `title` - Display name
- `fields` - Array of field definitions
- `location` - Rules for when to show the field group
- `menu_order` - Display order
- `position` - Position in editor (normal, side, acf_after_title)
- `style` - Display style (default, seamless)
- `label_placement` - Label position (top, left)
- `instruction_placement` - Instruction position
- `hide_on_screen` - Elements to hide
- `active` - Whether group is active
- `show_in_rest` - Show in REST API (important for headless!)

## Example: Park Information Field Group

```php
function bigtrees_register_acf_field_groups() {
    if (function_exists('acf_add_local_field_group')) {
        
        // Park Information Field Group
        acf_add_local_field_group([
            'key' => 'group_park_info',
            'title' => 'Park Information',
            'fields' => [
                [
                    'key' => 'field_park_grove',
                    'label' => 'Grove',
                    'name' => 'grove',
                    'type' => 'text',
                    'required' => 0,
                ],
                [
                    'key' => 'field_park_welcome_note',
                    'label' => 'Welcome Note',
                    'name' => 'welcome_note',
                    'type' => 'textarea',
                    'required' => 0,
                ],
                [
                    'key' => 'field_park_ranger_phone',
                    'label' => 'Ranger Station Phone',
                    'name' => 'ranger_station_phone',
                    'type' => 'text',
                    'required' => 0,
                ],
                [
                    'key' => 'field_park_tty_relay',
                    'label' => 'TTY Relay',
                    'name' => 'tty_relay',
                    'type' => 'text',
                    'required' => 0,
                ],
                [
                    'key' => 'field_park_accessibility_notes',
                    'label' => 'Accessibility Notes',
                    'name' => 'accessibility_notes',
                    'type' => 'repeater',
                    'required' => 0,
                    'sub_fields' => [
                        [
                            'key' => 'field_park_accessibility_note',
                            'label' => 'Note',
                            'name' => 'note',
                            'type' => 'textarea',
                        ],
                    ],
                    'min' => 0,
                    'max' => 0,
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'post_type',
                        'operator' => '==',
                        'value' => 'park',
                    ],
                ],
            ],
            'menu_order' => 0,
            'position' => 'normal',
            'style' => 'default',
            'label_placement' => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen' => '',
            'active' => true,
            'show_in_rest' => 1, // Important for REST API!
        ]);
        
        // ... more field groups below
    }
}
add_action('acf/init', 'bigtrees_register_acf_field_groups');
```

## Complete Field Groups for Big Trees

Here's what all four field groups would look like:

### 1. Park Information (Simplified example above)

### 2. Trail Details

```php
acf_add_local_field_group([
    'key' => 'group_trail_details',
    'title' => 'Trail Details',
    'fields' => [
        [
            'key' => 'field_trail_type',
            'label' => 'Type',
            'name' => 'type',
            'type' => 'select',
            'choices' => [
                'loop' => 'Loop',
                'out-and-back' => 'Out and Back',
                'connector/alternate loop' => 'Connector/Alternate Loop',
                'short interpretive loop' => 'Short Interpretive Loop',
                'connector/segment name' => 'Connector/Segment Name',
            ],
        ],
        [
            'key' => 'field_trail_distance',
            'label' => 'Distance (miles)',
            'name' => 'distance_miles',
            'type' => 'number',
            'step' => 0.1,
        ],
        [
            'key' => 'field_trail_estimated_time',
            'label' => 'Estimated Time Hours',
            'name' => 'estimated_time_hours',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_trail_hour',
                    'label' => 'Hour',
                    'name' => 'hour',
                    'type' => 'number',
                ],
            ],
        ],
        [
            'key' => 'field_trail_difficulty',
            'label' => 'Difficulty',
            'name' => 'difficulty',
            'type' => 'select',
            'choices' => [
                'easy' => 'Easy',
                'moderate' => 'Moderate',
                'strenuous' => 'Strenuous',
            ],
        ],
        [
            'key' => 'field_trail_notable_features',
            'label' => 'Notable Features',
            'name' => 'notable_features',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_trail_feature',
                    'label' => 'Feature',
                    'name' => 'feature',
                    'type' => 'text',
                ],
            ],
        ],
        [
            'key' => 'field_trail_wayfinding',
            'label' => 'Wayfinding',
            'name' => 'wayfinding',
            'type' => 'group',
            'sub_fields' => [
                [
                    'key' => 'field_wayfinding_trail_markers',
                    'label' => 'Trail Markers',
                    'name' => 'trail_markers',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_wayfinding_start_area',
                    'label' => 'Start Area',
                    'name' => 'start_area',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_wayfinding_connections',
                    'label' => 'Connections',
                    'name' => 'connections',
                    'type' => 'repeater',
                    'sub_fields' => [
                        [
                            'key' => 'field_connection',
                            'label' => 'Connection',
                            'name' => 'connection',
                            'type' => 'text',
                        ],
                    ],
                ],
            ],
        ],
        [
            'key' => 'field_trail_visitor_guidelines',
            'label' => 'Visitor Guidelines',
            'name' => 'visitor_guidelines',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_guideline',
                    'label' => 'Guideline',
                    'name' => 'guideline',
                    'type' => 'textarea',
                ],
            ],
        ],
        [
            'key' => 'field_trail_elevation_change',
            'label' => 'Elevation Change (feet)',
            'name' => 'elevation_change_feet',
            'type' => 'number',
        ],
        [
            'key' => 'field_trail_safety_notes',
            'label' => 'Safety Notes',
            'name' => 'safety_notes',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_safety_note',
                    'label' => 'Note',
                    'name' => 'note',
                    'type' => 'textarea',
                ],
            ],
        ],
    ],
    'location' => [
        [
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'trail',
            ],
        ],
    ],
    'show_in_rest' => 1,
]);
```

### 3. Interpretive Stop Details

```php
acf_add_local_field_group([
    'key' => 'group_stop_details',
    'title' => 'Stop Details',
    'fields' => [
        [
            'key' => 'field_stop_number',
            'label' => 'Stop Number',
            'name' => 'stop_number',
            'type' => 'number',
            'required' => 1,
        ],
        [
            'key' => 'field_stop_primary_trail',
            'label' => 'Primary Trail',
            'name' => 'primary_trail',
            'type' => 'post_object',
            'post_type' => ['trail'],
            'return_format' => 'id',
        ],
        [
            'key' => 'field_stop_key_features',
            'label' => 'Key Features',
            'name' => 'key_features',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_feature',
                    'label' => 'Feature',
                    'name' => 'feature',
                    'type' => 'text',
                ],
            ],
        ],
        [
            'key' => 'field_stop_historical_notes',
            'label' => 'Historical Notes',
            'name' => 'historical_notes',
            'type' => 'group',
            'sub_fields' => [
                // Add sub-fields as needed, or use JSON field
            ],
        ],
        [
            'key' => 'field_stop_ecology_notes',
            'label' => 'Ecology Notes',
            'name' => 'ecology_notes',
            'type' => 'group',
            // Or use JSON field for complex nested data
        ],
        [
            'key' => 'field_stop_visitor_guidelines',
            'label' => 'Visitor Guidelines',
            'name' => 'visitor_guidelines',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_guideline',
                    'label' => 'Guideline',
                    'name' => 'guideline',
                    'type' => 'textarea',
                ],
            ],
        ],
    ],
    'location' => [
        [
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'interpretive_stop',
            ],
        ],
    ],
    'show_in_rest' => 1,
]);
```

### 4. Facility Details

```php
acf_add_local_field_group([
    'key' => 'group_facility_details',
    'title' => 'Facility Details',
    'fields' => [
        [
            'key' => 'field_facility_type',
            'label' => 'Type',
            'name' => 'type',
            'type' => 'select',
            'choices' => [
                'visitor_center' => 'Visitor Center',
                'ranger_station' => 'Ranger Station',
                'hall' => 'Hall',
                'restroom' => 'Restroom',
                'interpretive_facility' => 'Interpretive Facility',
                'campground' => 'Campground',
            ],
        ],
        [
            'key' => 'field_facility_area',
            'label' => 'Area',
            'name' => 'area',
            'type' => 'text',
        ],
        [
            'key' => 'field_facility_services',
            'label' => 'Services',
            'name' => 'services',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_service',
                    'label' => 'Service',
                    'name' => 'service',
                    'type' => 'text',
                ],
            ],
        ],
        [
            'key' => 'field_facility_contact',
            'label' => 'Contact',
            'name' => 'contact',
            'type' => 'group',
            'sub_fields' => [
                [
                    'key' => 'field_contact_phone',
                    'label' => 'Phone',
                    'name' => 'phone',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_contact_tty_relay',
                    'label' => 'TTY Relay',
                    'name' => 'tty_relay',
                    'type' => 'text',
                ],
            ],
        ],
        [
            'key' => 'field_facility_notes',
            'label' => 'Notes',
            'name' => 'notes',
            'type' => 'repeater',
            'sub_fields' => [
                [
                    'key' => 'field_note',
                    'label' => 'Note',
                    'name' => 'note',
                    'type' => 'textarea',
                ],
            ],
        ],
    ],
    'location' => [
        [
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'facility',
            ],
        ],
    ],
    'show_in_rest' => 1,
]);
```

## Important Notes

### 1. Hook Timing
Use `acf/init` hook to ensure ACF is loaded:

```php
add_action('acf/init', 'bigtrees_register_acf_field_groups');
```

### 2. Check if ACF is Active
Always check if ACF functions exist:

```php
if (function_exists('acf_add_local_field_group')) {
    // Add field groups
}
```

### 3. Show in REST API
**Critical**: Set `'show_in_rest' => 1` for each field group, or fields won't appear in REST API responses.

### 4. Field Keys Must Be Unique
Field keys must be globally unique. Use a prefix like `field_park_`, `field_trail_`, etc.

### 5. Complex Nested Data
For complex nested structures (like `historical_notes`, `ecology_notes`), you have options:

**Option A**: Use ACF Flexible Content field
**Option B**: Use JSON field type (if available in ACF Pro)
**Option C**: Use a textarea with JSON and parse in frontend
**Option D**: Break into multiple group sub-fields

## Benefits of Programmatic Approach

1. **No Manual Setup**: Field groups are created automatically
2. **Version Control**: All field definitions in git
3. **Consistent**: Same fields across dev/staging/production
4. **Documentation**: Code serves as documentation
5. **Easy Updates**: Change code, deploy, done

## When to Use Each Approach

**Programmatic (Recommended)**:
- ✅ New projects
- ✅ Multiple environments
- ✅ Team development
- ✅ CI/CD pipelines

**Manual**:
- ✅ Quick prototyping
- ✅ One-off changes
- ✅ Learning ACF
- ✅ Non-technical team members

## Next Steps

If you want to implement this:
1. Add the function to your plugin file
2. Define all field groups
3. Test that fields appear in admin
4. Verify REST API includes ACF fields
5. Update import script to use correct field names

Would you like me to create a complete file with all field groups defined programmatically?

