<?php

/**
 * Gamification Analytics Class
 *
 * Handles tracking of gamification elements, progress, and leaderboards.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Gamification_Analytics {

    /**
     * Get user engagement with gamification elements
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_user_engagement() {
        global $wpdb;

        $user_engagement = $wpdb->get_results("
            SELECT
                user_id,
                SUM(points) as total_points,
                COUNT(DISTINCT badge_id) as badges_earned,
                COUNT(DISTINCT achievement_id) as achievements_unlocked
            FROM {$wpdb->prefix}ler_gamification
            GROUP BY user_id
            ORDER BY total_points DESC
        ");

        return $user_engagement;
    }

    /**
     * Get progress tracking for gamified activities
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_progress_tracking() {
        global $wpdb;

        $progress_tracking = $wpdb->get_results("
            SELECT
                user_id,
                activity_id,
                progress_percentage,
                last_updated
            FROM {$wpdb->prefix}ler_gamification_progress
            ORDER BY last_updated DESC
        ");

        return $progress_tracking;
    }

    /**
     * Get leaderboard metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_leaderboard() {
        global $wpdb;

        $leaderboard = $wpdb->get_results("
            SELECT
                user_id,
                username,
                total_points,
                rank
            FROM (
                SELECT
                    user_id,
                    user_login as username,
                    SUM(points) as total_points,
                    @rank := @rank + 1 as rank
                FROM {$wpdb->prefix}ler_gamification
                JOIN {$wpdb->users} ON {$wpdb->prefix}ler_gamification.user_id = {$wpdb->users}.ID
                CROSS JOIN (SELECT @rank := 0) r
                GROUP BY user_id
                ORDER BY total_points DESC
            ) as leaderboard
        ");

        return $leaderboard;
    }
}