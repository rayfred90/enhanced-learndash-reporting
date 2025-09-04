<?php

/**
 * Assessment Analytics Class
 *
 * Handles analytics for quizzes, tests, and assessments.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Assessment_Analytics {

    /**
     * Get overall assessments analytics data
     *
     * @since    1.0.0
     * @return   array    Array of assessment analytics data
     */
    public function get_assessments_overview() {
        global $wpdb;

        $data = array(
            'total_quizzes' => 0,
            'total_attempts' => 0,
            'avg_score' => 0,
            'pass_rate' => 0,
            'completion_rate' => 0,
            'avg_completion_time' => 0,
            'question_types' => array(),
            'difficulty_distribution' => array(),
            'performance_trends' => array(),
            'top_performers' => array(),
            'needs_attention' => array()
        );

        // Get total quiz count
        $total_quizzes = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->posts}
            WHERE post_type = 'sfwd-quiz'
            AND post_status = 'publish'
        ");
        $data['total_quizzes'] = intval($total_quizzes);

        // Get assessment analytics from LearnDash quiz attempts
        $assessment_data = $wpdb->get_results("
            SELECT
                COUNT(*) as total_attempts,
                AVG(CAST(JSON_EXTRACT(statistic_data, '$.score') AS DECIMAL(5,2))) as avg_score,
                AVG(CAST(JSON_EXTRACT(statistic_data, '$.timespent') AS UNSIGNED)) as avg_completion_time
            FROM {$wpdb->prefix}learndash_user_activity_meta
            WHERE activity_meta_key = 'steps'
            AND activity_meta_value LIKE '%quiz%'
        ");

        if ($assessment_data) {
            $row = $assessment_data[0];
            $data['total_attempts'] = intval($row->total_attempts);
            $data['avg_score'] = round(floatval($row->avg_score), 1);
            $data['pass_rate'] = floatval($row->pass_rate);
            $data['completion_rate'] = floatval($row->completion_rate);
            $data['avg_completion_time'] = round(floatval($row->avg_completion_time), 1);
        }

        // Get question types distribution from LearnDash questions
        $question_types = $wpdb->get_results("
            SELECT
                pm.meta_value as question_type,
                COUNT(*) as count
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type = 'sfwd-question'
            AND p.post_status = 'publish'
            AND pm.meta_key = '_question_type'
            GROUP BY pm.meta_value
            ORDER BY count DESC
            LIMIT 10
        ");

        $data['question_types'] = array_map(function($row) {
            return array(
                'type' => $row->question_type,
                'count' => intval($row->count)
            );
        }, $question_types);

        // Get performance trends from LearnDash activity
        $performance_trends = $wpdb->get_results("
            SELECT
                DATE_FORMAT(activity_updated, '%Y-%m') as month,
                AVG(CAST(JSON_EXTRACT(activity_meta_value, '$.score') AS DECIMAL(5,2))) as avg_score,
                COUNT(*) as attempts
            FROM {$wpdb->prefix}learndash_user_activity la
            LEFT JOIN {$wpdb->prefix}learndash_user_activity_meta lam ON la.activity_id = lam.activity_id
            WHERE la.activity_type = 'quiz'
            AND lam.activity_meta_key = 'score'
            AND la.activity_updated >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(la.activity_updated, '%Y-%m')
            ORDER BY month ASC
        ");

        $data['performance_trends'] = array_map(function($row) {
            return array(
                'month' => $row->month,
                'avg_score' => round(floatval($row->avg_score), 1),
                'attempts' => intval($row->attempts)
            );
        }, $performance_trends);

        // Get top performing users from LearnDash quiz scores
        $top_performers = $wpdb->get_results("
            SELECT
                u.display_name,
                COUNT(*) as attempts,
                AVG(CAST(um.meta_value AS DECIMAL(5,2))) as avg_score,
                MAX(CAST(um.meta_value AS DECIMAL(5,2))) as highest_score
            FROM {$wpdb->usermeta} um
            LEFT JOIN {$wpdb->users} u ON um.user_id = u.ID
            WHERE um.meta_key LIKE 'quiz_%_score'
            AND um.meta_value != ''
            AND CAST(um.meta_value AS DECIMAL(5,2)) > 0
            GROUP BY um.user_id, u.display_name
            ORDER BY avg_score DESC
            LIMIT 10
        ");

        $data['top_performers'] = array_map(function($row) {
            return array(
                'name' => $row->display_name,
                'attempts' => intval($row->attempts),
                'avg_score' => round(floatval($row->avg_score), 1),
                'highest_score' => round(floatval($row->highest_score), 1)
            );
        }, $top_performers);

        // Get quizzes that need attention (low average scores)
        $needs_attention = $wpdb->get_results("
            SELECT
                p.post_title as quiz_title,
                COUNT(*) as attempts,
                AVG(CAST(um.meta_value AS DECIMAL(5,2))) as avg_score,
                quiz_pass.meta_value as passing_score
            FROM {$wpdb->usermeta} um
            LEFT JOIN {$wpdb->posts} p ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 5), '_score', 1) = p.ID
            LEFT JOIN {$wpdb->postmeta} quiz_pass ON p.ID = quiz_pass.post_id AND quiz_pass.meta_key = '_passingpercentage'
            WHERE um.meta_key LIKE 'quiz_%_score'
            AND um.meta_value != ''
            AND CAST(um.meta_value AS DECIMAL(5,2)) > 0
            AND p.post_type = 'sfwd-quiz'
            GROUP BY p.ID, p.post_title, quiz_pass.meta_value
            HAVING avg_score < COALESCE(CAST(quiz_pass.meta_value AS DECIMAL(5,2)), 70)
            ORDER BY avg_score ASC
            LIMIT 5
        ");

        $data['needs_attention'] = array_map(function($row) {
            return array(
                'title' => $row->quiz_title,
                'attempts' => intval($row->attempts),
                'avg_score' => round(floatval($row->avg_score), 1),
                'pass_rate' => floatval($row->pass_rate)
            );
        }, $needs_attention);

        return $data;
    }

    /**
     * Get detailed quiz performance
     *
     * @since    1.0.0
     * @param    int    $quiz_id    The quiz ID
     * @return   array  Quiz performance data
     */
    public function get_quiz_detailed_performance($quiz_id) {
        global $wpdb;

        $data = array(
            'quiz_info' => array(),
            'attempts_overview' => array(),
            'score_distribution' => array(),
            'question_analysis' => array(),
            'time_analysis' => array(),
            'retry_patterns' => array()
        );

        // Get quiz basic information
        $quiz_info = $wpdb->get_row($wpdb->prepare("
            SELECT
                p.ID,
                p.post_title,
                pm.meta_value as passing_score
            FROM {$wpdb->posts} p
            LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_ld_quiz_passing_score'
            WHERE p.ID = %d
        ", $quiz_id));

        if ($quiz_info) {
            $data['quiz_info'] = array(
                'id' => intval($quiz_info->ID),
                'title' => $quiz_info->post_title,
                'passing_score' => intval($quiz_info->passing_score) ?: 0
            );
        }

        // Get attempts overview
        $attempts_overview = $wpdb->get_row($wpdb->prepare("
            SELECT
                COUNT(*) as total_attempts,
                AVG(score) as avg_score,
                MIN(score) as min_score,
                MAX(score) as max_score,
                ROUND((SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as pass_rate,
                AVG(time_spent_minutes) as avg_time
            FROM {$wpdb->prefix}ler_quiz_analytics
            WHERE quiz_id = %d AND completed_at IS NOT NULL
        ", $quiz_id));

        if ($attempts_overview) {
            $data['attempts_overview'] = array(
                'total_attempts' => intval($attempts_overview->total_attempts),
                'avg_score' => round(floatval($attempts_overview->avg_score), 1),
                'min_score' => round(floatval($attempts_overview->min_score), 1),
                'max_score' => round(floatval($attempts_overview->max_score), 1),
                'pass_rate' => floatval($attempts_overview->pass_rate),
                'avg_time' => round(floatval($attempts_overview->avg_time), 1)
            );
        }

        // Get score distribution
        $score_distribution = $wpdb->get_results($wpdb->prepare("
            SELECT
                CASE
                    WHEN score >= 90 THEN '90-100'
                    WHEN score >= 80 THEN '80-89'
                    WHEN score >= 70 THEN '70-79'
                    WHEN score >= 60 THEN '60-69'
                    WHEN score >= 50 THEN '50-59'
                    ELSE '0-49'
                END as range,
                COUNT(*) as count
            FROM {$wpdb->prefix}ler_quiz_analytics
            WHERE quiz_id = %d AND score IS NOT NULL
            GROUP BY range
            ORDER BY range DESC
        ", $quiz_id));

        $data['score_distribution'] = array_map(function($row) {
            return array(
                'range' => $row->range,
                'count' => intval($row->count)
            );
        }, $score_distribution);

        return $data;
    }

    /**
     * Get assessment trends over time
     *
     * @since    1.0.0
     * @param    string $period    Time period (30days, 90days, 1year)
     * @return   array  Trend data
     */
    public function get_assessment_trends($period = '30days') {
        global $wpdb;

        $days = $this->get_days_from_period($period);
        $date_from = date('Y-m-d', strtotime("-{$days} days"));

        $trends = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE_FORMAT(completed_at, '%Y-%m-%d') as date,
                COUNT(*) as attempts,
                AVG(score) as avg_score,
                ROUND((SUM(CASE WHEN passed = 1 THEN 1 ELSE 0 END) / COUNT(*)) * 100, 1) as pass_rate
            FROM {$wpdb->prefix}ler_quiz_analytics
            WHERE completed_at >= %s AND completed_at IS NOT NULL
            GROUP BY DATE_FORMAT(completed_at, '%Y-%m-%d')
            ORDER BY date ASC
        ", $date_from));

        return array_map(function($row) {
            return array(
                'date' => $row->date,
                'attempts' => intval($row->attempts),
                'avg_score' => round(floatval($row->avg_score), 1),
                'pass_rate' => floatval($row->pass_rate)
            );
        }, $trends);
    }

    /**
     * Convert period string to number of days
     *
     * @since    1.0.0
     * @param    string $period    Period string
     * @return   int    Number of days
     */
    private function get_days_from_period($period) {
        switch ($period) {
            case '7days':
                return 7;
            case '30days':
                return 30;
            case '90days':
                return 90;
            case '1year':
                return 365;
            default:
                return 30;
        }
    }
}