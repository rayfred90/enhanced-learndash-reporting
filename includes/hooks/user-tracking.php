<?php

/**
 * User login tracking for real-time data
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/hooks
 */

// Hook into user login to track last login time
add_action('wp_login', 'ler_track_user_login', 10, 2);

/**
 * Track user login time for real-time reporting
 *
 * @since 1.0.0
 * @param string $user_login Username
 * @param WP_User $user User object
 */
function ler_track_user_login($user_login, $user) {
    if (!class_exists('LER_Realtime_Data_Helper')) {
        return;
    }

    // Update last login time
    LER_Realtime_Data_Helper::update_user_last_login($user->ID);
}

// Hook into course completion to update real-time data
add_action('learndash_course_completed', 'ler_track_course_completion', 10, 1);

/**
 * Track course completion for real-time reporting
 *
 * @since 1.0.0
 * @param array $data Course completion data
 */
function ler_track_course_completion($data) {
    // This hook is called when a course is completed
    // The real-time data helper will pick up the changes automatically
    // No additional action needed as we're querying live data
    
    // Optional: Clear any caches if they exist
    if (function_exists('wp_cache_delete')) {
        wp_cache_delete('ler_user_' . $data['user']->ID . '_stats', 'ler_user_stats');
    }
}

// Hook into lesson completion to track progress
add_action('learndash_lesson_completed', 'ler_track_lesson_completion', 10, 1);

/**
 * Track lesson completion for real-time reporting
 *
 * @since 1.0.0
 * @param array $data Lesson completion data
 */
function ler_track_lesson_completion($data) {
    // This hook is called when a lesson is completed
    // The real-time data helper will pick up the changes automatically
    
    // Optional: Clear any caches if they exist
    if (function_exists('wp_cache_delete')) {
        wp_cache_delete('ler_user_' . $data['user']->ID . '_progress', 'ler_user_progress');
    }
}

// Hook into quiz completion to track scores
add_action('learndash_quiz_completed', 'ler_track_quiz_completion', 10, 2);

/**
 * Track quiz completion for real-time reporting
 *
 * @since 1.0.0
 * @param array $data Quiz completion data
 * @param WP_User $user User object
 */
function ler_track_quiz_completion($data, $user) {
    // This hook is called when a quiz is completed
    // The real-time data helper will pick up the changes automatically
    
    // Optional: Clear any caches if they exist
    if (function_exists('wp_cache_delete')) {
        wp_cache_delete('ler_user_' . $user->ID . '_quiz_scores', 'ler_quiz_scores');
    }
}

// Hook into user enrollment
add_action('learndash_update_user_activity', 'ler_track_user_activity', 10, 1);

/**
 * Track user activity for real-time reporting
 *
 * @since 1.0.0
 * @param array $activity_args Activity arguments
 */
function ler_track_user_activity($activity_args) {
    // This hook is called when user activity is updated
    // The real-time data helper will pick up the changes automatically
    
    if (isset($activity_args['user_id'])) {
        // Optional: Clear any user-specific caches
        if (function_exists('wp_cache_delete')) {
            wp_cache_delete('ler_user_' . $activity_args['user_id'] . '_activity', 'ler_user_activity');
        }
    }
}
