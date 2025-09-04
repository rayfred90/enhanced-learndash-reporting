<?php

/**
 * BuddyPress/BuddyBoss Integration Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_BuddyPress_Integration {

    /**
     * Initialize the integration
     *
     * @since    1.0.0
     */
    public function init() {
        if (!function_exists('bp_is_active')) {
            return;
        }

        // Hook into BuddyPress/BuddyBoss events
        add_action('bp_activity_add', array($this, 'track_activity_post'), 10, 1);
        add_action('groups_join_group', array($this, 'track_group_join'), 10, 2);
        add_action('groups_leave_group', array($this, 'track_group_leave'), 10, 2);
        add_action('bp_forums_new_topic', array($this, 'track_forum_topic'), 10, 1);
        add_action('bp_forums_new_reply', array($this, 'track_forum_reply'), 10, 1);
        add_action('messages_message_sent', array($this, 'track_message_sent'), 10, 1);

        // Sync existing data
        add_action('init', array($this, 'sync_existing_data'));
    }

    /**
     * Sync existing BuddyPress data
     *
     * @since    1.0.0
     */
    public function sync_existing_data() {
        if (get_option('ler_buddypress_synced') && !isset($_GET['ler_sync'])) {
            return;
        }

        $this->sync_group_memberships();
        $this->sync_activity_stream();
        $this->sync_forum_activity();
        
        update_option('ler_buddypress_synced', time());
    }

    /**
     * Sync group memberships
     *
     * @since    1.0.0
     */
    private function sync_group_memberships() {
        global $wpdb;

        if (!bp_is_active('groups')) {
            return;
        }

        // Get all group memberships
        $memberships = $wpdb->get_results("
            SELECT gm.*, g.name as group_name
            FROM {$wpdb->prefix}bp_groups_members gm
            INNER JOIN {$wpdb->prefix}bp_groups g ON gm.group_id = g.id
            WHERE gm.is_confirmed = 1
        ");

        foreach ($memberships as $membership) {
            // Check if already tracked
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
                        'engagement_score' => 10, // Base score for joining
                        'metadata' => json_encode(array(
                            'date_modified' => $membership->date_modified,
                            'is_admin' => $membership->is_admin,
                            'is_mod' => $membership->is_mod
                        )),
                        'created_at' => $membership->date_modified
                    ),
                    array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
                );
            }
        }
    }

    /**
     * Sync activity stream
     *
     * @since    1.0.0
     */
    private function sync_activity_stream() {
        global $wpdb;

        if (!bp_is_active('activity')) {
            return;
        }

        // Get recent activity (last 90 days)
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT * FROM {$wpdb->prefix}bp_activity 
            WHERE date_recorded >= %s
            ORDER BY date_recorded DESC
            LIMIT 1000
        ", date('Y-m-d H:i:s', strtotime('-90 days'))));

        foreach ($activities as $activity) {
            // Check if already tracked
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
                            'content' => substr($activity->content, 0, 500),
                            'primary_link' => $activity->primary_link,
                            'item_id' => $activity->item_id,
                            'secondary_item_id' => $activity->secondary_item_id
                        )),
                        'created_at' => $activity->date_recorded
                    ),
                    array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
                );
            }
        }
    }

    /**
     * Sync forum activity
     *
     * @since    1.0.0
     */
    private function sync_forum_activity() {
        global $wpdb;

        if (!bp_is_active('forums')) {
            return;
        }

        // This would sync bbPress forum data if available
        // Implementation depends on the specific forum plugin being used
    }

    /**
     * Track activity post
     *
     * @since    1.0.0
     * @param    array  $activity_args  Activity arguments
     */
    public function track_activity_post($activity_args) {
        global $wpdb;

        $engagement_score = $this->calculate_activity_engagement_score((object)$activity_args);

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $activity_args['user_id'],
                'activity_type' => 'activity_stream',
                'activity_action' => $activity_args['type'],
                'content_id' => $activity_args['id'] ?? 0,
                'content_type' => $activity_args['type'],
                'engagement_score' => $engagement_score,
                'metadata' => json_encode(array(
                    'component' => $activity_args['component'] ?? '',
                    'content' => substr($activity_args['content'] ?? '', 0, 500),
                    'primary_link' => $activity_args['primary_link'] ?? '',
                    'item_id' => $activity_args['item_id'] ?? 0,
                    'secondary_item_id' => $activity_args['secondary_item_id'] ?? 0
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($activity_args['user_id'], 'community', 'activity_post', 'activity', $activity_args['id'] ?? 0, $activity_args);
    }

    /**
     * Track group join
     *
     * @since    1.0.0
     * @param    int    $group_id  Group ID
     * @param    int    $user_id   User ID
     */
    public function track_group_join($group_id, $user_id) {
        global $wpdb;

        $group = groups_get_group($group_id);

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $user_id,
                'activity_type' => 'group_membership',
                'activity_action' => 'join',
                'group_id' => $group_id,
                'group_name' => $group->name,
                'engagement_score' => 10,
                'metadata' => json_encode(array(
                    'group_description' => $group->description,
                    'group_status' => $group->status
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'community', 'group_join', 'group', $group_id, array(
            'group_name' => $group->name
        ));
    }

    /**
     * Track group leave
     *
     * @since    1.0.0
     * @param    int    $group_id  Group ID
     * @param    int    $user_id   User ID
     */
    public function track_group_leave($group_id, $user_id) {
        global $wpdb;

        $group = groups_get_group($group_id);

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $user_id,
                'activity_type' => 'group_membership',
                'activity_action' => 'leave',
                'group_id' => $group_id,
                'group_name' => $group->name,
                'engagement_score' => -5, // Negative score for leaving
                'metadata' => json_encode(array(
                    'group_description' => $group->description,
                    'group_status' => $group->status
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%d', '%s', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($user_id, 'community', 'group_leave', 'group', $group_id, array(
            'group_name' => $group->name
        ));
    }

    /**
     * Track forum topic creation
     *
     * @since    1.0.0
     * @param    array  $topic_data  Topic data
     */
    public function track_forum_topic($topic_data) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $topic_data['topic_author'],
                'activity_type' => 'forum_activity',
                'activity_action' => 'topic_create',
                'forum_id' => $topic_data['forum_id'] ?? 0,
                'topic_id' => $topic_data['topic_id'] ?? 0,
                'topic_title' => $topic_data['topic_title'] ?? '',
                'engagement_score' => 15, // Higher score for creating topics
                'metadata' => json_encode($topic_data),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%d', '%d', '%s', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($topic_data['topic_author'], 'community', 'forum_topic', 'topic', $topic_data['topic_id'] ?? 0, $topic_data);
    }

    /**
     * Track forum reply
     *
     * @since    1.0.0
     * @param    array  $reply_data  Reply data
     */
    public function track_forum_reply($reply_data) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $reply_data['reply_author'],
                'activity_type' => 'forum_activity',
                'activity_action' => 'reply_create',
                'forum_id' => $reply_data['forum_id'] ?? 0,
                'topic_id' => $reply_data['topic_id'] ?? 0,
                'engagement_score' => 8, // Score for replies
                'metadata' => json_encode($reply_data),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%d', '%d', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($reply_data['reply_author'], 'community', 'forum_reply', 'reply', $reply_data['reply_id'] ?? 0, $reply_data);
    }

    /**
     * Track message sent
     *
     * @since    1.0.0
     * @param    object  $message  Message object
     */
    public function track_message_sent($message) {
        global $wpdb;

        $wpdb->insert(
            $wpdb->prefix . 'ler_community_engagement',
            array(
                'user_id' => $message->sender_id,
                'activity_type' => 'messaging',
                'activity_action' => 'message_send',
                'engagement_score' => 5,
                'metadata' => json_encode(array(
                    'thread_id' => $message->thread_id,
                    'subject' => $message->subject,
                    'message_length' => strlen($message->message)
                )),
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%f', '%s', '%s')
        );

        // Log event
        $this->log_event($message->sender_id, 'community', 'message_send', 'message', $message->id, array(
            'thread_id' => $message->thread_id,
            'subject' => $message->subject
        ));
    }

    /**
     * Calculate engagement score for activity
     *
     * @since    1.0.0
     * @param    object  $activity  Activity object
     * @return   float   Engagement score
     */
    private function calculate_activity_engagement_score($activity) {
        $base_scores = array(
            'activity_update' => 5,
            'activity_comment' => 3,
            'friendship_accepted' => 8,
            'friendship_created' => 5,
            'created_group' => 15,
            'joined_group' => 10,
            'new_blog_post' => 12,
            'new_blog_comment' => 6,
            'new_forum_topic' => 15,
            'new_forum_post' => 8
        );

        $score = $base_scores[$activity->type] ?? 2;

        // Bonus for content length
        if (isset($activity->content) && strlen($activity->content) > 100) {
            $score += 2;
        }

        return $score;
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
            case 'group':
                $group = groups_get_group($object_id);
                return $group ? $group->name : 'Unknown Group';
            case 'activity':
                return 'Activity #' . $object_id;
            case 'topic':
                return 'Forum Topic #' . $object_id;
            case 'reply':
                return 'Forum Reply #' . $object_id;
            case 'message':
                return 'Private Message #' . $object_id;
            default:
                return ucfirst($object_type) . ' #' . $object_id;
        }
    }
}