<?php

/**
 * User Analytics Class
 *
 * Handles user engagement, login activity, and DAU/WAU/MAU metrics.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_User_Analytics {

    /**
     * Get all user overview metrics
     *
     * @since    1.0.0
     * @return   array    Array of user analytics data
     */
    public function get_user_overview() {
        global $wpdb;

        $data = array(
            'total_users' => 0,
            'active_users' => array(),
            'new_registrations' => 0,
            'login_activity' => array(),
            'engagement_distribution' => array(),
            'top_active_users' => array()
        );

        // Get total registered users (from LearnDash context)
        $total_users = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->users} u
            WHERE u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
            )
        ");
        $data['total_users'] = intval($total_users);

        // Get DAU, WAU, MAU
        $data['active_users'] = $this->get_active_users_metrics();

        // Get new registrations in last 30 days
        $new_registrations = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->users}
            WHERE user_registered >= %s
        ", date('Y-m-d H:i:s', strtotime('-30 days'))));
        $data['new_registrations'] = intval($new_registrations);

        // Get login activity trends for the last 30 days
        $data['login_activity'] = $this->get_login_activity_trends(30);

        // Get user engagement distribution
        $data['engagement_distribution'] = $this->get_engagement_distribution();

        // Get top 10 most active users
        $data['top_active_users'] = $this->get_top_active_users();

        return $data;
    }

    /**
     * Get Daily, Weekly, Monthly Active Users metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_active_users_metrics() {
        global $wpdb;

        return array(
            'dau' => $this->get_dau(),
            'wau' => $this->get_wau(),
            'mau' => $this->get_mau(),
            'timeframe_trends' => $this->get_timeframe_trends()
        );
    }

    /**
     * Get Daily Active Users (DAU)
     *
     * @since    1.0.0
     * @return   int
     */
    public function get_dau() {
        global $wpdb;

        // DAU = Users with login or activity in last 24 hours
        $today_start = date('Y-m-d 00:00:00');
        $today_end = date('Y-m-d 23:59:59');

        $dau = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key = 'last_login'
            AND um.meta_value >= %s
            AND um.meta_value <= %s
            UNION
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE last_access_date >= %s
            AND last_access_date <= %s
        ", $today_start, $today_end, $today_start, $today_end));

        return intval($dau);
    }

    /**
     * Get Weekly Active Users (WAU)
     *
     * @since    1.0.0
     * @return   int
     */
    public function get_wau() {
        global $wpdb;

        $week_start = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $week_end = date('Y-m-d 23:59:59', strtotime('sunday this week'));

        $wau = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key = 'last_login'
            AND um.meta_value >= %s
            AND um.meta_value <= %s
            UNION
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE last_access_date >= %s
            AND last_access_date <= %s
        ", $week_start, $week_end, $week_start, $week_end));

        return intval($wau);
    }

    /**
     * Get Monthly Active Users (MAU)
     *
     * @since    1.0.0
     * @return   int
     */
    public function get_mau() {
        global $wpdb;

        $month_start = date('Y-m-01 00:00:00');
        $month_end = date('Y-m-t 23:59:59');

        $mau = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key = 'last_login'
            AND um.meta_value >= %s
            AND um.meta_value <= %s
            UNION
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE last_access_date >= %s
            AND last_access_date <= %s
        ", $month_start, $month_end, $month_start, $month_end));

        return intval($mau);
    }

    /**
     * Get login activity trends for specified days
     *
     * @since    1.0.0
     * @param    int     $days    Number of days to look back
     * @return   array
     */
    public function get_login_activity_trends($days = 30) {
        global $wpdb;

        // Create data with all dates, filling in zeros where no activity
        $start_date = date('Y-m-d', strtotime("-{$days} days"));
        $end_date = date('Y-m-d');

        // Get actual login data from usermeta (last_login field)
        $results = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE(um.meta_value) as login_date,
                COUNT(DISTINCT u.ID) as login_count
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key = 'last_login'
            AND DATE(um.meta_value) BETWEEN %s AND %s
            GROUP BY DATE(um.meta_value)
            ORDER BY login_date ASC
        ", $start_date, $end_date));

        // Also get activity from our course analytics table
        $activity_results = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE(last_access_date) as activity_date,
                COUNT(DISTINCT user_id) as activity_count
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE last_access_date BETWEEN %s AND %s
            GROUP BY DATE(last_access_date)
            ORDER BY activity_date ASC
        ", $start_date, $end_date));

        // Combine results and fill missing dates
        $trends = array();
        $login_data = array_column($results, 'login_count', 'login_date');
        $activity_data = array_column($activity_results, 'activity_count', 'activity_date');

        $current_date = strtotime($start_date);
        $end_timestamp = strtotime($end_date);

        while ($current_date <= $end_timestamp) {
            $date_str = date('Y-m-d', $current_date);

            // Combine login + activity counts
            $login_count = intval($login_data[$date_str] ?? 0);
            $activity_count = intval($activity_data[$date_str] ?? 0);

            // Use the higher number (prevent double counting of same users)
            $total_active = max($login_count, $activity_count);

            $trends[] = array(
                'date' => $date_str,
                'active_users' => $total_active,
                'login_users' => $login_count,
                'activity_users' => $activity_count
            );

            $current_date = strtotime('+1 day', $current_date);
        }

        return $trends;
    }

    /**
     * Get timeframe trends (7d, 30d, 90d comparison)
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_timeframe_trends() {
        global $wpdb;

        $trends = array();

        // Define timeframes
        $timeframes = array(
            '7d' => array(
                'start' => date('Y-m-d', strtotime('-7 days')),
                'end' => date('Y-m-d'),
                'label' => 'Last 7 days'
            ),
            '30d' => array(
                'start' => date('Y-m-d', strtotime('-30 days')),
                'end' => date('Y-m-d'),
                'label' => 'Last 30 days'
            ),
            '90d' => array(
                'start' => date('Y-m-d', strtotime('-90 days')),
                'end' => date('Y-m-d'),
                'label' => 'Last 90 days'
            )
        );

        foreach ($timeframes as $key => $frame) {
            $active_users = $wpdb->get_var($wpdb->prepare("
                SELECT COUNT(DISTINCT u.ID)
                FROM {$wpdb->users} u
                INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
                WHERE um.meta_key = 'last_login'
                AND DATE(um.meta_value) BETWEEN %s AND %s
            ", $frame['start'], $frame['end']));

            $trends[$key] = array(
                'period' => $frame['label'],
                'active_users' => intval($active_users),
                'start_date' => $frame['start'],
                'end_date' => $frame['end']
            );
        }

        return $trends;
    }

    /**
     * Get user engagement distribution
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_engagement_distribution() {
        global $wpdb;

        // Classify users by activity level based on logins and course activity
        $highly_active = $wpdb->get_var("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            WHERE u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->usermeta} um
                WHERE um.meta_key = 'last_login'
                AND um.meta_value >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            )
            AND u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
                WHERE last_access_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            )
        ");

        // Moderately active (either login OR activity in last 30 days)
        $moderately_active = $wpdb->get_var("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            WHERE (u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->usermeta} um
                WHERE um.meta_key = 'last_login'
                AND um.meta_value >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ) OR u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
                WHERE last_access_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ))
            AND u.ID NOT IN (
                -- Exclude those already counted in highly active
                SELECT DISTINCT user_id
                FROM {$wpdb->usermeta} um
                WHERE um.meta_key = 'last_login'
                AND um.meta_value >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                UNION
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
                WHERE last_access_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            )
        ");

        // Low activity (active in last 90 days but not 30)
        $lowly_active = $wpdb->get_var("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            WHERE (u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->usermeta} um
                WHERE um.meta_key = 'last_login'
                AND um.meta_value >= DATE_SUB(NOW(), INTERVAL 90 DAY)
                AND um.meta_value < DATE_SUB(NOW(), INTERVAL 30 DAY)
            ) OR u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
                WHERE last_access_date >= DATE_SUB(NOW(), INTERVAL 90 DAY)
                AND last_access_date < DATE_SUB(NOW(), INTERVAL 30 DAY)
            ))
        ");

        // Inactive (no activity in last 90 days)
        $total_users = intval($this->get_total_user_count());
        $inactive = $total_users - intval($highly_active) - intval($moderately_active) - intval($lowly_active);

        return array(
            array(
                'level' => 'Highly Active',
                'count' => intval($highly_active),
                'percentage' => round((intval($highly_active) / max(1, $total_users)) * 100, 2),
                'description' => 'Active in last 7 days'
            ),
            array(
                'level' => 'Moderately Active',
                'count' => intval($moderately_active),
                'percentage' => round((intval($moderately_active) / max(1, $total_users)) * 100, 2),
                'description' => 'Active in last 30 days'
            ),
            array(
                'level' => 'Low Activity',
                'count' => intval($lowly_active),
                'percentage' => round((intval($lowly_active) / max(1, $total_users)) * 100, 2),
                'description' => 'Active in last 90 days'
            ),
            array(
                'level' => 'Inactive',
                'count' => intval($inactive),
                'percentage' => round((intval($inactive) / max(1, $total_users)) * 100, 2),
                'description' => 'No activity in last 90 days'
            )
        );
    }

    /**
     * Get top 10 most active users
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_top_active_users() {
        global $wpdb;

        $top_users = $wpdb->get_results("
            SELECT
                u.ID as user_id,
                u.display_name,
                u.user_email,
                COUNT(DISTINCT ca.course_id) as courses_accessed,
                SUM(ca.time_spent_minutes) as total_time_spent,
                MAX(ca.last_access_date) as last_activity,
                COUNT(*) as learning_sessions
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            WHERE ca.last_access_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY u.ID, u.display_name, u.user_email
            HAVING courses_accessed > 0
            ORDER BY total_time_spent DESC
            LIMIT 10
        ");

        return array_map(function($user) {
            return array(
                'user_id' => intval($user->user_id),
                'display_name' => $user->display_name,
                'user_email' => $user->user_email,
                'courses_accessed' => intval($user->courses_accessed),
                'total_time_spent' => intval($user->total_time_spent),
                'last_activity' => $user->last_activity,
                'learning_sessions' => intval($user->learning_sessions),
                'engagement_score' => $this->calculate_engagement_score($user)
            );
        }, $top_users);
    }

    /**
     * Calculate user engagement score
     *
     * @since    1.0.0
     * @param    object  $user    User data object
     * @return   float
     */
    private function calculate_engagement_score($user) {
        // Simple engagement calculation based on:
        // - Number of courses accessed (weight: 0.3)
        // - Time spent (weight: 0.4)
        // - Recent activity (weight: 0.3)

        $courses_score = min(intval($user->courses_accessed) * 10, 100); // Max 100 for 10+ courses
        $time_score = min(intval($user->total_time_spent) / 10, 100);    // Max 100 for 1000+ minutes

        // Recency bonus
        $days_since_last_activity = (time() - strtotime($user->last_activity)) / (60 * 60 * 24);
        $recency_score = max(0, 100 - ($days_since_last_activity * 2)); // Decreases by 2 points per day

        $engagement_score = (
            $courses_score * 0.3 +
            $time_score * 0.4 +
            $recency_score * 0.3
        );

        return round($engagement_score, 1);
    }

    /**
     * Get total user count (LearnDash users)
     *
     * @since    1.0.0
     * @return   int
     */
    private function get_total_user_count() {
        global $wpdb;

        return $wpdb->get_var("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            WHERE u.ID IN (
                SELECT DISTINCT user_id
                FROM {$wpdb->prefix}ler_course_analytics
            )
        ");
    }

    /**
     * Get user retention metrics
     *
     * @since    1.0.0
     * @param    int     $cohort_days    Days to track retention
     * @return   array
     */
    public function get_retention_metrics($cohort_days = 30) {
        global $wpdb;

        $retention = array();

        // Get users who joined 30 days ago (cohort)
        $cohort_users = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->users}
            WHERE DATE(user_registered) = DATE_SUB(CURDATE(), INTERVAL %d DAY)
        ", $cohort_days));

        // Check how many are still active today
        $active_retention_users = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE DATE(u.user_registered) = DATE_SUB(CURDATE(), INTERVAL %d DAY)
            AND um.meta_key = 'last_login'
            AND um.meta_value >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        ", $cohort_days));

        $retention_rate = $cohort_users > 0 ?
            round(($active_retention_users / $cohort_users) * 100, 2) : 0;

        return array(
            'cohort_size' => intval($cohort_users),
            'retained_users' => intval($active_retention_users),
            'retention_rate' => $retention_rate,
            'cohort_period' => $cohort_days . ' days'
        );
    }

    /**
     * Get stickiness ratio (DAU / MAU)
     *
     * @since    1.0.0
     * @return   float
     */
    public function get_stickiness_ratio() {
        $mau = $this->get_mau();
        $dau = $this->get_dau();

        return $mau > 0 ? round(($dau / $mau) * 100, 2) : 0;
    }
}