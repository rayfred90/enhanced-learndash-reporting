<?php

/**
 * Fired during plugin activation
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes
 */
class LER_Activator {

    /**
     * Create database tables and set default options.
     *
     * @since    1.0.0
     */
    public static function activate() {
        // Create database tables
        require_once LER_PLUGIN_DIR . 'includes/database/class-ler-database.php';
        LER_Database::create_tables();
        
        // Set default options
        self::set_default_options();
        
        // Clear any existing rewrite rules
        flush_rewrite_rules();
    }
    
    /**
     * Set default plugin options
     *
     * @since    1.0.0
     */
    private static function set_default_options() {
        $default_options = array(
            'ler_version' => LER_VERSION,
            'ler_db_version' => '1.0.0',
            'ler_enabled_integrations' => array(),
            'ler_dashboard_refresh_interval' => 30, // seconds
            'ler_retention_period' => 365, // days
            'ler_admin_capabilities' => array('manage_options'),
            'ler_manager_capabilities' => array('edit_users'),
            'ler_instructor_capabilities' => array('edit_posts')
        );
        
        foreach ($default_options as $option_name => $option_value) {
            if (!get_option($option_name)) {
                add_option($option_name, $option_value);
            }
        }
    }
}
