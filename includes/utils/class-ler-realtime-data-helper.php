<?php

/**
 * Real-time LearnDash Data Helper Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/utils
 */
class LER_Realtime_Data_Helper {

    /**
     * Get real-time course enrollment count for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   int              Number of enrolled courses
     */
    public static function get_user_enrolled_courses_count($user_id) {
        if (!function_exists('learndash_user_get_enrolled_courses')) {
            return 0;
        }

        $enrolled_courses = learndash_user_get_enrolled_courses($user_id);
        return is_array($enrolled_courses) ? count($enrolled_courses) : 0;
    }

    /**
     * Get real-time course completion count for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   int              Number of completed courses
     */
    public static function get_user_completed_courses_count($user_id) {
        global $wpdb;

        // Query completed courses from user meta
        $completed_count = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_completed_%'
            AND meta_value != ''
        ", $user_id));

        return intval($completed_count);
    }

    /**
     * Get real-time completion rate for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   float            Completion rate percentage
     */
    public static function get_user_completion_rate($user_id) {
        $enrolled = self::get_user_enrolled_courses_count($user_id);
        $completed = self::get_user_completed_courses_count($user_id);

        if ($enrolled == 0) {
            return 0;
        }

        return round(($completed / $enrolled) * 100, 1);
    }

    /**
     * Get real-time total time spent by user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   int              Time spent in minutes
     */
    public static function get_user_total_time_spent($user_id) {
        global $wpdb;

        // Get time from LearnDash user activity
        $total_time = $wpdb->get_var($wpdb->prepare("
            SELECT SUM(activity_completed)
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_type IN ('lesson', 'topic')
            AND activity_completed > 0
        ", $user_id));

        // Convert from seconds to minutes (LearnDash stores in seconds)
        return $total_time ? round($total_time / 60) : 0;
    }

    /**
     * Get real-time average quiz score for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   float            Average quiz score percentage
     */
    public static function get_user_avg_quiz_score($user_id) {
        global $wpdb;

        // Get quiz attempts from user meta
        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_value
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%'
            AND meta_value LIKE '%score%'
        ", $user_id));

        if (empty($quiz_data)) {
            return 0;
        }

        $total_score = 0;
        $count = 0;

        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result) && isset($quiz_result['percentage'])) {
                $total_score += floatval($quiz_result['percentage']);
                $count++;
            }
        }

        return $count > 0 ? round($total_score / $count, 1) : 0;
    }

    /**
     * Get real-time last login time for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   string           Last login timestamp
     */
    public static function get_user_last_login($user_id) {
        $last_login = get_user_meta($user_id, 'last_login', true);
        
        if (!$last_login) {
            // Fallback to last activity
            global $wpdb;
            $last_activity = $wpdb->get_var($wpdb->prepare("
                SELECT MAX(activity_updated)
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE user_id = %d
            ", $user_id));
            
            return $last_activity ?: '';
        }

        return $last_login;
    }

    /**
     * Get real-time last course access for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @return   string           Last course access timestamp
     */
    public static function get_user_last_course_access($user_id) {
        global $wpdb;

        $last_access = $wpdb->get_var($wpdb->prepare("
            SELECT MAX(activity_updated)
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_type = 'course'
        ", $user_id));

        return $last_access ?: '';
    }

    /**
     * Get real-time course progress for a user
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @param    int    $course_id  Course ID
     * @return   array              Course progress data
     */
    public static function get_user_course_progress($user_id, $course_id) {
        if (!function_exists('learndash_user_get_course_progress')) {
            return array(
                'percentage' => 0,
                'completed' => 0,
                'total' => 0
            );
        }

        $progress = learndash_user_get_course_progress($user_id, $course_id);
        
        return array(
            'percentage' => isset($progress['percentage']) ? $progress['percentage'] : 0,
            'completed' => isset($progress['completed']) ? $progress['completed'] : 0,
            'total' => isset($progress['total']) ? $progress['total'] : 0
        );
    }

    /**
     * Check if user has completed a course (real-time)
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @param    int    $course_id  Course ID
     * @return   bool               True if completed
     */
    public static function is_course_completed($user_id, $course_id) {
        if (!function_exists('learndash_course_completed')) {
            return false;
        }

        return learndash_course_completed($user_id, $course_id);
    }

    /**
     * Get real-time enrollment date for user and course
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @param    int    $course_id  Course ID
     * @return   string             Enrollment date
     */
    public static function get_course_enrollment_date($user_id, $course_id) {
        $enrollment_timestamp = get_user_meta($user_id, 'course_' . $course_id . '_access_from', true);
        
        if ($enrollment_timestamp) {
            return date('Y-m-d H:i:s', $enrollment_timestamp);
        }

        return '';
    }

    /**
     * Get all enrolled users for a course (real-time)
     *
     * @since    1.0.0
     * @param    int    $course_id  Course ID
     * @return   array              Array of user IDs
     */
    public static function get_course_enrolled_users($course_id) {
        if (!function_exists('learndash_get_users_for_course')) {
            return array();
        }

        $enrolled_users = learndash_get_users_for_course($course_id);
        return is_array($enrolled_users) ? $enrolled_users : array();
    }

    /**
     * Get real-time quiz attempts for a user
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     * @param    int    $quiz_id  Quiz ID (optional)
     * @return   array            Quiz attempt data
     */
    public static function get_user_quiz_attempts($user_id, $quiz_id = null) {
        global $wpdb;

        $where_clause = "WHERE user_id = %d AND meta_key LIKE 'quiz_%'";
        $params = array($user_id);

        if ($quiz_id) {
            $where_clause .= " AND meta_key LIKE %s";
            $params[] = '%quiz_' . $quiz_id . '%';
        }

        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT meta_key, meta_value
            FROM {$wpdb->usermeta}
            {$where_clause}
        ", $params));

        $attempts = array();
        foreach ($quiz_data as $quiz) {
            $quiz_result = maybe_unserialize($quiz->meta_value);
            if (is_array($quiz_result)) {
                $attempts[] = $quiz_result;
            }
        }

        return $attempts;
    }

    /**
     * Update user login time
     *
     * @since    1.0.0
     * @param    int    $user_id  User ID
     */
    public static function update_user_last_login($user_id) {
        update_user_meta($user_id, 'last_login', current_time('mysql'));
    }
}
