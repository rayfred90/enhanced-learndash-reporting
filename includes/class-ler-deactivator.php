<?php

/**
 * Fired during plugin deactivation
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes
 */
class LER_Deactivator {

    /**
     * Clean up on deactivation.
     *
     * @since    1.0.0
     */
    public static function deactivate() {
        // Clear scheduled events
        wp_clear_scheduled_hook('ler_daily_cleanup');
        wp_clear_scheduled_hook('ler_generate_reports');
        
        // Clear any cached data
        wp_cache_flush();
        
        // Clear rewrite rules
        flush_rewrite_rules();
    }
}
