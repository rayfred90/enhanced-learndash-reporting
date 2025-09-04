<?php

/**
 * Integrations management class for LER plugin.
 *
 * @since      1.0.0
 * @package    LER
 * @subpackage LER/includes/integrations
 */
class LER_Integrations {

    /**
     * Available integrations
     *
     * @since    1.0.0
     * @var      array
     */
    private $integrations = array();

    /**
     * Loaded integration instances
     *
     * @since    1.0.0
     * @var      array
     */
    private $loaded_integrations = array();

    /**
     * Initialize integrations
     *
     * @since    1.0.0
     */
    public function init_integrations() {
        $this->detect_plugins();
        $this->load_active_integrations();
        $this->setup_hooks();
    }

    /**
     * Detect available plugins and their status
     *
     * @since    1.0.0
     */
    private function detect_plugins() {
        // LearnDash
        if (defined('LEARNDASH_VERSION')) {
            $this->integrations['learndash'] = array(
                'name' => 'LearnDash',
                'version' => LEARNDASH_VERSION,
                'active' => true,
                'class' => 'LER_LearnDash_Integration',
                'file' => 'class-ler-learndash-integration.php'
            );
        }

        // TutorLMS
        if (defined('TUTOR_VERSION')) {
            $this->integrations['tutorlms'] = array(
                'name' => 'TutorLMS',
                'version' => TUTOR_VERSION,
                'active' => true,
                'class' => 'LER_TutorLMS_Integration',
                'file' => 'tutorlms.php'
            );
        }

        // LearnPress
        if (defined('LP_PLUGIN_FILE')) {
            $this->integrations['learnpress'] = array(
                'name' => 'LearnPress',
                'version' => LP_PLUGIN_VERSION,
                'active' => true,
                'class' => 'LER_LearnPress_Integration',
                'file' => 'learnpress.php'
            );
        }

        // BuddyBoss / BuddyPress
        if (class_exists('BuddyPress') || function_exists('bp_is_active')) {
            $this->integrations['buddypress'] = array(
                'name' => 'BuddyPress/BuddyBoss',
                'version' => BP_VERSION ?? '1.0',
                'active' => true,
                'class' => 'LER_BuddyPress_Integration',
                'file' => 'buddypress.php'
            );
        }

        // GamiPress
        if (class_exists('GamiPress')) {
            $this->integrations['gamipress'] = array(
                'name' => 'GamiPress',
                'version' => GAMIPRESS_VER ?? '1.0',
                'active' => true,
                'class' => 'LER_GamiPress_Integration',
                'file' => 'gamipress.php'
            );
        }

        // WooCommerce
        if (class_exists('WooCommerce')) {
            $this->integrations['woocommerce'] = array(
                'name' => 'WooCommerce',
                'version' => WC_VERSION,
                'active' => true,
                'class' => 'LER_WooCommerce_Integration',
                'file' => 'woocommerce.php'
            );
        }

        // TinCanny (xAPI)
        if (defined('UNCANNY_REPORTING_VERSION')) {
            $this->integrations['tincannyxapi'] = array(
                'name' => 'TinCanny xAPI',
                'version' => UNCANNY_REPORTING_VERSION,
                'active' => true,
                'class' => 'LER_TinCanny_Integration',
                'file' => 'tincannyxapi.php'
            );
        }

        // H5P
        if (defined('H5P_Plugin::VERSION')) {
            $this->integrations['h5p'] = array(
                'name' => 'H5P',
                'version' => H5P_Plugin::VERSION,
                'active' => true,
                'class' => 'LER_H5P_Integration',
                'file' => 'h5p.php'
            );
        }
    }

    /**
     * Load active integrations
     *
     * @since    1.0.0
     */
    private function load_active_integrations() {
        $enabled_integrations = get_option('ler_enabled_integrations', array());

        foreach ($this->integrations as $key => $integration) {
            if ($integration['active'] && (empty($enabled_integrations) || in_array($key, $enabled_integrations))) {
                $file_path = LER_PLUGIN_DIR . 'includes/integrations/' . $integration['file'];
                
                if (file_exists($file_path)) {
                    require_once $file_path;
                    
                    if (class_exists($integration['class'])) {
                        $integration_instance = new $integration['class']();
                        $this->loaded_integrations[$key] = $integration_instance;
                        $this->integrations[$key]['instance'] = $integration_instance;
                    }
                }
            }
        }
    }

    /**
     * Setup general integration hooks
     *
     * @since    1.0.0
     */
    private function setup_hooks() {
        // User login tracking
        add_action('wp_login', array($this, 'track_user_login'), 10, 2);
        
        // User logout tracking
        add_action('wp_logout', array($this, 'track_user_logout'));
        
        // Page view tracking
        add_action('wp', array($this, 'track_page_view'));
        
        // AJAX actions tracking
        add_action('wp_ajax_nopriv_ler_track_event', array($this, 'track_ajax_event'));
        add_action('wp_ajax_ler_track_event', array($this, 'track_ajax_event'));
    }

    /**
     * Track user login event
     *
     * @since    1.0.0
     * @param    string   $user_login
     * @param    WP_User  $user
     */
    public function track_user_login($user_login, $user) {
        $this->log_event($user->ID, 'user', 'login', 'session', $user->ID, array(
            'login_time' => current_time('mysql'),
            'ip_address' => $this->get_user_ip(),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
        ));
    }

    /**
     * Track user logout event
     *
     * @since    1.0.0
     */
    public function track_user_logout() {
        $user_id = get_current_user_id();
        if ($user_id) {
            $this->log_event($user_id, 'user', 'logout', 'session', $user_id, array(
                'logout_time' => current_time('mysql'),
                'ip_address' => $this->get_user_ip()
            ));
        }
    }

    /**
     * Track page view
     *
     * @since    1.0.0
     */
    public function track_page_view() {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }

        $user_id = get_current_user_id();
        if (!$user_id) {
            return;
        }

        global $post;
        $object_id = $post->ID ?? 0;
        $object_type = get_post_type($object_id) ?? 'page';

        $this->log_event($user_id, 'content', 'view', $object_type, $object_id, array(
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'referrer' => $_SERVER['HTTP_REFERER'] ?? '',
            'timestamp' => current_time('mysql')
        ));
    }

    /**
     * Track AJAX events
     *
     * @since    1.0.0
     */
    public function track_ajax_event() {
        if (!wp_verify_nonce($_POST['nonce'] ?? '', 'ler_track_nonce')) {
            wp_die('Security check failed');
        }

        $user_id = get_current_user_id();
        $event_type = sanitize_text_field($_POST['event_type'] ?? '');
        $event_action = sanitize_text_field($_POST['event_action'] ?? '');
        $object_type = sanitize_text_field($_POST['object_type'] ?? '');
        $object_id = intval($_POST['object_id'] ?? 0);
        $metadata = json_decode(stripslashes($_POST['metadata'] ?? '{}'), true);

        $this->log_event($user_id, $event_type, $event_action, $object_type, $object_id, $metadata);

        wp_send_json_success(array('message' => 'Event tracked'));
    }

    /**
     * Log an event to the database
     *
     * @since    1.0.0
     * @param    int     $user_id
     * @param    string  $event_type
     * @param    string  $event_action
     * @param    string  $object_type
     * @param    int     $object_id
     * @param    array   $metadata
     */
    public function log_event($user_id, $event_type, $event_action, $object_type, $object_id, $metadata = array()) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'ler_user_events';
        
        $wpdb->insert(
            $table_name,
            array(
                'user_id' => $user_id,
                'event_type' => $event_type,
                'event_action' => $event_action,
                'object_type' => $object_type,
                'object_id' => $object_id,
                'object_name' => get_the_title($object_id) ?: $object_type,
                'metadata' => json_encode($metadata),
                'session_id' => $this->get_session_id(),
                'ip_address' => $this->get_user_ip(),
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%s')
        );
    }

    /**
     * Get user IP address
     *
     * @since    1.0.0
     * @return   string
     */
    private function get_user_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            return $_SERVER['REMOTE_ADDR'] ?? '';
        }
    }

    /**
     * Get or create session ID
     *
     * @since    1.0.0
     * @return   string
     */
    private function get_session_id() {
        if (!session_id()) {
            session_start();
        }
        return session_id();
    }

    /**
     * Get available integrations
     *
     * @since    1.0.0
     * @return   array
     */
    public function get_integrations() {
        return $this->integrations;
    }

    /**
     * Get integration instance
     *
     * @since    1.0.0
     * @param    string  $integration_key
     * @return   object|null
     */
    public function get_integration($integration_key) {
        return $this->integrations[$integration_key]['instance'] ?? null;
    }
}
