<?php

/**
 * Assessment Analytics Helper Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/utils
 */
class LER_Assessment_Analytics_Helper {

    /**
     * Get real-time quiz statistics
     *
     * @since    1.0.0
     * @param    int    $quiz_id   Quiz ID (optional)
     * @return   array             Quiz statistics
     */
    public static function get_quiz_statistics($quiz_id = null) {
        global $wpdb;

        $where_clause = "";
        $params = array();

        if ($quiz_id) {
            $where_clause = "AND meta_key LIKE %s";
            $params[] = '%quiz_' . $quiz_id . '%';
        }

        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_key, meta_value
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'quiz_%%'
            AND meta_value LIKE '%score%'
            {$where_clause}
        ", $params));

        $total_attempts = 0;
        $total_score = 0;
        $passing_attempts = 0;
        $scores = array();

        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result) && isset($quiz_result['percentage'])) {
                $total_attempts++;
                $score = floatval($quiz_result['percentage']);
                $total_score += $score;
                $scores[] = $score;
                
                // Assume 70% is passing
                if ($score >= 70) {
                    $passing_attempts++;
                }
            }
        }

        if ($total_attempts === 0) {
            return array(
                'total_attempts' => 0,
                'average_score' => 0,
                'passing_rate' => 0,
                'highest_score' => 0,
                'lowest_score' => 0
            );
        }

        return array(
            'total_attempts' => $total_attempts,
            'average_score' => round($total_score / $total_attempts, 1),
            'passing_rate' => round(($passing_attempts / $total_attempts) * 100, 1),
            'highest_score' => max($scores),
            'lowest_score' => min($scores)
        );
    }

    /**
     * Get quiz performance trends
     *
     * @since    1.0.0
     * @param    int    $days_back   Number of days to look back
     * @return   array               Quiz performance trends
     */
    public static function get_quiz_performance_trends($days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d', strtotime("-{$days_back} days"));
        
        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_key, meta_value
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'quiz_%%'
            AND meta_value LIKE '%completed%'
        "));

        $daily_data = array();
        $start_timestamp = strtotime("-{$days_back} days");
        
        for ($i = 0; $i < $days_back; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days", $start_timestamp));
            $daily_data[$date] = array(
                'date' => $date,
                'attempts' => 0,
                'avg_score' => 0,
                'passing_count' => 0,
                'formatted_date' => date('M j', strtotime($date))
            );
        }

        $scores_by_date = array();

        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result) && isset($quiz_result['completed'], $quiz_result['percentage'])) {
                $completion_date = date('Y-m-d', $quiz_result['completed']);
                
                if (isset($daily_data[$completion_date])) {
                    $daily_data[$completion_date]['attempts']++;
                    
                    if (!isset($scores_by_date[$completion_date])) {
                        $scores_by_date[$completion_date] = array();
                    }
                    $scores_by_date[$completion_date][] = floatval($quiz_result['percentage']);
                    
                    if ($quiz_result['percentage'] >= 70) {
                        $daily_data[$completion_date]['passing_count']++;
                    }
                }
            }
        }

        // Calculate average scores
        foreach ($scores_by_date as $date => $scores) {
            if (!empty($scores)) {
                $daily_data[$date]['avg_score'] = round(array_sum($scores) / count($scores), 1);
            }
        }

        return array_values($daily_data);
    }

    /**
     * Get quiz difficulty analysis
     *
     * @since    1.0.0
     * @return   array   Quiz difficulty data
     */
    public static function get_quiz_difficulty_analysis() {
        $quizzes = get_posts(array(
            'post_type' => 'sfwd-quiz',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));

        $quiz_analysis = array();

        foreach ($quizzes as $quiz) {
            $stats = self::get_quiz_statistics($quiz->ID);
            
            // Determine difficulty level based on average score
            $difficulty = 'Medium';
            if ($stats['average_score'] >= 80) {
                $difficulty = 'Easy';
            } elseif ($stats['average_score'] < 60) {
                $difficulty = 'Hard';
            }

            $quiz_analysis[] = array(
                'id' => $quiz->ID,
                'title' => $quiz->post_title,
                'difficulty' => $difficulty,
                'statistics' => $stats
            );
        }

        return $quiz_analysis;
    }

    /**
     * Get learner assessment performance
     *
     * @since    1.0.0
     * @param    int    $user_id   User ID
     * @return   array             Learner assessment data
     */
    public static function get_learner_assessment_performance($user_id) {
        global $wpdb;

        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_key, meta_value
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%'
            AND meta_value LIKE '%score%'
        ", $user_id));

        $assessments = array();
        $total_score = 0;
        $total_attempts = 0;

        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result) && isset($quiz_result['percentage'])) {
                // Extract quiz ID from meta key
                preg_match('/quiz_(\d+)_/', $quiz->meta_key, $matches);
                $quiz_id = isset($matches[1]) ? $matches[1] : 0;
                
                $total_attempts++;
                $total_score += floatval($quiz_result['percentage']);

                $assessments[] = array(
                    'quiz_id' => $quiz_id,
                    'quiz_title' => get_the_title($quiz_id),
                    'score' => $quiz_result['percentage'],
                    'points' => isset($quiz_result['points']) ? $quiz_result['points'] : 0,
                    'total_points' => isset($quiz_result['total_points']) ? $quiz_result['total_points'] : 0,
                    'completed' => isset($quiz_result['completed']) ? date('Y-m-d H:i:s', $quiz_result['completed']) : '',
                    'passed' => $quiz_result['percentage'] >= 70
                );
            }
        }

        return array(
            'assessments' => $assessments,
            'summary' => array(
                'total_attempts' => $total_attempts,
                'average_score' => $total_attempts > 0 ? round($total_score / $total_attempts, 1) : 0,
                'passing_count' => count(array_filter($assessments, function($a) { return $a['passed']; })),
                'passing_rate' => $total_attempts > 0 ? round((count(array_filter($assessments, function($a) { return $a['passed']; })) / $total_attempts) * 100, 1) : 0
            )
        );
    }
}
