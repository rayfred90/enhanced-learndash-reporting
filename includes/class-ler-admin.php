<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://yoursite.com
 * @since      1.0.0
 *
 * @package    LER
 * @subpackage LER/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    LER
 * @subpackage LER/admin
 * @author     Your Name <email@example.com>
 */
class LER_Admin {

    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private $plugin_name;

    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param    string    $plugin_name       The name of this plugin.
     * @param    string    $version    The version of this plugin.
     */
    public function __construct($plugin_name, $version) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    /**
     * Register the stylesheets for the admin area - Component-based architecture
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        // Only load on our plugin pages
        if (!$this->is_ler_page()) {
            return;
        }

        // Get current page to determine which components to load
        $current_page = $this->get_current_page();
        
        // Core CSS (always loaded)
        $this->enqueue_core_styles();
        
        // Load page-specific components
        $this->enqueue_page_styles($current_page);
        
        // Load theme styles
        $this->enqueue_theme_styles();
    }

    /**
     * Enqueue core CSS files (always loaded)
     */
    private function enqueue_core_styles() {
        $core_files = [
            'variables' => 'core/variables.css',
            'base' => 'core/base.css',
            'layout' => 'core/layout.css',
            'header' => 'components/header.css',
            'buttons' => 'components/buttons.css',
            'forms' => 'components/forms.css',
            'utilities' => 'components/utilities.css'
        ];

        foreach ($core_files as $handle => $file) {
            $file_path = LER_PLUGIN_DIR . 'assets/css/' . $file;
            if (file_exists($file_path)) {
                wp_enqueue_style(
                    'ler-' . $handle,
                    LER_PLUGIN_URL . 'assets/css/' . $file,
                    [],
                    $this->version
                );
            }
        }
    }

    /**
     * Enqueue page-specific CSS components
     */
    private function enqueue_page_styles($page) {
        // Components needed by page
        $page_components = [
            'dashboard' => ['cards', 'tables', 'completion-charts', 'donut-charts', 'performance-charts', 'activity-charts', 'line-charts', 'world-map'],
            'learners' => ['cards', 'tables', 'completion-charts'],
            'courses' => ['cards', 'tables', 'completion-charts'],
            'assessments' => ['cards', 'tables', 'completion-charts'],
            'gamification' => ['cards', 'tables'],
            'business' => ['cards', 'completion-charts'],
            'community' => ['cards', 'tables'],
            'engagement' => ['cards', 'completion-charts'],
            'settings' => ['cards']
        ];

        // Load required components for this page
        $components = $page_components[$page] ?? ['cards'];
        
        foreach ($components as $component) {
            $file_path = LER_PLUGIN_DIR . 'assets/css/components/' . $component . '.css';
            if (file_exists($file_path)) {
                wp_enqueue_style(
                    'ler-' . $component,
                    LER_PLUGIN_URL . 'assets/css/components/' . $component . '.css',
                    ['ler-layout'],
                    $this->version
                );
            }
        }

        // Load page-specific feature CSS
        $feature_file = LER_PLUGIN_DIR . 'assets/css/features/' . $page . '.css';
        if (file_exists($feature_file)) {
            wp_enqueue_style(
                'ler-' . $page,
                LER_PLUGIN_URL . 'assets/css/features/' . $page . '.css',
                ['ler-layout'],
                $this->version
            );
        }
    }

    /**
     * Enqueue theme styles (responsive, dark mode)
     */
    private function enqueue_theme_styles() {
        // Always load responsive styles
        wp_enqueue_style(
            'ler-responsive',
            LER_PLUGIN_URL . 'assets/css/themes/responsive.css',
            ['ler-layout'],
            $this->version
        );

        // Load dark mode if enabled (you can add user preference logic here)
        $dark_mode_enabled = get_option('ler_dark_mode', false);
        if ($dark_mode_enabled) {
            wp_enqueue_style(
                'ler-dark-mode',
                LER_PLUGIN_URL . 'assets/css/themes/dark-mode.css',
                ['ler-responsive'],
                $this->version
            );
        }
    }

    /**
     * Register the JavaScript for the admin area - FluentSMTP style
     *
     * @since    1.0.0
     */
    public function enqueue_scripts() {
        // Only load on our plugin pages
        if (!$this->is_ler_page()) {
            return;
        }

        // Load Vue.js from CDN
        wp_enqueue_script('vue-cdn', 'https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.min.js', array(), '3.3.4', false);

        // Load Chart.js from CDN
        wp_enqueue_script('chartjs-cdn', 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js', array(), '4.4.0', false);

        // Load lodash from CDN
        wp_enqueue_script('lodash-cdn', 'https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js', array(), '4.17.21', false);

        // Load world map functionality first (before other scripts)
        wp_enqueue_script(
            'ler-world-map',
            LER_PLUGIN_URL . 'assets/js/world-map.js',
            array('jquery'),
            $this->version,
            false // Load in header to ensure it's available early
        );

        // Localize the world map script with plugin URL
        wp_localize_script('ler-world-map', 'lerWorldMapAdmin', array(
            'pluginUrl' => LER_PLUGIN_URL,
            'svgPath' => LER_PLUGIN_URL . 'assets/svg/world.svg'
        ));

        // Load our Vue.js app
        wp_enqueue_script(
            'ler-vue',
            LER_PLUGIN_URL . 'assets/js/ler-app.js',
            array('jquery', 'vue-cdn', 'chartjs-cdn', 'lodash-cdn', 'ler-world-map'),
            $this->version,
            true // Load in footer
        );

        // Load gamification specific functionality
        wp_enqueue_script(
            'ler-gamification',
            LER_PLUGIN_URL . 'assets/js/gamification.js',
            array('jquery', 'chartjs-cdn', 'ler-vue'),
            $this->version,
            true // Load in footer
        );

        // Load our CSS
        $this->enqueue_styles();

        // Pass WordPress data to JavaScript (FluentSMTP pattern)
        wp_localize_script('ler-vue', 'lerAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'restUrl' => rest_url('ler/v1/'),
            'nonce' => wp_create_nonce('wp_rest'),
            'pluginUrl' => LER_PLUGIN_URL,
            'currentUser' => wp_get_current_user()->ID,
            'capabilities' => array(
                'viewReports' => current_user_can('manage_options'),
                'exportData' => current_user_can('manage_options')
            ),
            'currentPage' => $this->get_current_page()
        ));
    }

    /**
     * Add admin menu pages - Updated per PRD specifications
     *
     * @since    1.0.0
     */
    public function add_admin_menu() {
        // Main menu page
        add_menu_page(
            'LearnDash Enhanced Reporting',
            'LER Analytics',
            'manage_options',
            'ler-dashboard',
            array($this, 'display_dashboard_page'),
            'dashicons-chart-area',
            30
        );

        // Dashboard submenu
        add_submenu_page(
            'ler-dashboard',
            'Dashboard',
            '📊 Dashboard',
            'manage_options',
            'ler-dashboard',
            array($this, 'display_dashboard_page')
        );

        // Learners submenu
        add_submenu_page(
            'ler-dashboard',
            'Learners',
            '👤 Learners',
            'manage_options',
            'ler-learners',
            array($this, 'display_learners_page')
        );

        // Courses submenu
        add_submenu_page(
            'ler-dashboard',
            'Courses',
            '📚 Courses',
            'manage_options',
            'ler-courses',
            array($this, 'display_courses_page')
        );

        // Assessments submenu
        add_submenu_page(
            'ler-dashboard',
            'Assessments',
            '📝 Assessments',
            'manage_options',
            'ler-assessments',
            array($this, 'display_assessments_page')
        );

        // Engagement submenu
        add_submenu_page(
            'ler-dashboard',
            'Engagement',
            '⚡ Engagement',
            'manage_options',
            'ler-engagement',
            array($this, 'display_engagement_page')
        );

        // Community submenu
        add_submenu_page(
            'ler-dashboard',
            'Community',
            '🧑‍🤝‍🧑 Community',
            'manage_options',
            'ler-community',
            array($this, 'display_community_page')
        );

        // Gamification submenu
        add_submenu_page(
            'ler-dashboard',
            'Gamification',
            '🎮 Gamification',
            'manage_options',
            'ler-gamification',
            array($this, 'display_gamification_page')
        );

        // External Content submenu
        add_submenu_page(
            'ler-dashboard',
            'External Content',
            '🌐 External Content',
            'manage_options',
            'ler-external-content',
            array($this, 'display_external_content_page')
        );

        // Business Intelligence submenu
        add_submenu_page(
            'ler-dashboard',
            'Business Intelligence',
            '📈 Business Intelligence',
            'manage_options',
            'ler-business',
            array($this, 'display_business_page')
        );

        // Settings submenu
        add_submenu_page(
            'ler-dashboard',
            'Settings',
            '⚙️ Settings',
            'manage_options',
            'ler-settings',
            array($this, 'display_settings_page')
        );
    }

    /**
     * Display dashboard page
     *
     * @since    1.0.0
     */
    public function display_dashboard_page() {
        $this->render_admin_template('dashboard');
    }

    /**
     * Display learners page
     *
     * @since    1.0.0
     */
    public function display_learners_page() {
        $this->render_admin_template('learners');
    }

    /**
     * Display courses page
     *
     * @since    1.0.0
     */
    public function display_courses_page() {
        $this->render_admin_template('courses');
    }

    /**
     * Display assessments page
     *
     * @since    1.0.0
     */
    public function display_assessments_page() {
        $this->render_admin_template('assessments');
    }

    /**
     * Display engagement page
     *
     * @since    1.0.0
     */
    public function display_engagement_page() {
        $this->render_admin_template('engagement');
    }

    /**
     * Display community page
     *
     * @since    1.0.0
     */
    public function display_community_page() {
        $this->render_admin_template('community');
    }

    /**
     * Display gamification page
     *
     * @since    1.0.0
     */
    public function display_gamification_page() {
        $this->render_admin_template('gamification');
    }

    /**
     * Display external content page
     *
     * @since    1.0.0
     */
    public function display_external_content_page() {
        $this->render_admin_template('external-content');
    }

    /**
     * Display business intelligence page
     *
     * @since    1.0.0
     */
    public function display_business_page() {
        $this->render_admin_template('business');
    }

    /**
     * Display settings page
     *
     * @since    1.0.0
     */
    public function display_settings_page() {
        $this->render_admin_template('settings');
    }

    /**
     * Render admin template - FluentSMTP style
     *
     * @since    1.0.0
     * @param    string $template Template name
     */
    private function render_admin_template($template) {
        // Load the specific PHP template for each page
        $template_file = LER_PLUGIN_DIR . 'views/' . $template . '.php';
        
        if (file_exists($template_file)) {
            // Include the specific PHP template
            include $template_file;
        } else {
            // Fallback if template doesn't exist
            echo '<div class="wrap">';
            echo '<h1>LearnDash Enhanced Reporting - ' . ucfirst($template) . '</h1>';
            echo '<div id="ler-app">Loading...</div>';
            echo '</div>';
        }
    }

    /**
     * Check if current page is a LER page
     *
     * @since    1.0.0
     * @return   bool
     */
    private function is_ler_page() {
        $screen = get_current_screen();
        return $screen && strpos($screen->id, 'ler-') !== false;
    }

    /**
     * Get current page slug
     *
     * @since    1.0.0
     * @return   string
     */
    private function get_current_page() {
        if (isset($_GET['page'])) {
            return str_replace('ler-', '', sanitize_text_field($_GET['page']));
        }
        return 'dashboard';
    }

    /**
     * Add admin body class for styling
     *
     * @since    1.0.0
     * @param    string $classes Current body classes
     * @return   string Modified body classes
     */
    public function add_admin_body_class($classes) {
        if ($this->is_ler_page()) {
            $classes .= ' ler-admin-page';
        }
        return $classes;
    }

    /**
     * Handle AJAX request for enrollment trends
     *
     * @since    1.0.0
     */
    public function ajax_get_enrollment_trends() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_die(__('Security check failed'));
        }

        // Check user permissions
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.'));
        }

        try {
            $period = sanitize_text_field($_POST['period'] ?? '30d');
            $start_date = sanitize_text_field($_POST['start_date'] ?? '');
            $end_date = sanitize_text_field($_POST['end_date'] ?? '');

            // Load analytics class
            require_once LER_PLUGIN_DIR . 'includes/analytics/class-ler-dashboard-analytics.php';
            $dashboard_analytics = new LER_Dashboard_Analytics();

            // Get enrollment trends
            if ($period === 'custom' && $start_date && $end_date) {
                $enrollment_trends = $dashboard_analytics->get_enrollment_trends_custom($start_date, $end_date);
            } else {
                $enrollment_trends = $dashboard_analytics->get_enrollment_trends($period);
            }

            wp_send_json_success($enrollment_trends);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Enrollment Trends: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch enrollment trends: ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for completion rates pagination
     *
     * @since    1.0.0
     */
    public function ajax_get_completion_rates() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_die(__('Security check failed'));
        }

        // Check user permissions
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.'));
        }

        try {
            $page = intval($_POST['page'] ?? 1);
            $per_page = intval($_POST['per_page'] ?? 10);
            $offset = ($page - 1) * $per_page;

            // Load analytics class
            require_once LER_PLUGIN_DIR . 'includes/analytics/class-ler-dashboard-analytics.php';
            $dashboard_analytics = new LER_Dashboard_Analytics();

            // Get completion rates with pagination
            $completion_data = $dashboard_analytics->get_completion_rates_by_course($per_page, $offset);
            
            // Ensure the current_page matches what was requested
            if (isset($completion_data['current_page'])) {
                $completion_data['current_page'] = $page;
            }
            
            // Debug logging
            error_log('LER AJAX - Requested page: ' . $page . ', Per page: ' . $per_page . ', Offset: ' . $offset);
            error_log('LER AJAX - Response data: ' . print_r($completion_data, true));

            wp_send_json_success($completion_data);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Completion Rates: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch completion rates: ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for performance metrics
     *
     * @since    1.0.0
     */
    public function ajax_get_performance_metrics() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_send_json_error('Invalid nonce');
            return;
        }

        try {
            $period = sanitize_text_field($_POST['period'] ?? '30d');
            $start_date = sanitize_text_field($_POST['start_date'] ?? null);
            $end_date = sanitize_text_field($_POST['end_date'] ?? null);

            error_log('LER AJAX - Performance Metrics Request:');
            error_log('Period: ' . $period);
            error_log('Start Date: ' . $start_date);
            error_log('End Date: ' . $end_date);

            // Get dashboard analytics instance
            $dashboard_analytics = new LER_Dashboard_Analytics();
            
            // Get performance metrics with period and date range
            $performance_metrics = $dashboard_analytics->get_performance_metrics($period, $start_date, $end_date);

            error_log('LER AJAX - Performance Metrics Response: ' . print_r($performance_metrics, true));

            wp_send_json_success($performance_metrics);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Performance Metrics: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch performance metrics: ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for fetching recent activities
     */
    public function ajax_get_recent_activities() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_send_json_error('Invalid nonce');
            return;
        }

        try {
            $period = sanitize_text_field($_POST['period'] ?? '30d');
            $start_date = sanitize_text_field($_POST['start_date'] ?? null);
            $end_date = sanitize_text_field($_POST['end_date'] ?? null);
            $search = sanitize_text_field($_POST['search'] ?? '');
            $limit = intval($_POST['limit'] ?? 10);
            $offset = intval($_POST['offset'] ?? 0);

            error_log('LER AJAX - Recent Activities Request:');
            error_log('Period: ' . $period);
            error_log('Start Date: ' . $start_date);
            error_log('End Date: ' . $end_date);
            error_log('Search: ' . $search);
            error_log('Limit: ' . $limit);
            error_log('Offset: ' . $offset);

            // Get dashboard analytics instance
            $dashboard_analytics = new LER_Dashboard_Analytics();
            
            // Get recent activities with period filter and date range
            if ($period === 'custom' && $start_date && $end_date) {
                $recent_activities = $dashboard_analytics->get_activity_feed_custom_range($limit, $start_date, $end_date, $search, $offset);
            } else {
                $recent_activities = $dashboard_analytics->get_activity_feed_filtered($limit, $period, $search, $offset);
            }

            error_log('LER AJAX - Recent Activities Response: ' . count($recent_activities) . ' activities found');

            wp_send_json_success($recent_activities);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Recent Activities: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch recent activities: ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for fetching weekly active learners
     */
    public function ajax_get_weekly_active_learners() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_send_json_error('Invalid nonce');
            return;
        }

        try {
            $period = sanitize_text_field($_POST['period'] ?? '30d');
            $start_date = isset($_POST['start_date']) ? sanitize_text_field($_POST['start_date']) : null;
            $end_date = isset($_POST['end_date']) ? sanitize_text_field($_POST['end_date']) : null;

            error_log('LER AJAX - Weekly Active Learners Request:');
            error_log('Period: ' . $period);
            if ($start_date && $end_date) {
                error_log('Custom Date Range: ' . $start_date . ' to ' . $end_date);
            }

            // Get dashboard analytics instance
            $dashboard_analytics = new LER_Dashboard_Analytics();
            
            // Get weekly active learners data with period filtering
            $result = $dashboard_analytics->get_weekly_active_learners_with_period($period, $start_date, $end_date);

            error_log('LER AJAX - Weekly Active Learners Response: ' . count($result['chart_data']) . ' weeks, Stats: ' . print_r($result['stats'], true));

            wp_send_json_success($result);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Weekly Active Learners: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch weekly active learners: ' . $e->getMessage());
        }
    }

    /**
     * AJAX handler for loading learners page
     *
     * @since    1.0.0
     */
    public function handle_load_learners_page() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'ler_ajax_nonce')) {
            wp_send_json_error('Invalid nonce');
            return;
        }

        // Check user permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Insufficient permissions');
            return;
        }

        try {
            $page = intval($_POST['page']);
            $learners_per_page = 10;
            $offset = ($page - 1) * $learners_per_page;

            global $wpdb;

            // Get total learners count
            $total_learners_count = $wpdb->get_var("
                SELECT COUNT(DISTINCT u.ID) 
                FROM {$wpdb->users} u 
                INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id 
                WHERE um.meta_key = 'wp_capabilities' 
                AND um.meta_value LIKE '%subscriber%'
            ");

            // Get learners data
            $learners_data = $wpdb->get_results($wpdb->prepare("
                SELECT 
                    u.ID,
                    u.user_login,
                    u.user_email,
                    u.display_name,
                    first_name.meta_value as first_name,
                    last_name.meta_value as last_name,
                    
                    -- Get total enrolled courses from LearnDash activity table
                    COALESCE(
                        (SELECT COUNT(DISTINCT course_id)
                         FROM {$wpdb->prefix}learndash_user_activity lua_total
                         WHERE lua_total.user_id = u.ID 
                         AND lua_total.activity_type = 'course'
                         AND lua_total.course_id > 0
                        ), 0
                    ) as courses_enrolled,
                    
                    -- Get completed courses from LearnDash activity table
                    COALESCE(
                        (SELECT COUNT(DISTINCT course_id)
                         FROM {$wpdb->prefix}learndash_user_activity lua_completed
                         WHERE lua_completed.user_id = u.ID 
                         AND lua_completed.activity_type = 'course'
                         AND lua_completed.activity_completed IS NOT NULL
                         AND lua_completed.activity_completed > 0
                        ), 0
                    ) as completed,
                    
                    -- Get in-progress courses (started but not completed)
                    COALESCE(
                        (SELECT COUNT(DISTINCT course_id)
                         FROM {$wpdb->prefix}learndash_user_activity lua_progress
                         WHERE lua_progress.user_id = u.ID 
                         AND lua_progress.activity_type = 'course'
                         AND lua_progress.activity_started IS NOT NULL
                         AND lua_progress.activity_started > 0
                         AND (lua_progress.activity_completed IS NULL OR lua_progress.activity_completed = 0)
                        ), 0
                    ) as in_progress
                    
                FROM {$wpdb->users} u
                INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
                LEFT JOIN {$wpdb->usermeta} first_name ON u.ID = first_name.user_id AND first_name.meta_key = 'first_name'
                LEFT JOIN {$wpdb->usermeta} last_name ON u.ID = last_name.user_id AND last_name.meta_key = 'last_name'
                WHERE um.meta_key = 'wp_capabilities' 
                AND um.meta_value LIKE '%%subscriber%%'
                ORDER BY u.ID DESC
                LIMIT %d OFFSET %d
            ", $learners_per_page, $offset));

            // Calculate not_started courses for each learner
            if ($learners_data) {
                foreach ($learners_data as $learner) {
                    $enrolled = intval($learner->courses_enrolled);
                    $completed = intval($learner->completed);
                    $in_progress = intval($learner->in_progress);
                    
                    // Not started = Total enrolled - (Completed + In Progress)
                    $learner->not_started = max(0, $enrolled - $completed - $in_progress);
                }
            }

            $total_pages = ceil($total_learners_count / $learners_per_page);

            // Generate table HTML
            ob_start();
            if (!empty($learners_data)):
                foreach ($learners_data as $learner):
            ?>
                    <tr>
                        <td class="ler-table-id"><?php echo esc_html($learner->ID); ?></td>
                        <td class="ler-table-user">
                            <div class="ler-user-info">
                                <div class="ler-user-avatar">
                                    <?php 
                                    $avatar_url = get_avatar_url($learner->ID, 32);
                                    if ($avatar_url): 
                                    ?>
                                        <img src="<?php echo esc_url($avatar_url); ?>" alt="<?php echo esc_attr($learner->user_login); ?>" />
                                    <?php else: ?>
                                        <span><?php echo esc_html(strtoupper(substr($learner->user_login, 0, 1))); ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="ler-username"><?php echo esc_html($learner->user_login); ?></span>
                            </div>
                        </td>
                        <td><?php echo esc_html($learner->first_name ?: '-'); ?></td>
                        <td><?php echo esc_html($learner->last_name ?: '-'); ?></td>
                        <td class="ler-table-email"><?php echo esc_html($learner->user_email); ?></td>
                        <td class="ler-table-number">
                            <span class="ler-badge ler-badge-info"><?php echo esc_html($learner->courses_enrolled); ?></span>
                        </td>
                        <td class="ler-table-number">
                            <span class="ler-badge ler-badge-warning"><?php echo esc_html($learner->not_started); ?></span>
                        </td>
                        <td class="ler-table-number">
                            <span class="ler-badge ler-badge-primary"><?php echo esc_html($learner->in_progress); ?></span>
                        </td>
                        <td class="ler-table-number">
                            <span class="ler-badge ler-badge-success"><?php echo esc_html($learner->completed); ?></span>
                        </td>
                        <td class="ler-table-actions">
                            <button class="ler-btn ler-btn-sm ler-btn-outline" onclick="openLearnerDetailsModal(<?php echo esc_js($learner->ID); ?>)">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                        </td>
                    </tr>
            <?php
                endforeach;
            else:
            ?>
                <tr class="ler-table-empty">
                    <td colspan="10">
                        <div class="ler-empty-state">
                            <i class="fas fa-users"></i>
                            <p>No learners found</p>
                            <span>Try adjusting your search criteria</span>
                        </div>
                    </td>
                </tr>
            <?php
            endif;
            $table_html = ob_get_clean();

            // Generate pagination info HTML
            ob_start();
            ?>
            <span>Showing <?php echo (($page - 1) * $learners_per_page) + 1; ?> to <?php echo min($page * $learners_per_page, $total_learners_count); ?> of <?php echo $total_learners_count; ?> learners</span>
            <?php
            $pagination_info_html = ob_get_clean();

            // Generate pagination controls HTML
            ob_start();
            if ($page > 1):
            ?>
                <button class="ler-pagination-btn ler-pagination-prev" onclick="loadLearnersPage(<?php echo $page - 1; ?>)">
                    <i class="fas fa-chevron-left"></i> Previous
                </button>
            <?php
            endif;

            // Show page numbers
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++):
            ?>
                <button class="ler-pagination-btn <?php echo $i == $page ? 'ler-pagination-active' : ''; ?>" onclick="loadLearnersPage(<?php echo $i; ?>)">
                    <?php echo $i; ?>
                </button>
            <?php
            endfor;

            if ($page < $total_pages):
            ?>
                <button class="ler-pagination-btn ler-pagination-next" onclick="loadLearnersPage(<?php echo $page + 1; ?>)">
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            <?php
            endif;
            $pagination_controls_html = ob_get_clean();

            // Prepare response data
            $response_data = array(
                'html' => $table_html,
                'pagination_info' => $pagination_info_html,
                'pagination_controls' => $pagination_controls_html,
                'table_data' => array(
                    'learners' => $learners_data,
                    'totalCount' => $total_learners_count,
                    'currentPage' => $page,
                    'totalPages' => $total_pages,
                    'perPage' => $learners_per_page
                )
            );

            wp_send_json_success($response_data);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Load Learners Page: ' . $e->getMessage());
            wp_send_json_error('Failed to load learners page: ' . $e->getMessage());
        }
    }
}
