<?php

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Handles plugin settings.
 */
class ADIVSDFW_Settings
{

    /**
     * Constructor.
     */
    public function __construct()
    {

        $this->init_hooks();
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    /**
     * Initialize admin hooks.
     *
     * @return void
     */
    private function init_hooks()
    {

        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    /**
     * Add settings page under WooCommerce menu.
     *
     * @return void
     */
    public function add_settings_page()
    {

        add_submenu_page(
            'woocommerce',
            __('Alterdiv Sales Display for WooCommerce Settings', 'alterdiv-sales-display-for-woocommerce'),
            __('Sales Display', 'alterdiv-sales-display-for-woocommerce'),
            'manage_options',
            'adivsdfw-settings',
            array($this, 'settings_page_html')
        );
    }

    /**
     * Register plugin settings.
     *
     * @return void
     */
    public function register_settings()
    {

        register_setting(
            'adivsdfw_settings_group',
            'adivsdfw_settings',
            array($this, 'sanitize_settings')
        );


        add_settings_section(
            'adivsdfw_main_section',
            __('General Settings', 'alterdiv-sales-display-for-woocommerce'),
            '__return_false',
            'adivsdfw-settings-general'
        );

        add_settings_section(
            'adivsdfw_main_style',
            __('General Style', 'alterdiv-sales-display-for-woocommerce'),
            '__return_false',
            'adivsdfw-settings-style'
        );

        add_settings_field(
            'enable_display',
            __('Enable Sales Display', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'enable_display_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'show_zero',
            __('Show Zero Sales', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'show_zero_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'show_on_shop',
            __('Show On Shop Page', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'show_on_shop_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'display_position',
            __('Display Position', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'display_position_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'prefix',
            __('Prefix Text', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'prefix_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'suffix',
            __('Suffix Text', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'suffix_field'),
            'adivsdfw-settings-general',
            'adivsdfw_main_section'
        );

        add_settings_field(
            'font_size',
            __('Font Size', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'font_size_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'text_color',
            __('Text Color', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'text_color_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'background_color',
            __('Background Color', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'background_color_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'padding',
            __('Padding', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'padding_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_top_width',
            __('Border Top Width', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_top_width_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_right_width',
            __('Border Right Width', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_right_width_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_bottom_width',
            __('Border Bottom Width', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_bottom_width_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_left_width',
            __('Border Left Width', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_left_width_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_color',
            __('Border Color', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_color_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );

        add_settings_field(
            'border_radius',
            __('Border Radius', 'alterdiv-sales-display-for-woocommerce'),
            array($this, 'border_radius_field'),
            'adivsdfw-settings-style',
            'adivsdfw_main_style'
        );
    }

    /**
     * Sanitize settings before saving.
     *
     * @param array $input Raw input.
     * @return array
     */
    public function sanitize_settings($input)
    {

        $saved_options = get_option('adivsdfw_settings', array());

        $sanitized = is_array($saved_options) ? $saved_options : array();

        // phpcs:ignore WordPress.Security.NonceVerification.Missing
        $active_tab = isset($_POST['adivsdfw_active_tab']) ? sanitize_text_field(wp_unslash($_POST['adivsdfw_active_tab'])) : 'general';

        if ('general' === $active_tab) {
            if (isset($input['enable_display'])) {
                $sanitized['enable_display'] = 'yes';
            } else {
                $sanitized['enable_display'] = 'no';
            }

            if (isset($input['show_on_shop'])) {
                $sanitized['show_on_shop'] = 'yes';
            } else {
                $sanitized['show_on_shop'] = 'no';
            }

            if (isset($input['show_zero'])) {
                $sanitized['show_zero'] = 'yes';
            } else {
                $sanitized['show_zero'] = 'no';
            }

            if (isset($input['prefix'])) {
                $sanitized['prefix'] = sanitize_text_field($input['prefix']);
            }

            if (isset($input['suffix'])) {
                $sanitized['suffix'] = sanitize_text_field($input['suffix']);
            }

            $allowed_positions = array(
                'after_price',
                'before_add_to_cart',
                'after_add_to_cart'
            );

            if (isset($input['display_position']) && in_array($input['display_position'], $allowed_positions, true)) {
                $sanitized['display_position'] = $input['display_position'];
            }
        }

        if ('style' === $active_tab) {
            if (isset($input['font_size'])) {
                $sanitized['font_size'] = $input['font_size'] === '' ? '' : absint($input['font_size']);
            }

            if (isset($input['text_color'])) {
                $sanitized['text_color'] = sanitize_hex_color($input['text_color']);
            }

            if (isset($input['background_color'])) {
                $sanitized['background_color'] = sanitize_hex_color($input['background_color']);
            }

            if (isset($input['padding'])) {
                $sanitized['padding'] = $input['padding'] === '' ? '' : absint($input['padding']);
            }

            if (isset($input['border_top_width'])) {
                $sanitized['border_top_width'] = $input['border_top_width'] === '' ? '' : absint($input['border_top_width']);
            }

            if (isset($input['border_right_width'])) {
                $sanitized['border_right_width'] = $input['border_right_width'] === '' ? '' : absint($input['border_right_width']);
            }

            if (isset($input['border_bottom_width'])) {
                $sanitized['border_bottom_width'] = $input['border_bottom_width'] === '' ? '' : absint($input['border_bottom_width']);
            }

            if (isset($input['border_left_width'])) {
                $sanitized['border_left_width'] = $input['border_left_width'] === '' ? '' : absint($input['border_left_width']);
            }

            if (isset($input['border_color'])) {
                $sanitized['border_color'] = sanitize_hex_color($input['border_color']);
            }

            if (isset($input['border_radius'])) {
                $sanitized['border_radius'] = $input['border_radius'] === '' ? '' : absint($input['border_radius']);
            }
        }

        return $sanitized;
    }

    /**
     * Render enable display field.
     */
    public function enable_display_field()
    {

        $options = get_option('adivsdfw_settings');
        $checked = $options['enable_display'] ?? 'yes';

        ?>

        <input type="checkbox" name="adivsdfw_settings[enable_display]" value="yes" <?php checked($checked, 'yes'); ?> />

        <label><?php esc_html_e('Enable sales counter display', 'alterdiv-sales-display-for-woocommerce'); ?></label>

        <?php
    }

    /**
     * Render shop page display field
     */
    public function show_on_shop_field()
    {

        $options = get_option('adivsdfw_settings');

        $checked = $options['show_on_shop'] ?? 'no';
        ?>

        <input type="checkbox" name="adivsdfw_settings[show_on_shop]" value="yes" <?php checked($checked, 'yes'); ?> />

        <label><?php esc_html_e('Display sales counter on shop page', 'alterdiv-sales-display-for-woocommerce'); ?></label>

        <?php
    }

    /**
     * Render Show Zero field.
     *
     * @return void
     */
    public function show_zero_field()
    {

        $options = get_option('adivsdfw_settings');
        $checked = isset($options['show_zero']) && 'yes' === $options['show_zero'];

        ?>
        <input type="checkbox" name="adivsdfw_settings[show_zero]" value="yes" <?php checked($checked); ?> />
        <label><?php esc_html_e('Display even when sales is 0', 'alterdiv-sales-display-for-woocommerce'); ?></label>
        <?php
    }

    /**
     * Render display position field.
     */
    public function display_position_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['display_position'] ?? 'after_price';
        ?>

        <select name="adivsdfw_settings[display_position]">

            <option value="after_price" <?php selected($value, 'after_price'); ?>>
                <?php esc_html_e('After Price', 'alterdiv-sales-display-for-woocommerce'); ?>
            </option>

            <option value="before_add_to_cart" <?php selected($value, 'before_add_to_cart'); ?>>
                <?php esc_html_e('Before Add To Cart', 'alterdiv-sales-display-for-woocommerce'); ?>
            </option>

            <option value="after_add_to_cart" <?php selected($value, 'after_add_to_cart'); ?>>
                <?php esc_html_e('After Add To Cart', 'alterdiv-sales-display-for-woocommerce'); ?>
            </option>

        </select>

        <?php
    }

    /**
     * Render Prefix field.
     *
     * @return void
     */
    public function prefix_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['prefix'] ?? '';

        ?>
        <input type="text" name="adivsdfw_settings[prefix]" value="<?php echo esc_attr($value); ?>" class="regular-text" />
        <?php
    }

    /**
     * Render Suffix field.
     *
     * @return void
     */
    public function suffix_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['suffix'] ?? ' people bought this product';

        ?>
        <input type="text" name="adivsdfw_settings[suffix]" value="<?php echo esc_attr($value); ?>" class="regular-text" />
        <?php
    }

    /**
     * Render font size field.
     */
    public function font_size_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['font_size'] ?? '';

        ?>
        <input type="number" name="adivsdfw_settings[font_size]" value="<?php echo esc_attr($value); ?>" /> px
        <?php
    }

    /**
     * Render text color field.
     */
    public function text_color_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['text_color'] ?? '';

        ?>
        <input type="text" name="adivsdfw_settings[text_color]" value="<?php echo esc_attr($value); ?>" class="adivsdfw-color-field" />
        <?php
    }

    /**
     * Render background color field.
     */
    public function background_color_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['background_color'] ?? '';

        ?>
        <input type="text" name="adivsdfw_settings[background_color]" value="<?php echo esc_attr($value); ?>"
            class="adivsdfw-color-field" />
        <?php
    }

    /**
     * Render padding field.
     */
    public function padding_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['padding'] ?? '';

        ?>
        <input type="number" name="adivsdfw_settings[padding]" value="<?php echo esc_attr($value); ?>" /> px
        <?php
    }

    /**
     * Border Top Width
     */
    public function border_top_width_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_top_width'] ?? '';
        ?>

        <input type="number" name="adivsdfw_settings[border_top_width]" value="<?php echo esc_attr($value); ?>" min="0"> px

        <?php
    }


    /**
     * Border Right Width
     */
    public function border_right_width_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_right_width'] ?? '';
        ?>

        <input type="number" name="adivsdfw_settings[border_right_width]" value="<?php echo esc_attr($value); ?>" min="0"> px

        <?php
    }


    /**
     * Border Bottom Width
     */
    public function border_bottom_width_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_bottom_width'] ?? '';
        ?>

        <input type="number" name="adivsdfw_settings[border_bottom_width]" value="<?php echo esc_attr($value); ?>" min="0"> px

        <?php
    }


    /**
     * Border Left Width
     */
    public function border_left_width_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_left_width'] ?? '';
        ?>

        <input type="number" name="adivsdfw_settings[border_left_width]" value="<?php echo esc_attr($value); ?>" min="0"> px

        <?php
    }

    public function border_color_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_color'] ?? '';

        ?>
        <input type="text" name="adivsdfw_settings[border_color]" value="<?php echo esc_attr($value); ?>" class="adivsdfw-color-field">
        <?php
    }

    /**
     * Render border radius field.
     */
    public function border_radius_field()
    {

        $options = get_option('adivsdfw_settings');
        $value = $options['border_radius'] ?? '';

        ?>
        <input type="number" name="adivsdfw_settings[border_radius]" value="<?php echo esc_attr($value); ?>" /> px
        <?php
    }

    /**
     * Enqueue admin assets.
     */
    public function enqueue_admin_assets($hook)
    {

        if ('woocommerce_page_adivsdfw-settings' !== $hook) {
            return;
        }

        wp_enqueue_style('wp-color-picker');

        wp_enqueue_script(
            'adivsdfw-admin',
            ADIVSDFW_URL . 'assets/js/adivsdfw-admin.js',
            array('wp-color-picker'),
            ADIVSDFW_VERSION,
            true
        );
    }

    /**
     * Render settings page HTML.
     *
     * @return void
     */
    /**
     * Render settings page HTML.
     */
    public function settings_page_html()
    {

        // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $active_tab = isset($_GET['tab']) ? sanitize_key(wp_unslash($_GET['tab'])) : 'general';
        ?>

        <div class="wrap">

            <h1><?php esc_html_e('Alterdiv Sales Display for WooCommerce Settings', 'alterdiv-sales-display-for-woocommerce'); ?></h1>

            <?php settings_errors(); ?>

            <h2 class="nav-tab-wrapper">

                <a href="?page=adivsdfw-settings&tab=general"
                    class="nav-tab <?php echo $active_tab === 'general' ? 'nav-tab-active' : ''; ?>">
                    <?php esc_html_e('General Settings', 'alterdiv-sales-display-for-woocommerce'); ?>
                </a>

                <a href="?page=adivsdfw-settings&tab=style"
                    class="nav-tab <?php echo $active_tab === 'style' ? 'nav-tab-active' : ''; ?>">
                    <?php esc_html_e('Style', 'alterdiv-sales-display-for-woocommerce'); ?>
                </a>

            </h2>

            <form method="post" action="options.php">

                <input type="hidden" name="adivsdfw_active_tab" value="<?php echo esc_attr($active_tab); ?>" />

                <?php
                settings_fields('adivsdfw_settings_group');

                if ('style' === $active_tab) {

                    do_settings_sections('adivsdfw-settings-style');

                } else {

                    do_settings_sections('adivsdfw-settings-general');

                }

                submit_button();
                ?>

            </form>

        </div>

        <?php
    }
}