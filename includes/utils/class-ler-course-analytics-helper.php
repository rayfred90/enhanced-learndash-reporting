<?php

/**
 * Course Analytics Helper Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/utils
 */
class LER_Course_Analytics_Helper {

    /**
     * Get real-time course enrollment data
     *
     * @since    1.0.0
     * @param    int    $course_id   Course ID
     * @return   array               Course enrollment data
     */
    public static function get_course_enrollment_data($course_id) {
        if (!function_exists('learndash_get_users_for_course')) {
            return array(
                'total_enrolled' => 0,
                'active_learners' => 0,
                'completed_count' => 0,
                'completion_rate' => 0
            );
        }

        $enrolled_users = learndash_get_users_for_course($course_id);
        $total_enrolled = is_array($enrolled_users) ? count($enrolled_users) : 0;
        
        if ($total_enrolled === 0) {
            return array(
                'total_enrolled' => 0,
                'active_learners' => 0,
                'completed_count' => 0,
                'completion_rate' => 0
            );
        }

        $completed_count = 0;
        $active_learners = 0;
        $thirty_days_ago = strtotime('-30 days');

        foreach ($enrolled_users as $user_id) {
            // Check completion
            if (function_exists('learndash_course_completed') && learndash_course_completed($user_id, $course_id)) {
                $completed_count++;
            }

            // Check if active (accessed in last 30 days)
            $last_access = LER_Realtime_Data_Helper::get_user_last_course_access($user_id);
            if ($last_access && strtotime($last_access) > $thirty_days_ago) {
                $active_learners++;
            }
        }

        return array(
            'total_enrolled' => $total_enrolled,
            'active_learners' => $active_learners,
            'completed_count' => $completed_count,
            'completion_rate' => $total_enrolled > 0 ? round(($completed_count / $total_enrolled) * 100, 1) : 0
        );
    }

    /**
     * Get course performance metrics
     *
     * @since    1.0.0
     * @param    int    $course_id   Course ID
     * @return   array               Course performance data
     */
    public static function get_course_performance_metrics($course_id) {
        global $wpdb;

        // Get course activities
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT 
                user_id,
                activity_type,
                activity_updated,
                activity_completed
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE post_id = %d
            AND activity_updated >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ", $course_id));

        $total_time_spent = 0;
        $lesson_completions = 0;
        $unique_users = array();

        foreach ($activities as $activity) {
            $unique_users[$activity->user_id] = true;
            
            if ($activity->activity_type === 'lesson' && $activity->activity_completed > 0) {
                $lesson_completions++;
                $total_time_spent += $activity->activity_completed;
            }
        }

        $avg_time_per_lesson = $lesson_completions > 0 ? round($total_time_spent / $lesson_completions / 60, 1) : 0;

        return array(
            'unique_active_users' => count($unique_users),
            'total_lesson_completions' => $lesson_completions,
            'avg_time_per_lesson' => $avg_time_per_lesson,
            'total_activities' => count($activities)
        );
    }

    /**
     * Get top performing courses
     *
     * @since    1.0.0
     * @param    int    $limit   Number of courses to return
     * @return   array           Top performing courses
     */
    public static function get_top_performing_courses($limit = 10) {
        $courses = get_posts(array(
            'post_type' => 'sfwd-courses',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        ));

        $course_stats = array();

        foreach ($courses as $course) {
            $enrollment_data = self::get_course_enrollment_data($course->ID);
            $performance_data = self::get_course_performance_metrics($course->ID);

            // Calculate performance score
            $performance_score = 
                ($enrollment_data['completion_rate'] * 0.4) +
                ($enrollment_data['total_enrolled'] > 0 ? ($enrollment_data['active_learners'] / $enrollment_data['total_enrolled']) * 100 * 0.3 : 0) +
                (min($performance_data['total_activities'] / 10, 10) * 0.3);

            $course_stats[] = array(
                'id' => $course->ID,
                'title' => $course->post_title,
                'enrollment_data' => $enrollment_data,
                'performance_data' => $performance_data,
                'performance_score' => round($performance_score, 1)
            );
        }

        // Sort by performance score
        usort($course_stats, function($a, $b) {
            return $b['performance_score'] <=> $a['performance_score'];
        });

        return array_slice($course_stats, 0, $limit);
    }

    /**
     * Get course completion trends over time
     *
     * @since    1.0.0
     * @param    int    $course_id   Course ID
     * @param    int    $days_back   Number of days to look back
     * @return   array               Completion trends
     */
    public static function get_course_completion_trends($course_id, $days_back = 30) {
        global $wpdb;

        $start_date = date('Y-m-d', strtotime("-{$days_back} days"));
        
        // Get completion data from user meta
        $completions = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DATE(FROM_UNIXTIME(meta_value)) as completion_date,
                COUNT(*) as completions
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
            AND meta_value > 0
            AND DATE(FROM_UNIXTIME(meta_value)) >= %s
            GROUP BY DATE(FROM_UNIXTIME(meta_value))
            ORDER BY completion_date ASC
        ", 'course_completed_' . $course_id, $start_date));

        // Fill in missing dates
        $daily_data = array();
        $start_timestamp = strtotime("-{$days_back} days");
        
        for ($i = 0; $i < $days_back; $i++) {
            $date = date('Y-m-d', strtotime("+{$i} days", $start_timestamp));
            $daily_data[$date] = array(
                'date' => $date,
                'completions' => 0,
                'formatted_date' => date('M j', strtotime($date))
            );
        }

        // Fill with actual data
        foreach ($completions as $completion) {
            if (isset($daily_data[$completion->completion_date])) {
                $daily_data[$completion->completion_date]['completions'] = intval($completion->completions);
            }
        }

        return array_values($daily_data);
    }
}
