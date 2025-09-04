<?php

/**
 * Retention Analytics Class
 *
 * Advanced retention analysis, cohort tracking, and predictive analytics for at-risk learners.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Retention_Analytics {

    /**
     * Get comprehensive retention overview
     *
     * @since    1.0.0
     * @return   array    Retention analytics data
     */
    public function get_retention_overview() {
        global $wpdb;

        return array(
            'retention_rates' => $this->get_retention_rates(),
            'cohort_analysis' => $this->get_cohort_analysis(),
            'learning_streaks' => $this->get_learning_streaks(),
            'course_retention' => $this->get_course_retention(),
            'churn_prediction' => $this->get_churn_prediction(),
            'at_risk_learners' => $this->get_at_risk_learners(),
            'retention_trends' => $this->get_retention_trends()
        );
    }

    /**
     * Get content popularity metrics
     *
     * @since    1.0.0
     * @return   array    Content popularity data
     */
    public function get_content_popularity() {
        global $wpdb;

        $content_popularity = $wpdb->get_results("
            SELECT
                p.post_title as content_name,
                p.post_type,
                COUNT(DISTINCT ca.user_id) as unique_views,
                COUNT(ca.id) as total_views,
                AVG(ca.time_spent) as avg_time_spent,
                MAX(ca.last_access_date) as last_accessed
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON p.ID = ca.course_id
            WHERE p.post_type IN ('sfwd-courses', 'sfwd-lessons', 'sfwd-topic')
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title, p.post_type
            ORDER BY unique_views DESC, total_views DESC
            LIMIT 20
        ");

        return array_map(function($content) {
            return array(
                'content_name' => $content->content_name,
                'content_type' => $content->post_type,
                'unique_views' => intval($content->unique_views),
                'total_views' => intval($content->total_views),
                'avg_time_spent' => round(floatval($content->avg_time_spent), 2),
                'last_accessed' => $content->last_accessed,
                'popularity_score' => $this->calculate_popularity_score($content)
            );
        }, $content_popularity);
    }

    /**
     * Get user stickiness ratio (DAU/MAU)
     *
     * @since    1.0.0
     * @return   float    User stickiness ratio
     */
    public function get_user_stickiness() {
        global $wpdb;

        // Get daily active users (DAU)
        $dau = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE DATE(last_access_date) = CURDATE()
        ");

        // Get monthly active users (MAU)
        $mau = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_course_analytics
            WHERE last_access_date >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH)
        ");

        // Calculate stickiness ratio
        if ($mau > 0) {
            return round(($dau / $mau) * 100, 2);
        }

        return 0;
    }

    /**
     * Get 7-day retention rate
     *
     * @since    1.0.0
     * @return   float    7-day retention rate
     */
    public function get_7_day_retention() {
        global $wpdb;

        $seven_days_ago = date('Y-m-d', strtotime('-7 days'));
        $cohort_7day = $this->get_active_users_in_period($seven_days_ago, $seven_days_ago, 1);
        $retained_7day = $this->get_retained_users($cohort_7day, 7, $seven_days_ago, $seven_days_ago);

        if ($cohort_7day > 0) {
            return round(($retained_7day / $cohort_7day) * 100, 2);
        }

        return 0;
    }

    /**
     * Get 30-day retention rate
     *
     * @since    1.0.0
     * @return   float    30-day retention rate
     */
    public function get_30_day_retention() {
        global $wpdb;

        $thirty_days_ago = date('Y-m-d', strtotime('-30 days'));
        $cohort_30day = $this->get_active_users_in_period($thirty_days_ago, $thirty_days_ago, 1);
        $retained_30day = $this->get_retained_users($cohort_30day, 30, $thirty_days_ago, $thirty_days_ago);

        if ($cohort_30day > 0) {
            return round(($retained_30day / $cohort_30day) * 100, 2);
        }

        return 0;
    }

    /**
     * Get retention rates (7-day, 30-day, 90-day)
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_retention_rates() {
        global $wpdb;

        $retention_rates = array(
            '7_day_retention' => $this->get_7_day_retention(),
            '30_day_retention' => $this->get_30_day_retention(),
            '90_day_retention' => 0,
            'stickiness_ratio' => $this->get_user_stickiness()
        );

        // 90-day retention
        $ninety_days_ago = date('Y-m-d', strtotime('-90 days'));
        $cohort_90day = $this->get_active_users_in_period($ninety_days_ago, $ninety_days_ago, 1);
        $retained_90day = $this->get_retained_users($cohort_90day, 90);

        if ($cohort_90day > 0) {
            $retention_rates['90_day_retention'] = round(($retained_90day / $cohort_90day) * 100, 2);
        }

        return $retention_rates;
    }

    /**
     * Get cohort analysis by enrollment periods
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_cohort_analysis() {
        global $wpdb;

        // Define cohort periods (last 6 months)
        $cohort_periods = array();
        for ($i = 5; $i >= 0; $i--) {
            $month_start = date('Y-m-01', strtotime("-$i months"));
            $month_end = date('Y-m-t', strtotime("-$i months"));
            $cohort_label = date('M Y', strtotime("-$i months"));

            // Get users enrolled in this month
            $cohort_size = $wpdb->get_var($wpdb->prepare("
                SELECT COUNT(*)
                FROM {$wpdb->users} u
                INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
                WHERE u.user_registered BETWEEN %s AND %s
            ", $month_start, $month_end));

            // Calculate retention for this cohort at different periods
            $cohort_data = array(
                'cohort_name' => $cohort_label,
                'cohort_size' => intval($cohort_size),
                'cohort_month' => date('Y-m', strtotime("-$i months")),
                'retention_week_1' => 0,
                'retention_week_2' => 0,
                'retention_week_4' => 0,
                'retention_month_2' => 0,
                'retention_month_3' => 0,
                'retention_month_6' => 0
            );

            if ($cohort_size > 0) {
                // Week 1 retention (+7 days)
                $week1_retained = $this->get_retained_users($cohort_size, 7, $month_start, $month_end);
                $cohort_data['retention_week_1'] = round(($week1_retained / $cohort_size) * 100, 2);

                // Week 2 retention (+14 days)
                $week2_retained = $this->get_retained_users($cohort_size, 14, $month_start, $month_end);
                $cohort_data['retention_week_2'] = round(($week2_retained / $cohort_size) * 100, 2);

                // Week 4 retention (+28 days)
                $week4_retained = $this->get_retained_users($cohort_size, 28, $month_start, $month_end);
                $cohort_data['retention_week_4'] = round(($week4_retained / $cohort_size) * 100, 2);

                // Month 2 retention (+60 days)
                $month2_retained = $this->get_retained_users($cohort_size, 60, $month_start, $month_end);
                $cohort_data['retention_month_2'] = round(($month2_retained / $cohort_size) * 100, 2);

                // Month 3 retention (+90 days)
                $month3_retained = $this->get_retained_users($cohort_size, 90, $month_start, $month_end);
                $cohort_data['retention_month_3'] = round(($month3_retained / $cohort_size) * 100, 2);

                // Month 6 retention (+180 days)
                $month6_retained = $this->get_retained_users($cohort_size, 180, $month_start, $month_end);
                $cohort_data['retention_month_6'] = round(($month6_retained / $cohort_size) * 100, 2);
            }

            $cohort_periods[] = $cohort_data;
        }

        return array(
            'cohorts' => $cohort_periods,
            'summary' => $this->calculate_cohort_summary($cohort_periods)
        );
    }

    /**
     * Get learning streaks for users
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_learning_streaks() {
        global $wpdb;

        $streaks = array();

        // Get users with current learning streaks (active in last 7 days)
        $active_users = $wpdb->get_results("
            SELECT DISTINCT u.ID as user_id,
                   u.display_name,
                   MAX(ca.last_access_date) as last_activity,
                   (SELECT COUNT(DISTINCT DATE(created_at))
                    FROM {$wpdb->prefix}ler_user_events ue
                    WHERE ue.user_id = u.ID
                    AND ue.event_type IN ('lesson_completed', 'topic_completed', 'quiz_attempt')
                    AND ue.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as active_days_last_30,
                   (SELECT COUNT(*) FROM {$wpdb->prefix}ler_course_analytics ca2
                    WHERE ca2.user_id = u.ID) as courses_enrolled
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            WHERE ca.last_access_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY u.ID, u.display_name
            ORDER BY ca.last_access_date DESC
            LIMIT 50
        ");

        // Calculate streaks for each user
        foreach ($active_users as $user) {
            $user_streak = $this->calculate_user_streak($user->user_id);
            $streaks[] = array(
                'user_id' => intval($user->user_id),
                'display_name' => $user->display_name,
                'current_streak' => intval($user_streak),
                'last_activity' => $user->last_activity,
                'active_days_last_30' => intval($user->active_days_last_30),
                'courses_enrolled' => intval($user->courses_enrolled),
                'streak_category' => $this->categorize_streak($user_streak)
            );
        }

        // Sort by current streak descending
        usort($streaks, function($a, $b) {
            return $b['current_streak'] <=> $a['current_streak'];
        });

        return $streaks;
    }

    /**
     * Get course-specific retention analysis
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_course_retention() {
        global $wpdb;

        $course_retention = $wpdb->get_results("
            SELECT
                p.post_title as course_name,
                COUNT(DISTINCT ca.user_id) as total_enrolled,
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.user_id END) as total_completed,
                ROUND((COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) / COUNT(ca.id)) * 100, 2) as completion_rate,

                -- 1-week retention: active after 7 days / enrolled
                ROUND((COUNT(CASE WHEN DATEDIFF(ca.last_access_date, ca.enrollment_date) >= 7 AND ca.status IN ('in_progress', 'completed') THEN 1 END) /
                       COUNT(ca.id)) * 100, 2) as week_1_retention,

                -- 2-week retention: active after 14 days / enrolled
                ROUND((COUNT(CASE WHEN DATEDIFF(ca.last_access_date, ca.enrollment_date) >= 14 AND ca.status IN ('in_progress', 'completed') THEN 1 END) /
                       COUNT(ca.id)) * 100, 2) as week_2_retention,

                -- Drop-off rate: enrolled but not active in last 30 days
                ROUND((COUNT(CASE WHEN ca.last_access_date < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) /
                       COUNT(ca.id)) * 100, 2) as dropout_rate

            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON p.ID = ca.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title
            HAVING total_enrolled > 5  -- Only courses with meaningful data
            ORDER BY total_enrolled DESC
            LIMIT 20
        ");

        return array_map(function($course) {
            return array(
                'course_name' => $course->course_name,
                'total_enrolled' => intval($course->total_enrolled),
                'total_completed' => intval($course->total_completed),
                'completion_rate' => floatval($course->completion_rate),
                'week_1_retention' => floatval($course->week_1_retention),
                'week_2_retention' => floatval($course->week_2_retention),
                'dropout_rate' => floatval($course->dropout_rate),
                'retention_health' => $this->calculate_course_retention_health($course)
            );
        }, $course_retention);
    }

    /**
     * Get churn prediction analysis
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_churn_prediction() {
        global $wpdb;

        // Identify users showing early warning signs of churn
        $potential_churners = $wpdb->get_results("
            SELECT DISTINCT
                u.ID as user_id,
                u.display_name,
                u.user_email,
                MAX(ca.last_access_date) as last_activity,
                COUNT(ca.id) as enrolled_courses,
                AVG(ca.progress_percentage) as avg_progress_view,

                -- Engagement score calculation
                (CASE
                    WHEN MAX(ca.last_access_date) < DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1
                    ELSE 0
                END +
                CASE
                    WHEN AVG(ca.progress_percentage) < 50 THEN 1
                    ELSE 0
                END +
                CASE
                    WHEN DATEDIFF(NOW(), DATE(u.user_registered)) > 30 AND COUNT(ca.id) < 2 THEN 1
                    ELSE 0
                END) as churn_risk_score

            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            WHERE ca.last_access_date < DATE_SUB(NOW(), INTERVAL 14 DAY)
            AND ca.status = 'in_progress'
            GROUP BY u.ID, u.display_name, u.user_email
            HAVING churn_risk_score >= 1  -- Even minimal risk
            ORDER BY churn_risk_score DESC, last_activity ASC
            LIMIT 20
        ");

        $at_risk_users = array();
        foreach ($potential_churners as $user) {
            $at_risk_users[] = array(
                'user_id' => intval($user->user_id),
                'display_name' => $user->display_name,
                'user_email' => $user->user_email,
                'last_activity' => $user->last_activity,
                'enrolled_courses' => intval($user->enrolled_courses),
                'avg_progress' => round(floatval($user->avg_progress_view), 2),
                'churn_risk_score' => intval($user->churn_risk_score),
                'risk_category' => $this->get_risk_category($user->churn_risk_score),
                'recommended_actions' => $this->get_recommended_actions($user->churn_risk_score)
            );
        }

        return array(
            'potential_churners' => count($at_risk_users),
            'at_risk_users' => $at_risk_users,
            'churn_summary' => $this->get_churn_summary($at_risk_users)
        );
    }

    /**
     * Get at-risk learners based on multiple factors
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_at_risk_learners() {
        global $wpdb;

        // Advanced at-risk detection algorithm
        $at_risk_query = "
            SELECT DISTINCT
                u.ID as user_id,
                u.display_name,
                u.user_email,
                user_registered,

                -- Risk calculation factors
                MAX(ca.last_access_date) as last_activity,
                MIN(ca.enrollment_date) as first_enrollment,
                AVG(ca.progress_percentage) as avg_progress,
                COUNT(ca.id) as courses_enrolled,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as courses_completed,

                -- Risk score calculation (out of 10)
                GREATEST(0, LEAST(10,
                    (CASE WHEN MAX(ca.last_access_date) < DATE_SUB(NOW(), INTERVAL 14 DAY) THEN 3 ELSE 0 END) +
                    (CASE WHEN AVG(ca.progress_percentage) < 30 THEN 2 ELSE 0 END) +
                    (CASE WHEN COUNT(ca.id) > 5 AND COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) = 0 THEN 2 ELSE 0 END) +
                    (CASE WHEN DATEDIFF(NOW(), DATE(u.user_registered)) > 90 AND AVG(ca.progress_percentage) < 50 THEN 1 ELSE 0 END) +
                    (CASE WHEN MAX(ca.last_access_date) IS NULL THEN 2 ELSE 0 END)
                )) as risk_score

            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            GROUP BY u.ID, u.display_name, u.user_email, u.user_registered
            HAVING avg_progress IS NOT NULL  -- Must have course data
            ORDER BY risk_score DESC
            LIMIT 50
        ";

        $risk_query = $wpdb->get_results($at_risk_query);

        $at_risk_learners = array();
        foreach ($risk_query as $learner) {
            if (intval($learner->risk_score) >= 3) { // Moderate to high risk
                $at_risk_learners[] = array(
                    'user_id' => intval($learner->user_id),
                    'display_name' => $learner->display_name,
                    'user_email' => $learner->user_email,
                    'enrollment_date' => $learner->user_registered,
                    'last_activity' => $learner->last_activity,
                    'days_since_activity' => $learner->last_activity ?
                        max(0, floor((time() - strtotime($learner->last_activity)) / (60 * 60 * 24))) : 0,
                    'first_enrollment' => $learner->first_enrollment,
                    'courses_enrolled' => intval($learner->courses_enrolled),
                    'courses_completed' => intval($learner->courses_completed),
                    'avg_progress' => round(floatval($learner->avg_progress), 2),
                    'risk_score' => intval($learner->risk_score),
                    'risk_level' => $this->get_risk_level($learner->risk_score),
                    'predicted_completion_rate' => $this->calculate_completion_likelihood($learner),
                    'intervention_priority' => $this->get_intervention_priority($learner->risk_score, $learner)
                );
            }
        }

        return array(
            'total_at_risk' => count($at_risk_learners),
            'learners' => $at_risk_learners,
            'high_priority_count' => count(array_filter($at_risk_learners, function($l) {
                return $l['risk_level'] === 'High' || $l['risk_level'] === 'Critical';
            }))
        );
    }

    /**
     * Get retention trends over time
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_retention_trends() {
        global $wpdb;

        $trends = array();

        // Get retention data for the last 12 weeks
        for ($i = 11; $i >= 0; $i--) {
            $period_start = date('Y-m-d', strtotime("-$i weeks"));
            $period_end = date('Y-m-d', strtotime("-" . ($i - 1) . " weeks"));

            $cohort_size = $this->get_active_users_in_period($period_start, $period_end, 7);
            $retained_count = $this->get_retained_users($cohort_size, 30, $period_start, $period_end);

            $trends[] = array(
                'period' => date('M j', strtotime("-$i weeks")),
                'period_start' => $period_start,
                'cohort_size' => $cohort_size,
                'retained_users' => $retained_count,
                'retention_rate' => $cohort_size > 0 ? round(($retained_count / $cohort_size) * 100, 2) : 0
            );
        }

        return array(
            'weekly_trends' => $trends,
            'average_retention' => $this->calculate_average_retention($trends),
            'retention_trend' => $this->calculate_retention_trend($trends)
        );
    }

    // Helper methods
    private function get_active_users_in_period($start_date, $end_date, $active_days = 1) {
        global $wpdb;
        return intval($wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key = 'last_login'
            AND DATE(um.meta_value) BETWEEN %s AND %s
        ", $start_date, $end_date)));
    }

    private function get_retained_users($cohort_size, $retention_days, $cohort_start = null, $cohort_end = null) {
        if (!$cohort_start) {
            $cohort_start = date('Y-m-d', strtotime("-{$retention_days} days"));
            $cohort_end = $cohort_start;
        }

        $retention_date = date('Y-m-d', strtotime("{$cohort_start} +{$retention_days} days"));

        global $wpdb;
        return intval($wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um_init ON u.ID = um_init.user_id
            WHERE um_init.meta_key = 'last_login'
            AND DATE(um_init.meta_value) BETWEEN %s AND %s
            AND EXISTS (
                SELECT 1 FROM {$wpdb->usermeta} um_retention
                WHERE um_retention.user_id = u.ID
                AND um_retention.meta_key = 'last_login'
                AND DATE(um_retention.meta_value) = %s
            )
        ", $cohort_start, $cohort_end, $retention_date)));
    }

    private function calculate_user_streak($user_id) {
        global $wpdb;

        // Calculate current active streak based on consecutive days of activity
        $daily_activity = $wpdb->get_results($wpdb->prepare("
            SELECT DISTINCT DATE(created_at) as activity_date
            FROM {$wpdb->prefix}ler_user_events
            WHERE user_id = %d
            AND event_type IN ('lesson_completed', 'topic_completed', 'quiz_attempt')
            AND created_at >= DATE_SUB(NOW(), INTERVAL 90 DAY)
            ORDER BY activity_date DESC
        ", $user_id));

        if (empty($daily_activity)) return 0;

        $streak = 0;
        $current_date = date('Y-m-d');

        foreach ($daily_activity as $activity) {
            $activity_date = $activity->activity_date;
            $days_diff = floor((strtotime($current_date) - strtotime($activity_date)) / (60 * 60 * 24));

            // Today or yesterday = streak continues
            if ($days_diff <= 1) {
                $streak++;
                $current_date = date('Y-m-d', strtotime("$activity_date -1 day"));
            } else {
                break; // Streak broken
            }
        }

        return $streak;
    }

    private function calculate_cohort_summary($cohorts) {
        if (empty($cohorts)) return array();

        $summary = array(
            'total_cohorts' => count($cohorts),
            'avg_week_1_retention' => 0,
            'avg_week_4_retention' => 0,
            'avg_month_3_retention' => 0,
            'best_performing_cohort' => null,
            'worst_performing_cohort' => null
        );

        $total_week1 = 0;
        $total_week4 = 0;
        $total_month3 = 0;
        $valid_cohorts = 0;

        $best_rate = 0;
        $worst_rate = 100;

        foreach ($cohorts as $cohort) {
            if ($cohort['cohort_size'] > 0) {
                $total_week1 += $cohort['retention_week_1'];
                $total_week4 += $cohort['retention_week_4'];
                $total_month3 += $cohort['retention_month_3'];
                $valid_cohorts++;

                if ($cohort['retention_week_1'] > $best_rate) {
                    $summary['best_performing_cohort'] = $cohort;
                    $best_rate = $cohort['retention_week_1'];
                }

                if ($cohort['retention_week_1'] < $worst_rate) {
                    $summary['worst_performing_cohort'] = $cohort;
                    $worst_rate = $cohort['retention_week_1'];
                }
            }
        }

        if ($valid_cohorts > 0) {
            $summary['avg_week_1_retention'] = round($total_week1 / $valid_cohorts, 2);
            $summary['avg_week_4_retention'] = round($total_week4 / $valid_cohorts, 2);
            $summary['avg_month_3_retention'] = round($total_month3 / $valid_cohorts, 2);
        }

        return $summary;
    }

    private function calculate_course_retention_health($course) {
        $health_score = 0;

        // Good retention health factors
        if ($course->week_1_retention >= 70) $health_score += 25;
        else if ($course->week_1_retention >= 50) $health_score += 15;

        if ($course->week_2_retention >= 60) $health_score += 25;
        else if ($course->week_2_retention >= 40) $health_score += 15;

        if ($course->completion_rate >= 60) $health_score += 25;
        else if ($course->completion_rate >= 40) $health_score += 15;

        if ($course->dropout_rate <= 20) $health_score += 25;
        else if ($course->dropout_rate <= 40) $health_score += 15;

        if ($health_score >= 75) return 'Excellent';
        if ($health_score >= 50) return 'Good';
        if ($health_score >= 25) return 'Fair';
        return 'Needs Attention';
    }

    private function get_churn_summary($churn_users) {
        $summary = array(
            'high_risk_count' => 0,
            'medium_risk_count' => 0,
            'low_risk_count' => 0,
            'avg_risk_score' => 0
        );

        foreach ($churn_users as $user) {
            $summary['avg_risk_score'] += $user['churn_risk_score'];

            if ($user['churn_risk_score'] >= 5) {
                $summary['high_risk_count']++;
            } else if ($user['churn_risk_score'] >= 3) {
                $summary['medium_risk_count']++;
            } else {
                $summary['low_risk_count']++;
            }
        }

        if (count($churn_users) > 0) {
            $summary['avg_risk_score'] = round($summary['avg_risk_score'] / count($churn_users), 2);
        }

        return $summary;
    }

    private function get_risk_level($risk_score) {
        if ($risk_score >= 8) return 'Critical';
        if ($risk_score >= 6) return 'High';
        if ($risk_score >= 4) return 'Medium';
        if ($risk_score >= 2) return 'Low';
        return 'Minimal';
    }

    private function get_recommended_actions($risk_score) {
        if ($risk_score >= 8) {
            return array('Immediate email outreach', 'Personal phone call', 'Invite to webinar');
        } else if ($risk_score >= 6) {
            return array('Motivational email campaign', 'Check-in phone call', 'Progress review offer');
        } else if ($risk_score >= 4) {
            return array('Encouragement email', 'Progress update', 'Study tips resources');
        } else {
            return array('Welcome back email', 'New content announcements');
        }
    }

    private function get_intervention_priority($risk_score, $learner) {
        $priority = 'low';
        if ($risk_score >= 8) $priority = 'critical';
        else if ($risk_score >= 6) $priority = 'high';
        else if ($risk_score >= 4) $priority = 'medium';

        return $priority;
    }

    private function calculate_completion_likelihood($learner) {
        // Simple predictive algorithm based on multiple factors
        $score = 0;

        // Factors affecting completion likelihood
        if ($learner->courses_completed > 0) $score += 30; // Has history of completion
        if ($learner->avg_progress > 80) $score += 25; // Good progress
        if ($learner->avg_progress > 50) $score += 15; // Moderate progress
        if ($learner->days_since_activity < 14) $score += 15; // Recently active
        if ($learner->days_since_activity < 30) $score += 10; // Moderately recent
        if ($learner->courses_enrolled < 3) $score += 5; // Focused on fewer courses

        // Risk factors reduce likelihood
        $risk_penalty = intval($learner->risk_score) * 2;
        $score = max(0, $score - $risk_penalty);

        return min(100, $score);
    }

    private function calculate_average_retention($trends) {
        if (empty($trends)) return 0;

        $total_retention = 0;
        $valid_periods = 0;

        foreach ($trends as $trend) {
            if ($trend['cohort_size'] > 0) {
                $total_retention += $trend['retention_rate'];
                $valid_periods++;
            }
        }

        return $valid_periods > 0 ? round($total_retention / $valid_periods, 2) : 0;
    }

    private function calculate_retention_trend($trends) {
        if (count($trends) < 2) return 'insufficient_data';

        $last_three = array_slice($trends, 0, 3);
        $rates = array_map(function($t) { return $t['retention_rate']; }, $last_three);

        $avg_first_half = (array_sum(array_slice($rates, 0, 2)) / 2);
        $avg_second_half = (array_sum(array_slice($rates, 1, 2)) / 2);

        if ($avg_second_half > $avg_first_half + 5) return 'improving';
        if ($avg_second_half < $avg_first_half - 5) return 'declining';
        return 'stable';
    }

    private function get_risk_category($risk_score) {
        if ($risk_score >= 5) return 'High';
        if ($risk_score >= 3) return 'Medium';
        return 'Low';
    }

    private function categorize_streak($streak) {
        if ($streak >= 30) return 'Champion';
        if ($streak >= 14) return 'Consistent';
        if ($streak >= 7) return 'Active';
        if ($streak >= 3) return 'Building';
        return 'Starting';
    }

    private function calculate_popularity_score($content) {
        $score = 0;
        
        // Base score from unique views
        $score += min(50, $content->unique_views * 2);
        
        // Bonus for high engagement time
        if ($content->avg_time_spent > 300) $score += 20; // 5+ minutes
        else if ($content->avg_time_spent > 120) $score += 10; // 2+ minutes
        
        // Recent activity bonus
        $days_since_access = floor((time() - strtotime($content->last_accessed)) / (60 * 60 * 24));
        if ($days_since_access <= 7) $score += 15;
        else if ($days_since_access <= 30) $score += 5;
        
        return min(100, $score);
    }

    /**
     * Get paginated at-risk learners with filtering and sorting
     *
     * @since    1.0.0
     * @param    array $args Query arguments
     * @return   array
     */
    public function get_at_risk_learners_paginated($args = array()) {
        global $wpdb;

        $defaults = array(
            'page' => 1,
            'per_page' => 20,
            'sort_by' => 'risk_score',
            'sort_order' => 'desc',
            'search' => '',
            'risk_level' => '',
            'inactive_days' => '',
        );
        
        $args = wp_parse_args($args, $defaults);
        
        // Build WHERE clauses
        $where_clauses = array('1=1');
        $search_params = array();
        
        // Search filter
        if (!empty($args['search'])) {
            $where_clauses[] = "(u.display_name LIKE %s OR u.user_email LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $search_params[] = $search_term;
            $search_params[] = $search_term;
        }
        
        // Risk level filter
        $risk_level_filter = '';
        if (!empty($args['risk_level'])) {
            switch ($args['risk_level']) {
                case 'high':
                    $risk_level_filter = 'HAVING risk_score >= 7';
                    break;
                case 'medium':
                    $risk_level_filter = 'HAVING risk_score >= 4 AND risk_score < 7';
                    break;
                case 'low':
                    $risk_level_filter = 'HAVING risk_score >= 1 AND risk_score < 4';
                    break;
            }
        } else {
            $risk_level_filter = 'HAVING risk_score >= 1';
        }
        
        // Inactive days filter
        $inactive_days_filter = '';
        if (!empty($args['inactive_days'])) {
            $inactive_days_filter = "AND (MAX(ca.last_access_date) IS NULL OR MAX(ca.last_access_date) < DATE_SUB(NOW(), INTERVAL {$args['inactive_days']} DAY))";
        }
        
        // Sort order validation
        $allowed_sort_columns = array('risk_score', 'days_inactive', 'display_name', 'user_email', 'avg_progress');
        $sort_by = in_array($args['sort_by'], $allowed_sort_columns) ? $args['sort_by'] : 'risk_score';
        $sort_order = in_array(strtoupper($args['sort_order']), array('ASC', 'DESC')) ? strtoupper($args['sort_order']) : 'DESC';
        
        // Handle sort by mapping
        $sort_column = $sort_by;
        if ($sort_by === 'days_inactive') {
            $sort_column = 'days_since_activity';
        }
        
        // Calculate offset
        $offset = ($args['page'] - 1) * $args['per_page'];
        
        // Main query
        $query = "
            SELECT DISTINCT
                u.ID as user_id,
                u.display_name,
                u.user_email,
                u.user_registered,
                MAX(ca.last_access_date) as last_activity,
                MIN(ca.enrollment_date) as first_enrollment,
                AVG(ca.progress_percentage) as avg_progress,
                COUNT(ca.id) as courses_enrolled,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as courses_completed,
                
                -- Risk score calculation (out of 10)
                GREATEST(0, LEAST(10,
                    (CASE WHEN MAX(ca.last_access_date) < DATE_SUB(NOW(), INTERVAL 14 DAY) THEN 3 ELSE 0 END) +
                    (CASE WHEN AVG(ca.progress_percentage) < 30 THEN 2 ELSE 0 END) +
                    (CASE WHEN COUNT(ca.id) > 5 AND COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) = 0 THEN 2 ELSE 0 END) +
                    (CASE WHEN DATEDIFF(NOW(), DATE(u.user_registered)) > 90 AND AVG(ca.progress_percentage) < 50 THEN 1 ELSE 0 END) +
                    (CASE WHEN MAX(ca.last_access_date) IS NULL THEN 2 ELSE 0 END)
                )) as risk_score,
                
                -- Days since activity
                CASE 
                    WHEN MAX(ca.last_access_date) IS NULL THEN 999
                    ELSE DATEDIFF(NOW(), MAX(ca.last_access_date))
                END as days_since_activity
                
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            WHERE " . implode(' AND ', $where_clauses) . "
            {$inactive_days_filter}
            GROUP BY u.ID, u.display_name, u.user_email, u.user_registered
            {$risk_level_filter}
            ORDER BY {$sort_column} {$sort_order}
            LIMIT %d OFFSET %d
        ";
        
        // Prepare query parameters
        $query_params = array_merge($search_params, array($args['per_page'], $offset));
        
        // Execute query
        $results = $wpdb->get_results($wpdb->prepare($query, $query_params));
        
        // Get total count for pagination
        $count_query = "
            SELECT COUNT(*) as total FROM (
                SELECT DISTINCT u.ID
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
                WHERE " . implode(' AND ', $where_clauses) . "
                {$inactive_days_filter}
                GROUP BY u.ID
                {$risk_level_filter}
            ) as counted
        ";
        
        $total_count = $wpdb->get_var($wpdb->prepare($count_query, $search_params));
        
        // Format learners data
        $formatted_learners = array();
        foreach ($results as $learner) {
            $risk_level = $this->get_risk_level($learner->risk_score);
            $avatar_url = get_avatar_url($learner->user_id, array('size' => 48));
            
            $formatted_learners[] = array(
                'user_id' => intval($learner->user_id),
                'display_name' => $learner->display_name,
                'user_email' => $learner->user_email,
                'enrollment_date' => $learner->user_registered,
                'last_activity' => $learner->last_activity,
                'days_since_activity' => intval($learner->days_since_activity),
                'first_enrollment' => $learner->first_enrollment,
                'courses_enrolled' => intval($learner->courses_enrolled),
                'courses_completed' => intval($learner->courses_completed),
                'avg_progress' => round(floatval($learner->avg_progress), 2),
                'risk_score' => intval($learner->risk_score),
                'risk_level' => strtolower($risk_level),
                'avatar_url' => $avatar_url,
            );
        }
        
        // Calculate summary statistics
        $summary = $this->calculate_at_risk_summary($formatted_learners);
        
        // Calculate pagination
        $total_pages = ceil($total_count / $args['per_page']);
        
        return array(
            'learners' => $formatted_learners,
            'total' => intval($total_count),
            'pages' => $total_pages,
            'current_page' => intval($args['page']),
            'per_page' => intval($args['per_page']),
            'summary' => $summary
        );
    }

    /**
     * Get detailed at-risk analysis for a specific learner
     *
     * @since    1.0.0
     * @param    int $user_id User ID
     * @return   array|false
     */
    public function get_learner_at_risk_detail($user_id) {
        global $wpdb;
        
        // Get basic learner info with risk data
        $learner_query = "
            SELECT DISTINCT
                u.ID as user_id,
                u.display_name,
                u.user_email,
                u.user_registered,
                MAX(ca.last_access_date) as last_activity,
                AVG(ca.progress_percentage) as avg_progress,
                COUNT(ca.id) as courses_enrolled,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as courses_completed,
                GREATEST(0, LEAST(10,
                    (CASE WHEN MAX(ca.last_access_date) < DATE_SUB(NOW(), INTERVAL 14 DAY) THEN 3 ELSE 0 END) +
                    (CASE WHEN AVG(ca.progress_percentage) < 30 THEN 2 ELSE 0 END) +
                    (CASE WHEN COUNT(ca.id) > 5 AND COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) = 0 THEN 2 ELSE 0 END) +
                    (CASE WHEN DATEDIFF(NOW(), DATE(u.user_registered)) > 90 AND AVG(ca.progress_percentage) < 50 THEN 1 ELSE 0 END) +
                    (CASE WHEN MAX(ca.last_access_date) IS NULL THEN 2 ELSE 0 END)
                )) as risk_score,
                CASE 
                    WHEN MAX(ca.last_access_date) IS NULL THEN 999
                    ELSE DATEDIFF(NOW(), MAX(ca.last_access_date))
                END as days_since_activity
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            WHERE u.ID = %d
            GROUP BY u.ID, u.display_name, u.user_email, u.user_registered
        ";
        
        $learner = $wpdb->get_row($wpdb->prepare($learner_query, $user_id));
        
        if (!$learner) {
            return false;
        }
        
        $risk_level = $this->get_risk_level($learner->risk_score);
        $avatar_url = get_avatar_url($user_id, array('size' => 64));
        
        // Get course details
        $courses = $this->get_learner_courses_detail($user_id);
        
        // Get risk factors breakdown
        $risk_factors = $this->get_risk_factors_breakdown($learner);
        
        // Get risk score breakdown
        $risk_breakdown = $this->get_risk_score_breakdown($learner);
        
        // Get activity metrics
        $activity_metrics = $this->get_learner_activity_metrics($user_id);
        
        // Get interventions data
        $interventions = $this->get_learner_interventions($user_id);
        
        return array(
            'user_id' => intval($learner->user_id),
            'display_name' => $learner->display_name,
            'user_email' => $learner->user_email,
            'last_activity' => $learner->last_activity,
            'days_since_activity' => intval($learner->days_since_activity),
            'avg_progress' => round(floatval($learner->avg_progress), 2),
            'courses_enrolled' => intval($learner->courses_enrolled),
            'courses_completed' => intval($learner->courses_completed),
            'risk_score' => intval($learner->risk_score),
            'risk_level' => strtolower($risk_level),
            'avatar_url' => $avatar_url,
            'courses' => $courses,
            'risk_factors' => $risk_factors,
            'risk_breakdown' => $risk_breakdown,
            'activity_metrics' => $activity_metrics,
            'interventions' => $interventions
        );
    }

    /**
     * Send bulk interventions to learners
     *
     * @since    1.0.0
     * @param    array $learner_ids Array of user IDs
     * @return   array
     */
    public function send_bulk_interventions($learner_ids) {
        $sent_count = 0;
        $errors = array();
        
        foreach ($learner_ids as $user_id) {
            $user = get_user_by('ID', $user_id);
            if (!$user) {
                $errors[] = "User ID {$user_id} not found";
                continue;
            }
            
            // Send email reminder
            $sent = $this->send_engagement_reminder($user);
            if ($sent) {
                $sent_count++;
                
                // Log intervention
                $this->log_intervention($user_id, 'bulk_reminder', 'Bulk engagement reminder sent');
            } else {
                $errors[] = "Failed to send reminder to {$user->display_name}";
            }
        }
        
        return array(
            'success' => $sent_count > 0,
            'sent_count' => $sent_count,
            'errors' => $errors,
            'message' => $sent_count > 0 ? 
                "Successfully sent {$sent_count} reminders" : 
                'Failed to send any reminders'
        );
    }

    /**
     * Calculate at-risk summary statistics
     *
     * @since    1.0.0
     * @param    array $learners Array of learners
     * @return   array
     */
    private function calculate_at_risk_summary($learners) {
        $high_risk = 0;
        $medium_risk = 0;
        $low_risk = 0;
        
        foreach ($learners as $learner) {
            switch ($learner['risk_level']) {
                case 'high':
                    $high_risk++;
                    break;
                case 'medium':
                    $medium_risk++;
                    break;
                case 'low':
                    $low_risk++;
                    break;
            }
        }
        
        return array(
            'high_risk_count' => $high_risk,
            'medium_risk_count' => $medium_risk,
            'low_risk_count' => $low_risk,
            'total_at_risk' => count($learners)
        );
    }

    /**
     * Get learner courses detail
     *
     * @since    1.0.0
     * @param    int $user_id User ID
     * @return   array
     */
    private function get_learner_courses_detail($user_id) {
        global $wpdb;
        
        $query = "
            SELECT 
                p.ID as course_id,
                p.post_title as title,
                ca.enrollment_date as enrolled_date,
                ca.last_access_date as last_access,
                ca.progress_percentage as progress,
                ca.status
            FROM {$wpdb->prefix}ler_course_analytics ca
            JOIN {$wpdb->posts} p ON ca.course_id = p.ID
            WHERE ca.user_id = %d
            AND p.post_type = 'sfwd-courses'
            ORDER BY ca.enrollment_date DESC
        ";
        
        return $wpdb->get_results($wpdb->prepare($query, $user_id), ARRAY_A);
    }

    /**
     * Get risk factors breakdown for a learner
     *
     * @since    1.0.0
     * @param    object $learner Learner data
     * @return   array
     */
    private function get_risk_factors_breakdown($learner) {
        $factors = array();
        
        if ($learner->days_since_activity > 30) {
            $factors[] = array(
                'icon' => '🚨',
                'description' => 'No activity for over 30 days - Critical engagement issue',
                'severity' => 'high'
            );
        } elseif ($learner->days_since_activity > 14) {
            $factors[] = array(
                'icon' => '⚠️',
                'description' => 'Inactive for ' . $learner->days_since_activity . ' days',
                'severity' => 'medium'
            );
        }
        
        if ($learner->avg_progress < 30) {
            $factors[] = array(
                'icon' => '📉',
                'description' => 'Low average progress (' . round($learner->avg_progress, 1) . '%)',
                'severity' => 'high'
            );
        }
        
        if ($learner->courses_enrolled > 5 && $learner->courses_completed == 0) {
            $factors[] = array(
                'icon' => '📚',
                'description' => 'Multiple enrollments but no completions',
                'severity' => 'medium'
            );
        }
        
        $registration_days = floor((time() - strtotime($learner->user_registered)) / (60 * 60 * 24));
        if ($registration_days > 90 && $learner->avg_progress < 50) {
            $factors[] = array(
                'icon' => '⏰',
                'description' => 'Long-term stagnation (registered ' . $registration_days . ' days ago)',
                'severity' => 'medium'
            );
        }
        
        return $factors;
    }

    /**
     * Get risk score breakdown
     *
     * @since    1.0.0
     * @param    object $learner Learner data
     * @return   array
     */
    private function get_risk_score_breakdown($learner) {
        $breakdown = array();
        
        if ($learner->days_since_activity > 14) {
            $breakdown[] = array(
                'factor' => 'Inactivity (14+ days)',
                'points' => 3
            );
        }
        
        if ($learner->avg_progress < 30) {
            $breakdown[] = array(
                'factor' => 'Low progress (<30%)',
                'points' => 2
            );
        }
        
        if ($learner->courses_enrolled > 5 && $learner->courses_completed == 0) {
            $breakdown[] = array(
                'factor' => 'Multiple enrollments, no completions',
                'points' => 2
            );
        }
        
        $registration_days = floor((time() - strtotime($learner->user_registered)) / (60 * 60 * 24));
        if ($registration_days > 90 && $learner->avg_progress < 50) {
            $breakdown[] = array(
                'factor' => 'Long-term stagnation',
                'points' => 1
            );
        }
        
        if (!$learner->last_activity) {
            $breakdown[] = array(
                'factor' => 'Never accessed courses',
                'points' => 2
            );
        }
        
        return $breakdown;
    }

    /**
     * Get learner activity metrics
     *
     * @since    1.0.0
     * @param    int $user_id User ID
     * @return   array
     */
    private function get_learner_activity_metrics($user_id) {
        global $wpdb;
        
        // Get login frequency (last 30 days)
        $login_frequency = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*) 
            FROM {$wpdb->prefix}ler_user_sessions 
            WHERE user_id = %d 
            AND session_start >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ", $user_id));
        
        // Get average session time
        $avg_session_time = $wpdb->get_var($wpdb->prepare("
            SELECT AVG(TIMESTAMPDIFF(MINUTE, session_start, session_end)) 
            FROM {$wpdb->prefix}ler_user_sessions 
            WHERE user_id = %d 
            AND session_end IS NOT NULL
        ", $user_id));
        
        // Get interaction rate (placeholder - would need more detailed tracking)
        $interaction_rate = rand(10, 80); // Mock data for now
        
        // Get quiz attempts
        $quiz_attempts = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*) 
            FROM {$wpdb->prefix}ler_quiz_attempts 
            WHERE user_id = %d
        ", $user_id));
        
        return array(
            'login_frequency' => intval($login_frequency) ?: 0,
            'avg_session_time' => round(floatval($avg_session_time), 1) ?: 0,
            'interaction_rate' => $interaction_rate,
            'quiz_attempts' => intval($quiz_attempts) ?: 0
        );
    }

    /**
     * Get learner interventions data
     *
     * @since    1.0.0
     * @param    int $user_id User ID
     * @return   array
     */
    private function get_learner_interventions($user_id) {
        global $wpdb;
        
        // Get recommended actions based on risk factors
        $recommended_actions = array(
            array(
                'type' => 'email_reminder',
                'title' => 'Send Engagement Email',
                'description' => 'Send a personalized re-engagement email',
                'icon' => '📧',
                'priority' => 'high'
            ),
            array(
                'type' => 'schedule_call',
                'title' => 'Schedule Check-in Call',
                'description' => 'Schedule a personal check-in call',
                'icon' => '📞',
                'priority' => 'medium'
            ),
            array(
                'type' => 'assign_mentor',
                'title' => 'Assign Learning Mentor',
                'description' => 'Assign a dedicated learning mentor',
                'icon' => '👥',
                'priority' => 'medium'
            )
        );
        
        // Get communication history
        $communication_history = $wpdb->get_results($wpdb->prepare("
            SELECT 
                intervention_type as type,
                intervention_date as date,
                notes as message,
                status
            FROM {$wpdb->prefix}ler_interventions 
            WHERE user_id = %d 
            ORDER BY intervention_date DESC 
            LIMIT 10
        ", $user_id), ARRAY_A);
        
        return array(
            'user_id' => $user_id,
            'recommended_actions' => $recommended_actions,
            'communication_history' => $communication_history
        );
    }

    /**
     * Send engagement reminder email
     *
     * @since    1.0.0
     * @param    WP_User $user User object
     * @return   bool
     */
    private function send_engagement_reminder($user) {
        $subject = 'We miss you! Continue your learning journey';
        $message = sprintf(
            'Hi %s,\n\nWe noticed you haven\'t been active recently. Your learning progress is important to us.\n\nClick here to continue your courses: %s\n\nBest regards,\nThe Learning Team',
            $user->display_name,
            home_url('/courses/')
        );
        
        return wp_mail($user->user_email, $subject, $message);
    }

    /**
     * Log intervention activity
     *
     * @since    1.0.0
     * @param    int    $user_id User ID
     * @param    string $type Intervention type
     * @param    string $notes Notes
     * @return   bool
     */
    private function log_intervention($user_id, $type, $notes) {
        global $wpdb;
        
        return $wpdb->insert(
            $wpdb->prefix . 'ler_interventions',
            array(
                'user_id' => $user_id,
                'intervention_type' => $type,
                'intervention_date' => current_time('mysql'),
                'notes' => $notes,
                'status' => 'sent'
            ),
            array('%d', '%s', '%s', '%s', '%s')
        );
    }
}