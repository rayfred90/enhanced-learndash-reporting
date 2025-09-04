<?php
/**
 * Debug page for testing real-time data
 *
 * This file can be accessed via: /wp-content/plugins/learndash-enhanced-reporting/debug-realtime.php
 * Remove this file in production
 */

// Load WordPress
define('WP_USE_THEMES', false);
require_once('../../../wp-load.php');

// Check if user is admin
if (!current_user_can('manage_options')) {
    wp_die('Access denied');
}

// Load our plugin classes
require_once(plugin_dir_path(__FILE__) . 'includes/utils/class-ler-realtime-data-helper.php');
require_once(plugin_dir_path(__FILE__) . 'includes/query/class-ler-learner-query.php');

?>
<!DOCTYPE html>
<html>
<head>
    <title>LER Real-time Data Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .debug-section { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .debug-title { font-weight: bold; color: #333; margin-bottom: 10px; }
        .debug-data { background: #f9f9f9; padding: 10px; overflow-x: auto; }
        pre { margin: 0; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
    </style>
</head>
<body>

<h1>LearnDash Enhanced Reporting - Real-time Data Debug</h1>

<?php
// Test real-time data helper
echo '<div class="debug-section">';
echo '<div class="debug-title">Testing Real-time Data Helper</div>';

// Get first user for testing
$test_user = get_users(array('number' => 1));
if (!empty($test_user)) {
    $user_id = $test_user[0]->ID;
    echo '<div class="info">Testing with User ID: ' . $user_id . ' (' . $test_user[0]->display_name . ')</div>';
    
    try {
        $enrolled_courses = LER_Realtime_Data_Helper::get_user_enrolled_courses_count($user_id);
        echo '<div class="success">✓ Enrolled courses: ' . $enrolled_courses . '</div>';
        
        $completed_courses = LER_Realtime_Data_Helper::get_user_completed_courses_count($user_id);
        echo '<div class="success">✓ Completed courses: ' . $completed_courses . '</div>';
        
        $completion_rate = LER_Realtime_Data_Helper::get_user_completion_rate($user_id);
        echo '<div class="success">✓ Completion rate: ' . $completion_rate . '%</div>';
        
        $time_spent = LER_Realtime_Data_Helper::get_user_total_time_spent($user_id);
        echo '<div class="success">✓ Time spent: ' . $time_spent . ' minutes</div>';
        
        $avg_score = LER_Realtime_Data_Helper::get_user_avg_quiz_score($user_id);
        echo '<div class="success">✓ Average quiz score: ' . $avg_score . '%</div>';
        
        $last_login = LER_Realtime_Data_Helper::get_user_last_login($user_id);
        echo '<div class="success">✓ Last login: ' . ($last_login ?: 'Never') . '</div>';
        
    } catch (Exception $e) {
        echo '<div class="error">✗ Error testing real-time data helper: ' . $e->getMessage() . '</div>';
    }
} else {
    echo '<div class="error">✗ No users found for testing</div>';
}

echo '</div>';

// Test learner query
echo '<div class="debug-section">';
echo '<div class="debug-title">Testing Learner Query Class</div>';

try {
    $learner_query = new LER_Learner_Query();
    echo '<div class="success">✓ LER_Learner_Query class loaded successfully</div>';
    
    if (!empty($test_user)) {
        $learner_data = $learner_query->get_learner($user_id);
        echo '<div class="debug-data">';
        echo '<pre>' . print_r($learner_data, true) . '</pre>';
        echo '</div>';
    }
    
} catch (Exception $e) {
    echo '<div class="error">✗ Error testing learner query: ' . $e->getMessage() . '</div>';
}

echo '</div>';

// Test API endpoints simulation
echo '<div class="debug-section">';
echo '<div class="debug-title">Testing API Class</div>';

try {
    require_once(plugin_dir_path(__FILE__) . 'includes/api/class-ler-api.php');
    $api = new LER_API();
    echo '<div class="success">✓ LER_API class loaded successfully</div>';
    
    // Simulate API request
    $request = new WP_REST_Request('GET', '/ler/v1/learners-realtime');
    $request->set_param('limit', 5);
    
    $response = $api->get_learners_data_realtime($request);
    if (is_wp_error($response)) {
        echo '<div class="error">✗ API Error: ' . $response->get_error_message() . '</div>';
    } else {
        echo '<div class="success">✓ Real-time learners API working</div>';
        echo '<div class="debug-data">';
        echo '<pre>' . print_r($response->get_data(), true) . '</pre>';
        echo '</div>';
    }
    
} catch (Exception $e) {
    echo '<div class="error">✗ Error testing API: ' . $e->getMessage() . '</div>';
}

echo '</div>';

// Database checks
echo '<div class="debug-section">';
echo '<div class="debug-title">Database Status</div>';

global $wpdb;

// Check LearnDash tables
$ld_tables = array(
    $wpdb->prefix . 'learndash_user_activity',
    $wpdb->users,
    $wpdb->usermeta,
    $wpdb->posts
);

foreach ($ld_tables as $table) {
    $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
    if ($count !== null) {
        echo '<div class="success">✓ Table ' . $table . ': ' . $count . ' records</div>';
    } else {
        echo '<div class="error">✗ Table ' . $table . ': Not accessible</div>';
    }
}

echo '</div>';

// WordPress and LearnDash version info
echo '<div class="debug-section">';
echo '<div class="debug-title">System Information</div>';
echo '<div class="info">WordPress Version: ' . get_bloginfo('version') . '</div>';
echo '<div class="info">PHP Version: ' . PHP_VERSION . '</div>';

if (defined('LEARNDASH_VERSION')) {
    echo '<div class="success">✓ LearnDash Version: ' . LEARNDASH_VERSION . '</div>';
} else {
    echo '<div class="error">✗ LearnDash not detected</div>';
}

if (function_exists('learndash_user_get_enrolled_courses')) {
    echo '<div class="success">✓ LearnDash functions available</div>';
} else {
    echo '<div class="error">✗ LearnDash functions not available</div>';
}

echo '</div>';

?>

<div class="debug-section">
    <div class="debug-title">Next Steps</div>
    <div class="info">
        <p>If all tests pass above, your real-time data system is working correctly!</p>
        <p>You can now:</p>
        <ul>
            <li>Test the frontend with the new API endpoints</li>
            <li>Check the learners page in your WordPress admin</li>
            <li>Verify data updates in real-time</li>
        </ul>
        <p><strong>Remember to delete this debug file in production!</strong></p>
    </div>
</div>

</body>
</html>
