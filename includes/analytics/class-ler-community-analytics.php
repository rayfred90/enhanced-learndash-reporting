<?php

/**
 * Community Analytics Class
 *
 * Handles BuddyBoss community integration, forum analytics, and social learning metrics.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Community_Analytics {

    /**
     * Get comprehensive community analytics overview
     *
     * @since    1.0.0
     * @return   array    Community analytics data
     */
    public function get_community_overview() {
        global $wpdb;

        return array(
            'active_users' => $this->get_community_active_users(),
            'forum_analytics' => $this->get_forum_analytics(),
            'group_analytics' => $this->get_group_analytics(),
            'social_learning_scores' => $this->get_social_learning_scores(),
            'discussion_engagement' => $this->get_discussion_engagement(),
            'community_trends' => $this->get_community_trends()
        );
    }

    /**
     * Get community active users metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_community_active_users() {
        global $wpdb;

        // Calculate community activity from various BuddyBoss components
        $total_community_users = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id) FROM (
                -- Forum participants
                SELECT DISTINCT post_author as user_id FROM {$wpdb->posts}
                WHERE post_type IN ('topic', 'reply') AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                UNION
                -- Group members
                SELECT DISTINCT user_id FROM {$wpdb->prefix}bp_groups_members
                UNION
                -- Activity stream contributors
                SELECT DISTINCT user_id FROM {$wpdb->prefix}bp_activity
                WHERE component IN ('groups', 'activity', 'activity_follow') AND date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ) AS community_users
        ");

        $daily_active = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}bp_activity
            WHERE DATE(date_recorded) = CURDATE()
            AND component IN ('groups', 'activity', 'activity_follow')
        ", date('Y-m-d')));

        $weekly_active = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}bp_activity
            WHERE date_recorded >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            AND component IN ('groups', 'activity', 'activity_follow')
        "));

        $monthly_active = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT user_id) FROM {$wpdb->prefix}bp_activity
            WHERE date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            AND component IN ('groups', 'activity', 'activity_follow')
        "));

        return array(
            'total_community_users' => intval($total_community_users),
            'daily_active' => intval($daily_active),
            'weekly_active' => intval($weekly_active),
            'monthly_active' => intval($monthly_active),
            'stickiness_ratio' => $monthly_active > 0 ? round(($daily_active / $monthly_active) * 100, 2) : 0
        );
    }

    /**
     * Get forum analytics with comprehensive metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_forum_analytics() {
        global $wpdb;

        // Overall forum metrics
        $forum_metrics = $wpdb->get_row("
            SELECT
                COUNT(DISTINCT t.ID) as total_topics,
                COUNT(r.ID) as total_replies,
                COUNT(DISTINCT t.post_author) as total_participants,
                AVG(reply_stats.replies_per_topic) as avg_replies_per_topic
            FROM {$wpdb->posts} AS t
            LEFT JOIN {$wpdb->posts} AS r ON t.ID = r.post_parent AND r.post_type = 'reply'
            LEFT JOIN (
                SELECT post_parent, COUNT(*) as replies_per_topic
                FROM {$wpdb->posts}
                WHERE post_type = 'reply'
                GROUP BY post_parent
            ) reply_stats ON t.ID = reply_stats.post_parent
            WHERE t.post_type = 'topic'
        ");

        // Most active forum participants
        $active_participants = $wpdb->get_results("
            SELECT
                ua.ID as user_id,
                ua.display_name,
                ua.user_email,
                COUNT(DISTINCT t.ID) as topics_created,
                COUNT(r.ID) as replies_posted,
                (COUNT(DISTINCT t.ID) + COUNT(r.ID)) as total_posts,
                COUNT(DISTINCT r.post_parent) as topics_participated,
                MAX(GREATEST(IFNULL(t.post_date, '2000-01-01'), IFNULL(r.post_date, '2000-01-01'))) as last_activity
            FROM {$wpdb->users} ua
            LEFT JOIN {$wpdb->posts} t ON ua.ID = t.post_author AND t.post_type = 'topic'
            LEFT JOIN {$wpdb->posts} r ON ua.ID = r.post_author AND r.post_type = 'reply'
            WHERE (t.ID IS NOT NULL OR r.ID IS NOT NULL)
            GROUP BY ua.ID, ua.display_name, ua.user_email
            ORDER BY total_posts DESC
            LIMIT 20
        ");

        // Topic engagement breakdown
        $topic_engagement = $wpdb->get_results("
            SELECT
                CASE
                    WHEN reply_count = 0 THEN 'No Responses'
                    WHEN reply_count BETWEEN 1 AND 3 THEN '1-3 Replies'
                    WHEN reply_count BETWEEN 4 AND 10 THEN '4-10 Replies'
                    ELSE 'High Engagement'
                END AS engagement_level,
                COUNT(*) as topic_count,
                ROUND((COUNT(*) / (SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'topic')) * 100, 2) as percentage
            FROM (
                SELECT
                    t.ID,
                    COUNT(r.ID) as reply_count
                FROM {$wpdb->posts} t
                LEFT JOIN {$wpdb->posts} r ON t.ID = r.post_parent AND r.post_type = 'reply'
                WHERE t.post_type = 'topic'
                GROUP BY t.ID
            ) topic_stats
            GROUP BY engagement_level
            ORDER BY topic_count DESC
        ");

        // Most recent active topics
        $recent_topics = $wpdb->get_results("
            SELECT
                t.ID,
                t.post_title,
                t.post_date as created_date,
                ua.display_name as author_name,
                COUNT(r.ID) as reply_count,
                MAX(r.post_date) as last_reply_date,
                DATEDIFF(NOW(), t.post_date) as days_since_creation,
                CASE
                    WHEN MAX(r.post_date) IS NOT NULL THEN DATEDIFF(NOW(), MAX(r.post_date))
                    ELSE DATEDIFF(NOW(), t.post_date)
                END as days_since_last_activity
            FROM {$wpdb->posts} t
            LEFT JOIN {$wpdb->posts} r ON t.ID = r.post_parent AND r.post_type = 'reply'
            LEFT JOIN {$wpdb->users} ua ON t.post_author = ua.ID
            WHERE t.post_type = 'topic' AND t.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY t.ID, t.post_title, t.post_date, ua.display_name
            ORDER BY MAX(COALESCE(r.post_date, t.post_date)) DESC
            LIMIT 15
        ");

        return array(
            'forum_metrics' => array(
                'total_topics' => intval($forum_metrics->total_topics),
                'total_replies' => intval($forum_metrics->total_replies),
                'total_participants' => intval($forum_metrics->total_participants),
                'avg_replies_per_topic' => round(floatval($forum_metrics->avg_replies_per_topic), 2),
                'replies_to_topics_ratio' => intval($forum_metrics->total_topics) > 0 ?
                    round(intval($forum_metrics->total_replies) / intval($forum_metrics->total_topics), 2) : 0
            ),
            'active_participants' => $this->format_participants($active_participants),
            'topic_engagement' => $topic_engagement,
            'recent_topics' => $this->format_recent_topics($recent_topics)
        );
    }

    /**
     * Get group participation analytics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_group_analytics() {
        global $wpdb;

        // Overall group metrics
        $group_metrics = $wpdb->get_row("
            SELECT
                COUNT(DISTINCT g.id) as total_groups,
                COUNT(DISTINCT gm.user_id) as total_members,
                COUNT(DISTINCT g.creator_id) as total_creators,
                AVG(member_count.members_per_group) as avg_members_per_group
            FROM {$wpdb->prefix}bp_groups g
            LEFT JOIN {$wpdb->prefix}bp_groups_members gm ON g.id = gm.group_id
            LEFT JOIN (
                SELECT group_id, COUNT(*) as members_per_group
                FROM {$wpdb->prefix}bp_groups_members
                GROUP BY group_id
            ) member_count ON g.id = member_count.group_id
        ");

        // Most active groups
        $active_groups = $wpdb->get_results("
            SELECT
                g.id as group_id,
                g.name as group_name,
                g.slug as group_slug,
                g.last_activity,
                COUNT(DISTINCT gm.user_id) as total_members,
                COUNT(act.id) as activity_count,
                (COUNT(act.id) / COUNT(DISTINCT gm.user_id)) as activity_per_member,
                COUNT(DISTINCT act.user_id) as active_members,
                COUNT(DISTINCT act.user_id) / COUNT(DISTINCT gm.user_id) * 100 as engagement_rate
            FROM {$wpdb->prefix}bp_groups g
            LEFT JOIN {$wpdb->prefix}bp_groups_members gm ON g.id = gm.group_id
            LEFT JOIN {$wpdb->prefix}bp_activity act ON act.component = 'groups'
                AND act.item_id = g.id AND act.date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            WHERE g.status = 'public'
            GROUP BY g.id, g.name, g.slug, g.last_activity
            ORDER BY activity_count DESC
            LIMIT 15
        ");

        // Group membership distribution
        $membership_distribution = $wpdb->get_results("
            SELECT
                CASE
                    WHEN member_count <= 5 THEN '1-5 Members'
                    WHEN member_count BETWEEN 6 AND 10 THEN '6-10 Members'
                    WHEN member_count BETWEEN 11 AND 25 THEN '11-25 Members'
                    WHEN member_count BETWEEN 26 AND 50 THEN '26-50 Members'
                    ELSE '51+ Members'
                END AS size_category,
                COUNT(*) as group_count,
                ROUND((COUNT(*) / (SELECT COUNT(*) FROM {$wpdb->prefix}bp_groups WHERE status = 'public')) * 100, 1) as percentage
            FROM (
                SELECT group_id, COUNT(*) as member_count
                FROM {$wpdb->prefix}bp_groups_members
                GROUP BY group_id
            ) group_sizes
            GROUP BY size_category
            ORDER BY group_count DESC
        ");

        // Group creation trends
        $creation_trends = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE_FORMAT(date_created, '%Y-%m') as month,
                COUNT(*) as groups_created,
                COUNT(DISTINCT creator_id) as unique_creators
            FROM {$wpdb->prefix}bp_groups
            WHERE date_created >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(date_created, '%Y-%m')
            ORDER BY month DESC
        "));

        return array(
            'group_metrics' => array(
                'total_groups' => intval($group_metrics->total_groups),
                'total_members' => intval($group_metrics->total_members),
                'total_creators' => intval($group_metrics->total_creators),
                'avg_members_per_group' => round(floatval($group_metrics->avg_members_per_group), 1)
            ),
            'active_groups' => $this->format_groups($active_groups),
            'membership_distribution' => $membership_distribution,
            'creation_trends' => $creation_trends
        );
    }

    /**
     * Get social learning scores combining community and learning activities
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_social_learning_scores() {
        global $wpdb;

        // Combined social learning analysis
        $social_learners = $wpdb->get_results("
            SELECT
                u.ID as user_id,
                u.display_name,
                u.user_email,

                -- Learning metrics
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END) as courses_completed,
                COUNT(DISTINCT ca.course_id) as courses_enrolled,
                AVG(ca.progress_percentage) as avg_progress,
                SUM(ca.time_spent_minutes) as total_learning_time,

                -- Community metrics
                COUNT(DISTINCT t.ID) as topics_created,
                COUNT(DISTINCT r.ID) as replies_posted,
                COUNT(DISTINCT gm.group_id) as groups_joined,
                COUNT(DISTINCT act.id) as activities_created,

                -- Calculate social learning score (0-100)
                GREATEST(0, LEAST(100,
                    (
                        (AVG(ca.progress_percentage) * 0.3) +
                        (COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN 1 END) * 5) +
                        (COUNT(DISTINCT t.ID) * 3) +
                        (COUNT(DISTINCT r.ID) * 2) +
                        (COUNT(DISTINCT gm.group_id) * 4) +
                        (COUNT(DISTINCT act.id) * 2) +
                        (SUM(ca.time_spent_minutes) / 10)
                    )
                )) as social_learning_score

            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            LEFT JOIN {$wpdb->posts} t ON u.ID = t.post_author AND t.post_type = 'topic'
            LEFT JOIN {$wpdb->posts} r ON u.ID = r.post_author AND r.post_type = 'reply'
            LEFT JOIN {$wpdb->prefix}bp_groups_members gm ON u.ID = gm.user_id
            LEFT JOIN {$wpdb->prefix}bp_activity act ON u.ID = act.user_id
                AND act.component IN ('groups', 'activity')
                AND act.date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)

            GROUP BY u.ID, u.display_name, u.user_email
            HAVING courses_enrolled > 0 OR topics_created > 0 OR replies_posted > 0
            ORDER BY social_learning_score DESC
            LIMIT 25
        ");

        $social_learners_formatted = array();
        foreach ($social_learners as $learner) {
            $social_learners_formatted[] = array(
                'user_id' => intval($learner->user_id),
                'display_name' => $learner->display_name,
                'user_email' => $learner->user_email,
                'learning_metrics' => array(
                    'courses_enrolled' => intval($learner->courses_enrolled),
                    'courses_completed' => intval($learner->courses_completed),
                    'avg_progress' => round(floatval($learner->avg_progress), 1),
                    'total_learning_time' => intval($learner->total_learning_time)
                ),
                'community_metrics' => array(
                    'topics_created' => intval($learner->topics_created),
                    'replies_posted' => intval($learner->replies_posted),
                    'groups_joined' => intval($learner->groups_joined),
                    'activities_created' => intval($learner->activities_created)
                ),
                'social_learning_score' => round(floatval($learner->social_learning_score), 1),
                'engagement_category' => $this->get_engagement_category(floatval($learner->social_learning_score)),
                'strengths_weaknesses' => $this->analyze_social_learning_strengths($learner)
            );
        }

        // Social learning score distribution
        $score_distribution = $this->get_score_distribution($social_learners_formatted);

        return array(
            'top_social_learners' => $social_learners_formatted,
            'score_distribution' => $score_distribution,
            'community_learning_correlation' => $this->analyze_learning_correlation($social_learners_formatted),
            'summary' => $this->get_social_learning_summary($social_learners_formatted)
        );
    }

    /**
     * Get discussion engagement metrics
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_discussion_engagement() {
        global $wpdb;

        // Topic reply patterns
        $topic_reply_patterns = $wpdb->get_results("
            SELECT
                t.ID as topic_id,
                t.post_title,
                t.post_date,
                ua.display_name as author_name,
                COUNT(r.ID) as reply_count,
                COUNT(DISTINCT r.post_author) as unique_participants,
                GROUP_CONCAT(DISTINCT ru.display_name) as participant_names,
                TIMESTAMPDIFF(HOUR, t.post_date, MAX(r.post_date)) as discussion_lifespan,
                AVG(TIMESTAMPDIFF(MINUTE, t.post_date, r.post_date)) as avg_response_time
            FROM {$wpdb->posts} t
            LEFT JOIN {$wpdb->posts} r ON t.ID = r.post_parent AND r.post_type = 'reply'
            LEFT JOIN {$wpdb->users} ua ON t.post_author = ua.ID
            LEFT JOIN {$wpdb->users} ru ON r.post_author = ru.ID
            WHERE t.post_type = 'topic' AND t.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY t.ID, t.post_title, t.post_date, ua.display_name
            ORDER BY reply_count DESC
            LIMIT 20
        ");

        // Response time analysis
        $response_time_analysis = $wpdb->get_results("
            SELECT
                CASE
                    WHEN response_hours <= 1 THEN 'Within 1 hour'
                    WHEN response_hours <= 6 THEN '1-6 hours'
                    WHEN response_hours <= 24 THEN '6-24 hours'
                    WHEN response_hours <= 72 THEN '1-3 days'
                    WHEN response_hours <= 168 THEN '3-7 days'
                    ELSE 'Over 1 week'
                END AS response_time_category,
                COUNT(*) as topic_count
            FROM (
                SELECT t.ID, TIMESTAMPDIFF(HOUR, t.post_date, MIN(r.post_date)) as response_hours
                FROM {$wpdb->posts} t
                INNER JOIN {$wpdb->posts} r ON t.ID = r.post_parent AND r.post_type = 'reply'
                WHERE t.post_type = 'topic'
                GROUP BY t.ID
            ) topic_responses
            GROUP BY response_time_category
            ORDER BY topic_count DESC
        ");

        // Most engaged discussion topics
        $engaged_topics = $wpdb->get_results("
            SELECT
                t.ID as topic_id,
                t.post_title as topic_title,
                COUNT(r.ID) as reply_count,
                COUNT(DISTINCT r.post_author) as unique_contributors,
                MAX(r.post_date) as last_reply_date,
                DATEDIFF(NOW(), t.post_date) as topic_age_days,
                (COUNT(r.ID) * COUNT(DISTINCT r.post_author) / GREATEST(1, DATEDIFF(NOW(), t.post_date))) as engagement_score,
                GROUP_CONCAT(DISTINCT ru.display_name LIMIT 5) as top_contributors
            FROM {$wpdb->posts} t
            INNER JOIN {$wpdb->posts} r ON t.ID = r.post_parent AND r.post_type = 'reply'
            LEFT JOIN {$wpdb->users} ru ON r.post_author = ru.ID
            WHERE t.post_type = 'topic' AND t.post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY t.ID, t.post_title, t.post_date
            HAVING reply_count >= 5
            ORDER BY engagement_score DESC
            LIMIT 15
        ");

        return array(
            'topic_reply_patterns' => $this->format_topic_patterns($topic_reply_patterns),
            'response_time_analysis' => $response_time_analysis,
            'engaged_discussions' => $engaged_topics
        );
    }

    /**
     * Get community trends over time
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_community_trends() {
        global $wpdb;

        $weekly_trends = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE_FORMAT(date_recorded, '%Y-%m-%d') as date,
                COUNT(DISTINCT user_id) as activity_users,
                COUNT(id) as total_activities,
                'activity' as activity_type
            FROM {$wpdb->prefix}bp_activity
            WHERE component IN ('groups', 'activity', 'activity_follow')
            AND date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE_FORMAT(date_recorded, '%Y-%m-%d')

            UNION ALL

            SELECT
                DATE_FORMAT(post_date, '%Y-%m-%d') as date,
                COUNT(DISTINCT post_author) as activity_users,
                COUNT(ID) as total_activities,
                'forum' as activity_type
            FROM {$wpdb->posts}
            WHERE post_type IN ('topic', 'reply')
            AND post_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE_FORMAT(post_date, '%Y-%m-%d')

            ORDER BY date ASC
        "));

        // Combined daily totals
        $daily_combined = array();
        foreach ($weekly_trends as $trend) {
            $date = $trend->date;
            if (!isset($daily_combined[$date])) {
                $daily_combined[$date] = array(
                    'date' => $date,
                    'total_users' => 0,
                    'total_activities' => 0
                );
            }

            $daily_combined[$date]['total_users'] += intval($trend->activity_users);
            $daily_combined[$date]['total_activities'] += intval($trend->total_activities);
        }

        return array(
            'daily_trends' => array_values($daily_combined),
            'weekly_summary' => $this->get_weekly_community_summary(),
            'growth_indicators' => $this->calculate_community_growth_indicators()
        );
    }

    // Helper methods
    private function format_participants($participants) {
        return array_map(function($participant) {
            return array(
                'user_id' => intval($participant->user_id),
                'display_name' => $participant->display_name,
                'user_email' => $participant->user_email,
                'topics_created' => intval($participant->topics_created),
                'replies_posted' => intval($participant->replies_posted),
                'total_posts' => intval($participant->total_posts),
                'topics_participated' => intval($participant->topics_participated),
                'last_activity' => $participant->last_activity,
                'posting_frequency' => intval($participant->total_posts) / max(1, $this->get_participation_days($participant->user_id))
            );
        }, $participants);
    }

    private function format_recent_topics($topics) {
        return array_map(function($topic) {
            return array(
                'topic_id' => intval($topic->ID),
                'topic_title' => $topic->post_title,
                'created_date' => $topic->created_date,
                'author_name' => $topic->author_name,
                'reply_count' => intval($topic->reply_count),
                'last_reply_date' => $topic->last_reply_date,
                'days_since_creation' => intval($topic->days_since_creation),
                'days_since_activity' => intval($topic->days_since_last_activity),
                'engagement_rate' => ($topic->days_since_creation > 0) ?
                    round($topic->reply_count / $topic->days_since_creation, 2) : 0
            );
        }, $topics);
    }

    private function get_participation_days($user_id) {
        global $wpdb;
        $first_post_date = $wpdb->get_var($wpdb->prepare("
            SELECT MIN(post_date)
            FROM {$wpdb->posts}
            WHERE post_author = %d AND post_type IN ('topic', 'reply')
        ", $user_id));

        if (!$first_post_date) return 1;
        return max(1, floor((time() - strtotime($first_post_date)) / (60 * 60 * 24)));
    }

    private function get_engagement_category($score) {
        if ($score >= 90) return 'Community Leader';
        if ($score >= 75) return 'Highly Engaged';
        if ($score >= 50) return 'Moderately Engaged';
        if ($score >= 25) return 'Occasional Contributor';
        return 'Low Engagement';
    }

    private function analyze_social_learning_strengths($learner) {
        $strengths = array();
        $weaknesses = array();

        if ($learner->courses_completed > 0) $strengths[] = 'Learning Completion';
        else if ($learner->courses_enrolled > 0) $weaknesses[] = 'Course Completion';

        if ($learner->topics_created > 3) $strengths[] = 'Forum Leadership';
        if ($learner->replies_posted > 10) $strengths[] = 'Discussion Participation';

        if ($learner->groups_joined > 2) $strengths[] = 'Group Involvement';
        if ($learner->activities_created > 5) $strengths[] = 'Content Creation';

        if ($learner->avg_progress > 80) $strengths[] = 'Learning Progress';
        else if ($learner->avg_progress < 45) $weaknesses[] = 'Learning Engagement';

        return array(
            'strengths' => $strengths,
            'weaknesses' => $weaknesses
        );
    }

    private function get_score_distribution($learners) {
        $categories = array(
            '90-100: Elite' => 0,
            '75-89: High' => 0,
            '50-74: Medium' => 0,
            '25-49: Low' => 0,
            '0-24: Minimal' => 0
        );

        foreach ($learners as $learner) {
            $score = $learner['social_learning_score'];
            if ($score >= 90) $categories['90-100: Elite']++;
            else if ($score >= 75) $categories['75-89: High']++;
            else if ($score >= 50) $categories['50-74: Medium']++;
            else if ($score >= 25) $categories['25-49: Low']++;
            else $categories['0-24: Minimal']++;
        }

        return array_map(function($category, $count) use ($learners) {
            return array(
                'range' => $category,
                'count' => $count,
                'percentage' => count($learners) > 0 ? round(($count / count($learners)) * 100, 1) : 0
            );
        }, array_keys($categories), $categories);
    }

    private function analyze_learning_correlation($learners) {
        if (empty($learners)) return array();

        $total_community = 0;
        $total_learning = 0;
        $correlation_pairs = array();

        foreach ($learners as $learner) {
            $community_activity = $learner['community_metrics']['topics_created'] +
                               $learner['community_metrics']['replies_posted'] +
                               $learner['community_metrics']['groups_joined'];

            $learning_activity = $learner['learning_metrics']['courses_completed'] +
                              ($learner['learning_metrics']['avg_progress'] / 100);

            $total_community += $community_activity;
            $total_learning += $learning_activity;

            $correlation_pairs[] = array(
                'community' => $community_activity,
                'learning' => $learning_activity
            );
        }

        // Simple correlation coefficient calculation
        $n = count($correlation_pairs);
        if ($n < 2) return array();

        $correlation = 0;
        if ($total_community > 0 && $total_learning > 0) {
            // Simple correlation coefficient
            $mean_community = $total_community / $n;
            $mean_learning = $total_learning / $n;

            $numerator = 0;
            $sum_sq_community = 0;
            $sum_sq_learning = 0;

            foreach ($correlation_pairs as $pair) {
                $diff_comm = $pair['community'] - $mean_community;
                $diff_learn = $pair['learning'] - $mean_learning;

                $numerator += $diff_comm * $diff_learn;
                $sum_sq_community += $diff_comm * $diff_comm;
                $sum_sq_learning += $diff_learn * $diff_learn;

            if ($numerator == 0) {
            }
                $denominator = sqrt($sum_sq_community * $sum_sq_learning);
                if ($denominator > 0) {
                    $correlation = $numerator / $denominator;
                }
            }
        }

        return array(
            'correlation_coefficient' => round($correlation, 3),
            'correlation_strength' => abs($correlation) > 0.7 ? 'Strong' :
                                   (abs($correlation) > 0.3 ? 'Moderate' : 'Weak'),
            'relationship_direction' => $correlation > 0 ? 'Positive' :
                                     ($correlation < 0 ? 'Negative' : 'No Correlation')
        );
    }

    private function get_social_learning_summary($learners) {
        if (empty($learners)) return array();

        $total_learners = count($learners);
        $avg_score = array_sum(array_column($learners, 'social_learning_score')) / $total_learners;
        
        $high_performers = array_filter($learners, function($l) { return $l['social_learning_score'] >= 75; });
        $low_performers = array_filter($learners, function($l) { return $l['social_learning_score'] < 25; });

        return array(
            'total_learners' => $total_learners,
            'avg_social_learning_score' => round($avg_score, 1),
            'high_performers_count' => count($high_performers),
            'low_performers_count' => count($low_performers),
            'engagement_health' => count($high_performers) > count($low_performers) ? 'Good' : 'Needs Attention'
        );
    }

    private function get_weekly_community_summary() {
        global $wpdb;
        
        $weekly_data = $wpdb->get_row("
            SELECT
                COUNT(DISTINCT user_id) as active_users,
                COUNT(*) as total_activities,
                AVG(CASE WHEN component = 'groups' THEN 1 ELSE 0 END) * 100 as group_activity_percentage
            FROM {$wpdb->prefix}bp_activity
            WHERE date_recorded >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            AND component IN ('groups', 'activity', 'activity_follow')
        ");

        return array(
            'weekly_active_users' => intval($weekly_data->active_users),
            'weekly_total_activities' => intval($weekly_data->total_activities),
            'group_activity_percentage' => round(floatval($weekly_data->group_activity_percentage), 1)
        );
    }

    private function calculate_community_growth_indicators() {
        global $wpdb;
        
        $current_week = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}bp_activity
            WHERE date_recorded >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        ");

        $previous_week = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}bp_activity
            WHERE date_recorded >= DATE_SUB(NOW(), INTERVAL 14 DAY)
            AND date_recorded < DATE_SUB(NOW(), INTERVAL 7 DAY)
        ");

        $growth_rate = 0;
        if ($previous_week > 0) {
            $growth_rate = (($current_week - $previous_week) / $previous_week) * 100;
        }

        return array(
            'current_week_users' => intval($current_week),
            'previous_week_users' => intval($previous_week),
            'growth_rate' => round($growth_rate, 1),
            'growth_trend' => $growth_rate > 5 ? 'Growing' : ($growth_rate < -5 ? 'Declining' : 'Stable')
        );
    }

    private function format_groups($groups) {
        return array_map(function($group) {
            return array(
                'group_id' => intval($group->group_id),
                'group_name' => $group->group_name,
                'group_slug' => $group->group_slug,
                'last_activity' => $group->last_activity,
                'total_members' => intval($group->total_members),
                'activity_count' => intval($group->activity_count),
                'activity_per_member' => round(floatval($group->activity_per_member), 2),
                'active_members' => intval($group->active_members),
                'engagement_rate' => round(floatval($group->engagement_rate), 1)
            );
        }, $groups);
    }

    private function format_topic_patterns($patterns) {
        return array_map(function($pattern) {
            return array(
                'topic_id' => intval($pattern->topic_id),
                'post_title' => $pattern->post_title,
                'post_date' => $pattern->post_date,
                'author_name' => $pattern->author_name,
                'reply_count' => intval($pattern->reply_count),
                'unique_participants' => intval($pattern->unique_participants),
                'participant_names' => $pattern->participant_names,
                'discussion_lifespan' => intval($pattern->discussion_lifespan),
                'avg_response_time' => round(floatval($pattern->avg_response_time), 1)
            );
        }, $patterns);
    }

    /**
     * Get comprehensive group completion rate metrics for both LearnDash and BuddyBoss groups
     *
     * @since    1.0.0
     * @return   array    Group completion rate data
     */
    public function get_group_completion_rate() {
        global $wpdb;

        $results = array(
            'learndash_groups' => $this->get_learndash_group_completion(),
            'buddyboss_groups' => $this->get_buddyboss_group_completion(),
            'integrated_groups' => $this->get_integrated_group_completion(),
            'summary' => array()
        );

        // Calculate summary statistics
        $all_groups = array_merge(
            $results['learndash_groups'],
            $results['buddyboss_groups'],
            $results['integrated_groups']
        );

        $results['summary'] = array(
            'total_groups' => count($all_groups),
            'avg_completion_rate' => count($all_groups) > 0 ?
                round(array_sum(array_column($all_groups, 'completion_rate')) / count($all_groups), 2) : 0,
            'learndash_groups_count' => count($results['learndash_groups']),
            'buddyboss_groups_count' => count($results['buddyboss_groups']),
            'integrated_groups_count' => count($results['integrated_groups'])
        );

        return $results;
    }

    /**
     * Get LearnDash group completion rates
     *
     * @since    1.0.0
     * @return   array    LearnDash group data
     */
    private function get_learndash_group_completion() {
        global $wpdb;

        // Check if LearnDash groups table exists
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_groups'");
        if (!$table_exists) {
            return array();
        }

        $ld_groups = $wpdb->get_results("
            SELECT
                p.ID as group_id,
                p.post_title as group_name,
                'learndash' as group_type,
                COUNT(DISTINCT ug.user_id) as total_members,
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ug.user_id END) as completed_members,
                COUNT(DISTINCT ca.course_id) as courses_available,
                AVG(ca.progress_percentage) as avg_group_progress,
                ROUND((COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ug.user_id END) /
                       NULLIF(COUNT(DISTINCT ug.user_id), 0)) * 100, 2) as completion_rate
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}learndash_user_groups ug ON p.ID = ug.group_id
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON ug.user_id = ca.user_id
            WHERE p.post_type = 'groups'
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title
            HAVING total_members > 0
            ORDER BY completion_rate DESC
            LIMIT 20
        ");

        return array_map(function($group) {
            return array(
                'group_id' => intval($group->group_id),
                'group_name' => $group->group_name,
                'group_type' => $group->group_type,
                'total_members' => intval($group->total_members),
                'completed_members' => intval($group->completed_members),
                'courses_available' => intval($group->courses_available),
                'avg_group_progress' => round(floatval($group->avg_group_progress), 1),
                'completion_rate' => floatval($group->completion_rate),
                'performance_category' => $this->categorize_group_performance($group->completion_rate)
            );
        }, $ld_groups);
    }

    /**
     * Get BuddyBoss group completion rates
     *
     * @since    1.0.0
     * @return   array    BuddyBoss group data
     */
    private function get_buddyboss_group_completion() {
        global $wpdb;

        // Check if BuddyBoss groups table exists
        $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}bp_groups'");
        if (!$table_exists) {
            return array();
        }

        $bb_groups = $wpdb->get_results("
            SELECT
                g.id as group_id,
                g.name as group_name,
                'buddyboss' as group_type,
                COUNT(DISTINCT gm.user_id) as total_members,
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN gm.user_id END) as completed_members,
                COUNT(DISTINCT ca.course_id) as courses_available,
                AVG(ca.progress_percentage) as avg_group_progress,
                ROUND((COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN gm.user_id END) /
                       NULLIF(COUNT(DISTINCT gm.user_id), 0)) * 100, 2) as completion_rate
            FROM {$wpdb->prefix}bp_groups g
            INNER JOIN {$wpdb->prefix}bp_groups_members gm ON g.id = gm.group_id
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON gm.user_id = ca.user_id
            WHERE g.status = 'public'
            AND gm.is_confirmed = 1
            GROUP BY g.id, g.name
            HAVING total_members > 0
            ORDER BY completion_rate DESC
            LIMIT 20
        ");

        return array_map(function($group) {
            return array(
                'group_id' => intval($group->group_id),
                'group_name' => $group->group_name,
                'group_type' => $group->group_type,
                'total_members' => intval($group->total_members),
                'completed_members' => intval($group->completed_members),
                'courses_available' => intval($group->courses_available),
                'avg_group_progress' => round(floatval($group->avg_group_progress), 1),
                'completion_rate' => floatval($group->completion_rate),
                'performance_category' => $this->categorize_group_performance($group->completion_rate)
            );
        }, $bb_groups);
    }

    /**
     * Get integrated group completion rates (BuddyBoss groups connected to LearnDash groups)
     *
     * @since    1.0.0
     * @return   array    Integrated group data
     */
    private function get_integrated_group_completion() {
        global $wpdb;

        // Check if both tables exist and if there's integration
        $bp_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}bp_groups'");
        $ld_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_groups'");
        
        if (!$bp_exists || !$ld_exists) {
            return array();
        }

        // Look for BuddyBoss groups that have LearnDash group connections
        // This typically uses group meta or a custom integration table
        $integrated_groups = $wpdb->get_results("
            SELECT
                bg.id as buddyboss_group_id,
                bg.name as group_name,
                'integrated' as group_type,
                gm_ld.group_id as learndash_group_id,
                COUNT(DISTINCT bgm.user_id) as total_members,
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN bgm.user_id END) as completed_members,
                COUNT(DISTINCT ca.course_id) as courses_available,
                AVG(ca.progress_percentage) as avg_group_progress,
                ROUND((COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN bgm.user_id END) /
                       NULLIF(COUNT(DISTINCT bgm.user_id), 0)) * 100, 2) as completion_rate,
                COUNT(DISTINCT act.id) as social_activities,
                COUNT(DISTINCT DATE(act.date_recorded)) as active_days
            FROM {$wpdb->prefix}bp_groups bg
            INNER JOIN {$wpdb->prefix}bp_groups_members bgm ON bg.id = bgm.group_id
            INNER JOIN {$wpdb->prefix}bp_groups_groupmeta bgmeta ON bg.id = bgmeta.group_id
            LEFT JOIN {$wpdb->prefix}learndash_user_groups gm_ld ON bgmeta.meta_value = gm_ld.group_id
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON bgm.user_id = ca.user_id
            LEFT JOIN {$wpdb->prefix}bp_activity act ON act.component = 'groups'
                AND act.item_id = bg.id
                AND act.date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            WHERE bgmeta.meta_key = 'learndash_group_id'
            AND bg.status = 'public'
            AND bgm.is_confirmed = 1
            GROUP BY bg.id, bg.name, gm_ld.group_id
            HAVING total_members > 0
            ORDER BY completion_rate DESC
            LIMIT 20
        ");

        return array_map(function($group) {
            return array(
                'buddyboss_group_id' => intval($group->buddyboss_group_id),
                'learndash_group_id' => intval($group->learndash_group_id),
                'group_name' => $group->group_name,
                'group_type' => $group->group_type,
                'total_members' => intval($group->total_members),
                'completed_members' => intval($group->completed_members),
                'courses_available' => intval($group->courses_available),
                'avg_group_progress' => round(floatval($group->avg_group_progress), 1),
                'completion_rate' => floatval($group->completion_rate),
                'social_activities' => intval($group->social_activities),
                'active_days' => intval($group->active_days),
                'performance_category' => $this->categorize_group_performance($group->completion_rate),
                'integration_health' => $this->assess_integration_health($group)
            );
        }, $integrated_groups);
    }

    /**
     * Get group engagement score metrics
     *
     * @since    1.0.0
     * @return   array    Group engagement score data
     */
    public function get_group_engagement_score() {
        global $wpdb;

        $group_engagement = $wpdb->get_results("
            SELECT
                g.id as group_id,
                g.name as group_name,
                COUNT(DISTINCT gm.user_id) as total_members,
                COUNT(DISTINCT act.user_id) as active_members,
                COUNT(act.id) as total_activities,
                COUNT(DISTINCT DATE(act.date_recorded)) as active_days,
                AVG(CASE WHEN act.type = 'activity_comment' THEN 2
                         WHEN act.type = 'new_blog_post' THEN 3
                         ELSE 1 END) as weighted_activity_score,
                ROUND((COUNT(DISTINCT act.user_id) / COUNT(DISTINCT gm.user_id)) * 100, 2) as member_participation_rate
            FROM {$wpdb->prefix}bp_groups g
            INNER JOIN {$wpdb->prefix}bp_groups_members gm ON g.id = gm.group_id
            LEFT JOIN {$wpdb->prefix}bp_activity act ON act.component = 'groups'
                AND act.item_id = g.id
                AND act.date_recorded >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            WHERE g.status = 'public'
            AND gm.is_confirmed = 1
            GROUP BY g.id, g.name
            HAVING total_members > 0
            ORDER BY weighted_activity_score DESC
            LIMIT 20
        ");

        return array_map(function($group) {
            $engagement_score = $this->calculate_group_engagement_score($group);
            return array(
                'group_id' => intval($group->group_id),
                'group_name' => $group->group_name,
                'total_members' => intval($group->total_members),
                'active_members' => intval($group->active_members),
                'total_activities' => intval($group->total_activities),
                'active_days' => intval($group->active_days),
                'member_participation_rate' => floatval($group->member_participation_rate),
                'weighted_activity_score' => round(floatval($group->weighted_activity_score), 1),
                'engagement_score' => $engagement_score,
                'engagement_level' => $this->categorize_engagement_level($engagement_score)
            );
        }, $group_engagement);
    }

    /**
     * Get peer comparison metrics
     *
     * @since    1.0.0
     * @return   array    Peer comparison data
     */
    public function get_peer_comparison() {
        global $wpdb;

        $peer_comparison = $wpdb->get_results("
            SELECT
                u.ID as user_id,
                u.display_name,
                COUNT(DISTINCT ca.course_id) as courses_enrolled,
                COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END) as courses_completed,
                AVG(ca.progress_percentage) as avg_progress,
                SUM(ca.time_spent) as total_time_spent,
                COUNT(DISTINCT gm.group_id) as groups_joined,
                COUNT(DISTINCT t.ID) as topics_created,
                COUNT(DISTINCT r.ID) as replies_posted,
                (COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END) * 10 +
                 AVG(ca.progress_percentage) * 0.5 +
                 COUNT(DISTINCT t.ID) * 3 +
                 COUNT(DISTINCT r.ID) * 1) as peer_score
            FROM {$wpdb->users} u
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON u.ID = ca.user_id
            LEFT JOIN {$wpdb->prefix}bp_groups_members gm ON u.ID = gm.user_id
            LEFT JOIN {$wpdb->posts} t ON u.ID = t.post_author AND t.post_type = 'topic'
            LEFT JOIN {$wpdb->posts} r ON u.ID = r.post_author AND r.post_type = 'reply'
            WHERE u.user_status = 0
            GROUP BY u.ID, u.display_name
            HAVING courses_enrolled > 0 OR topics_created > 0 OR replies_posted > 0
            ORDER BY peer_score DESC
            LIMIT 50
        ");

        // Calculate percentiles and rankings
        $scores = array_column($peer_comparison, 'peer_score');
        sort($scores);
        $total_users = count($scores);

        return array_map(function($user, $index) use ($scores, $total_users) {
            $percentile = $total_users > 0 ? round((($total_users - $index) / $total_users) * 100, 1) : 0;
            
            return array(
                'user_id' => intval($user->user_id),
                'display_name' => $user->display_name,
                'courses_enrolled' => intval($user->courses_enrolled),
                'courses_completed' => intval($user->courses_completed),
                'avg_progress' => round(floatval($user->avg_progress), 1),
                'total_time_spent' => intval($user->total_time_spent),
                'groups_joined' => intval($user->groups_joined),
                'topics_created' => intval($user->topics_created),
                'replies_posted' => intval($user->replies_posted),
                'peer_score' => round(floatval($user->peer_score), 1),
                'ranking' => $index + 1,
                'percentile' => $percentile,
                'performance_tier' => $this->get_performance_tier($percentile)
            );
        }, $peer_comparison, array_keys($peer_comparison));
    }

    /**
     * Get group learning velocity metrics
     *
     * @since    1.0.0
     * @return   array    Group learning velocity data
     */
    public function get_group_learning_velocity() {
        global $wpdb;

        $group_velocity = $wpdb->get_results("
            SELECT
                g.id as group_id,
                g.name as group_name,
                COUNT(DISTINCT gm.user_id) as total_members,
                COUNT(DISTINCT ca.course_id) as courses_accessed,
                SUM(CASE WHEN ca.status = 'completed' THEN 1 ELSE 0 END) as total_completions,
                AVG(DATEDIFF(ca.completion_date, ca.enrollment_date)) as avg_completion_time,
                COUNT(DISTINCT ca.course_id) / COUNT(DISTINCT gm.user_id) as courses_per_member,
                SUM(CASE WHEN ca.status = 'completed' THEN 1 ELSE 0 END) / COUNT(DISTINCT gm.user_id) as completions_per_member,
                SUM(ca.time_spent) / COUNT(DISTINCT gm.user_id) as avg_time_per_member
            FROM {$wpdb->prefix}bp_groups g
            INNER JOIN {$wpdb->prefix}bp_groups_members gm ON g.id = gm.group_id
            LEFT JOIN {$wpdb->prefix}ler_course_analytics ca ON gm.user_id = ca.user_id
                AND ca.enrollment_date >= DATE_SUB(NOW(), INTERVAL 90 DAY)
            WHERE g.status = 'public'
            AND gm.is_confirmed = 1
            GROUP BY g.id, g.name
            HAVING total_members > 0 AND courses_accessed > 0
            ORDER BY completions_per_member DESC
            LIMIT 20
        ");

        return array_map(function($group) {
            $velocity_score = $this->calculate_learning_velocity_score($group);
            return array(
                'group_id' => intval($group->group_id),
                'group_name' => $group->group_name,
                'total_members' => intval($group->total_members),
                'courses_accessed' => intval($group->courses_accessed),
                'total_completions' => intval($group->total_completions),
                'avg_completion_time' => round(floatval($group->avg_completion_time), 1),
                'courses_per_member' => round(floatval($group->courses_per_member), 2),
                'completions_per_member' => round(floatval($group->completions_per_member), 2),
                'avg_time_per_member' => round(floatval($group->avg_time_per_member), 1),
                'velocity_score' => $velocity_score,
                'velocity_category' => $this->categorize_velocity($velocity_score)
            );
        }, $group_velocity);
    }

    /**
     * Get cohort retention metrics
     *
     * @since    1.0.0
     * @return   array    Cohort retention data
     */
    public function get_cohort_retention() {
        global $wpdb;

        // Get cohorts based on enrollment periods
        $cohort_retention = array();
        
        for ($i = 5; $i >= 0; $i--) {
            $month_start = date('Y-m-01', strtotime("-$i months"));
            $month_end = date('Y-m-t', strtotime("-$i months"));
            $cohort_label = date('M Y', strtotime("-$i months"));

            $cohort_data = $wpdb->get_row($wpdb->prepare("
                SELECT
                    COUNT(DISTINCT ca.user_id) as cohort_size,
                    COUNT(DISTINCT CASE WHEN ca.last_access_date >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN ca.user_id END) as active_week_1,
                    COUNT(DISTINCT CASE WHEN ca.last_access_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN ca.user_id END) as active_month_1,
                    COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.user_id END) as completed_users,
                    AVG(ca.progress_percentage) as avg_progress
                FROM {$wpdb->prefix}ler_course_analytics ca
                WHERE ca.enrollment_date BETWEEN %s AND %s
            ", $month_start, $month_end));

            if ($cohort_data && $cohort_data->cohort_size > 0) {
                $cohort_retention[] = array(
                    'cohort_name' => $cohort_label,
                    'cohort_month' => date('Y-m', strtotime("-$i months")),
                    'cohort_size' => intval($cohort_data->cohort_size),
                    'active_week_1' => intval($cohort_data->active_week_1),
                    'active_month_1' => intval($cohort_data->active_month_1),
                    'completed_users' => intval($cohort_data->completed_users),
                    'avg_progress' => round(floatval($cohort_data->avg_progress), 1),
                    'retention_week_1' => round(($cohort_data->active_week_1 / $cohort_data->cohort_size) * 100, 2),
                    'retention_month_1' => round(($cohort_data->active_month_1 / $cohort_data->cohort_size) * 100, 2),
                    'completion_rate' => round(($cohort_data->completed_users / $cohort_data->cohort_size) * 100, 2),
                    'retention_health' => $this->assess_cohort_health($cohort_data)
                );
            }
        }

        return array(
            'cohorts' => $cohort_retention,
            'summary' => $this->calculate_cohort_retention_summary($cohort_retention)
        );
    }

    // Helper methods for new metrics
    private function categorize_group_performance($completion_rate) {
        if ($completion_rate >= 80) return 'Excellent';
        if ($completion_rate >= 60) return 'Good';
        if ($completion_rate >= 40) return 'Fair';
        if ($completion_rate >= 20) return 'Poor';
        return 'Very Poor';
    }

    private function calculate_group_engagement_score($group) {
        $score = 0;
        
        // Base score from participation rate
        $score += floatval($group->member_participation_rate) * 0.4;
        
        // Activity frequency bonus
        if ($group->total_activities > 0 && $group->total_members > 0) {
            $activities_per_member = $group->total_activities / $group->total_members;
            $score += min(30, $activities_per_member * 5);
        }
        
        // Active days bonus
        $score += min(20, intval($group->active_days) * 0.67);
        
        // Weighted activity bonus
        $score += min(10, floatval($group->weighted_activity_score) * 2);
        
        return min(100, round($score, 1));
    }

    private function categorize_engagement_level($score) {
        if ($score >= 80) return 'Highly Engaged';
        if ($score >= 60) return 'Moderately Engaged';
        if ($score >= 40) return 'Somewhat Engaged';
        if ($score >= 20) return 'Low Engagement';
        return 'Very Low Engagement';
    }

    private function get_performance_tier($percentile) {
        if ($percentile >= 90) return 'Top Performer';
        if ($percentile >= 75) return 'High Performer';
        if ($percentile >= 50) return 'Average Performer';
        if ($percentile >= 25) return 'Below Average';
        return 'Low Performer';
    }

    private function calculate_learning_velocity_score($group) {
        $score = 0;
        
        // Completions per member (weighted heavily)
        $score += floatval($group->completions_per_member) * 20;
        
        // Speed bonus (inverse of completion time)
        if ($group->avg_completion_time > 0) {
            $speed_factor = max(0, (30 - floatval($group->avg_completion_time)) / 30);
            $score += $speed_factor * 30;
        }
        
        // Course variety bonus
        $score += min(20, floatval($group->courses_per_member) * 10);
        
        return min(100, round($score, 1));
    }

    private function categorize_velocity($score) {
        if ($score >= 80) return 'Very Fast';
        if ($score >= 60) return 'Fast';
        if ($score >= 40) return 'Moderate';
        if ($score >= 20) return 'Slow';
        return 'Very Slow';
    }

    private function assess_cohort_health($cohort_data) {
        $health_score = 0;
        
        if ($cohort_data->cohort_size > 0) {
            $retention_rate = ($cohort_data->active_month_1 / $cohort_data->cohort_size) * 100;
            $completion_rate = ($cohort_data->completed_users / $cohort_data->cohort_size) * 100;
            
            if ($retention_rate >= 70) $health_score += 40;
            else if ($retention_rate >= 50) $health_score += 25;
            else if ($retention_rate >= 30) $health_score += 15;
            
            if ($completion_rate >= 60) $health_score += 40;
            else if ($completion_rate >= 40) $health_score += 25;
            else if ($completion_rate >= 20) $health_score += 15;
            
            if ($cohort_data->avg_progress >= 80) $health_score += 20;
            else if ($cohort_data->avg_progress >= 60) $health_score += 10;
        }
        
        if ($health_score >= 80) return 'Excellent';
        if ($health_score >= 60) return 'Good';
        if ($health_score >= 40) return 'Fair';
        return 'Needs Attention';
    }

    private function calculate_cohort_retention_summary($cohorts) {
        if (empty($cohorts)) return array();
        
        $total_cohorts = count($cohorts);
        $avg_retention = array_sum(array_column($cohorts, 'retention_month_1')) / $total_cohorts;
        $avg_completion = array_sum(array_column($cohorts, 'completion_rate')) / $total_cohorts;
        
        $healthy_cohorts = array_filter($cohorts, function($c) {
            return $c['retention_health'] === 'Excellent' || $c['retention_health'] === 'Good';
        });
        
        return array(
            'total_cohorts' => $total_cohorts,
            'avg_retention_rate' => round($avg_retention, 1),
            'avg_completion_rate' => round($avg_completion, 1),
            'healthy_cohorts_count' => count($healthy_cohorts),
            'overall_health' => count($healthy_cohorts) > ($total_cohorts / 2) ? 'Good' : 'Needs Improvement'
        );
    }

    /**
     * Assess integration health between BuddyBoss and LearnDash groups
     *
     * @since    1.0.0
     * @param    object  $group  Group data
     * @return   string  Integration health status
     */
    private function assess_integration_health($group) {
        $health_score = 0;
        
        // Learning performance (40% weight)
        if ($group->completion_rate >= 70) $health_score += 40;
        else if ($group->completion_rate >= 50) $health_score += 25;
        else if ($group->completion_rate >= 30) $health_score += 15;
        
        // Social engagement (35% weight)
        $activities_per_member = $group->total_members > 0 ? $group->social_activities / $group->total_members : 0;
        if ($activities_per_member >= 5) $health_score += 35;
        else if ($activities_per_member >= 3) $health_score += 25;
        else if ($activities_per_member >= 1) $health_score += 15;
        
        // Consistency (25% weight)
        if ($group->active_days >= 20) $health_score += 25;
        else if ($group->active_days >= 15) $health_score += 20;
        else if ($group->active_days >= 10) $health_score += 15;
        
        if ($health_score >= 80) return 'Excellent Integration';
        if ($health_score >= 60) return 'Good Integration';
        if ($health_score >= 40) return 'Fair Integration';
        return 'Poor Integration';
    }

    /**
     * Get group type detection and statistics
     *
     * @since    1.0.0
     * @return   array    Group type statistics
     */
    public function get_group_type_statistics() {
        global $wpdb;
        
        $stats = array(
            'learndash_groups_available' => false,
            'buddyboss_groups_available' => false,
            'integration_available' => false,
            'learndash_groups_count' => 0,
            'buddyboss_groups_count' => 0,
            'integrated_groups_count' => 0,
            'total_groups' => 0
        );
        
        // Check LearnDash groups
        $ld_table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_groups'");
        if ($ld_table_exists) {
            $stats['learndash_groups_available'] = true;
            $stats['learndash_groups_count'] = intval($wpdb->get_var("
                SELECT COUNT(DISTINCT p.ID)
                FROM {$wpdb->posts} p
                WHERE p.post_type = 'groups'
                AND p.post_status = 'publish'
            "));
        }
        
        // Check BuddyBoss groups
        $bb_table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}bp_groups'");
        if ($bb_table_exists) {
            $stats['buddyboss_groups_available'] = true;
            $stats['buddyboss_groups_count'] = intval($wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->prefix}bp_groups
                WHERE status = 'public'
            "));
        }
        
        // Check for integration
        if ($ld_table_exists && $bb_table_exists) {
            $stats['integration_available'] = true;
            $stats['integrated_groups_count'] = intval($wpdb->get_var("
                SELECT COUNT(DISTINCT bg.id)
                FROM {$wpdb->prefix}bp_groups bg
                INNER JOIN {$wpdb->prefix}bp_groups_groupmeta bgmeta ON bg.id = bgmeta.group_id
                WHERE bgmeta.meta_key = 'learndash_group_id'
                AND bg.status = 'public'
            "));
        }
        
        $stats['total_groups'] = $stats['learndash_groups_count'] +
                                $stats['buddyboss_groups_count'] +
                                $stats['integrated_groups_count'];
        
        return $stats;
    }
}