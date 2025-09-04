<?php

/**
 * Dashboard Analytics Helper Class
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/utils
 */
class LER_Dashboard_Analytics_Helper {

    /**
     * Initialize dependencies
     */
    private static function init() {
        $realtime_helper_file = plugin_dir_path(__FILE__) . 'class-ler-realtime-data-helper.php';
        if (file_exists($realtime_helper_file) && !class_exists('LER_Realtime_Data_Helper')) {
            require_once $realtime_helper_file;
        }
    }

    /**
     * Get real-time dashboard summary statistics
     *
     * @since    1.0.0
     * @return   array   Dashboard summary data
     */
    public static function get_dashboard_summary() {
        global $wpdb;

        try {
            // Get total learners
            $total_learners = $wpdb->get_var("
                SELECT COUNT(DISTINCT u.ID)
                FROM {$wpdb->users} u
                INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
                WHERE um.meta_key LIKE '{$wpdb->prefix}capabilities'
                AND (um.meta_value LIKE '%subscriber%' OR um.meta_value LIKE '%student%')
            ");

            // Get enrolled learners (users with course enrollments)
            $enrolled_learners = $wpdb->get_var("
                SELECT COUNT(DISTINCT user_id)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                AND meta_value > 0
            ");

            // Get active learners (last 30 days) - check if learndash table exists
            $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
            $thirty_days_ago_timestamp = strtotime('-30 days');
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_activity'");
            
            if ($table_exists) {
                // Use LearnDash activity table for accurate count
                $active_learners = $wpdb->get_var($wpdb->prepare("
                    SELECT COUNT(DISTINCT user_id)
                    FROM {$wpdb->prefix}learndash_user_activity
                    WHERE activity_updated >= %s
                ", $thirty_days_ago));
            } else {
                // Fallback: Count unique users with recent course activity only
                $active_learners = $wpdb->get_var($wpdb->prepare("
                    SELECT COUNT(DISTINCT um.user_id)
                    FROM {$wpdb->usermeta} um
                    INNER JOIN {$wpdb->users} u ON um.user_id = u.ID
                    WHERE (
                        (um.meta_key LIKE 'course_%%_access_from' AND um.meta_value >= %d)
                        OR (um.meta_key LIKE 'course_completed_%%' AND um.meta_value >= %d)
                    )
                    AND u.user_status = 0
                ", $thirty_days_ago_timestamp, $thirty_days_ago_timestamp));
            }

            // Ensure we don't have more active learners than total learners
            $active_learners = min(intval($active_learners), intval($total_learners));
            
            // Debug logging for active learners calculation
            error_log("LER Debug - Total learners: " . $total_learners . ", Active learners: " . $active_learners . ", Table exists: " . ($table_exists ? 'yes' : 'no'));

            // Get total courses
            $total_courses = $wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->posts}
                WHERE post_type = 'sfwd-courses'
                AND post_status = 'publish'
            ");

            // Get total course completions
            $total_completions = $wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                AND meta_value > 0
            ");

            // Get total enrollments (course access records)
            $total_enrollments = $wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                AND meta_value > 0
            ");

            // Get recent enrollments (last 7 days)
            $seven_days_ago = strtotime('-7 days');
            $recent_enrollments = $wpdb->get_var($wpdb->prepare("
                SELECT COUNT(*)
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%%_access_from'
                AND meta_value >= %d
            ", $seven_days_ago));

            // Get xAPI statements count using the proper TinCanny table
            $xapi_statements = self::get_xapi_statements_count();

            return array(
                'total_learners' => intval($total_learners) ?: 0,
                'enrolled_learners' => intval($enrolled_learners) ?: 0,
                'active_learners' => intval($active_learners) ?: 0,
                'total_courses' => intval($total_courses) ?: 0,
                'total_completions' => intval($total_completions) ?: 0,
                'total_enrollments' => intval($total_enrollments) ?: 0,
                'recent_enrollments' => intval($recent_enrollments) ?: 0,
                'xapi_statements' => intval($xapi_statements) ?: 0,
                'activity_rate' => $total_learners > 0 ? round(($active_learners / $total_learners) * 100, 1) : 0,
                'enrollment_rate' => $total_learners > 0 ? round(($enrolled_learners / $total_learners) * 100, 1) : 0,
                'completion_rate' => $total_enrollments > 0 ? round(($total_completions / $total_enrollments) * 100, 1) : 0
            );
            
        } catch (Exception $e) {
            error_log('LER Dashboard Summary Error: ' . $e->getMessage());
            // Return default values on error
            return array(
                'total_learners' => 0,
                'enrolled_learners' => 0,
                'active_learners' => 0,
                'total_courses' => 0,
                'total_completions' => 0,
                'total_enrollments' => 0,
                'recent_enrollments' => 0,
                'xapi_statements' => 0,
                'activity_rate' => 0,
                'enrollment_rate' => 0,
                'completion_rate' => 0
            );
        }
    }

    /**
     * Get historical dashboard summary for trend comparison
     *
     * @since    1.0.0
     * @param    int    $days_ago    Number of days ago to compare with
     * @return   array              Historical dashboard summary data
     */
    public static function get_historical_dashboard_summary($days_ago = 30) {
        global $wpdb;

        $historical_date = date('Y-m-d H:i:s', strtotime("-{$days_ago} days"));

        // Get total learners at that time (approximation)
        $historical_learners = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT u.ID)
            FROM {$wpdb->users} u
            INNER JOIN {$wpdb->usermeta} um ON u.ID = um.user_id
            WHERE um.meta_key LIKE '{$wpdb->prefix}capabilities'
            AND (um.meta_value LIKE '%%subscriber%%' OR um.meta_value LIKE '%%student%%')
            AND u.user_registered <= %s
        ", $historical_date));

        // Get active learners at that time (30 days before historical date)
        $historical_active_date = date('Y-m-d H:i:s', strtotime("-" . ($days_ago + 30) . " days"));
        $historical_active = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE activity_updated BETWEEN %s AND %s
        ", $historical_active_date, $historical_date));

        // Get total completions at that time
        $historical_completions = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->users} u ON um.user_id = u.ID
            WHERE um.meta_key LIKE 'course_completed_%%'
            AND um.meta_value > 0
            AND FROM_UNIXTIME(um.meta_value) <= %s
        ", $historical_date));

        return array(
            'total_learners' => intval($historical_learners),
            'active_learners' => intval($historical_active),
            'total_completions' => intval($historical_completions),
            'activity_rate' => $historical_learners > 0 ? round(($historical_active / $historical_learners) * 100, 1) : 0
        );
    }

    /**
     * Get learning activity trends for the last 30 days
     *
     * @since    1.0.0
     * @return   array   Activity trends data
     */
    public static function get_learning_activity_trends() {
        global $wpdb;

        $thirty_days_ago = date('Y-m-d', strtotime('-30 days'));
        
        $activities = $wpdb->get_results($wpdb->prepare("
            SELECT 
                DATE(activity_updated) as activity_date,
                activity_type,
                COUNT(*) as count,
                COUNT(DISTINCT user_id) as unique_users
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE activity_updated >= %s
            GROUP BY DATE(activity_updated), activity_type
            ORDER BY activity_date ASC
        ", $thirty_days_ago));

        // Initialize daily data
        $daily_data = array();
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $daily_data[$date] = array(
                'date' => $date,
                'formatted_date' => date('M j', strtotime($date)),
                'course_activities' => 0,
                'lesson_activities' => 0,
                'quiz_activities' => 0,
                'total_activities' => 0,
                'unique_users' => 0
            );
        }

        // Fill with actual data
        foreach ($activities as $activity) {
            if (isset($daily_data[$activity->activity_date])) {
                $type_key = $activity->activity_type . '_activities';
                if (isset($daily_data[$activity->activity_date][$type_key])) {
                    $daily_data[$activity->activity_date][$type_key] = intval($activity->count);
                }
                $daily_data[$activity->activity_date]['total_activities'] += intval($activity->count);
                $daily_data[$activity->activity_date]['unique_users'] = max(
                    $daily_data[$activity->activity_date]['unique_users'],
                    intval($activity->unique_users)
                );
            }
        }

        return array_values($daily_data);
    }

    /**
     * Get top performing learners
     *
     * @since    1.0.0
     * @param    int    $limit   Number of learners to return
     * @return   array           Top performing learners
     */
    public static function get_top_performing_learners($limit = 10) {
        try {
            self::init(); // Load dependencies
            
            $users = get_users(array(
                'meta_key' => 'wp_capabilities',
                'meta_value' => 'subscriber',
                'meta_compare' => 'LIKE',
                'number' => 100 // Get a larger set to calculate from
            ));

            $learner_stats = array();

            foreach ($users as $user) {
                $enrolled_courses = class_exists('LER_Realtime_Data_Helper') ? 
                    LER_Realtime_Data_Helper::get_user_enrolled_courses_count($user->ID) : 0;
                $completed_courses = class_exists('LER_Realtime_Data_Helper') ? 
                    LER_Realtime_Data_Helper::get_user_completed_courses_count($user->ID) : 0;
                $completion_rate = class_exists('LER_Realtime_Data_Helper') ? 
                    LER_Realtime_Data_Helper::get_user_completion_rate($user->ID) : 0;
                $avg_quiz_score = class_exists('LER_Realtime_Data_Helper') ? 
                    LER_Realtime_Data_Helper::get_user_avg_quiz_score($user->ID) : 0;

                // Skip users with no activity
                if ($enrolled_courses === 0) {
                    continue;
                }

                // Calculate performance score
                $performance_score = 
                    ($completion_rate * 0.4) +
                    ($avg_quiz_score * 0.3) +
                    (min($enrolled_courses / 5, 1) * 100 * 0.3);

                $learner_stats[] = array(
                    'id' => $user->ID,
                    'name' => $user->display_name,
                    'email' => $user->user_email,
                'enrolled_courses' => $enrolled_courses,
                'completed_courses' => $completed_courses,
                'completion_rate' => $completion_rate,
                'avg_quiz_score' => $avg_quiz_score,
                'performance_score' => round($performance_score, 1)
            );
        }

        // Sort by performance score
        usort($learner_stats, function($a, $b) {
            return $b['performance_score'] <=> $a['performance_score'];
        });

        return array_slice($learner_stats, 0, $limit);
        
        } catch (Exception $e) {
            error_log('LER Top Performers Error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get recent activities for dashboard feed
     *
     * @since    1.0.0
     * @param    int    $limit   Number of activities to return
     * @param    string $period  Time period (7d, 30d, 90d)
     * @return   array           Recent activities
     */
    public static function get_recent_activities($limit = 20, $period = '30d') {
        global $wpdb;

        try {
            // Determine date range based on period
            switch ($period) {
                case '7d':
                    $days = 7;
                    break;
                case '90d':
                    $days = 90;
                    break;
                default: // 30d
                    $days = 30;
                    break;
            }

            $activities = array();

            // Try to get data from learndash activity table first
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_activity'");
            
            if ($table_exists) {
                $ld_activities = $wpdb->get_results($wpdb->prepare("
                    SELECT 
                        la.user_id,
                        la.post_id,
                        la.activity_type,
                        la.activity_updated,
                        la.activity_completed,
                        u.display_name,
                        p.post_title
                    FROM {$wpdb->prefix}learndash_user_activity la
                    INNER JOIN {$wpdb->users} u ON la.user_id = u.ID
                    INNER JOIN {$wpdb->posts} p ON la.post_id = p.ID
                    WHERE la.activity_updated >= DATE_SUB(NOW(), INTERVAL %d DAY)
                    ORDER BY la.activity_updated DESC
                    LIMIT %d
                ", $days, $limit));

                foreach ($ld_activities as $activity) {
                    $activities[] = self::format_activity_from_ld_table($activity);
                }
            }

            // If we don't have enough activities, supplement with user meta data
            if (count($activities) < $limit) {
                $remaining = $limit - count($activities);
                $meta_activities = self::get_activities_from_user_meta($remaining, $days);
                $activities = array_merge($activities, $meta_activities);
            }

            // Remove duplicates and sort by date
            $unique_activities = array();
            $seen_keys = array();

            foreach ($activities as $activity) {
                $key = $activity['user_id'] . '_' . $activity['post_id'] . '_' . $activity['activity_type'];
                if (!in_array($key, $seen_keys)) {
                    $unique_activities[] = $activity;
                    $seen_keys[] = $key;
                }
            }

            // Sort by timestamp
            usort($unique_activities, function($a, $b) {
                return strtotime($b['activity_updated']) - strtotime($a['activity_updated']);
            });

            return array_slice($unique_activities, 0, $limit);
            
        } catch (Exception $e) {
            error_log('LER Recent Activities Error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get activities from user meta data as fallback
     */
    private static function get_activities_from_user_meta($limit, $days) {
        global $wpdb;

        $activities = array();
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        // Get recent course enrollments
        $enrollments = $wpdb->get_results($wpdb->prepare("
            SELECT 
                um.user_id,
                SUBSTRING(um.meta_key, 8, LENGTH(um.meta_key) - 19) as course_id,
                FROM_UNIXTIME(um.meta_value) as enrolled_date,
                u.display_name,
                p.post_title
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->users} u ON um.user_id = u.ID
            INNER JOIN {$wpdb->posts} p ON SUBSTRING(um.meta_key, 8, LENGTH(um.meta_key) - 19) = p.ID
            WHERE um.meta_key LIKE 'course_%_access_from'
            AND um.meta_value > 0
            AND FROM_UNIXTIME(um.meta_value) >= %s
            AND p.post_type = 'sfwd-courses'
            ORDER BY um.meta_value DESC
            LIMIT %d
        ", $cutoff_date, $limit));

        foreach ($enrollments as $enrollment) {
            $activities[] = array(
                'user_id' => $enrollment->user_id,
                'user_name' => $enrollment->display_name,
                'post_id' => $enrollment->course_id,
                'title' => $enrollment->post_title,
                'course_name' => $enrollment->post_title,
                'activity_type' => 'Course',
                'status' => 'Enrolled',
                'activity_updated' => $enrollment->enrolled_date,
                'activity_completed' => 0,
                'date' => date('M j, Y', strtotime($enrollment->enrolled_date)),
                'formatted_date' => human_time_diff(strtotime($enrollment->enrolled_date), current_time('timestamp')) . ' ago',
                'description' => 'Enrolled in course'
            );
        }

        // Get recent course completions
        $completions = $wpdb->get_results($wpdb->prepare("
            SELECT 
                um.user_id,
                SUBSTRING(um.meta_key, 17) as course_id,
                FROM_UNIXTIME(um.meta_value) as completed_date,
                u.display_name,
                p.post_title
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->users} u ON um.user_id = u.ID
            INNER JOIN {$wpdb->posts} p ON SUBSTRING(um.meta_key, 17) = p.ID
            WHERE um.meta_key LIKE 'course_completed_%'
            AND um.meta_value > 0
            AND FROM_UNIXTIME(um.meta_value) >= %s
            AND p.post_type = 'sfwd-courses'
            ORDER BY um.meta_value DESC
            LIMIT %d
        ", $cutoff_date, $limit));

        foreach ($completions as $completion) {
            $activities[] = array(
                'user_id' => $completion->user_id,
                'user_name' => $completion->display_name,
                'post_id' => $completion->course_id,
                'title' => $completion->post_title,
                'course_name' => $completion->post_title,
                'activity_type' => 'Course',
                'status' => 'Completed',
                'activity_updated' => $completion->completed_date,
                'activity_completed' => 1,
                'date' => date('M j, Y', strtotime($completion->completed_date)),
                'formatted_date' => human_time_diff(strtotime($completion->completed_date), current_time('timestamp')) . ' ago',
                'description' => 'Completed course'
            );
        }

        return $activities;
    }

    /**
     * Get performance overview data from LearnDash quizzes and assessments
     *
     * @since    1.0.0
     * @param    string $period  Time period (7d, 30d, 90d, custom)
     * @param    string $start_date  Start date for custom range (Y-m-d)
     * @param    string $end_date    End date for custom range (Y-m-d)
     * @return   array           Performance metrics
     */
    public static function get_performance_overview($period = '30d', $start_date = null, $end_date = null) {
        global $wpdb;

        try {
            // Determine date range
            $date_condition = '';
            if ($period === 'custom' && $start_date && $end_date) {
                $start_timestamp = strtotime($start_date . ' 00:00:00');
                $end_timestamp = strtotime($end_date . ' 23:59:59');
                $date_condition = $wpdb->prepare("AND UNIX_TIMESTAMP(FROM_UNIXTIME(pqm.statistic_ref_id)) BETWEEN %d AND %d", 
                    $start_timestamp, $end_timestamp);
            } elseif ($period !== 'all') {
                switch ($period) {
                    case '7d':
                        $days = 7;
                        break;
                    case '90d':
                        $days = 90;
                        break;
                    default: // 30d
                        $days = 30;
                        break;
                }
                $cutoff_timestamp = strtotime("-{$days} days");
                $date_condition = $wpdb->prepare("AND pqm.statistic_ref_id >= %d", $cutoff_timestamp);
            }

            // Get quiz attempts from LearnDash user meta data (_sfwd-quizzes)
            // This is where LearnDash stores actual quiz completion data
            $query = "
                SELECT 
                    um.user_id,
                    um.meta_value as quiz_data,
                    u.display_name as user_name
                FROM {$wpdb->usermeta} um
                LEFT JOIN {$wpdb->users} u ON u.ID = um.user_id
                WHERE um.meta_key = '_sfwd-quizzes'
                AND um.meta_value IS NOT NULL
                AND um.meta_value != ''
                ORDER BY um.user_id DESC
            ";
            
            $quiz_results = $wpdb->get_results($query);
            
            // Debug logging
            error_log('LER Performance Query: ' . $query);
            error_log('LER Performance Results count: ' . count($quiz_results));
            if (!empty($quiz_results)) {
                error_log('LER Performance Sample result: ' . print_r($quiz_results[0], true));
            }

            $total_attempts = 0;
            $scores = array();
            $passed_attempts = 0;
            $failed_attempts = 0;
            $trends_data = array();
            $quiz_breakdown = array();

            foreach ($quiz_results as $result) {
                $quiz_data = maybe_unserialize($result->quiz_data);
                
                if (!is_array($quiz_data)) {
                    continue;
                }

                // Process each quiz attempt in the user's data
                foreach ($quiz_data as $quiz_attempt) {
                    if (!is_array($quiz_attempt) || !isset($quiz_attempt['percentage'], $quiz_attempt['time'])) {
                        continue;
                    }

                    // Check date filtering
                    $attempt_time = intval($quiz_attempt['time']);
                    
                    if ($period === 'custom' && $start_date && $end_date) {
                        $start_timestamp = strtotime($start_date . ' 00:00:00');
                        $end_timestamp = strtotime($end_date . ' 23:59:59');
                        if ($attempt_time < $start_timestamp || $attempt_time > $end_timestamp) {
                            continue;
                        }
                    } elseif ($period !== 'all') {
                        switch ($period) {
                            case '7d':
                                $days = 7;
                                break;
                            case '90d':
                                $days = 90;
                                break;
                            default: // 30d
                                $days = 30;
                                break;
                        }
                        $cutoff_timestamp = strtotime("-{$days} days");
                        if ($attempt_time < $cutoff_timestamp) {
                            continue;
                        }
                    }

                    $total_attempts++;
                    $percentage = floatval($quiz_attempt['percentage']);
                    $scores[] = $percentage;
                    $pass = intval($quiz_attempt['pass'] ?? 0);

                    if ($pass == 1) {
                        $passed_attempts++;
                    } else {
                        $failed_attempts++;
                    }

                    // Track trends by date
                    $date = date('Y-m-d', $attempt_time);
                    if (!isset($trends_data[$date])) {
                        $trends_data[$date] = array(
                            'date' => $date,
                            'total_score' => 0,
                            'attempts' => 0,
                            'passed' => 0,
                            'scores' => array()
                        );
                    }
                    $trends_data[$date]['total_score'] += $percentage;
                    $trends_data[$date]['attempts']++;
                    $trends_data[$date]['scores'][] = $percentage;
                    if ($pass == 1) {
                        $trends_data[$date]['passed']++;
                    }

                    // Track quiz breakdown
                    $quiz_id = intval($quiz_attempt['quiz'] ?? 0);
                    $quiz_title = $quiz_attempt['quiz'] ? get_the_title($quiz_attempt['quiz']) : 'Unknown Quiz';
                    
                    if (!isset($quiz_breakdown[$quiz_id])) {
                        $quiz_breakdown[$quiz_id] = array(
                            'title' => $quiz_title,
                            'attempts' => 0,
                            'total_score' => 0,
                            'passed' => 0,
                            'scores' => array()
                        );
                    }
                    $quiz_breakdown[$quiz_id]['attempts']++;
                    $quiz_breakdown[$quiz_id]['total_score'] += $percentage;
                    $quiz_breakdown[$quiz_id]['scores'][] = $percentage;
                    if ($pass == 1) {
                        $quiz_breakdown[$quiz_id]['passed']++;
                    }
                }
            }

            // Calculate statistics
            $avg_score = $total_attempts > 0 ? round(array_sum($scores) / count($scores), 1) : 0;
            $median_score = $total_attempts > 0 ? self::calculate_median($scores) : 0;
            $pass_rate = $total_attempts > 0 ? round(($passed_attempts / $total_attempts) * 100, 1) : 0;
            $fail_rate = $total_attempts > 0 ? round(($failed_attempts / $total_attempts) * 100, 1) : 0;

            // Prepare trends data for chart
            $trends_array = array_values($trends_data);
            usort($trends_array, function($a, $b) {
                return strtotime($a['date']) - strtotime($b['date']);
            });

            // Calculate daily averages and medians for trends
            foreach ($trends_array as &$trend) {
                $trend['avg_score'] = $trend['attempts'] > 0 ? round($trend['total_score'] / $trend['attempts'], 1) : 0;
                $trend['median_score'] = !empty($trend['scores']) ? self::calculate_median($trend['scores']) : 0;
                $trend['pass_rate'] = $trend['attempts'] > 0 ? round(($trend['passed'] / $trend['attempts']) * 100, 1) : 0;
                unset($trend['scores']); // Remove raw scores to reduce memory usage
            }

            // Prepare quiz breakdown with averages and medians
            foreach ($quiz_breakdown as &$quiz) {
                $quiz['avg_score'] = $quiz['attempts'] > 0 ? round($quiz['total_score'] / $quiz['attempts'], 1) : 0;
                $quiz['median_score'] = !empty($quiz['scores']) ? self::calculate_median($quiz['scores']) : 0;
                $quiz['pass_rate'] = $quiz['attempts'] > 0 ? round(($quiz['passed'] / $quiz['attempts']) * 100, 1) : 0;
                unset($quiz['scores']); // Remove raw scores to reduce memory usage
            }

            // Sort quiz breakdown by attempts
            uasort($quiz_breakdown, function($a, $b) {
                return $b['attempts'] - $a['attempts'];
            });

            return array(
                'avg_score' => $avg_score,
                'median_score' => $median_score,
                'pass_rate' => $pass_rate,
                'fail_rate' => $fail_rate,
                'total_attempts' => $total_attempts,
                'passed_attempts' => $passed_attempts,
                'failed_attempts' => $failed_attempts,
                'trends' => array_slice($trends_array, -30), // Last 30 days
                'quiz_breakdown' => array_slice($quiz_breakdown, 0, 10, true), // Top 10 quizzes
                'period' => $period,
                'start_date' => $start_date,
                'end_date' => $end_date
            );

        } catch (Exception $e) {
            error_log('LER Performance Overview Error: ' . $e->getMessage());
            return array(
                'avg_score' => 0,
                'median_score' => 0,
                'pass_rate' => 0,
                'fail_rate' => 0,
                'total_attempts' => 0,
                'passed_attempts' => 0,
                'failed_attempts' => 0,
                'trends' => array(),
                'quiz_breakdown' => array(),
                'period' => $period,
                'start_date' => $start_date,
                'end_date' => $end_date
            );
        }
    }

    /**
     * Calculate median from array of numbers
     *
     * @since    1.0.0
     * @param    array  $numbers   Array of numbers
     * @return   float             Median value
     */
    private static function calculate_median($numbers) {
        if (empty($numbers)) {
            return 0;
        }

        sort($numbers);
        $count = count($numbers);
        $middle = floor($count / 2);

        if ($count % 2 == 0) {
            // Even number of elements - average of two middle values
            return round(($numbers[$middle - 1] + $numbers[$middle]) / 2, 1);
        } else {
            // Odd number of elements - middle value
            return round($numbers[$middle], 1);
        }
    }

    /**
     * Format activity from LearnDash activity table
     */
    private static function format_activity_from_ld_table($activity) {
        // Get course information
        $course_title = 'Unknown Course';
        if ($activity->activity_type !== 'course') {
            $course_id = learndash_get_course_id($activity->post_id);
            if ($course_id) {
                $course_title = get_the_title($course_id);
            }
        } else {
            $course_title = $activity->post_title;
        }

        // Determine status
        $status = 'visited';
        if ($activity->activity_completed > 0) {
            $status = 'completed';
        } else if ($activity->activity_type === 'quiz') {
            // Check if quiz was passed or failed
            $quiz_meta = get_user_meta($activity->user_id, '_sfwd-quizzes_' . $activity->post_id, true);
            if (!empty($quiz_meta) && isset($quiz_meta['pass'])) {
                $status = $quiz_meta['pass'] ? 'completed' : 'failed';
            }
        }

        return array(
            'user_id' => $activity->user_id,
            'user_name' => $activity->display_name,
            'post_id' => $activity->post_id,
            'title' => $activity->post_title,
            'course_name' => $course_title,
            'activity_type' => ucfirst($activity->activity_type),
            'status' => ucfirst($status),
            'activity_updated' => $activity->activity_updated,
            'activity_completed' => $activity->activity_completed,
            'date' => date('M j, Y', strtotime($activity->activity_updated)),
            'formatted_date' => human_time_diff(strtotime($activity->activity_updated), current_time('timestamp')) . ' ago',
            'description' => self::format_activity_description($activity)
        );
    }

    /**
     * Format activity description for display
     *
     * @since    1.0.0
     * @param    object $activity   Activity object
     * @return   string             Formatted description
     */
    private static function format_activity_description($activity) {
        $action = '';
        
        switch ($activity->activity_type) {
            case 'course':
                $action = $activity->activity_completed > 0 ? 'completed' : 'started';
                break;
            case 'lesson':
                $action = $activity->activity_completed > 0 ? 'completed' : 'viewed';
                break;
            case 'topic':
                $action = $activity->activity_completed > 0 ? 'completed' : 'viewed';
                break;
            case 'quiz':
                $action = 'took';
                break;
            default:
                $action = 'accessed';
        }

        return sprintf('%s %s %s "%s"', 
            $activity->display_name, 
            $action, 
            $activity->activity_type, 
            $activity->post_title
        );
    }

    /**
     * Get system health metrics
     *
     * @since    1.0.0
     * @return   array   System health data
     */
    public static function get_system_health() {
        global $wpdb;

        try {
            // Database connection test
            $db_status = $wpdb->check_connection() ? 'healthy' : 'error';

            // LearnDash plugin status
            $learndash_status = function_exists('learndash_get_course_list') ? 'active' : 'inactive';

            // Recent error check (simplified)
            $recent_errors = get_option('ler_recent_errors', array());
            $error_count = count($recent_errors);

            // Data freshness check
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_activity'");
            
            if ($table_exists) {
                $last_activity = $wpdb->get_var("
                    SELECT MAX(activity_updated)
                    FROM {$wpdb->prefix}learndash_user_activity
                ");
                $data_freshness = $last_activity ? 
                    human_time_diff(strtotime($last_activity), current_time('timestamp')) . ' ago' :
                    'No recent activity';
            } else {
                $data_freshness = 'LearnDash activity table not found';
            }

            return array(
                'database_status' => $db_status,
                'learndash_status' => $learndash_status,
                'recent_errors' => $error_count,
                'data_freshness' => $data_freshness,
                'overall_status' => ($db_status === 'healthy' && $learndash_status === 'active' && $error_count === 0) ? 'healthy' : 'warning'
            );
            
        } catch (Exception $e) {
            error_log('LER System Health Error: ' . $e->getMessage());
            return array(
                'database_status' => 'error',
                'learndash_status' => 'unknown',
                'recent_errors' => 1,
                'data_freshness' => 'unknown',
                'overall_status' => 'error'
            );
        }
    }

    /**
     * Get count of xAPI statements from TinCanny reporting table
     *
     * @since    1.0.0
     * @return   int     Total number of xAPI statements
     */
    public static function get_xapi_statements_count() {
        global $wpdb;

        try {
            // Check if TinCanny reporting table exists
            $table_name = $wpdb->prefix . 'uotincan_reporting';
            $table_exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $table_name));
            
            if (!$table_exists) {
                return 0;
            }

            $count = $wpdb->get_var("SELECT COUNT(*) FROM {$table_name}");
            return (int) $count;
            
        } catch (Exception $e) {
            error_log('LER xAPI Statements Count Error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get activity heatmap data by hour and day of week
     *
     * @since    1.0.0
     * @return   array     Activity heatmap data
     */
    public static function get_activity_heatmap() {
        global $wpdb;

        try {
            // Check if learndash activity table exists
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_activity'");
            
            if (!$table_exists) {
                return array();
            }

            // Get activity data from the last 30 days, grouped by hour and day of week
            $activities = $wpdb->get_results("
                SELECT 
                    HOUR(activity_updated) as hour,
                    DAYOFWEEK(activity_updated) - 2 as day_of_week,
                    COUNT(*) as activity_count
                FROM {$wpdb->prefix}learndash_user_activity 
                WHERE activity_updated >= DATE_SUB(NOW(), INTERVAL 30 DAY)
                GROUP BY HOUR(activity_updated), DAYOFWEEK(activity_updated)
                ORDER BY day_of_week, hour
            ");

            $heatmap_data = array();
            $days = array('Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun');

            // Initialize all time slots with 0 activity
            for ($day = 0; $day < 7; $day++) {
                for ($hour = 0; $hour < 24; $hour++) {
                    $heatmap_data[] = array(
                        'day' => $day,
                        'hour' => $hour,
                        'activity' => 0,
                        'day_name' => $days[$day]
                    );
                }
            }

            // Fill in actual activity data
            foreach ($activities as $activity) {
                // MySQL DAYOFWEEK returns 1=Sunday, 2=Monday, etc.
                // We want 0=Monday, 1=Tuesday, etc.
                $day = $activity->day_of_week;
                if ($day < 0) $day = 6; // Sunday becomes 6
                if ($day > 6) $day = 0; // Handle edge case
                
                $hour = (int) $activity->hour;
                $count = (int) $activity->activity_count;

                // Find and update the corresponding slot
                foreach ($heatmap_data as &$slot) {
                    if ($slot['day'] === $day && $slot['hour'] === $hour) {
                        $slot['activity'] = $count;
                        break;
                    }
                }
            }

            return $heatmap_data;
            
        } catch (Exception $e) {
            error_log('LER Activity Heatmap Error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get enrollment trends data
     *
     * @since    1.0.0
     * @param    string $period      Time period (7d, 30d, 90d, 1y)
     * @param    string $start_date  Custom start date (Y-m-d format)
     * @param    string $end_date    Custom end date (Y-m-d format)
     * @return   array   Enrollment trends data
     */
    public static function get_enrollment_trends($period = '30d', $start_date = null, $end_date = null) {
        global $wpdb;

        try {
            // Determine date range
            if ($start_date && $end_date) {
                $start = $start_date . ' 00:00:00';
                $end = $end_date . ' 23:59:59';
            } else {
                $end = current_time('mysql');
                switch ($period) {
                    case '7d':
                        $start = date('Y-m-d H:i:s', current_time('timestamp') - (7 * 24 * 60 * 60));
                        break;
                    case '90d':
                        $start = date('Y-m-d H:i:s', current_time('timestamp') - (90 * 24 * 60 * 60));
                        break;
                    case '1y':
                        $start = date('Y-m-d H:i:s', current_time('timestamp') - (365 * 24 * 60 * 60));
                        break;
                    default: // 30d
                        $start = date('Y-m-d H:i:s', current_time('timestamp') - (30 * 24 * 60 * 60));
                        break;
                }
            }

            // Query enrollment data based on course access meta
            $enrollment_data = $wpdb->get_results($wpdb->prepare("
                SELECT 
                    DATE(FROM_UNIXTIME(meta_value)) as date,
                    COUNT(*) as enrollments
                FROM {$wpdb->usermeta} um
                WHERE um.meta_key LIKE 'course_%_access_from'
                AND um.meta_value > 0
                AND FROM_UNIXTIME(um.meta_value) >= %s
                AND FROM_UNIXTIME(um.meta_value) <= %s
                GROUP BY DATE(FROM_UNIXTIME(meta_value))
                ORDER BY date ASC
            ", $start, $end), ARRAY_A);

            // Debug logging
            if (WP_DEBUG) {
                error_log('LER Enrollment Trends Query - Start: ' . $start . ', End: ' . $end);
                error_log('LER Enrollment Trends Query - Results: ' . count($enrollment_data) . ' days found');
                if (!empty($enrollment_data)) {
                    error_log('LER Enrollment Trends Query - Sample data: ' . print_r(array_slice($enrollment_data, 0, 3), true));
                }
            }

            // Create complete date range with zero values for missing dates
            $date_range = array();
            $current = new DateTime($start);
            $end_date_obj = new DateTime($end);
            
            while ($current <= $end_date_obj) {
                $date_string = $current->format('Y-m-d');
                $date_range[$date_string] = array(
                    'date' => $date_string,
                    'enrollments' => 0
                );
                $current->add(new DateInterval('P1D'));
            }

            // Fill in actual enrollment data
            foreach ($enrollment_data as $row) {
                if (isset($date_range[$row['date']])) {
                    $date_range[$row['date']]['enrollments'] = (int) $row['enrollments'];
                }
            }

            $result = array_values($date_range);
            
            // Debug logging for final result
            if (WP_DEBUG) {
                error_log('LER Enrollment Trends Final Result - Count: ' . count($result));
                if (!empty($result)) {
                    error_log('LER Enrollment Trends Final Result - Sample: ' . print_r(array_slice($result, 0, 3), true));
                }
            }

            return $result;
            
        } catch (Exception $e) {
            error_log('LER Enrollment Trends Error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get learners distribution by country
     *
     * @since    1.0.0
     * @param    string $period  Time period (7d, 30d, 90d, all)
     * @return   array           Country distribution data
     */
    public static function get_learners_by_country($period = '30d') {
        global $wpdb;

        try {
            // Determine date range
            $date_condition = '';
            if ($period !== 'all') {
                switch ($period) {
                    case '7d':
                        $days = 7;
                        break;
                    case '90d':
                        $days = 90;
                        break;
                    default: // 30d
                        $days = 30;
                        break;
                }
                $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
                $date_condition = "AND u.user_registered >= '{$cutoff_date}'";
            }

            // Get user country data from various possible sources
            $query = "
                SELECT 
                    u.ID as user_id,
                    u.display_name,
                    u.user_registered,
                    COALESCE(
                        um_country.meta_value,
                        um_billing_country.meta_value,
                        um_shipping_country.meta_value,
                        um_location.meta_value,
                        um_country_code.meta_value,
                        'Unknown'
                    ) as country_code,
                    COALESCE(
                        um_country_name.meta_value,
                        um_country.meta_value,
                        um_billing_country.meta_value,
                        'Unknown'
                    ) as country_name
                FROM {$wpdb->users} u
                LEFT JOIN {$wpdb->usermeta} um_country ON um_country.user_id = u.ID 
                    AND um_country.meta_key IN ('country', 'user_country')
                LEFT JOIN {$wpdb->usermeta} um_billing_country ON um_billing_country.user_id = u.ID 
                    AND um_billing_country.meta_key = 'billing_country'
                LEFT JOIN {$wpdb->usermeta} um_shipping_country ON um_shipping_country.user_id = u.ID 
                    AND um_shipping_country.meta_key = 'shipping_country'
                LEFT JOIN {$wpdb->usermeta} um_location ON um_location.user_id = u.ID 
                    AND um_location.meta_key IN ('location', 'user_location')
                LEFT JOIN {$wpdb->usermeta} um_country_code ON um_country_code.user_id = u.ID 
                    AND um_country_code.meta_key = 'country_code'
                LEFT JOIN {$wpdb->usermeta} um_country_name ON um_country_name.user_id = u.ID 
                    AND um_country_name.meta_key = 'country_name'
                WHERE u.user_status = 0
                {$date_condition}
                ORDER BY u.user_registered DESC
            ";

            $country_data = $wpdb->get_results($query);

            // Process and group by country
            $countries = array();
            $country_names = array(
                'US' => 'United States',
                'CA' => 'Canada',
                'GB' => 'United Kingdom',
                'AU' => 'Australia',
                'DE' => 'Germany',
                'FR' => 'France',
                'IT' => 'Italy',
                'ES' => 'Spain',
                'NL' => 'Netherlands',
                'BE' => 'Belgium',
                'SE' => 'Sweden',
                'NO' => 'Norway',
                'DK' => 'Denmark',
                'FI' => 'Finland',
                'CH' => 'Switzerland',
                'AT' => 'Austria',
                'IE' => 'Ireland',
                'PT' => 'Portugal',
                'GR' => 'Greece',
                'PL' => 'Poland',
                'CZ' => 'Czech Republic',
                'HU' => 'Hungary',
                'RO' => 'Romania',
                'BG' => 'Bulgaria',
                'HR' => 'Croatia',
                'SI' => 'Slovenia',
                'SK' => 'Slovakia',
                'LT' => 'Lithuania',
                'LV' => 'Latvia',
                'EE' => 'Estonia',
                'IN' => 'India',
                'CN' => 'China',
                'JP' => 'Japan',
                'KR' => 'South Korea',
                'BR' => 'Brazil',
                'MX' => 'Mexico',
                'AR' => 'Argentina',
                'CL' => 'Chile',
                'CO' => 'Colombia',
                'PE' => 'Peru',
                'ZA' => 'South Africa',
                'EG' => 'Egypt',
                'NG' => 'Nigeria',
                'KE' => 'Kenya',
                'MA' => 'Morocco',
                'TN' => 'Tunisia',
                'DZ' => 'Algeria',
                'Unknown' => 'Unknown'
            );

            foreach ($country_data as $user) {
                $country_code = strtoupper(trim($user->country_code));
                
                // Normalize country code
                if (strlen($country_code) > 2) {
                    // If it's a country name, try to map to code
                    $country_name = $user->country_code;
                    $country_code = array_search($country_name, $country_names);
                    if (!$country_code) {
                        $country_code = 'Unknown';
                    }
                }

                if (empty($country_code) || $country_code === '') {
                    $country_code = 'Unknown';
                }

                if (!isset($countries[$country_code])) {
                    $countries[$country_code] = array(
                        'code' => $country_code,
                        'name' => isset($country_names[$country_code]) ? $country_names[$country_code] : $country_code,
                        'count' => 0,
                        'users' => array()
                    );
                }

                $countries[$country_code]['count']++;
                $countries[$country_code]['users'][] = array(
                    'id' => $user->user_id,
                    'name' => $user->display_name,
                    'registered' => $user->user_registered
                );
            }

            // Sort countries by count
            uasort($countries, function($a, $b) {
                return $b['count'] - $a['count'];
            });

            // Calculate percentages
            $total_users = array_sum(array_column($countries, 'count'));
            foreach ($countries as &$country) {
                $country['percentage'] = $total_users > 0 ? round(($country['count'] / $total_users) * 100, 1) : 0;
            }

            $top_countries = array_slice($countries, 0, 10, true);
            $total_countries = count(array_filter($countries, function($c) { return $c['code'] !== 'Unknown'; }));
            $top_country = !empty($countries) ? reset($countries) : null;

            return array(
                'countries' => $top_countries,
                'all_countries' => $countries,
                'total_countries' => $total_countries,
                'total_users' => $total_users,
                'top_country' => $top_country,
                'period' => $period
            );

        } catch (Exception $e) {
            error_log('LER Country Distribution Error: ' . $e->getMessage());
            return array(
                'countries' => array(),
                'all_countries' => array(),
                'total_countries' => 0,
                'total_users' => 0,
                'top_country' => null,
                'period' => $period
            );
        }
    }
}
