<?php
/**
 * Helper functions class for Custom Payment Form plugin
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.0
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Helpers {
    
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
        // Static class - no constructor needed
    }
    
    /**
     * Convert HEX to RGBA function
     */
    public static function hex_to_rgba( $hex, $alpha = 1.0 ) {
        // Sanitize and validate values
        $hex = sanitize_text_field( $hex );
        if ( empty( $hex ) ) {
            $hex = '#000000';
        }
        if ( $alpha === null || $alpha === '' ) {
            $alpha = 1.0;
        }
        
        $hex = str_replace( '#', '', $hex );
        
        if ( strlen( $hex ) === 6 ) {
            $r = hexdec( substr( $hex, 0, 2 ) );
            $g = hexdec( substr( $hex, 2, 2 ) );
            $b = hexdec( substr( $hex, 4, 2 ) );
        } elseif ( strlen( $hex ) === 3 ) {
            $r = hexdec( str_repeat( substr( $hex, 0, 1 ), 2 ) );
            $g = hexdec( str_repeat( substr( $hex, 1, 1 ), 2 ) );
            $b = hexdec( str_repeat( substr( $hex, 2, 1 ), 2 ) );
        } else {
            // In case of error, return black color
            $r = $g = $b = 0;
        }
        
        // Ensure alpha is a number between 0 and 1
        $alpha = max( 0, min( 1, floatval( $alpha ) ) );
        
        return "rgba({$r}, {$g}, {$b}, {$alpha})";
    }
    
    /**
     * Get currency information from WooCommerce
     */
    public static function get_currency_info() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return array(
                'code' => 'USD', // Global default currency
                'symbol' => '$',
                'name' => 'USD',
                'position' => 'left'
            );
        }
        
        $currency_code = get_woocommerce_currency();
        $currency_symbol = get_woocommerce_currency_symbol();
        $currency_position = get_option( 'woocommerce_currency_pos', 'left' );
        
        return array(
            'code' => $currency_code,
            'symbol' => $currency_symbol,
            'name' => $currency_code, // Use currency code instead of custom name
            'position' => $currency_position
        );
    }
    
    /**
     * Format price with currency
     */
    public static function format_price( $amount, $show_symbol = true ) {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return number_format( absint( $amount ) ) . ( $show_symbol ? ' Toman' : '' );
        }
        
        return wc_price( absint( $amount ), array(
            'currency' => get_woocommerce_currency()
        ) );
    }
    
    /**
     * Get product name from settings
     */
    public static function get_product_name() {
        $settings = self::get_form_settings();
        return $settings['product_name'];
    }
    
    /**
     * Check HPOS (High-Performance Order Storage) usage
     */
    public static function is_hpos_enabled() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            return false;
        }
        
        // Check HPOS class existence
        if ( class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ) ) {
            return \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
        }
        
        return false;
    }
    
    /**
     * Get HPOS status information for debugging
     */
    public static function get_hpos_debug_info() {
        $info = array(
            'woocommerce_active' => class_exists( 'WooCommerce' ),
            'hpos_class_exists' => class_exists( '\Automattic\WooCommerce\Utilities\OrderUtil' ),
            'hpos_enabled' => false,
            'current_method' => 'traditional'
        );
        
        if ( $info['woocommerce_active'] && $info['hpos_class_exists'] ) {
            $info['hpos_enabled'] = \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
            $info['current_method'] = $info['hpos_enabled'] ? 'hpos' : 'traditional';
        }
        
        return $info;
    }
    
    /**
     * Validate amount
     */
    public static function validate_amount( $amount, $min_amount = null, $max_amount = null ) {
        $settings = self::get_form_settings();

        if ( $min_amount === null ) {
            $min_amount = $settings['min_amount'];
        }
        if ( $max_amount === null ) {
            $max_amount = $settings['max_amount'];
        }

        // Remove commas and spaces
        $amount = str_replace( array( ',', ' ' ), '', $amount );
        $amount = absint( $amount );

        if ( empty( $amount ) ) {
            return array(
                'valid'   => false,
                'code'    => 'empty_amount',
                'message' => self::get_error_message( 'empty_amount' )
            );
        }

        if ( $amount < $min_amount ) {
            return array(
                'valid'   => false,
                'code'    => 'min_amount',
                'message' => self::get_error_message( 'min_amount' )
            );
        }

        if ( $amount > $max_amount ) {
            return array(
                'valid'   => false,
                'code'    => 'max_amount',
                'message' => self::get_error_message( 'max_amount' )
            );
        }

        return array(
            'valid' => true,
            'amount' => $amount
        );
    }

    /**
     * Map an error code to a translated, safe message.
     *
     * Error codes (not raw text) are passed through redirect URLs, so the
     * displayed message is always generated server-side from a known list.
     */
    public static function get_error_message( $code ) {
        switch ( $code ) {
            case 'security':
                return __( 'Security error. Please try again.', 'donations-custom-payment' );
            case 'empty_amount':
                return __( 'Please enter an amount.', 'donations-custom-payment' );
            case 'min_amount':
                $settings = self::get_form_settings();
                // translators: %s is the minimum amount with currency
                return sprintf( __( 'Minimum payment amount is %s.', 'donations-custom-payment' ), number_format( $settings['min_amount'] ) . ' ' . $settings['currency_info']['name'] );
            case 'max_amount':
                $settings = self::get_form_settings();
                // translators: %s is the maximum amount with currency
                return sprintf( __( 'Maximum payment amount is %s.', 'donations-custom-payment' ), number_format( $settings['max_amount'] ) . ' ' . $settings['currency_info']['name'] );
            case 'purpose_required':
                return __( 'Please fill in the payment purpose field.', 'donations-custom-payment' );
            case 'code_required':
                return __( 'Please fill in the tracking code field.', 'donations-custom-payment' );
            case 'too_fast':
                return __( 'Please wait a moment and try again.', 'donations-custom-payment' );
            case 'too_many':
                return __( 'Too many attempts. Please wait a minute and try again.', 'donations-custom-payment' );
            case 'cart_error':
                return __( 'Error adding to cart. Please try again.', 'donations-custom-payment' );
            default:
                return __( 'An error occurred. Please try again.', 'donations-custom-payment' );
        }
    }

    /**
     * Get the payment product ID, creating the product if it does not exist.
     */
    public static function get_payment_product_id() {
        if ( ! function_exists( 'wc_get_product_id_by_sku' ) ) {
            return 0;
        }

        $product_id = wc_get_product_id_by_sku( 'custom-payment-fee' );

        if ( $product_id ) {
            return $product_id;
        }

        return self::create_payment_product();
    }

    /**
     * Create the hidden virtual product used for payments.
     *
     * Single source of truth for product creation - used by both the
     * frontend form and the admin settings page.
     */
    public static function create_payment_product() {
        if ( ! class_exists( 'WC_Product_Simple' ) ) {
            return 0;
        }

        $product = new WC_Product_Simple();
        $product->set_name( self::get_product_name() );
        $product->set_slug( 'custom-payment' );
        $product->set_sku( 'custom-payment-fee' );
        $product->set_regular_price( 0 );
        $product->set_status( 'publish' );
        $product->set_virtual( true );
        $product->set_catalog_visibility( 'hidden' );
        $product->set_manage_stock( false );
        $product->set_stock_status( 'instock' );
        $product->set_tax_status( 'none' );
        $product->update_meta_data( '_custom_payment_form', 'yes' );

        return $product->save();
    }
    
    /**
     * Option name holding all plugin settings as a single array
     */
    const SETTINGS_OPTION = 'donations_custom_payment_settings';

    /**
     * Runtime cache for settings
     *
     * @var array|null
     */
    private static $settings_cache = null;

    /**
     * Settings schema: sanitization type and default value for every setting.
     *
     * Single source of truth used for reading (defaults), saving
     * (sanitization) and migrating legacy per-key options.
     *
     * Types: int, text, textarea, color, alpha, yesno, amount_list
     *
     * @return array
     */
    public static function get_settings_schema() {
        return array(
            'min_amount'                   => array( 'type' => 'int',         'default' => 1000 ),
            'max_amount'                   => array( 'type' => 'int',         'default' => 10000000 ),
            'product_name'                 => array( 'type' => 'text',        'default' => __( 'Custom Payment', 'donations-custom-payment' ) ),
            'preset_amounts'               => array( 'type' => 'amount_list', 'default' => '50000,100000,200000,500000' ),
            'form_title'                   => array( 'type' => 'text',        'default' => __( '💳 Payment Form', 'donations-custom-payment' ) ),
            'show_form_title'              => array( 'type' => 'yesno',       'default' => 'yes' ),
            'button_text'                  => array( 'type' => 'text',        'default' => __( '🚀 Continue Payment', 'donations-custom-payment' ) ),
            'button_color'                 => array( 'type' => 'color',       'default' => '#007cba' ),
            'form_bg_color'                => array( 'type' => 'color',       'default' => '#ffffff' ),
            'show_amount_info'             => array( 'type' => 'yesno',       'default' => 'yes' ),
            'amount_field_label'           => array( 'type' => 'text',        'default' => __( '💰 Amount (in Tomans)', 'donations-custom-payment' ) ),
            'amount_field_bg_color'        => array( 'type' => 'color',       'default' => '#ffffff' ),
            'description_text'             => array( 'type' => 'textarea',    'default' => '' ),
            'show_description'             => array( 'type' => 'yesno',       'default' => 'no' ),
            'show_payment_purpose'         => array( 'type' => 'yesno',       'default' => 'no' ),
            'payment_purpose_required'     => array( 'type' => 'yesno',       'default' => 'no' ),
            'payment_purpose_label'        => array( 'type' => 'text',        'default' => __( '📝 Payment For:', 'donations-custom-payment' ) ),
            'show_tracking_code'           => array( 'type' => 'yesno',       'default' => 'no' ),
            'tracking_code_required'       => array( 'type' => 'yesno',       'default' => 'no' ),
            'tracking_code_label'          => array( 'type' => 'text',        'default' => __( '🔖 Tracking Code:', 'donations-custom-payment' ) ),
            'show_thank_you'               => array( 'type' => 'yesno',       'default' => 'no' ),
            'thank_you_title'              => array( 'type' => 'text',        'default' => __( '🎉 Thank you for your payment!', 'donations-custom-payment' ) ),
            'thank_you_message'            => array( 'type' => 'textarea',    'default' => '' ),
            'form_title_color'             => array( 'type' => 'color',       'default' => '#333333' ),
            'field_label_color'            => array( 'type' => 'color',       'default' => '#333333' ),
            'input_text_color'             => array( 'type' => 'color',       'default' => '#333333' ),
            'button_text_color'            => array( 'type' => 'color',       'default' => '#ffffff' ),
            'description_bg_color'         => array( 'type' => 'color',       'default' => '#f8f9fa' ),
            'description_text_color'       => array( 'type' => 'color',       'default' => '#495057' ),
            'preset_amounts_label'         => array( 'type' => 'text',        'default' => __( '⚡ Suggested Amounts:', 'donations-custom-payment' ) ),
            'show_preset_amounts'          => array( 'type' => 'yesno',       'default' => 'yes' ),
            'preset_btn_bg_color'          => array( 'type' => 'color',       'default' => '#f9f9f9' ),
            'preset_btn_text_color'        => array( 'type' => 'color',       'default' => '#333333' ),
            'amount_info_text_color'       => array( 'type' => 'color',       'default' => '#666666' ),
            'amount_info_min_text'         => array( 'type' => 'text',        'default' => __( 'Minimum:', 'donations-custom-payment' ) ),
            'amount_info_max_text'         => array( 'type' => 'text',        'default' => __( 'Maximum:', 'donations-custom-payment' ) ),
            'button_color_alpha'           => array( 'type' => 'alpha',       'default' => 1.0 ),
            'form_bg_color_alpha'          => array( 'type' => 'alpha',       'default' => 1.0 ),
            'amount_field_bg_color_alpha'  => array( 'type' => 'alpha',       'default' => 1.0 ),
            'description_bg_color_alpha'   => array( 'type' => 'alpha',       'default' => 1.0 ),
            'form_title_color_alpha'       => array( 'type' => 'alpha',       'default' => 1.0 ),
            'field_label_color_alpha'      => array( 'type' => 'alpha',       'default' => 1.0 ),
            'input_text_color_alpha'       => array( 'type' => 'alpha',       'default' => 1.0 ),
            'button_text_color_alpha'      => array( 'type' => 'alpha',       'default' => 1.0 ),
            'description_text_color_alpha' => array( 'type' => 'alpha',       'default' => 1.0 ),
            'preset_btn_bg_color_alpha'    => array( 'type' => 'alpha',       'default' => 1.0 ),
            'preset_btn_text_color_alpha'  => array( 'type' => 'alpha',       'default' => 1.0 ),
            'amount_info_text_color_alpha' => array( 'type' => 'alpha',       'default' => 1.0 ),
            'product_description'          => array( 'type' => 'textarea',    'default' => '' ),
            'product_image_id'             => array( 'type' => 'int',         'default' => 0 ),
        );
    }

    /**
     * Get form settings.
     *
     * Reads the single settings option, fills in schema defaults for any
     * missing keys and appends live currency information.
     */
    public static function get_form_settings() {
        if ( null === self::$settings_cache ) {
            $saved = get_option( self::SETTINGS_OPTION, array() );

            if ( ! is_array( $saved ) ) {
                $saved = array();
            }

            $settings = array();

            foreach ( self::get_settings_schema() as $key => $field ) {
                $settings[ $key ] = array_key_exists( $key, $saved ) ? $saved[ $key ] : $field['default'];
            }

            $settings['min_amount']       = absint( $settings['min_amount'] );
            $settings['max_amount']       = absint( $settings['max_amount'] );
            $settings['product_image_id'] = absint( $settings['product_image_id'] );

            self::$settings_cache = $settings;
        }

        $settings                  = self::$settings_cache;
        $settings['currency_info'] = self::get_currency_info();

        return $settings;
    }

    /**
     * Reset the runtime settings cache (call after saving settings).
     */
    public static function flush_settings_cache() {
        self::$settings_cache = null;
    }

}
