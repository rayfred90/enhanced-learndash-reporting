<?php

/**
 * Performance Optimization Analytics Class
 *
 * Handles tracking of dashboard load times, caching effectiveness, resource utilization, and user experience metrics.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Performance_Optimization_Analytics {

    /**
     * Get dashboard load times
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_dashboard_load_times() {
        global $wpdb;

        $load_times = $wpdb->get_results("
            SELECT
                user_id,
                dashboard_id,
                load_time,
                timestamp
            FROM {$wpdb->prefix}ler_dashboard_load_times
            ORDER BY timestamp DESC
        ");

        return $load_times;
    }

    /**
     * Get caching effectiveness
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_caching_effectiveness() {
        global $wpdb;

        $caching_effectiveness = $wpdb->get_results("
            SELECT
                cache_type,
                hit_rate,
                miss_rate,
                timestamp
            FROM {$wpdb->prefix}ler_caching_stats
            ORDER BY timestamp DESC
        ");

        return $caching_effectiveness;
    }

    /**
     * Get resource utilization
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_resource_utilization() {
        global $wpdb;

        $resource_utilization = $wpdb->get_results("
            SELECT
                resource_type,
                usage_percentage,
                timestamp
            FROM {$wpdb->prefix}ler_resource_utilization
            ORDER BY timestamp DESC
        ");

        return $resource_utilization;
    }

    /**
     * Get user experience metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_user_experience_metrics() {
        global $wpdb;

        $user_experience = $wpdb->get_results("
            SELECT
                user_id,
                session_duration,
                page_views,
                timestamp
            FROM {$wpdb->prefix}ler_user_experience
            ORDER BY timestamp DESC
        ");

        return $user_experience;
    }
}