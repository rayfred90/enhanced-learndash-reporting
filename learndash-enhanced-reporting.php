<?php
/**
 * Plugin Name: LearnDash Enhanced Reporting
 * Plugin URI: https://github.com/rayfred90/learndash-enhanced-reporting
 * Description: Modern analytics dashboard for LMS data with Vue.js, Chart.js, and comprehensive reporting capabilities.
 * Version: 1.0.0
 * Author: rayfred90
 * Author URI: https://github.com/rayfred90
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: learndash-enhanced-reporting
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.3
 * Requires PHP: 7.4
 * Network: false
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Plugin version.
 */
define('LER_VERSION', '1.0.0');

/**
 * Plugin directory path.
 */
define('LER_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * Plugin directory URL.
 */
define('LER_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Plugin basename.
 */
define('LER_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * The code that runs during plugin activation.
 */
function activate_ler() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-ler-activator.php';
    LER_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_ler() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-ler-deactivator.php';
    LER_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_ler');
register_deactivation_hook(__FILE__, 'deactivate_ler');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-ler.php';

/**
 * Load development utilities in debug mode
 */
if (defined('WP_DEBUG') && WP_DEBUG) {
    require plugin_dir_path(__FILE__) . 'dev/dev-utils.php';
}

/**
 * Begins execution of the plugin.
 */
function run_ler() {
    $plugin = new LER();
    $plugin->run();
}
run_ler();
