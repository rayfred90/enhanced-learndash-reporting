<?php

/**
 * Dashboard API endpoints for LER plugin.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/api/endpoints
 */

class LER_Dashboard_API {

    /**
     * Register dashboard routes
     */
    public static function register_routes() {
        // Dashboard endpoint
        register_rest_route('ler/v1', '/dashboard', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_dashboard_data'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'timeframe' => array(
                    'default' => '30days',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        // Real-time dashboard endpoint
        register_rest_route('ler/v1', '/dashboard-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_dashboard_data_realtime'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'include_historical' => array(
                    'default' => false,
                    'sanitize_callback' => 'rest_sanitize_boolean',
                ),
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'activity_period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'activity_limit' => array(
                    'default' => 20,
                    'sanitize_callback' => 'absint',
                ),
                'start_date' => array(
                    'default' => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'end_date' => array(
                    'default' => '',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        // Dashboard trends endpoint
        register_rest_route('ler/v1', '/dashboard-trends', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_dashboard_trends'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));
    }

    /**
     * Get dashboard data
     */
    public static function get_dashboard_data($request) {
        $timeframe = $request->get_param('timeframe');
        
        try {
            $analytics_file = plugin_dir_path(dirname(dirname(__FILE__))) . 'analytics/class-ler-dashboard-analytics.php';
            if (file_exists($analytics_file)) {
                require_once $analytics_file;
            }
            
            if (class_exists('LER_Dashboard_Analytics')) {
                $analytics = new LER_Dashboard_Analytics();
                $data = $analytics->get_dashboard_overview($timeframe);
            } else {
                // Fallback data if analytics class doesn't exist
                $data = array(
                    'total_users' => 0,
                    'active_users' => 0,
                    'courses_completed' => 0,
                    'engagement_rate' => 0
                );
            }
            
            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data
            ), 200);
            
        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving dashboard data: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get real-time dashboard data
     */
    public static function get_dashboard_data_realtime($request) {
        $start_time = microtime(true);
        $include_historical = $request->get_param('include_historical');
        $period = $request->get_param('period');
        $activity_period = $request->get_param('activity_period');
        $activity_limit = $request->get_param('activity_limit');
        $start_date = $request->get_param('start_date');
        $end_date = $request->get_param('end_date');
        
        // Handle both boolean and string values
        if (is_string($include_historical)) {
            $include_historical = $include_historical === 'true';
        } else {
            $include_historical = (bool) $include_historical;
        }

        try {
            // Load helper classes if they exist
            $helper_file = plugin_dir_path(dirname(dirname(__FILE__))) . 'utils/class-ler-dashboard-analytics-helper.php';
            if (file_exists($helper_file)) {
                require_once $helper_file;
            }

            $dashboard_data = array();

            if (class_exists('LER_Dashboard_Analytics_Helper')) {
                $dashboard_data = array(
                    'summary' => LER_Dashboard_Analytics_Helper::get_dashboard_summary(),
                    'recent_activities' => LER_Dashboard_Analytics_Helper::get_recent_activities($activity_limit, $activity_period),
                    'top_performers' => LER_Dashboard_Analytics_Helper::get_top_performing_learners(10),
                    'system_health' => LER_Dashboard_Analytics_Helper::get_system_health(),
                    'activity_heatmap' => LER_Dashboard_Analytics_Helper::get_activity_heatmap(),
                    'enrollment_trends' => LER_Dashboard_Analytics_Helper::get_enrollment_trends($period, $start_date, $end_date)
                );

                if ($include_historical) {
                    $dashboard_data['activity_trends'] = LER_Dashboard_Analytics_Helper::get_learning_activity_trends();
                }
            } else {
                // Fallback data if helper class doesn't exist
                $dashboard_data = array(
                    'summary' => array(
                        'total_learners' => 0,
                        'active_learners' => 0,
                        'completed_courses' => 0,
                        'pending_assignments' => 0
                    ),
                    'recent_activities' => array(),
                    'top_performers' => array(),
                    'system_health' => array(
                        'status' => 'ok',
                        'last_sync' => current_time('mysql')
                    )
                );
            }

            $response_data = array(
                'success' => true,
                'data' => $dashboard_data,
                'meta' => array(
                    'data_source' => 'real-time',
                    'last_updated' => current_time('mysql'),
                    'query_time' => round((microtime(true) - $start_time) * 1000, 2) . 'ms'
                )
            );

            return new WP_REST_Response($response_data, 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving real-time dashboard data: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get dashboard trends
     */
    public static function get_dashboard_trends($request) {
        $period = $request->get_param('period');
        
        try {
            // Load helper classes if they exist
            $helper_file = plugin_dir_path(dirname(dirname(__FILE__))) . 'utils/class-ler-dashboard-analytics-helper.php';
            if (file_exists($helper_file)) {
                require_once $helper_file;
            }

            if (class_exists('LER_Dashboard_Analytics_Helper')) {
                $trends_data = LER_Dashboard_Analytics_Helper::get_dashboard_trends($period);
            } else {
                // Fallback data
                $trends_data = array(
                    'enrollment_trend' => array(),
                    'completion_trend' => array(),
                    'engagement_trend' => array()
                );
            }

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $trends_data,
                'meta' => array(
                    'period' => $period,
                    'last_updated' => current_time('mysql')
                )
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving dashboard trends: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Check API permissions
     *
     * @param WP_REST_Request $request
     * @return bool
     */
    public static function check_permissions($request) {
        return current_user_can('manage_options') || current_user_can('view_ler_reports');
    }
}
