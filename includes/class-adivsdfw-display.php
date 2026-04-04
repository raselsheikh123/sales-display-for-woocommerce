<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles frontend display of sales counter.
 */
class ADIVSDFW_Display
{

    /**
     * Constructor.
     */
    public function __construct()
    {

        $this->init_hooks();
    }

    /**
     * Initialize hooks.
     *
     * @return void
     */
    private function init_hooks()
    {

        $options = get_option('adivsdfw_settings');

        $position = $options['display_position'] ?? 'after_price';

        if ('before_add_to_cart' === $position) {

            add_action(
                'woocommerce_before_add_to_cart_form',
                array($this, 'display_sales_on_single')
            );

        } elseif ('after_add_to_cart' === $position) {

            add_action(
                'woocommerce_after_add_to_cart_form',
                array($this, 'display_sales_on_single')
            );

        } else {

            add_action(
                'woocommerce_single_product_summary',
                array($this, 'display_sales_on_single'),
                25
            );

        }

        if (isset($options['show_on_shop']) && 'yes' === $options['show_on_shop']) {

            add_action(
                'woocommerce_after_shop_loop_item_title',
                array($this, 'display_sales_on_shop'),
                15
            );

        }

        add_shortcode('adivsdfw_sales_display', array($this, 'sales_shortcode'));
    }

    /**
     * Display sales on single product page.
     *
     * @return void
     */
    public function display_sales_on_single()
    {

        $options = get_option('adivsdfw_settings');

        // Stop if display is disabled
        if (isset($options['enable_display']) && 'no' === $options['enable_display']) {
            return;
        }

        global $product;

        if (!$product) {
            return;
        }

        echo wp_kses_post($this->get_sales_html($product->get_id()));
    }

    /**
     * Display sales counter on shop page
     */
    public function display_sales_on_shop()
    {

        global $product;

        if (!$product) {
            return;
        }

        echo wp_kses_post($this->get_sales_html($product->get_id()));

    }

    /**
     * Shortcode handler.
     *
     * @param array $atts Shortcode attributes.
     * @return string
     */
    public function sales_shortcode($atts)
    {

        global $product;

        if (!$product) {
            return '';
        }

        return $this->get_sales_html($product->get_id());
    }

    /**
     * Generate sales HTML output.
     *
     * @param int $product_id Product ID.
     * @return string
     */
    private function get_sales_html($product_id)
    {

        $product = wc_get_product($product_id);

        if (!$product) {
            return '';
        }

        $total_sales = $product->get_total_sales();

        $settings = get_option('adivsdfw_settings', array());

        $show_zero = isset($settings['show_zero']) ? $settings['show_zero'] : 'yes';
        $prefix = isset($settings['prefix']) ? $settings['prefix'] : '';
        $suffix = isset($settings['suffix']) ? $settings['suffix'] : ' people bought this product';

        if ('no' === $show_zero && $total_sales <= 0) {
            return '';
        }

        $prefix = trim($prefix);
        $suffix = trim($suffix);

        $output = '<div class="adivsdfw-sales-count">';

        if (!empty($prefix)) {
            $output .= '<span class="adivsdfw-prefix">' . esc_html($prefix) . '</span> ';
        }

        $output .= '<span class="adivsdfw-number">' . esc_html($total_sales) . '</span>';

        if (!empty($suffix)) {
            $output .= ' <span class="adivsdfw-suffix">' . esc_html($suffix) . '</span>';
        }

        $output .= '</div>';

        return $output;
    }
}