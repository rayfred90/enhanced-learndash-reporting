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
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles() {
        // Only load on our plugin pages
        if (!$this->is_ler_page()) {
            return;
        }

        // Load our TailAdmin CSS file (FluentSMTP-style)
        $css_file = LER_PLUGIN_DIR . 'assets/css/ler-styles.css';

        // Load our production CSS file (always exists)
        if (file_exists($css_file) && $this->is_ler_page()) {
            wp_enqueue_style(
                $this->plugin_name,
                LER_PLUGIN_URL . 'assets/css/ler-styles.css',
                array(),
                $this->version,
                'all'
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

        // Load our Vue.js app
        wp_enqueue_script(
            'ler-vue',
            LER_PLUGIN_URL . 'assets/js/ler-app.js',
            array('jquery', 'vue-cdn', 'chartjs-cdn', 'lodash-cdn'),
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
            $search = sanitize_text_field($_POST['search'] ?? '');
            $limit = intval($_POST['limit'] ?? 10);

            error_log('LER AJAX - Recent Activities Request:');
            error_log('Period: ' . $period);
            error_log('Search: ' . $search);
            error_log('Limit: ' . $limit);

            // Get dashboard analytics instance
            $dashboard_analytics = new LER_Dashboard_Analytics();
            
            // Get recent activities with period filter
            $recent_activities = $dashboard_analytics->get_activity_feed_filtered($limit, $period, $search);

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
            $period = sanitize_text_field($_POST['period'] ?? '24w');

            error_log('LER AJAX - Weekly Active Learners Request:');
            error_log('Period: ' . $period);

            // Get dashboard analytics instance
            $dashboard_analytics = new LER_Dashboard_Analytics();
            
            // Get weekly active learners data
            $weekly_data = $dashboard_analytics->get_weekly_active_learners($period);

            error_log('LER AJAX - Weekly Active Learners Response: ' . count($weekly_data['weekly_data']) . ' weeks');

            wp_send_json_success($weekly_data);

        } catch (Exception $e) {
            error_log('LER AJAX Error - Weekly Active Learners: ' . $e->getMessage());
            wp_send_json_error('Failed to fetch weekly active learners: ' . $e->getMessage());
        }
    }
}
