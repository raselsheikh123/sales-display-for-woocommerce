<?php
/**
 * Plugin Name: Alterdiv Sales Display for WooCommerce
 * Description: Display WooCommerce product sales count with customizable styling.
 * Version: 1.0.0
 * Author: Rasel Sheikh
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
define('ADIVSDFW_VERSION', '1.0.0');
define('ADIVSDFW_FILE', __FILE__);
define('ADIVSDFW_PATH', plugin_dir_path(ADIVSDFW_FILE));
define('ADIVSDFW_URL', plugin_dir_url(ADIVSDFW_FILE));
define('ADIVSDFW_BASENAME', plugin_basename(ADIVSDFW_FILE));
register_activation_hook(ADIVSDFW_FILE, 'adivsdfw_activate_plugin');

/**
 * Set default settings on plugin activation.
 */
function adivsdfw_activate_plugin()
{

    $defaults = array(
        'enable_display' => 'yes',
        'display_position' => 'after_price',
        'show_zero' => 'yes',
        'prefix' => '',
        'suffix' => ' sold',
    );

    if (!get_option('adivsdfw_settings')) {
        add_option('adivsdfw_settings', $defaults);
    }

}

/**
 * Initialize the plugin after all plugins are loaded.
 */
function adivsdfw_init_plugin()
{

    if (!class_exists('WooCommerce')) {

        add_action('admin_notices', 'adivsdfw_woocommerce_missing_notice');
        return;
    }

    require_once ADIVSDFW_PATH . 'includes/class-adivsdfw-plugin.php';

    ADIVSDFW_Plugin::instance();
}

add_action('plugins_loaded', 'adivsdfw_init_plugin');

/**
 * Admin notice if WooCommerce is not active
 */
function adivsdfw_woocommerce_missing_notice()
{
    ?>
        <div class="notice notice-error">
            <p><?php esc_html_e('Alterdiv Sales Display for WooCommerce requires WooCommerce to be installed and active.', 'alterdiv-sales-display-for-woocommerce'); ?></p>
        </div>
        <?php
}