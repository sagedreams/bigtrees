# WordPress Headless CMS Setup Guide - Step by Step

## Overview
This guide will walk you through setting up WordPress as a headless CMS for the Big Trees Trail Guide, using Custom Post Types and Advanced Custom Fields (ACF).

## Prerequisites
- WordPress installation (local or hosted)
- Admin access to WordPress
- FTP/SSH access (if hosted) or local file access
- `bigtrees_data.json` file ready

---

## Step 1: Install WordPress

### Option A: Local Development (Recommended for testing)
1. **Download Local by Flywheel** (https://localwp.com/) or **MAMP/XAMPP**
2. Create a new site (e.g., "bigtrees-cms")
3. Note your site URL (e.g., `http://bigtrees-cms.local`)

### Option B: Hosted WordPress
1. Set up WordPress on your hosting provider
2. Complete WordPress installation
3. Note your site URL

---

## Step 2: Install Required Plugins

1. **Log into WordPress Admin** (`/wp-admin`)

2. **Go to Plugins > Add New**

3. **Install these plugins** (search and install):
   - ✅ **Advanced Custom Fields (ACF)** - Free version
   - ✅ **ACF to REST API** - Exposes ACF fields to REST API
   - ✅ **Custom Post Type UI** - Easy CPT creation (or we'll code it)
   - ✅ **JWT Authentication for WP REST API** (optional, if you need auth)

4. **Activate all plugins**

---

## Step 3: Create Custom Post Types

We'll create a custom plugin to register our post types. This is better than using a plugin because it's version-controlled and portable.

### Create Plugin File

1. **Navigate to**: `wp-content/plugins/`
2. **Create folder**: `bigtrees-cms`
3. **Create file**: `bigtrees-cms.php`

### Add this code to `bigtrees-cms.php`:

```php
<?php
/**
 * Plugin Name: Big Trees CMS
 * Description: Custom post types and fields for Big Trees Trail Guide
 * Version: 1.0.0
 * Author: Your Name
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}

// Register Custom Post Types
function bigtrees_register_post_types() {
    
    // Park Post Type
    register_post_type('park', [
        'label' => 'Park',
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true, // Important: enables REST API
        'rest_base' => 'park',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-palmtree',
        'has_archive' => false,
    ]);
    
    // Trail Post Type
    register_post_type('trail', [
        'label' => 'Trails',
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => 'trail',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-pets',
        'has_archive' => true,
    ]);
    
    // Interpretive Stop Post Type
    register_post_type('interpretive_stop', [
        'label' => 'Interpretive Stops',
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => 'interpretive_stop',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-marker',
        'has_archive' => true,
    ]);
    
    // Facility Post Type
    register_post_type('facility', [
        'label' => 'Facilities',
        'public' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rest_base' => 'facility',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-building',
        'has_archive' => true,
    ]);
}
add_action('init', 'bigtrees_register_post_types');
```

4. **Save the file**
5. **Go to Plugins in WordPress Admin**
6. **Activate "Big Trees CMS" plugin**

You should now see new menu items in the sidebar: Park, Trails, Interpretive Stops, Facilities

---

## Step 4: Set Up Advanced Custom Fields (ACF)

### 4.1 Create Field Groups

Go to **Custom Fields > Field Groups > Add New**

#### Field Group 1: Park Information
- **Field Group Title**: "Park Information"
- **Location Rules**: Show this field group if Post Type is equal to Park
- **Add Fields**:

| Field Label | Field Name | Field Type | Instructions |
|------------|------------|------------|--------------|
| Grove | `grove` | Text | |
| Welcome Note | `welcome_note` | Textarea | |
| Ranger Station Phone | `ranger_station_phone` | Text | |
| TTY Relay | `tty_relay` | Text | |
| Accessibility Notes | `accessibility_notes` | Repeater | Sub-fields: Note (Textarea) |

**Click "Publish"**

#### Field Group 2: Trail Fields
- **Field Group Title**: "Trail Details"
- **Location Rules**: Show this field group if Post Type is equal to Trail
- **Add Fields**:

| Field Label | Field Name | Field Type | Instructions |
|------------|------------|------------|--------------|
| Type | `type` | Select | Options: loop, out-and-back, connector/alternate loop, short interpretive loop, connector/segment name |
| Distance (miles) | `distance_miles` | Number | |
| Estimated Time Hours | `estimated_time_hours` | Repeater | Sub-field: Hour (Number) |
| Difficulty | `difficulty` | Select | Options: easy, moderate, strenuous |
| Notable Features | `notable_features` | Repeater | Sub-field: Feature (Text) |
| Wayfinding | `wayfinding` | Group | Sub-fields: trail_markers (Text), start_area (Text), connections (Repeater) |
| Visitor Guidelines | `visitor_guidelines` | Repeater | Sub-field: Guideline (Textarea) |
| Elevation Change (feet) | `elevation_change_feet` | Number | |
| Safety Notes | `safety_notes` | Repeater | Sub-field: Note (Textarea) |

**Click "Publish"**

#### Field Group 3: Interpretive Stop Fields
- **Field Group Title**: "Stop Details"
- **Location Rules**: Show this field group if Post Type is equal to Interpretive Stop
- **Add Fields**:

| Field Label | Field Name | Field Type | Instructions |
|------------|------------|------------|--------------|
| Stop Number | `stop_number` | Number | |
| Primary Trail | `primary_trail` | Post Object | Filter by Post Type: Trail |
| Key Features | `key_features` | Repeater | Sub-field: Feature (Text) |
| Historical Notes | `historical_notes` | Group | (We'll use flexible content or JSON field) |
| Ecology Notes | `ecology_notes` | Group | (We'll use flexible content or JSON field) |
| Measurements | `measurements` | Group | (Flexible structure) |
| Management Notes | `management_notes` | Group | (Flexible structure) |
| Visitor Guidelines | `visitor_guidelines` | Repeater | Sub-field: Guideline (Textarea) |

**Note**: For complex nested structures (historical_notes, ecology_notes), you can either:
- Use ACF Flexible Content fields
- Use JSON field type (if available)
- Store as JSON string and parse in frontend

**Click "Publish"**

#### Field Group 4: Facility Fields
- **Field Group Title**: "Facility Details"
- **Location Rules**: Show this field group if Post Type is equal to Facility
- **Add Fields**:

| Field Label | Field Name | Field Type | Instructions |
|------------|------------|------------|--------------|
| Type | `type` | Select | Options: visitor_center, ranger_station, hall, restroom, interpretive_facility, campground |
| Area | `area` | Text | |
| Services | `services` | Repeater | Sub-field: Service (Text) |
| Contact | `contact` | Group | Sub-fields: phone (Text), tty_relay (Text) |
| Notes | `notes` | Repeater | Sub-field: Note (Textarea) |
| Accessibility Notes | `accessibility_notes` | Repeater | Sub-field: Note (Textarea) |

**Click "Publish"**

### 4.2 Enable ACF in REST API

1. **Go to Custom Fields > Settings**
2. **Check "Show in REST API"** for all field groups you created
3. **Or** install "ACF to REST API" plugin (already installed) - it should work automatically

---

## Step 5: Configure REST API

### 5.1 Test REST API Endpoints

Open these URLs in your browser (replace with your site URL):

```
http://your-site.com/wp-json/wp/v2/park
http://your-site.com/wp-json/wp/v2/trail
http://your-site.com/wp-json/wp/v2/interpretive_stop
http://your-site.com/wp-json/wp/v2/facility
```

You should see JSON responses (may be empty arrays if no posts exist yet).

### 5.2 Enable CORS (if needed for local development)

If you're developing locally and getting CORS errors, add this to your theme's `functions.php` or create a small plugin:

```php
// Allow CORS for REST API
function bigtrees_add_cors_headers() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}
add_action('rest_api_init', 'bigtrees_add_cors_headers');
```

**Or** install the "CORS Headers" plugin.

---

## Step 6: Import Data

### Option A: Using the PHP Import Script

1. **Copy `bigtrees_data.json`** to your WordPress root directory or plugin folder
2. **Copy `wordpress-import.php`** to your plugin folder (`wp-content/plugins/bigtrees-cms/`)
3. **Update the JSON file path** in the import script if needed
4. **Run the import**:

   **Via WP-CLI** (if you have it):
   ```bash
   wp eval-file wp-content/plugins/bigtrees-cms/wordpress-import.php
   ```

   **Via Admin Page** (create a simple admin page):
   - Add this to your `bigtrees-cms.php`:

   ```php
   // Add admin menu
   function bigtrees_add_admin_menu() {
       add_menu_page(
           'Import Data',
           'Import Big Trees',
           'manage_options',
           'bigtrees-import',
           'bigtrees_import_page'
       );
   }
   add_action('admin_menu', 'bigtrees_add_admin_menu');
   
   function bigtrees_import_page() {
       if (isset($_POST['import_data']) && check_admin_referer('bigtrees_import')) {
           require_once plugin_dir_path(__FILE__) . 'wordpress-import.php';
           $results = bigtrees_import_data();
           
           if (is_wp_error($results)) {
               echo '<div class="error"><p>Error: ' . $results->get_error_message() . '</p></div>';
           } else {
               echo '<div class="notice notice-success"><p>Import completed!</p>';
               echo '<ul>';
               echo '<li>Park: ' . ($results['park'] ?: 'Failed') . '</li>';
               echo '<li>Trails: ' . count($results['trails']) . '</li>';
               echo '<li>Stops: ' . count($results['stops']) . '</li>';
               echo '<li>Facilities: ' . count($results['facilities']) . '</li>';
               echo '</ul></div>';
           }
       }
       ?>
       <div class="wrap">
           <h1>Import Big Trees Data</h1>
           <form method="post">
               <?php wp_nonce_field('bigtrees_import'); ?>
               <p>This will import data from bigtrees_data.json</p>
               <p><strong>Warning:</strong> This may create duplicate posts if run multiple times.</p>
               <input type="submit" name="import_data" class="button button-primary" value="Import Data">
           </form>
       </div>
       <?php
   }
   ```

   Then go to **Big Trees > Import Big Trees** in WordPress admin.

### Option B: Manual Import (for testing)

1. Go to **Trails > Add New**
2. Create a test trail manually
3. Fill in ACF fields
4. Check REST API: `http://your-site.com/wp-json/wp/v2/trail`
5. Verify ACF fields appear in the response

---

## Step 7: Verify REST API Response

After importing, test these endpoints:

### Get Park Information
```
GET /wp-json/wp/v2/park
```

### Get All Trails
```
GET /wp-json/wp/v2/trail?per_page=100
```

### Get Single Trail
```
GET /wp-json/wp/v2/trail/{id}
```

### Get All Stops
```
GET /wp-json/wp/v2/interpretive_stop?per_page=100
```

### Get Stops for a Specific Trail
```
GET /wp-json/wp/v2/interpretive_stop?trail={trail_id}
```

### Get All Facilities
```
GET /wp-json/wp/v2/facility?per_page=100
```

### Include ACF Fields

ACF fields should automatically appear if "ACF to REST API" plugin is active. They'll be in the `acf` object:

```json
{
  "id": 1,
  "title": {...},
  "acf": {
    "distance_miles": 1.5,
    "difficulty": "easy",
    ...
  }
}
```

---

## Step 8: Create Custom REST Endpoints (Optional)

For better data structure, you can create custom endpoints. Add this to your plugin:

```php
// Custom REST endpoint for complete park data
function bigtrees_register_custom_routes() {
    register_rest_route('bigtrees/v1', '/park-data', [
        'methods' => 'GET',
        'callback' => 'bigtrees_get_park_data',
        'permission_callback' => '__return_true',
    ]);
    
    register_rest_route('bigtrees/v1', '/trail/(?P<id>\d+)/stops', [
        'methods' => 'GET',
        'callback' => 'bigtrees_get_trail_stops',
        'permission_callback' => '__return_true',
    ]);
}
add_action('rest_api_init', 'bigtrees_register_custom_routes');

function bigtrees_get_park_data() {
    $park = get_posts([
        'post_type' => 'park',
        'posts_per_page' => 1,
    ]);
    
    if (empty($park)) {
        return new WP_Error('no_park', 'No park data found', ['status' => 404]);
    }
    
    $park_data = $park[0];
    $acf_fields = get_fields($park_data->ID);
    
    return [
        'id' => $park_data->ID,
        'name' => $park_data->post_title,
        'content' => $park_data->post_content,
        'fields' => $acf_fields,
    ];
}

function bigtrees_get_trail_stops($request) {
    $trail_id = $request['id'];
    
    $stops = get_posts([
        'post_type' => 'interpretive_stop',
        'meta_key' => 'primary_trail',
        'meta_value' => $trail_id,
        'posts_per_page' => -1,
        'orderby' => 'meta_value_num',
        'meta_key' => 'stop_number',
        'order' => 'ASC',
    ]);
    
    $stops_data = [];
    foreach ($stops as $stop) {
        $stops_data[] = [
            'id' => $stop->ID,
            'title' => $stop->post_title,
            'fields' => get_fields($stop->ID),
        ];
    }
    
    return $stops_data;
}
```

---

## Step 9: Test with Frontend

1. **Note your WordPress REST API base URL**: `http://your-site.com/wp-json`
2. **Test in browser** or use Postman/curl
3. **Check for ACF fields** in responses
4. **Verify CORS** if accessing from different domain

---

## Troubleshooting

### ACF Fields Not Showing in REST API
- ✅ Ensure "ACF to REST API" plugin is installed and activated
- ✅ Check field group settings: "Show in REST API" should be enabled
- ✅ Verify field names match exactly (case-sensitive)
- ✅ Clear any caching plugins

### Custom Post Types Not in REST API
- ✅ Ensure `'show_in_rest' => true` in post type registration
- ✅ Check `'rest_base'` is set correctly
- ✅ Flush rewrite rules: Go to Settings > Permalinks and click "Save Changes"

### CORS Errors
- ✅ Install CORS plugin or add headers manually
- ✅ Check server configuration (Apache/Nginx)

### Import Script Not Working
- ✅ Check file paths are correct
- ✅ Verify JSON file is readable
- ✅ Check WordPress file permissions
- ✅ Enable WordPress debug mode to see errors

---

## Next Steps

Once WordPress is set up:
1. ✅ Test all REST API endpoints
2. ✅ Verify data structure matches your needs
3. ✅ Set up React frontend (see `react-setup-guide.md`)
4. ✅ Connect frontend to WordPress API
5. ✅ Test end-to-end

---

## Quick Reference

**WordPress Admin**: `/wp-admin`  
**REST API Base**: `/wp-json`  
**Plugin Location**: `wp-content/plugins/bigtrees-cms/`  
**JSON File**: Place in plugin folder or root

**Key Endpoints**:
- `/wp-json/wp/v2/park`
- `/wp-json/wp/v2/trail`
- `/wp-json/wp/v2/interpretive_stop`
- `/wp-json/wp/v2/facility`

