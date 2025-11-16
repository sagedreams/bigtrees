<?php
/**
 * WordPress Import Script for Big Trees Trail Guide Data
 * 
 * This script imports data from bigtrees_data.json into WordPress
 * as Custom Post Types with ACF fields.
 * 
 * Usage:
 * 1. Place this file in your WordPress theme or create as a plugin
 * 2. Ensure ACF is installed and active
 * 3. Register custom post types first
 * 4. Run via WP-CLI: wp eval-file wordpress-import.php
 *    OR create an admin page to run it
 */

// Security check
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Import Big Trees data from JSON file
 */
function bigtrees_import_data() {
    // Path to your JSON file - try multiple locations
    $plugin_dir = plugin_dir_path(__FILE__);
    $json_file = $plugin_dir . 'bigtrees_data.json';
    
    // Try parent directory structure (for development)
    if (!file_exists($json_file)) {
        $json_file = dirname($plugin_dir) . '/data/bigtrees_data.json';
    }
    
    // Try theme directory as fallback
    if (!file_exists($json_file)) {
        $json_file = get_template_directory() . '/bigtrees_data.json';
    }
    
    if (!file_exists($json_file)) {
        return new WP_Error('file_not_found', 'JSON file not found. Please ensure bigtrees_data.json is in the plugin directory, data folder, or theme directory.');
    }
    
    $json_data = file_get_contents($json_file);
    $data = json_decode($json_data, true);
    
    if (!$data) {
        return new WP_Error('invalid_json', 'Invalid JSON data');
    }
    
    $results = [
        'park' => null,
        'trails' => [],
        'stops' => [],
        'facilities' => []
    ];
    
    // Import Park Information
    if (isset($data['park'])) {
        $results['park'] = bigtrees_import_park($data['park']);
    }
    
    // Import Trails
    if (isset($data['trails']) && is_array($data['trails'])) {
        foreach ($data['trails'] as $trail) {
            $trail_id = bigtrees_import_trail($trail);
            if ($trail_id) {
                $results['trails'][] = $trail_id;
            }
        }
    }
    
    // Import Interpretive Stops
    if (isset($data['interpretive_stops']) && is_array($data['interpretive_stops'])) {
        foreach ($data['interpretive_stops'] as $stop) {
            $stop_id = bigtrees_import_stop($stop, $data['trails'] ?? []);
            if ($stop_id) {
                $results['stops'][] = $stop_id;
            }
        }
    }
    
    // Import Facilities
    if (isset($data['facilities']) && is_array($data['facilities'])) {
        foreach ($data['facilities'] as $facility) {
            $facility_id = bigtrees_import_facility($facility);
            if ($facility_id) {
                $results['facilities'][] = $facility_id;
            }
        }
    }
    
    return $results;
}

/**
 * Import Park Information
 */
function bigtrees_import_park($park_data) {
    $post_data = [
        'post_title' => $park_data['name'] ?? 'Park Information',
        'post_content' => $park_data['welcome_note'] ?? '',
        'post_status' => 'publish',
        'post_type' => 'park',
        'post_author' => 1,
    ];
    
    // Check if park post already exists
    $existing = get_posts([
        'post_type' => 'park',
        'posts_per_page' => 1,
        'post_status' => 'any'
    ]);
    
    if (!empty($existing)) {
        $post_data['ID'] = $existing[0]->ID;
        $post_id = wp_update_post($post_data);
    } else {
        $post_id = wp_insert_post($post_data);
    }
    
    if (is_wp_error($post_id)) {
        return false;
    }
    
    // Update ACF fields
    if (function_exists('update_field')) {
        update_field('grove', $park_data['grove'] ?? '', $post_id);
        update_field('welcome_note', $park_data['welcome_note'] ?? '', $post_id);
        update_field('ranger_station_phone', $park_data['contact']['ranger_station_phone'] ?? '', $post_id);
        update_field('tty_relay', $park_data['contact']['tty_relay'] ?? '', $post_id);
        update_field('accessibility_notes', $park_data['accessibility_notes'] ?? [], $post_id);
    }
    
    return $post_id;
}

/**
 * Import Trail
 */
function bigtrees_import_trail($trail_data) {
    $post_data = [
        'post_title' => $trail_data['name'] ?? 'Unnamed Trail',
        'post_content' => $trail_data['description'] ?? '',
        'post_status' => 'publish',
        'post_type' => 'trail',
        'post_author' => 1,
    ];
    
    // Check if trail already exists
    $existing = get_posts([
        'post_type' => 'trail',
        'title' => $trail_data['name'],
        'posts_per_page' => 1,
        'post_status' => 'any'
    ]);
    
    if (!empty($existing)) {
        $post_data['ID'] = $existing[0]->ID;
        $post_id = wp_update_post($post_data);
    } else {
        $post_id = wp_insert_post($post_data);
    }
    
    if (is_wp_error($post_id)) {
        return false;
    }
    
    // Update ACF fields
    if (function_exists('update_field')) {
        update_field('type', $trail_data['type'] ?? '', $post_id);
        update_field('distance_miles', $trail_data['distance_miles'] ?? null, $post_id);
        update_field('estimated_time_hours', $trail_data['estimated_time_hours'] ?? null, $post_id);
        update_field('difficulty', $trail_data['difficulty'] ?? '', $post_id);
        update_field('notable_features', $trail_data['notable_features'] ?? [], $post_id);
        update_field('wayfinding', $trail_data['wayfinding'] ?? [], $post_id);
        update_field('visitor_guidelines', $trail_data['visitor_guidelines'] ?? [], $post_id);
        
        if (isset($trail_data['elevation_change_feet'])) {
            update_field('elevation_change_feet', $trail_data['elevation_change_feet'], $post_id);
        }
        
        if (isset($trail_data['safety_notes'])) {
            update_field('safety_notes', $trail_data['safety_notes'], $post_id);
        }
    }
    
    return $post_id;
}

/**
 * Import Interpretive Stop
 */
function bigtrees_import_stop($stop_data, $trails_data = []) {
    $post_data = [
        'post_title' => $stop_data['title'] ?? "Stop {$stop_data['stop_number']}",
        'post_content' => implode("\n", $stop_data['key_features'] ?? []),
        'post_status' => 'publish',
        'post_type' => 'interpretive_stop',
        'post_author' => 1,
    ];
    
    // Check if stop already exists
    $existing = get_posts([
        'post_type' => 'interpretive_stop',
        'meta_key' => 'stop_number',
        'meta_value' => $stop_data['stop_number'],
        'posts_per_page' => 1,
        'post_status' => 'any'
    ]);
    
    if (!empty($existing)) {
        $post_data['ID'] = $existing[0]->ID;
        $post_id = wp_update_post($post_data);
    } else {
        $post_id = wp_insert_post($post_data);
    }
    
    if (is_wp_error($post_id)) {
        return false;
    }
    
    // Update ACF fields
    if (function_exists('update_field')) {
        update_field('stop_number', $stop_data['stop_number'] ?? 0, $post_id);
        update_field('key_features', $stop_data['key_features'] ?? [], $post_id);
        
        // Link to trail
        if (isset($stop_data['primary_trail'])) {
            $trail_post = get_posts([
                'post_type' => 'trail',
                'title' => $stop_data['primary_trail'],
                'posts_per_page' => 1
            ]);
            if (!empty($trail_post)) {
                update_field('primary_trail', $trail_post[0]->ID, $post_id);
            }
        }
        
        // Historical notes - store as JSON string for complex nested data
        if (isset($stop_data['historical_notes'])) {
            $historical_json = is_array($stop_data['historical_notes']) 
                ? json_encode($stop_data['historical_notes'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                : $stop_data['historical_notes'];
            update_field('historical_notes', $historical_json, $post_id);
        }
        
        // Ecology notes - store as JSON string
        if (isset($stop_data['ecology_notes'])) {
            $ecology_json = is_array($stop_data['ecology_notes']) 
                ? json_encode($stop_data['ecology_notes'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                : $stop_data['ecology_notes'];
            update_field('ecology_notes', $ecology_json, $post_id);
        }
        
        // Measurements - store as JSON string
        if (isset($stop_data['measurements'])) {
            $measurements_json = is_array($stop_data['measurements']) 
                ? json_encode($stop_data['measurements'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                : $stop_data['measurements'];
            update_field('measurements', $measurements_json, $post_id);
        }
        
        // Management notes - store as JSON string
        if (isset($stop_data['management_notes'])) {
            $management_json = is_array($stop_data['management_notes']) 
                ? json_encode($stop_data['management_notes'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                : $stop_data['management_notes'];
            update_field('management_notes', $management_json, $post_id);
        }
        
        // Visitor guidelines
        if (isset($stop_data['visitor_guidelines'])) {
            update_field('visitor_guidelines', $stop_data['visitor_guidelines'], $post_id);
        }
    }
    
    return $post_id;
}

/**
 * Import Facility
 */
function bigtrees_import_facility($facility_data) {
    $post_data = [
        'post_title' => $facility_data['name'] ?? 'Unnamed Facility',
        'post_content' => $facility_data['description'] ?? '',
        'post_status' => 'publish',
        'post_type' => 'facility',
        'post_author' => 1,
    ];
    
    // Check if facility already exists
    $existing = get_posts([
        'post_type' => 'facility',
        'title' => $facility_data['name'],
        'posts_per_page' => 1,
        'post_status' => 'any'
    ]);
    
    if (!empty($existing)) {
        $post_data['ID'] = $existing[0]->ID;
        $post_id = wp_update_post($post_data);
    } else {
        $post_id = wp_insert_post($post_data);
    }
    
    if (is_wp_error($post_id)) {
        return false;
    }
    
    // Update ACF fields
    if (function_exists('update_field')) {
        update_field('type', $facility_data['type'] ?? '', $post_id);
        update_field('area', $facility_data['area'] ?? '', $post_id);
        update_field('services', $facility_data['services'] ?? [], $post_id);
        
        if (isset($facility_data['contact'])) {
            update_field('contact', $facility_data['contact'], $post_id);
        }
        
        if (isset($facility_data['notes'])) {
            update_field('notes', $facility_data['notes'], $post_id);
        }
        
        if (isset($facility_data['accessibility_notes'])) {
            update_field('accessibility_notes', $facility_data['accessibility_notes'], $post_id);
        }
        
        // Campsite numbering - store as JSON string for complex nested data
        if (isset($facility_data['campsite_numbering'])) {
            $campsite_json = is_array($facility_data['campsite_numbering']) 
                ? json_encode($facility_data['campsite_numbering'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
                : $facility_data['campsite_numbering'];
            update_field('campsite_numbering', $campsite_json, $post_id);
        }
    }
    
    return $post_id;
}

// If running directly via WP-CLI or admin page
if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::line('Starting Big Trees data import...');
    $results = bigtrees_import_data();
    if (is_wp_error($results)) {
        WP_CLI::error($results->get_error_message());
    } else {
        WP_CLI::success('Import completed!');
        WP_CLI::line('Park: ' . ($results['park'] ?: 'Failed'));
        WP_CLI::line('Trails: ' . count($results['trails']));
        WP_CLI::line('Stops: ' . count($results['stops']));
        WP_CLI::line('Facilities: ' . count($results['facilities']));
    }
}

