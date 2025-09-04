<?php

/**
 * Gamification API endpoints for LER plugin.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/api/endpoints
 */

class LER_Gamification_API {

    /**
     * Register gamification routes
     */
    public static function register_routes() {
        // Gamification endpoint
        register_rest_route('ler/v1', '/gamification', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_gamification_data'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
        ));

        // Gamification analytics endpoint
        register_rest_route('ler/v1', '/gamification-analytics', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_gamification_analytics'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'tab' => array(
                    'default' => 'badges',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        // Enhanced Gamification analytics with real-time data
        register_rest_route('ler/v1', '/gamification-analytics-realtime', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_gamification_analytics_realtime'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'tab' => array(
                    'default' => 'badges',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
            ),
        ));

        // Leaderboard data endpoint
        register_rest_route('ler/v1', '/leaderboard-data', array(
            'methods' => WP_REST_Server::READABLE,
            'callback' => array(__CLASS__, 'get_leaderboard_data'),
            'permission_callback' => array(__CLASS__, 'check_permissions'),
            'args' => array(
                'type' => array(
                    'default' => 'points',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'period' => array(
                    'default' => '30d',
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'limit' => array(
                    'default' => 10,
                    'sanitize_callback' => 'absint',
                ),
            ),
        ));
    }

    /**
     * Get gamification data
     */
    public static function get_gamification_data($request) {
        try {
            $analytics_file = plugin_dir_path(dirname(dirname(__FILE__))) . 'analytics/class-ler-gamification-analytics.php';
            if (file_exists($analytics_file) && !class_exists('LER_Gamification_Analytics')) {
                require_once $analytics_file;
            }
            
            if (class_exists('LER_Gamification_Analytics')) {
                $analytics = new LER_Gamification_Analytics();
                $data = $analytics->get_gamification_overview();
            } else {
                // Fallback data
                $data = array(
                    'total_badges' => 0,
                    'total_points' => 0,
                    'active_participants' => 0
                );
            }

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving gamification data: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get gamification analytics data
     */
    public static function get_gamification_analytics($request) {
        $tab = $request->get_param('tab');
        $period = $request->get_param('period');

        try {
            // Load gamification analytics class if not already loaded
            $analytics_file = plugin_dir_path(dirname(dirname(__FILE__))) . 'analytics/class-ler-gamification-analytics.php';
            if (file_exists($analytics_file) && !class_exists('LER_Gamification_Analytics')) {
                require_once $analytics_file;
            }

            if (class_exists('LER_Gamification_Analytics')) {
                $gamification_analytics = new LER_Gamification_Analytics();
                $data = $gamification_analytics->get_analytics_data($tab, $period);
            } else {
                // Fallback data
                $data = array(
                    'badges' => array(),
                    'points' => array(),
                    'leaderboard' => array()
                );
            }

            return new WP_REST_Response(array(
                'success' => true,
                'data' => $data,
                'meta' => array(
                    'tab' => $tab,
                    'period' => $period,
                    'last_updated' => current_time('mysql')
                )
            ), 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving gamification analytics: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get gamification analytics data with real-time updates
     */
    public static function get_gamification_analytics_realtime($request) {
        try {
            global $wpdb;
            
            $period = sanitize_text_field($request->get_param('period')) ?: '30d';
            $tab = sanitize_text_field($request->get_param('tab')) ?: 'badges';
            $date_filter = self::get_date_filter($period);
            $previous_filter = self::get_previous_period_filter($period);
            $period_days = self::get_days_from_period($period);

            $response = array();

            if ($tab === 'badges') {
                $response = self::get_badges_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'points') {
                $response = self::get_points_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'leaderboard') {
                $response = self::get_leaderboard_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'at-risk') {
                $response = self::get_at_risk_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'top-performers') {
                $response = self::get_top_performers_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'interventions') {
                $response = self::get_interventions_analytics($date_filter, $previous_filter, $period_days);
            } elseif ($tab === 'all-learners') {
                $response = self::get_all_learners_analytics($date_filter, $previous_filter, $period_days);
            } else {
                // Default response for unknown tabs
                $response = array(
                    'success' => true,
                    'data' => array(),
                    'message' => 'Tab not yet implemented: ' . $tab
                );
            }

            return new WP_REST_Response($response, 200);

        } catch (Exception $e) {
            error_log('Gamification Analytics Error: ' . $e->getMessage());
            return new WP_REST_Response(array(
                'error' => 'Error retrieving gamification analytics: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Get leaderboard data
     */
    public static function get_leaderboard_data($request) {
        $start_time = microtime(true);
        $type = $request->get_param('type');
        $period = $request->get_param('period');
        $limit = $request->get_param('limit');

        try {
            // Mock leaderboard data - replace with real data
            $leaderboard = array();
            for ($i = 1; $i <= $limit; $i++) {
                $leaderboard[] = array(
                    'name' => 'User ' . $i,
                    'score' => 1000 - ($i * 50),
                    'additional_info' => $i . ' achievements'
                );
            }

            $data = array(
                'leaderboard' => $leaderboard,
                'engagement_levels' => array(
                    'high' => 45,
                    'medium' => 78,
                    'low' => 23
                )
            );

            $response_data = array(
                'success' => true,
                'data' => $data,
                'meta' => array(
                    'type' => $type,
                    'period' => $period,
                    'limit' => $limit,
                    'last_updated' => current_time('mysql'),
                    'query_time' => round((microtime(true) - $start_time) * 1000, 2) . 'ms'
                )
            );

            return new WP_REST_Response($response_data, 200);

        } catch (Exception $e) {
            return new WP_REST_Response(array(
                'error' => 'Error retrieving leaderboard data: ' . $e->getMessage()
            ), 500);
        }
    }

    /**
     * Helper methods for date filtering
     */
    private static function get_date_filter($period) {
        switch ($period) {
            case '7d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
            case '30d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
            case '90d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 90 DAY)";
            case '1y':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
            default:
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }
    }

    private static function get_previous_period_filter($period) {
        switch ($period) {
            case '7d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 14 DAY) AND p.post_date < DATE_SUB(NOW(), INTERVAL 7 DAY)";
            case '30d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND p.post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)";
            case '90d':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 180 DAY) AND p.post_date < DATE_SUB(NOW(), INTERVAL 90 DAY)";
            case '1y':
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 2 YEAR) AND p.post_date < DATE_SUB(NOW(), INTERVAL 1 YEAR)";
            default:
                return "AND p.post_date >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND p.post_date < DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }
    }

    private static function get_days_from_period($period) {
        switch ($period) {
            case '7d':
                return 7;
            case '30d':
                return 30;
            case '90d':
                return 90;
            case '1y':
                return 365;
            default:
                return 30;
        }
    }

    /**
     * Analytics methods for different tabs
     */
    private static function get_badges_analytics($date_filter, $previous_filter, $period_days) {
        global $wpdb;

        // Mock data for badges analytics
        $badges_data = array(
            'total_badges' => 25,
            'badges_earned' => 145,
            'badge_recipients' => 78,
            'popular_badge' => array(
                'name' => 'Course Completion',
                'earned_count' => 45
            ),
            'recent_badges' => array(
                array('user' => 'John Doe', 'badge' => 'Quick Learner', 'date' => date('Y-m-d H:i:s')),
                array('user' => 'Jane Smith', 'badge' => 'High Achiever', 'date' => date('Y-m-d H:i:s'))
            )
        );

        return array(
            'success' => true,
            'data' => $badges_data
        );
    }

    private static function get_points_analytics($date_filter, $previous_filter, $period_days) {
        global $wpdb;

        // Mock data for points analytics
        $points_data = array(
            'total_points_awarded' => 15680,
            'average_points_per_user' => 156,
            'top_point_earners' => array(
                array('user' => 'Alice Johnson', 'points' => 1250),
                array('user' => 'Bob Wilson', 'points' => 1150),
                array('user' => 'Carol Brown', 'points' => 1050)
            ),
            'points_distribution' => array(
                'high_earners' => 23,
                'medium_earners' => 67,
                'low_earners' => 45
            )
        );

        return array(
            'success' => true,
            'data' => $points_data
        );
    }

    private static function get_leaderboard_analytics($date_filter, $previous_filter, $period_days) {
        // Mock leaderboard data
        $leaderboard = array(
            array('display_name' => 'John Smith', 'badge_count' => 12, 'point_total' => 2350, 'total_score' => 2470),
            array('display_name' => 'Sarah Johnson', 'badge_count' => 10, 'point_total' => 2100, 'total_score' => 2200),
            array('display_name' => 'Mike Chen', 'badge_count' => 9, 'point_total' => 1980, 'total_score' => 2070),
            array('display_name' => 'Emily Davis', 'badge_count' => 8, 'point_total' => 1850, 'total_score' => 1930),
            array('display_name' => 'Alex Wilson', 'badge_count' => 7, 'point_total' => 1720, 'total_score' => 1790)
        );
        
        return array(
            'success' => true,
            'data' => array(
                'leaderboard' => $leaderboard,
                'high_engagement' => 156,
                'medium_engagement' => 234,
                'low_engagement' => 89,
                'achievement_distribution' => array(
                    array('achievement_level' => 'High Achievers (10+ badges)', 'user_count' => 23),
                    array('achievement_level' => 'Medium Achievers (5-9 badges)', 'user_count' => 67),
                    array('achievement_level' => 'Beginner Achievers (1-4 badges)', 'user_count' => 145),
                    array('achievement_level' => 'No Achievements', 'user_count' => 89)
                )
            )
        );
    }

    /**
     * Get at-risk learners analytics
     */
    private static function get_at_risk_analytics($date_filter, $previous_filter, $period_days) {
        global $wpdb;

        // Get learners who haven't been active recently
        $at_risk_learners = $wpdb->get_results("
            SELECT u.ID, u.display_name, u.user_email,
                   MAX(p.post_date) as last_activity,
                   DATEDIFF(NOW(), MAX(p.post_date)) as days_since_activity
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->posts} p ON u.ID = p.post_author
            WHERE p.post_type IN ('sfwd-courses', 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz')
            AND p.post_status = 'publish'
            GROUP BY u.ID
            HAVING days_since_activity > 7
            ORDER BY days_since_activity DESC
            LIMIT 20
        ");

        $total_at_risk = count($at_risk_learners);

        return array(
            'success' => true,
            'data' => array(
                'at_risk_learners' => $at_risk_learners,
                'total_at_risk' => $total_at_risk,
                'risk_threshold_days' => 7
            )
        );
    }

    /**
     * Get top performers analytics
     */
    private static function get_top_performers_analytics($date_filter, $previous_filter, $period_days) {
        global $wpdb;

        // Get top performing learners based on activity and completion
        $top_performers = $wpdb->get_results("
            SELECT u.ID, u.display_name, u.user_email,
                   COUNT(DISTINCT p.ID) as total_activities,
                   COUNT(DISTINCT CASE WHEN pm.meta_key = 'course_completed' THEN p.ID END) as completed_courses
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->posts} p ON u.ID = p.post_author
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type IN ('sfwd-courses', 'sfwd-lessons', 'sfwd-topic', 'sfwd-quiz')
            AND p.post_status = 'publish'
            {$date_filter}
            GROUP BY u.ID
            HAVING total_activities > 5
            ORDER BY completed_courses DESC, total_activities DESC
            LIMIT 20
        ");

        return array(
            'success' => true,
            'data' => array(
                'top_performers' => $top_performers,
                'total_performers' => count($top_performers)
            )
        );
    }

    /**
     * Get interventions analytics
     */
    private static function get_interventions_analytics($date_filter, $previous_filter, $period_days) {
        // Get interventions needed (mock data for now)
        $interventions = array(
            array(
                'type' => 'Low Engagement',
                'learner_count' => 45,
                'description' => 'Learners with less than 2 logins in the past week'
            ),
            array(
                'type' => 'Quiz Failures',
                'learner_count' => 23,
                'description' => 'Learners who failed quizzes multiple times'
            ),
            array(
                'type' => 'Course Abandonment',
                'learner_count' => 18,
                'description' => 'Learners who started but haven\'t progressed in 14 days'
            )
        );

        return array(
            'success' => true,
            'data' => array(
                'interventions' => $interventions,
                'total_requiring_intervention' => array_sum(array_column($interventions, 'learner_count'))
            )
        );
    }

    /**
     * Get all learners analytics
     */
    private static function get_all_learners_analytics($date_filter, $previous_filter, $period_days) {
        global $wpdb;

        // Get all learners with their basic stats
        $all_learners = $wpdb->get_results("
            SELECT u.ID, u.display_name, u.user_email, u.user_registered,
                   COUNT(DISTINCT p.ID) as total_activities,
                   MAX(p.post_date) as last_activity
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->posts} p ON u.ID = p.post_author
            WHERE u.ID IN (
                SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
            )
            GROUP BY u.ID
            ORDER BY last_activity DESC
            LIMIT 50
        ");

        $total_learners = $wpdb->get_var("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            WHERE u.ID IN (
                SELECT DISTINCT user_id FROM {$wpdb->usermeta} 
                WHERE meta_key LIKE '%learndash%' OR meta_key LIKE '%course%'
            )
        ");

        return array(
            'success' => true,
            'data' => array(
                'learners' => $all_learners,
                'total_learners' => $total_learners,
                'showing' => count($all_learners)
            )
        );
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
