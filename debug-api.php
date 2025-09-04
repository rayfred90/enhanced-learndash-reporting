<?php
/**
 * Debug API connectivity for LearnDash Enhanced Reporting
 */

// Check if we're in WordPress environment
if (!defined('ABSPATH')) {
    echo "Not in WordPress environment\n";
    exit;
}

// Check if REST API is working
$rest_url = rest_url('ler/v1/dashboard-realtime');
echo "REST URL: " . $rest_url . "\n";

// Check if LER_API class exists
if (class_exists('LER_API')) {
    echo "LER_API class exists\n";
} else {
    echo "LER_API class does NOT exist\n";
}

// Check if dashboard endpoint classes exist
if (class_exists('LER_Dashboard_API')) {
    echo "LER_Dashboard_API class exists\n";
} else {
    echo "LER_Dashboard_API class does NOT exist\n";
}

// Check if analytics helper classes exist
if (class_exists('LER_Dashboard_Analytics_Helper')) {
    echo "LER_Dashboard_Analytics_Helper class exists\n";
} else {
    echo "LER_Dashboard_Analytics_Helper class does NOT exist\n";
}

// Test database connectivity
global $wpdb;
$test_query = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users}");
echo "Database test query result: " . $test_query . "\n";

// Test if LearnDash is active
if (function_exists('learndash_get_course_list')) {
    echo "LearnDash is active\n";
} else {
    echo "LearnDash is NOT active\n";
}

// Check for PHP errors
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Debug complete\n";
?>
