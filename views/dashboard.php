<?php
/**
 * Dashboard Page Template
 * Converted from Vue.js Dashboard.vue component
 * 
 * CSS Architecture: Component-based system
 * - Core: variables.css, base.css, layout.css
 * - Components: cards.css, charts.css, tables.css, buttons.css, etc.
 * - Features: dashboard.css (if needed)
 * - Themes: responsive.css, dark-mode.css
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Initialize analytics classes to get real data
$analytics_file = plugin_dir_path(__FILE__) . '../includes/analytics/class-ler-dashboard-analytics.php';
$course_analytics_file = plugin_dir_path(__FILE__) . '../includes/analytics/class-ler-course-analytics.php';

// Error tracking for better debugging
$errors = array();
$debug_info = array('start_time' => microtime(true));

if (file_exists($analytics_file)) {
    require_once $analytics_file;
    
    try {
        // Validate class exists
        if (!class_exists('LER_Dashboard_Analytics')) {
            throw new Exception('LER_Dashboard_Analytics class not found after file inclusion');
        }
        
        $dashboard_analytics = new LER_Dashboard_Analytics();
        
        // Get overview statistics with validation
        $overview_stats = $dashboard_analytics->get_overview_stats();
        if (empty($overview_stats) || !is_array($overview_stats)) {
            $errors[] = 'Invalid overview statistics data';
            throw new Exception('Failed to retrieve valid overview statistics');
        }
        
        // Get yesterday's statistics for comparison
        $yesterday_stats = $dashboard_analytics->get_yesterday_stats();
        
        // Calculate percentage changes from yesterday
        $kpi_changes = array();
        
        foreach (['total_learners', 'total_enrollments', 'completion_rate', 'total_courses', 'xapi_statements'] as $metric) {
            $today_value = floatval($overview_stats[$metric] ?? 0);
            $yesterday_value = floatval($yesterday_stats[$metric] ?? 0);
            
            if ($yesterday_value > 0) {
                $change_percent = round((($today_value - $yesterday_value) / $yesterday_value) * 100, 1);
                
                if ($change_percent > 0) {
                    $kpi_changes[$metric] = array(
                        'class' => 'positive',
                        'value' => '+' . $change_percent . '%'
                    );
                } elseif ($change_percent < 0) {
                    $kpi_changes[$metric] = array(
                        'class' => 'negative',
                        'value' => $change_percent . '%'
                    );
                } else {
                    $kpi_changes[$metric] = array(
                        'class' => 'neutral',
                        'value' => '0%'
                    );
                }
            } else {
                // If no yesterday data, show as new
                if ($today_value > 0) {
                    $kpi_changes[$metric] = array(
                        'class' => 'positive',
                        'value' => 'New'
                    );
                } else {
                    $kpi_changes[$metric] = array(
                        'class' => 'neutral',
                        'value' => '---'
                    );
                }
            }
        }
        
        // Get recent activities with error handling
        $recent_activities = $dashboard_analytics->get_activity_feed(10);
        if (!is_array($recent_activities)) {
            $errors[] = 'Invalid recent activities data';
            $recent_activities = array();
        }
        
        // Get enrollment trends data with validation
        $enrollment_trends = $dashboard_analytics->get_enrollment_trends('30d');
        if (!is_array($enrollment_trends)) {
            $errors[] = 'Invalid enrollment trends data';
            $enrollment_trends = array();
        } else {
            // Debug logging for enrollment trends
            error_log('LER Dashboard - Enrollment trends count: ' . count($enrollment_trends));
            if (!empty($enrollment_trends)) {
                error_log('LER Dashboard - Sample enrollment data: ' . print_r(array_slice($enrollment_trends, 0, 3), true));
            }
        }
        
        // Get weekly active learners data
        $weekly_active_learners = isset($dashboard_analytics) ? $dashboard_analytics->get_weekly_active_learners() : array();
        
        // Calculate weekly statistics from the weekly active learners data
        $weekly_stats = array(
            'this_week' => 0,
            'last_week' => 0,
            'peak_week' => 0,
            'average_week' => 0
        );
        
        if (!empty($weekly_active_learners) && is_array($weekly_active_learners)) {
            // Sort data by date to ensure proper order
            usort($weekly_active_learners, function($a, $b) {
                return strtotime($a['date'] ?? '0') - strtotime($b['date'] ?? '0');
            });
            
            // Get all active learner counts
            $weekly_counts = array_map(function($week) {
                return intval($week['active_learners'] ?? 0);
            }, $weekly_active_learners);
            
            // Calculate statistics
            if (!empty($weekly_counts)) {
                // This week (most recent data point)
                $weekly_stats['this_week'] = end($weekly_counts);
                
                // Last week (second to last data point)
                if (count($weekly_counts) >= 2) {
                    $weekly_stats['last_week'] = $weekly_counts[count($weekly_counts) - 2];
                }
                
                // Peak week (maximum value)
                $weekly_stats['peak_week'] = max($weekly_counts);
                
                // Average (mean of all weeks)
                $weekly_stats['average_week'] = round(array_sum($weekly_counts) / count($weekly_counts), 1);
            }
        }
        
        // Get country distribution with validation
        $country_distribution = $dashboard_analytics->get_country_distribution();
        if (!is_array($country_distribution)) {
            $errors[] = 'Invalid country distribution data';
            $country_distribution = array();
        }
        
        // Get performance metrics with validation
        $performance_metrics = $dashboard_analytics->get_performance_metrics();
        if (empty($performance_metrics) || !is_array($performance_metrics)) {
            $errors[] = 'Invalid performance metrics data';
            $performance_metrics = array(
                'avg_score' => 0,
                'median_score' => 0,
                'pass_rate' => 0,
                'fail_rate' => 0
            );
        }
        
        $debug_info['data_load_time'] = microtime(true) - $debug_info['start_time'];
        
    } catch (Exception $e) {
        // Handle errors gracefully with detailed logging
        $errors[] = 'Dashboard data loading failed: ' . $e->getMessage();
        
        $overview_stats = array(
            'total_learners' => 0,
            'active_learners' => 0,
            'enrolled_learners' => 0,
            'total_courses' => 0,
            'completion_rate' => 0,
            'xapi_statements' => 0
        );
        $recent_activities = array();
        $enrollment_trends = array();
        $weekly_active_learners = array();
        $country_distribution = array();
        $performance_metrics = array(
            'avg_score' => 0,
            'median_score' => 0,
            'pass_rate' => 0,
            'fail_rate' => 0
        );
        
        // Fallback KPI changes when there's an error
        $kpi_changes = array(
            'total_learners' => array('class' => 'neutral', 'value' => '---'),
            'total_enrollments' => array('class' => 'neutral', 'value' => '---'),
            'completion_rate' => array('class' => 'neutral', 'value' => '---'),
            'total_courses' => array('class' => 'neutral', 'value' => '---'),
            'xapi_statements' => array('class' => 'neutral', 'value' => '---')
        );
        
        // Log error for debugging with context
        error_log('LER Dashboard Page Error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
        $debug_info['error'] = $e->getMessage();
    }
} else {
    // Fallback when analytics class is not available
    $errors[] = 'Dashboard analytics file not found';
    $overview_stats = array(
        'total_learners' => 0,
        'total_enrollments' => 0,
        'active_learners' => 0,
        'enrolled_learners' => 0,
        'total_courses' => 0,
        'completion_rate' => 0,
        'xapi_statements' => 0
    );
    $recent_activities = array();
    $enrollment_trends = array();
    $weekly_active_learners = array();
    $country_distribution = array();
    $performance_metrics = array(
        'avg_score' => 0,
        'median_score' => 0,
        'pass_rate' => 0,
        'fail_rate' => 0
    );
    
    // Fallback KPI changes when analytics is not available
    $kpi_changes = array(
        'total_learners' => array('class' => 'neutral', 'value' => '---'),
        'total_enrollments' => array('class' => 'neutral', 'value' => '---'),
        'completion_rate' => array('class' => 'neutral', 'value' => '---'),
        'total_courses' => array('class' => 'neutral', 'value' => '---'),
        'xapi_statements' => array('class' => 'neutral', 'value' => '---')
    );
    
    error_log('LER Dashboard: Analytics file not found at ' . $analytics_file);
}

// Get total registered learners (subscribers) from WordPress database
try {
    global $wpdb;
    
    // Count total subscribers in WordPress
    $total_subscribers = $wpdb->get_var(
        "SELECT COUNT(*) 
         FROM {$wpdb->users} u
         INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id 
         WHERE um.meta_key = '{$wpdb->prefix}capabilities' 
         AND um.meta_value LIKE '%subscriber%'"
    );
    
    // If no specific subscriber count, fall back to total users
    if (empty($total_subscribers)) {
        $total_subscribers = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->users}");
    }
    
    // Override the total_learners with actual subscriber count
    $overview_stats['total_learners'] = (int) $total_subscribers;
    
    $debug_info['subscriber_count'] = $total_subscribers;
    $debug_info['subscriber_query_time'] = microtime(true);
    
} catch (Exception $e) {
    $errors[] = 'Subscriber count query failed: ' . $e->getMessage();
    error_log('LER Subscriber Count Error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
    
    // Keep existing value or set to 0 if not available
    if (!isset($overview_stats['total_learners'])) {
        $overview_stats['total_learners'] = 0;
    }
}

// Get country distribution from BuddyBoss user profiles
try {
    global $wpdb;
    
    // Query BuddyBoss profile fields for country data
    // Check for common field names used for country/location
    $country_query = "
        SELECT 
            bpf.value as country,
            COUNT(*) as count
        FROM {$wpdb->prefix}bp_xprofile_data bpf
        INNER JOIN {$wpdb->users} u ON bpf.user_id = u.ID
        INNER JOIN {$wpdb->prefix}bp_xprofile_fields bf ON bpf.field_id = bf.id
        WHERE (
            bf.name IN ('What is your country of residence?', 'Country', 'country', 'Location', 'location', 'Country/Region', 'Geographic Location', 'Residence') 
            OR bf.name LIKE '%country%' 
            OR bf.name LIKE '%location%'
            OR bf.name LIKE '%residence%'
        )
        AND bpf.value != '' 
        AND bpf.value IS NOT NULL
        AND LENGTH(TRIM(bpf.value)) > 0
        GROUP BY bpf.value
        ORDER BY count DESC
        LIMIT 50
    ";
    
    $country_results = $wpdb->get_results($country_query);
    
    $country_distribution = array();
    $total_countries = 0;
    $top_country = 'Unknown';
    
    if ($country_results) {
        foreach ($country_results as $country) {
            // Clean up country names (trim, title case)
            $country_name = trim($country->country);
            if (!empty($country_name)) {
                $country_distribution[] = array(
                    'country' => $country_name,
                    'count' => (int) $country->count,
                    'percentage' => 0 // Will be calculated below
                );
            }
        }
        
        // Calculate total users with country data
        $total_with_country = array_sum(array_column($country_distribution, 'count'));
        
        // Calculate percentages
        foreach ($country_distribution as &$country) {
            $country['percentage'] = $total_with_country > 0 ? 
                round(($country['count'] / $total_with_country) * 100, 1) : 0;
        }
        
        $total_countries = count($country_distribution);
        $top_country = $country_distribution[0]['country'] ?? 'Unknown';
    }
    
    $debug_info['country_query_time'] = microtime(true);
    $debug_info['countries_found'] = $total_countries;
    $debug_info['total_with_country'] = isset($total_with_country) ? $total_with_country : 0;
    
} catch (Exception $e) {
    $errors[] = 'Country distribution query failed: ' . $e->getMessage();
    error_log('LER Country Distribution Error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
    
    $country_distribution = array();
    $total_countries = 0;
    $top_country = 'Unknown';
}

// Get course completion rates with enhanced error handling
try {
    // Primary: Use dashboard analytics since it has the completion rates method
    if (method_exists($dashboard_analytics, 'get_completion_rates_by_course')) {
        $course_completion_rates = $dashboard_analytics->get_completion_rates_by_course(10);
    } else {
        // Fallback: Use course analytics if dashboard method doesn't exist
        if (file_exists($course_analytics_file)) {
            require_once $course_analytics_file;
            $course_analytics = new LER_Course_Analytics();
            $course_completion_rates = $course_analytics->get_completion_rates(array('limit' => 10));
        } else {
            throw new Exception('Course analytics class file not found');
        }
    }
    
    if (!is_array($course_completion_rates)) {
        $errors[] = 'Invalid course completion rates data';
        $course_completion_rates = array();
    }
    
} catch (Exception $e) {
    $errors[] = 'Course completion rates loading failed: ' . $e->getMessage();
    $course_completion_rates = array();
    error_log('LER Course Completion Rates Error: ' . $e->getMessage() . ' | File: ' . $e->getFile() . ' | Line: ' . $e->getLine());
}

// Prepare additional data arrays with validation
$completion_rates = !empty($course_completion_rates) ? $course_completion_rates : array();
$enrollment_data = !empty($enrollment_trends) ? $enrollment_trends : array();

// Calculate enrollment percentages for the donut chart
$total_registered = $overview_stats['total_learners'] ?? 0;
$enrolled_count = $overview_stats['enrolled_learners'] ?? 0;
$enrolled_percentage = $total_registered > 0 ? round(($enrolled_count / $total_registered) * 100, 1) : 0;
$not_enrolled = max(0, $total_registered - $enrolled_count);
$not_enrolled_percentage = 100 - $enrolled_percentage;

// Log performance and error summary
$debug_info['total_errors'] = count($errors);
$debug_info['end_time'] = microtime(true);
$debug_info['total_time'] = $debug_info['end_time'] - $debug_info['start_time'];

if (!empty($errors) && WP_DEBUG) {
    error_log('LER Dashboard Summary - Errors: ' . implode(', ', $errors) . ' | Load time: ' . $debug_info['total_time'] . 's');
}
?>

<?php if (!empty($errors) && WP_DEBUG): ?>
<!-- Debug Information (only shown when WP_DEBUG is true) -->
<div class="ler-debug-info" style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; margin: 10px 0; border-radius: 4px;">
    <strong>Debug Info:</strong> 
    <?php echo esc_html(implode(', ', $errors)); ?> 
    (Load time: <?php echo esc_html(number_format($debug_info['total_time'], 3)); ?>s)
</div>
<?php endif; ?>
?>

<div class="ler-content">
    <div class="space-y-6">
        <!-- KPI Cards -->
        <div class="ler-kpi-grid">
            <div class="ler-kpi-card">
                <div class="ler-kpi-header">
                    <h3 class="ler-kpi-title">Total Registered Learners</h3>
                    <span class="ler-kpi-subtitle">Total registered learners</span>
                </div>
                <div class="ler-kpi-content">
                    <div class="ler-kpi-value" id="total-learners"><?php echo esc_html(number_format($overview_stats['total_learners'] ?? 0)); ?></div>
                    <div class="ler-kpi-change <?php echo esc_attr($kpi_changes['total_learners']['class']); ?>" id="total-learners-change"><?php echo esc_html($kpi_changes['total_learners']['value']); ?></div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="ler-kpi-header">
                    <h3 class="ler-kpi-title">Total Enrollment</h3>
                    <span class="ler-kpi-subtitle">All course enrollments</span>
                </div>
                <div class="ler-kpi-content">
                    <div class="ler-kpi-value" id="total-enrollments"><?php echo esc_html(number_format($overview_stats['total_enrollments'] ?? 0)); ?></div>
                    <div class="ler-kpi-change <?php echo esc_attr($kpi_changes['total_enrollments']['class']); ?>" id="total-enrollments-change"><?php echo esc_html($kpi_changes['total_enrollments']['value']); ?></div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="ler-kpi-header">
                    <h3 class="ler-kpi-title">Completion Rate</h3>
                    <span class="ler-kpi-subtitle">% of enrolled courses completed</span>
                </div>
                <div class="ler-kpi-content">
                    <div class="ler-kpi-value" id="completion-rate"><?php echo esc_html(number_format(floatval($overview_stats['completion_rate'] ?? 0), 1) . '%'); ?></div>
                    <div class="ler-kpi-change <?php echo esc_attr($kpi_changes['completion_rate']['class']); ?>" id="completion-rate-change"><?php echo esc_html($kpi_changes['completion_rate']['value']); ?></div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="ler-kpi-header">
                    <h3 class="ler-kpi-title">Total Courses</h3>
                    <span class="ler-kpi-subtitle">Published courses available</span>
                </div>
                <div class="ler-kpi-content">
                    <div class="ler-kpi-value" id="total-courses"><?php echo esc_html(number_format($overview_stats['total_courses'] ?? 0)); ?></div>
                    <div class="ler-kpi-change <?php echo esc_attr($kpi_changes['total_courses']['class']); ?>" id="total-courses-change"><?php echo esc_html($kpi_changes['total_courses']['value']); ?></div>
                </div>
            </div>
            <div class="ler-kpi-card">
                <div class="ler-kpi-header">
                    <h3 class="ler-kpi-title">xAPI Statements</h3>
                    <span class="ler-kpi-subtitle">Total experience tracking statements</span>
                </div>
                <div class="ler-kpi-content">
                    <div class="ler-kpi-value" id="xapi-statements"><?php echo esc_html(number_format($overview_stats['xapi_statements'] ?? 0)); ?></div>
                    <div class="ler-kpi-change <?php echo esc_attr($kpi_changes['xapi_statements']['class']); ?>" id="xapi-statements-change"><?php echo esc_html($kpi_changes['xapi_statements']['value']); ?></div>
                </div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="ler-data-freshness"></div>
        <div id="dashboard-errors" class="ler-dashboard-errors"></div>

        <!-- Main Charts Row -->
        <div class="ler-chart-grid">
            <!-- Enrollment Trends -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Enrollment Trends</h3>
                    <div class="ler-chart-controls">
                        <select id="enrollment-period" class="ler-form-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        <div id="enrollment-custom-range" class="ler-custom-date-range" style="display: none;">
                            <input type="date" id="enrollment-start-date" class="ler-form-input">
                            <span>to</span>
                            <input type="date" id="enrollment-end-date" class="ler-form-input">
                            <button id="enrollment-apply-range" class="ler-btn ler-btn-primary">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="ler-chart-content">
                    <div class="ler-chart">
                        <canvas id="enrollment-trends-chart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Course Completion Rates -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Course Completion Rates</h3>
                    <p class="ler-chart-subtitle">Individual course completion percentages</p>
                </div>
                <div class="ler-chart-content">
                    <div class="ler-completion-list" id="course-completion-rates">
                        <div class="ler-completion-item ler-completion-loading">
                            <div class="ler-completion-rank">#1</div>
                            <div class="ler-completion-course">
                                <div class="ler-course-title">Loading courses...</div>
                            </div>
                            <div class="ler-completion-rate">--%</div>
                        </div>
                    </div>
                    <div class="ler-completion-pagination">
                        <button id="completion-prev" class="ler-btn ler-btn-secondary" disabled>Previous</button>
                        <span id="completion-page-info" class="ler-page-info">Page 1 of 2</span>
                        <button id="completion-next" class="ler-btn ler-btn-secondary" disabled>Next</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Charts Row -->
        <div class="ler-chart-grid ler-chart-grid-3">
            <!-- Registered Learners by Enrollment Status -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Registered Learners by Course Enrollment</h3>
                    <p class="ler-chart-subtitle">Distribution of registered learners enrolled vs not enrolled in courses</p>
                </div>
                <div class="ler-chart-content ler-donut-chart-container">
                    <div class="ler-chart ler-chart-small">
                        <canvas id="enrollment-status-chart"></canvas>
                    </div>
                    <div class="enrollment-stats">
                        <div class="stat-row" data-segment="enrolled">
                            <span class="stat-dot enrolled"></span>
                            <span class="enrollment-stat-label">Enrolled</span>
                            <span class="enrollment-stat-value" id="enrolled-count"><?php echo esc_html(number_format($enrolled_count)); ?></span>
                            <span class="enrollment-stat-percentage" id="enrolled-percentage">(<?php echo esc_html(number_format($enrolled_percentage, 1) . '%'); ?>)</span>
                        </div>
                        <div class="stat-row" data-segment="not-enrolled">
                            <span class="stat-dot not-enrolled"></span>
                            <span class="enrollment-stat-label">Not Enrolled</span>
                            <span class="enrollment-stat-value" id="not-enrolled-count"><?php echo esc_html(number_format($not_enrolled)); ?></span>
                            <span class="enrollment-stat-percentage" id="not-enrolled-percentage">(<?php echo esc_html(number_format($not_enrolled_percentage, 1) . '%'); ?>)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Performance Overview</h3>
                    <div class="ler-chart-controls">
                        <select id="performance-period" class="ler-form-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        <div id="performance-custom-range" class="ler-custom-date-range" style="display: none;">
                            <input type="date" id="performance-start-date" class="ler-form-input">
                            <span>to</span>
                            <input type="date" id="performance-end-date" class="ler-form-input">
                            <button id="performance-apply-range" class="ler-btn ler-btn-primary">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="ler-chart-content ler-performance-layout">
                    <div class="performance-metrics">
                        <div class="metric-row">
                            <span class="performance-metric-label">Average Score</span>
                            <span class="performance-metric-value" id="avg-score"><?php echo esc_html(number_format(floatval($performance_metrics['avg_score'] ?? 0), 1) . '%'); ?></span>
                        </div>
                        <div class="metric-row">
                            <span class="performance-metric-label">Median Score</span>
                            <span class="performance-metric-value" id="median-score"><?php echo esc_html(number_format(floatval($performance_metrics['median_score'] ?? 0), 1) . '%'); ?></span>
                        </div>
                        <div class="metric-row">
                            <span class="performance-metric-label">Pass Rate</span>
                            <span class="performance-metric-value performance-metric-success" id="pass-rate"><?php echo esc_html(number_format(floatval($performance_metrics['pass_rate'] ?? 0), 1) . '%'); ?></span>
                        </div>
                        <div class="metric-row">
                            <span class="performance-metric-label">Fail Rate</span>
                            <span class="performance-metric-value performance-metric-danger" id="fail-rate"><?php echo esc_html(number_format(floatval($performance_metrics['fail_rate'] ?? 0), 1) . '%'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Recent Activity</h3>
                    <div class="ler-chart-controls">
                        <select id="activity-period" class="ler-form-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        <div id="activity-custom-range" class="ler-custom-date-range" style="display: none;">
                            <input type="date" id="activity-start-date" class="ler-form-input">
                            <span>to</span>
                            <input type="date" id="activity-end-date" class="ler-form-input">
                            <button id="activity-apply-range" class="ler-btn ler-btn-primary">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="ler-chart-content">
                    <div class="ler-activity-search-full">
                        <input type="text" id="activity-search" placeholder="Search learners..." class="ler-form-input">
                    </div>
                    <div class="ler-activity-list" id="recent-activities">
                        <?php if (!empty($recent_activities)) : ?>
                            <?php foreach ($recent_activities as $activity) : ?>
                                <div class="ler-activity-item">
                                    <div class="ler-activity-avatar">
                                        <img src="<?php echo esc_url($activity['avatar'] ?? get_avatar_url(0)); ?>" alt="<?php echo esc_attr($activity['learner_name'] ?? 'Unknown'); ?>">
                                    </div>
                                    <div class="ler-activity-details">
                                        <p><strong><?php echo esc_html($activity['learner_name'] ?? 'Unknown Learner'); ?></strong> <?php echo esc_html($activity['action'] ?? 'performed an action'); ?> <strong><?php echo esc_html($activity['course_name'] ?? 'Unknown Course'); ?></strong></p>
                                        <small><?php echo esc_html($activity['time_ago'] ?? 'Unknown time'); ?></small>
                                    </div>
                                    <div class="ler-activity-type">
                                        <span class="ler-activity-badge ler-activity-badge-<?php echo esc_attr($activity['activity_type'] ?? 'course'); ?>">
                                            <?php echo esc_html(ucfirst($activity['activity_type'] ?? 'Course')); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <div class="ler-activity-item ler-activity-loading">
                                <p>No recent activities found</p>
                                <small>Check back later</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="ler-activity-view-more">
                        <button id="view-more-activities" class="ler-btn ler-btn-secondary">View More</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Analytics Row -->
        <div class="ler-chart-grid">
            <!-- Weekly Active Learners -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Weekly Active Learners</h3>
                    <div class="ler-chart-controls">
                        <select id="weekly-period" class="ler-form-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        <div id="weekly-custom-range" class="ler-custom-date-range" style="display: none;">
                            <input type="date" id="weekly-start-date" class="ler-form-input">
                            <span>to</span>
                            <input type="date" id="weekly-end-date" class="ler-form-input">
                            <button id="weekly-apply-range" class="ler-btn ler-btn-primary">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="ler-chart-content ler-donut-chart-container">
                    <div class="ler-chart">
                        <canvas id="weekly-chart" width="600" height="300"></canvas>
                    </div>
                    <div class="enrollment-stats">
                        <div class="stat-row">
                            <span class="stat-dot" style="background-color: #f97316;"></span>
                            <span class="enrollment-stat-label">THIS WEEK</span>
                            <span class="enrollment-stat-value" id="this-week"><?php echo esc_html(number_format($weekly_stats['this_week'])); ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-dot" style="background-color: #000000;"></span>
                            <span class="enrollment-stat-label">LAST WEEK</span>
                            <span class="enrollment-stat-value" id="last-week"><?php echo esc_html(number_format($weekly_stats['last_week'])); ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-dot" style="background-color: #f97316;"></span>
                            <span class="enrollment-stat-label">PEAK WEEK</span>
                            <span class="enrollment-stat-value" id="peak-week"><?php echo esc_html(number_format($weekly_stats['peak_week'])); ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-dot" style="background-color: #000000;"></span>
                            <span class="enrollment-stat-label">AVERAGE</span>
                            <span class="enrollment-stat-value" id="average-week"><?php echo esc_html($weekly_stats['average_week']); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Learners by Country -->
            <div class="ler-chart-card">
                <div class="ler-chart-header">
                    <h3 class="ler-chart-title">Learners by Country</h3>
                    <p class="ler-chart-subtitle">Geographic distribution of registered learners from BuddyBoss profiles</p>
                </div>
                <div class="ler-chart-content">
                    <div class="ler-world-map-container" id="country-distribution">
                        <div class="ler-world-map-loading">
                            <div class="ler-world-map-loading-spinner"></div>
                            <p>Loading geographic data...</p>
                        </div>
                    </div>
                    <!-- Legend will be inserted here by JavaScript -->
                    <div class="ler-world-map-stats" id="country-stats">
                        <div class="ler-world-map-stat-item">
                            <span class="ler-world-map-stat-label">Total Countries</span>
                            <span class="ler-world-map-stat-value" id="total-countries"><?php echo esc_html($total_countries ?? 0); ?></span>
                        </div>
                        <div class="ler-world-map-stat-item">
                            <span class="ler-world-map-stat-label">Top Country</span>
                            <span class="ler-world-map-stat-value" id="top-country"><?php echo esc_html($top_country ?? 'Unknown'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Debug enrollment data before JSON encoding
if (WP_DEBUG) {
    error_log('Enrollment data before JSON encoding: ' . print_r($enrollment_data, true));
    error_log('Enrollment data type: ' . gettype($enrollment_data));
    if (is_array($enrollment_data)) {
        error_log('Enrollment data count: ' . count($enrollment_data));
        if (!empty($enrollment_data)) {
            error_log('First enrollment item: ' . print_r(reset($enrollment_data), true));
        }
    }
}
?>


<script>
// Pass PHP data to JavaScript with error checking
try {
    window.lerDashboardData = {
        overview: <?php echo json_encode($overview_stats ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        performance: <?php echo json_encode($performance_metrics ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        completionRates: <?php echo json_encode($completion_rates ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        enrollmentData: <?php echo json_encode($enrollment_data ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        weeklyActiveLearners: <?php echo json_encode($weekly_active_learners ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        recentActivities: <?php echo json_encode($recent_activities ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        countryDistribution: <?php echo json_encode($country_distribution ?: array(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
        lastUpdated: '<?php echo esc_js(current_time('mysql')); ?>'
    };
    console.log('LER Dashboard Data:', window.lerDashboardData);
    console.log('Enrollment Data specifically:', window.lerDashboardData.enrollmentData);
} catch (e) {
    console.error('Error initializing dashboard data:', e);
    window.lerDashboardData = {
        overview: [],
        performance: [],
        completionRates: [],
        enrollmentData: [],
        weeklyActiveLearners: [],
        recentActivities: [],
        countryDistribution: [],
        lastUpdated: '<?php echo esc_js(current_time('mysql')); ?>'
    };
}
</script>

<!-- Chart.js Library - Load before main script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Enhanced Dashboard with Real-time Data
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard script loaded');
    console.log('Chart available:', typeof Chart);
    console.log('Dashboard data:', window.lerDashboardData);
    
    const DashboardPage = {
        refreshInterval: null,
        autoRefresh: true,
        refreshRate: 30000,
        completionCurrentPage: 1,
        completionTotalPages: 1,
        completionPerPage: 10,
        
        // Chart Color Schemes
        chartColors: {
            orange: {
                primary: 'rgba(249, 115, 22, 0.8)',
                secondary: 'rgba(0, 0, 0, 0.8)',
                primaryBorder: 'rgba(249, 115, 22, 1)',
                secondaryBorder: 'rgba(0, 0, 0, 1)'
            }
        },
        
        // Get standard bar chart configuration
        getBarChartConfig: function(data, labels, options = {}) {
            const defaultOptions = {
                alternatingColors: true,
                colorScheme: 'orange',
                showLegend: false,
                tooltipSuffix: '',
                yAxisLabel: '',
                animation: true
            };
            
            const config = { ...defaultOptions, ...options };
            const colors = this.chartColors[config.colorScheme];
            
            // Create color arrays
            let backgroundColors, borderColors;
            
            if (config.alternatingColors) {
                backgroundColors = data.map((_, index) => 
                    index % 2 === 0 ? colors.primary : colors.secondary
                );
                borderColors = data.map((_, index) => 
                    index % 2 === 0 ? colors.primaryBorder : colors.secondaryBorder
                );
            } else {
                backgroundColors = data.map(() => colors.primary);
                borderColors = data.map(() => colors.primaryBorder);
            }
            
            return {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: config.yAxisLabel,
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 0,
                        borderRadius: 6,
                        borderSkipped: false,
                        barThickness: 'flex',
                        maxBarThickness: 40,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 20,
                            bottom: 10,
                            left: 10,
                            right: 10
                        }
                    },
                    plugins: {
                        legend: {
                            display: config.showLegend
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.9)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: 'rgba(249, 115, 22, 0.5)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false,
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    return context.parsed.y + config.tooltipSuffix;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                maxRotation: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(229, 231, 235, 0.5)',
                                lineWidth: 1
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: '#6b7280',
                                font: {
                                    size: 12,
                                    weight: '500'
                                },
                                stepSize: 1,
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    },
                    elements: {
                        bar: {
                            borderRadius: 6,
                            borderSkipped: false
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    animation: config.animation ? {
                        duration: 800,
                        easing: 'easeInOutQuart'
                    } : false
                }
            };
        },
        
        init: function() {
            console.log('Initializing dashboard...');
            this.initializeWithServerData();
        },
        
        initializeWithServerData: function() {
            console.log('Initializing dashboard with server data:', window.lerDashboardData);
            
            // Initialize enrollment trends with server data
            if (window.lerDashboardData && window.lerDashboardData.enrollmentData) {
                console.log('Calling updateEnrollmentTrends with:', window.lerDashboardData.enrollmentData);
                this.updateEnrollmentTrends(window.lerDashboardData.enrollmentData);
            }
            
            // Initialize weekly active learners
            this.initWeeklyChart();
            
            // Initialize enrollment status donut chart
            this.initializeEnrollmentStatusChart();
            
            // Initialize course completion rates
            this.initializeCourseCompletionRates();
            
            // Initialize world map
            this.initWorldMap();
            
            // Set up event handlers
            this.setupEventHandlers();
        },
        
        setupEventHandlers: function() {
            // Enrollment period selector
            const enrollmentPeriodSelect = document.getElementById('enrollment-period');
            if (enrollmentPeriodSelect) {
                enrollmentPeriodSelect.addEventListener('change', (e) => {
                    const period = e.target.value;
                    console.log('Enrollment period changed to:', period);
                    
                    if (period === 'custom') {
                        document.getElementById('enrollment-custom-range').style.display = 'flex';
                    } else {
                        document.getElementById('enrollment-custom-range').style.display = 'none';
                        this.fetchEnrollmentTrends(period);
                    }
                });
            }
            
            // Custom date range apply button
            const applyRangeBtn = document.getElementById('enrollment-apply-range');
            if (applyRangeBtn) {
                applyRangeBtn.addEventListener('click', () => {
                    const startDate = document.getElementById('enrollment-start-date').value;
                    const endDate = document.getElementById('enrollment-end-date').value;
                    
                    if (startDate && endDate) {
                        this.fetchEnrollmentTrends('custom', startDate, endDate);
                    }
                });
            }
            
            // Performance period selector
            const performancePeriodSelect = document.getElementById('performance-period');
            if (performancePeriodSelect) {
                performancePeriodSelect.addEventListener('change', (e) => {
                    const period = e.target.value;
                    console.log('Performance period changed to:', period);
                    
                    if (period === 'custom') {
                        document.getElementById('performance-custom-range').style.display = 'flex';
                    } else {
                        document.getElementById('performance-custom-range').style.display = 'none';
                        this.fetchPerformanceMetrics(period);
                    }
                });
            }
            
            // Performance custom date range apply button
            const performanceApplyRangeBtn = document.getElementById('performance-apply-range');
            if (performanceApplyRangeBtn) {
                performanceApplyRangeBtn.addEventListener('click', () => {
                    const startDate = document.getElementById('performance-start-date').value;
                    const endDate = document.getElementById('performance-end-date').value;
                    
                    if (startDate && endDate) {
                        this.fetchPerformanceMetrics('custom', startDate, endDate);
                    }
                });
            }
            
            // Weekly period selector
            const weeklyPeriodSelect = document.getElementById('weekly-period');
            if (weeklyPeriodSelect) {
                weeklyPeriodSelect.addEventListener('change', (e) => {
                    const period = e.target.value;
                    console.log('Weekly period changed to:', period);
                    
                    if (period === 'custom') {
                        document.getElementById('weekly-custom-range').style.display = 'flex';
                    } else {
                        document.getElementById('weekly-custom-range').style.display = 'none';
                        this.fetchWeeklyActiveLearners(period);
                    }
                });
            }
            
            // Weekly custom date range apply button
            const weeklyApplyRangeBtn = document.getElementById('weekly-apply-range');
            if (weeklyApplyRangeBtn) {
                weeklyApplyRangeBtn.addEventListener('click', () => {
                    const startDate = document.getElementById('weekly-start-date').value;
                    const endDate = document.getElementById('weekly-end-date').value;
                    
                    if (startDate && endDate) {
                        this.fetchWeeklyActiveLearners('custom', startDate, endDate);
                    }
                });
            }
            
            // Course completion pagination handlers
            const completionPrevBtn = document.getElementById('completion-prev');
            const completionNextBtn = document.getElementById('completion-next');
            
            if (completionPrevBtn) {
                completionPrevBtn.addEventListener('click', () => {
                    if (this.completionCurrentPage > 1) {
                        this.completionCurrentPage--;
                        this.loadCourseCompletionRates();
                    }
                });
            }
            
            if (completionNextBtn) {
                completionNextBtn.addEventListener('click', () => {
                    if (this.completionCurrentPage < this.completionTotalPages) {
                        this.completionCurrentPage++;
                        this.loadCourseCompletionRates();
                    }
                });
            }
            
            // Activity period selector
            const activityPeriodSelect = document.getElementById('activity-period');
            if (activityPeriodSelect) {
                activityPeriodSelect.addEventListener('change', (e) => {
                    const period = e.target.value;
                    console.log('Activity period changed to:', period);
                    
                    if (period === 'custom') {
                        document.getElementById('activity-custom-range').style.display = 'flex';
                    } else {
                        document.getElementById('activity-custom-range').style.display = 'none';
                        const searchTerm = document.getElementById('activity-search').value || '';
                        this.fetchRecentActivities(period, null, null, searchTerm);
                    }
                });
            }
            
            // Activity custom date range apply button
            const activityApplyRangeBtn = document.getElementById('activity-apply-range');
            if (activityApplyRangeBtn) {
                activityApplyRangeBtn.addEventListener('click', () => {
                    const startDate = document.getElementById('activity-start-date').value;
                    const endDate = document.getElementById('activity-end-date').value;
                    const searchTerm = document.getElementById('activity-search').value || '';
                    
                    if (startDate && endDate) {
                        this.fetchRecentActivities('custom', startDate, endDate, searchTerm);
                    }
                });
            }
            
            // Activity search input
            const activitySearchInput = document.getElementById('activity-search');
            if (activitySearchInput) {
                let searchTimeout;
                activitySearchInput.addEventListener('input', (e) => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        const searchTerm = e.target.value;
                        const periodSelect = document.getElementById('activity-period');
                        const period = periodSelect ? periodSelect.value : '30d';
                        
                        if (period === 'custom') {
                            const startDate = document.getElementById('activity-start-date').value;
                            const endDate = document.getElementById('activity-end-date').value;
                            if (startDate && endDate) {
                                this.fetchRecentActivities('custom', startDate, endDate, searchTerm);
                            }
                        } else {
                            this.fetchRecentActivities(period, null, null, searchTerm);
                        }
                    }, 300); // Debounce search by 300ms
                });
            }
            
            // View More Activities button
            const viewMoreBtn = document.getElementById('view-more-activities');
            if (viewMoreBtn) {
                viewMoreBtn.addEventListener('click', () => {
                    console.log('View More Activities clicked');
                    this.loadMoreActivities();
                });
            }
        },
        
        fetchEnrollmentTrends: function(period, startDate = null, endDate = null) {
            console.log('Fetching enrollment trends for period:', period, startDate, endDate);
            
            // Show loading state
            const chartContainer = document.getElementById('enrollment-trends-chart');
            if (chartContainer) {
                chartContainer.style.opacity = '0.5';
            }
            
            // Prepare AJAX data
            const ajaxData = {
                action: 'ler_get_enrollment_trends',
                period: period,
                nonce: '<?php echo wp_create_nonce("ler_ajax_nonce"); ?>'
            };
            
            if (period === 'custom' && startDate && endDate) {
                ajaxData.start_date = startDate;
                ajaxData.end_date = endDate;
            }
            
            // Make AJAX request
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(ajaxData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Enrollment trends AJAX response:', data);
                
                if (data.success && data.data) {
                    this.updateEnrollmentTrends(data.data);
                } else {
                    console.error('Failed to fetch enrollment trends:', data);
                }
                
                // Remove loading state
                if (chartContainer) {
                    chartContainer.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error fetching enrollment trends:', error);
                
                // Remove loading state
                if (chartContainer) {
                    chartContainer.style.opacity = '1';
                }
            });
        },
        
        fetchPerformanceMetrics: function(period, startDate = null, endDate = null) {
            console.log('Fetching performance metrics for period:', period, startDate, endDate);
            
            // Show loading state
            const avgScoreElement = document.getElementById('avg-score');
            const medianScoreElement = document.getElementById('median-score');
            const passRateElement = document.getElementById('pass-rate');
            const failRateElement = document.getElementById('fail-rate');
            
            if (avgScoreElement) avgScoreElement.style.opacity = '0.5';
            if (medianScoreElement) medianScoreElement.style.opacity = '0.5';
            if (passRateElement) passRateElement.style.opacity = '0.5';
            if (failRateElement) failRateElement.style.opacity = '0.5';
            
            // Prepare AJAX data
            const ajaxData = {
                action: 'ler_get_performance_metrics',
                period: period,
                nonce: '<?php echo wp_create_nonce("ler_ajax_nonce"); ?>'
            };
            
            if (period === 'custom' && startDate && endDate) {
                ajaxData.start_date = startDate;
                ajaxData.end_date = endDate;
            }
            
            // Make AJAX request
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(ajaxData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Performance metrics AJAX response:', data);
                
                if (data.success && data.data) {
                    this.updatePerformanceMetrics(data.data);
                } else {
                    console.error('Failed to fetch performance metrics:', data);
                }
                
                // Remove loading state
                if (avgScoreElement) avgScoreElement.style.opacity = '1';
                if (medianScoreElement) medianScoreElement.style.opacity = '1';
                if (passRateElement) passRateElement.style.opacity = '1';
                if (failRateElement) failRateElement.style.opacity = '1';
            })
            .catch(error => {
                console.error('Error fetching performance metrics:', error);
                
                // Remove loading state
                if (avgScoreElement) avgScoreElement.style.opacity = '1';
                if (medianScoreElement) medianScoreElement.style.opacity = '1';
                if (passRateElement) passRateElement.style.opacity = '1';
                if (failRateElement) failRateElement.style.opacity = '1';
            });
        },
        
        updatePerformanceMetrics: function(metrics) {
            console.log('Updating performance metrics:', metrics);
            
            const avgScoreElement = document.getElementById('avg-score');
            const medianScoreElement = document.getElementById('median-score');
            const passRateElement = document.getElementById('pass-rate');
            const failRateElement = document.getElementById('fail-rate');
            
            if (avgScoreElement && metrics.avg_score !== undefined) {
                avgScoreElement.textContent = parseFloat(metrics.avg_score).toFixed(1) + '%';
            }
            
            if (medianScoreElement && metrics.median_score !== undefined) {
                medianScoreElement.textContent = parseFloat(metrics.median_score).toFixed(1) + '%';
            }
            
            if (passRateElement && metrics.pass_rate !== undefined) {
                passRateElement.textContent = parseFloat(metrics.pass_rate).toFixed(1) + '%';
            }
            
            if (failRateElement && metrics.fail_rate !== undefined) {
                failRateElement.textContent = parseFloat(metrics.fail_rate).toFixed(1) + '%';
            }
        },
        
        fetchWeeklyActiveLearners: function(period, startDate = null, endDate = null) {
            console.log('Fetching weekly active learners for period:', period, startDate, endDate);
            
            // Show loading state
            const chartContainer = document.getElementById('weekly-chart');
            const statsElements = {
                thisWeek: document.getElementById('this-week'),
                lastWeek: document.getElementById('last-week'),
                peakWeek: document.getElementById('peak-week'),
                averageWeek: document.getElementById('average-week')
            };
            
            if (chartContainer) chartContainer.style.opacity = '0.5';
            Object.values(statsElements).forEach(el => {
                if (el) el.style.opacity = '0.5';
            });
            
            // Prepare AJAX data
            const ajaxData = {
                action: 'ler_get_weekly_active_learners',
                period: period,
                nonce: '<?php echo wp_create_nonce("ler_ajax_nonce"); ?>'
            };
            
            if (period === 'custom' && startDate && endDate) {
                ajaxData.start_date = startDate;
                ajaxData.end_date = endDate;
            }
            
            // Make AJAX request
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(ajaxData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Weekly active learners AJAX response:', data);
                
                if (data.success && data.data) {
                    this.updateWeeklyActiveLearners(data.data);
                } else {
                    console.error('Failed to fetch weekly active learners:', data);
                }
                
                // Remove loading state
                if (chartContainer) chartContainer.style.opacity = '1';
                Object.values(statsElements).forEach(el => {
                    if (el) el.style.opacity = '1';
                });
            })
            .catch(error => {
                console.error('Error fetching weekly active learners:', error);
                
                // Remove loading state
                if (chartContainer) chartContainer.style.opacity = '1';
                Object.values(statsElements).forEach(el => {
                    if (el) el.style.opacity = '1';
                });
            });
        },
        
        updateWeeklyActiveLearners: function(data) {
            console.log('Updating weekly active learners:', data);
            
            // Update statistics
            const statsElements = {
                thisWeek: document.getElementById('this-week'),
                lastWeek: document.getElementById('last-week'),
                peakWeek: document.getElementById('peak-week'),
                averageWeek: document.getElementById('average-week')
            };
            
            if (data.stats) {
                if (statsElements.thisWeek && data.stats.this_week !== undefined) {
                    statsElements.thisWeek.textContent = parseInt(data.stats.this_week).toLocaleString();
                }
                if (statsElements.lastWeek && data.stats.last_week !== undefined) {
                    statsElements.lastWeek.textContent = parseInt(data.stats.last_week).toLocaleString();
                }
                if (statsElements.peakWeek && data.stats.peak_week !== undefined) {
                    statsElements.peakWeek.textContent = parseInt(data.stats.peak_week).toLocaleString();
                }
                if (statsElements.averageWeek && data.stats.average_week !== undefined) {
                    statsElements.averageWeek.textContent = parseFloat(data.stats.average_week).toFixed(1);
                }
            }
            
            // Update chart if chart data is provided
            if (data.chart_data && Array.isArray(data.chart_data)) {
                this.updateWeeklyChart(data.chart_data);
            }
        },
        
        fetchRecentActivities: function(period, startDate = null, endDate = null, search = '') {
            console.log('Fetching recent activities for period:', period, startDate, endDate, 'search:', search);
            
            // Show loading state
            const activitiesContainer = document.getElementById('recent-activities');
            if (activitiesContainer) {
                activitiesContainer.style.opacity = '0.5';
            }
            
            // Prepare AJAX data
            const ajaxData = {
                action: 'ler_get_recent_activities',
                period: period,
                nonce: '<?php echo wp_create_nonce("ler_ajax_nonce"); ?>'
            };
            
            if (period === 'custom' && startDate && endDate) {
                ajaxData.start_date = startDate;
                ajaxData.end_date = endDate;
            }
            
            if (search) {
                ajaxData.search = search;
            }
            
            // Make AJAX request
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(ajaxData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Recent activities AJAX response:', data);
                
                if (data.success && data.data) {
                    this.updateRecentActivities(data.data);
                } else {
                    console.error('Failed to fetch recent activities:', data);
                }
                
                // Remove loading state
                if (activitiesContainer) {
                    activitiesContainer.style.opacity = '1';
                }
            })
            .catch(error => {
                console.error('Error fetching recent activities:', error);
                
                // Remove loading state
                if (activitiesContainer) {
                    activitiesContainer.style.opacity = '1';
                }
            });
        },
        
        updateRecentActivities: function(activities) {
            console.log('Updating recent activities:', activities);
            
            const activitiesContainer = document.getElementById('recent-activities');
            if (!activitiesContainer || !Array.isArray(activities)) {
                return;
            }
            
            if (activities.length === 0) {
                activitiesContainer.innerHTML = `
                    <div class="ler-activity-item ler-activity-loading">
                        <p>No recent activities found</p>
                        <small>Check back later</small>
                    </div>
                `;
                return;
            }
            
            // Render activities
            activitiesContainer.innerHTML = activities.map(activity => `
                <div class="ler-activity-item">
                    <div class="ler-activity-avatar">
                        <img src="${activity.avatar || '<?php echo esc_url(get_avatar_url(0)); ?>'}" alt="${activity.learner_name || 'Unknown'}">
                    </div>
                    <div class="ler-activity-details">
                        <p><strong>${activity.learner_name || 'Unknown Learner'}</strong> ${activity.action || 'performed an action'} <strong>${activity.course_name || 'Unknown Course'}</strong></p>
                        <small>${activity.time_ago || 'Unknown time'}</small>
                    </div>
                    <div class="ler-activity-type">
                        <span class="ler-activity-badge ler-activity-badge-${activity.activity_type || 'course'}">
                            ${(activity.activity_type || 'course').charAt(0).toUpperCase() + (activity.activity_type || 'course').slice(1)}
                        </span>
                    </div>
                </div>
            `).join('');
        },
        
        loadMoreActivities: function() {
            console.log('Loading more activities...');
            
            const periodSelect = document.getElementById('activity-period');
            const period = periodSelect ? periodSelect.value : '30d';
            const searchTerm = document.getElementById('activity-search').value || '';
            
            // Show loading state on button
            const viewMoreBtn = document.getElementById('view-more-activities');
            if (viewMoreBtn) {
                viewMoreBtn.disabled = true;
                viewMoreBtn.textContent = 'Loading...';
            }
            
            // Determine the current number of activities to calculate offset
            const activitiesContainer = document.getElementById('recent-activities');
            const currentActivities = activitiesContainer ? activitiesContainer.children.length : 0;
            
            // Prepare AJAX data
            const ajaxData = {
                action: 'ler_get_recent_activities',
                period: period,
                limit: 10, // Load 10 more activities
                offset: currentActivities,
                nonce: '<?php echo wp_create_nonce("ler_ajax_nonce"); ?>'
            };
            
            if (period === 'custom') {
                const startDate = document.getElementById('activity-start-date').value;
                const endDate = document.getElementById('activity-end-date').value;
                if (startDate && endDate) {
                    ajaxData.start_date = startDate;
                    ajaxData.end_date = endDate;
                }
            }
            
            if (searchTerm) {
                ajaxData.search = searchTerm;
            }
            
            // Make AJAX request
            fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams(ajaxData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Load more activities response:', data);
                
                if (data.success && data.data && Array.isArray(data.data)) {
                    this.appendMoreActivities(data.data);
                } else {
                    console.error('Failed to load more activities:', data);
                }
                
                // Reset button state
                if (viewMoreBtn) {
                    viewMoreBtn.disabled = false;
                    viewMoreBtn.textContent = 'View More';
                    
                    // Hide button if no more activities
                    if (!data.data || data.data.length === 0) {
                        viewMoreBtn.style.display = 'none';
                    }
                }
            })
            .catch(error => {
                console.error('Error loading more activities:', error);
                
                // Reset button state
                if (viewMoreBtn) {
                    viewMoreBtn.disabled = false;
                    viewMoreBtn.textContent = 'View More';
                }
            });
        },
        
        appendMoreActivities: function(activities) {
            console.log('Appending more activities:', activities);
            
            const activitiesContainer = document.getElementById('recent-activities');
            if (!activitiesContainer || !Array.isArray(activities)) {
                return;
            }
            
            if (activities.length === 0) {
                // Hide the View More button if no more activities
                const viewMoreBtn = document.getElementById('view-more-activities');
                if (viewMoreBtn) {
                    viewMoreBtn.style.display = 'none';
                }
                return;
            }
            
            // Append new activities to existing ones
            const newActivitiesHTML = activities.map(activity => `
                <div class="ler-activity-item">
                    <div class="ler-activity-avatar">
                        <img src="${activity.avatar || '<?php echo esc_url(get_avatar_url(0)); ?>'}" alt="${activity.learner_name || 'Unknown'}">
                    </div>
                    <div class="ler-activity-details">
                        <p><strong>${activity.learner_name || 'Unknown Learner'}</strong> ${activity.action || 'performed an action'} <strong>${activity.course_name || 'Unknown Course'}</strong></p>
                        <small>${activity.time_ago || 'Unknown time'}</small>
                    </div>
                    <div class="ler-activity-type">
                        <span class="ler-activity-badge ler-activity-badge-${activity.activity_type || 'course'}">
                            ${(activity.activity_type || 'course').charAt(0).toUpperCase() + (activity.activity_type || 'course').slice(1)}
                        </span>
                    </div>
                </div>
            `).join('');
            
            activitiesContainer.insertAdjacentHTML('beforeend', newActivitiesHTML);
        },
        
        initializeCourseCompletionRates: function() {
            console.log('Initializing course completion rates');
            this.loadCourseCompletionRates();
        },
        
        loadCourseCompletionRates: function() {
            console.log('Loading course completion rates, page:', this.completionCurrentPage);
            
            const container = document.getElementById('course-completion-rates');
            if (!container) {
                console.error('Course completion container not found');
                return;
            }
            
            // Show loading state
            container.innerHTML = '<div class="ler-completion-item ler-completion-loading"><div class="ler-completion-rank">#</div><div class="ler-completion-course"><div class="ler-course-title">Loading courses...</div></div><div class="ler-completion-rate">--%</div></div>';
            
            // Make API call
            const params = new URLSearchParams({
                page: this.completionCurrentPage,
                per_page: this.completionPerPage
            });
            
            fetch('<?php echo rest_url('ler/v1/courses/completion-rates'); ?>?' + params, {
                headers: {
                    'X-WP-Nonce': '<?php echo wp_create_nonce('wp_rest'); ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                console.log('Course completion rates response:', data);
                
                if (data.success && data.data && data.data.courses) {
                    this.renderCourseCompletionRates(data.data);
                } else {
                    console.error('Failed to fetch course completion rates:', data);
                    this.showCompletionError('No course data available');
                }
            })
            .catch(error => {
                console.error('Error fetching course completion rates:', error);
                this.showCompletionError('Failed to load completion data');
            });
        },
        
        renderCourseCompletionRates: function(data) {
            const container = document.getElementById('course-completion-rates');
            if (!container) return;
            
            const courses = data.courses || [];
            this.completionTotalPages = data.total_pages || 1;
            
            if (courses.length === 0) {
                container.innerHTML = '<div class="ler-completion-item"><div class="ler-completion-rank">-</div><div class="ler-completion-course"><div class="ler-course-title">No courses found</div></div><div class="ler-completion-rate">0%</div></div>';
                this.updateCompletionPagination();
                return;
            }
            
            const startIndex = (this.completionCurrentPage - 1) * this.completionPerPage;
            
            container.innerHTML = courses.map((course, index) => {
                const rank = startIndex + index + 1;
                const rate = parseFloat(course.completion_rate) || 0;
                const rateClass = 'ler-rate-high'; // All green like in screenshot
                
                return `
                    <div class="ler-completion-item" data-course-id="${course.course_id}">
                        <div class="ler-completion-rank">#${rank}</div>
                        <div class="ler-completion-course">
                            <div class="ler-course-title" title="${course.course_title}">${course.course_title}</div>
                        </div>
                        <div class="ler-completion-rate ${rateClass}">${rate.toFixed(1)}%</div>
                    </div>
                `;
            }).join('');
            
            this.updateCompletionPagination();
        },
        
        updateCompletionPagination: function() {
            const prevBtn = document.getElementById('completion-prev');
            const nextBtn = document.getElementById('completion-next');
            const pageInfo = document.getElementById('completion-page-info');
            
            if (prevBtn) {
                prevBtn.disabled = this.completionCurrentPage <= 1;
            }
            
            if (nextBtn) {
                nextBtn.disabled = this.completionCurrentPage >= this.completionTotalPages;
            }
            
            if (pageInfo) {
                pageInfo.textContent = `Page ${this.completionCurrentPage} of ${this.completionTotalPages}`;
            }
        },
        
        showCompletionError: function(message) {
            const container = document.getElementById('course-completion-rates');
            if (container) {
                container.innerHTML = `<div class="ler-completion-item ler-completion-error"><div class="ler-completion-rank">!</div><div class="ler-completion-course"><div class="ler-course-title">${message}</div></div><div class="ler-completion-rate">--%</div></div>`;
            }
        },
        
        // Modern Bar Chart Helper - Orange & Black Theme
        getBarChartConfig: function(data, labels, options = {}) {
            const defaults = {
                tooltipSuffix: '',
                yAxisLabel: '',
                alternatingColors: true,
                showLegend: false,
                borderRadius: 6,
                borderSkipped: false
            };
            
            const config = Object.assign(defaults, options);
            
            // Get colors from CSS variables
            const rootStyles = getComputedStyle(document.documentElement);
            const primaryColor = rootStyles.getPropertyValue('--ler-chart-primary').trim() || '#f97316';
            const secondaryColor = rootStyles.getPropertyValue('--ler-chart-secondary').trim() || '#1f2937';
            const accentColor = rootStyles.getPropertyValue('--ler-chart-accent').trim() || '#fb923c';
            const gridColor = rootStyles.getPropertyValue('--ler-chart-grid').trim() || '#f3f4f6';
            const textColor = rootStyles.getPropertyValue('--ler-chart-text').trim() || '#374151';
            
            // Create alternating colors using CSS variables
            const backgroundColors = data.map((_, index) => {
                if (!config.alternatingColors) {
                    return primaryColor; // Always primary color (orange)
                }
                return index % 2 === 0 ? primaryColor : secondaryColor; // Alternating colors
            });
            
            const borderColors = data.map((_, index) => {
                if (!config.alternatingColors) {
                    return accentColor; // Darker shade for single color
                }
                return index % 2 === 0 ? accentColor : secondaryColor; // Alternating borders
            });

            return {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: config.yAxisLabel,
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1,
                        borderRadius: config.borderRadius,
                        borderSkipped: config.borderSkipped,
                        barThickness: 'flex',
                        maxBarThickness: 40,
                        categoryPercentage: 0.8,
                        barPercentage: 0.7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            display: config.showLegend
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            borderColor: primaryColor,
                            borderWidth: 1,
                            cornerRadius: 6,
                            displayColors: false,
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    return context.parsed.y + config.tooltipSuffix;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    size: 12,
                                    family: 'Inter, sans-serif'
                                },
                                maxRotation: 0,
                                minRotation: 0
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: gridColor,
                                lineWidth: 1,
                                drawBorder: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    size: 12,
                                    family: 'Inter, sans-serif'
                                },
                                stepSize: Math.max(1, Math.ceil(Math.max(...data) / 5)),
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    },
                    layout: {
                        padding: {
                            top: 30,
                            bottom: 20,
                            left: 30,
                            right: 30
                        }
                    },
                    animation: {
                        duration: 800,
                        easing: 'easeOutQuart'
                    }
                }
            };
        },
        
        updateEnrollmentTrends: function(trends) {
            console.log('updateEnrollmentTrends called with:', trends);
            const chartContainer = document.getElementById('enrollment-trends-chart');
            if (!chartContainer) {
                console.error('Chart container not found: enrollment-trends-chart');
                return;
            }
            if (!trends) {
                console.warn('No trends data provided');
                return;
            }
            if (!Array.isArray(trends)) {
                console.error('Trends data is not an array:', trends);
                return;
            }
            console.log('Chart container found, proceeding with chart creation');

            // Destroy existing chart if it exists
            if (this.enrollmentChart) {
                this.enrollmentChart.destroy();
            }

            // Prepare data
            const labels = trends.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                });
            });

            const enrollmentData = trends.map(item => item.enrollments || 0);

            // Create chart using the new helper function
            const chartConfig = this.getBarChartConfig(enrollmentData, labels, {
                tooltipSuffix: ' new enrollments',
                yAxisLabel: 'New Enrollments'
            });

            this.enrollmentChart = new Chart(chartContainer, chartConfig);
            
            // Add loaded class for animation
            const chartCard = chartContainer.closest('.ler-chart-card');
            if (chartCard) {
                chartCard.classList.add('loaded');
            }
        },

        initWeeklyChart: function() {
            const canvas = document.getElementById('weekly-chart');
            if (!canvas) return;
            
            // Use server data if available, otherwise fallback to sample data
            let data = [];
            let labels = [];
            
            if (window.lerDashboardData && window.lerDashboardData.weeklyActiveLearners && Array.isArray(window.lerDashboardData.weeklyActiveLearners)) {
                const weeklyData = window.lerDashboardData.weeklyActiveLearners;
                
                // Sort by date
                weeklyData.sort((a, b) => new Date(a.date || '0') - new Date(b.date || '0'));
                
                // Extract data and labels
                data = weeklyData.map(week => parseInt(week.active_learners || 0));
                labels = weeklyData.map(week => {
                    if (week.date) {
                        const date = new Date(week.date);
                        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    }
                    return week.week_label || 'Week';
                });
            } else {
                // Fallback sample data
                data = [32, 15, 15, 15, 8, 6, 3, 1, 1, 3, 6, 2, 2, 3, 3, 4, 5, 7, 8, 7, 6, 5, 2, 0];
                labels = ['Mar 7', 'Mar 14', 'Mar 21', 'Mar 28', 'Apr 4', 'Apr 11', 'Apr 18', 'Apr 25', 'May 2', 'May 9', 'May 16', 'May 23', 'May 30', 'Jun 6', 'Jun 13', 'Jun 20', 'Jun 27', 'Jul 4', 'Jul 11', 'Jul 18', 'Jul 25', 'Aug 1', 'Aug 8', 'Sep 5'];
            }
            
            this.weeklyChart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        borderColor: '#f97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#000000',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#000000',
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#666', font: { size: 11 } } },
                        y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.1)' }, ticks: { color: '#666', font: { size: 11 } } }
                    }
                }
            });
        },
        
        updateWeeklyChart: function(weeklyData) {
            if (!this.weeklyChart || !Array.isArray(weeklyData)) return;
            
            // Sort by date
            weeklyData.sort((a, b) => new Date(a.date || '0') - new Date(b.date || '0'));
            
            // Extract data and labels
            const data = weeklyData.map(week => parseInt(week.active_learners || 0));
            const labels = weeklyData.map(week => {
                if (week.date) {
                    const date = new Date(week.date);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                }
                return week.week_label || 'Week';
            });
            
            // Update chart data
            this.weeklyChart.data.labels = labels;
            this.weeklyChart.data.datasets[0].data = data;
            this.weeklyChart.update();
        },

        initializeEnrollmentStatusChart: function() {
            console.log('Initializing enrollment status chart');
            
            // Get data from server data or DOM
            const enrolledElement = document.getElementById('enrolled-count');
            const notEnrolledElement = document.getElementById('not-enrolled-count');
            
            if (!enrolledElement || !notEnrolledElement) {
                console.error('Enrollment count elements not found');
                return;
            }
            
            // Parse numbers from the text content
            const enrolledCount = parseInt(enrolledElement.textContent.replace(/,/g, '')) || 0;
            const notEnrolledCount = parseInt(notEnrolledElement.textContent.replace(/,/g, '')) || 0;
            
            console.log('Enrollment counts:', { enrolled: enrolledCount, notEnrolled: notEnrolledCount });
            
            // Create the donut chart
            const chartContainer = document.getElementById('enrollment-status-chart');
            if (chartContainer) {
                this.createEnrollmentDonutChart(chartContainer, enrolledCount, notEnrolledCount);
            }
        },

        createEnrollmentDonutChart: function(canvas, enrolled, notEnrolled) {
            const ctx = canvas.getContext('2d');
            const width = canvas.width = canvas.offsetWidth;
            const height = canvas.height = Math.min(width, 300);
            
            ctx.clearRect(0, 0, width, height);
            
            const total = enrolled + notEnrolled;
            if (total === 0) {
                // Show empty state
                ctx.strokeStyle = '#E5E7EB';
                ctx.lineWidth = 30;
                ctx.beginPath();
                ctx.arc(width / 2, height / 2, Math.min(width, height) / 2 - 40, 0, 2 * Math.PI);
                ctx.stroke();
                
                ctx.fillStyle = '#9CA3AF';
                ctx.font = '16px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('No data', width / 2, height / 2);
                return;
            }
            
            const centerX = width / 2;
            const centerY = height / 2;
            const radius = Math.min(width, height) / 2 - 50;
            const lineWidth = 35;
            
            // Store chart data for hover functionality
            this.chartData = {
                canvas: canvas,
                ctx: ctx,
                centerX: centerX,
                centerY: centerY,
                radius: radius,
                lineWidth: lineWidth,
                enrolled: enrolled,
                notEnrolled: notEnrolled,
                total: total,
                enrolledAngle: (enrolled / total) * 2 * Math.PI,
                notEnrolledAngle: (notEnrolled / total) * 2 * Math.PI
            };
            
            // Draw the chart
            this.drawDonutChart();
            
            // Add hover functionality
            this.setupDonutHover();
            
            // Add center text with total
            ctx.fillStyle = '#1F2937';
            ctx.font = 'bold 24px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(total.toLocaleString(), centerX, centerY - 8);
            
            ctx.font = '14px sans-serif';
            ctx.fillStyle = '#6B7280';
            ctx.fillText('Registered Learners', centerX, centerY + 18);
        },

        initWorldMap: function() {
            console.log('Initializing world map...');
            
            // Check if world map container exists
            const container = document.getElementById('country-distribution');
            if (!container) {
                console.error('World map container not found');
                return;
            }
            
            console.log('World map container found:', container);
            
            // Check if LERWorldMap class is available
            if (typeof window.LERWorldMap === 'undefined') {
                console.error('LERWorldMap class not found. Make sure world-map.js is loaded.');
                
                // Show fallback message
                container.innerHTML = `
                    <div style="text-align: center; padding: 50px; color: #666;">
                        <p>World map is loading...</p>
                        <p style="font-size: 12px;">If this message persists, please refresh the page.</p>
                    </div>
                `;
                
                // Try again in 2 seconds
                setTimeout(() => {
                    if (typeof window.LERWorldMap !== 'undefined') {
                        this.initWorldMap();
                    }
                }, 2000);
                return;
            }
            
            // Prepare country data for world map
            let countryData = {};
            if (window.lerDashboardData && window.lerDashboardData.countryDistribution) {
                // Convert PHP array format to JavaScript object
                window.lerDashboardData.countryDistribution.forEach(country => {
                    countryData[country.country] = country.count;
                });
            }
            
            console.log('Country data for world map:', countryData);
            
            // Initialize world map
            try {
                this.worldMap = new window.LERWorldMap('country-distribution', countryData);
                console.log('World map initialized successfully');
                
                // Update stats
                this.updateCountryStats(window.lerDashboardData.countryDistribution || []);
                
            } catch (error) {
                console.error('Failed to initialize world map:', error);
                
                // Fallback to simple country list
                this.displayCountryFallback(window.lerDashboardData.countryDistribution || []);
            }
        },

        updateCountryStats: function(countryDistribution) {
            // Update total countries
            const totalCountriesEl = document.getElementById('total-countries');
            if (totalCountriesEl) {
                totalCountriesEl.textContent = countryDistribution.length;
            }
            
            // Update top country  
            const topCountryEl = document.getElementById('top-country');
            if (topCountryEl && countryDistribution.length > 0) {
                topCountryEl.textContent = countryDistribution[0].country;
            }
            
            // Update total with location
            const totalWithLocation = countryDistribution.reduce((sum, country) => sum + country.count, 0);
            let totalWithLocationEl = document.getElementById('total-with-location');
            if (!totalWithLocationEl) {
                // Create the element if it doesn't exist
                const statsContainer = document.getElementById('country-stats');
                if (statsContainer) {
                    const statItem = document.createElement('div');
                    statItem.className = 'ler-world-map-stat-item';
                    statItem.innerHTML = `
                        <span class="ler-world-map-stat-label">Total with Location</span>
                        <span class="ler-world-map-stat-value" id="total-with-location">${totalWithLocation}</span>
                    `;
                    statsContainer.appendChild(statItem);
                }
            } else {
                totalWithLocationEl.textContent = totalWithLocation;
            }
        },

        displayCountryFallback: function(countryDistribution) {
            const container = document.getElementById('country-distribution');
            if (!container || !countryDistribution || countryDistribution.length === 0) {
                container.innerHTML = '<p>No country data available</p>';
                return;
            }
            
            let html = '<div class="ler-world-map-fallback">';
            html += '<h4>Learners by Country</h4>';
            html += '<div class="ler-world-map-country-list">';
            
            countryDistribution.slice(0, 10).forEach(country => {
                const percentage = country.percentage || 0;
                html += `
                    <div class="ler-world-map-country-item">
                        <span class="ler-world-map-country-name">${country.country}</span>
                        <span class="ler-world-map-country-count">${country.count} (${percentage}%)</span>
                    </div>
                `;
            });
            
            html += '</div></div>';
            container.innerHTML = html;
        },
        
        drawDonutChart: function(highlightSegment = null) {
            const data = this.chartData;
            const { ctx, centerX, centerY, radius, lineWidth, enrolledAngle, notEnrolledAngle } = data;
            
            // Clear the chart area (but not the center text)
            ctx.clearRect(0, 0, data.canvas.width, data.canvas.height);
            
            // Draw enrolled arc (orange)
            ctx.lineWidth = lineWidth;
            ctx.strokeStyle = highlightSegment === 'enrolled' ? '#FB923C' : '#F97316';
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, -Math.PI / 2, -Math.PI / 2 + enrolledAngle);
            ctx.stroke();
            
            // Draw not enrolled arc (black)
            ctx.strokeStyle = highlightSegment === 'not-enrolled' ? '#374151' : '#000000';
            ctx.beginPath();
            ctx.arc(centerX, centerY, radius, -Math.PI / 2 + enrolledAngle, -Math.PI / 2 + enrolledAngle + notEnrolledAngle);
            ctx.stroke();
            
            // Redraw center text
            ctx.fillStyle = '#1F2937';
            ctx.font = 'bold 24px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(data.total.toLocaleString(), centerX, centerY - 8);
            
            ctx.font = '14px sans-serif';
            ctx.fillStyle = '#6B7280';
            ctx.fillText('Registered Learners', centerX, centerY + 18);
        },
        
        setupDonutHover: function() {
            const canvas = this.chartData.canvas;
            const statRows = document.querySelectorAll('.stat-row');
            
            // Add hover event listeners to stat rows
            statRows.forEach(row => {
                row.addEventListener('mouseenter', () => {
                    const segment = row.getAttribute('data-segment');
                    this.drawDonutChart(segment);
                    row.classList.add('highlight');
                });
                
                row.addEventListener('mouseleave', () => {
                    this.drawDonutChart();
                    row.classList.remove('highlight');
                });
            });
            
            // Add canvas hover functionality
            canvas.addEventListener('mousemove', (e) => {
                const rect = canvas.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const { centerX, centerY, radius, lineWidth, enrolledAngle } = this.chartData;
                
                // Calculate distance from center
                const distance = Math.sqrt((x - centerX) ** 2 + (y - centerY) ** 2);
                
                // Check if hover is within the donut
                if (distance >= radius - lineWidth/2 && distance <= radius + lineWidth/2) {
                    // Calculate angle
                    let angle = Math.atan2(y - centerY, x - centerX) + Math.PI / 2;
                    if (angle < 0) angle += 2 * Math.PI;
                    
                    // Determine which segment
                    let hoveredSegment = null;
                    if (angle <= enrolledAngle) {
                        hoveredSegment = 'enrolled';
                    } else {
                        hoveredSegment = 'not-enrolled';
                    }
                    
                    // Update chart and legend
                    this.drawDonutChart(hoveredSegment);
                    
                    // Highlight corresponding stat row
                    statRows.forEach(row => {
                        row.classList.remove('highlight');
                        if (row.getAttribute('data-segment') === hoveredSegment) {
                            row.classList.add('highlight');
                        }
                    });
                    
                    canvas.style.cursor = 'pointer';
                } else {
                    this.drawDonutChart();
                    statRows.forEach(row => row.classList.remove('highlight'));
                    canvas.style.cursor = 'default';
                }
            });
            
            canvas.addEventListener('mouseleave', () => {
                this.drawDonutChart();
                statRows.forEach(row => row.classList.remove('highlight'));
                canvas.style.cursor = 'default';
            });
        }
    };

    // Initialize dashboard
    DashboardPage.init();
    
    // Make globally accessible
    window.DashboardPage = DashboardPage;
});
</script>
