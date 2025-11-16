<?php
/**
 * Plugin Name: Big Trees ACF Debug
 * Description: Debug tool for ACF field groups and fields - shows what exists in local vs database
 * Version: 1.0
 * Author: Big Trees CMS
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add debug menu to WordPress admin
 */
function bigtrees_acf_debug_menu() {
    add_menu_page(
        'ACF Debug',
        'ACF Debug',
        'manage_options',
        'bigtrees-acf-debug',
        'bigtrees_acf_debug_page',
        'dashicons-search',
        99
    );
}
add_action('admin_menu', 'bigtrees_acf_debug_menu');

/**
 * Debug page output
 */
function bigtrees_acf_debug_page() {
    if (!function_exists('acf_get_field_groups') || !function_exists('acf_get_local_field_groups')) {
        echo '<div class="wrap"><h1>ACF Debug</h1><p>ACF plugin is not active.</p></div>';
        return;
    }
    
    ?>
    <div class="wrap">
        <h1>ACF Field Groups & Fields Debug</h1>
        
        <?php
        // Get all field groups (database)
        $db_groups = acf_get_field_groups();
        
        // Get all local field groups
        $local_groups = acf_get_local_field_groups();
        
        // Get sync status
        $is_synced = get_option('bigtrees_fields_synced_to_db');
        ?>
        
        <div class="card" style="margin-top: 20px;">
            <h2>Sync Status</h2>
            <p><strong>Synced to Database:</strong> <?php echo $is_synced ? 'Yes ✓' : 'No ✗'; ?></p>
            <p><strong>Database Groups:</strong> <?php echo count($db_groups); ?></p>
            <p><strong>Local Groups:</strong> <?php echo count($local_groups); ?></p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h2>Database Field Groups</h2>
            <?php if (empty($db_groups)): ?>
                <p>No field groups found in database.</p>
            <?php else: ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Key</th>
                            <th>Title</th>
                            <th>Fields (via acf_get_fields)</th>
                            <th>Fields (direct query)</th>
                            <th>Post ID</th>
                            <th>Post Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($db_groups as $group): ?>
                            <?php
                            $group_key = $group['key'];
                            $fields_via_acf = acf_get_fields($group_key);
                            $fields_count_acf = is_array($fields_via_acf) ? count($fields_via_acf) : 0;
                            
                            // Direct query for field posts
                            $field_posts = get_posts([
                                'post_type' => 'acf-field',
                                'posts_per_page' => -1,
                                'meta_query' => [
                                    [
                                        'key' => 'parent',
                                        'value' => $group_key,
                                        'compare' => '=',
                                    ],
                                ],
                            ]);
                            $fields_count_db = count($field_posts);
                            
                            $group_post = get_posts([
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
                            $group_post_id = !empty($group_post) ? $group_post[0]->ID : 'N/A';
                            $group_post_name = !empty($group_post) ? $group_post[0]->post_name : 'N/A';
                            ?>
                            <tr>
                                <td><code><?php echo esc_html($group_key); ?></code></td>
                                <td><strong><?php echo esc_html($group['title']); ?></strong></td>
                                <td>
                                    <?php if ($fields_count_acf > 0): ?>
                                        <span style="color: green;"><?php echo $fields_count_acf; ?> fields</span>
                                    <?php else: ?>
                                        <span style="color: red;">0 fields</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($fields_count_db > 0): ?>
                                        <span style="color: green;"><?php echo $fields_count_db; ?> posts</span>
                                    <?php else: ?>
                                        <span style="color: red;">0 posts</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html($group_post_id); ?></td>
                                <td><code><?php echo esc_html($group_post_name); ?></code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h2>Field Details for Each Group</h2>
            <?php foreach ($db_groups as $group): ?>
                <?php
                $group_key = $group['key'];
                $fields = acf_get_fields($group_key);
                ?>
                <div style="margin-bottom: 30px; padding: 15px; border: 1px solid #ddd;">
                    <h3><?php echo esc_html($group['title']); ?> (<code><?php echo esc_html($group_key); ?></code>)</h3>
                    
                    <?php if (empty($fields)): ?>
                        <p style="color: red;"><strong>No fields found via acf_get_fields()</strong></p>
                        
                        <?php
                        // Try direct query
                        $field_posts = get_posts([
                            'post_type' => 'acf-field',
                            'posts_per_page' => -1,
                            'meta_query' => [
                                [
                                    'key' => 'parent',
                                    'value' => $group_key,
                                    'compare' => '=',
                                ],
                            ],
                        ]);
                        ?>
                        
                        <?php if (!empty($field_posts)): ?>
                            <p><strong>But found <?php echo count($field_posts); ?> field posts in database:</strong></p>
                            <ul>
                                <?php foreach ($field_posts as $field_post): ?>
                                    <?php
                                    $field_key = get_post_meta($field_post->ID, 'field_key', true);
                                    $field_name = get_post_meta($field_post->ID, 'field_name', true);
                                    $field_label = get_post_meta($field_post->ID, 'field_label', true);
                                    $parent_meta = get_post_meta($field_post->ID, 'parent', true);
                                    ?>
                                    <li>
                                        <strong><?php echo esc_html($field_label ?: $field_name); ?></strong>
                                        - Key: <code><?php echo esc_html($field_key); ?></code>
                                        - Name: <code><?php echo esc_html($field_name); ?></code>
                                        - Parent meta: <code><?php echo esc_html($parent_meta); ?></code>
                                        - Post parent: <?php echo $field_post->post_parent; ?>
                                        <?php if ($parent_meta !== $group_key): ?>
                                            <span style="color: red;">⚠ Parent mismatch!</span>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p style="color: red;">No field posts found in database either.</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p><strong><?php echo count($fields); ?> fields found:</strong></p>
                        <ul>
                            <?php foreach ($fields as $field): ?>
                                <li>
                                    <strong><?php echo esc_html($field['label']); ?></strong>
                                    - Key: <code><?php echo esc_html($field['key']); ?></code>
                                    - Name: <code><?php echo esc_html($field['name']); ?></code>
                                    - Type: <?php echo esc_html($field['type']); ?>
                                    - Parent: <code><?php echo esc_html($field['parent'] ?? 'N/A'); ?></code>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h2>Local Field Groups (Code)</h2>
            <?php if (empty($local_groups)): ?>
                <p>No local field groups registered (this is expected if synced to database).</p>
            <?php else: ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Key</th>
                            <th>Title</th>
                            <th>Fields Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($local_groups as $group): ?>
                            <tr>
                                <td><code><?php echo esc_html($group['key']); ?></code></td>
                                <td><strong><?php echo esc_html($group['title']); ?></strong></td>
                                <td><?php echo isset($group['fields']) ? count($group['fields']) : 0; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h2>All ACF Field Posts in Database</h2>
            <?php
            $all_field_posts = get_posts([
                'post_type' => 'acf-field',
                'posts_per_page' => -1,
                'post_status' => 'any',
            ]);
            ?>
            <p><strong>Total field posts:</strong> <?php echo count($all_field_posts); ?></p>
            
            <?php if (!empty($all_field_posts)): ?>
                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <th>Post ID</th>
                            <th>Post Name</th>
                            <th>Field Key (meta)</th>
                            <th>Field Name</th>
                            <th>Field Label</th>
                            <th>Parent (meta)</th>
                            <th>Post Parent</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_field_posts as $field_post): ?>
                            <?php
                            $field_key = get_post_meta($field_post->ID, 'field_key', true);
                            $field_name = get_post_meta($field_post->ID, 'field_name', true);
                            $field_label = get_post_meta($field_post->ID, 'field_label', true);
                            $parent_meta = get_post_meta($field_post->ID, 'parent', true);
                            ?>
                            <tr>
                                <td><?php echo $field_post->ID; ?></td>
                                <td><code><?php echo esc_html($field_post->post_name); ?></code></td>
                                <td><code><?php echo esc_html($field_key); ?></code></td>
                                <td><code><?php echo esc_html($field_name); ?></code></td>
                                <td><?php echo esc_html($field_label); ?></td>
                                <td><code><?php echo esc_html($parent_meta); ?></code></td>
                                <td><?php echo $field_post->post_parent; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="card" style="margin-top: 20px; background: #fff3cd;">
            <h2>Quick Actions</h2>
            <form method="post" action="">
                <?php wp_nonce_field('bigtrees_debug_actions'); ?>
                <p>
                    <button type="submit" name="clear_acf_cache" class="button">Clear ACF Cache</button>
                    <button type="submit" name="check_field_links" class="button">Check Field Parent Links</button>
                    <button type="submit" name="test_field_creation" class="button button-primary">Test Field Creation</button>
                </p>
            </form>
            
            <?php
            if (isset($_POST['clear_acf_cache']) && check_admin_referer('bigtrees_debug_actions')) {
                if (function_exists('acf_get_store')) {
                    acf_get_store('field-groups')->reset();
                    acf_get_store('fields')->reset();
                    echo '<div class="notice notice-success"><p>ACF cache cleared!</p></div>';
                }
            }
            
            if (isset($_POST['check_field_links']) && check_admin_referer('bigtrees_debug_actions')) {
                $issues = [];
                foreach ($db_groups as $group) {
                    $group_key = $group['key'];
                    $field_posts = get_posts([
                        'post_type' => 'acf-field',
                        'posts_per_page' => -1,
                        'meta_query' => [
                            [
                                'key' => 'parent',
                                'value' => $group_key,
                                'compare' => '=',
                            ],
                        ],
                    ]);
                    
                    $fields_via_acf = acf_get_fields($group_key);
                    if (count($field_posts) > 0 && empty($fields_via_acf)) {
                        $issues[] = $group['title'] . ': Has ' . count($field_posts) . ' field posts but acf_get_fields() returns empty';
                    }
                }
                
                if (empty($issues)) {
                    echo '<div class="notice notice-success"><p>All field links appear correct!</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p><strong>Issues found:</strong></p><ul>';
                    foreach ($issues as $issue) {
                        echo '<li>' . esc_html($issue) . '</li>';
                    }
                    echo '</ul></div>';
                }
            }
            
            if (isset($_POST['test_field_creation']) && check_admin_referer('bigtrees_debug_actions')) {
                // Test if acf_update_field() actually creates posts
                $test_group_key = 'group_stop_details';
                $test_field = [
                    'key' => 'field_test_debug_field',
                    'label' => 'Test Debug Field',
                    'name' => 'test_debug_field',
                    'type' => 'text',
                    'parent' => $test_group_key,
                    'menu_order' => 999,
                ];
                
                echo '<div class="notice notice-info"><h3>Testing Field Creation</h3>';
                
                // Check if function exists
                if (!function_exists('acf_update_field')) {
                    echo '<p style="color: red;"><strong>ERROR:</strong> acf_update_field() function does not exist!</p>';
                } else {
                    echo '<p>✓ acf_update_field() function exists</p>';
                    
                    // Try to create the field
                    $result = acf_update_field($test_field);
                    
                    if ($result) {
                        echo '<p style="color: green;">✓ acf_update_field() returned: ' . (is_array($result) ? 'Array' : var_export($result, true)) . '</p>';
                        
                        // Check if post was created
                        $field_post = get_posts([
                            'post_type' => 'acf-field',
                            'posts_per_page' => 1,
                            'meta_query' => [
                                [
                                    'key' => 'field_key',
                                    'value' => 'field_test_debug_field',
                                    'compare' => '=',
                                ],
                            ],
                        ]);
                        
                        if (!empty($field_post)) {
                            echo '<p style="color: green;">✓ Field post created! Post ID: ' . $field_post[0]->ID . '</p>';
                            echo '<p>Post name: ' . $field_post[0]->post_name . '</p>';
                            echo '<p>Parent meta: ' . get_post_meta($field_post[0]->ID, 'parent', true) . '</p>';
                            
                            // Clean up test field
                            wp_delete_post($field_post[0]->ID, true);
                            echo '<p>✓ Test field cleaned up</p>';
                        } else {
                            echo '<p style="color: red;"><strong>ERROR:</strong> acf_update_field() returned success but no post was created!</p>';
                            echo '<p>This means acf_update_field() is not working correctly.</p>';
                        }
                    } else {
                        echo '<p style="color: red;"><strong>ERROR:</strong> acf_update_field() returned false/empty</p>';
                    }
                }
                
                // Also test acf_get_field
                if (function_exists('acf_get_field')) {
                    $retrieved = acf_get_field('field_test_debug_field');
                    if ($retrieved) {
                        echo '<p style="color: green;">✓ acf_get_field() can retrieve the field</p>';
                    } else {
                        echo '<p style="color: orange;">⚠ acf_get_field() cannot retrieve the field (might be expected if creation failed)</p>';
                    }
                }
                
                echo '</div>';
            }
            
            if (isset($_POST['check_json_storage']) && check_admin_referer('bigtrees_debug_actions')) {
                echo '<div class="notice notice-info"><h3>Checking ACF Storage Method</h3>';
                
                // Check for local JSON directory
                $json_paths = [];
                if (defined('ACF_JSON')) {
                    $json_paths[] = ACF_JSON;
                }
                
                // Check theme
                $theme_json = get_stylesheet_directory() . '/acf-json';
                if (file_exists($theme_json)) {
                    $json_paths[] = $theme_json;
                }
                
                // Check plugin
                $plugin_json = WP_PLUGIN_DIR . '/bigtrees-cms/acf-json';
                if (file_exists($plugin_json)) {
                    $json_paths[] = $plugin_json;
                }
                
                if (!empty($json_paths)) {
                    echo '<p style="color: orange;"><strong>⚠ Found ACF JSON directories:</strong></p><ul>';
                    foreach ($json_paths as $path) {
                        echo '<li>' . esc_html($path);
                        if (file_exists($path)) {
                            $files = glob($path . '/*.json');
                            echo ' - ' . count($files) . ' JSON files';
                        }
                        echo '</li>';
                    }
                    echo '</ul>';
                    echo '<p><strong>If ACF is using JSON storage, fields won\'t be in database posts!</strong></p>';
                } else {
                    echo '<p>No ACF JSON directories found. ACF should be using database storage.</p>';
                }
                
                // Check ACF settings
                if (function_exists('acf_get_setting')) {
                    $save_json = acf_get_setting('save_json');
                    $load_json = acf_get_setting('load_json');
                    echo '<p>ACF save_json setting: ' . ($save_json ? esc_html($save_json) : 'Not set') . '</p>';
                    echo '<p>ACF load_json setting: ' . ($load_json ? (is_array($load_json) ? implode(', ', $load_json) : esc_html($load_json)) : 'Not set') . '</p>';
                }
                
                echo '</div>';
            }
            ?>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h2>Additional Diagnostics</h2>
            <form method="post" action="">
                <?php wp_nonce_field('bigtrees_debug_actions'); ?>
                <p>
                    <button type="submit" name="check_json_storage" class="button">Check ACF JSON Storage</button>
                </p>
            </form>
        </div>
    </div>
    <?php
}

