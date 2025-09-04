<?php
/**
 * Debug Performance Analytics
 * Test script to check quiz data and custom date range functionality
 */

// Prevent direct access
defined('ABSPATH') or die('Direct access not allowed');

// Include WordPress
require_once('../../../wp-load.php');

// Include the analytics helper
require_once('includes/utils/class-ler-dashboard-analytics-helper.php');

global $wpdb;

echo "<!DOCTYPE html>\n";
echo "<html><head><title>LER Performance Debug</title></head><body>\n";
echo "<h1>LearnDash Enhanced Reporting - Performance Analytics Debug</h1>\n";

// Test 1: Check quiz data from _sfwd-quizzes
echo "<h2>Test 1: Quiz Data from _sfwd-quizzes</h2>\n";

$quiz_results = $wpdb->get_results("
    SELECT 
        um.user_id,
        um.meta_value as quiz_data,
        u.display_name as user_name
    FROM {$wpdb->usermeta} um
    LEFT JOIN {$wpdb->users} u ON u.ID = um.user_id
    WHERE um.meta_key = '_sfwd-quizzes'
    AND um.meta_value IS NOT NULL
    AND um.meta_value != ''
    ORDER BY um.user_id DESC
    LIMIT 5
");

echo "<p>Found " . count($quiz_results) . " users with quiz data</p>\n";

if (!empty($quiz_results)) {
    $first_result = $quiz_results[0];
    echo "<p><strong>First user:</strong> " . esc_html($first_result->user_name) . " (ID: " . $first_result->user_id . ")</p>\n";
    
    $quiz_data = maybe_unserialize($first_result->quiz_data);
    echo "<p><strong>Quiz data type:</strong> " . gettype($quiz_data) . "</p>\n";
    
    if (is_array($quiz_data)) {
        echo "<p><strong>Number of quiz attempts:</strong> " . count($quiz_data) . "</p>\n";
        $first_attempt = reset($quiz_data);
        if (is_array($first_attempt)) {
            echo "<p><strong>First attempt keys:</strong> " . implode(', ', array_keys($first_attempt)) . "</p>\n";
            if (isset($first_attempt['percentage'])) {
                echo "<p><strong>Score:</strong> " . $first_attempt['percentage'] . "%</p>\n";
            }
            if (isset($first_attempt['pass'])) {
                echo "<p><strong>Passed:</strong> " . ($first_attempt['pass'] ? 'Yes' : 'No') . "</p>\n";
            }
            if (isset($first_attempt['time'])) {
                echo "<p><strong>Time:</strong> " . date('Y-m-d H:i:s', $first_attempt['time']) . "</p>\n";
            }
        }
    }
}

// Test 2: Analytics Helper
echo "<h2>Test 2: Analytics Helper Performance Overview</h2>\n";

try {
    $analytics_helper = new LER_Dashboard_Analytics_Helper();
    $performance_metrics = $analytics_helper->get_performance_overview('30d');
    
    echo "<pre>" . print_r($performance_metrics, true) . "</pre>\n";
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . esc_html($e->getMessage()) . "</p>\n";
}

// Test 3: Recent Activities
echo "<h2>Test 3: Recent Activities</h2>\n";

try {
    $dashboard_analytics = new LER_Dashboard_Analytics();
    $recent_activities = $dashboard_analytics->get_activity_feed(5);
    
    echo "<p>Found " . count($recent_activities) . " recent activities</p>\n";
    if (!empty($recent_activities)) {
        echo "<ul>\n";
        foreach ($recent_activities as $activity) {
            echo "<li><strong>" . esc_html($activity['learner_name']) . "</strong> " . 
                 esc_html($activity['action']) . " <strong>" . 
                 esc_html($activity['course_name']) . "</strong> (" . 
                 esc_html($activity['time_ago']) . ")</li>\n";
        }
        echo "</ul>\n";
    } else {
        echo "<p>No activities found</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . esc_html($e->getMessage()) . "</p>\n";
}

// Test 4: Weekly Active Learners
echo "<h2>Test 4: Weekly Active Learners</h2>\n";

try {
    $dashboard_analytics = new LER_Dashboard_Analytics();
    $weekly_data = $dashboard_analytics->get_weekly_active_learners('12w');
    
    echo "<p>Found data for " . count($weekly_data['weekly_data']) . " weeks</p>\n";
    echo "<h3>Statistics:</h3>\n";
    echo "<ul>\n";
    echo "<li>Current Week: " . $weekly_data['stats']['current_week'] . " learners</li>\n";
    echo "<li>Last Week: " . $weekly_data['stats']['last_week'] . " learners</li>\n";
    echo "<li>Peak Week: " . $weekly_data['stats']['peak_week'] . " learners</li>\n";
    echo "<li>Average: " . $weekly_data['stats']['average_week'] . " learners</li>\n";
    echo "</ul>\n";
    
    if (!empty($weekly_data['weekly_data'])) {
        echo "<h3>Recent Weeks Sample:</h3>\n";
        echo "<ul>\n";
        $recent_weeks = array_slice($weekly_data['weekly_data'], -5); // Last 5 weeks
        foreach ($recent_weeks as $week) {
            echo "<li>Week " . esc_html($week['week']) . " (" . esc_html($week['week_label']) . "): " . 
                 esc_html($week['active_learners']) . " active learners</li>\n";
        }
        echo "</ul>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . esc_html($e->getMessage()) . "</p>\n";
}
echo "<h2>Test 3: Custom Date Range UI</h2>\n";
?>
<style>
.custom-date-range {
    margin-top: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    background: #f0f0f0;
    padding: 10px;
    border: 1px solid #ccc;
}

.custom-date-range input[type="date"] {
    padding: 0.5rem;
    border: 1px solid #d1d5db;
    border-radius: 0.375rem;
    font-size: 0.875rem;
    background: white;
    min-width: 140px;
}

.period-btn {
    background: #f0f0f0;
    border: 1px solid #ccc;
    padding: 0.5rem 1rem;
    margin: 0.25rem;
    cursor: pointer;
    border-radius: 4px;
}

.period-btn.active {
    background: #3C50E0;
    color: white;
}

.apply-btn {
    background: #3C50E0;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 0.375rem;
    cursor: pointer;
}
</style>

<div>
    <h3>Period Selector Test</h3>
    <div class="performance-controls">
        <div class="period-selector">
            <button class="period-btn" data-period="7d">7 Days</button>
            <button class="period-btn active" data-period="30d">30 Days</button>
            <button class="period-btn" data-period="90d">90 Days</button>
            <button class="period-btn" data-period="custom">Custom Range</button>
        </div>
        <div class="custom-date-range" style="display: none;">
            <label for="performance-start-date">From:</label>
            <input type="date" id="performance-start-date" name="performance-start-date" required>
            <label for="performance-end-date">To:</label>
            <input type="date" id="performance-end-date" name="performance-end-date" required>
            <button type="button" id="apply-date-range" class="apply-btn">Apply Range</button>
        </div>
    </div>
    <div id="debug-output" style="margin-top: 20px; padding: 10px; background: #f9f9f9; border: 1px solid #ddd;">
        <strong>Debug Output:</strong>
        <div id="debug-log"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const performancePeriodBtns = document.querySelectorAll('.performance-controls .period-btn');
    const customRange = document.querySelector('.custom-date-range');
    const debugLog = document.getElementById('debug-log');
    
    function addDebugLog(message) {
        const timestamp = new Date().toLocaleTimeString();
        debugLog.innerHTML += '<div>[' + timestamp + '] ' + message + '</div>';
    }
    
    addDebugLog('Debug script loaded');
    addDebugLog('Found ' + performancePeriodBtns.length + ' period buttons');
    addDebugLog('Custom range element: ' + (customRange ? 'Found' : 'Not found'));
    
    if (performancePeriodBtns.length > 0) {
        performancePeriodBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const period = btn.getAttribute('data-period');
                addDebugLog('Button clicked: ' + period);
                
                // Update active state
                performancePeriodBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Show/hide custom date range
                if (period === 'custom') {
                    if (customRange) {
                        customRange.style.display = 'flex';
                        
                        // Set default date values
                        const endDate = new Date();
                        const startDate = new Date();
                        startDate.setDate(startDate.getDate() - 30); // Default to 30 days ago
                        
                        const startInput = document.getElementById('performance-start-date');
                        const endInput = document.getElementById('performance-end-date');
                        
                        if (startInput) {
                            startInput.value = startDate.toISOString().split('T')[0];
                        }
                        if (endInput) {
                            endInput.value = endDate.toISOString().split('T')[0];
                        }
                        
                        addDebugLog('Custom date range shown with default dates');
                    } else {
                        addDebugLog('ERROR: Custom range element not found');
                    }
                } else {
                    if (customRange) {
                        customRange.style.display = 'none';
                        addDebugLog('Custom date range hidden');
                    }
                }
            });
        });
        addDebugLog('Event handlers attached to period buttons');
    }
    
    // Test custom date range apply button
    const applyBtn = document.getElementById('apply-date-range');
    if (applyBtn) {
        applyBtn.addEventListener('click', () => {
            const startDate = document.getElementById('performance-start-date').value;
            const endDate = document.getElementById('performance-end-date').value;
            addDebugLog('Apply clicked - Start: ' + startDate + ', End: ' + endDate);
        });
        addDebugLog('Apply button event handler attached');
    }
});
</script>

<?php
echo "</body></html>\n";
?>
