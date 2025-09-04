<?php

/**
 * Learner Data Object for LER plugin (inspired by Users Insights approach)
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/query
 */
class LER_Learner {

    public $ID = 0;
    public $username = '';
    public $email = '';
    public $name = '';
    public $registered = '';
    public $courses_enrolled = 0;
    public $courses_completed = 0;
    public $completion_rate = 0;
    public $total_time_spent = 0;
    public $avg_quiz_score = 0;
    public $last_login = '';
    public $last_course_access = '';
    public $avatar = '';
    public $detailed_data = array();

    public function __construct($data) {
        $this->set_learner_data_from_db($data);
    }

    /**
     * Set learner data from database result
     *
     * @since    1.0.0
     * @param    object  $data  Database result object
     */
    protected function set_learner_data_from_db($data) {
        if (!$data) return;

        // Basic user data
        $this->ID = intval($data->ID ?? 0);
        $this->username = $data->user_login ?? '';
        $this->email = $data->user_email ?? '';
        $this->name = $data->display_name ?? '';
        $this->registered = $data->user_registered ?? '';

        // Analytics data
        $this->courses_enrolled = intval($data->courses_enrolled ?? 0);
        $this->courses_completed = intval($data->courses_completed ?? 0);
        $this->completion_rate = floatval($data->completion_rate ?? 0);
        $this->total_time_spent = floatval($data->total_time_spent ?? 0);
        $this->avg_quiz_score = floatval($data->avg_quiz_score ?? 0);
        $this->last_login = $data->last_login ?? '';
        $this->last_course_access = $data->last_course_access ?? '';

        // Set avatar
        $this->avatar = get_avatar_url($this->ID, array('size' => 64));

        // Format data for display
        $this->format_display_data();
    }

    /**
     * Format data for display
     *
     * @since    1.0.0
     */
    protected function format_display_data() {
        // Format time spent
        if ($this->total_time_spent > 0) {
            $hours = floor($this->total_time_spent / 60);
            $minutes = $this->total_time_spent % 60;
            $this->total_time_spent_formatted = sprintf('%dh %dm', $hours, $minutes);
        } else {
            $this->total_time_spent_formatted = '0m';
        }

        // Format dates
        if ($this->registered) {
            $this->registered_formatted = date('M j, Y', strtotime($this->registered));
        }

        if ($this->last_login) {
            $this->last_login_formatted = date('M j, Y g:i A', strtotime($this->last_login));
        } else {
            $this->last_login_formatted = 'Never';
        }

        if ($this->last_course_access) {
            $this->last_course_access_formatted = date('M j, Y g:i A', strtotime($this->last_course_access));
        } else {
            $this->last_course_access_formatted = 'Never';
        }

        // Format completion rate
        $this->completion_rate_formatted = $this->completion_rate . '%';

        // Format quiz score
        if ($this->avg_quiz_score > 0) {
            $this->avg_quiz_score_formatted = round($this->avg_quiz_score, 1) . '%';
        } else {
            $this->avg_quiz_score_formatted = 'N/A';
        }
    }

    /**
     * Set detailed data for individual learner view
     *
     * @since    1.0.0
     */
    public function set_detailed_data() {
        $this->detailed_data = array(
            'course_progress' => $this->get_course_progress(),
            'recent_activity' => $this->get_recent_activity(),
            'quiz_attempts' => $this->get_quiz_attempts(),
            'learning_streaks' => $this->get_learning_streaks(),
            'certificates' => $this->get_certificates(),
            'engagement_metrics' => $this->get_engagement_metrics()
        );
    }

    /**
     * Get course progress details
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_course_progress() {
        global $wpdb;

        $courses = $wpdb->get_results($wpdb->prepare("
            SELECT 
                ca.*,
                p.post_title as course_title,
                p.post_excerpt as course_excerpt
            FROM {$wpdb->prefix}ler_course_analytics ca
            LEFT JOIN {$wpdb->posts} p ON ca.course_id = p.ID
            WHERE ca.user_id = %d
            ORDER BY ca.last_access_date DESC
        ", $this->ID));

        $formatted_courses = array();
        foreach ($courses as $course) {
            $formatted_courses[] = array(
                'course_id' => intval($course->course_id),
                'course_title' => $course->course_title,
                'course_excerpt' => $course->course_excerpt,
                'enrollment_date' => $course->enrollment_date,
                'progress_percentage' => floatval($course->progress_percentage),
                'status' => $course->status,
                'time_spent_minutes' => intval($course->time_spent_minutes),
                'lessons_completed' => intval($course->lessons_completed),
                'lessons_total' => intval($course->lessons_total),
                'last_access_date' => $course->last_access_date,
                'completion_date' => $course->completion_date
            );
        }

        return $formatted_courses;
    }

    /**
     * Get recent activity
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_recent_activity() {
        global $wpdb;

        // Get from LearnDash user activity table
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT 
                lda.activity_type,
                lda.activity_status,
                lda.post_id,
                lda.course_id,
                lda.activity_started,
                lda.activity_completed,
                lda.activity_updated,
                p.post_title as content_title,
                c.post_title as course_title
            FROM {$wpdb->prefix}learndash_user_activity lda
            LEFT JOIN {$wpdb->posts} p ON lda.post_id = p.ID
            LEFT JOIN {$wpdb->posts} c ON lda.course_id = c.ID
            WHERE lda.user_id = %d
            ORDER BY lda.activity_updated DESC
            LIMIT 20
        ", $this->ID));

        $formatted_activities = array();
        foreach ($activities as $activity) {
            $formatted_activities[] = array(
                'activity_type' => $activity->activity_type,
                'activity_status' => $activity->activity_status,
                'content_title' => $activity->content_title,
                'course_title' => $activity->course_title,
                'activity_updated' => $activity->activity_updated,
                'activity_completed' => $activity->activity_completed
            );
        }

        return $formatted_activities;
    }

    /**
     * Get quiz attempts
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_quiz_attempts() {
        global $wpdb;

        $quiz_attempts = $wpdb->get_results($wpdb->prepare("
            SELECT 
                qa.*,
                p.post_title as quiz_title,
                c.post_title as course_title
            FROM {$wpdb->prefix}ler_quiz_analytics qa
            LEFT JOIN {$wpdb->posts} p ON qa.quiz_id = p.ID
            LEFT JOIN {$wpdb->posts} c ON qa.course_id = c.ID
            WHERE qa.user_id = %d
            ORDER BY qa.completed_at DESC
        ", $this->ID));

        $formatted_attempts = array();
        foreach ($quiz_attempts as $attempt) {
            $formatted_attempts[] = array(
                'quiz_id' => intval($attempt->quiz_id),
                'quiz_title' => $attempt->quiz_title,
                'course_title' => $attempt->course_title,
                'attempt_number' => intval($attempt->attempt_number),
                'score' => floatval($attempt->score),
                'max_score' => floatval($attempt->max_score),
                'percentage' => floatval($attempt->percentage),
                'passed' => boolval($attempt->passed),
                'completed_at' => $attempt->completed_at,
                'time_spent_minutes' => intval($attempt->time_spent_minutes)
            );
        }

        return $formatted_attempts;
    }

    /**
     * Get learning streaks
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_learning_streaks() {
        global $wpdb;

        // Calculate current and longest streaks
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT DISTINCT DATE(FROM_UNIXTIME(activity_completed)) as activity_date
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_completed > 0
            ORDER BY activity_date DESC
        ", $this->ID));

        $current_streak = 0;
        $longest_streak = 0;
        $temp_streak = 0;
        $last_date = null;

        foreach ($activities as $activity) {
            $activity_date = strtotime($activity->activity_date);
            
            if ($last_date === null) {
                $temp_streak = 1;
                $current_streak = 1;
            } else {
                $diff_days = ($last_date - $activity_date) / (24 * 60 * 60);
                
                if ($diff_days == 1) {
                    $temp_streak++;
                    if ($last_date == strtotime('yesterday') || $last_date == strtotime('today')) {
                        $current_streak = $temp_streak;
                    }
                } else {
                    if ($last_date != strtotime('yesterday') && $last_date != strtotime('today')) {
                        $current_streak = 0;
                    }
                    $temp_streak = 1;
                }
            }
            
            $longest_streak = max($longest_streak, $temp_streak);
            $last_date = $activity_date;
        }

        return array(
            'current_streak' => $current_streak,
            'longest_streak' => $longest_streak,
            'last_activity_date' => $last_date ? date('Y-m-d', $last_date) : null
        );
    }

    /**
     * Get certificates earned
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_certificates() {
        // This would integrate with LearnDash certificates
        // For now, return empty array
        return array();
    }

    /**
     * Get engagement metrics
     *
     * @since    1.0.0
     * @return   array
     */
    protected function get_engagement_metrics() {
        global $wpdb;

        // Get session data
        $session_stats = $wpdb->get_row($wpdb->prepare("
            SELECT 
                COUNT(*) as total_sessions,
                AVG(duration_minutes) as avg_session_duration,
                SUM(duration_minutes) as total_session_time,
                MAX(started_at) as last_session
            FROM {$wpdb->prefix}ler_user_sessions
            WHERE user_id = %d
        ", $this->ID));

        return array(
            'total_sessions' => intval($session_stats->total_sessions ?? 0),
            'avg_session_duration' => round(floatval($session_stats->avg_session_duration ?? 0), 1),
            'total_session_time' => intval($session_stats->total_session_time ?? 0),
            'last_session' => $session_stats->last_session ?? null
        );
    }

    /**
     * Convert object to array for JSON response
     *
     * @since    1.0.0
     * @return   array
     */
    public function to_array() {
        return array(
            'ID' => $this->ID,
            'username' => $this->username,
            'email' => $this->email,
            'name' => $this->name,
            'registered' => $this->registered,
            'registered_formatted' => $this->registered_formatted ?? '',
            'courses_enrolled' => $this->courses_enrolled,
            'courses_completed' => $this->courses_completed,
            'completion_rate' => $this->completion_rate,
            'completion_rate_formatted' => $this->completion_rate_formatted ?? '',
            'total_time_spent' => $this->total_time_spent,
            'total_time_spent_formatted' => $this->total_time_spent_formatted ?? '',
            'avg_quiz_score' => $this->avg_quiz_score,
            'avg_quiz_score_formatted' => $this->avg_quiz_score_formatted ?? '',
            'last_login' => $this->last_login,
            'last_login_formatted' => $this->last_login_formatted ?? '',
            'last_course_access' => $this->last_course_access,
            'last_course_access_formatted' => $this->last_course_access_formatted ?? '',
            'avatar' => $this->avatar,
            'detailed_data' => $this->detailed_data
        );
    }
}
