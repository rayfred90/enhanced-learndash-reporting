<?php
/**
 * Dashboard Page Template
 * Converted from Vue.js Dashboard.vue component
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
        
        // Get activity heatmap data with error handling
        $activity_heatmap = $dashboard_analytics->get_activity_heatmap();
        if (!is_array($activity_heatmap)) {
            $errors[] = 'Invalid activity heatmap data';
            $activity_heatmap = array();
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
        $activity_heatmap = array();
        $country_distribution = array();
        $performance_metrics = array(
            'avg_score' => 0,
            'pass_rate' => 0,
            'fail_rate' => 0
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
        'active_learners' => 0,
        'enrolled_learners' => 0,
        'total_courses' => 0,
        'completion_rate' => 0,
        'xapi_statements' => 0
    );
    $recent_activities = array();
    $enrollment_trends = array();
    $activity_heatmap = array();
    $country_distribution = array();
    $performance_metrics = array(
        'avg_score' => 0,
        'pass_rate' => 0,
        'fail_rate' => 0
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
            bf.name IN ('Country', 'country', 'Location', 'location', 'Country/Region', 'Geographic Location', 'Residence') 
            OR bf.name LIKE '%country%' 
            OR bf.name LIKE '%location%'
        )
        AND bpf.value != '' 
        AND bpf.value IS NOT NULL
        AND LENGTH(TRIM(bpf.value)) > 0
        GROUP BY bpf.value
        ORDER BY count DESC
        LIMIT 20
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
                <div class="kpi-header">
                    <h3>Total Registered Learners</h3>
                    <span class="kpi-help-text">Total registered learners</span>
                </div>
                <div class="ler-kpi-value" id="total-learners"><?php echo esc_html(number_format($overview_stats['total_learners'] ?? 0)); ?></div>
                <div class="ler-kpi-change positive" id="total-learners-change">+12%</div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-header">
                    <h3>Active Learners</h3>
                    <span class="kpi-help-text">Users with activity in last 30 days</span>
                </div>
                <div class="ler-kpi-value" id="active-learners"><?php echo esc_html(number_format($overview_stats['active_learners'] ?? 0)); ?></div>
                <div class="ler-kpi-change positive" id="active-learners-change">+8%</div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-header">
                    <h3>Completion Rate</h3>
                    <span class="kpi-help-text">% of enrolled courses completed</span>
                </div>
                <div class="ler-kpi-value" id="completion-rate"><?php echo esc_html(number_format(floatval($overview_stats['completion_rate'] ?? 0), 1) . '%'); ?></div>
                <div class="ler-kpi-change positive" id="completion-rate-change">+5%</div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-header">
                    <h3>Total Courses</h3>
                    <span class="kpi-help-text">Published courses available</span>
                </div>
                <div class="ler-kpi-value" id="total-courses"><?php echo esc_html(number_format($overview_stats['total_courses'] ?? 0)); ?></div>
                <div class="ler-kpi-change neutral" id="total-courses-change">---</div>
            </div>
            <div class="ler-kpi-card">
                <div class="kpi-header">
                    <h3>xAPI Statements</h3>
                    <span class="kpi-help-text">Total experience tracking statements</span>
                </div>
                <div class="ler-kpi-value" id="xapi-statements"><?php echo esc_html(number_format($overview_stats['xapi_statements'] ?? 0)); ?></div>
                <div class="ler-kpi-change positive" id="xapi-statements-change">+15%</div>
            </div>
        </div>

        <!-- Data Freshness Indicator -->
        <div id="data-freshness" class="data-freshness-indicator"></div>
        <div id="dashboard-errors" class="dashboard-errors"></div>

        <!-- Main Charts Row -->
        <div class="ler-charts-row">
            <!-- Enrollment Trends -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Enrollment Trends</h3>
                    <div class="chart-controls">
                        <select id="enrollment-period" class="chart-period-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                            <option value="1y">Last year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                        <div id="enrollment-custom-range" class="custom-date-range" style="display: none;">
                            <input type="date" id="enrollment-start-date" class="date-input">
                            <span>to</span>
                            <input type="date" id="enrollment-end-date" class="date-input">
                            <button id="enrollment-apply-range" class="apply-range-btn">Apply</button>
                        </div>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="enrollment-trends-chart"></canvas>
                </div>
            </div>

            <!-- Course Completion Rates -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Course Completion Rates</h3>
                    <span class="chart-help-text">Individual course completion percentages</span>
                </div>
                <div class="course-completion-list" id="course-completion-rates">
                    <?php if (!empty($course_completion_rates)) : ?>
                        <?php $counter = 1; ?>
                        <?php foreach ($course_completion_rates as $course) : ?>
                            <div class="completion-item">
                                <span class="completion-rank">#<?php echo esc_html($counter); ?></span>
                                <span class="completion-course"><?php echo esc_html($course['title'] ?? 'Unknown Course'); ?></span>
                                <span class="completion-rate"><?php echo esc_html(number_format(floatval($course['completion_rate'] ?? 0), 1) . '%'); ?></span>
                            </div>
                            <?php $counter++; ?>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="completion-item loading">
                            <span class="completion-rank">#</span>
                            <span class="completion-course">No course data available</span>
                            <span class="completion-rate">--%</span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="completion-pagination">
                    <button id="completion-prev" class="pagination-btn" disabled>Previous</button>
                    <span id="completion-page-info" class="page-info">Page 1 of 1</span>
                    <button id="completion-next" class="pagination-btn" disabled>Next</button>
                </div>
            </div>
        </div>

        <!-- Secondary Charts Row -->
        <div class="ler-charts-row ler-charts-row-4">
            <!-- Registered Learners by Enrollment Status -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Registered Learners by Course Enrollment</h3>
                    <span class="chart-help-text">Distribution of registered learners enrolled vs not enrolled in courses</span>
                </div>
                <div class="chart-container chart-container-small">
                    <canvas id="enrollment-status-chart"></canvas>
                </div>
                <div class="enrollment-stats">
                    <div class="stat-row">
                        <span class="stat-dot enrolled"></span>
                        <span class="stat-label">Enrolled</span>
                        <span class="stat-value" id="enrolled-count"><?php echo esc_html(number_format($overview_stats['enrolled_learners'] ?? 0)); ?></span>
                        <span class="stat-percentage" id="enrolled-percentage">(<?php 
                            $total_registered = floatval($overview_stats['total_learners'] ?? 0);
                            $enrolled_count = floatval($overview_stats['enrolled_learners'] ?? 0);
                            $enrolled_percentage = $total_registered > 0 ? round(($enrolled_count / $total_registered) * 100, 1) : 0;
                            echo esc_html(number_format($enrolled_percentage, 1) . '%');
                        ?>)</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-dot not-enrolled"></span>
                        <span class="stat-label">Not Enrolled</span>
                        <span class="stat-value" id="not-enrolled-count"><?php 
                            $not_enrolled = $total_registered - $enrolled_count;
                            echo esc_html(number_format(max(0, $not_enrolled))); 
                        ?></span>
                        <span class="stat-percentage" id="not-enrolled-percentage">(<?php 
                            $not_enrolled_percentage = 100 - $enrolled_percentage;
                            echo esc_html(number_format($not_enrolled_percentage, 1) . '%');
                        ?>)</span>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Performance Overview</h3>
                    <span class="chart-help-text">Quiz scores and pass rates (real-time + historical)</span>
                </div>
                <div class="performance-controls">
                    <div class="period-selector">
                        <button class="period-btn" data-period="7d">7 Days</button>
                        <button class="period-btn active" data-period="30d">30 Days</button>
                        <button class="period-btn" data-period="90d">90 Days</button>
                        <button class="period-btn" data-period="all">All Time</button>
                    </div>
                </div>
                <div class="performance-metrics">
                    <div class="metric-row">
                        <span class="metric-label">Average Score</span>
                        <span class="metric-value" id="avg-score"><?php echo esc_html(number_format(floatval($performance_metrics['avg_score'] ?? 0), 1) . '%'); ?></span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label">Pass Rate</span>
                        <span class="metric-value metric-success" id="pass-rate"><?php echo esc_html(number_format(floatval($performance_metrics['pass_rate'] ?? 0), 1) . '%'); ?></span>
                    </div>
                    <div class="metric-row">
                        <span class="metric-label">Fail Rate</span>
                        <span class="metric-value metric-danger" id="fail-rate"><?php echo esc_html(number_format(floatval($performance_metrics['fail_rate'] ?? 0), 1) . '%'); ?></span>
                    </div>
                </div>
                <div class="mini-chart-container">
                    <canvas id="performance-trends-chart"></canvas>
                </div>
            </div>

            <!-- Activity Feed -->
            <div class="ler-activity-card">
                <div class="chart-header">
                    <h3>Recent Activity</h3>
                    <span class="chart-help-text">Latest course enrollments and completions</span>
                </div>
                <div class="activity-controls">
                    <div class="activity-search">
                        <input type="text" id="activity-search" placeholder="Search learners..." class="activity-search-input">
                    </div>
                    <div class="activity-filter">
                        <select id="activity-period" class="activity-period-select">
                            <option value="7d">Last 7 days</option>
                            <option value="30d" selected>Last 30 days</option>
                            <option value="90d">Last 90 days</option>
                        </select>
                    </div>
                </div>
                <div class="activity-headers">
                    <div class="activity-header-learners">LEARNERS</div>
                    <div class="activity-header-date">DATE</div>
                </div>
                <div class="ler-activity-list" id="recent-activities">
                    <?php if (!empty($recent_activities)) : ?>
                        <?php foreach ($recent_activities as $activity) : ?>
                            <div class="ler-activity-item">
                                <div class="activity-avatar">
                                    <img src="<?php echo esc_url($activity['avatar'] ?? get_avatar_url(0)); ?>" alt="<?php echo esc_attr($activity['learner_name'] ?? 'Unknown'); ?>">
                                </div>
                                <div class="activity-details">
                                    <p><strong><?php echo esc_html($activity['learner_name'] ?? 'Unknown Learner'); ?></strong> <?php echo esc_html($activity['action'] ?? 'performed an action'); ?> <strong><?php echo esc_html($activity['course_name'] ?? 'Unknown Course'); ?></strong></p>
                                    <small><?php echo esc_html($activity['time_ago'] ?? 'Unknown time'); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="ler-activity-item loading">
                            <p>No recent activities found</p>
                            <small>Check back later</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="activity-view-more">
                    <button id="view-more-activities" class="view-more-btn">View More</button>
                </div>
            </div>
        </div>

        <!-- Detailed Analytics Row -->
        <div class="ler-charts-row">
            <!-- User Engagement Heatmap -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Activity Heatmap (Hours)</h3>
                    <span class="chart-help-text">Learning activity by hour of day and day of week</span>
                </div>
                <div class="heatmap-container">
                    <div class="heatmap-legend">
                        <span class="legend-label">Less</span>
                        <div class="legend-colors">
                            <div class="legend-color" data-level="0"></div>
                            <div class="legend-color" data-level="1"></div>
                            <div class="legend-color" data-level="2"></div>
                            <div class="legend-color" data-level="3"></div>
                            <div class="legend-color" data-level="4"></div>
                        </div>
                        <span class="legend-label">More</span>
                    </div>
                    <div class="activity-heatmap" id="activity-heatmap">
                        <div class="heatmap-loading">Loading activity data...</div>
                    </div>
                    <div class="heatmap-tooltip" id="heatmap-tooltip"></div>
                </div>
            </div>

            <!-- Learners by Country -->
            <div class="ler-chart-card">
                <div class="chart-header">
                    <h3>Learners by Country</h3>
                    <span class="chart-help-text">Geographic distribution of registered learners from BuddyBoss profiles</span>
                </div>
                <div class="country-distribution" id="country-distribution">
                    <div class="country-loading">
                        <div class="loading-spinner"></div>
                        <p>Loading geographic data...</p>
                    </div>
                </div>
                <div class="country-stats" id="country-stats">
                    <div class="stat-item">
                        <span class="stat-label">Total Countries</span>
                        <span class="stat-value" id="total-countries"><?php echo esc_html($total_countries); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Top Country</span>
                        <span class="stat-value" id="top-country"><?php echo esc_html($top_country); ?></span>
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

            // Prepare data for Chart.js
            const labels = trends.map(item => {
                const date = new Date(item.date);
                return date.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric' 
                });
            });

            const enrollmentData = trends.map(item => item.enrollments || 0);

            // Create Chart.js bar chart
            this.enrollmentChart = new Chart(chartContainer, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'New Enrollments',
                        data: enrollmentData,
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1,
                        borderRadius: 4,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    return context.parsed.y + ' new enrollments';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    }
                }
            });
        }
    };

    // Initialize dashboard
    DashboardPage.init();
    
    // Make globally accessible
    window.DashboardPage = DashboardPage;
});
</script>
