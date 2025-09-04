<?php

/**
 * LearnDash Integration Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_LearnDash_Integration {

    /**
     * Initialize the integration
     *
     * @since    1.0.0
     */
    public function init() {
        if (!defined('LEARNDASH_VERSION')) {
            return;
        }

        // Hook into LearnDash events
        add_action('learndash_course_completed', array($this, 'track_course_completion'), 10, 1);
        add_action('learndash_lesson_completed', array($this, 'track_lesson_completion'), 10, 1);
        add_action('learndash_topic_completed', array($this, 'track_topic_completion'), 10, 1);
        add_action('learndash_quiz_completed', array($this, 'track_quiz_completion'), 10, 2);
        add_action('ld_added_course_access', array($this, 'track_course_enrollment'), 10, 2);

        // Sync existing data on activation
        add_action('init', array($this, 'sync_existing_data'));
    }

    /**
     * Sync existing LearnDash data to our analytics tables
     *
     * @since    1.0.0
     */
    public function sync_existing_data() {
        // Only run once or when manually triggered
        if (get_option('ler_learndash_synced') && !isset($_GET['ler_sync'])) {
            return;
        }

        $this->sync_course_enrollments();
        $this->sync_course_progress();
        $this->sync_quiz_attempts();
        
        update_option('ler_learndash_synced', time());
    }

    /**
     * Sync course enrollments from LearnDash
     *
     * @since    1.0.0
     */
    private function sync_course_enrollments() {
        global $wpdb;

        // Get all courses
        $courses = get_posts(array(
            'post_type' => 'sfwd-courses',
            'post_status' => 'publish',
            'numberposts' => -1
        ));

        foreach ($courses as $course) {
            // Get enrolled users for this course
            $enrolled_users = learndash_get_users_for_course($course->ID);
            
            foreach ($enrolled_users as $user_id) {
                // Check if already exists in our table
                $exists = $wpdb->get_var($wpdb->prepare(
                    "SELECT id FROM {$wpdb->prefix}ler_course_analytics WHERE user_id = %d AND course_id = %d",
                    $user_id, $course->ID
                ));

                if (!$exists) {
                    // Get enrollment date from user meta
                    $enrollment_date = get_user_meta($user_id, 'course_' . $course->ID . '_access_from', true);
                    if (!$enrollment_date) {
                        $enrollment_date = current_time('mysql');
                    } else {
                        $enrollment_date = date('Y-m-d H:i:s', $enrollment_date);
                    }

                    // Get progress data
                    $progress = learndash_user_get_course_progress($user_id, $course->ID);
                    $progress_percentage = 0;
                    $completion_date = null;

                    if ($progress && isset($progress['percentage'])) {
                        $progress_percentage = $progress['percentage'];
                    }

                    // Check if course is completed
                    if (learndash_course_completed($user_id, $course->ID)) {
                        $progress_percentage = 100;
                        $completion_date = get_user_meta($user_id, 'course_completed_' . $course->ID, true);
                        if ($completion_date) {
                            $completion_date = date('Y-m-d H:i:s', $completion_date);
                        } else {
                            $completion_date = current_time('mysql');
                        }
                    }

                    // Get course steps
                    $course_steps = learndash_get_course_steps($course->ID);
                    $lessons_total = 0;
                    $topics_total = 0;
                    $lessons_completed = 0;
                    $topics_completed = 0;

                    foreach ($course_steps as $step_id) {
                        $step_type = get_post_type($step_id);
                        if ($step_type === 'sfwd-lessons') {
                            $lessons_total++;
                            if (learndash_is_lesson_complete($user_id, $step_id, $course->ID)) {
                                $lessons_completed++;
                            }
                        } elseif ($step_type === 'sfwd-topic') {
                            $topics_total++;
                            if (learndash_is_topic_complete($user_id, $step_id, $course->ID)) {
                                $topics_completed++;
                            }
                        }
                    }

                    // Get last activity
                    $last_access = get_user_meta($user_id, 'course_' . $course->ID . '_last_access', true);
                    $last_access_date = $last_access ? date('Y-m-d H:i:s', $last_access) : $enrollment_date;

                    // Insert into our analytics table
                    $wpdb->insert(
                        $wpdb->prefix . 'ler_course_analytics',
                        array(
                            'course_id' => $course->ID,
                            'user_id' => $user_id,
                            'enrollment_date' => $enrollment_date,
                            'start_date' => $enrollment_date,
                            'completion_date' => $completion_date,
                            'last_access_date' => $last_access_date,
                            'progress_percentage' => $progress_percentage,
                            'lessons_completed' => $lessons_completed,
                            'lessons_total' => $lessons_total,
                            'topics_completed' => $topics_completed,
                            'topics_total' => $topics_total,
                            'status' => $completion_date ? 'completed' : ($progress_percentage > 0 ? 'in_progress' : 'not_started'),
                            'created_at' => current_time('mysql'),
                            'updated_at' => current_time('mysql')
                        ),
                        array('%d', '%d', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%d', '%d', '%s', '%s', '%s')
                    );
                }
            }
        }
    }

    /**
     * Sync course progress data
     *
     * @since    1.0.0
     */
    private function sync_course_progress() {
        global $wpdb;

        // Update existing records with current progress
        $enrollments = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}ler_course_analytics");

        foreach ($enrollments as $enrollment) {
            $progress = learndash_user_get_course_progress($enrollment->user_id, $enrollment->course_id);
            $progress_percentage = 0;

            if ($progress && isset($progress['percentage'])) {
                $progress_percentage = $progress['percentage'];
            }

            // Update progress
            $wpdb->update(
                $wpdb->prefix . 'ler_course_analytics',
                array(
                    'progress_percentage' => $progress_percentage,
                    'updated_at' => current_time('mysql')
                ),
                array('id' => $enrollment->id),
                array('%f', '%s'),
                array('%d')
            );
        }
    }

    /**
     * Sync quiz attempts from LearnDash
     *
     * @since    1.0.0
     */
    private function sync_quiz_attempts() {
        global $wpdb;

        // Get all quiz attempts from LearnDash
        $quiz_attempts = $wpdb->get_results("
            SELECT 
                pm.post_id as quiz_id,
                pm.meta_value as quiz_data,
                p.post_parent as course_id
            FROM {$wpdb->postmeta} pm
            INNER JOIN {$wpdb->posts} p ON pm.post_id = p.ID
            WHERE pm.meta_key = '_sfwd-quiz'
            AND p.post_type = 'sfwd-quiz'
        ");

        foreach ($quiz_attempts as $attempt) {
            $quiz_data = maybe_unserialize($attempt->quiz_data);
            
            if (is_array($quiz_data)) {
                // Get quiz statistics
                $quiz_stats = get_post_meta($attempt->quiz_id, '_sfwd-quiz', true);
                
                if ($quiz_stats && is_array($quiz_stats)) {
                    // This is a simplified sync - in reality, you'd need to parse LearnDash's quiz data structure
                    // For now, we'll create sample data based on the quiz configuration
                }
            }
        }
    }

    /**
     * Track course completion
     *
     * @since    1.0.0
     * @param    array  $data    Course completion data
     */
    public function track_course_completion($data) {
        global $wpdb;

        $user_id = $data['user']->ID;
        $course_id = $data['course']->ID;

        // Update our analytics table
        $wpdb->update(
            $wpdb->prefix . 'ler_course_analytics',
            array(
                'completion_date' => current_time('mysql'),
                'progress_percentage' => 100,
                'status' => 'completed',
                'updated_at' => current_time('mysql')
            ),
            array(
                'user_id' => $user_id,
                'course_id' => $course_id
            ),
            array('%s', '%f', '%s', '%s'),
            array('%d', '%d')
        );

        // Log event
        $this->log_event($user_id, 'course', 'completion', 'course', $course_id, array(
            'course_title' => $data['course']->post_title,
            'completion_date' => current_time('mysql')
        ));
    }

    /**
     * Track lesson completion
     *
     * @since    1.0.0
     * @param    array  $data    Lesson completion data
     */
    public function track_lesson_completion($data) {
        $user_id = $data['user']->ID;
        $lesson_id = $data['lesson']->ID;
        $course_id = $data['course']->ID;

        // Update lesson count in course analytics
        $this->update_course_progress($user_id, $course_id);

        // Log event
        $this->log_event($user_id, 'lesson', 'completion', 'lesson', $lesson_id, array(
            'lesson_title' => $data['lesson']->post_title,
            'course_id' => $course_id,
            'course_title' => $data['course']->post_title
        ));
    }

    /**
     * Track topic completion
     *
     * @since    1.0.0
     * @param    array  $data    Topic completion data
     */
    public function track_topic_completion($data) {
        $user_id = $data['user']->ID;
        $topic_id = $data['topic']->ID;
        $course_id = $data['course']->ID;

        // Update topic count in course analytics
        $this->update_course_progress($user_id, $course_id);

        // Log event
        $this->log_event($user_id, 'topic', 'completion', 'topic', $topic_id, array(
            'topic_title' => $data['topic']->post_title,
            'course_id' => $course_id,
            'course_title' => $data['course']->post_title
        ));
    }

    /**
     * Track quiz completion
     *
     * @since    1.0.0
     * @param    array  $data         Quiz completion data
     * @param    WP_User $user        User object
     */
    public function track_quiz_completion($data, $user) {
        global $wpdb;

        $user_id = $user->ID;
        $quiz_id = $data['quiz']->ID;
        $course_id = $data['course']->ID;

        // Insert quiz attempt data
        $wpdb->insert(
            $wpdb->prefix . 'ler_quiz_analytics',
            array(
                'quiz_id' => $quiz_id,
                'user_id' => $user_id,
                'course_id' => $course_id,
                'started_at' => current_time('mysql'),
                'completed_at' => current_time('mysql'),
                'score' => isset($data['score']) ? $data['score'] : 0,
                'max_score' => isset($data['total_points']) ? $data['total_points'] : 100,
                'percentage' => isset($data['percentage']) ? $data['percentage'] : 0,
                'passed' => isset($data['pass']) ? ($data['pass'] ? 1 : 0) : 0,
                'questions_total' => isset($data['total_questions']) ? $data['total_questions'] : 0,
                'questions_correct' => isset($data['correct_answers']) ? $data['correct_answers'] : 0,
                'status' => 'completed',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%d', '%d', '%s', '%s', '%f', '%f', '%f', '%d', '%d', '%d', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'quiz', 'submission', 'quiz', $quiz_id, array(
            'quiz_title' => $data['quiz']->post_title,
            'course_id' => $course_id,
            'score' => isset($data['score']) ? $data['score'] : 0,
            'passed' => isset($data['pass']) ? $data['pass'] : false
        ));
    }

    /**
     * Track course enrollment
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $course_id   Course ID
     */
    public function track_course_enrollment($user_id, $course_id) {
        global $wpdb;

        // Check if enrollment already exists
        $exists = $wpdb->get_var($wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}ler_course_analytics WHERE user_id = %d AND course_id = %d",
            $user_id, $course_id
        ));

        if (!$exists) {
            // Get course steps for totals
            $course_steps = learndash_get_course_steps($course_id);
            $lessons_total = 0;
            $topics_total = 0;

            foreach ($course_steps as $step_id) {
                $step_type = get_post_type($step_id);
                if ($step_type === 'sfwd-lessons') {
                    $lessons_total++;
                } elseif ($step_type === 'sfwd-topic') {
                    $topics_total++;
                }
            }

            // Insert new enrollment
            $wpdb->insert(
                $wpdb->prefix . 'ler_course_analytics',
                array(
                    'course_id' => $course_id,
                    'user_id' => $user_id,
                    'enrollment_date' => current_time('mysql'),
                    'start_date' => current_time('mysql'),
                    'last_access_date' => current_time('mysql'),
                    'progress_percentage' => 0,
                    'lessons_total' => $lessons_total,
                    'topics_total' => $topics_total,
                    'status' => 'not_started',
                    'created_at' => current_time('mysql'),
                    'updated_at' => current_time('mysql')
                ),
                array('%d', '%d', '%s', '%s', '%s', '%f', '%d', '%d', '%s', '%s', '%s')
            );
        }

        // Log event
        $course = get_post($course_id);
        $this->log_event($user_id, 'course', 'enrollment', 'course', $course_id, array(
            'course_title' => $course->post_title,
            'enrollment_date' => current_time('mysql')
        ));
    }

    /**
     * Update course progress for a user
     *
     * @since    1.0.0
     * @param    int    $user_id     User ID
     * @param    int    $course_id   Course ID
     */
    private function update_course_progress($user_id, $course_id) {
        global $wpdb;

        // Get current progress from LearnDash
        $progress = learndash_user_get_course_progress($user_id, $course_id);
        $progress_percentage = 0;

        if ($progress && isset($progress['percentage'])) {
            $progress_percentage = $progress['percentage'];
        }

        // Count completed steps
        $course_steps = learndash_get_course_steps($course_id);
        $lessons_completed = 0;
        $topics_completed = 0;

        foreach ($course_steps as $step_id) {
            $step_type = get_post_type($step_id);
            if ($step_type === 'sfwd-lessons') {
                if (learndash_is_lesson_complete($user_id, $step_id, $course_id)) {
                    $lessons_completed++;
                }
            } elseif ($step_type === 'sfwd-topic') {
                if (learndash_is_topic_complete($user_id, $step_id, $course_id)) {
                    $topics_completed++;
                }
            }
        }

        // Update analytics table
        $wpdb->update(
            $wpdb->prefix . 'ler_course_analytics',
            array(
                'progress_percentage' => $progress_percentage,
                'lessons_completed' => $lessons_completed,
                'topics_completed' => $topics_completed,
                'last_access_date' => current_time('mysql'),
                'status' => $progress_percentage == 100 ? 'completed' : ($progress_percentage > 0 ? 'in_progress' : 'not_started'),
                'updated_at' => current_time('mysql')
            ),
            array(
                'user_id' => $user_id,
                'course_id' => $course_id
            ),
            array('%f', '%d', '%d', '%s', '%s', '%s'),
            array('%d', '%d')
        );
    }

    /**
     * Log an event
     *
     * @since    1.0.0
     * @param    int     $user_id       User ID
     * @param    string  $event_type    Event type
     * @param    string  $event_action  Event action
     * @param    string  $object_type   Object type
     * @param    int     $object_id     Object ID
     * @param    array   $metadata      Additional metadata
     */
    private function log_event($user_id, $event_type, $event_action, $object_type, $object_id, $metadata = array()) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'ler_user_events',
            array(
                'user_id' => $user_id,
                'event_type' => $event_type,
                'event_action' => $event_action,
                'object_type' => $object_type,
                'object_id' => $object_id,
                'object_name' => get_the_title($object_id),
                'metadata' => json_encode($metadata),
                'session_id' => session_id(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s')
        );
    }
}
