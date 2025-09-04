<?php

/**
 * Course Analytics Class
 *
 * @link       https://yoursite.com
 * @since      1.0.0
 *
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Course_Analytics {

    /**
     * Get paginated list of courses with analytics data
     *
     * @since    1.0.0
     * @param    array  $args    Query arguments
     * @return   array  Array of courses data
     */
    public function get_courses($args = array()) {
        global $wpdb;

        // Default arguments
        $defaults = array(
            'page' => 1,
            'per_page' => 20,
            'search' => '',
            'category' => '',
            'status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC'
        );
        $args = wp_parse_args($args, $defaults);

        // Calculate offset
        $offset = ($args['page'] - 1) * $args['per_page'];

        // Build WHERE clause
        $where_conditions = array("p.post_type = 'sfwd-courses'");
        $where_params = array();

        // Search filter
        if (!empty($args['search'])) {
            $where_conditions[] = "(p.post_title LIKE %s OR p.post_content LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_params[] = $search_term;
            $where_params[] = $search_term;
        }

        // Status filter
        if (!empty($args['status'])) {
            $where_conditions[] = "p.post_status = %s";
            $where_params[] = $args['status'];
        }

        // Category filter
        if (!empty($args['category'])) {
            $where_conditions[] = "EXISTS (
                SELECT 1 FROM {$wpdb->term_relationships} tr
                INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
                WHERE tr.object_id = p.ID
                AND tt.taxonomy = 'ld_course_category'
                AND t.slug = %s
            )";
            $where_params[] = $args['category'];
        }

        $where_clause = implode(' AND ', $where_conditions);

        // Build ORDER BY clause
        $order_by = 'p.post_title ASC'; // Default
        switch ($args['orderby']) {
            case 'date':
                $order_by = "p.post_date {$args['order']}";
                break;
            case 'enrollments':
                $order_by = "total_enrollments {$args['order']}";
                break;
            case 'completion_rate':
                $order_by = "completion_rate {$args['order']}";
                break;
        }

        // Main query using real LearnDash data
        $query = "
            SELECT
                p.ID,
                p.post_title,
                p.post_date,
                p.post_status,
                p.post_excerpt,
                enrollments.total_enrollments,
                COALESCE(completions.total_completions, 0) as total_completions,
                CASE
                    WHEN enrollments.total_enrollments > 0 THEN ROUND((COALESCE(completions.total_completions, 0) / enrollments.total_enrollments) * 100, 1)
                    ELSE 0
                END as completion_rate,
                COALESCE(progress.avg_progress, 0) as avg_progress
            FROM {$wpdb->posts} p
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_access_from', 1) as course_id,
                    COUNT(*) as total_enrollments
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%%_access_from'
                GROUP BY course_id
            ) enrollments ON p.ID = enrollments.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING(meta_key, 18) as course_id,
                    COUNT(*) as total_completions
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%%'
                GROUP BY course_id
            ) completions ON p.ID = completions.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_progress', 1) as course_id,
                    AVG(CAST(meta_value AS DECIMAL(5,2))) as avg_progress
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%%_progress'
                AND meta_value != ''
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY course_id
            ) progress ON p.ID = progress.course_id
            WHERE {$where_clause}
            ORDER BY {$order_by}
            LIMIT %d OFFSET %d
        ";
        $all_params = array_merge($where_params, array($args['per_page'], $offset));
        $courses = $wpdb->get_results($wpdb->prepare($query, $all_params));

        // Get total count for pagination
        $count_query = "
            SELECT COUNT(*)
            FROM {$wpdb->posts} p
            WHERE {$where_clause}
        ";
        $total_courses = $wpdb->get_var($wpdb->prepare($count_query, $where_params));

        // Format results
        $formatted_courses = array();
        foreach ($courses as $course) {
            $formatted_courses[] = array(
                'id' => intval($course->ID),
                'title' => $course->post_title,
                'date' => $course->post_date,
                'status' => $course->post_status,
                'excerpt' => $course->post_excerpt,
                'total_enrollments' => intval($course->total_enrollments) ?: 0,
                'total_completions' => intval($course->total_completions),
                'completion_rate' => floatval($course->completion_rate),
                'avg_progress' => round(floatval($course->avg_progress), 1)
            );
        }

        return array(
            'courses' => $formatted_courses,
            'pagination' => array(
                'total' => intval($total_courses),
                'per_page' => $args['per_page'],
                'current_page' => $args['page'],
                'total_pages' => ceil($total_courses / $args['per_page'])
            )
        );
    }

    /**
     * Get enrollment funnel data
     *
     * @since    1.0.0
     * @return   array  Enrollment funnel data
     */
    public function get_enrollment_funnel() {
        global $wpdb;

        // Get total enrolled users across all courses
        $total_enrolled = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_access_from'
        ");

        // Get users who started (have progress > 0)
        $total_started = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_progress'
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
        ");

        // Get users in progress (0 < progress < 100)
        $total_in_progress = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_progress'
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
            AND CAST(meta_value AS DECIMAL(5,2)) < 100
        ");

        // Get completed users
        $total_completed = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_completed_%'
        ");

        return array(
            'labels' => ['Enrolled', 'Started', 'In Progress', 'Completed'],
            'data' => [
                intval($total_enrolled) ?: 0,
                intval($total_started) ?: 0,
                intval($total_in_progress) ?: 0,
                intval($total_completed) ?: 0
            ],
            'percentages' => array(
                'started' => $total_enrolled > 0 ? round(($total_started / $total_enrolled) * 100, 1) : 0,
                'in_progress' => $total_enrolled > 0 ? round(($total_in_progress / $total_enrolled) * 100, 1) : 0,
                'completed' => $total_enrolled > 0 ? round(($total_completed / $total_enrolled) * 100, 1) : 0
            )
        );
    }

    /**
     * Get completion analysis data
     *
     * @since    1.0.0
     * @return   array  Completion analysis data
     */
    public function get_completion_analysis() {
        global $wpdb;

        // Get completion rates by course
        $completion_by_course = $wpdb->get_results("
            SELECT 
                p.ID as course_id,
                p.post_title as course_title,
                enrollments.total_enrollments,
                COALESCE(completions.total_completions, 0) as total_completions,
                CASE
                    WHEN enrollments.total_enrollments > 0 THEN ROUND((COALESCE(completions.total_completions, 0) / enrollments.total_enrollments) * 100, 1)
                    ELSE 0
                END as completion_rate
            FROM {$wpdb->posts} p
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_access_from', 1) as course_id,
                    COUNT(*) as total_enrollments
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY course_id
            ) enrollments ON p.ID = enrollments.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING(meta_key, 18) as course_id,
                    COUNT(*) as total_completions
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY course_id
            ) completions ON p.ID = completions.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            AND enrollments.total_enrollments > 0
            ORDER BY completion_rate DESC
            LIMIT 10
        ");

        // Get completion trends over time (last 30 days)
        $completion_trends = $wpdb->get_results("
            SELECT 
                DATE(FROM_UNIXTIME(meta_value)) as completion_date,
                COUNT(*) as completions
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_completed_%'
            AND FROM_UNIXTIME(meta_value) >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(FROM_UNIXTIME(meta_value))
            ORDER BY completion_date ASC
        ");

        // Get average completion time by course
        $completion_times = $wpdb->get_results("
            SELECT 
                p.post_title as course_title,
                AVG(DATEDIFF(FROM_UNIXTIME(completed.meta_value), FROM_UNIXTIME(enrolled.meta_value))) as avg_days_to_complete
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->usermeta} enrolled ON enrolled.meta_key = CONCAT('course_', p.ID, '_access_from')
            INNER JOIN {$wpdb->usermeta} completed ON completed.meta_key = CONCAT('course_completed_', p.ID)
                AND completed.user_id = enrolled.user_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title
            HAVING avg_days_to_complete > 0
            ORDER BY avg_days_to_complete ASC
            LIMIT 10
        ");

        return array(
            'completion_by_course' => $completion_by_course,
            'completion_trends' => $completion_trends,
            'completion_times' => $completion_times
        );
    }

    /**
     * Get drop-off points analysis
     *
     * @since    1.0.0
     * @return   array  Drop-off analysis data
     */
    public function get_dropoff_analysis() {
        global $wpdb;

        // Get progress distribution across all courses
        $progress_distribution = $wpdb->get_results("
            SELECT
                CASE
                    WHEN CAST(meta_value AS DECIMAL(5,2)) = 0 THEN '0%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 1 AND 10 THEN '1-10%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 11 AND 25 THEN '11-25%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 26 AND 50 THEN '26-50%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 51 AND 75 THEN '51-75%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 76 AND 90 THEN '76-90%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 91 AND 99 THEN '91-99%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) = 100 THEN '100%'
                    ELSE '0%'
                END as progress_range,
                COUNT(*) as learner_count
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_progress'
            AND meta_value != ''
            GROUP BY progress_range
            ORDER BY
                CASE progress_range
                    WHEN '0%' THEN 1
                    WHEN '1-10%' THEN 2
                    WHEN '11-25%' THEN 3
                    WHEN '26-50%' THEN 4
                    WHEN '51-75%' THEN 5
                    WHEN '76-90%' THEN 6
                    WHEN '91-99%' THEN 7
                    WHEN '100%' THEN 8
                END
        ");

        // Get courses with highest drop-off rates
        $high_dropoff_courses = $wpdb->get_results("
            SELECT 
                p.post_title as course_title,
                enrollments.total_enrollments,
                COALESCE(started.started_count, 0) as started_count,
                COALESCE(completed.completed_count, 0) as completed_count,
                CASE
                    WHEN enrollments.total_enrollments > 0 THEN ROUND(((enrollments.total_enrollments - COALESCE(started.started_count, 0)) / enrollments.total_enrollments) * 100, 1)
                    ELSE 0
                END as early_dropoff_rate,
                CASE
                    WHEN COALESCE(started.started_count, 0) > 0 THEN ROUND(((COALESCE(started.started_count, 0) - COALESCE(completed.completed_count, 0)) / COALESCE(started.started_count, 0)) * 100, 1)
                    ELSE 0
                END as mid_dropoff_rate
            FROM {$wpdb->posts} p
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_access_from', 1) as course_id,
                    COUNT(*) as total_enrollments
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY course_id
            ) enrollments ON p.ID = enrollments.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_progress', 1) as course_id,
                    COUNT(*) as started_count
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_progress'
                AND CAST(meta_value AS DECIMAL(5,2)) > 0
                GROUP BY course_id
            ) started ON p.ID = started.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING(meta_key, 18) as course_id,
                    COUNT(*) as completed_count
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY course_id
            ) completed ON p.ID = completed.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            AND enrollments.total_enrollments > 0
            ORDER BY early_dropoff_rate DESC
            LIMIT 10
        ");

        // Get common drop-off points by lesson/topic
        $lesson_dropoffs = $wpdb->get_results("
            SELECT 
                p.post_title as lesson_title,
                course.post_title as course_title,
                COUNT(DISTINCT ua.user_id) as students_reached,
                COUNT(DISTINCT CASE WHEN ua.activity_completed IS NOT NULL THEN ua.user_id END) as students_completed,
                CASE
                    WHEN COUNT(DISTINCT ua.user_id) > 0 THEN ROUND((COUNT(DISTINCT CASE WHEN ua.activity_completed IS NULL THEN ua.user_id END) / COUNT(DISTINCT ua.user_id)) * 100, 1)
                    ELSE 0
                END as dropoff_rate
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = 'course_id'
            INNER JOIN {$wpdb->posts} course ON pm.meta_value = course.ID
            LEFT JOIN {$wpdb->prefix}learndash_user_activity ua ON p.ID = ua.post_id
            WHERE p.post_type IN ('sfwd-lessons', 'sfwd-topic')
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title, course.post_title
            HAVING students_reached > 5
            ORDER BY dropoff_rate DESC
            LIMIT 15
        ");

        return array(
            'progress_distribution' => $progress_distribution,
            'high_dropoff_courses' => $high_dropoff_courses,
            'lesson_dropoffs' => $lesson_dropoffs
        );
    }

    /**
     * Get course leaderboard data
     *
     * @since    1.0.0
     * @param    array  $args    Query arguments
     * @return   array  Leaderboard data
     */
    public function get_course_leaderboard($args = array()) {
        global $wpdb;

        $defaults = array(
            'course_id' => '',
            'group_id' => '',
            'date_range' => '30d',
            'limit' => 50,
            'orderby' => 'points',
            'order' => 'DESC'
        );
        $args = wp_parse_args($args, $defaults);

        // Build WHERE conditions
        $where_conditions = array();
        $where_params = array();

        if (!empty($args['course_id'])) {
            $where_conditions[] = "course_progress.course_id = %d";
            $where_params[] = $args['course_id'];
        }

        // Date range filter
        $date_condition = "";
        if ($args['date_range'] !== 'all') {
            $days = $this->get_days_from_period($args['date_range']);
            $date_condition = "AND course_progress.enrollment_date >= DATE_SUB(NOW(), INTERVAL {$days} DAY)";
        }

        $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

        // Get top performers with comprehensive data
        $query = "
            SELECT 
                u.ID as user_id,
                u.display_name,
                u.user_login,
                u.user_email,
                course_progress.course_id,
                course_progress.course_title,
                course_progress.completion_percentage,
                course_progress.enrollment_date,
                course_progress.completion_date,
                course_progress.time_spent_minutes,
                COALESCE(quiz_scores.avg_score, 0) as avg_quiz_score,
                COALESCE(quiz_scores.quiz_attempts, 0) as total_quiz_attempts,
                COALESCE(assignments.assignments_submitted, 0) as assignments_submitted,
                COALESCE(lessons.lessons_completed, 0) as lessons_completed,
                COALESCE(badges.badges_earned, 0) as badges_earned,
                COALESCE(points.total_points, 0) as total_points,
                CASE
                    WHEN course_progress.completion_date IS NOT NULL THEN 'Completed'
                    WHEN course_progress.completion_percentage > 0 THEN 'In Progress'
                    ELSE 'Not Started'
                END as status,
                CASE
                    WHEN course_progress.completion_date IS NOT NULL AND course_progress.enrollment_date IS NOT NULL 
                    THEN DATEDIFF(course_progress.completion_date, course_progress.enrollment_date)
                    ELSE NULL
                END as days_to_complete
            FROM {$wpdb->users} u
            INNER JOIN (
                SELECT 
                    enrolled.user_id,
                    enrolled.course_id,
                    p.post_title as course_title,
                    COALESCE(CAST(progress.meta_value AS DECIMAL(5,2)), 0) as completion_percentage,
                    FROM_UNIXTIME(enrolled.meta_value) as enrollment_date,
                    FROM_UNIXTIME(completed.meta_value) as completion_date,
                    COALESCE(time_spent.total_minutes, 0) as time_spent_minutes
                FROM {$wpdb->usermeta} enrolled
                INNER JOIN {$wpdb->posts} p ON enrolled.meta_key = CONCAT('course_', p.ID, '_access_from')
                LEFT JOIN {$wpdb->usermeta} progress ON progress.user_id = enrolled.user_id 
                    AND progress.meta_key = CONCAT('course_', p.ID, '_progress')
                LEFT JOIN {$wpdb->usermeta} completed ON completed.user_id = enrolled.user_id 
                    AND completed.meta_key = CONCAT('course_completed_', p.ID)
                LEFT JOIN (
                    SELECT 
                        user_id,
                        course_id,
                        SUM(CASE 
                            WHEN activity_completed IS NOT NULL AND activity_started IS NOT NULL 
                            THEN TIMESTAMPDIFF(MINUTE, activity_started, activity_completed)
                            ELSE 0
                        END) as total_minutes
                    FROM {$wpdb->prefix}learndash_user_activity
                    WHERE activity_type IN ('lesson', 'topic', 'course')
                    GROUP BY user_id, course_id
                ) time_spent ON time_spent.user_id = enrolled.user_id AND time_spent.course_id = p.ID
                WHERE enrolled.meta_key LIKE 'course_%_access_from'
                AND p.post_type = 'sfwd-courses'
                AND p.post_status = 'publish'
            ) course_progress ON u.ID = course_progress.user_id
            LEFT JOIN (
                SELECT 
                    um.user_id,
                    course_meta.meta_value as course_id,
                    AVG(CAST(um.meta_value AS DECIMAL(5,2))) as avg_score,
                    COUNT(*) as quiz_attempts
                FROM {$wpdb->usermeta} um
                INNER JOIN {$wpdb->posts} quiz ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 5), '_score', 1) = quiz.ID
                INNER JOIN {$wpdb->postmeta} course_meta ON quiz.ID = course_meta.post_id AND course_meta.meta_key = 'course_id'
                WHERE um.meta_key LIKE 'quiz_%_score'
                AND um.meta_value != ''
                AND CAST(um.meta_value AS DECIMAL(5,2)) >= 0
                GROUP BY um.user_id, course_meta.meta_value
            ) quiz_scores ON u.ID = quiz_scores.user_id AND course_progress.course_id = quiz_scores.course_id
            LEFT JOIN (
                SELECT 
                    ua.user_id,
                    ua.course_id,
                    COUNT(DISTINCT ua.post_id) as assignments_submitted
                FROM {$wpdb->prefix}learndash_user_activity ua
                INNER JOIN {$wpdb->posts} p ON ua.post_id = p.ID
                WHERE ua.activity_type = 'assignment'
                AND ua.activity_completed IS NOT NULL
                AND p.post_type = 'sfwd-assignment'
                GROUP BY ua.user_id, ua.course_id
            ) assignments ON u.ID = assignments.user_id AND course_progress.course_id = assignments.course_id
            LEFT JOIN (
                SELECT 
                    ua.user_id,
                    ua.course_id,
                    COUNT(DISTINCT ua.post_id) as lessons_completed
                FROM {$wpdb->prefix}learndash_user_activity ua
                INNER JOIN {$wpdb->posts} p ON ua.post_id = p.ID
                WHERE ua.activity_type IN ('lesson', 'topic')
                AND ua.activity_completed IS NOT NULL
                AND p.post_type IN ('sfwd-lessons', 'sfwd-topic')
                GROUP BY ua.user_id, ua.course_id
            ) lessons ON u.ID = lessons.user_id AND course_progress.course_id = lessons.course_id
            LEFT JOIN (
                SELECT 
                    user_id,
                    COUNT(*) as badges_earned
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'gamipress_%_earned'
                OR meta_key LIKE 'badgeos_%'
                GROUP BY user_id
            ) badges ON u.ID = badges.user_id
            LEFT JOIN (
                SELECT 
                    user_id,
                    SUM(CAST(meta_value AS SIGNED)) as total_points
                FROM {$wpdb->usermeta}
                WHERE meta_key IN ('gamipress_points', 'mycred_default', 'points_balance')
                AND meta_value != ''
                GROUP BY user_id
            ) points ON u.ID = points.user_id
            {$where_clause}
            {$date_condition}
            ORDER BY 
                CASE WHEN '{$args['orderby']}' = 'points' THEN COALESCE(points.total_points, 0) END {$args['order']},
                CASE WHEN '{$args['orderby']}' = 'completion' THEN course_progress.completion_percentage END {$args['order']},
                CASE WHEN '{$args['orderby']}' = 'time' THEN course_progress.time_spent_minutes END {$args['order']},
                CASE WHEN '{$args['orderby']}' = 'score' THEN COALESCE(quiz_scores.avg_score, 0) END {$args['order']},
                course_progress.completion_percentage DESC,
                COALESCE(points.total_points, 0) DESC
            LIMIT %d
        ";

        $all_params = array_merge($where_params, array($args['limit']));
        $leaderboard = $wpdb->get_results($wpdb->prepare($query, $all_params));

        // Get course rankings
        $course_rankings = $this->get_course_rankings();

        // Get engagement statistics
        $engagement_stats = $this->get_engagement_statistics($args['course_id']);

        return array(
            'top_performers' => $leaderboard,
            'course_rankings' => $course_rankings,
            'engagement_stats' => $engagement_stats,
            'filters' => array(
                'course_id' => $args['course_id'],
                'date_range' => $args['date_range'],
                'orderby' => $args['orderby']
            )
        );
    }

    /**
     * Get course rankings
     *
     * @since    1.0.0
     * @return   array  Course rankings data
     */
    public function get_course_rankings() {
        global $wpdb;

        return $wpdb->get_results("
            SELECT 
                p.ID as course_id,
                p.post_title as course_title,
                enrollments.total_enrollments,
                COALESCE(completions.total_completions, 0) as total_completions,
                CASE
                    WHEN enrollments.total_enrollments > 0 THEN ROUND((COALESCE(completions.total_completions, 0) / enrollments.total_enrollments) * 100, 1)
                    ELSE 0
                END as completion_rate,
                COALESCE(scores.avg_score, 0) as avg_performance_score,
                COALESCE(engagement.engagement_score, 0) as engagement_score,
                COALESCE(time_spent.avg_time_spent, 0) as avg_time_spent_hours
            FROM {$wpdb->posts} p
            LEFT JOIN (
                SELECT
                    SUBSTRING_INDEX(SUBSTRING(meta_key, 8), '_access_from', 1) as course_id,
                    COUNT(*) as total_enrollments
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_%_access_from'
                GROUP BY course_id
            ) enrollments ON p.ID = enrollments.course_id
            LEFT JOIN (
                SELECT
                    SUBSTRING(meta_key, 18) as course_id,
                    COUNT(*) as total_completions
                FROM {$wpdb->usermeta}
                WHERE meta_key LIKE 'course_completed_%'
                GROUP BY course_id
            ) completions ON p.ID = completions.course_id
            LEFT JOIN (
                SELECT 
                    course_meta.meta_value as course_id,
                    AVG(CAST(um.meta_value AS DECIMAL(5,2))) as avg_score
                FROM {$wpdb->usermeta} um
                INNER JOIN {$wpdb->posts} quiz ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 5), '_score', 1) = quiz.ID
                INNER JOIN {$wpdb->postmeta} course_meta ON quiz.ID = course_meta.post_id AND course_meta.meta_key = 'course_id'
                WHERE um.meta_key LIKE 'quiz_%_score'
                AND um.meta_value != ''
                AND CAST(um.meta_value AS DECIMAL(5,2)) >= 0
                GROUP BY course_meta.meta_value
            ) scores ON p.ID = scores.course_id
            LEFT JOIN (
                SELECT
                    course_id,
                    AVG(CAST(progress.meta_value AS DECIMAL(5,2))) as engagement_score
                FROM {$wpdb->usermeta} progress
                WHERE progress.meta_key LIKE 'course_%_progress'
                AND progress.meta_value != ''
                AND CAST(progress.meta_value AS DECIMAL(5,2)) > 0
                GROUP BY SUBSTRING_INDEX(SUBSTRING(progress.meta_key, 8), '_progress', 1)
            ) engagement ON p.ID = engagement.course_id
            LEFT JOIN (
                SELECT
                    course_id,
                    AVG(CASE
                        WHEN activity_completed IS NOT NULL AND activity_started IS NOT NULL
                        THEN TIMESTAMPDIFF(HOUR, activity_started, activity_completed)
                        ELSE 0
                    END) as avg_time_spent
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE activity_type IN ('lesson', 'topic', 'course')
                GROUP BY course_id
            ) time_spent ON p.ID = time_spent.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            AND enrollments.total_enrollments > 0
            ORDER BY completion_rate DESC, avg_performance_score DESC
            LIMIT 20
        ");
    }

    /**
     * Get engagement statistics
     *
     * @since    1.0.0
     * @param    int    $course_id    Course ID (optional)
     * @return   array  Engagement statistics
     */
    public function get_engagement_statistics($course_id = '') {
        global $wpdb;

        $course_condition = '';
        $params = array();
        
        if (!empty($course_id)) {
            $course_condition = "AND course_id = %d";
            $params[] = $course_id;
        }

        // Get forum activity if available
        $forum_activity = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id
            WHERE p.post_type = 'forum'
            AND pm.meta_key = 'course_id'
            {$course_condition}
        ", $params));

        // Get quiz attempts
        $quiz_attempts = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->posts} quiz ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 5), '_score', 1) = quiz.ID
            INNER JOIN {$wpdb->postmeta} course_meta ON quiz.ID = course_meta.post_id AND course_meta.meta_key = 'course_id'
            WHERE um.meta_key LIKE 'quiz_%_score'
            {$course_condition}
        ", $params));

        // Get lesson completions
        $lesson_completions = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->prefix}learndash_user_activity ua
            WHERE ua.activity_type IN ('lesson', 'topic')
            AND ua.activity_completed IS NOT NULL
            {$course_condition}
        ", $params));

        return array(
            'forum_posts' => intval($forum_activity),
            'quiz_attempts' => intval($quiz_attempts),
            'lesson_completions' => intval($lesson_completions),
            'total_interactions' => intval($forum_activity) + intval($quiz_attempts) + intval($lesson_completions)
        );
    }

    /**
     * Get course summary statistics
     *
     * @since    1.0.0
     * @return   array  Course summary data
     */
    public function get_course_summary() {
        global $wpdb;

        // Get total courses
        $total_courses = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->posts}
            WHERE post_type = 'sfwd-courses'
            AND post_status = 'publish'
        ");

        // Get total enrollments
        $total_enrollments = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_%_access_from'
        ");

        // Get total completions
        $total_completions = $wpdb->get_var("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key LIKE 'course_completed_%'
        ");

        // Get average completion rate
        $avg_completion_rate = $total_enrollments > 0 ? round(($total_completions / $total_enrollments) * 100, 1) : 0;

        // Get average duration (in hours)
        $avg_duration = $wpdb->get_var("
            SELECT AVG(CASE
                WHEN activity_completed IS NOT NULL AND activity_started IS NOT NULL
                THEN TIMESTAMPDIFF(HOUR, activity_started, activity_completed)
                ELSE 0
            END)
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE activity_type = 'course'
            AND activity_completed IS NOT NULL
        ");

        return array(
            'totalCourses' => intval($total_courses),
            'totalCoursesChange' => 0, // Would need historical data
            'activeEnrollments' => intval($total_enrollments),
            'activeEnrollmentsChange' => 0, // Would need historical data
            'completionRate' => $avg_completion_rate,
            'completionRateChange' => 0, // Would need historical data
            'averageDuration' => round(floatval($avg_duration) ?: 0, 1),
            'averageDurationChange' => 0 // Would need historical data
        );
    }

    /**
     * Get detailed analytics for a specific course
     *
     * @since    1.0.0
     * @param    int    $course_id    Course ID
     * @return   array  Course analytics data
     */
    public function get_course_detail($course_id) {
        global $wpdb;

        // Get basic course info
        $course = get_post($course_id);
        if (!$course || $course->post_type !== 'sfwd-courses') {
            return false;
        }

        // Get enrollment count
        $total_enrollments = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
        ", 'course_' . $course_id . '_access_from'));

        // Get completion count
        $total_completions = $wpdb->get_var($wpdb->prepare("
            SELECT COUNT(*)
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
        ", 'course_completed_' . $course_id));

        // Get average progress
        $avg_progress = $wpdb->get_var($wpdb->prepare("
            SELECT AVG(CAST(meta_value AS DECIMAL(5,2)))
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
            AND meta_value != ''
            AND CAST(meta_value AS DECIMAL(5,2)) > 0
        ", 'course_' . $course_id . '_progress'));

        // Get average quiz scores for this course
        $avg_score = $wpdb->get_var($wpdb->prepare("
            SELECT AVG(CAST(um.meta_value AS DECIMAL(5,2)))
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->posts} quiz ON SUBSTRING_INDEX(SUBSTRING(um.meta_key, 5), '_score', 1) = quiz.ID
            INNER JOIN {$wpdb->postmeta} pm ON quiz.ID = pm.post_id
            WHERE um.meta_key LIKE 'quiz_%%_score'
            AND um.meta_value != ''
            AND CAST(um.meta_value AS DECIMAL(5,2)) > 0
            AND pm.meta_key = 'course_id'
            AND pm.meta_value = %s
        ", $course_id));

        // Get total time spent for this course
        $total_time_spent = $wpdb->get_var($wpdb->prepare("
            SELECT SUM(
                CASE
                    WHEN activity_completed IS NOT NULL AND activity_started IS NOT NULL
                    THEN TIMESTAMPDIFF(MINUTE, activity_started, activity_completed)
                    ELSE 0
                END
            )
            FROM {$wpdb->prefix}learndash_user_activity
            WHERE course_id = %d
            AND activity_type IN ('lesson', 'topic', 'course')
        ", $course_id));

        // Get recent enrollments
        $recent_enrollments = $wpdb->get_results($wpdb->prepare("
            SELECT
                um.user_id,
                u.display_name,
                FROM_UNIXTIME(um.meta_value) as enrollment_date,
                progress.meta_value as progress_percentage,
                completed.meta_value as completion_date
            FROM {$wpdb->usermeta} um
            INNER JOIN {$wpdb->users} u ON um.user_id = u.ID
            LEFT JOIN {$wpdb->usermeta} progress ON progress.user_id = um.user_id
                AND progress.meta_key = %s
            LEFT JOIN {$wpdb->usermeta} completed ON completed.user_id = um.user_id
                AND completed.meta_key = %s
            WHERE um.meta_key = %s
            ORDER BY um.meta_value DESC
            LIMIT 10
        ", 'course_' . $course_id . '_progress', 'course_completed_' . $course_id, 'course_' . $course_id . '_access_from'));

        // Get progress distribution
        $progress_distribution = $wpdb->get_results($wpdb->prepare("
            SELECT
                CASE
                    WHEN CAST(meta_value AS DECIMAL(5,2)) = 0 THEN 'Not Started'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 1 AND 25 THEN '1-25%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 26 AND 50 THEN '26-50%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 51 AND 75 THEN '51-75%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) BETWEEN 76 AND 99 THEN '76-99%'
                    WHEN CAST(meta_value AS DECIMAL(5,2)) = 100 THEN 'Completed'
                    ELSE 'Not Started'
                END as progress_range,
                COUNT(*) as learner_count
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
            AND meta_value != ''
            GROUP BY progress_range
            ORDER BY
                CASE progress_range
                    WHEN 'Not Started' THEN 1
                    WHEN '1-25%' THEN 2
                    WHEN '26-50%' THEN 3
                    WHEN '51-75%' THEN 4
                    WHEN '76-99%' THEN 5
                    WHEN 'Completed' THEN 6
                END
        ", 'course_' . $course_id . '_progress'));

        return array(
            'course_info' => array(
                'id' => $course->ID,
                'title' => $course->post_title,
                'content' => $course->post_content,
                'excerpt' => $course->post_excerpt,
                'date' => $course->post_date,
                'status' => $course->post_status
            ),
            'stats' => array(
                'total_enrollments' => intval($total_enrollments),
                'total_completions' => intval($total_completions),
                'completion_rate' => $total_enrollments > 0 ?
                    round(($total_completions / $total_enrollments) * 100, 1) : 0,
                'avg_progress' => round(floatval($avg_progress) ?: 0, 1),
                'avg_score' => round(floatval($avg_score) ?: 0, 1),
                'avg_engagement' => round(floatval($avg_progress) ?: 0, 1),
                'total_time_spent' => intval($total_time_spent) ?: 0,
                'avg_time_spent' => $total_enrollments > 0 ? round((intval($total_time_spent) ?: 0) / $total_enrollments, 1) : 0
            ),
            'recent_enrollments' => $this->format_enrollments($recent_enrollments),
            'progress_distribution' => $progress_distribution
        );
    }

    /**
     * Get course performance trends over time
     *
     * @since    1.0.0
     * @param    int     $course_id    Course ID
     * @param    string  $period       Time period (30d, 90d, 1y)
     * @return   array   Trend data
     */
    public function get_course_performance_trends($course_id, $period = '30d') {
        global $wpdb;

        $days = $this->get_days_from_period($period);
        $date_from = date('Y-m-d', strtotime("-{$days} days"));

        // Get enrollment trends
        $enrollment_trends = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE(FROM_UNIXTIME(meta_value)) as date,
                COUNT(*) as enrollments
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
            AND FROM_UNIXTIME(meta_value) >= %s
            GROUP BY DATE(FROM_UNIXTIME(meta_value))
            ORDER BY date ASC
        ", 'course_' . $course_id . '_access_from', $date_from));

        // Get completion trends
        $completion_trends = $wpdb->get_results($wpdb->prepare("
            SELECT
                DATE(FROM_UNIXTIME(meta_value)) as date,
                COUNT(*) as completions
            FROM {$wpdb->usermeta}
            WHERE meta_key = %s
            AND FROM_UNIXTIME(meta_value) >= %s
            GROUP BY DATE(FROM_UNIXTIME(meta_value))
            ORDER BY date ASC
        ", 'course_completed_' . $course_id, $date_from));

        return array(
            'enrollment_trends' => $enrollment_trends,
            'completion_trends' => $completion_trends,
            'period' => $period
        );
    }

    // Helper methods
    private function format_enrollments($enrollments) {
        return array_map(function($enrollment) {
            return array(
                'user_id' => intval($enrollment->user_id),
                'display_name' => $enrollment->display_name,
                'enrollment_date' => $enrollment->enrollment_date,
                'progress_percentage' => floatval($enrollment->progress_percentage),
                'completion_date' => $enrollment->completion_date,
                'status' => $enrollment->completion_date ? 'Completed' :
                    ($enrollment->progress_percentage > 0 ? 'In Progress' : 'Not Started')
            );
        }, $enrollments);
    }

    private function get_days_from_period($period) {
        switch ($period) {
            case '7d':
                return 7;
            case '30d':
                return 30;
            case '90d':
                return 90;
            case '1y':
                return 365;
            default:
                return 30;
        }
    }

    /**
     * Get course completion rates data
     *
     * @since    1.0.0
     * @param    array  $args    Query arguments
     * @return   array           Array of course completion data
     */
    public function get_completion_rates($args = array()) {
        global $wpdb;

        // Default arguments
        $defaults = array(
            'limit' => 10,
            'orderby' => 'completion_rate',
            'order' => 'DESC'
        );
        $args = wp_parse_args($args, $defaults);

        try {
            // Check if LearnDash tables exist
            $table_exists = $wpdb->get_var("SHOW TABLES LIKE '{$wpdb->prefix}learndash_user_activity'");
            
            if (!$table_exists) {
                error_log('LER Course Analytics: learndash_user_activity table does not exist');
                return array();
            }

            $courses = $wpdb->get_results($wpdb->prepare("
                SELECT
                    p.ID as course_id,
                    p.post_title as course_title,
                    enrollments.total_enrollments,
                    COALESCE(completions.total_completions, 0) as completions,
                    CASE 
                        WHEN enrollments.total_enrollments > 0 
                        THEN ROUND((COALESCE(completions.total_completions, 0) / enrollments.total_enrollments) * 100, 1)
                        ELSE 0
                    END as completion_rate
                FROM {$wpdb->posts} p
                INNER JOIN (
                    SELECT
                        post_id as course_id,
                        COUNT(DISTINCT user_id) as total_enrollments
                    FROM {$wpdb->prefix}learndash_user_activity
                    WHERE activity_type = 'course'
                    GROUP BY post_id
                ) enrollments ON p.ID = enrollments.course_id
                LEFT JOIN (
                    SELECT
                        post_id as course_id,
                        COUNT(DISTINCT user_id) as total_completions
                    FROM {$wpdb->prefix}learndash_user_activity
                    WHERE activity_type = 'course'
                    AND activity_completed IS NOT NULL
                    AND activity_completed != '0000-00-00 00:00:00'
                    GROUP BY post_id
                ) completions ON p.ID = completions.course_id
                WHERE p.post_type = 'sfwd-courses'
                AND p.post_status = 'publish'
                AND enrollments.total_enrollments > 0
                ORDER BY completion_rate DESC, enrollments.total_enrollments DESC
                LIMIT %d
            ", $args['limit']));

            $result = array();
            foreach ($courses as $course) {
                $result[] = array(
                    'course_id' => intval($course->course_id),
                    'title' => $course->course_title,
                    'course_title' => $course->course_title, // Keep for backward compatibility
                    'total_enrollments' => intval($course->total_enrollments),
                    'completions' => intval($course->completions),
                    'completion_rate' => floatval($course->completion_rate)
                );
            }

            return $result;

        } catch (Exception $e) {
            error_log('LER Course Analytics get_completion_rates error: ' . $e->getMessage());
            return array();
        }
    }

    /**
     * Get courses overview data
     *
     * @since    1.0.0
     * @return   array           Array of course overview data
     */
    public function get_courses_overview() {
        global $wpdb;

        try {
            // Get total published courses
            $total_courses = $wpdb->get_var("
                SELECT COUNT(*)
                FROM {$wpdb->posts}
                WHERE post_type = 'sfwd-courses'
                AND post_status = 'publish'
            ");

            // Get courses with recent activity (active courses)
            $active_courses = $wpdb->get_var("
                SELECT COUNT(DISTINCT post_id)
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE activity_type = 'course'
                AND activity_updated >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            ");

            // Calculate overall completion rate
            $total_enrollments = $wpdb->get_var("
                SELECT COUNT(DISTINCT CONCAT(user_id, '-', post_id))
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE activity_type = 'course'
            ");

            $completed_courses = $wpdb->get_var("
                SELECT COUNT(DISTINCT CONCAT(user_id, '-', post_id))
                FROM {$wpdb->prefix}learndash_user_activity
                WHERE activity_type = 'course'
                AND activity_completed IS NOT NULL
                AND activity_completed != '0000-00-00 00:00:00'
            ");

            $completion_rate = ($total_enrollments > 0) ? round(($completed_courses / $total_enrollments) * 100, 1) : 0;

            return array(
                'total_courses' => intval($total_courses),
                'active_courses' => intval($active_courses),
                'completion_rate' => floatval($completion_rate),
                'total_enrollments' => intval($total_enrollments),
                'completed_enrollments' => intval($completed_courses)
            );

        } catch (Exception $e) {
            error_log('LER Course Analytics get_courses_overview error: ' . $e->getMessage());
            return array(
                'total_courses' => 0,
                'active_courses' => 0,
                'completion_rate' => 0,
                'total_enrollments' => 0,
                'completed_enrollments' => 0
            );
        }
    }
}
