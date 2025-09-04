<?php

/**
 * Database management class for LER plugin.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/database
 */
class LER_Database {

    /**
     * Database version
     */
    const DB_VERSION = '1.0.0';

    /**
     * Create all plugin tables
     *
     * @since    1.0.0
     */
    public static function create_tables() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // User activity events table
        $table_user_events = $wpdb->prefix . 'ler_user_events';
        $sql_user_events = "CREATE TABLE $table_user_events (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            event_type varchar(50) NOT NULL,
            event_action varchar(50) NOT NULL,
            object_type varchar(50) NOT NULL,
            object_id bigint(20) NOT NULL,
            object_name varchar(255) DEFAULT NULL,
            metadata longtext DEFAULT NULL,
            session_id varchar(255) DEFAULT NULL,
            ip_address varchar(45) DEFAULT NULL,
            user_agent text DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_event_type (event_type),
            INDEX idx_event_action (event_action),
            INDEX idx_object_type (object_type),
            INDEX idx_object_id (object_id),
            INDEX idx_created_at (created_at),
            INDEX idx_session_id (session_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Course analytics table
        $table_course_analytics = $wpdb->prefix . 'ler_course_analytics';
        $sql_course_analytics = "CREATE TABLE $table_course_analytics (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            course_id bigint(20) NOT NULL,
            user_id bigint(20) NOT NULL,
            enrollment_date timestamp NULL,
            start_date timestamp NULL,
            completion_date timestamp NULL,
            last_access_date timestamp NULL,
            progress_percentage decimal(5,2) DEFAULT 0.00,
            time_spent_minutes int(11) DEFAULT 0,
            lessons_completed int(11) DEFAULT 0,
            lessons_total int(11) DEFAULT 0,
            topics_completed int(11) DEFAULT 0,
            topics_total int(11) DEFAULT 0,
            assignments_completed int(11) DEFAULT 0,
            assignments_total int(11) DEFAULT 0,
            status varchar(20) DEFAULT 'not_started',
            score decimal(5,2) DEFAULT NULL,
            certificate_earned tinyint(1) DEFAULT 0,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_course_id (course_id),
            INDEX idx_user_id (user_id),
            INDEX idx_status (status),
            INDEX idx_completion_date (completion_date),
            INDEX idx_enrollment_date (enrollment_date),
            UNIQUE KEY unique_user_course (user_id, course_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Quiz/Assessment analytics table
        $table_quiz_analytics = $wpdb->prefix . 'ler_quiz_analytics';
        $sql_quiz_analytics = "CREATE TABLE $table_quiz_analytics (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            quiz_id bigint(20) NOT NULL,
            user_id bigint(20) NOT NULL,
            course_id bigint(20) DEFAULT NULL,
            attempt_number int(11) DEFAULT 1,
            started_at timestamp NULL,
            completed_at timestamp NULL,
            time_spent_minutes int(11) DEFAULT 0,
            score decimal(5,2) DEFAULT NULL,
            max_score decimal(5,2) DEFAULT NULL,
            percentage decimal(5,2) DEFAULT NULL,
            passed tinyint(1) DEFAULT 0,
            questions_total int(11) DEFAULT 0,
            questions_correct int(11) DEFAULT 0,
            questions_incorrect int(11) DEFAULT 0,
            questions_skipped int(11) DEFAULT 0,
            status varchar(20) DEFAULT 'in_progress',
            answers_data longtext DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_quiz_id (quiz_id),
            INDEX idx_user_id (user_id),
            INDEX idx_course_id (course_id),
            INDEX idx_status (status),
            INDEX idx_completed_at (completed_at),
            INDEX idx_passed (passed),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // xAPI statements table for external content
        $table_xapi_statements = $wpdb->prefix . 'ler_xapi_statements';
        $sql_xapi_statements = "CREATE TABLE $table_xapi_statements (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            statement_id varchar(255) NOT NULL,
            actor_id varchar(255) NOT NULL,
            actor_name varchar(255) DEFAULT NULL,
            verb varchar(50) NOT NULL,
            object_id varchar(255) NOT NULL,
            object_name varchar(255) DEFAULT NULL,
            object_type varchar(50) DEFAULT NULL,
            result_score decimal(5,2) DEFAULT NULL,
            result_success tinyint(1) DEFAULT NULL,
            result_completion tinyint(1) DEFAULT NULL,
            context_data longtext DEFAULT NULL,
            timestamp timestamp NULL,
            stored timestamp DEFAULT CURRENT_TIMESTAMP,
            authority varchar(255) DEFAULT NULL,
            voided tinyint(1) DEFAULT 0,
            INDEX idx_statement_id (statement_id),
            INDEX idx_actor_id (actor_id),
            INDEX idx_verb (verb),
            INDEX idx_object_id (object_id),
            INDEX idx_object_type (object_type),
            INDEX idx_timestamp (timestamp),
            INDEX idx_voided (voided),
            UNIQUE KEY unique_statement_id (statement_id),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // User sessions table for engagement tracking
        $table_user_sessions = $wpdb->prefix . 'ler_user_sessions';
        $sql_user_sessions = "CREATE TABLE $table_user_sessions (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            session_id varchar(255) NOT NULL,
            started_at timestamp DEFAULT CURRENT_TIMESTAMP,
            ended_at timestamp NULL,
            last_activity timestamp DEFAULT CURRENT_TIMESTAMP,
            duration_minutes int(11) DEFAULT 0,
            pages_visited int(11) DEFAULT 0,
            actions_count int(11) DEFAULT 0,
            ip_address varchar(45) DEFAULT NULL,
            user_agent text DEFAULT NULL,
            device_type varchar(20) DEFAULT NULL,
            browser varchar(50) DEFAULT NULL,
            platform varchar(50) DEFAULT NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_session_id (session_id),
            INDEX idx_started_at (started_at),
            INDEX idx_ended_at (ended_at),
            INDEX idx_device_type (device_type),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Gamification events table
        $table_gamification = $wpdb->prefix . 'ler_gamification_events';
        $sql_gamification = "CREATE TABLE $table_gamification (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            event_type varchar(50) NOT NULL,
            points_awarded int(11) DEFAULT 0,
            badge_id varchar(100) DEFAULT NULL,
            badge_name varchar(255) DEFAULT NULL,
            achievement_id varchar(100) DEFAULT NULL,
            achievement_name varchar(255) DEFAULT NULL,
            rank_level int(11) DEFAULT NULL,
            rank_name varchar(100) DEFAULT NULL,
            related_object_type varchar(50) DEFAULT NULL,
            related_object_id bigint(20) DEFAULT NULL,
            metadata longtext DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_event_type (event_type),
            INDEX idx_badge_id (badge_id),
            INDEX idx_achievement_id (achievement_id),
            INDEX idx_created_at (created_at),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Community engagement table
        $table_community = $wpdb->prefix . 'ler_community_engagement';
        $sql_community = "CREATE TABLE $table_community (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            activity_type varchar(50) NOT NULL,
            activity_action varchar(50) NOT NULL,
            group_id bigint(20) DEFAULT NULL,
            group_name varchar(255) DEFAULT NULL,
            forum_id bigint(20) DEFAULT NULL,
            forum_name varchar(255) DEFAULT NULL,
            topic_id bigint(20) DEFAULT NULL,
            topic_title varchar(255) DEFAULT NULL,
            content_id bigint(20) DEFAULT NULL,
            content_type varchar(50) DEFAULT NULL,
            engagement_score decimal(5,2) DEFAULT 0.00,
            metadata longtext DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_activity_type (activity_type),
            INDEX idx_group_id (group_id),
            INDEX idx_forum_id (forum_id),
            INDEX idx_created_at (created_at),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Interventions table
        $table_interventions = $wpdb->prefix . 'ler_interventions';
        $sql_interventions = "CREATE TABLE $table_interventions (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            intervention_type varchar(50) NOT NULL,
            intervention_date timestamp DEFAULT CURRENT_TIMESTAMP,
            status varchar(20) DEFAULT 'pending',
            notes text DEFAULT NULL,
            assigned_by bigint(20) DEFAULT NULL,
            due_date timestamp NULL,
            completed_date timestamp NULL,
            outcome varchar(100) DEFAULT NULL,
            metadata longtext DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_intervention_type (intervention_type),
            INDEX idx_status (status),
            INDEX idx_intervention_date (intervention_date),
            INDEX idx_assigned_by (assigned_by),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Quiz attempts table
        $table_quiz_attempts = $wpdb->prefix . 'ler_quiz_attempts';
        $sql_quiz_attempts = "CREATE TABLE $table_quiz_attempts (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            quiz_id bigint(20) NOT NULL,
            course_id bigint(20) DEFAULT NULL,
            attempt_number int(11) DEFAULT 1,
            started_at timestamp NULL,
            completed_at timestamp NULL,
            score decimal(5,2) DEFAULT NULL,
            passed tinyint(1) DEFAULT 0,
            time_spent_minutes int(11) DEFAULT 0,
            answers longtext DEFAULT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user_id (user_id),
            INDEX idx_quiz_id (quiz_id),
            INDEX idx_course_id (course_id),
            INDEX idx_started_at (started_at),
            PRIMARY KEY (id)
        ) $charset_collate;";

        // Reports cache table
        $table_reports_cache = $wpdb->prefix . 'ler_reports_cache';
        $sql_reports_cache = "CREATE TABLE $table_reports_cache (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            cache_key varchar(255) NOT NULL,
            report_type varchar(50) NOT NULL,
            parameters longtext DEFAULT NULL,
            data longtext NOT NULL,
            expires_at timestamp NOT NULL,
            created_at timestamp DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_cache_key (cache_key),
            INDEX idx_report_type (report_type),
            INDEX idx_expires_at (expires_at),
            UNIQUE KEY unique_cache_key (cache_key),
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

        // Execute table creation
        dbDelta($sql_user_events);
        dbDelta($sql_course_analytics);
        dbDelta($sql_quiz_analytics);
        dbDelta($sql_xapi_statements);
        dbDelta($sql_user_sessions);
        dbDelta($sql_gamification);
        dbDelta($sql_community);
        dbDelta($sql_interventions);
        dbDelta($sql_quiz_attempts);
        dbDelta($sql_reports_cache);

        // Update database version
        update_option('ler_db_version', self::DB_VERSION);
    }

    /**
     * Get table name with prefix
     *
     * @since    1.0.0
     * @param    string    $table_name    The table name without prefix
     * @return   string                   The table name with prefix
     */
    public static function get_table_name($table_name) {
        global $wpdb;
        return $wpdb->prefix . 'ler_' . $table_name;
    }

    /**
     * Check if tables exist
     *
     * @since    1.0.0
     * @return   bool
     */
    public static function tables_exist() {
        global $wpdb;
        
        $tables = array(
            'user_events',
            'course_analytics',
            'quiz_analytics',
            'xapi_statements',
            'user_sessions',
            'gamification_events',
            'community_engagement',
            'reports_cache'
        );

        foreach ($tables as $table) {
            $table_name = self::get_table_name($table);
            $result = $wpdb->get_var("SHOW TABLES LIKE '$table_name'");
            if ($result != $table_name) {
                return false;
            }
        }

        return true;
    }

    /**
     * Clean old data based on retention period
     *
     * @since    1.0.0
     */
    public static function cleanup_old_data() {
        global $wpdb;

        $retention_days = get_option('ler_retention_period', 365);
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$retention_days} days"));

        // Clean old user events
        $wpdb->query($wpdb->prepare(
            "DELETE FROM " . self::get_table_name('user_events') . " WHERE created_at < %s",
            $cutoff_date
        ));

        // Clean old user sessions
        $wpdb->query($wpdb->prepare(
            "DELETE FROM " . self::get_table_name('user_sessions') . " WHERE started_at < %s",
            $cutoff_date
        ));

        // Clean expired cache
        $wpdb->query(
            "DELETE FROM " . self::get_table_name('reports_cache') . " WHERE expires_at < NOW()"
        );
    }
}
