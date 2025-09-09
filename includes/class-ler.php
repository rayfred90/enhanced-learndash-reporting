<?php

/**
 * The main plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes
 */
class LER {

    /**
     * The loader that's responsible for maintaining and registering all hooks that power
     * the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      LER_Loader    $loader    Maintains and registers all hooks for the plugin.
     */
    protected $loader;

    /**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $plugin_name    The string used to uniquely identify this plugin.
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   protected
     * @var      string    $version    The current version of the plugin.
     */
    protected $version;

    /**
     * Define the core functionality of the plugin.
     *
     * @since    1.0.0
     */
    public function __construct() {
        if (defined('LER_VERSION')) {
            $this->version = LER_VERSION;
        } else {
            $this->version = '1.0.2';
        }
        $this->plugin_name = 'learndash-enhanced-reporting';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Load the required dependencies for this plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function load_dependencies() {
        /**
         * The class responsible for orchestrating the actions and filters of the
         * core plugin.
         */
        require_once LER_PLUGIN_DIR . 'includes/class-ler-loader.php';

        /**
         * The class responsible for defining internationalization functionality
         * of the plugin.
         */
        require_once LER_PLUGIN_DIR . 'includes/class-ler-i18n.php';

        /**
         * The class responsible for defining all actions that occur in the admin area.
         */
        require_once LER_PLUGIN_DIR . 'includes/class-ler-admin.php';

        /**
         * The class responsible for defining all actions that occur in the public-facing
         * side of the site.
         */
        require_once LER_PLUGIN_DIR . 'includes/class-ler-public.php';

        /**
         * Database management class
         */
        require_once LER_PLUGIN_DIR . 'includes/database/class-ler-database.php';

        /**
         * Real-time query system (inspired by Users Insights)
         */
        require_once LER_PLUGIN_DIR . 'includes/query/class-ler-db-map-field.php';
        require_once LER_PLUGIN_DIR . 'includes/query/class-ler-db-map.php';
        require_once LER_PLUGIN_DIR . 'includes/query/class-ler-query-builder.php';
        require_once LER_PLUGIN_DIR . 'includes/query/class-ler-learner.php';
        require_once LER_PLUGIN_DIR . 'includes/query/class-ler-learner-query.php';

        /**
         * Utility classes
         */
        require_once LER_PLUGIN_DIR . 'includes/utils/class-ler-realtime-data-helper.php';
        require_once LER_PLUGIN_DIR . 'includes/utils/class-ler-historical-data-helper.php';
        require_once LER_PLUGIN_DIR . 'includes/utils/class-ler-course-analytics-helper.php';
        require_once LER_PLUGIN_DIR . 'includes/utils/class-ler-assessment-analytics-helper.php';
        require_once LER_PLUGIN_DIR . 'includes/utils/class-ler-dashboard-analytics-helper.php';

        /**
         * Hook files for real-time tracking
         */
        require_once LER_PLUGIN_DIR . 'includes/hooks/user-tracking.php';

        /**
         * REST API endpoints
         */
        require_once LER_PLUGIN_DIR . 'includes/api/class-ler-api.php';

        /**
         * Data synchronization class
         */
        require_once LER_PLUGIN_DIR . 'includes/class-ler-data-sync.php';

        /**
         * Integration handlers
         */
        require_once LER_PLUGIN_DIR . 'includes/integrations/class-ler-integrations.php';
        require_once LER_PLUGIN_DIR . 'includes/integrations/class-ler-learndash-integration.php';

        $this->loader = new LER_Loader();
    }

    /**
     * Define the locale for this plugin for internationalization.
     *
     * @since    1.0.0
     * @access   private
     */
    private function set_locale() {
        $plugin_i18n = new LER_i18n();
        $this->loader->add_action('plugins_loaded', $plugin_i18n, 'load_plugin_textdomain');
    }

    /**
     * Register all of the hooks related to the admin area functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_admin_hooks() {
        $plugin_admin = new LER_Admin($this->get_plugin_name(), $this->get_version());

        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_styles');
        $this->loader->add_action('admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts');
        $this->loader->add_action('admin_menu', $plugin_admin, 'add_admin_menu');
        $this->loader->add_filter('admin_body_class', $plugin_admin, 'add_admin_body_class');
        
        // AJAX handlers
        $this->loader->add_action('wp_ajax_ler_get_enrollment_trends', $plugin_admin, 'ajax_get_enrollment_trends');
        $this->loader->add_action('wp_ajax_ler_get_completion_rates', $plugin_admin, 'ajax_get_completion_rates');
        $this->loader->add_action('wp_ajax_ler_get_performance_metrics', $plugin_admin, 'ajax_get_performance_metrics');
        $this->loader->add_action('wp_ajax_ler_get_recent_activities', $plugin_admin, 'ajax_get_recent_activities');
        $this->loader->add_action('wp_ajax_ler_get_weekly_active_learners', $plugin_admin, 'ajax_get_weekly_active_learners');
        $this->loader->add_action('wp_ajax_ler_load_learners_page', $plugin_admin, 'handle_load_learners_page');
        
        // Initialize REST API
        $plugin_api = new LER_API();
        $this->loader->add_action('rest_api_init', $plugin_api, 'register_routes');
        
        // Initialize integrations
        $plugin_integrations = new LER_Integrations();
        $this->loader->add_action('init', $plugin_integrations, 'init_integrations');

        // Initialize LearnDash integration
        $learndash_integration = new LER_LearnDash_Integration();
        $this->loader->add_action('init', $learndash_integration, 'init');

        // Initialize data sync
        $this->loader->add_action('init', $this, 'init_data_sync');
    }

    /**
     * Register all of the hooks related to the public-facing functionality
     * of the plugin.
     *
     * @since    1.0.0
     * @access   private
     */
    private function define_public_hooks() {
        $plugin_public = new LER_Public($this->get_plugin_name(), $this->get_version());
        // No public-facing functionality needed for this plugin
    }

    /**
     * Initialize data synchronization
     *
     * @since    1.0.0
     */
    public function init_data_sync() {
        // Trigger initial sync if needed
        if (!get_option('ler_initial_sync_done')) {
            // Schedule initial sync to run in background
            wp_schedule_single_event(time() + 60, 'ler_initial_sync');
            update_option('ler_initial_sync_done', true);
        }

        // Add initial sync action
        add_action('ler_initial_sync', array($this, 'run_initial_sync'));
    }

    /**
     * Run initial data synchronization
     *
     * @since    1.0.0
     */
    public function run_initial_sync() {
        // Ensure tables exist
        require_once LER_PLUGIN_DIR . 'includes/database/class-ler-database.php';
        LER_Database::create_tables();

        // Run data sync
        $data_sync = new LER_Data_Sync();
        $data_sync->sync_all_data();
    }

    /**
     * Run the loader to execute all of the hooks with WordPress.
     *
     * @since    1.0.0
     */
    public function run() {
        $this->loader->run();
    }

    /**
     * The name of the plugin used to uniquely identify it within the context of
     * WordPress and to define internationalization functionality.
     *
     * @since     1.0.0
     * @return    string    The name of the plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * The reference to the class that orchestrates the hooks with the plugin.
     *
     * @since     1.0.0
     * @return    LER_Loader    Orchestrates the hooks of the plugin.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Retrieve the version number of the plugin.
     *
     * @since     1.0.0
     * @return    string    The version number of the plugin.
     */
    public function get_version() {
        return $this->version;
    }
}
