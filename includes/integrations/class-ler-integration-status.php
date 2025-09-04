<?php

/**
 * Integration Status Class
 *
 * Provides status and health monitoring for all integrations.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_Integration_Status {

    /**
     * Get comprehensive status of all integrations
     *
     * @since    1.0.0
     * @return   array
     */
    public static function get_comprehensive_status() {
        return array(
            'wordpress' => self::get_wordpress_status(),
            'learndash' => self::get_learndash_status(),
            'database' => self::get_database_status(),
            'analytics' => self::get_analytics_status(),
            'integrations' => self::get_integration_status(),
            'data_collection' => self::get_data_collection_status(),
            'last_updated' => current_time('mysql'),
            'health_score' => self::calculate_health_score()
        );
    }

    /**
     * Get WordPress status information
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_wordpress_status() {
        global $wp_version;

        return array(
            'version' => $wp_version,
            'multisite' => is_multisite(),
            'debug_mode' => WP_DEBUG,
            'rest_api_enabled' => rest_get_url_prefix() !== '',
            'wp_cron_enabled' => defined('DISABLE_WP_CRON') ? !DISABLE_WP_CRON : true,
            'cache_enabled' => defined('WP_CACHE') && WP_CACHE,
            'status' => 'active'
        );
    }

    /**
     * Get LearnDash status information
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_learndash_status() {
        $status = array(
            'active' => defined('LEARNDASH_VERSION'),
            'version' => defined('LEARNDASH_VERSION') ? LEARNDASH_VERSION : null,
            'min_version_required' => '3.0.0'
        );

        if ($status['active']) {
            // Check for required LearnDash functions
            $functions_check = array(
                'learndash_course_progress' => function_exists('learndash_course_progress'),
                'learndash_get_course_lessons_list' => function_exists('learndash_get_course_lessons_list'),
                'learndash_get_user_progress' => function_exists('learndash_get_user_progress'),
                'learndash_quiz_completed' => has_action('learndash_quiz_completed')
            );

            $status['functions_available'] = $functions_check;
            $status['functions_count'] = count(array_filter($functions_check));
            $status['functions_total'] = count($functions_check);
            $status['status'] = ($status['functions_count'] === $status['functions_total']) ? 'healthy' : 'partial';
        } else {
            $status['status'] = 'not_active';
        }

        return $status;
    }

    /**
     * Get database status information
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_database_status() {
        global $wpdb;

        $status = array(
            'tables_exist' => false,
            'tables_list' => array(),
            'table_counts' => array(),
            'connection_status' => 'unknown'
        );

        // Check database connection
        $status['connection_status'] = ($wpdb instanceof wpdb) ? 'connected' : 'disconnected';

        // Define expected tables
        $expected_tables = array(
            'ler_course_analytics',
            'ler_quiz_analytics',
            'ler_user_events',
            'ler_xapi_statements',
            'ler_user_sessions',
            'ler_gamification_events',
            'ler_community_engagement',
            'ler_reports_cache'
        );

        $tables_exist = true;
        $table_counts = array();

        foreach ($expected_tables as $table_name) {
            $full_table_name = $wpdb->prefix . $table_name;

            // Check if table exists
            $table_exists = $wpdb->get_var($wpdb->prepare(
                "SHOW TABLES LIKE %s",
                $full_table_name
            ));

            $status['tables_list'][$table_name] = ($table_exists === $full_table_name);

            if ($table_exists === $full_table_name) {
                // Get row count
                $count = $wpdb->get_var("SELECT COUNT(*) FROM {$full_table_name}");
                $table_counts[$table_name] = intval($count);
            } else {
                $tables_exist = false;
                $table_counts[$table_name] = 0;
            }
        }

        $status['tables_exist'] = $tables_exist;
        $status['table_counts'] = $table_counts;
        $status['status'] = $tables_exist ? 'healthy' : 'tables_missing';

        return $status;
    }

    /**
     * Get analytics classes status
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_analytics_status() {
        return array(
            'dashboard' => self::check_class_exists('LER_Dashboard_Analytics'),
            'user' => self::check_class_exists('LER_User_Analytics'),
            'course' => self::check_class_exists('LER_Course_Analytics'),
            'assessment' => self::check_class_exists('LER_Assessment_Analytics'),
            'community' => self::check_class_exists('LER_Community_Analytics'),
            'gamification' => self::check_class_exists('LER_Gamification_Analytics'),
            'extr_content' => self::check_class_exists('LER_Extern_Content_Analytics'),
            'business' => self::check_class_exists('LER_Business_Analytics')
        );
    }

    /**
     * Get integration status
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_integration_status() {
        return array(
            'learndash_integration' => self::check_class_exists('LER_LearnDash_Integration'),
            'data_hooks' => self::check_integration_hooks(),
            'cron_jobs' => self::check_cron_jobs()
        );
    }

    /**
     * Get data collection status
     *
     * @since    1.0.0
     * @return   array
     */
    private static function get_data_collection_status() {
        global $wpdb;

        $status = array(
            'events_today' => 0,
            'events_this_week' => 0,
            'events_this_month' => 0,
            'user_sessions' => 0,
            'collection_active' => false
        );

        // Check data collection activity
        if (self::get_database_status()['tables_exist']) {
            $today = date('Y-m-d');
            $week_start = date('Y-m-d', strtotime('monday this week'));
            $month_start = date('Y-m-01');

            // Events today
            $status['events_today'] = intval($wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}ler_user_events WHERE DATE(created_at) = %s",
                $today
            )));

            // Events this week
            $status['events_this_week'] = intval($wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}ler_user_events WHERE DATE(created_at) >= %s",
                $week_start
            )));

            // Events this month
            $status['events_this_month'] = intval($wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}ler_user_events WHERE DATE(created_at) >= %s",
                $month_start
            )));

            // User sessions
            $status['user_sessions'] = intval($wpdb->get_var(
                "SELECT COUNT(*) FROM {$wpdb->prefix}ler_user_sessions"
            ));

            // Determine if collection is active (data within last 24 hours)
            $status['collection_active'] = $status['events_today'] > 0;
        }

        return $status;
    }

    /**
     * Calculate overall health score (0-100)
     *
     * @since    1.0.0
     * @return   int
     */
    private static function calculate_health_score() {
        $status = self::get_comprehensive_status();
        $score = 0;

        // WordPress core (20 points)
        if ($status['wordpress']['status'] === 'active') {
            $score += 20;
        }

        // LearnDash integration (30 points)
        if ($status['learndash']['active'] && $status['learndash']['status'] === 'healthy') {
            $score += 30;
        } elseif ($status['learndash']['active']) {
            $score += 15; // Partial credit for being active
        }

        // Database (25 points)
        if ($status['database']['tables_exist']) {
            $score += 25;
        }

        // Data collection (15 points)
        if ($status['data_collection']['collection_active']) {
            $score += 15;
        } elseif ($status['data_collection']['events_this_month'] > 0) {
            $score += 10; // Partial credit for historical data
        }

        // Integrations (10 points)
        if (!empty($status['integrations'])) {
            $score += 10;
        }

        return min(100, max(0, $score));
    }

    /**
     * Check if a class exists
     *
     * @since    1.0.0
     * @param    string $class_name Class name
     * @return   array
     */
    private static function check_class_exists($class_name) {
        return array(
            'exists' => class_exists($class_name),
            'loaded' => class_exists($class_name)
        );
    }

    /**
     * Check integration hooks
     *
     * @since    1.0.0
     * @return   array
     */
    private static function check_integration_hooks() {
        $hooks = array(
            'learndash_course_completed',
            'learndash_course_enrolled',
            'learndash_quiz_completed',
            'learndash_lesson_completed',
            'learndash_topic_completed',
            'wp_login'
        );

        $hook_status = array();
        foreach ($hooks as $hook) {
            $hook_status[$hook] = has_action($hook) !== false;
        }

        return $hook_status;
    }

    /**
     * Check cron job status
     *
     * @since    1.0.0
     * @return   array
     */
    private static function check_cron_jobs() {
        return array(
            'ler_hourly_data_process' => wp_next_scheduled('ler_hourly_data_process') ? 'scheduled' : 'not_scheduled',
            'ler_daily_data_process' => wp_next_scheduled('ler_daily_data_process') ? 'scheduled' : 'not_scheduled'
        );
    }
}