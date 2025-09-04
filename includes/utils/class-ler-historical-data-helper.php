<?php

/**
 * Historical Data Helper Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/utils
 */
class LER_Historical_Data_Helper {

    /**
     * Get user enrollment history
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Historical enrollment data
     */
    public static function get_user_enrollment_history($user_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d', strtotime("-{$days_back} days"));
        
        // Get enrollment dates from user meta
        $enrollments = $wpdb->get_results($wpdb->prepare("
            SELECT 
                meta_key,
                meta_value,
                DATE(FROM_UNIXTIME(meta_value)) as enrollment_date
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_%%_access_from'
            AND meta_value > 0
            AND DATE(FROM_UNIXTIME(meta_value)) >= %s
            ORDER BY meta_value ASC
        ", $user_id, $start_date));

        $history = array();
        foreach ($enrollments as $enrollment) {
            // Extract course ID from meta key
            preg_match('/course_(\d+)_access_from/', $enrollment->meta_key, $matches);
            if (isset($matches[1])) {
                $course_id = $matches[1];
                $course_title = get_the_title($course_id);
                
                $history[] = array(
                    'date' => $enrollment->enrollment_date,
                    'course_id' => $course_id,
                    'course_title' => $course_title,
                    'timestamp' => $enrollment->meta_value,
                    'action' => 'enrolled'
                );
            }
        }

        return $history;
    }

    /**
     * Get user completion history
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Historical completion data
     */
    public static function get_user_completion_history($user_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d', strtotime("-{$days_back} days"));
        
        // Get completion dates from user meta
        $completions = $wpdb->get_results($wpdb->prepare("
            SELECT 
                meta_key,
                meta_value,
                DATE(FROM_UNIXTIME(meta_value)) as completion_date
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_completed_%%'
            AND meta_value > 0
            AND DATE(FROM_UNIXTIME(meta_value)) >= %s
            ORDER BY meta_value ASC
        ", $user_id, $start_date));

        $history = array();
        foreach ($completions as $completion) {
            // Extract course ID from meta key
            preg_match('/course_completed_(\d+)/', $completion->meta_key, $matches);
            if (isset($matches[1])) {
                $course_id = $matches[1];
                $course_title = get_the_title($course_id);
                
                $history[] = array(
                    'date' => $completion->completion_date,
                    'course_id' => $course_id,
                    'course_title' => $course_title,
                    'timestamp' => $completion->meta_value,
                    'action' => 'completed'
                );
            }
        }

        return $history;
    }

    /**
     * Get user activity timeline
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Activity timeline
     */
    public static function get_user_activity_timeline($user_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d H:i:s', strtotime("-{$days_back} days"));
        
        // Get activity from LearnDash user activity table
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT 
                activity_type,
                post_id,
                activity_updated,
                activity_completed,
                activity_meta
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_updated >= %s
            ORDER BY activity_updated DESC
            LIMIT 100
        ", $user_id, $start_date));

        $timeline = array();
        foreach ($activities as $activity) {
            $post_title = get_the_title($activity->post_id);
            $meta = maybe_unserialize($activity->activity_meta);
            
            $timeline[] = array(
                'type' => $activity->activity_type,
                'post_id' => $activity->post_id,
                'post_title' => $post_title,
                'updated' => $activity->activity_updated,
                'completed' => $activity->activity_completed,
                'meta' => $meta,
                'formatted_date' => date('M j, Y g:i A', strtotime($activity->activity_updated))
            );
        }

        return $timeline;
    }

    /**
     * Get learner progress trends
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Progress trend data
     */
    public static function get_learner_progress_trends($user_id, $days_back = 30) {
        $enrollments = self::get_user_enrollment_history($user_id, $days_back);
        $completions = self::get_user_completion_history($user_id, $days_back);
        $timeline = self::get_user_activity_timeline($user_id, $days_back);

        // Create daily progress data
        $daily_data = array();
        $start_date = strtotime("-{$days_back} days");
        
        for ($i = 0; $i < $days_back; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days", $start_date));
            $daily_data[$date] = array(
                'date' => $date,
                'enrollments' => 0,
                'completions' => 0,
                'activities' => 0,
                'formatted_date' => date('M j', strtotime($date))
            );
        }

        // Count enrollments by day
        foreach ($enrollments as $enrollment) {
            if (isset($daily_data[$enrollment['date']])) {
                $daily_data[$enrollment['date']]['enrollments']++;
            }
        }

        // Count completions by day
        foreach ($completions as $completion) {
            if (isset($daily_data[$completion['date']])) {
                $daily_data[$completion['date']]['completions']++;
            }
        }

        // Count activities by day
        foreach ($timeline as $activity) {
            $activity_date = date('Y-m-d', strtotime($activity['updated']));
            if (isset($daily_data[$activity_date])) {
                $daily_data[$activity_date]['activities']++;
            }
        }

        return array(
            'daily_trends' => array_values($daily_data),
            'summary' => array(
                'total_enrollments' => count($enrollments),
                'total_completions' => count($completions),
                'total_activities' => count($timeline),
                'period_days' => $days_back
            )
        );
    }

    /**
     * Get quiz performance history
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Quiz performance history
     */
    public static function get_quiz_performance_history($user_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d', strtotime("-{$days_back} days"));
        
        // Get quiz attempts from user meta
        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_key, meta_value
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%'
            AND meta_value LIKE '%score%'
        ", $user_id));

        $history = array();
        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result) && isset($quiz_result['completed'])) {
                $completion_date = date('Y-m-d', $quiz_result['completed']);
                
                if ($completion_date >= $start_date) {
                    // Extract quiz ID from meta key
                    preg_match('/quiz_(\d+)_/', $quiz->meta_key, $matches);
                    $quiz_id = isset($matches[1]) ? $matches[1] : 0;
                    
                    $history[] = array(
                        'quiz_id' => $quiz_id,
                        'quiz_title' => get_the_title($quiz_id),
                        'score' => isset($quiz_result['score']) ? $quiz_result['score'] : 0,
                        'percentage' => isset($quiz_result['percentage']) ? $quiz_result['percentage'] : 0,
                        'points' => isset($quiz_result['points']) ? $quiz_result['points'] : 0,
                        'total_points' => isset($quiz_result['total_points']) ? $quiz_result['total_points'] : 0,
                        'completed_date' => $completion_date,
                        'timestamp' => $quiz_result['completed']
                    );
                }
            }
        }

        // Sort by completion date
        usort($history, function($a, $b) {
            return strtotime($a['completed_date']) - strtotime($b['completed_date']);
        });

        return $history;
    }

    /**
     * Get course engagement metrics over time
     *
     * @since    1.0.0
     * @param    int    $course_id   Course ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Course engagement history
     */
    public static function get_course_engagement_history($course_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d H:i:s', strtotime("-{$days_back} days"));
        
        // Get course activity
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DATE(activity_updated) as activity_date,
                COUNT(DISTINCT user_id) as unique_users,
                COUNT(*) as total_activities,
                AVG(CASE WHEN activity_completed > 0 THEN activity_completed END) as avg_completion_time
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE post_id = %d
            AND activity_updated >= %s
            GROUP BY DATE(activity_updated)
            ORDER BY activity_date ASC
        ", $course_id, $start_date));

        $daily_data = array();
        $start_timestamp = strtotime("-{$days_back} days");
        
        for ($i = 0; $i < $days_back; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days", $start_timestamp));
            $daily_data[$date] = array(
                'date' => $date,
                'unique_users' => 0,
                'total_activities' => 0,
                'avg_completion_time' => 0,
                'formatted_date' => date('M j', strtotime($date))
            );
        }

        // Fill with actual data
        foreach ($activities as $activity) {
            if (isset($daily_data[$activity->activity_date])) {
                $daily_data[$activity->activity_date] = array(
                    'date' => $activity->activity_date,
                    'unique_users' => intval($activity->unique_users),
                    'total_activities' => intval($activity->total_activities),
                    'avg_completion_time' => round(floatval($activity->avg_completion_time), 2),
                    'formatted_date' => date('M j', strtotime($activity->activity_date))
                );
            }
        }

        return array_values($daily_data);
    }
}
