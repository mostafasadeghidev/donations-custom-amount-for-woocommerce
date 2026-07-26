<?php
/**
 * Assets management class for Custom Payment Form plugin CSS and JavaScript files
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.0
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Assets {
    
    /**
     * Class instance
     */
    private static $instance = null;
    
    /**
     * Get class instance
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Class constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Register frontend assets (enqueued on demand - see enqueue_front())
        add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );

        // Load admin assets
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
    }

    /**
     * Register frontend assets and attach their data.
     *
     * Assets are only *enqueued* when actually needed: automatically when the
     * current singular content contains the shortcode, and on demand via
     * self::enqueue_front() (called by the shortcode and the thank-you page).
     * This keeps the CSS/JS off every page of the site.
     */
    public function register_frontend_assets() {
        if ( is_admin() || ! defined( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL' ) ) {
            return;
        }

        wp_register_style(
            'donations-custom-payment-front-style',
            DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL . 'assets/donations-custom-payment-front-style.css',
            array(),
            $this->get_asset_version( 'assets/donations-custom-payment-front-style.css' )
        );

        wp_register_script(
            'donations-custom-payment-front-script',
            DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL . 'assets/donations-custom-payment-front-script.js',
            array(),
            $this->get_asset_version( 'assets/donations-custom-payment-front-script.js' ),
            true
        );

        // Attach translations + dynamic colour variables to the registered
        // handles (printed only once the handles are enqueued).
        if ( class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            $currency_info = Donations_Custom_Payment_Helpers::get_currency_info();
            wp_localize_script( 'donations-custom-payment-front-script', 'donationsCustomPaymentStrings', array(
                // translators: %1$s is minimum amount, %2$s is maximum amount, %3$s is currency name
                'invalidAmount' => __( 'Please enter a valid amount between %1$s and %2$s %3$s.', 'donations-custom-payment' ),
                'currencyName'  => $currency_info['name'],
            ) );

            $this->add_dynamic_styles();
        }

        // Load early (in the document head, no FOUC) when the current singular
        // post already contains the shortcode.
        if ( is_singular() ) {
            $post = get_post();
            if ( $post instanceof WP_Post && has_shortcode( $post->post_content, 'donations_custom_payment_form' ) ) {
                self::enqueue_front();
            }
        }
    }

    /**
     * Enqueue the (already registered) frontend assets. Safe to call multiple
     * times - WordPress de-duplicates.
     */
    public static function enqueue_front() {
        wp_enqueue_style( 'donations-custom-payment-front-style' );
        wp_enqueue_script( 'donations-custom-payment-front-script' );
    }

    /**
     * Add the per-site colour values as CSS custom properties on the form
     * container, plus the locale direction. The actual styling rules live in
     * the static stylesheet and reference these variables.
     */
    private function add_dynamic_styles() {
        if ( ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            return;
        }

        $settings = Donations_Custom_Payment_Helpers::get_form_settings();
        $rgba     = array( 'Donations_Custom_Payment_Helpers', 'hex_to_rgba' );

        $vars = array(
            '--cpf-form-bg'      => call_user_func( $rgba, $settings['form_bg_color'], $settings['form_bg_color_alpha'] ),
            '--cpf-title-color'  => call_user_func( $rgba, $settings['form_title_color'], $settings['form_title_color_alpha'] ),
            '--cpf-label-color'  => call_user_func( $rgba, $settings['field_label_color'], $settings['field_label_color_alpha'] ),
            '--cpf-input-bg'     => call_user_func( $rgba, $settings['amount_field_bg_color'], $settings['amount_field_bg_color_alpha'] ),
            '--cpf-input-color'  => call_user_func( $rgba, $settings['input_text_color'], $settings['input_text_color_alpha'] ),
            '--cpf-btn-bg'       => call_user_func( $rgba, $settings['button_color'], $settings['button_color_alpha'] ),
            '--cpf-btn-text'     => call_user_func( $rgba, $settings['button_text_color'], $settings['button_text_color_alpha'] ),
            '--cpf-desc-bg'      => call_user_func( $rgba, $settings['description_bg_color'], $settings['description_bg_color_alpha'] ),
            '--cpf-desc-color'   => call_user_func( $rgba, $settings['description_text_color'], $settings['description_text_color_alpha'] ),
            '--cpf-preset-bg'    => call_user_func( $rgba, $settings['preset_btn_bg_color'], $settings['preset_btn_bg_color_alpha'] ),
            '--cpf-preset-color' => call_user_func( $rgba, $settings['preset_btn_text_color'], $settings['preset_btn_text_color_alpha'] ),
            '--cpf-info-color'   => call_user_func( $rgba, $settings['amount_info_text_color'], $settings['amount_info_text_color_alpha'] ),
        );

        $declarations = 'direction: ' . ( is_rtl() ? 'rtl' : 'ltr' ) . ';';
        foreach ( $vars as $name => $value ) {
            $declarations .= $name . ': ' . esc_attr( $value ) . ';';
        }

        wp_add_inline_style(
            'donations-custom-payment-front-style',
            '.donations-custom-payment-container{' . $declarations . '}'
        );
    }

    /**
     * Load admin assets
     */
    public function enqueue_admin_assets( $hook ) {
        // Only on this plugin's admin pages (settings + reports). The page
        // hook suffix contains the page slug regardless of menu position
        // or admin locale.
        if ( false === strpos( (string) $hook, 'donations-custom-payment' ) || ! defined( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL' ) ) {
            return;
        }
        
        wp_enqueue_style(
            'donations-custom-payment-admin-style',
            DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL . 'assets/donations-custom-payment-admin-style.css',
            array(),
            $this->get_asset_version( 'assets/donations-custom-payment-admin-style.css' )
        );

        // Load media uploader
        wp_enqueue_media();

        wp_enqueue_script(
            'donations-custom-payment-admin-script',
            DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL . 'assets/donations-custom-payment-admin-script.js',
            array( 'jquery', 'media-upload', 'thickbox', 'media-views' ),
            $this->get_asset_version( 'assets/donations-custom-payment-admin-script.js' ),
            true
        );

        wp_enqueue_script(
            'donations-custom-payment-color-script',
            DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL . 'assets/donations-custom-payment-simple-color-fix.js',
            array(),
            $this->get_asset_version( 'assets/donations-custom-payment-simple-color-fix.js' ),
            true
        );

        // Localize script for admin strings + live search endpoint
        wp_localize_script( 'donations-custom-payment-admin-script', 'donationsCustomPaymentAdminStrings', array(
            'noImage'         => __( 'No Image', 'donations-custom-payment' ),
            'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
            'liveSearchNonce' => wp_create_nonce( 'donations_custom_payment_reports_live' ),
        ) );
    }
    
    /**
     * Check if asset file exists
     */
    private function asset_exists( $file_path ) {
        if ( ! defined( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH' ) ) {
            return false;
        }
        return file_exists( DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . $file_path );
    }
    
    /**
     * Get asset version with file modification time for cache busting
     */
    private function get_asset_version( $file_path ) {
        $version = Donations_Custom_Payment_Core::VERSION;
        if ( $this->asset_exists( $file_path ) ) {
            $file_time = filemtime( DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . $file_path );
            if ( $file_time ) {
                $version .= '.' . $file_time;
            }
        }
        return $version;
    }
}
