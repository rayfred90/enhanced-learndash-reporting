<?php

/**
 * REST API endpoints for LER plugin - Main Controller
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/api
 */
class LER_API {

    /**
     * API namespace
     */
    const NAMESPACE = 'ler/v1';

    /**
     * Analytics instances
     *
     * @since    1.0.0
     * @access   private
     * @var      array    $analytics    Analytics class instances
     */
    private $analytics;

    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     */
    public function __construct() {
        $this->load_analytics_classes();
    }

    /**
     * Load analytics classes
     *
     * @since    1.0.0
     */
    private function load_analytics_classes() {
        // Only load classes that exist to prevent fatal errors
        $required_files = array(
            'query/class-ler-db-map-field.php',
            'query/class-ler-db-map.php', 
            'query/class-ler-query-builder.php',
            'query/class-ler-learner.php',
            'query/class-ler-learner-query.php',
            'analytics/class-ler-dashboard-analytics.php',
            'analytics/class-ler-learner-analytics.php',
            'analytics/class-ler-course-analytics.php',
            'analytics/class-ler-user-analytics.php',
            'analytics/class-ler-retention-analytics.php',
            'analytics/class-ler-business-intelligence-analytics.php'
        );

        foreach ($required_files as $file) {
            $file_path = plugin_dir_path(dirname(__FILE__)) . $file;
            if (file_exists($file_path)) {
                require_once $file_path;
            } else {
                error_log("LER API: Missing required file: " . $file_path);
            }
        }
    }

    /**
     * Load endpoint classes
     *
     * @since    1.0.0
     */
    private function load_endpoint_classes() {
        // Load endpoint classes - only load files that exist
        $endpoint_files = array(
            'endpoints/class-ler-dashboard-api.php',
            'endpoints/class-ler-learners-api.php',
            'endpoints/class-ler-gamification-api.php',
            'endpoints/class-ler-courses-api.php'
        );

        foreach ($endpoint_files as $file) {
            $file_path = plugin_dir_path(__FILE__) . $file;
            if (file_exists($file_path)) {
                require_once $file_path;
            } else {
                error_log("LER API: Missing endpoint file: " . $file_path);
            }
        }
    }

    /**
     * Register all REST API routes
     *
     * @since    1.0.0
     */
    public function register_routes() {
        // Load endpoint classes first
        $this->load_endpoint_classes();

        // Register routes from endpoint classes (only if classes exist)
        if (class_exists('LER_Dashboard_API')) {
            LER_Dashboard_API::register_routes();
        }
        if (class_exists('LER_Learners_API')) {
            LER_Learners_API::register_routes();
        }
        if (class_exists('LER_Gamification_API')) {
            LER_Gamification_API::register_routes();
        }
        if (class_exists('LER_Courses_API')) {
            LER_Courses_API::register_routes();
        }

        // Register remaining routes directly here
        $this->register_user_routes();
        $this->register_retention_routes();
        $this->register_assessment_routes();
        $this->register_community_routes();
        $this->register_engagement_routes();
        $this->register_business_routes();
    }

    /**
     * Register user analytics routes
     */
    private function register_user_routes() {
        register_rest_route(self::NAMESPACE, '/user/overview', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_user_overview'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/user/active-metrics', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_active_users_metrics'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/user/login-activity', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_login_activity_trends'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        register_rest_route(self::NAMESPACE, '/user/engagement', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_user_engagement_metrics'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/user/top-active', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_top_active_users'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/user/retention', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_user_retention_metrics'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));
    }

    /**
     * Register retention analytics routes
     */
    private function register_retention_routes() {
        register_rest_route(self::NAMESPACE, '/retention/overview', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_overview'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/rates', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_rates'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/cohorts', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_cohorts'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/streaks', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_streaks'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/courses', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_courses'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/at-risk', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_at_risk'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/churn-prediction', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_churn_prediction'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/retention/trends', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_retention_trends'),
            'permission_callback' => array($this, 'check_permissions'),
        ));
    }

    /**
     * Register assessment analytics routes
     */
    private function register_assessment_routes() {
        register_rest_route(self::NAMESPACE, '/assessments', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_assessments_data'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/assessments-analytics-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_assessments_analytics_realtime'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/performance-overview', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_performance_overview'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        register_rest_route(self::NAMESPACE, '/learners-by-country', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_learners_by_country'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));
    }

    /**
     * Register community analytics routes
     */
    private function register_community_routes() {
        register_rest_route(self::NAMESPACE, '/community-analytics-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_community_analytics_realtime'),
            'permission_callback' => array($this, 'check_permissions'),
        ));

        register_rest_route(self::NAMESPACE, '/community-filters', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_community_filters'),
            'permission_callback' => array($this, 'check_permissions'),
        ));
    }

    /**
     * Register engagement analytics routes
     */
    private function register_engagement_routes() {
        register_rest_route(self::NAMESPACE, '/engagement-analytics-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_engagement_analytics_realtime'),
            'permission_callback' => array($this, 'check_permissions'),
        ));
    }

    /**
     * Register business intelligence routes
     */
    private function register_business_routes() {
        register_rest_route(self::NAMESPACE, '/business-analytics-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_business_analytics_realtime'),
            'permission_callback' => array($this, 'check_permissions'),
        ));
    }

    /**
     * Check permissions for API access
     *
     * @since    1.0.0
     * @param    WP_REST_Request $request
     * @return   bool
     */
    public function check_permissions($request) {
        return current_user_can('manage_options') || current_user_can('view_ler_reports');
    }

    /**
     * Get collection parameters for pagination and filtering
     *
     * @since    1.0.0
     * @return   array
     */
    private function get_collection_params() {
        return array(
            'page' => array(
                'default' => 1,
                'sanitize_callback' => 'absint',
            ),
            'per_page' => array(
                'default' => 20,
                'sanitize_callback' => 'absint',
            ),
            'search' => array(
                'sanitize_callback' => 'sanitize_text_field',
            ),
            'filter' => array(
                'default' => 'all',
                'sanitize_callback' => 'sanitize_text_field',
            ),
            'sort_by' => array(
                'default' => 'name',
                'sanitize_callback' => 'sanitize_text_field',
            ),
            'sort_order' => array(
                'default' => 'asc',
                'sanitize_callback' => 'sanitize_text_field',
            ),
        );
    }

    // Simplified method implementations (delegating to analytics classes)

    public function get_user_overview($request) {
        try {
            $analytics_file = plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-user-analytics.php';
            if (file_exists($analytics_file) && !class_exists('LER_User_Analytics')) {
                require_once $analytics_file;
            }
            
            if (class_exists('LER_User_Analytics')) {
                $analytics = new LER_User_Analytics();
                $data = $analytics->get_user_overview();
            } else {
                // Fallback data
                $data = array(
                    'total_users' => 0,
                    'active_users' => 0,
                    'new_users' => 0
                );
            }
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data
            ), 200);
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving user overview: ' . $e->getMessage()
            ), 500);
        }
    }

    public function get_active_users_metrics($request) {
        try {
            $analytics_file = plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-user-analytics.php';
            if (file_exists($analytics_file) && !class_exists('LER_User_Analytics')) {
                require_once $analytics_file;
            }
            
            if (class_exists('LER_User_Analytics')) {
                $analytics = new LER_User_Analytics();
                $data = $analytics->get_active_users_metrics();
            } else {
                // Fallback data
                $data = array(
                    'daily_active' => 0,
                    'weekly_active' => 0,
                    'monthly_active' => 0
                );
            }
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data
            ), 200);
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving active users metrics: ' . $e->getMessage()
            ), 500);
        }
    }

    // Add more simplified method implementations as needed...
    // For now, we'll add placeholder methods that return success responses

    public function get_login_activity_trends($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_user_engagement_metrics($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_top_active_users($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_user_retention_metrics($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_overview($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_rates($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_cohorts($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_streaks($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_courses($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_at_risk($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_churn_prediction($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_retention_trends($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_assessments_data($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_assessments_analytics_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_performance_overview($request) {
        $period = $request->get_param('period') ?: '30d';
        
        if (!class_exists('LER_Dashboard_Analytics_Helper')) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => 'Dashboard analytics helper not available'
            ), 500);
        }

        try {
            $performance_data = LER_Dashboard_Analytics_Helper::get_performance_overview($period);
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $performance_data
            ), 200);
            
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => 'Failed to fetch performance data: ' . $e->getMessage()
            ), 500);
        }
    }

    public function get_learners_by_country($request) {
        $period = $request->get_param('period') ?: '30d';
        
        if (!class_exists('LER_Dashboard_Analytics_Helper')) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => 'Dashboard analytics helper not available'
            ), 500);
        }

        try {
            $country_data = LER_Dashboard_Analytics_Helper::get_learners_by_country($period);
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $country_data
            ), 200);
            
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'success' => false,
                'message' => 'Failed to fetch country data: ' . $e->getMessage()
            ), 500);
        }
    }

    public function get_community_analytics_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_community_filters($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_engagement_analytics_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_business_analytics_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }
}
