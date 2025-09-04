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
        $this->load_endpoint_classes();
    }

    /**
     * Load analytics classes
     *
     * @since    1.0.0
     */
    private function load_analytics_classes() {
        // Load query system classes
        require_once plugin_dir_path(dirname(__FILE__)) . 'query/class-ler-db-map-field.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'query/class-ler-db-map.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'query/class-ler-query-builder.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'query/class-ler-learner.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'query/class-ler-learner-query.php';

        // Load analytics classes
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-dashboard-analytics.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-learner-analytics.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-course-analytics.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-user-analytics.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-retention-analytics.php';
        require_once plugin_dir_path(dirname(__FILE__)) . 'analytics/class-ler-business-intelligence-analytics.php';
    }

    /**
     * Load endpoint classes
     *
     * @since    1.0.0
     */
    private function load_endpoint_classes() {
        // Load endpoint classes
        require_once plugin_dir_path(__FILE__) . 'endpoints/class-ler-dashboard-api.php';
        require_once plugin_dir_path(__FILE__) . 'endpoints/class-ler-learners-api.php';
        require_once plugin_dir_path(__FILE__) . 'endpoints/class-ler-gamification-api.php';
    }

    /**
     * Register all REST API routes
     *
     * @since    1.0.0
     */
    public function register_routes() {
        // Register routes from endpoint classes
        LER_Dashboard_API::register_routes();
        LER_Learners_API::register_routes();
        LER_Gamification_API::register_routes();

        // Register remaining routes directly here
        $this->register_user_routes();
        $this->register_retention_routes();
        $this->register_course_routes();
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
     * Register course analytics routes
     */
    private function register_course_routes() {
        register_rest_route(self::NAMESPACE, '/courses', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_courses_data'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => $this->get_collection_params(),
        ));

        register_rest_route(self::NAMESPACE, '/courses-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_courses_data_realtime'),
            'permission_callback' => array($this, 'check_permissions'),
            'args' => array(
                'include_historical' => array(
                    'default' => false,
                    'sanitize_callback' => 'rest_sanitize_boolean',
                ),
            ),
        ));

        register_rest_route(self::NAMESPACE, '/courses/summary', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array($this, 'get_courses_summary'),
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
            require_once LER_PLUGIN_DIR . 'includes/analytics/class-ler-user-analytics.php';
            $analytics = new LER_User_Analytics();
            $data = $analytics->get_user_overview();
            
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
            require_once LER_PLUGIN_DIR . 'includes/analytics/class-ler-user-analytics.php';
            $analytics = new LER_User_Analytics();
            $data = $analytics->get_active_users_metrics();
            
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

    public function get_courses_data($request) {
        try {
            require_once LER_PLUGIN_DIR . 'includes/analytics/class-ler-course-analytics.php';
            $analytics = new LER_Course_Analytics();
            $data = $analytics->get_courses_overview();
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data
            ), 200);
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving courses data: ' . $e->getMessage()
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

    public function get_courses_data_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_courses_summary($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_assessments_data($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
    }

    public function get_assessments_analytics_realtime($request) {
        return new WP_REST_Response(array('success' => true, 'data' => array()), 200);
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
