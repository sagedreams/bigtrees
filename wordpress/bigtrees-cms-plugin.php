<?php
/**
 * Plugin Name: Big Trees CMS
 * Plugin URI: https://your-site.com
 * Description: Custom post types and REST API endpoints for Big Trees Trail Guide headless CMS
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 * Text Domain: bigtrees-cms
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Custom Post Types
 */
function bigtrees_register_post_types() {
    
    // Park Post Type
    register_post_type('park', [
        'label' => 'Park',
        'labels' => [
            'name' => 'Park',
            'singular_name' => 'Park',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Park',
            'edit_item' => 'Edit Park',
            'new_item' => 'New Park',
            'view_item' => 'View Park',
            'search_items' => 'Search Park',
            'not_found' => 'No park found',
            'not_found_in_trash' => 'No park found in trash',
        ],
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true, // Important: enables REST API
        'rest_base' => 'park',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-palmtree',
        'has_archive' => false,
        'rewrite' => ['slug' => 'park'],
    ]);
    
    // Trail Post Type
    register_post_type('trail', [
        'label' => 'Trails',
        'labels' => [
            'name' => 'Trails',
            'singular_name' => 'Trail',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Trail',
            'edit_item' => 'Edit Trail',
            'new_item' => 'New Trail',
            'view_item' => 'View Trail',
            'search_items' => 'Search Trails',
            'not_found' => 'No trails found',
            'not_found_in_trash' => 'No trails found in trash',
        ],
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'rest_base' => 'trail',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-pets',
        'has_archive' => true,
        'rewrite' => ['slug' => 'trail'],
    ]);
    
    // Interpretive Stop Post Type
    register_post_type('interpretive_stop', [
        'label' => 'Interpretive Stops',
        'labels' => [
            'name' => 'Interpretive Stops',
            'singular_name' => 'Interpretive Stop',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Stop',
            'edit_item' => 'Edit Stop',
            'new_item' => 'New Stop',
            'view_item' => 'View Stop',
            'search_items' => 'Search Stops',
            'not_found' => 'No stops found',
            'not_found_in_trash' => 'No stops found in trash',
        ],
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'rest_base' => 'interpretive_stop',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-marker',
        'has_archive' => true,
        'rewrite' => ['slug' => 'interpretive-stop'],
    ]);
    
    // Facility Post Type
    register_post_type('facility', [
        'label' => 'Facilities',
        'labels' => [
            'name' => 'Facilities',
            'singular_name' => 'Facility',
            'add_new' => 'Add New',
            'add_new_item' => 'Add New Facility',
            'edit_item' => 'Edit Facility',
            'new_item' => 'New Facility',
            'view_item' => 'View Facility',
            'search_items' => 'Search Facilities',
            'not_found' => 'No facilities found',
            'not_found_in_trash' => 'No facilities found in trash',
        ],
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'rest_base' => 'facility',
        'rest_controller_class' => 'WP_REST_Posts_Controller',
        'supports' => ['title', 'editor', 'thumbnail'],
        'menu_icon' => 'dashicons-building',
        'has_archive' => true,
        'rewrite' => ['slug' => 'facility'],
    ]);
}
add_action('init', 'bigtrees_register_post_types');

/**
 * Flush rewrite rules on activation
 */
function bigtrees_activate() {
    bigtrees_register_post_types();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'bigtrees_activate');

/**
 * Flush rewrite rules on deactivation
 */
function bigtrees_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'bigtrees_deactivate');

/**
 * Add CORS headers for REST API (for local development)
 */
function bigtrees_add_cors_headers() {
    // Only add CORS in development - remove or restrict in production
    if (defined('WP_DEBUG') && WP_DEBUG) {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
    }
}
add_action('rest_api_init', 'bigtrees_add_cors_headers');

/**
 * Register custom REST API routes
 */
function bigtrees_register_custom_routes() {
    // Complete park data endpoint
    register_rest_route('bigtrees/v1', '/park-data', [
        'methods' => 'GET',
        'callback' => 'bigtrees_get_park_data',
        'permission_callback' => '__return_true',
    ]);
    
    // Get stops for a specific trail
    register_rest_route('bigtrees/v1', '/trail/(?P<id>\d+)/stops', [
        'methods' => 'GET',
        'callback' => 'bigtrees_get_trail_stops',
        'permission_callback' => '__return_true',
        'args' => [
            'id' => [
                'required' => true,
                'type' => 'integer',
                'validate_callback' => function($param) {
                    return is_numeric($param);
                },
            ],
        ],
    ]);
    
    // Get all trails with their stops
    register_rest_route('bigtrees/v1', '/trails-with-stops', [
        'methods' => 'GET',
        'callback' => 'bigtrees_get_trails_with_stops',
        'permission_callback' => '__return_true',
    ]);
}
add_action('rest_api_init', 'bigtrees_register_custom_routes');

/**
 * Register ACF Field Groups Programmatically
 * This creates all field groups automatically - no manual setup needed!
 * 
 * IMPORTANT: Once field groups are synced to database, we DON'T register them as local
 * to avoid conflicts. Local groups are only used as a source for syncing.
 */
function bigtrees_register_acf_field_groups() {
    // Only proceed if ACF is active
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    
    // If field groups are already synced to database, don't register as local
    // This prevents conflicts where ACF shows local version instead of DB version
    if (get_option('bigtrees_fields_synced_to_db')) {
        return; // Use database version, not local
    }
    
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
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_park_welcome_note',
                'label' => 'Welcome Note',
                'name' => 'welcome_note',
                'type' => 'textarea',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_park_ranger_phone',
                'label' => 'Ranger Station Phone',
                'name' => 'ranger_station_phone',
                'type' => 'text',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_park_tty_relay',
                'label' => 'TTY Relay',
                'name' => 'tty_relay',
                'type' => 'text',
                'required' => 0,
                'show_in_rest' => 1,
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
                'show_in_rest' => 1,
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
        'show_in_rest' => 1,
        'local' => 'php', // Store in code, but make visible in admin
    ]);
    
    // Trail Details Field Group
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
                    'short connector' => 'Short Connector',
                ],
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_trail_distance',
                'label' => 'Distance (miles)',
                'name' => 'distance_miles',
                'type' => 'number',
                'step' => 0.1,
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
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
                'allow_null' => 1,
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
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
                    [
                        'key' => 'field_wayfinding_rejoins',
                        'label' => 'Rejoins',
                        'name' => 'rejoins',
                        'type' => 'text',
                    ],
                    [
                        'key' => 'field_wayfinding_junctions',
                        'label' => 'Junctions',
                        'name' => 'junctions',
                        'type' => 'repeater',
                        'sub_fields' => [
                            [
                                'key' => 'field_junction',
                                'label' => 'Junction',
                                'name' => 'junction',
                                'type' => 'text',
                            ],
                        ],
                    ],
                    [
                        'key' => 'field_wayfinding_notes',
                        'label' => 'Notes',
                        'name' => 'notes',
                        'type' => 'repeater',
                        'sub_fields' => [
                            [
                                'key' => 'field_wayfinding_note',
                                'label' => 'Note',
                                'name' => 'note',
                                'type' => 'textarea',
                            ],
                        ],
                    ],
                ],
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_trail_elevation_change',
                'label' => 'Elevation Change (feet)',
                'name' => 'elevation_change_feet',
                'type' => 'number',
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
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
        'local' => 'php',
    ]);
    
    // Interpretive Stop Details Field Group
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
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_primary_trail',
                'label' => 'Primary Trail',
                'name' => 'primary_trail',
                'type' => 'post_object',
                'post_type' => ['trail'],
                'return_format' => 'id',
                'required' => 0,
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_historical_notes',
                'label' => 'Historical Notes',
                'name' => 'historical_notes',
                'type' => 'textarea',
                'instructions' => 'Store as JSON string for complex nested data',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_ecology_notes',
                'label' => 'Ecology Notes',
                'name' => 'ecology_notes',
                'type' => 'textarea',
                'instructions' => 'Store as JSON string for complex nested data',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_measurements',
                'label' => 'Measurements',
                'name' => 'measurements',
                'type' => 'textarea',
                'instructions' => 'Store as JSON string for complex nested data',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_management_notes',
                'label' => 'Management Notes',
                'name' => 'management_notes',
                'type' => 'textarea',
                'instructions' => 'Store as JSON string for complex nested data',
                'required' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_stop_visitor_guidelines',
                'label' => 'Visitor Guidelines',
                'name' => 'visitor_guidelines',
                'type' => 'repeater',
                'sub_fields' => [
                    [
                        'key' => 'field_stop_guideline',
                        'label' => 'Guideline',
                        'name' => 'guideline',
                        'type' => 'textarea',
                    ],
                ],
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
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
        'local' => 'php',
    ]);
    
    // Facility Details Field Group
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
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_facility_area',
                'label' => 'Area',
                'name' => 'area',
                'type' => 'text',
                'show_in_rest' => 1,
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
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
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
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_facility_notes',
                'label' => 'Notes',
                'name' => 'notes',
                'type' => 'repeater',
                'sub_fields' => [
                    [
                        'key' => 'field_facility_note',
                        'label' => 'Note',
                        'name' => 'note',
                        'type' => 'textarea',
                    ],
                ],
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_facility_accessibility_notes',
                'label' => 'Accessibility Notes',
                'name' => 'accessibility_notes',
                'type' => 'repeater',
                'sub_fields' => [
                    [
                        'key' => 'field_facility_accessibility_note',
                        'label' => 'Note',
                        'name' => 'note',
                        'type' => 'textarea',
                    ],
                ],
                'min' => 0,
                'max' => 0,
                'show_in_rest' => 1,
            ],
            [
                'key' => 'field_facility_campsite_numbering',
                'label' => 'Campsite Numbering',
                'name' => 'campsite_numbering',
                'type' => 'textarea',
                'instructions' => 'Store as JSON string for complex nested data',
                'required' => 0,
                'show_in_rest' => 1,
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
        'local' => 'php',
    ]);
}
add_action('acf/init', 'bigtrees_register_acf_field_groups');

/**
 * Prevent our field groups and fields from being saved to JSON
 * We want them in the database only for admin editing
 */
function bigtrees_prevent_json_save_for_our_groups() {
    $our_groups = ['group_facility_details', 'group_park_info', 'group_stop_details', 'group_trail_details'];
    
    // Prevent JSON save for our groups
    add_filter('acf/update_field_group', function($group) use ($our_groups) {
        if (isset($group['key']) && in_array($group['key'], $our_groups)) {
            // Temporarily disable JSON save for this group
            add_filter('acf/settings/save_json', '__return_false', 999);
        }
        return $group;
    }, 5);
    
    // Re-enable after save
    add_action('acf/update_field_group', function($group) use ($our_groups) {
        if (isset($group['key']) && in_array($group['key'], $our_groups)) {
            remove_filter('acf/settings/save_json', '__return_false', 999);
        }
    }, 15);
}
add_action('acf/init', 'bigtrees_prevent_json_save_for_our_groups', 5);

/**
 * Recursively delete ACF fields and their sub_fields
 */
function bigtrees_delete_fields_recursive($parent_key) {
    if (!function_exists('acf_get_fields')) {
        return;
    }
    
    $fields = acf_get_fields($parent_key);
    if (!empty($fields)) {
        foreach ($fields as $field) {
            // Recursively delete sub_fields first
            if (isset($field['key'])) {
                bigtrees_delete_fields_recursive($field['key']);
            }
            // Delete the field
            if (function_exists('acf_delete_field')) {
                acf_delete_field($field['key']);
            }
        }
    }
}

/**
 * Delete ALL Big Trees data - posts, field groups, fields, and metadata
 * This provides a completely fresh start
 */
function bigtrees_delete_all_data() {
    $deleted = [
        'posts' => 0,
        'field_groups' => 0,
        'fields' => 0,
    ];
    
    // 1. Delete all custom post type posts
    // These are the ONLY custom post types we created for this Big Trees project
    $post_types = [
        'park' => 'Park',
        'trail' => 'Trail',
        'interpretive_stop' => 'Interpretive Stop',
        'facility' => 'Facility',
    ];
    
    foreach ($post_types as $post_type => $label) {
        $posts = get_posts([
            'post_type' => $post_type,
            'posts_per_page' => -1,
            'post_status' => 'any',
        ]);
        
        foreach ($posts as $post) {
            wp_delete_post($post->ID, true); // Force delete (bypass trash)
            $deleted['posts']++;
        }
    }
    
    // 2. Delete all ACF field groups and their fields
    $group_keys = [
        'group_facility_details',
        'group_park_info',
        'group_stop_details',
        'group_trail_details',
    ];
    
    foreach ($group_keys as $group_key) {
        $group = acf_get_field_group($group_key);
        if ($group) {
            // Delete all fields first
            bigtrees_delete_fields_recursive($group_key);
            
            // Delete the group
            if (function_exists('acf_delete_field_group')) {
                if (acf_delete_field_group($group_key)) {
                    $deleted['field_groups']++;
                }
            }
        }
    }
    
    // 3. Delete any orphaned field posts
    $field_posts = get_posts([
        'post_type' => 'acf-field',
        'posts_per_page' => -1,
        'post_status' => 'any',
        'meta_query' => [
            [
                'key' => 'parent',
                'value' => $group_keys,
                'compare' => 'IN',
            ],
        ],
    ]);
    
    foreach ($field_posts as $field_post) {
        wp_delete_post($field_post->ID, true);
        $deleted['fields']++;
    }
    
    // 4. Delete any JSON files for our field groups
    $json_path = acf_get_setting('save_json');
    if ($json_path && file_exists($json_path)) {
        foreach ($group_keys as $group_key) {
            $json_file = $json_path . '/' . $group_key . '.json';
            if (file_exists($json_file)) {
                @unlink($json_file);
            }
        }
        // Delete field JSON files
        $field_files = glob($json_path . '/field_*.json');
        if ($field_files) {
            foreach ($field_files as $field_file) {
                $field_data = @json_decode(file_get_contents($field_file), true);
                if ($field_data && isset($field_data['parent']) && in_array($field_data['parent'], $group_keys)) {
                    @unlink($field_file);
                }
            }
        }
    }
    
    // 5. Clear sync flags
    delete_option('bigtrees_fields_synced_to_db');
    
    // 6. Clear ACF caches
    if (function_exists('acf_get_store')) {
        acf_get_store('field-groups')->reset();
        acf_get_store('fields')->reset();
    }
    
    return $deleted;
}

/**
 * Delete all Big Trees ACF field groups and their fields
 * This provides a clean slate for re-syncing
 */
function bigtrees_delete_all_field_groups() {
    if (!function_exists('acf_get_field_groups') || !function_exists('acf_delete_field_group')) {
        return false;
    }
    
    $group_keys = [
        'group_facility_details',
        'group_park_info',
        'group_stop_details',
        'group_trail_details',
    ];
    
    $deleted_count = 0;
    foreach ($group_keys as $group_key) {
        $group = acf_get_field_group($group_key);
        if ($group) {
            // Delete all fields first
            bigtrees_delete_fields_recursive($group_key);
            // Delete the group
            if (acf_delete_field_group($group_key)) {
                $deleted_count++;
            }
        }
    }
    
    // Also delete any orphaned fields that might exist
    // Get all ACF field posts
    $field_posts = get_posts([
        'post_type' => 'acf-field',
        'posts_per_page' => -1,
        'post_status' => 'any',
    ]);
    
    foreach ($field_posts as $field_post) {
        $parent = get_post_meta($field_post->ID, 'parent', true);
        if (in_array($parent, $group_keys)) {
            wp_delete_post($field_post->ID, true);
        }
    }
    
    // Clear the sync flag so we can re-sync
    delete_option('bigtrees_fields_synced_to_db');
    
    return $deleted_count;
}

/**
 * Recursively sync ACF fields and their sub_fields
 */
function bigtrees_sync_fields_recursive($fields, $parent_key) {
    if (!is_array($fields) || empty($fields)) {
        return;
    }
    
    if (!function_exists('acf_update_field')) {
        return; // ACF not available
    }
    
    foreach ($fields as $field) {
        // Make sure we have required properties
        if (!isset($field['key']) || !isset($field['name']) || !isset($field['type'])) {
            continue; // Skip invalid fields
        }
        
        // Create a clean copy of the field
        $field_data = $field;
        
        // Set parent - this is critical for ACF to link the field to the group
        $field_data['parent'] = $parent_key;
        
        // Ensure required ACF field properties are set
        if (!isset($field_data['label'])) {
            $field_data['label'] = ucwords(str_replace('_', ' ', $field_data['name']));
        }
        
        // If this field has sub_fields, recursively sync them first
        if (isset($field_data['sub_fields']) && is_array($field_data['sub_fields']) && !empty($field_data['sub_fields'])) {
            // Recursively sync sub_fields first (this sets their parent correctly)
            bigtrees_sync_fields_recursive($field_data['sub_fields'], $field['key']);
            // Keep sub_fields in the field_data - ACF needs the full structure
        }
        
        // Also handle layouts (flexible content fields)
        if (isset($field['layouts']) && is_array($field['layouts']) && !empty($field['layouts'])) {
            foreach ($field['layouts'] as $layout) {
                if (isset($layout['sub_fields']) && is_array($layout['sub_fields']) && !empty($layout['sub_fields'])) {
                    bigtrees_sync_fields_recursive($layout['sub_fields'], $layout['key']);
                }
            }
        }
        
        // Sync the field - acf_update_field() creates or updates the field post
        // It should automatically set the parent post meta
        $result = acf_update_field($field_data);
        
        // Verify the field was created/updated
        if (!$result) {
            // Field update failed - try to get more info
            $existing_field = acf_get_field($field['key']);
            if (!$existing_field) {
                // Field doesn't exist - acf_update_field should create it
                // If it didn't, there might be an issue with the field data
                error_log('ACF Field sync failed for: ' . $field['key'] . ' (' . $field['name'] . ')');
            }
        }
    }
}

/**
 * Sync local field groups to database so they appear in ACF admin
 * This runs once on plugin activation to create field groups in database
 * After this, field groups will be visible and editable in Custom Fields > Field Groups
 * 
 * Note: If you edit field groups in admin, those changes will persist.
 * If you update the plugin code, you may need to re-sync.
 */
function bigtrees_sync_field_groups_to_database($force = false) {
    // Check if we've already synced (unless forced)
    if (!$force && get_option('bigtrees_fields_synced_to_db')) {
        return;
    }
    
    if (!function_exists('acf_get_local_field_groups') || !function_exists('acf_update_field_group')) {
        return;
    }
    
    // Temporarily clear the sync flag so local groups are registered
    // This allows acf_get_local_field_groups() to find them
    $was_synced = get_option('bigtrees_fields_synced_to_db');
    if ($was_synced) {
        delete_option('bigtrees_fields_synced_to_db');
        // Trigger ACF to re-register local groups
        do_action('acf/init');
    }
    
    // Clear any ACF caches
    if (function_exists('acf_get_store')) {
        acf_get_store('field-groups')->reset();
        acf_get_store('fields')->reset();
    }
    
    // Delete any existing JSON files for our field groups to prevent conflicts
    $json_path = acf_get_setting('save_json');
    if ($json_path && file_exists($json_path)) {
        $group_keys = ['group_facility_details', 'group_park_info', 'group_stop_details', 'group_trail_details'];
        foreach ($group_keys as $group_key) {
            $json_file = $json_path . '/' . $group_key . '.json';
            if (file_exists($json_file)) {
                @unlink($json_file);
            }
            // Also delete any field JSON files (they use field keys)
            $field_files = glob($json_path . '/field_*.json');
            if ($field_files) {
                foreach ($field_files as $field_file) {
                    // Check if this field belongs to one of our groups
                    $field_data = json_decode(file_get_contents($field_file), true);
                    if (isset($field_data['parent']) && in_array($field_data['parent'], $group_keys)) {
                        @unlink($field_file);
                    }
                }
            }
        }
    }
    
    // Get all local field groups (they should be registered now)
    $local_groups = acf_get_local_field_groups();
    
    if (empty($local_groups)) {
        return;
    }
    
    // Sync each group to database following ACF's recommended pattern
    foreach ($local_groups as $group) {
        // Get the group key (e.g., 'group_stop_details')
        $group_key = $group['key'];
        
        // Step 1: Create/update the field group WITHOUT fields
        // Remove 'local' key and 'fields' array
        $group_data = $group;
        unset($group_data['local']);
        unset($group_data['fields']); // Don't include fields in group update
        
        // CRITICAL: Temporarily disable JSON save/load to force database storage
        // ACF is configured to use JSON, but we need database posts for admin editing
        $original_save_json = acf_get_setting('save_json');
        $original_load_json = acf_get_setting('load_json');
        
        // Disable JSON save - this forces ACF to save to database
        add_filter('acf/settings/save_json', '__return_false', 999);
        
        // Also disable JSON load temporarily so ACF doesn't prefer JSON over DB
        add_filter('acf/settings/load_json', '__return_empty_array', 999);
        
        // Update the group - this creates/updates the acf-field-group post
        $updated_group = acf_update_field_group($group_data);
        
        // Verify group was created/updated and get the normalized key
        if ($updated_group && isset($updated_group['key'])) {
            $group_key = $updated_group['key'];
        }
        
        // Verify group post exists in database (try different meta keys)
        $group_post = null;
        $group_post_query = get_posts([
            'post_type' => 'acf-field-group',
            'posts_per_page' => 1,
            'name' => $group_key, // Try post_name first
        ]);
        
        if (empty($group_post_query)) {
            // Try meta query
            $group_post_query = get_posts([
                'post_type' => 'acf-field-group',
                'posts_per_page' => 1,
                'meta_query' => [
                    [
                        'key' => 'field_group_key',
                        'value' => $group_key,
                        'compare' => '=',
                    ],
                ],
            ]);
        }
        
        if (!empty($group_post_query)) {
            $group_post = $group_post_query[0];
        }
        
        // Step 2: Create/update fields SEPARATELY with correct parent
        // Store fields for syncing
        $fields_to_sync = isset($group['fields']) && is_array($group['fields']) ? $group['fields'] : [];
        
        if (!empty($fields_to_sync)) {
            // Set menu_order for top-level fields
            $menu_order = 0;
            foreach ($fields_to_sync as &$field) {
                $field['menu_order'] = $menu_order;
                $menu_order++;
            }
            unset($field); // Break reference
            
            // Step 3: Sync all fields recursively (handles top-level and sub_fields)
            // This will set parent correctly: group_key for top-level, field_key for sub_fields
            // JSON save is already disabled from above
            bigtrees_sync_fields_recursive($fields_to_sync, $group_key);
        }
        
        // Restore JSON save/load settings
        remove_filter('acf/settings/save_json', '__return_false', 999);
        remove_filter('acf/settings/load_json', '__return_empty_array', 999);
    }
    
    // Mark as synced
    update_option('bigtrees_fields_synced_to_db', true);
    
    // Clear ACF caches one more time to ensure it picks up database version
    if (function_exists('acf_get_store')) {
        acf_get_store('field-groups')->reset();
        acf_get_store('fields')->reset();
    }
    
    // Force ACF to reload - this ensures it uses DB version, not local
    // After this, local groups won't be registered (due to the check we added)
    do_action('acf/init');
    
    return true;
}
// Auto-sync is disabled by default - use manual sync from admin page
// Uncomment the line below to auto-sync on every page load (not recommended)
// add_action('acf/init', 'bigtrees_sync_field_groups_to_database', 20);

/**
 * Add admin notice on ACF field groups page
 */
function bigtrees_add_sync_field_groups_admin_notice() {
    $screen = get_current_screen();
    if (!$screen || $screen->id !== 'edit-acf-field-group') {
        return;
    }
    
    if (!get_option('bigtrees_fields_synced_to_db')) {
        $sync_url = admin_url('admin.php?page=bigtrees-import');
        echo '<div class="notice notice-info"><p><strong>Big Trees CMS:</strong> Field groups are registered in code. <a href="' . esc_url($sync_url) . '">Go to Big Trees Import page</a> to sync them to the database and make them visible here.</p></div>';
    }
}
add_action('admin_notices', 'bigtrees_add_sync_field_groups_admin_notice');

/**
 * Add custom columns to admin list tables
 */

// Interpretive Stops - Add custom columns
function bigtrees_interpretive_stop_columns($columns) {
    // Insert stop_number after checkbox, before title
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'cb') {
            $new_columns['stop_number'] = 'Stop #';
        }
        if ($key === 'title') {
            $new_columns['primary_trail'] = 'Primary Trail';
            $new_columns['key_features_count'] = 'Features';
        }
    }
    return $new_columns;
}
add_filter('manage_interpretive_stop_posts_columns', 'bigtrees_interpretive_stop_columns');

// Populate Interpretive Stop custom columns
function bigtrees_interpretive_stop_column_content($column, $post_id) {
    switch ($column) {
        case 'stop_number':
            $stop_number = get_field('stop_number', $post_id);
            echo $stop_number ? esc_html($stop_number) : '—';
            break;
            
        case 'primary_trail':
            $trail_id = get_field('primary_trail', $post_id);
            if ($trail_id) {
                $trail = get_post($trail_id);
                if ($trail) {
                    echo '<a href="' . esc_url(get_edit_post_link($trail_id)) . '">' . esc_html($trail->post_title) . '</a>';
                } else {
                    echo '—';
                }
            } else {
                echo '—';
            }
            break;
            
        case 'key_features_count':
            $features = get_field('key_features', $post_id);
            $count = is_array($features) ? count($features) : 0;
            echo $count > 0 ? esc_html($count) : '0';
            break;
    }
}
add_action('manage_interpretive_stop_posts_custom_column', 'bigtrees_interpretive_stop_column_content', 10, 2);

// Make stop_number column sortable
function bigtrees_interpretive_stop_sortable_columns($columns) {
    $columns['stop_number'] = 'stop_number';
    return $columns;
}
add_filter('manage_edit-interpretive_stop_sortable_columns', 'bigtrees_interpretive_stop_sortable_columns');

// Handle sorting by stop_number
function bigtrees_interpretive_stop_orderby($query) {
    if (!is_admin() || !$query->is_main_query()) {
        return;
    }
    
    if ($query->get('orderby') === 'stop_number') {
        $query->set('meta_key', 'stop_number');
        $query->set('orderby', 'meta_value_num');
    }
}
add_action('pre_get_posts', 'bigtrees_interpretive_stop_orderby');

// Trails - Add custom columns
function bigtrees_trail_columns($columns) {
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['type'] = 'Type';
            $new_columns['distance'] = 'Distance';
            $new_columns['difficulty'] = 'Difficulty';
            $new_columns['stops_count'] = 'Stops';
        }
    }
    return $new_columns;
}
add_filter('manage_trail_posts_columns', 'bigtrees_trail_columns');

// Populate Trail custom columns
function bigtrees_trail_column_content($column, $post_id) {
    switch ($column) {
        case 'type':
            $type = get_field('type', $post_id);
            echo $type ? esc_html(ucfirst($type)) : '—';
            break;
            
        case 'distance':
            $distance = get_field('distance_miles', $post_id);
            if ($distance) {
                echo esc_html($distance) . ' miles';
            } else {
                echo '—';
            }
            break;
            
        case 'difficulty':
            $difficulty = get_field('difficulty', $post_id);
            if ($difficulty) {
                $badge_colors = [
                    'easy' => '#22c55e',
                    'moderate' => '#eab308',
                    'strenuous' => '#ef4444'
                ];
                $color = $badge_colors[$difficulty] ?? '#6b7280';
                echo '<span style="background: ' . esc_attr($color) . '; color: white; padding: 2px 8px; border-radius: 3px; font-size: 11px; text-transform: uppercase;">' . esc_html($difficulty) . '</span>';
            } else {
                echo '—';
            }
            break;
            
        case 'stops_count':
            $stops = get_posts([
                'post_type' => 'interpretive_stop',
                'posts_per_page' => -1,
                'meta_query' => [
                    [
                        'key' => 'primary_trail',
                        'value' => $post_id,
                        'compare' => '=',
                    ],
                ],
            ]);
            $count = count($stops);
            echo $count > 0 ? '<strong>' . esc_html($count) . '</strong>' : '0';
            break;
    }
}
add_action('manage_trail_posts_custom_column', 'bigtrees_trail_column_content', 10, 2);

// Make trail columns sortable
function bigtrees_trail_sortable_columns($columns) {
    $columns['type'] = 'type';
    $columns['difficulty'] = 'difficulty';
    $columns['distance'] = 'distance';
    return $columns;
}
add_filter('manage_edit-trail_sortable_columns', 'bigtrees_trail_sortable_columns');

// Facilities - Add custom columns
function bigtrees_facility_columns($columns) {
    $new_columns = [];
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['type'] = 'Type';
            $new_columns['area'] = 'Area';
        }
    }
    return $new_columns;
}
add_filter('manage_facility_posts_columns', 'bigtrees_facility_columns');

// Populate Facility custom columns
function bigtrees_facility_column_content($column, $post_id) {
    switch ($column) {
        case 'type':
            $type = get_field('type', $post_id);
            echo $type ? esc_html(str_replace('_', ' ', ucwords($type, '_'))) : '—';
            break;
            
        case 'area':
            $area = get_field('area', $post_id);
            echo $area ? esc_html($area) : '—';
            break;
    }
}
add_action('manage_facility_posts_custom_column', 'bigtrees_facility_column_content', 10, 2);

/**
 * Get complete park data
 */
function bigtrees_get_park_data() {
    $park = get_posts([
        'post_type' => 'park',
        'posts_per_page' => 1,
        'post_status' => 'publish',
    ]);
    
    if (empty($park)) {
        return new WP_Error('no_park', 'No park data found', ['status' => 404]);
    }
    
    $park_data = $park[0];
    
    // Get ACF fields if available
    $acf_fields = [];
    if (function_exists('get_fields')) {
        $acf_fields = get_fields($park_data->ID);
    }
    
    return [
        'id' => $park_data->ID,
        'name' => $park_data->post_title,
        'content' => $park_data->post_content,
        'slug' => $park_data->post_name,
        'fields' => $acf_fields ?: [],
    ];
}

/**
 * Get stops for a specific trail
 */
function bigtrees_get_trail_stops($request) {
    $trail_id = (int) $request['id'];
    
    // Verify trail exists
    $trail = get_post($trail_id);
    if (!$trail || $trail->post_type !== 'trail') {
        return new WP_Error('invalid_trail', 'Trail not found', ['status' => 404]);
    }
    
    // Get stops linked to this trail
    $stops = get_posts([
        'post_type' => 'interpretive_stop',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'meta_query' => [
            [
                'key' => 'primary_trail',
                'value' => $trail_id,
                'compare' => '=',
            ],
        ],
        'meta_key' => 'stop_number',
        'orderby' => 'meta_value_num',
        'order' => 'ASC',
    ]);
    
    $stops_data = [];
    foreach ($stops as $stop) {
        $acf_fields = [];
        if (function_exists('get_fields')) {
            $acf_fields = get_fields($stop->ID);
        }
        
        $stops_data[] = [
            'id' => $stop->ID,
            'title' => $stop->post_title,
            'content' => $stop->post_content,
            'slug' => $stop->post_name,
            'fields' => $acf_fields ?: [],
        ];
    }
    
    return $stops_data;
}

/**
 * Get all trails with their associated stops
 */
function bigtrees_get_trails_with_stops() {
    $trails = get_posts([
        'post_type' => 'trail',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC',
    ]);
    
    $trails_data = [];
    foreach ($trails as $trail) {
        $acf_fields = [];
        if (function_exists('get_fields')) {
            $acf_fields = get_fields($trail->ID);
        }
        
        // Get stops for this trail
        $stops = get_posts([
            'post_type' => 'interpretive_stop',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_query' => [
                [
                    'key' => 'primary_trail',
                    'value' => $trail->ID,
                    'compare' => '=',
                ],
            ],
            'meta_key' => 'stop_number',
            'orderby' => 'meta_value_num',
            'order' => 'ASC',
        ]);
        
        $stops_data = [];
        foreach ($stops as $stop) {
            $stop_acf = [];
            if (function_exists('get_fields')) {
                $stop_acf = get_fields($stop->ID);
            }
            
            $stops_data[] = [
                'id' => $stop->ID,
                'title' => $stop->post_title,
                'fields' => $stop_acf ?: [],
            ];
        }
        
        $trails_data[] = [
            'id' => $trail->ID,
            'title' => $trail->post_title,
            'content' => $trail->post_content,
            'slug' => $trail->post_name,
            'fields' => $acf_fields ?: [],
            'stops' => $stops_data,
        ];
    }
    
    return $trails_data;
}

/**
 * Add admin menu for import
 */
function bigtrees_add_admin_menu() {
    add_menu_page(
        'Import Big Trees Data',
        'Big Trees Import',
        'manage_options',
        'bigtrees-import',
        'bigtrees_import_page',
        'dashicons-database-import',
        30
    );
}
add_action('admin_menu', 'bigtrees_add_admin_menu');

/**
 * Import page callback
 */
function bigtrees_import_page() {
    // Check if import script exists
    // Try plugin directory first (for deployment), then parent directory (for development)
    $plugin_dir = plugin_dir_path(__FILE__);
    $import_script = $plugin_dir . 'wordpress-import.php';
    if (!file_exists($import_script)) {
        $import_script = dirname($plugin_dir) . '/wordpress/wordpress-import.php';
    }
    
    $json_file = $plugin_dir . 'bigtrees_data.json';
    if (!file_exists($json_file)) {
        $json_file = dirname($plugin_dir) . '/data/bigtrees_data.json';
    }
    
    if (isset($_POST['import_data']) && check_admin_referer('bigtrees_import')) {
        if (!file_exists($import_script)) {
            echo '<div class="notice notice-error"><p>Import script not found. Please ensure wordpress-import.php is in the plugin directory.</p></div>';
        } elseif (!file_exists($json_file)) {
            echo '<div class="notice notice-error"><p>JSON file not found. Please ensure bigtrees_data.json is in the plugin directory.</p></div>';
        } else {
            // Include and run import
            require_once $import_script;
            $results = bigtrees_import_data();
            
            if (is_wp_error($results)) {
                echo '<div class="notice notice-error"><p>Error: ' . esc_html($results->get_error_message()) . '</p></div>';
            } else {
                echo '<div class="notice notice-success"><p><strong>Import completed successfully!</strong></p>';
                echo '<ul>';
                echo '<li>Park: ' . ($results['park'] ? 'Created/Updated (ID: ' . $results['park'] . ')' : 'Failed') . '</li>';
                echo '<li>Trails: ' . count($results['trails']) . ' created/updated</li>';
                echo '<li>Stops: ' . count($results['stops']) . ' created/updated</li>';
                echo '<li>Facilities: ' . count($results['facilities']) . ' created/updated</li>';
                echo '</ul></div>';
            }
        }
    }
    
    // Handle preview of what will be deleted
    if (isset($_GET['preview_delete']) && check_admin_referer('bigtrees_preview_delete')) {
        $post_types = ['park', 'trail', 'interpretive_stop', 'facility'];
        $preview = [];
        foreach ($post_types as $post_type) {
            $posts = get_posts([
                'post_type' => $post_type,
                'posts_per_page' => -1,
                'post_status' => 'any',
            ]);
            $preview[$post_type] = $posts;
        }
        
        echo '<div class="notice notice-info"><h3>Preview: Posts that will be deleted</h3>';
        $total = 0;
        foreach ($preview as $post_type => $posts) {
            $count = count($posts);
            $total += $count;
            echo '<p><strong>' . ucwords(str_replace('_', ' ', $post_type)) . ':</strong> ' . $count . ' posts';
            if ($count > 0 && $count <= 10) {
                echo ' (';
                $titles = array_slice(array_map(function($p) { return $p->post_title; }, $posts), 0, 5);
                echo implode(', ', $titles);
                if ($count > 5) echo ', ...';
                echo ')';
            }
            echo '</p>';
        }
        echo '<p><strong>Total posts to delete: ' . $total . '</strong></p>';
        echo '</div>';
    }
    
    // Handle complete data deletion (posts + field groups)
    if (isset($_POST['delete_all_data']) && check_admin_referer('bigtrees_delete_all')) {
        $deleted = bigtrees_delete_all_data();
        if ($deleted) {
            echo '<div class="notice notice-success"><p><strong>All data deleted successfully!</strong></p>';
            echo '<ul>';
            echo '<li>Posts deleted: ' . $deleted['posts'] . '</li>';
            echo '<li>Field groups deleted: ' . $deleted['field_groups'] . '</li>';
            echo '<li>Fields deleted: ' . $deleted['fields'] . '</li>';
            echo '</ul>';
            echo '<p>You can now import fresh data and sync field groups.</p></div>';
        } else {
            echo '<div class="notice notice-error"><p><strong>Error:</strong> Could not delete all data.</p></div>';
        }
    }
    
    // Handle field group deletion
    if (isset($_POST['delete_field_groups']) && check_admin_referer('bigtrees_delete_fields')) {
        $deleted = bigtrees_delete_all_field_groups();
        if ($deleted !== false) {
            echo '<div class="notice notice-success"><p><strong>Field groups deleted!</strong> Deleted ' . $deleted . ' field groups and all their fields. You can now sync fresh field groups.</p></div>';
        } else {
            echo '<div class="notice notice-error"><p><strong>Error:</strong> Could not delete field groups. ACF functions may not be available.</p></div>';
        }
    }
    
    // Handle field group sync
    if (isset($_POST['sync_field_groups']) && check_admin_referer('bigtrees_sync_fields')) {
        // Force re-sync by clearing the option and passing force flag
        delete_option('bigtrees_fields_synced_to_db');
        // Run the sync with force=true (this will clean up orphaned fields and re-sync everything)
        $result = bigtrees_sync_field_groups_to_database(true);
        
        // Verify fields were synced
        $local_groups = function_exists('acf_get_local_field_groups') ? acf_get_local_field_groups() : [];
        $synced_count = 0;
        $field_details = [];
        foreach ($local_groups as $group) {
            $db_group = acf_get_field_group($group['key']);
            if ($db_group) {
                $fields = acf_get_fields($group['key']);
                $expected_count = isset($group['fields']) ? count($group['fields']) : 0;
                $actual_count = is_array($fields) ? count($fields) : 0;
                $field_details[] = $group['title'] . ': ' . $actual_count . '/' . $expected_count . ' fields';
                if ($actual_count > 0 && $actual_count === $expected_count) {
                    $synced_count++;
                }
            }
        }
        
        if ($synced_count === count($local_groups)) {
            echo '<div class="notice notice-success"><p><strong>Field groups synced successfully!</strong> All ' . count($local_groups) . ' field groups have been synced with their fields.</p><ul style="margin-left: 20px;"><li>' . implode('</li><li>', $field_details) . '</li></ul></div>';
        } else {
            echo '<div class="notice notice-warning"><p><strong>Field groups synced, but some fields may be missing.</strong></p><ul style="margin-left: 20px;"><li>' . implode('</li><li>', $field_details) . '</li></ul><p>Try deleting and re-syncing if fields are still missing.</p></div>';
        }
    }
    ?>
    <div class="wrap">
        <h1>Import Big Trees Data</h1>
        
        <div class="card" style="max-width: 600px; border-left: 4px solid #d63638; background: #fff5f5;">
            <h2 style="color: #d63638;">⚠️ Start Fresh - Delete All Data</h2>
            <p><strong>This will permanently delete:</strong></p>
            <ul style="margin-left: 20px;">
                <li>All <strong>Park</strong> posts (1 expected from JSON)</li>
                <li>All <strong>Trail</strong> posts (6 expected from JSON)</li>
                <li>All <strong>Interpretive Stop</strong> posts (26 expected from JSON)</li>
                <li>All <strong>Facility</strong> posts (6 expected from JSON)</li>
                <li>All ACF field groups and fields (4 groups: Park Info, Trail Details, Stop Details, Facility Details)</li>
                <li>All related metadata and JSON files</li>
            </ul>
            <p style="color: #d63638;"><strong>This action cannot be undone!</strong></p>
            <p><strong>Note:</strong> These are custom post types created specifically for this Big Trees project. No standard WordPress posts (Pages, Posts) will be affected.</p>
            <div style="margin-top: 15px;">
                <a href="<?php echo wp_nonce_url(add_query_arg('preview_delete', '1'), 'bigtrees_preview_delete'); ?>" class="button">Preview What Will Be Deleted</a>
                <form method="post" style="display: inline-block; margin-left: 10px;">
                    <?php wp_nonce_field('bigtrees_delete_all'); ?>
                    <input type="submit" name="delete_all_data" class="button button-primary" value="Delete All Data" onclick="return confirm('⚠️ WARNING: This will permanently delete ALL Big Trees data (posts, field groups, fields). This cannot be undone!\\n\\nAre you absolutely sure you want to continue?');">
                </form>
            </div>
        </div>
        
        <div class="card" style="max-width: 600px; margin-top: 20px;">
            <h2>Data Import</h2>
            <p>This will import data from <code>bigtrees_data.json</code> into WordPress.</p>
            
            <?php if (!file_exists($json_file)): ?>
                <div class="notice notice-warning">
                    <p><strong>Warning:</strong> <code>bigtrees_data.json</code> not found in plugin directory.</p>
                    <p>Please upload the JSON file to: <code><?php echo esc_html(plugin_dir_path(__FILE__)); ?></code></p>
                </div>
            <?php endif; ?>
            
            <form method="post">
                <?php wp_nonce_field('bigtrees_import'); ?>
                <p><strong>Note:</strong> Running this multiple times may create duplicate posts. Delete existing posts first if needed.</p>
                <p>
                    <input type="submit" name="import_data" class="button button-primary button-large" value="Import Data">
                </p>
            </form>
        </div>
        
        <div class="card" style="max-width: 600px; margin-top: 20px;">
            <h2>ACF Field Groups</h2>
            <p>Field groups are registered programmatically in code. To make them visible and editable in <strong>Custom Fields > Field Groups</strong>, sync them to the database.</p>
            
            <?php if (get_option('bigtrees_fields_synced_to_db')): ?>
                <div class="notice notice-success inline">
                    <p>✓ Field groups have been synced to database. You can view them in <a href="<?php echo admin_url('edit.php?post_type=acf-field-group'); ?>">Custom Fields > Field Groups</a>.</p>
                </div>
            <?php else: ?>
                <div class="notice notice-info inline">
                    <p>Field groups are currently only in code. Sync them to make them visible in the admin.</p>
                </div>
            <?php endif; ?>
            
            <div class="notice notice-warning inline" style="margin-top: 10px;">
                <p><strong>Important:</strong> If fields are not showing in exports or the admin, delete all field groups first, then re-sync for a clean start.</p>
            </div>
            
            <div style="margin-top: 15px; padding: 15px; background: #f0f0f1; border-left: 4px solid #d63638;">
                <h3 style="margin-top: 0;">Start Fresh</h3>
                <p>Delete all existing field groups and fields, then re-sync from code. This will remove any corrupted or orphaned data.</p>
                <form method="post" style="margin-top: 10px;">
                    <?php wp_nonce_field('bigtrees_delete_fields'); ?>
                    <input type="submit" name="delete_field_groups" class="button button-primary" value="Delete All Field Groups" onclick="return confirm('Are you sure? This will delete all field groups and fields. You can re-sync them after.');">
                </form>
            </div>
            
            <form method="post" style="margin-top: 20px;">
                <?php wp_nonce_field('bigtrees_sync_fields'); ?>
                <p>
                    <input type="submit" name="sync_field_groups" class="button button-secondary button-large" value="Sync Field Groups to Database">
                </p>
            </form>
        </div>
        
        <div class="card" style="max-width: 600px; margin-top: 20px;">
            <h2>REST API Endpoints</h2>
            <p>After importing, test these endpoints:</p>
            <ul>
                <li><code><?php echo esc_url(rest_url('wp/v2/park')); ?></code></li>
                <li><code><?php echo esc_url(rest_url('wp/v2/trail')); ?></code></li>
                <li><code><?php echo esc_url(rest_url('wp/v2/interpretive_stop')); ?></code></li>
                <li><code><?php echo esc_url(rest_url('wp/v2/facility')); ?></code></li>
                <li><code><?php echo esc_url(rest_url('bigtrees/v1/park-data')); ?></code></li>
                <li><code><?php echo esc_url(rest_url('bigtrees/v1/trails-with-stops')); ?></code></li>
            </ul>
        </div>
    </div>
    <?php
}

