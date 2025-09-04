<?php
/**
 * Learners Page Template
 * Analyze learner performance and engagement
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Initialize analytics class to get real data
$analytics_file = plugin_dir_path(__FILE__) . '../includes/analytics/class-ler-learner-analytics.php';
if (file_exists($analytics_file)) {
    require_once $analytics_file;
    
    try {
        $learner_analytics = new LER_Learner_Analytics();
        
        // Get overview metrics data
        $overview_metrics = $learner_analytics->get_overview_metrics();
        
        // Get engagement insights data
        $engagement_data = $learner_analytics->get_engagement_insights();
        
        // Get learners list data (first page)
        $learners_data = $learner_analytics->get_learners(array(
            'page' => 1,
            'per_page' => 20
        ));
        
        // Get available courses for filter
        $courses = $learner_analytics->get_available_courses();
        
    } catch (Exception $e) {
        // Handle errors gracefully
        $overview_metrics = array(
            'total_enrollments' => 0,
            'total_completed' => 0,
            'multi_completions' => 0,
            'completion_rate' => '0%'
        );
        $engagement_data = array();
        $learners_data = array('learners' => array(), 'total' => 0);
        $courses = array();
        
        // Log error for debugging
        error_log('LER Learners Page Error: ' . $e->getMessage());
    }
} else {
    // Fallback when analytics class is not available
    $overview_metrics = array(
        'total_enrollments' => 0,
        'total_completed' => 0,
        'multi_completions' => 0,
        'completion_rate' => '0%'
    );
    $engagement_data = array();
    $learners_data = array('learners' => array(), 'total' => 0);
    $courses = array();
}
?>

<div class="ler-content">
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-left">
                <h1 class="page-title">Learners</h1>
                <p class="page-subtitle">Analyse learner performance and engagement</p>
            </div>
            <div class="page-header-right">
                <button class="btn btn-secondary" id="export-learners">
                    <span class="btn-icon">📥</span>
                    Export
                </button>
            </div>
        </div>

        <!-- Primary Filters -->
        <div class="ler-chart-card">
            <div class="filters-grid">
                <!-- Date Range Filter -->
                <div class="filter-group">
                    <label class="filter-label">Date Range</label>
                    <div class="date-range-picker">
                        <input type="date" id="start-date" class="filter-input">
                        <span class="date-separator">to</span>
                        <input type="date" id="end-date" class="filter-input">
                    </div>
                </div>

                <!-- Course Name Filter -->
                <div class="filter-group">
                    <label class="filter-label">Course Name</label>
                    <select id="course-filter" class="filter-select">
                        <option value="">All Courses</option>
                        <?php if (!empty($courses)) : ?>
                            <?php foreach ($courses as $course) : ?>
                                <option value="<?php echo esc_attr($course['id']); ?>">
                                    <?php echo esc_html($course['name'] ?? 'Untitled Course'); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Learner's Name Search -->
                <div class="filter-group">
                    <label class="filter-label">Learner's Name</label>
                    <div class="search-input-container">
                        <input type="text" id="search-learners" placeholder="Search learner's name..." class="search-input">
                        <span class="search-icon">🔍</span>
                    </div>
                </div>

                <!-- Clear Filters Button -->
                <div class="filter-group">
                    <label class="filter-label">&nbsp;</label>
                    <button id="clear-filters" class="btn btn-secondary">
                        <span class="btn-icon">🗑️</span>
                        Clear Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Section 1: Overview Metrics -->
        <div class="ler-chart-card" id="section1">
            <div class="chart-header">
                <h3>Overview Metrics</h3>
                <p class="chart-subtitle">Key performance indicators for learner overview</p>
            </div>
            <div class="ler-kpi-grid">
                <div class="ler-summary-card">
                    <div class="summary-card-content">
                        <div class="summary-icon summary-icon-blue">📚</div>
                        <div class="summary-info">
                            <div class="summary-value" id="total-enrollments"><?php echo esc_html($overview_metrics['total_enrollments'] ?? '0'); ?></div>
                            <div class="summary-label">Total number enrollments</div>
                        </div>
                    </div>
                </div>

                <div class="ler-summary-card">
                    <div class="summary-card-content">
                        <div class="summary-icon summary-icon-green">✅</div>
                        <div class="summary-info">
                            <div class="summary-value" id="total-completed"><?php echo esc_html($overview_metrics['total_completed'] ?? '0'); ?></div>
                            <div class="summary-label">Total number of completed</div>
                        </div>
                    </div>
                </div>

                <div class="ler-summary-card">
                    <div class="summary-card-content">
                        <div class="summary-icon summary-icon-purple">🏆</div>
                        <div class="summary-info">
                            <div class="summary-value" id="multi-completions"><?php echo esc_html($overview_metrics['multi_completions'] ?? '0'); ?></div>
                            <div class="summary-label">Learners with at least 2 course completions</div>
                        </div>
                    </div>
                </div>

                <div class="ler-summary-card">
                    <div class="summary-card-content">
                        <div class="summary-icon summary-icon-orange">📊</div>
                        <div class="summary-info">
                            <div class="summary-value" id="completion-rate"><?php echo esc_html($overview_metrics['completion_rate'] ?? '0%'); ?></div>
                            <div class="summary-label">Course completion rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Engagement Insights -->
        <div class="ler-chart-card" id="section2">
            <div class="chart-header">
                <h3>Engagement Insights</h3>
                <p class="chart-subtitle">Visual analytics for learner engagement and performance</p>
            </div>
            
            <!-- Widgets Row 1 -->
            <div class="engagement-widgets-grid">
                <!-- Top enrolled course -->
                <div class="widget-card">
                    <div class="widget-header">
                        <h4>Top enrolled course</h4>
                        <div class="widget-controls">
                            <select class="time-period-select" id="top-enrolled-period">
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly" selected>Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                        </div>
                    </div>
                    <div class="widget-content">
                        <canvas id="top-enrolled-chart" class="bar-chart"></canvas>
                        <div class="chart-actions">
                            <button class="btn-link drill-down" data-action="drill-down">🔍 Drill Down</button>
                            <button class="btn-link drill-up" data-action="drill-up" style="display: none;">🔼 Drill Up</button>
                            <button class="btn-link yoy-growth" data-action="yoy-growth">📈 YoY Growth</button>
                        </div>
                    </div>
                </div>

                <!-- Top completed course -->
                <div class="widget-card">
                    <div class="widget-header">
                        <h4>Top completed course</h4>
                        <div class="widget-controls">
                            <select class="time-period-select" id="top-completed-period">
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly" selected>Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                            <select class="indicator-select" id="top-completed-indicator">
                                <option value="number">Number</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                    </div>
                    <div class="widget-content">
                        <canvas id="top-completed-chart" class="bar-chart"></canvas>
                    </div>
                </div>

                <!-- Median/Average days to complete -->
                <div class="widget-card scorecard">
                    <div class="widget-header">
                        <h4>Median/Average days to complete a course</h4>
                    </div>
                    <div class="widget-content scorecard-content">
                        <div class="scorecard-metric">
                            <div class="metric-label">Median</div>
                            <div class="metric-value" id="median-completion-days"><?php echo esc_html($engagement_data['median_completion_days'] ?? '0'); ?></div>
                            <div class="metric-unit">days</div>
                        </div>
                        <div class="scorecard-metric">
                            <div class="metric-label">Average</div>
                            <div class="metric-value" id="average-completion-days"><?php echo esc_html($engagement_data['average_completion_days'] ?? '0'); ?></div>
                            <div class="metric-unit">days</div>
                        </div>
                    </div>
                </div>

                <!-- Weekly active learners -->
                <div class="widget-card">
                    <div class="widget-header">
                        <h4>Weekly active learners</h4>
                        <div class="widget-controls">
                            <select class="time-period-select" id="active-learners-period">
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                                <option value="yearly">Yearly</option>
                            </select>
                        </div>
                    </div>
                    <div class="widget-content">
                        <canvas id="active-learners-chart" class="line-chart"></canvas>
                        <div class="chart-actions">
                            <button class="btn-link drill-down" data-action="drill-down">🔍 Drill Down</button>
                            <button class="btn-link drill-up" data-action="drill-up" style="display: none;">🔼 Drill Up</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widgets Row 2 -->
            <div class="engagement-widgets-grid">
                <!-- Learners country distribution -->
                <div class="widget-card large-widget">
                    <div class="widget-header">
                        <h4>Learners country distribution</h4>
                        <div class="widget-controls">
                            <button class="btn-sm btn-secondary" id="map-view-toggle">🗺️ Map View</button>
                            <button class="btn-sm btn-outline" id="table-view-toggle">📊 Table View</button>
                        </div>
                    </div>
                    <div class="widget-content">
                        <div id="country-map-container" class="map-container">
                            <div id="world-map" class="world-map"></div>
                        </div>
                        <div id="country-table-container" class="table-container" style="display: none;">
                            <table class="ler-table">
                                <thead>
                                    <tr>
                                        <th>Country</th>
                                        <th>Learners</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody id="country-table-body">
                                    <?php if (!empty($engagement_data['country_distribution'])) : ?>
                                        <?php 
                                        $total_countries = array_sum(array_column($engagement_data['country_distribution'], 'learner_count'));
                                        foreach ($engagement_data['country_distribution'] as $country) : 
                                            $percentage = $total_countries > 0 ? round(($country->learner_count / $total_countries) * 100, 1) : 0;
                                        ?>
                                            <tr>
                                                <td><?php echo esc_html($country->country); ?></td>
                                                <td><?php echo esc_html($country->learner_count); ?></td>
                                                <td><?php echo esc_html($percentage); ?>%</td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="3">No country data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Learners organisation -->
                <div class="widget-card">
                    <div class="widget-header">
                        <h4>Learners organisation</h4>
                        <div class="widget-controls">
                            <button class="btn-sm btn-secondary" id="org-scroll-up">↑</button>
                            <button class="btn-sm btn-secondary" id="org-scroll-down">↓</button>
                        </div>
                    </div>
                    <div class="widget-content scrollable-content">
                        <canvas id="organization-horizontal-chart" class="horizontal-bar-chart"></canvas>
                    </div>
                </div>

                <!-- Learners job role -->
                <div class="widget-card">
                    <div class="widget-header">
                        <h4>Learners job role</h4>
                        <div class="widget-controls">
                            <button class="btn-sm btn-secondary" id="role-scroll-up">↑</button>
                            <button class="btn-sm btn-secondary" id="role-scroll-down">↓</button>
                        </div>
                    </div>
                    <div class="widget-content scrollable-content">
                        <canvas id="job-role-horizontal-chart" class="horizontal-bar-chart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Learners List -->
        <div class="ler-chart-card" id="section3">
            <div class="chart-header">
                <h3>Learners List</h3>
                <p class="chart-subtitle">Comprehensive table of all learners with their progress and actions</p>
                <div class="table-info">
                    <span class="table-count">Showing <span id="showing-count"><?php echo count($learners_data['learners']); ?></span> of <span id="total-count"><?php echo esc_html($learners_data['total'] ?? '0'); ?></span> learners</span>
                    <div class="table-actions">
                        <button class="btn btn-sm btn-secondary" id="export-table">
                            <span class="btn-icon">📥</span>
                            Export
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="table-container">
                <div id="learners-loading" class="ler-loading">
                    <div class="ler-spinner"></div>
                    <p>Loading learners data...</p>
                </div>
                
                <div id="learners-empty" class="ler-empty-state" style="display: none;">
                    <div class="empty-icon">👥</div>
                    <h2>No learners found</h2>
                    <p>Try adjusting your search criteria</p>
                </div>
                
                <div id="learners-table" class="learners-table" style="display: none;">
                    <table class="ler-table">
                        <thead class="table-header">
                            <tr>
                                <th class="table-header-cell sortable" data-sort="first_name">
                                    First Name
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="last_name">
                                    Last Name
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="email">
                                    Email
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="courses_enrolled">
                                    Courses Enrolled
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="courses_not_started">
                                    Courses Not Started
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="courses_in_progress">
                                    Courses In Progress
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell sortable" data-sort="courses_completed">
                                    Courses Completed
                                    <span class="sort-icon">↕️</span>
                                </th>
                                <th class="table-header-cell">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-body" id="learners-table-body">
                            <?php if (!empty($learners_data['learners'])) : ?>
                                <?php foreach ($learners_data['learners'] as $learner) : 
                                    $name_parts = explode(' ', $learner['name'], 2);
                                    $first_name = $name_parts[0] ?? '';
                                    $last_name = $name_parts[1] ?? '';
                                ?>
                                    <tr data-learner-id="<?php echo esc_attr($learner['id']); ?>">
                                        <td><?php echo esc_html($first_name); ?></td>
                                        <td><?php echo esc_html($last_name); ?></td>
                                        <td><?php echo esc_html($learner['email']); ?></td>
                                        <td><?php echo esc_html($learner['enrolledCourses']); ?></td>
                                        <td><?php echo esc_html($learner['notStartedCourses'] ?? 0); ?></td>
                                        <td><?php echo esc_html($learner['inProgressCourses'] ?? 0); ?></td>
                                        <td><?php echo esc_html($learner['completedCourses']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-primary view-details" data-learner-id="<?php echo esc_attr($learner['id']); ?>">
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="8" class="text-center">No learners found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div id="learners-pagination" class="table-pagination" <?php echo empty($learners_data['learners']) ? 'style="display: none;"' : ''; ?>>
                <div class="pagination-info">
                    <span id="pagination-text">Showing 1 to <?php echo count($learners_data['learners']); ?> of <?php echo esc_html($learners_data['total'] ?? '0'); ?> results</span>
                </div>
                <div class="pagination-controls">
                    <button id="prev-page" class="btn btn-secondary btn-sm" <?php echo ($learners_data['current_page'] ?? 1) <= 1 ? 'disabled' : ''; ?>>Previous</button>
                    <span id="page-info" class="page-info">Page <?php echo esc_html($learners_data['current_page'] ?? 1); ?> of <?php echo esc_html($learners_data['pages'] ?? 1); ?></span>
                    <button id="next-page" class="btn btn-secondary btn-sm" <?php echo ($learners_data['current_page'] ?? 1) >= ($learners_data['pages'] ?? 1) ? 'disabled' : ''; ?>>Next</button>
                </div>
            </div>
        </div>

        <!-- Learner Profile View Modal -->
        <div id="learner-detail-modal" class="modal" style="display: none;">
            <div class="modal-overlay" id="modal-overlay"></div>
            <div class="modal-content large-modal learner-profile-modal">
                <div class="modal-header">
                    <h3>Learner Profile View</h3>
                    <button class="modal-close" id="close-learner-modal">×</button>
                </div>
                
                <div class="modal-body">
                    <div class="learner-profile-layout">
                        <!-- Profile Card -->
                        <div class="profile-card">
                            <div class="profile-image">
                                <img id="profile-img" src="" alt="Profile Image" style="display: none;">
                                <div id="profile-initials" class="profile-initials"></div>
                            </div>
                            <div class="profile-info">
                                <h4 id="profile-full-name">Full Name</h4>
                                <p id="profile-email">Email</p>
                            </div>
                        </div>

                        <!-- Overview Card -->
                        <div class="overview-card">
                            <h4>Overview</h4>
                            <div class="overview-metrics">
                                <div class="overview-metric">
                                    <div class="metric-label">Courses Enrolled</div>
                                    <div class="metric-value" id="overview-enrolled">0</div>
                                </div>
                                <div class="overview-metric">
                                    <div class="metric-label">Not Started</div>
                                    <div class="metric-value" id="overview-not-started">0</div>
                                </div>
                                <div class="overview-metric">
                                    <div class="metric-label">In Progress</div>
                                    <div class="metric-value" id="overview-in-progress">0</div>
                                </div>
                                <div class="overview-metric">
                                    <div class="metric-label">Completed</div>
                                    <div class="metric-value" id="overview-completed">0</div>
                                </div>
                            </div>
                        </div>

                        <!-- Course List -->
                        <div class="course-list-card">
                            <div class="course-list-header">
                                <h4>Course List</h4>
                                <div class="course-list-controls">
                                    <div class="search-container">
                                        <input type="text" id="course-search" placeholder="Search courses..." class="search-input">
                                        <span class="search-icon">🔍</span>
                                    </div>
                                    <div class="export-controls">
                                        <button class="btn btn-sm btn-secondary" id="export-excel">
                                            <span class="btn-icon">📊</span>
                                            Excel
                                        </button>
                                        <button class="btn btn-sm btn-secondary" id="export-csv">
                                            <span class="btn-icon">📄</span>
                                            CSV
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-list-table">
                                <table class="ler-table">
                                    <thead>
                                        <tr>
                                            <th class="sortable" data-sort="course">
                                                Course
                                                <span class="sort-icon">↕️</span>
                                            </th>
                                            <th class="sortable" data-sort="percent_complete">
                                                % Complete
                                                <span class="sort-icon">↕️</span>
                                            </th>
                                            <th class="sortable" data-sort="completion_date">
                                                Completion Date
                                                <span class="sort-icon">↕️</span>
                                            </th>
                                            <th class="sortable" data-sort="avg_quiz_score">
                                                Avg Quiz Score
                                                <span class="sort-icon">↕️</span>
                                            </th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody id="course-list-body">
                                        <!-- Course data will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination for course list -->
                            <div id="course-list-pagination" class="table-pagination">
                                <div class="pagination-info">
                                    <span id="course-pagination-text">Showing 1 to 10 of 0 courses</span>
                                </div>
                                <div class="pagination-controls">
                                    <button id="course-prev-page" class="btn btn-secondary btn-sm" disabled>Previous</button>
                                    <span id="course-page-info" class="page-info">Page 1 of 1</span>
                                    <button id="course-next-page" class="btn btn-secondary btn-sm" disabled>Next</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button class="btn btn-secondary" id="modal-close-btn">Close</button>
                    <button class="btn btn-primary" id="save-learner-changes">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?php echo plugin_dir_url(__FILE__) . '../assets/css/enhanced-learners.css'; ?>">

<script>
// Pass PHP data to JavaScript
window.LER_LEARNERS_DATA = {
    overviewMetrics: <?php echo json_encode($overview_metrics); ?>,
    engagementData: <?php echo json_encode($engagement_data); ?>,
    learnersData: <?php echo json_encode($learners_data); ?>,
    courses: <?php echo json_encode($courses); ?>,
    ajaxUrl: '<?php echo admin_url('admin-ajax.php'); ?>',
    nonce: '<?php echo wp_create_nonce('ler_nonce'); ?>',
    apiUrl: '<?php echo rest_url('ler/v1/'); ?>'
};
</script>

<script src="<?php echo plugin_dir_url(__FILE__) . '../assets/js/enhanced-learners.js'; ?>"></script>