<?php

/**
 * Business Intelligence Analytics Class
 *
 * Handles ROI calculations, cost analysis, revenue tracking, and user acquisition costs.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/analytics
 */
class LER_Business_Intelligence_Analytics {

    /**
     * Get ROI calculations
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_roi_calculations() {
        global $wpdb;

        $roi_calculations = $wpdb->get_results("
            SELECT
                user_id,
                course_id,
                revenue_generated,
                cost_incurred,
                roi_percentage
            FROM {$wpdb->prefix}ler_roi
            ORDER BY roi_percentage DESC
        ");

        return $roi_calculations;
    }

    /**
     * Get cost analysis
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_cost_analysis() {
        global $wpdb;

        $cost_analysis = $wpdb->get_results("
            SELECT
                user_id,
                course_id,
                total_cost,
                cost_breakdown
            FROM {$wpdb->prefix}ler_cost_analysis
            ORDER BY total_cost DESC
        ");

        return $cost_analysis;
    }

    /**
     * Get revenue tracking
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_revenue_tracking() {
        global $wpdb;

        $revenue_tracking = $wpdb->get_results("
            SELECT
                user_id,
                course_id,
                total_revenue,
                revenue_source
            FROM {$wpdb->prefix}ler_revenue_tracking
            ORDER BY total_revenue DESC
        ");

        return $revenue_tracking;
    }

    /**
     * Get user acquisition costs
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_user_acquisition_costs() {
        global $wpdb;

        $user_acquisition_costs = $wpdb->get_results("
            SELECT
                user_id,
                acquisition_source,
                acquisition_cost
            FROM {$wpdb->prefix}ler_user_acquisition
            ORDER BY acquisition_cost DESC
        ");

        return $user_acquisition_costs;
    }

    /**
     * Get training ROI metrics
     *
     * @since    1.0.0
     * @return   array    Training ROI data
     */
    public function get_training_roi() {
        global $wpdb;

        // Calculate ROI based on course completion and business impact
        $training_roi = $wpdb->get_results("
            SELECT
                p.post_title as course_name,
                COUNT(DISTINCT ca.user_id) as total_learners,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as completed_learners,
                AVG(CASE WHEN ca.status = 'completed' THEN ca.time_spent ELSE NULL END) as avg_completion_time,
                SUM(CASE WHEN ca.status = 'completed' THEN 1 ELSE 0 END) * 500 as estimated_productivity_gain,
                COUNT(ca.id) * 100 as training_cost,
                ((SUM(CASE WHEN ca.status = 'completed' THEN 1 ELSE 0 END) * 500) - (COUNT(ca.id) * 100)) / NULLIF((COUNT(ca.id) * 100), 0) * 100 as roi_percentage
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON p.ID = ca.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title
            HAVING total_learners > 0
            ORDER BY roi_percentage DESC
            LIMIT 20
        ");

        return array_map(function($course) {
            return array(
                'course_name' => $course->course_name,
                'total_learners' => intval($course->total_learners),
                'completed_learners' => intval($course->completed_learners),
                'completion_rate' => $course->total_learners > 0 ? round(($course->completed_learners / $course->total_learners) * 100, 2) : 0,
                'avg_completion_time' => round(floatval($course->avg_completion_time), 2),
                'estimated_productivity_gain' => floatval($course->estimated_productivity_gain),
                'training_cost' => floatval($course->training_cost),
                'roi_percentage' => round(floatval($course->roi_percentage), 2),
                'roi_category' => $this->categorize_roi($course->roi_percentage)
            );
        }, $training_roi);
    }

    /**
     * Get cost per completion metrics
     *
     * @since    1.0.0
     * @return   array    Cost per completion data
     */
    public function get_cost_per_completion() {
        global $wpdb;

        $cost_per_completion = $wpdb->get_results("
            SELECT
                p.post_title as course_name,
                COUNT(DISTINCT ca.user_id) as total_enrolled,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as total_completed,
                COUNT(ca.id) * 100 as total_cost,
                CASE
                    WHEN COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) > 0
                    THEN (COUNT(ca.id) * 100) / COUNT(CASE WHEN ca.status = 'completed' THEN 1 END)
                    ELSE 0
                END as cost_per_completion,
                AVG(CASE WHEN ca.status = 'completed' THEN ca.time_spent ELSE NULL END) as avg_time_to_complete
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON p.ID = ca.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            GROUP BY p.ID, p.post_title
            HAVING total_enrolled > 0
            ORDER BY cost_per_completion ASC
            LIMIT 20
        ");

        return array_map(function($course) {
            return array(
                'course_name' => $course->course_name,
                'total_enrolled' => intval($course->total_enrolled),
                'total_completed' => intval($course->total_completed),
                'completion_rate' => $course->total_enrolled > 0 ? round(($course->total_completed / $course->total_enrolled) * 100, 2) : 0,
                'total_cost' => floatval($course->total_cost),
                'cost_per_completion' => round(floatval($course->cost_per_completion), 2),
                'avg_time_to_complete' => round(floatval($course->avg_time_to_complete), 2),
                'cost_efficiency' => $this->calculate_cost_efficiency($course)
            );
        }, $cost_per_completion);
    }

    /**
     * Get time to competency metrics
     *
     * @since    1.0.0
     * @return   array    Time to competency data
     */
    public function get_time_to_competency() {
        global $wpdb;

        $time_to_competency = $wpdb->get_results("
            SELECT
                p.post_title as course_name,
                AVG(CASE WHEN ca.status = 'completed' THEN DATEDIFF(ca.completion_date, ca.enrollment_date) ELSE NULL END) as avg_days_to_complete,
                MIN(CASE WHEN ca.status = 'completed' THEN DATEDIFF(ca.completion_date, ca.enrollment_date) ELSE NULL END) as fastest_completion,
                MAX(CASE WHEN ca.status = 'completed' THEN DATEDIFF(ca.completion_date, ca.enrollment_date) ELSE NULL END) as slowest_completion,
                COUNT(CASE WHEN ca.status = 'completed' THEN 1 END) as completed_count,
                COUNT(DISTINCT ca.user_id) as total_enrolled
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->prefix}ler_course_analytics ca ON p.ID = ca.course_id
            WHERE p.post_type = 'sfwd-courses'
            AND p.post_status = 'publish'
            AND ca.status = 'completed'
            GROUP BY p.ID, p.post_title
            HAVING completed_count > 0
            ORDER BY avg_days_to_complete ASC
            LIMIT 20
        ");

        return array_map(function($course) {
            return array(
                'course_name' => $course->course_name,
                'avg_days_to_complete' => round(floatval($course->avg_days_to_complete), 1),
                'fastest_completion' => intval($course->fastest_completion),
                'slowest_completion' => intval($course->slowest_completion),
                'completed_count' => intval($course->completed_count),
                'total_enrolled' => intval($course->total_enrolled),
                'completion_rate' => round(($course->completed_count / $course->total_enrolled) * 100, 2),
                'competency_speed' => $this->categorize_competency_speed($course->avg_days_to_complete)
            );
        }, $time_to_competency);
    }

    /**
     * Get report generation frequency metrics
     *
     * @since    1.0.0
     * @return   array    Report generation frequency data
     */
    public function get_report_generation_frequency() {
        global $wpdb;

        // Track how often reports are generated
        $report_frequency = $wpdb->get_results("
            SELECT
                DATE(created_at) as report_date,
                COUNT(*) as reports_generated,
                COUNT(DISTINCT user_id) as unique_users,
                report_type,
                AVG(generation_time) as avg_generation_time
            FROM {$wpdb->prefix}ler_report_logs
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(created_at), report_type
            ORDER BY report_date DESC, reports_generated DESC
        ");

        $summary = array(
            'total_reports_last_30_days' => 0,
            'avg_daily_reports' => 0,
            'most_popular_report_type' => '',
            'peak_usage_day' => '',
            'reports_by_type' => array()
        );

        $daily_totals = array();
        $type_counts = array();

        foreach ($report_frequency as $report) {
            $summary['total_reports_last_30_days'] += intval($report->reports_generated);
            
            if (!isset($daily_totals[$report->report_date])) {
                $daily_totals[$report->report_date] = 0;
            }
            $daily_totals[$report->report_date] += intval($report->reports_generated);
            
            if (!isset($type_counts[$report->report_type])) {
                $type_counts[$report->report_type] = 0;
            }
            $type_counts[$report->report_type] += intval($report->reports_generated);
        }

        if (count($daily_totals) > 0) {
            $summary['avg_daily_reports'] = round($summary['total_reports_last_30_days'] / count($daily_totals), 1);
            $summary['peak_usage_day'] = array_search(max($daily_totals), $daily_totals);
        }

        if (!empty($type_counts)) {
            $summary['most_popular_report_type'] = array_search(max($type_counts), $type_counts);
            $summary['reports_by_type'] = $type_counts;
        }

        return array(
            'summary' => $summary,
            'daily_breakdown' => $report_frequency
        );
    }

    /**
     * Get export download rate metrics
     *
     * @since    1.0.0
     * @return   array    Export download rate data
     */
    public function get_export_download_rate() {
        global $wpdb;

        $export_stats = $wpdb->get_results("
            SELECT
                export_format,
                COUNT(*) as total_exports,
                COUNT(DISTINCT user_id) as unique_users,
                AVG(file_size) as avg_file_size,
                DATE(created_at) as export_date
            FROM {$wpdb->prefix}ler_export_logs
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY export_format, DATE(created_at)
            ORDER BY export_date DESC, total_exports DESC
        ");

        $summary = array(
            'total_exports_last_30_days' => 0,
            'most_popular_format' => '',
            'avg_daily_exports' => 0,
            'unique_exporters' => 0,
            'formats_breakdown' => array()
        );

        $format_counts = array();
        $daily_totals = array();
        $all_users = array();

        foreach ($export_stats as $export) {
            $summary['total_exports_last_30_days'] += intval($export->total_exports);
            
            if (!isset($format_counts[$export->export_format])) {
                $format_counts[$export->export_format] = 0;
            }
            $format_counts[$export->export_format] += intval($export->total_exports);
            
            if (!isset($daily_totals[$export->export_date])) {
                $daily_totals[$export->export_date] = 0;
            }
            $daily_totals[$export->export_date] += intval($export->total_exports);
        }

        if (!empty($format_counts)) {
            $summary['most_popular_format'] = array_search(max($format_counts), $format_counts);
            $summary['formats_breakdown'] = $format_counts;
        }

        if (count($daily_totals) > 0) {
            $summary['avg_daily_exports'] = round($summary['total_exports_last_30_days'] / count($daily_totals), 1);
        }

        // Get unique exporters count
        $unique_exporters = $wpdb->get_var("
            SELECT COUNT(DISTINCT user_id)
            FROM {$wpdb->prefix}ler_export_logs
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
        ");
        $summary['unique_exporters'] = intval($unique_exporters);

        return array(
            'summary' => $summary,
            'detailed_stats' => $export_stats
        );
    }

    // Helper methods
    private function categorize_roi($roi_percentage) {
        if ($roi_percentage >= 200) return 'Excellent';
        if ($roi_percentage >= 100) return 'Good';
        if ($roi_percentage >= 50) return 'Fair';
        if ($roi_percentage >= 0) return 'Break Even';
        return 'Loss';
    }

    private function calculate_cost_efficiency($course) {
        $efficiency_score = 0;
        
        // Lower cost per completion is better
        if ($course->cost_per_completion <= 50) $efficiency_score += 40;
        else if ($course->cost_per_completion <= 100) $efficiency_score += 30;
        else if ($course->cost_per_completion <= 200) $efficiency_score += 20;
        else $efficiency_score += 10;
        
        // Higher completion rate is better
        $completion_rate = $course->total_enrolled > 0 ? ($course->total_completed / $course->total_enrolled) * 100 : 0;
        if ($completion_rate >= 80) $efficiency_score += 30;
        else if ($completion_rate >= 60) $efficiency_score += 20;
        else if ($completion_rate >= 40) $efficiency_score += 10;
        
        // Faster completion time is better (assuming reasonable time)
        if ($course->avg_time_to_complete <= 120) $efficiency_score += 30; // 2 hours or less
        else if ($course->avg_time_to_complete <= 300) $efficiency_score += 20; // 5 hours or less
        else if ($course->avg_time_to_complete <= 600) $efficiency_score += 10; // 10 hours or less
        
        if ($efficiency_score >= 80) return 'Highly Efficient';
        if ($efficiency_score >= 60) return 'Efficient';
        if ($efficiency_score >= 40) return 'Moderately Efficient';
        return 'Needs Improvement';
    }

    private function categorize_competency_speed($avg_days) {
        if ($avg_days <= 7) return 'Very Fast';
        if ($avg_days <= 14) return 'Fast';
        if ($avg_days <= 30) return 'Average';
        if ($avg_days <= 60) return 'Slow';
        return 'Very Slow';
    }
}