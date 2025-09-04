<?php

/**
 * GamiPress Integration Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_GamiPress_Integration {

    /**
     * Initialize the integration
     *
     * @since    1.0.0
     */
    public function init() {
        if (!class_exists('GamiPress')) {
            return;
        }

        // Hook into GamiPress events
        add_action('gamipress_award_points', array($this, 'track_points_award'), 10, 5);
        add_action('gamipress_deduct_points', array($this, 'track_points_deduct'), 10, 5);
        add_action('gamipress_award_achievement', array($this, 'track_achievement_award'), 10, 5);
        add_action('gamipress_revoke_achievement', array($this, 'track_achievement_revoke'), 10, 5);
        add_action('gamipress_update_user_rank', array($this, 'track_rank_update'), 10, 5);

        // Sync existing data
        add_action('init', array($this, 'sync_existing_data'));
    }

    /**
     * Sync existing GamiPress data
     *
     * @since    1.0.0
     */
    public function sync_existing_data() {
        if (get_option('ler_gamipress_synced') && !isset($_GET['ler_sync'])) {
            return;
        }

        $this->sync_user_points();
        $this->sync_user_achievements();
        $this->sync_user_ranks();
        $this->sync_points_history();
        
        update_option('ler_gamipress_synced', time());
    }

    /**
     * Sync user points
     *
     * @since    1.0.0
     */
    private function sync_user_points() {
        global $wpdb;

        // Get all point types
        $point_types = gamipress_get_points_types();

        foreach ($point_types as $point_type => $point_data) {
            // Get users with points for this type
            $users_with_points = $wpdb->get_results($wpdb->prepare("
                SELECT user_id, meta_value as points
                FROM {$wpdb->usermeta}
                WHERE meta_key = %s
                AND meta_value > 0
            ", '_gamipress_' . $point_type . '_points'));

            foreach ($users_with_points as $user_points) {
                // Check if already tracked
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
                }
            }
        }
    }

    /**
     * Sync user achievements
     *
     * @since    1.0.0
     */
    private function sync_user_achievements() {
        global $wpdb;

        // Get all user achievements
        $user_achievements = $wpdb->get_results("
            SELECT ue.*, p.post_title as achievement_title, p.post_type as achievement_type
            FROM {$wpdb->prefix}gamipress_user_earnings ue
            INNER JOIN {$wpdb->posts} p ON ue.post_id = p.ID
            WHERE p.post_type IN ('achievement-type', 'badge', 'step')
            ORDER BY ue.date DESC
        ");

        foreach ($user_achievements as $achievement) {
            // Check if already tracked
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_gamification_events 
                WHERE user_id = %d AND achievement_id = %s AND event_type = 'achievement_earned'
                AND created_at = %s
            ", $achievement->user_id, $achievement->post_id, $achievement->date));

            if (!$exists) {
                $wpdb->insert(
                    $wpdb->prefix . 'ler_gamification_events',
                    array(
                        'user_id' => $achievement->user_id,
                        'event_type' => 'achievement_earned',
                        'achievement_id' => $achievement->post_id,
                        'achievement_name' => $achievement->achievement_title,
                        'metadata' => json_encode(array(
                            'achievement_type' => $achievement->achievement_type,
                            'earning_id' => $achievement->user_earning_id,
                            'points' => $achievement->points ?? 0
                        )),
                        'created_at' => $achievement->date
                    ),
                    array('%d', '%s', '%s', '%s', '%s', '%s')
                );
            }
        }
    }

    /**
     * Sync user ranks
     *
     * @since    1.0.0
     */
    private function sync_user_ranks() {
        global $wpdb;

        // Get all rank types
        $rank_types = gamipress_get_rank_types();

        foreach ($rank_types as $rank_type => $rank_data) {
            // Get users with ranks for this type
            $users_with_ranks = $wpdb->get_results($wpdb->prepare("
                SELECT user_id, meta_value as rank_id
                FROM {$wpdb->usermeta}
                WHERE meta_key = %s
                AND meta_value > 0
            ", '_gamipress_' . $rank_type . '_rank'));

            foreach ($users_with_ranks as $user_rank) {
                $rank_post = get_post($user_rank->rank_id);
                if (!$rank_post) continue;

                // Check if already tracked
                $exists = $wpdb->get_var($wpdb->prepare("
                    SELECT id FROM {$wpdb->prefix}ler_gamification_events 
                    WHERE user_id = %d AND event_type = 'rank_earned' AND rank_level = %d
                ", $user_rank->user_id, $user_rank->rank_id));

                if (!$exists) {
                    $wpdb->insert(
                        $wpdb->prefix . 'ler_gamification_events',
                        array(
                            'user_id' => $user_rank->user_id,
                            'event_type' => 'rank_earned',
                            'rank_level' => $user_rank->rank_id,
                            'rank_name' => $rank_post->post_title,
                            'metadata' => json_encode(array(
                                'rank_type' => $rank_type,
                                'rank_priority' => get_post_meta($user_rank->rank_id, '_gamipress_priority', true)
                            )),
                            'created_at' => current_time('mysql')
                        ),
                        array('%d', '%s', '%d', '%s', '%s', '%s')
                    );
                }
            }
        }
    }

    /**
     * Sync points history
     *
     * @since    1.0.0
     */
    private function sync_points_history() {
        global $wpdb;

        // Get recent points logs (last 90 days)
        $points_logs = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}gamipress_logs
            WHERE type = 'points_award' OR type = 'points_deduct'
            AND date >= %s
            ORDER BY date DESC
            LIMIT 1000
        ", date('Y-m-d H:i:s', strtotime('-90 days'))));

        foreach ($points_logs as $log) {
            // Check if already tracked
            $exists = $wpdb->get_var($wpdb->prepare("
                SELECT id FROM {$wpdb->prefix}ler_gamification_events 
                WHERE user_id = %d AND event_type = %s AND created_at = %s
                AND points_awarded = %d
            ", $log->user_id, $log->type, $log->date, $log->points ?? 0));

            if (!$exists) {
                $wpdb->insert(
                    $wpdb->prefix . 'ler_gamification_events',
                    array(
                        'user_id' => $log->user_id,
                        'event_type' => $log->type,
                        'points_awarded' => $log->type === 'points_deduct' ? -abs($log->points ?? 0) : ($log->points ?? 0),
                        'metadata' => json_encode(array(
                            'log_id' => $log->log_id,
                            'title' => $log->title,
                            'description' => $log->description,
                            'access' => $log->access
                        )),
                        'created_at' => $log->date
                    ),
                    array('%d', '%s', '%d', '%s', '%s')
                );
            }
        }
    }

    /**
     * Track points award
     *
     * @since    1.0.0
     * @param    int     $user_id      User ID
     * @param    int     $points       Points awarded
     * @param    string  $points_type  Points type
     * @param    array   $meta         Additional meta
     * @param    int     $log_id       Log ID
     */
    public function track_points_award($user_id, $points, $points_type, $meta, $log_id) {
        global $wpdb;

        $points_type_data = gamipress_get_points_type($points_type);

        $wpdb->insert(
            $wpdb->prefix . 'ler_gamification_events',
            array(
                'user_id' => $user_id,
                'event_type' => 'points_award',
                'points_awarded' => $points,
                'achievement_id' => $points_type,
                'achievement_name' => $points_type_data['plural_name'] ?? $points_type,
                'metadata' => json_encode(array(
                    'points_type' => $points_type,
                    'log_id' => $log_id,
                    'meta' => $meta,
                    'current_balance' => gamipress_get_user_points($user_id, $points_type)
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%d', '%s', '%s', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'gamification', 'points_award', 'points', $log_id, array(
            'points' => $points,
            'points_type' => $points_type
        ));
    }

    /**
     * Track points deduction
     *
     * @since    1.0.0
     * @param    int     $user_id      User ID
     * @param    int     $points       Points deducted
     * @param    string  $points_type  Points type
     * @param    array   $meta         Additional meta
     * @param    int     $log_id       Log ID
     */
    public function track_points_deduct($user_id, $points, $points_type, $meta, $log_id) {
        global $wpdb;

        $points_type_data = gamipress_get_points_type($points_type);

        $wpdb->insert(
            $wpdb->prefix . 'ler_gamification_events',
            array(
                'user_id' => $user_id,
                'event_type' => 'points_deduct',
                'points_awarded' => -abs($points), // Negative for deduction
                'achievement_id' => $points_type,
                'achievement_name' => $points_type_data['plural_name'] ?? $points_type,
                'metadata' => json_encode(array(
                    'points_type' => $points_type,
                    'log_id' => $log_id,
                    'meta' => $meta,
                    'current_balance' => gamipress_get_user_points($user_id, $points_type)
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%d', '%s', '%s', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'gamification', 'points_deduct', 'points', $log_id, array(
            'points' => $points,
            'points_type' => $points_type
        ));
    }

    /**
     * Track achievement award
     *
     * @since    1.0.0
     * @param    int     $user_id        User ID
     * @param    int     $achievement_id Achievement ID
     * @param    string  $trigger        Trigger
     * @param    int     $site_id        Site ID
     * @param    array   $args           Additional args
     */
    public function track_achievement_award($user_id, $achievement_id, $trigger, $site_id, $args) {
        global $wpdb;

        $achievement = get_post($achievement_id);
        if (!$achievement) return;

        $wpdb->insert(
            $wpdb->prefix . 'ler_gamification_events',
            array(
                'user_id' => $user_id,
                'event_type' => 'achievement_earned',
                'achievement_id' => $achievement_id,
                'achievement_name' => $achievement->post_title,
                'metadata' => json_encode(array(
                    'achievement_type' => $achievement->post_type,
                    'trigger' => $trigger,
                    'site_id' => $site_id,
                    'args' => $args
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'gamification', 'achievement_earned', 'achievement', $achievement_id, array(
            'achievement_title' => $achievement->post_title,
            'trigger' => $trigger
        ));
    }

    /**
     * Track achievement revoke
     *
     * @since    1.0.0
     * @param    int     $user_id        User ID
     * @param    int     $achievement_id Achievement ID
     * @param    string  $trigger        Trigger
     * @param    int     $site_id        Site ID
     * @param    array   $args           Additional args
     */
    public function track_achievement_revoke($user_id, $achievement_id, $trigger, $site_id, $args) {
        global $wpdb;

        $achievement = get_post($achievement_id);
        if (!$achievement) return;

        $wpdb->insert(
            $wpdb->prefix . 'ler_gamification_events',
            array(
                'user_id' => $user_id,
                'event_type' => 'achievement_revoked',
                'achievement_id' => $achievement_id,
                'achievement_name' => $achievement->post_title,
                'metadata' => json_encode(array(
                    'achievement_type' => $achievement->post_type,
                    'trigger' => $trigger,
                    'site_id' => $site_id,
                    'args' => $args
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'gamification', 'achievement_revoked', 'achievement', $achievement_id, array(
            'achievement_title' => $achievement->post_title,
            'trigger' => $trigger
        ));
    }

    /**
     * Track rank update
     *
     * @since    1.0.0
     * @param    int     $user_id    User ID
     * @param    int     $new_rank   New rank ID
     * @param    int     $old_rank   Old rank ID
     * @param    string  $rank_type  Rank type
     * @param    array   $args       Additional args
     */
    public function track_rank_update($user_id, $new_rank, $old_rank, $rank_type, $args) {
        global $wpdb;

        $new_rank_post = get_post($new_rank);
        $old_rank_post = get_post($old_rank);

        $wpdb->insert(
            $wpdb->prefix . 'ler_gamification_events',
            array(
                'user_id' => $user_id,
                'event_type' => 'rank_earned',
                'rank_level' => $new_rank,
                'rank_name' => $new_rank_post ? $new_rank_post->post_title : 'Unknown Rank',
                'metadata' => json_encode(array(
                    'rank_type' => $rank_type,
                    'old_rank' => $old_rank,
                    'old_rank_name' => $old_rank_post ? $old_rank_post->post_title : 'Unknown Rank',
                    'args' => $args
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%d', '%s', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'gamification', 'rank_update', 'rank', $new_rank, array(
            'new_rank_title' => $new_rank_post ? $new_rank_post->post_title : 'Unknown Rank',
            'old_rank_title' => $old_rank_post ? $old_rank_post->post_title : 'Unknown Rank',
            'rank_type' => $rank_type
        ));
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
                'object_name' => $this->get_object_name($object_type, $object_id),
                'metadata' => json_encode($metadata),
                'session_id' => session_id(),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s')
        );
    }

    /**
     * Get object name for logging
     *
     * @since    1.0.0
     * @param    string  $object_type  Object type
     * @param    int     $object_id    Object ID
     * @return   string  Object name
     */
    private function get_object_name($object_type, $object_id) {
        switch ($object_type) {
            case 'achievement':
            case 'rank':
                $post = get_post($object_id);
                return $post ? $post->post_title : 'Unknown ' . ucfirst($object_type);
            case 'points':
                return 'Points Transaction #' . $object_id;
            default:
                return ucfirst($object_type) . ' #' . $object_id;
        }
    }
}