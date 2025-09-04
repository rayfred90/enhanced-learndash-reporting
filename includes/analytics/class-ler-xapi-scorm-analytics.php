<?php

/**
 * xAPI/SCORM Analytics Class
 *
 * Handles tracking of xAPI statements and SCORM completion and success rates.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_XAPI_SCORM_Analytics {

    /**
     * Get xAPI statements
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_xapi_statements() {
        global $wpdb;

        $xapi_statements = $wpdb->get_results("
            SELECT
                statement_id,
                actor_id,
                verb,
                object_id,
                timestamp
            FROM {$wpdb->prefix}ler_xapi_statements
            ORDER BY timestamp DESC
        ");

        return $xapi_statements;
    }

    /**
     * Get SCORM completion and success rates
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_scorm_completion() {
        global $wpdb;

        $scorm_completion = $wpdb->get_results("
            SELECT
                user_id,
                course_id,
                completion_status,
                success_status,
                last_completed
            FROM {$wpdb->prefix}ler_scorm_tracking
            ORDER BY last_completed DESC
        ");

        return $scorm_completion;
    }

    /**
     * Get integration with external eLearning platforms
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_external_integration() {
        global $wpdb;

        $external_integration = $wpdb->get_results("
            SELECT
                user_id,
                platform,
                integration_status,
                last_synced
            FROM {$wpdb->prefix}ler_external_integration
            ORDER BY last_synced DESC
        ");

        return $external_integration;
    }
}