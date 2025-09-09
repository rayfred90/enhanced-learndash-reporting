<?php
/**
 * WordPress-based debug script to check completion data
 */

// Set up WordPress environment
define('WP_USE_THEMES', false);
require_once('/var/www/wordpress/wp-load.php');

echo "🔍 LearnDash Course Completion Debug\n\n";

global $wpdb;

// Check if we have any courses
$courses = $wpdb->get_results("
    SELECT ID, post_title 
    FROM {$wpdb->posts} 
    WHERE post_type = 'sfwd-courses' 
    AND post_status = 'publish' 
    LIMIT 5
");

echo "📚 Sample Courses:\n";
foreach ($courses as $course) {
    echo "- {$course->post_title} (ID: {$course->ID})\n";
}
echo "\n";

// Check enrollment patterns
echo "🎓 Checking Enrollment Patterns:\n";
$enrollment_patterns = $wpdb->get_results("
    SELECT meta_key, COUNT(*) as count 
    FROM {$wpdb->usermeta} 
    WHERE meta_key LIKE '%course%' 
    AND (meta_key LIKE '%access%' OR meta_key LIKE '%enroll%')
    GROUP BY meta_key 
    ORDER BY count DESC
    LIMIT 10
");

if (empty($enrollment_patterns)) {
    echo "❌ No enrollment patterns found\n";
} else {
    foreach ($enrollment_patterns as $pattern) {
        echo "- {$pattern->meta_key}: {$pattern->count} records\n";
    }
}
echo "\n";

// Check completion patterns  
echo "✅ Checking Completion Patterns:\n";
$completion_patterns = $wpdb->get_results("
    SELECT meta_key, COUNT(*) as count 
    FROM {$wpdb->usermeta} 
    WHERE meta_key LIKE '%course%' 
    AND (meta_key LIKE '%completed%' OR meta_key LIKE '%complete%')
    GROUP BY meta_key 
    ORDER BY count DESC
    LIMIT 10
");

if (empty($completion_patterns)) {
    echo "❌ No completion patterns found\n";
} else {
    foreach ($completion_patterns as $pattern) {
        echo "- {$pattern->meta_key}: {$pattern->count} records\n";
    }
}
echo "\n";

// Check LearnDash specific tables
echo "📊 LearnDash Tables:\n";
$ld_tables = $wpdb->get_results("SHOW TABLES LIKE '{$wpdb->prefix}learndash%'");
foreach ($ld_tables as $table) {
    $table_name = array_values((array)$table)[0];
    echo "✅ Found: $table_name\n";
}
echo "\n";

// Check user activity if table exists
$activity_table = $wpdb->prefix . 'learndash_user_activity';
$table_exists = $wpdb->get_var("SHOW TABLES LIKE '$activity_table'");
if ($table_exists) {
    echo "📈 LearnDash User Activity Summary:\n";
    $activity_summary = $wpdb->get_results("
        SELECT 
            activity_type, 
            COUNT(*) as total_records,
            COUNT(CASE WHEN activity_completed IS NOT NULL AND activity_completed > 0 THEN 1 END) as completed
        FROM $activity_table 
        GROUP BY activity_type
    ");
    
    foreach ($activity_summary as $summary) {
        echo "- {$summary->activity_type}: {$summary->total_records} total, {$summary->completed} completed\n";
    }
} else {
    echo "❌ LearnDash user activity table not found\n";
}

// Test our current query
echo "\n🧪 Testing Current Completion Query:\n";
$test_query = $wpdb->get_results("
    SELECT 
        p.ID as course_id,
        p.post_title as course_title,
        COALESCE(enrollments.total_enrolled, 0) as total_enrolled,
        COALESCE(completions.total_completed, 0) as total_completed,
        CASE 
            WHEN COALESCE(enrollments.total_enrolled, 0) > 0 
            THEN ROUND((COALESCE(completions.total_completed, 0) / enrollments.total_enrolled) * 100, 1)
            ELSE 0
        END as completion_rate
    FROM {$wpdb->posts} p
    LEFT JOIN (
        SELECT 
            SUBSTRING(meta_key, 8, LENGTH(meta_key) - 19) as course_id,
            COUNT(DISTINCT user_id) as total_enrolled
        FROM {$wpdb->usermeta} 
        WHERE meta_key LIKE 'course_%_access_from'
        AND meta_value > 0
        GROUP BY SUBSTRING(meta_key, 8, LENGTH(meta_key) - 19)
    ) enrollments ON p.ID = enrollments.course_id
    LEFT JOIN (
        SELECT 
            SUBSTRING(meta_key, 17) as course_id,
            COUNT(DISTINCT user_id) as total_completed
        FROM {$wpdb->usermeta} 
        WHERE meta_key LIKE 'course_completed_%'
        AND meta_value IS NOT NULL 
        AND meta_value != ''
        AND meta_value > 0
        GROUP BY SUBSTRING(meta_key, 17)
    ) completions ON p.ID = completions.course_id
    WHERE p.post_type = 'sfwd-courses' 
    AND p.post_status = 'publish'
    ORDER BY completion_rate DESC, p.post_title ASC
    LIMIT 5
");

foreach ($test_query as $course) {
    echo "- {$course->course_title}: {$course->completion_rate}% ({$course->total_completed}/{$course->total_enrolled})\n";
}

echo "\n✨ Debug complete!\n";
?>
