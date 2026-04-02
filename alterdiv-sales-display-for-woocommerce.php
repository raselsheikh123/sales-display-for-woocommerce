<?php
/**
 * Plugin Name: Alterdiv Sales Display for WooCommerce
 * Description: Display WooCommerce product sales count with customizable styling.
 * Version: 1.0.0
 * Author: Rasel
 * Author URI: https://alterdiv.com
 * Text Domain: alterdiv-sales-display-for-woocommerce
 * Domain Path: /languages
 * Requires Plugins: woocommerce
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define Plugin Constants
 */
define('WSD_VERSION', '1.0.0');
define('WSD_FILE', __FILE__);
define('WSD_PATH', plugin_dir_path(WSD_FILE));
define('WSD_URL', plugin_dir_url(WSD_FILE));
define('WSD_BASENAME', plugin_basename(WSD_FILE));
register_activation_hook(WSD_FILE, 'wsd_activate_plugin');

/**
 * Set default settings on plugin activation.
 */
function wsd_activate_plugin()
{

    $defaults = array(
        'enable_display' => 'yes',
        'display_position' => 'after_price',
        'show_zero' => 'yes',
        'prefix' => '',
        'suffix' => ' sold',
    );

    if (!get_option('wsd_settings')) {
        add_option('wsd_settings', $defaults);
    }

}

/**
 * Initialize the plugin after all plugins are loaded.
 */
function wsd_init_plugin()
{

    if (!class_exists('WooCommerce')) {

        add_action('admin_notices', 'wsd_woocommerce_missing_notice');
        return;
    }

    require_once WSD_PATH . 'includes/class-wsd-plugin.php';

    WSD_Plugin::instance();
}

add_action('plugins_loaded', 'wsd_init_plugin');

/**
 * Admin notice if WooCommerce is not active
 */
function wsd_woocommerce_missing_notice()
{
    ?>
        <div class="notice notice-error">
            <p><?php esc_html_e('Alterdiv Sales Display for WooCommerce requires WooCommerce to be installed and active.', 'alterdiv-sales-display-for-woocommerce'); ?></p>
        </div>
        <?php
}