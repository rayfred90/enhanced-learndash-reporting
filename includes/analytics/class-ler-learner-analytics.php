<?php

/**
 * Learner Analytics Class
 *
 * @link       https://yoursite.com
 * @since      1.0.0
 *
 * @package    LER
 * @subpackage LER/includes/analytics
 */

/**
 * Learner Analytics Class
 *
 * This class defines all code necessary to generate learner analytics data.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 * @author     Your Name <email@example.com>
 */
class LER_Learner_Analytics {

    /**
     * Get paginated list of learners with analytics data
     *
     * @since    1.0.0
     * @param    array  $args    Query arguments
     * @return   array  Array of learners data
     */
    public function get_learners($args = array()) {
        global $wpdb;

        // Default arguments
        $defaults = array(
            'page' => 1,
            'per_page' => 20,
            'search' => '',
            'status' => '',
            'course_id' => '',
            'orderby' => 'name',
            'order' => 'ASC'
        );
        $args = wp_parse_args($args, $defaults);

        // Calculate offset
        $offset = ($args['page'] - 1) * $args['per_page'];

        // Build WHERE clause
        $where_conditions = array("u.ID IS NOT NULL");
        $where_params = array();

        // Search filter
        if (!empty($args['search'])) {
            $where_conditions[] = "(u.display_name LIKE %s OR u.user_email LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_params[] = $search_term;
            $where_params[] = $search_term;
        }

        // Course filter - check if user has access to specific course
        if (!empty($args['course_id'])) {
            $where_conditions[] = "EXISTS (
                SELECT 1 FROM {$wpdb->usermeta} um
                WHERE um.user_id = u.ID
                AND um.meta_key = %s
            )";
            $where_params[] = 'course_' . intval($args['course_id']) . '_access_from';
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Build ORDER BY clause
        $order_by = 'u.display_name ASC'; // Default
        switch ($args['orderby']) {
            case 'email':
                $order_by = "u.user_email {$args['order']}";
                break;
            case 'registered':
                $order_by = "u.user_registered {$args['order']}";
                break;
        }

        // Main query - get learners with their course data
        $query = "
            SELECT DISTINCT
                u.ID,
                u.display_name,
                u.user_email,
                u.user_registered,
                enrollments.enrolled_courses,
                completions.completed_courses,
                progress.avg_progress,
                scores.avg_score
            FROM {$wpdb->users} u
            LEFT JOIN (
                SELECT
                    user_id,
                    COUNT(*) as enrolled_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY user_id
            ) enrollments ON u.ID = enrollments.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    COUNT(*) as completed_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY user_id
            ) completions ON u.ID = completions.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_progress
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_progress'
                AND meta_value != ''
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY user_id
            ) progress ON u.ID = progress.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_score
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'quiz_%_score'
                AND meta_value != ''
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY user_id
            ) scores ON u.ID = scores.user_id
            WHERE {$where_clause}
            AND (enrollments.enrolled_courses > 0 OR completions.completed_courses > 0)
            ORDER BY {$order_by}
            LIMIT %d OFFSET %d
        ";

        $all_params = array_merge($where_params, array($args['per_page'], $offset));
        $learners = $wpdb->get_results($wpdb->prepare($query, $all_params));

        // Get total count for pagination
        $count_query = "
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE {$where_clause}
            AND um.meta_key LIKE 'course_%_access_from'
        ";
        $total_learners = $wpdb->get_var($wpdb->prepare($count_query, $where_params));

        // Format learners data
        $formatted_learners = array();
        foreach ($learners as $learner) {
            // Get last activity from LearnDash activity table
            $last_activity = $wpdb->get_var($wpdb->prepare("
                SELECT activity_updated
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE user_id = %d
                ORDER BY activity_updated DESC
                LIMIT 1
            ", $learner->ID));
            
            // If no LearnDash activity, check user meta for last login
            if (!$last_activity) {
                $last_activity = get_user_meta($learner->ID, 'last_login', true);
                if (!$last_activity) {
                    // Fallback to user registration date
                    $last_activity = $learner->user_registered;
                }
            }

            // Determine status based on recent activity
            $status = 'inactive';
            $days_since_activity = 999;
            
            if ($last_activity) {
                $activity_timestamp = strtotime($last_activity);
                $days_since_activity = floor((time() - $activity_timestamp) / (24 * 60 * 60));
                
                if ($days_since_activity <= 7) {
                    $status = 'active';
                } elseif ($days_since_activity <= 30) {
                    $status = 'recently_active';
                } else {
                    $status = 'inactive';
                }
            }

            // Calculate overall progress percentage
            $overall_progress = floatval($learner->avg_progress) ?: 0;
            
            // Calculate completion percentage
            $enrolled_courses = intval($learner->enrolled_courses) ?: 0;
            $completed_courses = intval($learner->completed_courses) ?: 0;
            $completion_percentage = $enrolled_courses > 0 ? round(($completed_courses / $enrolled_courses) * 100, 1) : 0;

            // Get badges count (if GamiPress is active)
            $badges_count = 0;
            if (function_exists('gamipress_get_user_achievements')) {
                $badges = gamipress_get_user_achievements(array(
                    'user_id' => $learner->ID,
                    'achievement_type' => 'badge'
                ));
                $badges_count = count($badges);
            }

            // Get points (if GamiPress is active)
            $points = 0;
            if (function_exists('gamipress_get_user_points')) {
                $points = gamipress_get_user_points($learner->ID);
            }

            // Calculate not started and in progress courses
            $not_started_courses = 0;
            $in_progress_courses = 0;
            
            if ($enrolled_courses > 0) {
                // Get courses with progress data
                $progress_courses = $wpdb->get_var($wpdb->prepare("
                    SELECT COUNT(*)
                    FROM {$wpdb->usermeta}
                    WHERE user_id = %d
                    AND meta_key LIKE 'course_%%_progress'
                    AND meta_value != ''
                    AND CAST(meta_value AS DECIMAL(5,2)) > 0
                ", $learner->ID));
                
                $in_progress_courses = intval($progress_courses) - $completed_courses;
                $not_started_courses = $enrolled_courses - $completed_courses - $in_progress_courses;
                
                // Ensure no negative values
                if ($in_progress_courses < 0) $in_progress_courses = 0;
                if ($not_started_courses < 0) $not_started_courses = 0;
            }

            $formatted_learners[] = array(
                'id' => intval($learner->ID),
                'name' => $learner->display_name,
                'email' => $learner->user_email,
                'avatar' => get_avatar_url($learner->ID),
                'registered_date' => $learner->user_registered,
                'enrolledCourses' => $enrolled_courses,
                'completedCourses' => $completed_courses,
                'notStartedCourses' => $not_started_courses,
                'inProgressCourses' => $in_progress_courses,
                'overallProgress' => round($overall_progress, 1),
                'completionPercentage' => $completion_percentage,
                'averageScore' => round(floatval($learner->avg_score) ?: 0, 1),
                'lastActivity' => $last_activity,
                'daysSinceActivity' => $days_since_activity,
                'status' => $status,
                'badgesEarned' => $badges_count,
                'pointsEarned' => $points,
                'isAtRisk' => $this->is_learner_at_risk($learner->ID, $overall_progress, $days_since_activity),
                'isTopPerformer' => $this->is_top_performer($learner->ID, floatval($learner->avg_score), $completion_percentage)
            );
        }

        // Get summary data
        $summary = $this->calculate_summary_stats($formatted_learners, $total_learners);

        // Get top performers for special display
        $top_performers = $this->get_top_performers(3);

        // Get at-risk learners
        $at_risk_learners = $this->get_at_risk_learners();

        // Get available courses for filter
        $courses = $this->get_available_courses();

        return array(
            'learners' => $formatted_learners,
            'summary' => $summary,
            'topPerformers' => $top_performers,
            'atRiskLearners' => $at_risk_learners,
            'courses' => $courses,
            'total' => intval($total_learners),
            'pages' => ceil($total_learners / $args['per_page']),
            'current_page' => intval($args['page'])
        );
    }

    /**
     * Calculate summary statistics
     *
     * @since    1.0.0
     * @param    array  $learners       Formatted learners data
     * @param    int    $total_learners Total learners count
     * @return   array  Summary statistics
     */
    private function calculate_summary_stats($learners, $total_learners) {
        $active_count = 0;
        $at_risk_count = 0;
        $top_performers_count = 0;

        foreach ($learners as $learner) {
            if ($learner['status'] === 'active') {
                $active_count++;
            }
            if ($learner['isAtRisk']) {
                $at_risk_count++;
            }
            if ($learner['isTopPerformer']) {
                $top_performers_count++;
            }
        }

        return array(
            'totalLearners' => intval($total_learners),
            'activeLearners' => $active_count,
            'atRiskLearners' => $at_risk_count,
            'topPerformers' => $top_performers_count
        );
    }

    /**
     * Check if learner is at risk
     *
     * @since    1.0.0
     * @param    int    $user_id              User ID
     * @param    float  $progress             Overall progress
     * @param    int    $days_since_activity  Days since last activity
     * @return   bool   Whether learner is at risk
     */
    private function is_learner_at_risk($user_id, $progress, $days_since_activity) {
        // Criteria for at-risk:
        // 1. No activity in last 14 days AND progress < 50%
        // 2. OR no activity in last 30 days
        // 3. OR enrolled but progress < 10% after 7 days
        
        if ($days_since_activity > 30) {
            return true;
        }
        
        if ($days_since_activity > 14 && $progress < 50) {
            return true;
        }
        
        if ($days_since_activity > 7 && $progress < 10) {
            return true;
        }
        
        return false;
    }

    /**
     * Check if learner is a top performer
     *
     * @since    1.0.0
     * @param    int    $user_id               User ID
     * @param    float  $average_score         Average quiz score
     * @param    float  $completion_percentage Course completion percentage
     * @return   bool   Whether learner is a top performer
     */
    private function is_top_performer($user_id, $average_score, $completion_percentage) {
        // Criteria for top performer:
        // 1. Average score >= 85% AND completion rate >= 80%
        // 2. OR completion rate >= 95%
        
        if ($average_score >= 85 && $completion_percentage >= 80) {
            return true;
        }
        
        if ($completion_percentage >= 95) {
            return true;
        }
        
        return false;
    }

    /**
     * Get top performers for special display
     *
     * @since    1.0.0
     * @param    int    $limit    Number of top performers to return
     * @return   array  Top performers data
     */
    public function get_top_performers($limit = 3) {
        global $wpdb;

        $query = "
            SELECT 
                u.ID,
                u.display_name,
                u.user_email,
                enrollments.enrolled_courses,
                completions.completed_courses,
                scores.avg_score
            FROM {$wpdb->users} u
            INNER JOIN (
                SELECT
                    user_id,
                    COUNT(*) as enrolled_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY user_id
                HAVING enrolled_courses > 0
            ) enrollments ON u.ID = enrollments.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    COUNT(*) as completed_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY user_id
            ) completions ON u.ID = completions.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_score
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'quiz_%_score'
                AND meta_value != ''
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY user_id
            ) scores ON u.ID = scores.user_id
            WHERE completions.completed_courses > 0
            ORDER BY 
                (completions.completed_courses / enrollments.enrolled_courses) DESC,
                scores.avg_score DESC,
                completions.completed_courses DESC
            LIMIT %d
        ";

        $top_performers = $wpdb->get_results($wpdb->prepare($query, $limit));
        
        $formatted_performers = array();
        foreach ($top_performers as $performer) {
            $enrolled_courses = intval($performer->enrolled_courses) ?: 0;
            $completed_courses = intval($performer->completed_courses) ?: 0;
            $completion_rate = $enrolled_courses > 0 ? round(($completed_courses / $enrolled_courses) * 100, 1) : 0;

            // Get badges count
            $badges_count = 0;
            if (function_exists('gamipress_get_user_achievements')) {
                $badges = gamipress_get_user_achievements(array(
                    'user_id' => $performer->ID,
                    'achievement_type' => 'badge'
                ));
                $badges_count = count($badges);
            }

            // Get points
            $points = 0;
            if (function_exists('gamipress_get_user_points')) {
                $points = gamipress_get_user_points($performer->ID);
            }

            // Get learning streak (consecutive days with activity)
            $learning_streak = $this->calculate_learning_streak($performer->ID);
            
            // Get last activity
            $last_activity = $this->get_last_activity_date($performer->ID);
            
            // Calculate performance level
            $avg_score = floatval($performer->avg_score) ?: 0;
            $performance_level = 'excellent';
            if ($avg_score < 90 && $avg_score >= 80) {
                $performance_level = 'good';
            } elseif ($avg_score < 80 && $avg_score >= 70) {
                $performance_level = 'average';
            }

            $formatted_performers[] = array(
                'id' => intval($performer->ID),
                'name' => $performer->display_name,
                'email' => $performer->user_email,
                'avatar' => get_avatar_url($performer->ID),
                'completedCourses' => $completed_courses,
                'enrolledCourses' => $enrolled_courses,
                'completionRate' => $completion_rate,
                'averageScore' => round($avg_score, 1),
                'badgesEarned' => $badges_count,
                'pointsEarned' => $points,
                'learningStreak' => $learning_streak,
                'lastActivity' => $last_activity,
                'performanceLevel' => $performance_level,
                'registrationDate' => get_userdata($performer->ID)->user_registered
            );
        }

        return $formatted_performers;
    }

    /**
     * Get at-risk learners
     *
     * @since    1.0.0
     * @return   array  At-risk learners data
     */
    public function get_at_risk_learners() {
        global $wpdb;

        // Get learners who haven't been active recently or have low progress
        $query = "
            SELECT 
                u.ID,
                u.display_name,
                u.user_email,
                enrollments.enrolled_courses,
                completions.completed_courses,
                progress.avg_progress,
                activity.last_activity
            FROM {$wpdb->users} u
            INNER JOIN (
                SELECT
                    user_id,
                    COUNT(*) as enrolled_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY user_id
                HAVING enrolled_courses > 0
            ) enrollments ON u.ID = enrollments.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    COUNT(*) as completed_courses
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY user_id
            ) completions ON u.ID = completions.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_progress
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_progress'
                AND meta_value != ''
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY user_id
            ) progress ON u.ID = progress.user_id
            LEFT JOIN (
                SELECT
                    user_id,
                    MAX(activity_updated) as last_activity
                FROM {$wpdb->prefix}learndash_user_activity
                GROUP BY user_id
            ) activity ON u.ID = activity.user_id
            WHERE (
                activity.last_activity IS NULL 
                OR activity.last_activity < DATE_SUB(NOW(), INTERVAL 14 DAY)
                OR (activity.last_activity < DATE_SUB(NOW(), INTERVAL 7 DAY) AND COALESCE(progress.avg_progress, 0) < 10)
                OR (COALESCE(progress.avg_progress, 0) < 50 AND activity.last_activity < DATE_SUB(NOW(), INTERVAL 14 DAY))
            )
            ORDER BY 
                COALESCE(activity.last_activity, u.user_registered) ASC,
                COALESCE(progress.avg_progress, 0) ASC
            LIMIT 20
        ";

        $at_risk_learners = $wpdb->get_results($query);
        
        $formatted_at_risk = array();
        foreach ($at_risk_learners as $learner) {
            $last_activity = $learner->last_activity ?: $learner->user_registered;
            $days_since_activity = floor((time() - strtotime($last_activity)) / (24 * 60 * 60));
            
            $formatted_at_risk[] = array(
                'id' => intval($learner->ID),
                'name' => $learner->display_name,
                'email' => $learner->user_email,
                'avatar' => get_avatar_url($learner->ID),
                'enrolledCourses' => intval($learner->enrolled_courses) ?: 0,
                'completedCourses' => intval($learner->completed_courses) ?: 0,
                'progress' => round(floatval($learner->avg_progress) ?: 0, 1),
                'lastActivity' => $last_activity,
                'daysSinceActivity' => $days_since_activity,
                'riskLevel' => $this->calculate_risk_level($days_since_activity, floatval($learner->avg_progress))
            );
        }

        return $formatted_at_risk;
    }

    /**
     * Calculate risk level
     *
     * @since    1.0.0
     * @param    int    $days_since_activity  Days since last activity
     * @param    float  $progress             Progress percentage
     * @return   string Risk level
     */
    private function calculate_risk_level($days_since_activity, $progress) {
        if ($days_since_activity > 30 || ($days_since_activity > 14 && $progress < 25)) {
            return 'high';
        } elseif ($days_since_activity > 14 || ($days_since_activity > 7 && $progress < 50)) {
            return 'medium';
        } else {
            return 'low';
        }
    }

    /**
     * Get available courses for filtering
     *
     * @since    1.0.0
     * @return   array  Available courses
     */
    public function get_available_courses() {
        $courses = get_posts(array(
            'post_type' => 'sfwd-courses',
            'post_status' => 'publish',
            'numberposts' => -1,
            'fields' => 'ids'
        ));

        $formatted_courses = array();
        foreach ($courses as $course_id) {
            $formatted_courses[] = array(
                'id' => $course_id,
                'name' => get_the_title($course_id)
            );
        }

        return $formatted_courses;
    }

    /**
     * Get interventions data
     *
     * @since    1.0.0
     * @return   array  Interventions data
     */
    public function get_interventions() {
        // Get at-risk learners for interventions
        $at_risk_learners = $this->get_at_risk_learners();
        
        $interventions = array();
        
        foreach ($at_risk_learners as $learner) {
            $intervention_type = '';
            $recommendation = '';
            
            if ($learner['daysSinceActivity'] > 30) {
                $intervention_type = 'Re-engagement Campaign';
                $recommendation = 'Send personalized email with course recommendations and progress summary';
            } elseif ($learner['progress'] < 25 && $learner['daysSinceActivity'] > 7) {
                $intervention_type = 'Learning Support';
                $recommendation = 'Provide additional learning resources and one-on-one support';
            } elseif ($learner['daysSinceActivity'] > 14) {
                $intervention_type = 'Motivation Boost';
                $recommendation = 'Send motivational content and highlight achievements';
            } else {
                $intervention_type = 'Progress Check';
                $recommendation = 'Schedule progress review and provide encouragement';
            }
            
            $interventions[] = array(
                'learner' => $learner,
                'type' => $intervention_type,
                'recommendation' => $recommendation,
                'priority' => $learner['riskLevel'],
                'estimatedImpact' => $this->estimate_intervention_impact($learner['riskLevel'])
            );
        }
        
        return $interventions;
    }

    /**
     * Estimate intervention impact
     *
     * @since    1.0.0
     * @param    string $risk_level Risk level
     * @return   string Estimated impact
     */
    private function estimate_intervention_impact($risk_level) {
        switch ($risk_level) {
            case 'high':
                return 'High - Potential to prevent dropout';
            case 'medium':
                return 'Medium - Improve engagement and completion';
            case 'low':
                return 'Low - Maintain current progress';
            default:
                return 'Unknown';
        }
    }

    /**
     * Get detailed analytics for a specific learner
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   array  Detailed learner analytics
     */
    public function get_learner_detail($user_id) {
        global $wpdb;

        $user = get_user_by('ID', $user_id);
        if (!$user) {
            return false;
        }

        // Get basic learner info
        $basic_info = array(
            'id' => $user->ID,
            'name' => $user->display_name,
            'email' => $user->user_email,
            'avatar' => get_avatar_url($user->ID),
            'registered_date' => $user->user_registered
        );

        // Get enrolled courses count
        $enrolled_courses = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_%%_access_from'
        ", $user_id));

        // Get completed courses count
        $completed_courses = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_completed_%%'
        ", $user_id));

        // Get average progress
        $avg_progress = $wpdb->get_var($wpdb->prepare("
            SELECT AVG(CAST(meta_value AS DECIMAL(5,2)))
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_%%_progress'
            AND meta_value != ''
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
        ", $user_id));

        // Get average quiz score
        $avg_score = $wpdb->get_var($wpdb->prepare("
            SELECT AVG(CAST(meta_value AS DECIMAL(5,2)))
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%_score'
            AND meta_value != ''
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
        ", $user_id));

        // Get last activity from LearnDash activity table
        $last_activity = $wpdb->get_var($wpdb->prepare("
            SELECT activity_updated
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            ORDER BY activity_updated DESC
            LIMIT 1
        ", $user_id));

        // Calculate status
        $status = 'inactive';
        if ($last_activity && strtotime($last_activity) > strtotime('-30 days')) {
            $status = 'active';
        }

        // Determine performance level
        $avg_score_val = floatval($avg_score) ?: 0;
        $performance_level = 'average';
        if ($avg_score_val >= 90) {
            $performance_level = 'excellent';
        } elseif ($avg_score_val >= 80) {
            $performance_level = 'good';
        } elseif ($avg_score_val < 60 && $avg_score_val > 0) {
            $performance_level = 'needs_improvement';
        }

        // Get course enrollments with details
        $enrollments = $wpdb->get_results($wpdb->prepare("
            SELECT
                SUBSTRING_INDEX(SUBSTRING(um.meta_key, 8), '_access_from', 1) as course_id,
                p.post_title as course_title,
                FROM_UNIXTIME(um.meta_value) as enrollment_date,
                progress.meta_value as progress_percentage,
                completed.meta_value as completion_date
            FROM {$wpdb->usermeta} um
            LEFT JOIN {$wpdb->posts} p ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 8), '_access_from', 1) = p.ID
            LEFT JOIN {$wpdb->usermeta} progress ON progress.user_id = um.user_id
                AND progress.meta_key = CONCAT('course_', SUBSTRING_INDEX(SUBSTRING(um.meta_key, 8), '_access_from', 1), '_progress')
            LEFT JOIN {$wpdb->usermeta} completed ON completed.user_id = um.user_id
                AND completed.meta_key = CONCAT('course_completed_', SUBSTRING_INDEX(SUBSTRING(um.meta_key, 8), '_access_from', 1))
            WHERE um.user_id = %d
            AND um.meta_key LIKE 'course_%%_access_from'
            AND p.post_type = 'sfwd-courses'
            ORDER BY um.meta_value DESC
        ", $user_id));

        // Get recent activities from LearnDash activity table
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT
                activity_type,
                activity_status,
                post_id,
                activity_updated,
                p.post_title as course_title
            FROM {$wpdb->prefix}learndash_user_activity la
            LEFT JOIN {$wpdb->posts} p ON la.course_id = p.ID
            WHERE la.user_id = %d
            ORDER BY la.activity_updated DESC
            LIMIT 20
        ", $user_id), ARRAY_A);

        return array(
            'basic_info' => $basic_info,
            'summary' => array(
                'enrolled_courses' => intval($enrolled_courses),
                'completed_courses' => intval($completed_courses),
                'avg_progress' => round(floatval($avg_progress) ?: 0, 1),
                'avg_engagement' => round(floatval($avg_progress) ?: 0, 1), // Use progress as engagement proxy
                'avg_score' => round($avg_score_val, 1),
                'total_time_spent' => $this->calculate_total_time_spent($user_id),
                'last_activity' => $last_activity,
                'status' => $status,
                'performance_level' => $performance_level,
                'learning_streak' => $this->calculate_learning_streak($user_id),
                'perfect_scores' => $this->count_perfect_scores($user_id),
                'badges_earned' => $this->get_badges_count($user_id),
                'points_total' => $this->get_user_points($user_id)
            ),
            'enrollments' => $this->format_enrollments($enrollments),
            'recent_activities' => $this->format_activities($activities),
            'performance_trends' => $this->get_performance_trends($user_id),
            'quiz_performance' => $this->get_quiz_performance_details($user_id),
            'achievements' => $this->get_user_achievements($user_id),
            'learning_patterns' => $this->analyze_learning_patterns($user_id)
        );
    }

    /**
     * Format enrollment data
     *
     * @since    1.0.0
     * @param    array  $enrollments    Raw enrollment data
     * @return   array  Formatted enrollment data
     */
    private function format_enrollments($enrollments) {
        $formatted = array();
        foreach ($enrollments as $enrollment) {
            $formatted[] = array(
                'course_id' => intval($enrollment->course_id),
                'course_title' => $enrollment->course_title,
                'enrollment_date' => $enrollment->enrollment_date,
                'progress_percentage' => round(floatval($enrollment->progress_percentage), 1),
                'completion_date' => $enrollment->completion_date,
                'status' => $enrollment->completion_date ? 'completed' : 'in_progress'
            );
        }
        return $formatted;
    }

    /**
     * Format activities data
     *
     * @since    1.0.0
     * @param    array  $activities    Raw activities data
     * @return   array  Formatted activities data
     */
    private function format_activities($activities) {
        $formatted = array();
        foreach ($activities as $activity) {
            $formatted[] = array(
                'activity_type' => $activity['activity_type'],
                'course_title' => $activity['course_title'],
                'activity_date' => $activity['activity_updated'],
                'description' => $this->get_activity_description($activity['activity_type'])
            );
        }
        return $formatted;
    }

    /**
     * Get activity description
     *
     * @since    1.0.0
     * @param    string $type    Activity type
     * @return   string Activity description
     */
    private function get_activity_description($type) {
        switch ($type) {
            case 'access':
                return 'Accessed course content';
            case 'course':
                return 'Course activity';
            case 'lesson':
                return 'Lesson activity';
            case 'topic':
                return 'Topic activity';
            case 'quiz':
                return 'Quiz activity';
            default:
                return ucfirst(str_replace('_', ' ', $type)) . ' activity';
        }
    }

    /**
     * Calculate learning streak for a user
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   int    Learning streak in days
     */
    private function calculate_learning_streak($user_id) {
        global $wpdb;
        
        // Get activities grouped by date
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT DATE(activity_updated) as activity_date
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_updated >= DATE_SUB(NOW(), INTERVAL 90 DAY)
            GROUP BY DATE(activity_updated)
            ORDER BY activity_date DESC
        ", $user_id));
        
        if (empty($activities)) {
            return 0;
        }
        
        $streak = 0;
        $current_date = current_time('Y-m-d');
        
        foreach ($activities as $activity) {
            if ($activity->activity_date === $current_date || 
                (strtotime($current_date) - strtotime($activity->activity_date)) <= 86400 * ($streak + 1)) {
                $streak++;
                $current_date = date('Y-m-d', strtotime($activity->activity_date . ' -1 day'));
            } else {
                break;
            }
        }
        
        return $streak;
    }

    /**
     * Get last activity date for a user
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   string Last activity date
     */
    private function get_last_activity_date($user_id) {
        global $wpdb;
        
        $last_activity = $wpdb->get_var($wpdb->prepare("
            SELECT activity_updated
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            ORDER BY activity_updated DESC
            LIMIT 1
        ", $user_id));
        
        return $last_activity ?: null;
    }

    /**
     * Calculate total time spent learning (estimated)
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   int    Total time in minutes
     */
    private function calculate_total_time_spent($user_id) {
        global $wpdb;
        
        // Get count of activities as proxy for time spent
        $activity_count = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
        ", $user_id));
        
        // Estimate 15 minutes per activity
        return intval($activity_count) * 15;
    }

    /**
     * Count perfect scores (100%) for a user
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   int    Count of perfect scores
     */
    private function count_perfect_scores($user_id) {
        global $wpdb;
        
        return $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%_score'
            AND CAST(meta_value AS DECIMAL(5,2)) = 100
        ", $user_id));
    }

    /**
     * Get badges count for user
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   int    Badges count
     */
    private function get_badges_count($user_id) {
        if (function_exists('gamipress_get_user_achievements')) {
            $badges = gamipress_get_user_achievements(array(
                'user_id' => $user_id,
                'achievement_type' => 'badge'
            ));
            return count($badges);
        }
        return 0;
    }

    /**
     * Get user points total
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   int    Points total
     */
    private function get_user_points($user_id) {
        if (function_exists('gamipress_get_user_points')) {
            return gamipress_get_user_points($user_id);
        }
        return 0;
    }

    /**
     * Get performance trends over time
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   array  Performance trends data
     */
    private function get_performance_trends($user_id) {
        global $wpdb;
        
        // Get quiz scores over time
        $quiz_trends = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DATE(FROM_UNIXTIME(SUBSTRING_INDEX(meta_key, '_', -1))) as quiz_date,
                AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_score
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'quiz_%%_score'
            AND meta_value != ''
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
            GROUP BY DATE(FROM_UNIXTIME(SUBSTRING_INDEX(meta_key, '_', -1)))
            ORDER BY quiz_date
            LIMIT 30
        ", $user_id));
        
        // Get course completions over time
        $completion_trends = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DATE(FROM_UNIXTIME(meta_value)) as completion_date,
                COUNT(*) as completions
            FROM {$wpdb->usermeta}
            WHERE user_id = %d
            AND meta_key LIKE 'course_completed_%%'
            GROUP BY DATE(FROM_UNIXTIME(meta_value))
            ORDER BY completion_date
            LIMIT 30
        ", $user_id));
        
        return array(
            'quiz_scores' => $quiz_trends,
            'course_completions' => $completion_trends
        );
    }

    /**
     * Get detailed quiz performance
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   array  Quiz performance details
     */
    private function get_quiz_performance_details($user_id) {
        global $wpdb;
        
        $quiz_data = $wpdb->get_results($wpdb->prepare("
            SELECT 
                SUBSTRING_INDEX(SUBSTRING_INDEX(meta_key, '_', -2), '_', 1) as quiz_id,
                meta_value as score,
                p.post_title as quiz_title
            FROM {$wpdb->usermeta} um
            LEFT JOIN {$wpdb->posts} p ON SUBSTRING_INDEX(SUBSTRING_INDEX(um.meta_key, '_', -2), '_', 1) = p.ID
            WHERE um.user_id = %d
            AND um.meta_key LIKE 'quiz_%%_score'
            AND um.meta_value != ''
            AND CAST(um.meta_value AS DECIMAL(5,2)) > 0
            ORDER BY CAST(um.meta_value AS DECIMAL(5,2)) DESC
        ", $user_id));
        
        return $quiz_data ?: array();
    }

    /**
     * Get user achievements with details
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   array  Achievements data
     */
    private function get_user_achievements($user_id) {
        $achievements = array(
            'badges' => array(),
            'points_history' => array(),
            'milestones' => array()
        );
        
        if (function_exists('gamipress_get_user_achievements')) {
            $badges = gamipress_get_user_achievements(array(
                'user_id' => $user_id,
                'achievement_type' => 'badge'
            ));
            
            foreach ($badges as $badge) {
                $achievements['badges'][] = array(
                    'title' => $badge->post_title,
                    'date_earned' => $badge->date_earned,
                    'thumbnail' => get_the_post_thumbnail_url($badge->ID, 'thumbnail')
                );
            }
        }
        
        return $achievements;
    }

    /**
     * Analyze learning patterns
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   array  Learning patterns analysis
     */
    private function analyze_learning_patterns($user_id) {
        global $wpdb;
        
        // Get activity by hour of day
        $hourly_activity = $wpdb->get_results($wpdb->prepare("
            SELECT 
                HOUR(activity_updated) as hour,
                COUNT(*) as activity_count
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_updated >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY HOUR(activity_updated)
            ORDER BY activity_count DESC
        ", $user_id));
        
        // Get activity by day of week
        $daily_activity = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DAYNAME(activity_updated) as day_name,
                COUNT(*) as activity_count
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            AND activity_updated >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DAYNAME(activity_updated)
            ORDER BY activity_count DESC
        ", $user_id));
        
        // Determine peak learning times
        $peak_hour = !empty($hourly_activity) ? $hourly_activity[0]->hour : null;
        $peak_day = !empty($daily_activity) ? $daily_activity[0]->day_name : null;
        
        return array(
            'peak_learning_hour' => $peak_hour,
            'peak_learning_day' => $peak_day,
            'hourly_distribution' => $hourly_activity,
            'daily_distribution' => $daily_activity,
            'learning_style' => $this->determine_learning_style($user_id)
        );
    }

    /**
     * Determine learning style based on activity patterns
     *
     * @since    1.0.0
     * @param    int    $user_id    User ID
     * @return   string Learning style
     */
    private function determine_learning_style($user_id) {
        global $wpdb;
        
        // Get activity types distribution
        $activity_types = $wpdb->get_results($wpdb->prepare("
            SELECT 
                activity_type,
                COUNT(*) as type_count
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE user_id = %d
            GROUP BY activity_type
            ORDER BY type_count DESC
        ", $user_id));
        
        if (empty($activity_types)) {
            return 'unknown';
        }
        
        $top_activity = $activity_types[0]->activity_type;
        
        switch ($top_activity) {
            case 'quiz':
                return 'assessment_focused';
            case 'lesson':
                return 'content_focused';
            case 'course':
                return 'comprehensive';
            default:
                return 'balanced';
        }
    }

    /**
     * Get overview metrics for learners page
     *
     * @since    1.0.0
     * @return   array  Overview metrics data
     */
    public function get_overview_metrics() {
        global $wpdb;

        // Get total number of enrollments
        $total_enrollments = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_access_from'
        ");

        // Get total number of completed courses
        $total_completed = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_completed_%'
            AND meta_value != ''
        ");

        // Get learners with at least 2 course completions
        $multi_completions = $wpdb->get_var("
            SELECT COUNT(*)
            FROM (
                SELECT user_id, COUNT(*) as completed_count
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                AND meta_value != ''
                GROUP BY user_id
                HAVING completed_count >= 2
            ) as multi_completers
        ");

        // Calculate course completion rate
        $completion_rate = 0;
        if ($total_enrollments > 0) {
            $completion_rate = round(($total_completed / $total_enrollments) * 100, 1);
        }

        return array(
            'total_enrollments' => intval($total_enrollments),
            'total_completed' => intval($total_completed),
            'multi_completions' => intval($multi_completions),
            'completion_rate' => $completion_rate . '%'
        );
    }

    /**
     * Get engagement insights data
     *
     * @since    1.0.0
     * @return   array  Engagement insights data
     */
    public function get_engagement_insights() {
        global $wpdb;

        // Get top enrolled courses
        $top_enrolled = $wpdb->get_results("
            SELECT 
                SUBSTRING_INDEX(SUBSTRING_INDEX(meta_key, '_', 2), '_', -1) as course_id,
                COUNT(*) as enrollment_count
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_access_from'
            GROUP BY course_id
            ORDER BY enrollment_count DESC
            LIMIT 10
        ");

        // Get top completed courses
        $top_completed = $wpdb->get_results("
            SELECT 
                SUBSTRING_INDEX(SUBSTRING_INDEX(meta_key, '_', 2), '_', -1) as course_id,
                COUNT(*) as completion_count
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_completed_%'
            AND meta_value != ''
            GROUP BY course_id
            ORDER BY completion_count DESC
            LIMIT 10
        ");

        // Get median/average days to complete
        $completion_times = $wpdb->get_results("
            SELECT 
                DATEDIFF(completed.meta_value, enrolled.meta_value) as days_to_complete
            FROM {$wpdb->usermeta} enrolled
            INNER JOIN {$wpdb->usermeta} completed ON (
                enrolled.user_id = completed.user_id AND
                SUBSTRING_INDEX(SUBSTRING_INDEX(enrolled.meta_key, '_', 2), '_', -1) = 
                SUBSTRING_INDEX(SUBSTRING_INDEX(completed.meta_key, '_', 2), '_', -1)
            )
            WHERE enrolled.meta_key LIKE 'course_%_access_from'
            AND completed.meta_key LIKE 'course_completed_%'
            AND completed.meta_value != ''
            AND enrolled.meta_value != ''
            AND DATEDIFF(completed.meta_value, enrolled.meta_value) > 0
        ");

        $median_days = 0;
        $average_days = 0;
        if (!empty($completion_times)) {
            $days_array = array_column($completion_times, 'days_to_complete');
            $median_days = $this->calculate_median($days_array);
            $average_days = round(array_sum($days_array) / count($days_array));
        }

        // Get weekly active learners for the last 12 weeks
        $weekly_active = $wpdb->get_results("
            SELECT 
                YEARWEEK(FROM_UNIXTIME(meta_value)) as year_week,
                COUNT(DISTINCT user_id) as active_count
            FROM {$wpdb->usermeta}
            WHERE meta_key = 'last_activity_timestamp'
            AND meta_value > UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 12 WEEK))
            GROUP BY YEARWEEK(FROM_UNIXTIME(meta_value))
            ORDER BY year_week DESC
        ");

        // Get country distribution (from user meta if available)
        $country_distribution = $wpdb->get_results("
            SELECT 
                meta_value as country,
                COUNT(*) as learner_count
            FROM {$wpdb->usermeta}
            WHERE meta_key = 'billing_country' OR meta_key = 'country'
            AND meta_value != ''
            GROUP BY meta_value
            ORDER BY learner_count DESC
            LIMIT 20
        ");

        // Get organization distribution
        $organization_distribution = $wpdb->get_results("
            SELECT 
                meta_value as organization,
                COUNT(*) as learner_count
            FROM {$wpdb->usermeta}
            WHERE meta_key = 'company' OR meta_key = 'organization'
            AND meta_value != ''
            GROUP BY meta_value
            ORDER BY learner_count DESC
            LIMIT 20
        ");

        // Get job role distribution
        $job_role_distribution = $wpdb->get_results("
            SELECT 
                meta_value as job_role,
                COUNT(*) as learner_count
            FROM {$wpdb->usermeta}
            WHERE meta_key = 'job_title' OR meta_key = 'job_role'
            AND meta_value != ''
            GROUP BY meta_value
            ORDER BY learner_count DESC
            LIMIT 20
        ");

        return array(
            'top_enrolled' => $top_enrolled,
            'top_completed' => $top_completed,
            'median_completion_days' => $median_days,
            'average_completion_days' => $average_days,
            'weekly_active' => $weekly_active,
            'country_distribution' => $country_distribution,
            'organization_distribution' => $organization_distribution,
            'job_role_distribution' => $job_role_distribution
        );
    }

    /**
     * Calculate median from array of numbers
     *
     * @since    1.0.0
     * @param    array  $numbers    Array of numbers
     * @return   float  Median value
     */
    private function calculate_median($numbers) {
        if (empty($numbers)) {
            return 0;
        }
        
        sort($numbers);
        $count = count($numbers);
        $middle = floor($count / 2);
        
        if ($count % 2 == 0) {
            return ($numbers[$middle - 1] + $numbers[$middle]) / 2;
        } else {
            return $numbers[$middle];
        }
    }
}
     
