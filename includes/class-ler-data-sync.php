<?php

/**
 * Data Synchronization Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes
 */
class LER_Data_Sync {

    /**
     * Initialize data synchronization
     *
     * @since    1.0.0
     */
    public function __construct() {
        add_action('wp_ajax_ler_sync_data', array($this, 'ajax_sync_data'));
        add_action('wp_ajax_ler_force_sync', array($this, 'ajax_force_sync'));
        add_action('ler_daily_sync', array($this, 'daily_sync'));
        
        // Schedule daily sync if not already scheduled
        if (!wp_next_scheduled('ler_daily_sync')) {
            wp_schedule_event(time(), 'daily', 'ler_daily_sync');
        }
    }

    /**
     * AJAX handler for data synchronization
     *
     * @since    1.0.0
     */
    public function ajax_sync_data() {
        check_ajax_referer('ler_sync_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        $results = $this->sync_all_data();
        
        wp_send_json_success(array(
            'message' => 'Data synchronization completed',
            'results' => $results
        ));
    }

    /**
     * AJAX handler for force synchronization
     *
     * @since    1.0.0
     */
    public function ajax_force_sync() {
        check_ajax_referer('ler_sync_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }

        // Clear sync flags to force re-sync
        delete_option('ler_learndash_synced');
        delete_option('ler_buddypress_synced');
        delete_option('ler_gamipress_synced');
        delete_option('ler_tincanny_synced');

        $results = $this->sync_all_data();
        
        wp_send_json_success(array(
            'message' => 'Force synchronization completed',
            'results' => $results
        ));
    }

    /**
     * Daily synchronization cron job
     *
     * @since    1.0.0
     */
    public function daily_sync() {
        $this->sync_all_data();
    }

    /**
     * Synchronize all data from integrated plugins
     *
     * @since    1.0.0
     * @return   array  Synchronization results
     */
    public function sync_all_data() {
        $results = array();

        // Ensure tables exist
        $this->ensure_tables_exist();

        // Sync LearnDash data
        if (defined('LEARNDASH_VERSION')) {
            $results['learndash'] = $this->sync_learndash_data();
        }

        // Sync BuddyPress/BuddyBoss data
        if (function_exists('bp_is_active')) {
            $results['buddypress'] = $this->sync_buddypress_data();
        }

        // Sync GamiPress data
        if (class_exists('GamiPress')) {
            $results['gamipress'] = $this->sync_gamipress_data();
        }

        // Sync TinCanny data
        if (defined('UNCANNY_REPORTING_VERSION')) {
            $results['tincanny'] = $this->sync_tincanny_data();
        }

        // Update last sync time
        update_option('ler_last_sync', current_time('mysql'));

        return $results;
    }

    /**
     * Ensure all required tables exist
     *
     * @since    1.0.0
     */
    private function ensure_tables_exist() {
        require_once LER_PLUGIN_DIR . 'includes/database/class-ler-database.php';
        
        if (!LER_Database::tables_exist()) {
            LER_Database::create_tables();
        }
    }

    /**
     * Sync LearnDash data
     *
     * @since    1.0.0
     * @return   array  Sync results
     */
    private function sync_learndash_data() {
        global $wpdb;
        
        // Fetch real-time data from LearnDash
        $real_time_data = $this->fetch_real_time_learndash_data();
        
        $results = array(
            'courses_synced' => 0,
            'enrollments_synced' => 0,
            'progress_updated' => 0,
            'quizzes_synced' => 0
        );

        // Get all published courses
        $courses = get_posts(array(
            'post_type' => 'sfwd-courses',
            'post_status' => 'publish',
            'numberposts' => -1
        ));

        foreach ($courses as $course) {
            $results['courses_synced']++;
            
            // Get enrolled users
            $enrolled_users = learndash_get_users_for_course($course->ID);
            
            foreach ($enrolled_users as $user_id) {
                // Check if enrollment exists
                $exists = $wpdb->get_var($wpdb->prepare(
                    "SELECT id FROM {$wpdb->prefix}ler_course_analytics WHERE user_id = %d AND course_id = %d",
                    $user_id, $course->ID
                ));

                if (!$exists) {
                    // Get enrollment date
                    $enrollment_date = get_user_meta($user_id, 'course_' . $course->ID . '_access_from', true);
                    if (!$enrollment_date) {
                        $enrollment_date = current_time('mysql');
                    } else {
                        $enrollment_date = date('Y-m-d H:i:s', $enrollment_date);
                    }

                    // Get progress
                    $progress = learndash_user_get_course_progress($user_id, $course->ID);
                    $progress_percentage = isset($progress['percentage']) ? $progress['percentage'] : 0;
                    
                    // Check completion
                    $completion_date = null;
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

                    // Calculate time spent (estimate based on progress)
                    $time_spent_minutes = $progress_percentage * 2; // Rough estimate

                    // Insert enrollment record
                    $wpdb->insert(
                        $wpdb->prefix . 'ler_course_analytics',
                        array(
                            'course_id' => $course->ID,
                            'user_id' => $user_id,
                            'enrollment_date' => $enrollment_date,
                            'start_date' => $enrollment_date,
                            'completion_date' => $completion_date,
                            'last_access_date' => current_time('mysql'),
                            'progress_percentage' => $progress_percentage,
                            'time_spent_minutes' => $time_spent_minutes,
                            'lessons_completed' => $lessons_completed,
                            'lessons_total' => $lessons_total,
                            'topics_completed' => $topics_completed,
                            'topics_total' => $topics_total,
                            'status' => $completion_date ? 'completed' : ($progress_percentage > 0 ? 'in_progress' : 'not_started'),
                            'created_at' => current_time('mysql'),
                            'updated_at' => current_time('mysql')
                        ),
                        array('%d', '%d', '%s', '%s', '%s', '%s', '%f', '%d', '%d', '%d', '%d', '%d', '%s', '%s', '%s')
                    );

                    $results['enrollments_synced']++;
                } else {
                    // Update existing record
                    $progress = learndash_user_get_course_progress($user_id, $course->ID);
                    $progress_percentage = isset($progress['percentage']) ? $progress['percentage'] : 0;
                    
                    $wpdb->update(
                        $wpdb->prefix . 'ler_course_analytics',
                        array(
                            'progress_percentage' => $progress_percentage,
                            'last_access_date' => current_time('mysql'),
                            'updated_at' => current_time('mysql')
                        ),
                        array('id' => $exists),
                        array('%f', '%s', '%s'),
                        array('%d')
                    );

                    $results['progress_updated']++;
                }
            }
        }

        // Sync quiz data
        $quizzes = get_posts(array(
            'post_type' => 'sfwd-quiz',
            'post_status' => 'publish',
            'numberposts' => -1
        ));

        foreach ($quizzes as $quiz) {
            // Get quiz attempts from user meta
            $quiz_attempts = $wpdb->get_results($wpdb->prepare("
                SELECT user_id, meta_value 
                FROM {$wpdb->usermeta} 
                WHERE meta_key LIKE %s
            ", '%quiz_' . $quiz->ID . '%'));

            foreach ($quiz_attempts as $attempt) {
                $attempt_data = maybe_unserialize($attempt->meta_value);
                if (is_array($attempt_data) && isset($attempt_data['score'])) {
                    // Check if quiz attempt already exists
                    $exists = $wpdb->get_var($wpdb->prepare("
                        SELECT id FROM {$wpdb->prefix}ler_quiz_analytics 
                        WHERE user_id = %d AND quiz_id = %d
                    ", $attempt->user_id, $quiz->ID));

                    if (!$exists) {
                        $wpdb->insert(
                            $wpdb->prefix . 'ler_quiz_analytics',
                            array(
                                'quiz_id' => $quiz->ID,
                                'user_id' => $attempt->user_id,
                                'course_id' => wp_get_post_parent_id($quiz->ID),
                                'started_at' => current_time('mysql'),
                                'completed_at' => current_time('mysql'),
                                'score' => $attempt_data['score'],
                                'max_score' => $attempt_data['total_points'] ?? 100,
                                'percentage' => $attempt_data['percentage'] ?? 0,
                                'passed' => ($attempt_data['pass'] ?? false) ? 1 : 0,
                                'status' => 'completed',
                                'created_at' => current_time('mysql')
                            ),
                            array('%d', '%d', '%d', '%s', '%s', '%f', '%f', '%f', '%d', '%s', '%s')
                        );

                        $results['quizzes_synced']++;
                    }
                }
            }
        }

        return $results;
    }

    /**
     * Sync BuddyPress data
     *
     * @since    1.0.0
     * @return   array  Sync results
     */
    private function sync_buddypress_data() {
        global $wpdb;
        
        $results = array(
            'activities_synced' => 0,
            'groups_synced' => 0,
            'memberships_synced' => 0
        );

        if (!bp_is_active('activity')) {
            return $results;
        }

        // Sync recent activities
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}bp_activity 
            WHERE date_recorded >= %s
            ORDER BY date_recorded DESC
            LIMIT 500
        ", date('Y-m-d H:i:s', strtotime('-30 days'))));

        foreach ($activities as $activity) {
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_community_engagement 
                WHERE user_id = %d AND content_id = %d AND activity_type = 'activity_stream'
            ", $activity->user_id, $activity->id));

            if (!$exists) {
                $engagement_score = $this->calculate_activity_engagement_score($activity);

                $wpdb->insert(
                    $wpdb->prefix . 'ler_community_engagement',
                    array(
                        'user_id' => $activity->user_id,
                        'activity_type' => 'activity_stream',
                        'activity_action' => $activity->type,
                        'content_id' => $activity->id,
                        'content_type' => $activity->type,
                        'engagement_score' => $engagement_score,
                        'metadata' => json_encode(array(
                            'component' => $activity->component,
                            'content' => substr($activity->content, 0, 500)
                        )),
                        'created_at' => $activity->date_recorded
                    ),
                    array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
                );

                $results['activities_synced']++;
            }
        }

        // Sync group memberships if groups component is active
        if (bp_is_active('groups')) {
            $memberships = $wpdb->get_results("
                SELECT gm.*, g.name as group_name
                FROM {$wpdb->prefix}bp_groups_members gm
                INNER JOIN {$wpdb->prefix}bp_groups g ON gm.group_id = g.id
                WHERE gm.is_confirmed = 1
            ");

            foreach ($memberships as $membership) {
                $exists = $wpdb->get_var($wpdb->prepare("
                    SELECT id FROM {$wpdb->prefix}ler_community_engagement 
                    WHERE user_id = %d AND group_id = %d AND activity_type = 'group_membership'
                ", $membership->user_id, $membership->group_id));

                if (!$exists) {
                    $wpdb->insert(
                        $wpdb->prefix . 'ler_community_engagement',
                        array(
                            'user_id' => $membership->user_id,
                            'activity_type' => 'group_membership',
                            'activity_action' => 'join',
                            'group_id' => $membership->group_id,
                            'group_name' => $membership->group_name,
                            'engagement_score' => 10,
                            'metadata' => json_encode(array(
                                'is_admin' => $membership->is_admin,
                                'is_mod' => $membership->is_mod
                            )),
                            'created_at' => $membership->date_modified
                        ),
                        array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
                    );

                    $results['memberships_synced']++;
                }
            }
        }

        return $results;
    }

    /**
     * Sync GamiPress data
     *
     * @since    1.0.0
     * @return   array  Sync results
     */
    private function sync_gamipress_data() {
        global $wpdb;
        
        $results = array(
            'points_synced' => 0,
            'achievements_synced' => 0,
            'ranks_synced' => 0
        );

        // Sync user points
        $point_types = gamipress_get_points_types();
        foreach ($point_types as $point_type => $point_data) {
            $users_with_points = $wpdb->get_results($wpdb->prepare("
                SELECT user_id, meta_value as points
                FROM {$wpdb->usermeta}
                WHERE meta_key = %s
                AND meta_value > 0
            ", '_gamipress_' . $point_type . '_points'));

            foreach ($users_with_points as $user_points) {
                $exists = $wpdb->get_var($wpdb->prepare("
                    SELECT id FROM {$wpdb->prefix}ler_gamification_events 
                    WHERE user_id = %d AND event_type = 'points_balance' AND achievement_id = %s
                ", $user_points->user_id, $point_type));

                if (!$exists) {
                    $wpdb->insert(
                        $wpdb->prefix . 'ler_gamification_events',
                        array(
                            'user_id' => $user_points->user_id,
                            'event_type' => 'points_balance',
                            'points_awarded' => $user_points->points,
                            'achievement_id' => $point_type,
                            'achievement_name' => $point_data['plural_name'],
                            'metadata' => json_encode(array(
                                'point_type' => $point_type,
                                'current_balance' => $user_points->points
                            )),
                            'created_at' => current_time('mysql')
                        ),
                        array('%d', '%s', '%d', '%s', '%s', '%s', '%s')
                    );

                    $results['points_synced']++;
                }
            }
        }

        // Sync achievements
        $user_achievements = $wpdb->get_results("
            SELECT ue.*, p.post_title as achievement_title
            FROM {$wpdb->prefix}gamipress_user_earnings ue
            INNER JOIN {$wpdb->posts} p ON ue.post_id = p.ID
            WHERE ue.date >= DATE_SUB(NOW(), INTERVAL 90 DAY)
            ORDER BY ue.date DESC
        ");

        foreach ($user_achievements as $achievement) {
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_gamification_events 
                WHERE user_id = %d AND achievement_id = %s AND event_type = 'achievement_earned'
            ", $achievement->user_id, $achievement->post_id));

            if (!$exists) {
                $wpdb->insert(
                    $wpdb->prefix . 'ler_gamification_events',
                    array(
                        'user_id' => $achievement->user_id,
                        'event_type' => 'achievement_earned',
                        'achievement_id' => $achievement->post_id,
                        'achievement_name' => $achievement->achievement_title,
                        'metadata' => json_encode(array(
                            'earning_id' => $achievement->user_earning_id
                        )),
                        'created_at' => $achievement->date
                    ),
                    array('%d', '%s', '%s', '%s', '%s', '%s')
                );

                $results['achievements_synced']++;
            }
        }

        return $results;
    }

    /**
     * Sync TinCanny data
     *
     * @since    1.0.0
     * @return   array  Sync results
     */
    private function sync_tincanny_data() {
        global $wpdb;
        
        $results = array(
            'statements_synced' => 0,
            'scorm_synced' => 0
        );

        // Try to find TinCanny tables
        $tincanny_tables = array(
            $wpdb->prefix . 'uotincan_statements',
            $wpdb->prefix . 'tincan_statements',
            $wpdb->prefix . 'uncanny_tincan_statements'
        );

        $tincanny_table = null;
        foreach ($tincanny_tables as $table) {
            if ($wpdb->get_var("SHOW TABLES LIKE '$table'")) {
                $tincanny_table = $table;
                break;
            }
        }

        if ($tincanny_table) {
            $statements = $wpdb->get_results($wpdb->prepare("
                SELECT * FROM $tincanny_table
                WHERE timestamp >= %s
                ORDER BY timestamp DESC
                LIMIT 1000
            ", date('Y-m-d H:i:s', strtotime('-30 days'))));

            foreach ($statements as $statement) {
                $exists = $wpdb->get_var($wpdb->prepare("
                    SELECT id FROM {$wpdb->prefix}ler_xapi_statements 
                    WHERE statement_id = %s
                ", $statement->statement_id ?? $statement->id));

                if (!$exists) {
                    $statement_data = json_decode($statement->statement ?? $statement->data, true);
                    
                    if ($statement_data) {
                        $wpdb->insert(
                            $wpdb->prefix . 'ler_xapi_statements',
                            array(
                                'statement_id' => $statement->statement_id ?? $statement->id,
                                'actor_id' => $this->extract_actor_id($statement_data),
                                'actor_name' => $this->extract_actor_name($statement_data),
                                'verb' => $this->extract_verb($statement_data),
                                'object_id' => $this->extract_object_id($statement_data),
                                'object_name' => $this->extract_object_name($statement_data),
                                'timestamp' => $statement->timestamp ?? current_time('mysql'),
                                'stored' => current_time('mysql')
                            ),
                            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
                        );

                        $results['statements_synced']++;
                    }
                }
            }
        }

        return $results;
    }

    // Helper methods
    private function calculate_activity_engagement_score($activity) {
        $base_scores = array(
            'activity_update' => 5,
            'activity_comment' => 3,
            'friendship_accepted' => 8,
            'joined_group' => 10,
            'new_blog_post' => 12
        );

        return $base_scores[$activity->type] ?? 2;
    }

    private function extract_actor_id($statement) {
        if (isset($statement['actor']['mbox'])) {
            return str_replace('mailto:', '', $statement['actor']['mbox']);
        }
        return 'unknown';
    }

    private function extract_actor_name($statement) {
        return $statement['actor']['name'] ?? 'Unknown User';
    }

    private function extract_verb($statement) {
        if (isset($statement['verb']['id'])) {
            $verb_parts = explode('/', $statement['verb']['id']);
            return end($verb_parts);
        }
        return 'experienced';
    }

    private function extract_object_id($statement) {
        return $statement['object']['id'] ?? 'unknown';
    }

    private function extract_object_name($statement) {
        if (isset($statement['object']['definition']['name']['en-US'])) {
            return $statement['object']['definition']['name']['en-US'];
        }
        return 'Unknown Content';
    }
}

// Initialize data sync
new LER_Data_Sync();