<?php

/**
 * Learners API endpoints for LER plugin.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/api/endpoints
 */

class LER_Learners_API {

    /**
     * Register learners routes
     */
    public static function register_routes() {
        // Main learners endpoint with real-time data
        register_rest_route('ler/v1', '/learners', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learners_data_realtime'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => self::get_collection_params(),
        ));

        // Legacy endpoint for backwards compatibility
        register_rest_route('ler/v1', '/learners/legacy', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learners_data'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => self::get_collection_params(),
        ));

        // Learners summary endpoint
        register_rest_route('ler/v1', '/learners/summary', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learners_summary'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        // Additional learners endpoints
        register_rest_route('ler/v1', '/learners/top-leaderboard', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_top_leaderboard'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'limit' => array(
                    'default' => 10,
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        register_rest_route('ler/v1', '/learners/progress-summary', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_progress_summary'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        register_rest_route('ler/v1', '/learners/country-distribution', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_country_distribution'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        register_rest_route('ler/v1', '/learners/job-role-distribution', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_job_role_distribution'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        register_rest_route('ler/v1', '/learners/organization-distribution', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_organization_distribution'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        // Individual learner endpoints
        register_rest_route('ler/v1', '/learner/(?P<user_id>\d+)', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learner_detail_realtime'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'user_id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
                'include_historical' => array(
                    'default' => false,
                    'sanitize_callback' => 'rest_sanitize_boolean',
                ),
            ),
        ));

        // Legacy individual learner endpoint
        register_rest_route('ler/v1', '/learner/(?P<user_id>\d+)/legacy', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learner_detail'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'user_id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
            ),
        ));

        // Top performers endpoint
        register_rest_route('ler/v1', '/learners/top-performers', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_top_performers'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'limit' => array(
                    'default' => 3,
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));

        // Learner details endpoint
        register_rest_route('ler/v1', '/learners/(?P<id>\d+)/details', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learner_details'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
            ),
        ));

        // At-risk learners endpoints
        register_rest_route('ler/v1', '/learners/at-risk', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_at_risk_learners_data'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'page' => array(
                    'default' => 1,
                    'sanitize_callback' => 'absint',
                ),
                'per_page' => array(
                    'default' => 20,
                    'sanitize_callback' => 'absint',
                ),
                'sort_by' => array(
                    'default' => 'risk_score',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        register_rest_route('ler/v1', '/learners/(?P<id>\d+)/at-risk-detail', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learner_at_risk_detail'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'id' => array(
                    'required' => true,
                    'validate_callback' => function($param) {
                        return is_numeric($param);
                    }
                ),
            ),
        ));

        // Interventions endpoint
        register_rest_route('ler/v1', '/learners/interventions', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_learner_interventions'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));
    }

    /**
     * Get collection parameters for learners
     */
    private static function get_collection_params() {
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
            'status' => array(
                'sanitize_callback' => 'sanitize_text_field',
            ),
            'course_id' => array(
                'sanitize_callback' => 'absint',
            ),
            'date_range' => array(
                'sanitize_callback' => 'sanitize_text_field',
            ),
        );
    }

    /**
     * Get learners data with real-time query system
     */
    public static function get_learners_data_realtime($request) {
        $start_time = microtime(true);
        
        // Get parameters
        $page = $request->get_param('page') ?: 1;
        $per_page = min($request->get_param('per_page') ?: 20, 100); // Cap at 100
        $search = $request->get_param('search');
        $sort_by = $request->get_param('sort_by') ?: 'name';
        $sort_order = $request->get_param('sort_order') ?: 'asc';

        try {
            // Load query system classes
            if (!class_exists('LER_Learner_Query')) {
                require_once plugin_dir_path(dirname(dirname(__FILE__))) . 'query/class-ler-learner-query.php';
            }

            // Build filters
            $filters = array();
            
            // Handle search
            if (!empty($search)) {
                $filters[] = (object) array(
                    'by' => 'name_email',
                    'operator' => 'like',
                    'condition' => $search,
                    'type' => 'string'
                );
            }

            // Handle filter parameter
            $filter_param = $request->get_param('filter');
            if ($filter_param && $filter_param !== 'all') {
                switch ($filter_param) {
                    case 'active':
                        $filters[] = (object) array(
                            'by' => 'last_course_access',
                            'operator' => 'bigger',
                            'condition' => date('Y-m-d', strtotime('-30 days')),
                            'type' => 'date'
                        );
                        break;
                    case 'completed':
                        $filters[] = (object) array(
                            'by' => 'courses_completed',
                            'operator' => 'bigger',
                            'condition' => 0,
                            'type' => 'number'
                        );
                        break;
                    case 'at_risk':
                        $filters[] = (object) array(
                            'by' => 'last_course_access',
                            'operator' => 'smaller',
                            'condition' => date('Y-m-d', strtotime('-14 days')),
                            'type' => 'date'
                        );
                        break;
                }
            }

            // Handle status filter
            $status = $request->get_param('status');
            if (!empty($status)) {
                $filters[] = (object) array(
                    'by' => 'status',
                    'operator' => 'equal',
                    'condition' => $status,
                    'type' => 'string'
                );
            }

            // Handle course filter
            $course_id = $request->get_param('course_id');
            if (!empty($course_id)) {
                $filters[] = (object) array(
                    'by' => 'enrolled_courses',
                    'operator' => 'contains',
                    'condition' => $course_id,
                    'type' => 'array'
                );
            }

            // Handle date range filter
            $date_range = $request->get_param('date_range');
            if (!empty($date_range) && $date_range !== 'all') {
                if (strpos($date_range, ' to ') !== false) {
                    list($start_date, $end_date) = explode(' to ', $date_range);
                    $filters[] = (object) array(
                        'by' => 'registration_date',
                        'operator' => 'between',
                        'condition' => array($start_date, $end_date),
                        'type' => 'date_range'
                    );
                } else {
                    // Handle predefined ranges like '30days', '7days', etc.
                    $days = 30; // default
                    switch ($date_range) {
                        case '7days':
                            $days = 7;
                            break;
                        case '30days':
                            $days = 30;
                            break;
                        case '90days':
                            $days = 90;
                            break;
                        case '1year':
                            $days = 365;
                            break;
                    }
                    $start_date = date('Y-m-d', strtotime("-{$days} days"));
                    $end_date = date('Y-m-d');
                    $filters[] = (object) array(
                        'by' => 'registration_date',
                        'operator' => 'between',
                        'condition' => array($start_date, $end_date),
                        'type' => 'date_range'
                    );
                }
            }

            // Create learner query
            $learner_query = new LER_Learner_Query();
            
            // Get total count for pagination
            $total_count = $learner_query->count_learners($filters);
            
            // Get learners data
            $learners = $learner_query->get_learners($filters, $sort_by, $sort_order, $per_page, ($page - 1) * $per_page);

            $response_data = array(
                'success' => true,
                'data' => array(
                    'learners' => $learners,
                    'pagination' => array(
                        'current_page' => $page,
                        'per_page' => $per_page,
                        'total_items' => $total_count,
                        'total_pages' => ceil($total_count / $per_page)
                    )
                ),
                'meta' => array(
                    'query_time' => round((microtime(true) - $start_time) * 1000, 2) . 'ms',
                    'data_source' => 'real-time',
                    'last_updated' => current_time('mysql'),
                    'filters_applied' => count($filters)
                )
            );

            return new WP_REST_Response($response_data, 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving learners data: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get learners summary data
     */
    public static function get_learners_summary($request) {
        try {
            global $wpdb;

            // Get total learners count
            $total_learners = $wpdb->get_var("
                SELECT COUNT(DISTINCT u.ID)
                FROM {$wpdb->users} u
                INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
                WHERE um.meta_key LIKE '%learndash%' OR um.meta_key LIKE '%course%'
            ");

            // Get active learners (last 30 days)
            $active_learners = $wpdb->get_var("
                SELECT COUNT(DISTINCT user_id)
                FROM {$wpdb->usermeta}
                WHERE meta_key = 'last_activity_timestamp'
                AND meta_value > UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))
            ");

            // Get completed courses count
            $completed_courses = $wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE '%course_%_completed%'
                AND meta_value != ''
            ");

            // Get at-risk learners count (no activity in 14 days)
            $at_risk_learners = $wpdb->get_var("
                SELECT COUNT(DISTINCT u.ID)
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id AND um.meta_key = 'last_activity_timestamp'
                WHERE (um.meta_value IS NULL OR um.meta_value < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 14 DAY)))
                AND u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
                )
            ");

            $summary_data = array(
                'total_learners' => (int) $total_learners,
                'active_learners' => (int) $active_learners,
                'completed_courses' => (int) $completed_courses,
                'at_risk_learners' => (int) $at_risk_learners,
                'engagement_rate' => $total_learners > 0 ? round(($active_learners / $total_learners) * 100, 1) : 0
            );

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $summary_data
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving learners summary: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get top leaderboard data
     */
    public static function get_top_leaderboard($request) {
        try {
            global $wpdb;
            $limit = $request->get_param('limit') ?: 10;

            // Get top learners based on course completions and activity
            $top_learners = $wpdb->get_results($wpdb->prepare("
                SELECT u.ID, u.display_name, u.user_email,
                       COUNT(DISTINCT CASE WHEN um.meta_key LIKE '%course_%_completed%' THEN um.umeta_id END) as completed_courses,
                       MAX(um2.meta_value) as last_activity
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
                LEFT JOIN {$wpdb->usermeta} um2 ON u.ID = um2.user_id AND um2.meta_key = 'last_activity_timestamp'
                WHERE u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%%learndash%%' OR meta_key LIKE '%%course%%'
                )
                GROUP BY u.ID
                ORDER BY completed_courses DESC, last_activity DESC
                LIMIT %d
            ", $limit));

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $top_learners
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving top leaderboard: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get progress summary data
     */
    public static function get_progress_summary($request) {
        try {
            global $wpdb;

            // Get progress summary statistics
            $in_progress = $wpdb->get_var("
                SELECT COUNT(DISTINCT user_id)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE '%course_%_progress%'
                AND meta_value > 0 AND meta_value < 100
            ");

            $completed = $wpdb->get_var("
                SELECT COUNT(DISTINCT user_id)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE '%course_%_completed%'
                AND meta_value != ''
            ");

            $not_started = $wpdb->get_var("
                SELECT COUNT(DISTINCT u.ID)
                FROM {$wpdb->users} u
                WHERE u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%learndash%'
                )
                AND u.ID NOT IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta}
                    WHERE meta_key LIKE '%course_%_progress%'
                )
            ");

            $summary = array(
                'in_progress' => (int) $in_progress,
                'completed' => (int) $completed,
                'not_started' => (int) $not_started,
                'total' => (int) ($in_progress + $completed + $not_started)
            );

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $summary
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving progress summary: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get country distribution data
     */
    public static function get_country_distribution($request) {
        try {
            global $wpdb;

            // Get country distribution from user meta or billing info
            $countries = $wpdb->get_results("
                SELECT 
                    COALESCE(um.meta_value, 'Unknown') as country,
                    COUNT(*) as count
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id 
                    AND (um.meta_key = 'billing_country' OR um.meta_key = 'country')
                WHERE u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
                )
                GROUP BY country
                ORDER BY count DESC
                LIMIT 10
            ");

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $countries
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving country distribution: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get job role distribution data
     */
    public static function get_job_role_distribution($request) {
        try {
            global $wpdb;

            // Get job role distribution
            $job_roles = $wpdb->get_results("
                SELECT 
                    COALESCE(um.meta_value, 'Not Specified') as job_role,
                    COUNT(*) as count
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id 
                    AND (um.meta_key = 'job_title' OR um.meta_key = 'job_role' OR um.meta_key = 'position')
                WHERE u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
                )
                GROUP BY job_role
                ORDER BY count DESC
                LIMIT 10
            ");

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $job_roles
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving job role distribution: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get organization distribution data
     */
    public static function get_organization_distribution($request) {
        try {
            global $wpdb;

            // Get organization distribution
            $organizations = $wpdb->get_results("
                SELECT 
                    COALESCE(um.meta_value, 'Not Specified') as organization,
                    COUNT(*) as count
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um ON u.ID = um.user_id 
                    AND (um.meta_key = 'organization' OR um.meta_key = 'company' OR um.meta_key = 'billing_company')
                WHERE u.ID IN (
                    SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                    WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
                )
                GROUP BY organization
                ORDER BY count DESC
                LIMIT 10
            ");

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $organizations
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving organization distribution: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get single learner detail using real-time query system
     */
    public static function get_learner_detail_realtime($request) {
        $start_time = microtime(true);
        
        $user_id = intval($request->get_param('user_id'));
        $include_historical = $request->get_param('include_historical') === 'true';

        if (!$user_id) {
            return new WP_REST_Response(array(
                'error' => 'Invalid user ID'
            ), 400);
        }

        try {
            // Load query system classes
            if (!class_exists('LER_Learner_Query')) {
                require_once plugin_dir_path(dirname(dirname(__FILE__))) . 'query/class-ler-learner-query.php';
            }

            // Create query for single learner
            $learner_query = new LER_Learner_Query();
            $learner = $learner_query->get_learner($user_id, $include_historical);

            if (!$learner) {
                return new WP_REST_Response(array(
                    'error' => 'Learner not found'
                ), 404);
            }

            $response_data = array(
                'success' => true,
                'data' => $learner,
                'meta' => array(
                    'query_time' => round((microtime(true) - $start_time) * 1000, 2) . 'ms',
                    'data_source' => 'real-time',
                    'include_historical' => $include_historical,
                    'last_updated' => current_time('mysql')
                )
            );

            return new WP_REST_Response($response_data, 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving learner detail: ' . $e->getMessage()
            ), 500);
        }
    }

    // Legacy methods (simplified versions)
    public static function get_learners_data($request) {
        // Legacy implementation - simplified
        return self::get_learners_data_realtime($request);
    }

    public static function get_learner_detail($request) {
        // Legacy implementation - simplified
        return self::get_learner_detail_realtime($request);
    }

    public static function get_learner_details($request) {
        // Simplified implementation
        return self::get_learner_detail_realtime($request);
    }

    public static function get_top_performers($request) {
        // Simplified implementation
        return self::get_top_leaderboard($request);
    }

    public static function get_at_risk_learners_data($request) {
        // Placeholder implementation
        return new WP_REST_Response(array(
            'success' => true,
            'data' => array(
                'at_risk_learners' => array(),
                'total' => 0
            )
        ), 200);
    }

    public static function get_learner_at_risk_detail($request) {
        // Placeholder implementation
        return new WP_REST_Response(array(
            'success' => true,
            'data' => array()
        ), 200);
    }

    public static function get_learner_interventions($request) {
        // Placeholder implementation
        return new WP_REST_Response(array(
            'success' => true,
            'data' => array(
                'interventions' => array(),
                'total' => 0
            )
        ), 200);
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
