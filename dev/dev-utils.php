<?php

/**
 * Development utilities for LER plugin testing
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/dev
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * LER Development Utilities Class
 *
 * This class provides utilities for testing and development
 */
class LER_Dev_Utils {

    /**
     * Generate sample data for testing
     *
     * @since    1.0.0
     */
    public static function generate_sample_data() {
        global $wpdb;

        // Get some existing users and courses
        $users = get_users(array('number' => 10));
        $courses = get_posts(array(
            'post_type' => 'sfwd-courses',
            'posts_per_page' => 5,
            'post_status' => 'publish'
        ));

        if (empty($users) || empty($courses)) {
            return new WP_Error('no_data', 'No users or courses found. Please create some first.');
        }

        $progress_data = array();
        $activity_data = array();

        foreach ($users as $user) {
            foreach ($courses as $course) {
                // Skip some combinations randomly
                if (rand(0, 100) < 30) continue;

                $enrollment_date = date('Y-m-d H:i:s', strtotime('-' . rand(1, 90) . ' days'));
                $progress = rand(0, 100);
                $completion_date = ($progress == 100) ? date('Y-m-d H:i:s', strtotime($enrollment_date . ' +' . rand(1, 30) . ' days')) : null;
                
                // Insert progress record
                $progress_data[] = array(
                    'user_id' => $user->ID,
                    'course_id' => $course->ID,
                    'enrollment_date' => $enrollment_date,
                    'completion_date' => $completion_date,
                    'progress_percentage' => $progress,
                    'average_score' => rand(60, 100),
                    'engagement_score' => rand(40, 100),
                    'time_spent' => rand(1800, 18000), // 30 minutes to 5 hours in seconds
                    'score_count' => rand(1, 5),
                    'last_activity_date' => date('Y-m-d H:i:s', strtotime('-' . rand(0, 7) . ' days'))
                );

                // Generate some activities
                $activity_types = array('course_enrollment', 'lesson_completion', 'quiz_submission', 'topic_completion');
                for ($i = 0; $i < rand(3, 8); $i++) {
                    $activity_type = $activity_types[array_rand($activity_types)];
                    $activity_date = date('Y-m-d H:i:s', strtotime($enrollment_date . ' +' . rand(0, 20) . ' days'));
                    
                    $activity_data_json = array(
                        'course_id' => $course->ID,
                        'course_title' => $course->post_title
                    );

                    if ($activity_type == 'quiz_submission') {
                        $activity_data_json['score'] = rand(60, 100);
                        $activity_data_json['quiz_id'] = rand(1, 100);
                    }

                    $activity_data[] = array(
                        'user_id' => $user->ID,
                        'activity_type' => $activity_type,
                        'activity_data' => json_encode($activity_data_json),
                        'activity_date' => $activity_date
                    );
                }
            }
        }

        // Insert progress data
        foreach ($progress_data as $data) {
            $wpdb->insert(
                $wpdb->prefix . 'ler_learner_progress',
                $data,
                array('%d', '%d', '%s', '%s', '%f', '%f', '%f', '%d', '%d', '%s')
            );
        }

        // Insert activity data
        foreach ($activity_data as $data) {
            $wpdb->insert(
                $wpdb->prefix . 'ler_learner_activities',
                $data,
                array('%d', '%s', '%s', '%s')
            );
        }

        return array(
            'progress_records' => count($progress_data),
            'activity_records' => count($activity_data),
            'message' => 'Sample data generated successfully!'
        );
    }

    /**
     * Test API endpoints
     *
     * @since    1.0.0
     */
    public static function test_api_endpoints() {
        $results = array();

        // Test dashboard endpoint
        $dashboard_request = new WP_REST_Request('GET', '/ler/v1/dashboard');
        $dashboard_request->set_param('timeframe', '30d');
        
        $api = new LER_API();
        $dashboard_response = $api->get_dashboard_data($dashboard_request);
        
        $results['dashboard'] = array(
            'status' => $dashboard_response->get_status(),
            'data_keys' => array_keys($dashboard_response->get_data())
        );

        // Test learners endpoint
        $learners_request = new WP_REST_Request('GET', '/ler/v1/learners');
        $learners_request->set_param('page', 1);
        $learners_request->set_param('per_page', 10);
        
        $learners_response = $api->get_learners_data($learners_request);
        
        $results['learners'] = array(
            'status' => $learners_response->get_status(),
            'data_keys' => array_keys($learners_response->get_data())
        );

        // Test courses endpoint
        $courses_request = new WP_REST_Request('GET', '/ler/v1/courses');
        $courses_request->set_param('page', 1);
        $courses_request->set_param('per_page', 10);
        
        $courses_response = $api->get_courses_data($courses_request);
        
        $results['courses'] = array(
            'status' => $courses_response->get_status(),
            'data_keys' => array_keys($courses_response->get_data())
        );

        return $results;
    }

    /**
     * Clear all sample data
     *
     * @since    1.0.0
     */
    public static function clear_sample_data() {
        global $wpdb;

        $tables = array(
            $wpdb->prefix . 'ler_learner_progress',
            $wpdb->prefix . 'ler_learner_activities',
            $wpdb->prefix . 'ler_learner_sessions'
        );

        $deleted_records = 0;
        foreach ($tables as $table) {
            $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
            $wpdb->query("TRUNCATE TABLE {$table}");
            $deleted_records += $count;
        }

        return array(
            'deleted_records' => $deleted_records,
            'message' => 'Sample data cleared successfully!'
        );
    }

    /**
     * Get database statistics
     *
     * @since    1.0.0
     */
    public static function get_database_stats() {
        global $wpdb;

        $stats = array();

        $tables = array(
            'ler_learner_progress' => 'Learner Progress Records',
            'ler_learner_activities' => 'Activity Records',
            'ler_learner_sessions' => 'Session Records',
            'ler_course_analytics' => 'Course Analytics',
            'ler_quiz_attempts' => 'Quiz Attempts',
            'ler_assignment_submissions' => 'Assignment Submissions',
            'ler_community_interactions' => 'Community Interactions',
            'ler_gamification_points' => 'Gamification Points'
        );

        foreach ($tables as $table => $description) {
            $full_table_name = $wpdb->prefix . $table;
            $count = $wpdb->get_var("SELECT COUNT(*) FROM {$full_table_name}");
            $stats[$table] = array(
                'description' => $description,
                'count' => intval($count)
            );
        }

        return $stats;
    }
}

// Add admin menu for development utilities (only in development)
if (defined('WP_DEBUG') && WP_DEBUG) {
    add_action('admin_menu', function() {
        add_submenu_page(
            'tools.php',
            'LER Development Utils',
            'LER Dev Utils',
            'manage_options',
            'ler-dev-utils',
            function() {
                ?>
                <div class="wrap">
                    <h1>LER Development Utilities</h1>
                    
                    <div class="card">
                        <h2>Sample Data Management</h2>
                        <p>Generate or clear sample data for testing the analytics system.</p>
                        
                        <form method="post" action="">
                            <?php wp_nonce_field('ler_dev_action', 'ler_dev_nonce'); ?>
                            <p>
                                <input type="submit" name="generate_data" class="button button-primary" value="Generate Sample Data" />
                                <input type="submit" name="clear_data" class="button button-secondary" value="Clear Sample Data" />
                                <input type="submit" name="test_api" class="button" value="Test API Endpoints" />
                                <input type="submit" name="db_stats" class="button" value="Database Statistics" />
                            </p>
                        </form>
                    </div>

                    <?php
                    // Handle form submissions
                    if (isset($_POST['ler_dev_nonce']) && wp_verify_nonce($_POST['ler_dev_nonce'], 'ler_dev_action')) {
                        if (isset($_POST['generate_data'])) {
                            $result = LER_Dev_Utils::generate_sample_data();
                            if (is_wp_error($result)) {
                                echo '<div class="notice notice-error"><p>' . $result->get_error_message() . '</p></div>';
                            } else {
                                echo '<div class="notice notice-success"><p>' . $result['message'] . '</p>';
                                echo '<p>Generated: ' . $result['progress_records'] . ' progress records, ' . $result['activity_records'] . ' activity records</p></div>';
                            }
                        } elseif (isset($_POST['clear_data'])) {
                            $result = LER_Dev_Utils::clear_sample_data();
                            echo '<div class="notice notice-success"><p>' . $result['message'] . '</p>';
                            echo '<p>Deleted: ' . $result['deleted_records'] . ' records</p></div>';
                        } elseif (isset($_POST['test_api'])) {
                            $results = LER_Dev_Utils::test_api_endpoints();
                            echo '<div class="notice notice-info"><p>API Test Results:</p>';
                            echo '<pre>' . print_r($results, true) . '</pre></div>';
                        } elseif (isset($_POST['db_stats'])) {
                            $stats = LER_Dev_Utils::get_database_stats();
                            echo '<div class="notice notice-info"><p>Database Statistics:</p>';
                            echo '<table class="widefat">';
                            echo '<thead><tr><th>Table</th><th>Description</th><th>Records</th></tr></thead><tbody>';
                            foreach ($stats as $table => $data) {
                                echo '<tr><td>' . $table . '</td><td>' . $data['description'] . '</td><td>' . $data['count'] . '</td></tr>';
                            }
                            echo '</tbody></table></div>';
                        }
                    }
                    ?>
                </div>
                <?php
            }
        );
    });
}
