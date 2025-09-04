<?php

/**
 * Real-time Learner Query Class for LER plugin (inspired by Users Insights approach)
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/query
 */
class LER_Learner_Query extends LER_Query_Builder {

    /**
     * Get learners with real-time data
     *
     * @since    1.0.0
     * @param    array  $default_fields  Fields to select
     * @return   array                   Array of learner objects
     */
    public function get_learners($default_fields = null) {
        global $wpdb;

        $this->build_query($default_fields);
        
        $start_time = microtime(true);
        $results = $wpdb->get_results($this->query);
        $total = $wpdb->get_var('SELECT FOUND_ROWS()');
        $query_time = microtime(true) - $start_time;

        if ($wpdb->last_error) {
            return new WP_Error('ler_db_error', __('Database error', 'learndash-enhanced-reporting'), $wpdb->last_error);
        }

        $learners = array();
        foreach ($results as $result) {
            $learners[] = new LER_Learner($result);
        }

        return array(
            'learners' => $learners,
            'total' => intval($total),
            'query_time' => round($query_time, 4),
            'query' => $this->query
        );
    }

    /**
     * Get learner detail data using real-time approach
     *
     * @since    1.0.0
     * @param    int    $user_id            User ID
     * @param    bool   $include_historical Whether to include historical data
     * @return   array                      Learner detail data
     */
    public function get_learner($user_id, $include_historical = false) {
        // Get basic user data
        $user = get_user_by('id', $user_id);
        if (!$user) {
            return null;
        }

        // Use real-time data helper for accurate metrics
        $learner_data = array(
            'ID' => $user->ID,
            'display_name' => $user->display_name,
            'user_email' => $user->user_email,
            'user_registered' => $user->user_registered,
            'enrolled_courses' => LER_Realtime_Data_Helper::get_user_enrolled_courses_count($user->ID),
            'completed_courses' => LER_Realtime_Data_Helper::get_user_completed_courses_count($user->ID),
            'completion_rate' => LER_Realtime_Data_Helper::get_user_completion_rate($user->ID),
            'total_time_spent' => LER_Realtime_Data_Helper::get_user_total_time_spent($user->ID),
            'avg_quiz_score' => LER_Realtime_Data_Helper::get_user_avg_quiz_score($user->ID),
            'last_login' => LER_Realtime_Data_Helper::get_user_last_login($user->ID),
            'last_course_access' => LER_Realtime_Data_Helper::get_user_last_course_access($user->ID),
            'quiz_attempts' => LER_Realtime_Data_Helper::get_user_quiz_attempts($user->ID)
        );

        // Add historical data if requested
        if ($include_historical) {
            $learner_data['historical_data'] = array(
                'enrollment_history' => LER_Historical_Data_Helper::get_user_enrollment_history($user->ID, 30),
                'completion_history' => LER_Historical_Data_Helper::get_user_completion_history($user->ID, 30),
                'activity_timeline' => LER_Historical_Data_Helper::get_user_activity_timeline($user->ID, 30),
                'progress_trends' => LER_Historical_Data_Helper::get_learner_progress_trends($user->ID, 30),
                'quiz_performance_history' => LER_Historical_Data_Helper::get_quiz_performance_history($user->ID, 30)
            );
        }

        return $learner_data;
    }

    /**
     * Override set_query_select for learner-specific fields
     */
    protected function set_query_select($default_fields = null) {
        if (!$default_fields) {
            $default_fields = array(
                'ID', 'username', 'email', 'name', 'registered',
                'courses_enrolled', 'courses_completed', 'completion_rate',
                'last_login', 'total_time_spent', 'avg_quiz_score',
                'last_course_access'
            );
        }
        
        parent::set_query_select($default_fields);
    }

    /**
     * Override get_custom_select for learner-specific calculations
     */
    protected function get_custom_select($field) {
        global $wpdb;
        
        switch ($field) {
            case 'courses_enrolled':
                return "COUNT(DISTINCT ca.course_id)";
                
            case 'courses_completed':
                return "COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END)";
                
            case 'completion_rate':
                return "CASE WHEN COUNT(DISTINCT ca.course_id) > 0 THEN ROUND((COUNT(DISTINCT CASE WHEN ca.status = 'completed' THEN ca.course_id END) / COUNT(DISTINCT ca.course_id)) * 100, 1) ELSE 0 END";
                
            case 'avg_quiz_score':
                return "AVG(CASE WHEN qa.percentage IS NOT NULL THEN qa.percentage END)";
                
            case 'total_time_spent':
                return "SUM(CASE WHEN ca.time_spent_minutes IS NOT NULL THEN ca.time_spent_minutes ELSE 0 END)";
                
            case 'last_course_access':
                return "MAX(ca.last_access_date)";
                
            case 'session_count':
                return "COUNT(DISTINCT us.session_id)";
                
            case 'avg_session_duration':
                return "AVG(CASE WHEN us.duration_minutes > 0 THEN us.duration_minutes END)";
                
            case 'learndash_points':
                // Get points from LearnDash user activity using activity_completed timestamp (completion indicator)
                return "SUM(CASE WHEN lda.activity_type = 'course' AND lda.activity_completed > 0 THEN 100 WHEN lda.activity_type = 'lesson' AND lda.activity_completed > 0 THEN 10 WHEN lda.activity_type = 'topic' AND lda.activity_completed > 0 THEN 5 ELSE 0 END)";
                
            case 'lessons_completed':
                return "COUNT(DISTINCT CASE WHEN lda.activity_type = 'lesson' AND lda.activity_completed > 0 THEN lda.post_id END)";
                
            case 'topics_completed':
                return "COUNT(DISTINCT CASE WHEN lda.activity_type = 'topic' AND lda.activity_completed > 0 THEN lda.post_id END)";
                
            default:
                return parent::get_custom_select($field);
        }
    }

    /**
     * Add learner-specific filters
     */
    protected function set_filters() {
        parent::set_filters();
        
        // Add user ID filter if specified
        if (!empty($this->args['include'])) {
            global $wpdb;
            $user_ids = array_map('intval', $this->args['include']);
            $user_ids_str = implode(',', $user_ids);
            $this->query_where .= " AND {$wpdb->users}.ID IN ($user_ids_str)";
        }

        // Add exclude users filter
        if (!empty($this->args['exclude'])) {
            global $wpdb;
            $exclude_ids = array_map('intval', $this->args['exclude']);
            $exclude_ids_str = implode(',', $exclude_ids);
            $this->query_where .= " AND {$wpdb->users}.ID NOT IN ($exclude_ids_str)";
        }

        // Add role filter
        if (!empty($this->args['role'])) {
            global $wpdb;
            $this->query_joins .= $wpdb->prepare(" INNER JOIN {$wpdb->usermeta} role_meta ON {$wpdb->users}.ID = role_meta.user_id AND role_meta.meta_key = %s AND role_meta.meta_value LIKE %s", 
                $wpdb->prefix . 'capabilities', '%"' . $this->args['role'] . '"%');
        }

        // Add date range filter
        if (!empty($this->args['date_query'])) {
            $date_query = $this->args['date_query'];
            if (isset($date_query['after']) || isset($date_query['before'])) {
                global $wpdb;
                
                if (isset($date_query['after'])) {
                    $this->query_where .= $wpdb->prepare(" AND {$wpdb->users}.user_registered >= %s", $date_query['after']);
                }
                
                if (isset($date_query['before'])) {
                    $this->query_where .= $wpdb->prepare(" AND {$wpdb->users}.user_registered <= %s", $date_query['before']);
                }
            }
        }
    }

    /**
     * Count total learners matching filters
     *
     * @since    1.0.0
     * @param    array  $filters  Filter parameters
     * @return   int               Total count of learners
     */
    public function count_learners($filters = array()) {
        global $wpdb;

        try {
            // Build base query for counting
            $count_query = "
                SELECT COUNT(DISTINCT {$wpdb->users}.ID)
                FROM {$wpdb->users}
                LEFT JOIN {$wpdb->usermeta} AS enrolled_meta ON (
                    {$wpdb->users}.ID = enrolled_meta.user_id 
                    AND enrolled_meta.meta_key LIKE 'course_%_access_from'
                )
                WHERE 1=1
                AND enrolled_meta.meta_value IS NOT NULL
            ";

            // Apply filters if provided
            if (!empty($filters['search'])) {
                $search = '%' . $wpdb->esc_like($filters['search']) . '%';
                $count_query .= $wpdb->prepare(" AND (
                    {$wpdb->users}.display_name LIKE %s OR
                    {$wpdb->users}.user_email LIKE %s OR
                    {$wpdb->users}.user_login LIKE %s
                )", $search, $search, $search);
            }

            if (!empty($filters['course_id'])) {
                $course_id = intval($filters['course_id']);
                $count_query .= $wpdb->prepare(" AND enrolled_meta.meta_key = %s", 'course_' . $course_id . '_access_from');
            }

            // Date range filter
            if (!empty($filters['date_range']) && $filters['date_range'] !== 'all') {
                $days = $this->get_days_from_range($filters['date_range']);
                if ($days > 0) {
                    $count_query .= $wpdb->prepare(" AND {$wpdb->users}.user_registered >= DATE_SUB(NOW(), INTERVAL %d DAY)", $days);
                }
            }

            $total_count = $wpdb->get_var($count_query);
            return intval($total_count);

        } catch (Exception $e) {
            error_log('LER Learner Query count_learners error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Helper function to convert date range to days
     *
     * @param    string $range  Date range string
     * @return   int            Number of days
     */
    private function get_days_from_range($range) {
        switch ($range) {
            case '7days':
                return 7;
            case '30days':
                return 30;
            case '90days':
                return 90;
            case '1year':
                return 365;
            default:
                return 0;
        }
    }
}
