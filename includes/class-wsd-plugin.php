<?php

if (!defined('ABSPATH')) {
    exit;
}

class WSD_Plugin
{

    /**
     * The single instance of the class.
     *
     * @var WSD_Plugin
     */
    private static $instance = null;

    /**
     * Main Instance.
     *
     * @return WSD_Plugin
     */
    public static function instance()
    {

        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Constructor.
     */
    private function __construct()
    {

        $this->define_hooks();
        $this->init_classes();
    }

    /**
     * Define plugin hooks.
     */
    private function define_hooks()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
    }


    /**
     * Include display class
     */
    private function init_classes()
    {

        require_once WSD_PATH . 'includes/class-wsd-display.php';
        require_once WSD_PATH . 'includes/class-wsd-settings.php';

        new WSD_Display();
        new WSD_Settings();
    }

    /**
     * Enqueue frontend assets.
     *
     * @return void
     */
    public function enqueue_assets()
    {

        wp_enqueue_style(
            'wsd-style',
            WSD_URL . 'assets/css/wsd-style.css',
            array(),
            WSD_VERSION
        );

        /**
         * Dynamic style
         */

        $options = get_option('wsd_settings');

        $css = '';

        if (isset($options['font_size']) && $options['font_size'] !== '') {
            $css .= 'font-size:' . absint($options['font_size']) . 'px;';
        }

        if (isset($options['text_color']) && $options['text_color'] !== '') {
            $css .= 'color:' . esc_attr($options['text_color']) . ';';
        }

        if (isset($options['background_color']) && $options['background_color'] !== '') {
            $css .= 'background:' . esc_attr($options['background_color']) . ';';
        }

        if (isset($options['padding']) && $options['padding'] !== '') {
            $css .= 'padding:' . absint($options['padding']) . 'px;';
        }

        $border_color = (isset($options['border_color']) && $options['border_color'] !== '') ? $options['border_color'] : '#000';

        if (isset($options['border_color']) && $options['border_color'] !== '') {
            $css .= 'border-color:' . esc_attr($options['border_color']) . ';';
        }

        if (isset($options['border_top_width']) && $options['border_top_width'] !== '') {
            $css .= 'border-top:' . absint($options['border_top_width']) . 'px solid ' . esc_attr($border_color) . ';';
        }

        if (isset($options['border_right_width']) && $options['border_right_width'] !== '') {
            $css .= 'border-right:' . absint($options['border_right_width']) . 'px solid ' . esc_attr($border_color) . ';';
        }

        if (isset($options['border_bottom_width']) && $options['border_bottom_width'] !== '') {
            $css .= 'border-bottom:' . absint($options['border_bottom_width']) . 'px solid ' . esc_attr($border_color) . ';';
        }

        if (isset($options['border_left_width']) && $options['border_left_width'] !== '') {
            $css .= 'border-left:' . absint($options['border_left_width']) . 'px solid ' . esc_attr($border_color) . ';';
        }

        if (isset($options['border_radius']) && $options['border_radius'] !== '') {
            $css .= 'border-radius:' . absint($options['border_radius']) . 'px;';
        }

        if (!empty($css)) {

            $dynamic_css = '.wsd-sales-count{' . $css . '}';

            wp_add_inline_style('wsd-style', $dynamic_css);

        }
    }
}