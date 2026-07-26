<?php
/**
 * Admin panel class for Custom Payment Form plugin
 *
 * Settings are stored in a single array option; sanitization and defaults
 * are driven by the schema in Donations_Custom_Payment_Helpers.
 * All page markup lives in includes/views/.
 *
 * @package Donations_Custom_Payment
 * @version 7.7.0
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Admin {

    /**
     * Class instance
     */
    private static $instance = null;

    /**
     * Whether settings were saved during this request
     */
    private $settings_saved = false;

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
        // Add settings menu
        add_action( 'admin_menu', array( $this, 'admin_menu' ) );

        // Save settings
        add_action( 'admin_init', array( $this, 'save_settings' ) );

        // Show admin notices (e.g. settings saved)
        add_action( 'admin_notices', array( $this, 'maybe_show_saved_notice' ) );

        // Add configure button on plugins page
        add_filter( 'plugin_action_links_' . plugin_basename( dirname( dirname( __FILE__ ) ) . '/donations-custom-payment.php' ), array( $this, 'add_plugin_action_links' ) );

        // "Custom Payment" column in the WooCommerce orders list (both storages)
        add_filter( 'manage_edit-shop_order_columns', array( $this, 'add_order_column' ) );
        add_action( 'manage_shop_order_posts_custom_column', array( $this, 'render_order_column_legacy' ), 10, 2 );
        add_filter( 'manage_woocommerce_page_wc-orders_columns', array( $this, 'add_order_column' ) );
        add_action( 'manage_woocommerce_page_wc-orders_custom_column', array( $this, 'render_order_column_hpos' ), 10, 2 );
    }

    /**
     * Add a "Custom Payment" column to the orders list, placed before the
     * order total for both legacy and HPOS order screens.
     */
    public function add_order_column( $columns ) {
        $new = array();

        foreach ( $columns as $key => $label ) {
            if ( 'order_total' === $key ) {
                $new['donations_custom_payment'] = __( 'Custom Payment', 'donations-custom-payment' );
            }
            $new[ $key ] = $label;
        }

        // Fallback if the total column was not found
        if ( ! isset( $new['donations_custom_payment'] ) ) {
            $new['donations_custom_payment'] = __( 'Custom Payment', 'donations-custom-payment' );
        }

        return $new;
    }

    /**
     * Render the column for legacy (post-based) order screens.
     */
    public function render_order_column_legacy( $column, $post_id ) {
        if ( 'donations_custom_payment' === $column ) {
            $this->render_order_column_content( wc_get_order( $post_id ) );
        }
    }

    /**
     * Render the column for HPOS order screens.
     */
    public function render_order_column_hpos( $column, $order ) {
        if ( 'donations_custom_payment' === $column ) {
            $this->render_order_column_content( $order );
        }
    }

    /**
     * Output the column content: a badge for custom-payment orders, showing
     * the tracking code when present.
     */
    private function render_order_column_content( $order ) {
        if ( ! $order instanceof WC_Order ) {
            echo '<span aria-hidden="true">&ndash;</span>';
            return;
        }

        if ( 'yes' !== $order->get_meta( '_donations_custom_payment' ) ) {
            echo '<span aria-hidden="true">&ndash;</span>';
            return;
        }

        $code = $order->get_meta( '_donations_custom_payment_code' );

        // Inline styles: this column renders on the WooCommerce orders screen
        // where the plugin's admin stylesheet is not enqueued.
        $base_style = 'display:inline-block;padding:2px 8px;border-radius:4px;font-size:12px;font-weight:600;line-height:1.6;';

        if ( '' !== $code ) {
            echo '<span style="' . esc_attr( $base_style . 'background:#e7f3ff;color:#0073aa;' ) . '">' . esc_html( $code ) . '</span>';
        } else {
            echo '<span style="' . esc_attr( $base_style . 'background:#eef7ee;color:#28a745;' ) . '">' . esc_html( __( 'Custom Payment', 'donations-custom-payment' ) ) . '</span>';
        }
    }

    /**
     * Display "settings saved" notice at the proper admin_notices hook
     */
    public function maybe_show_saved_notice() {
        if ( $this->settings_saved ) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( __( 'Settings saved successfully!', 'donations-custom-payment' ) ) . '</p></div>';
        }
    }

    /**
     * Add plugin menu to admin panel
     *
     * Top-level menu with two submenus: Settings and Reports.
     */
    public function admin_menu() {
        add_menu_page(
            __( 'Custom Amount Settings', 'donations-custom-payment' ),
            __( 'Custom Amount', 'donations-custom-payment' ),
            'manage_options',
            'donations-custom-payment-settings',
            array( $this, 'settings_page' ),
            'dashicons-money'
        );

        // Rename the auto-created first submenu entry to "Settings"
        add_submenu_page(
            'donations-custom-payment-settings',
            __( 'Custom Amount Settings', 'donations-custom-payment' ),
            __( 'Settings', 'donations-custom-payment' ),
            'manage_options',
            'donations-custom-payment-settings',
            array( $this, 'settings_page' )
        );

        // Reports as a standalone page
        add_submenu_page(
            'donations-custom-payment-settings',
            __( 'Reports', 'donations-custom-payment' ),
            __( 'Reports', 'donations-custom-payment' ),
            'manage_options',
            'donations-custom-payment-reports',
            array( $this, 'reports_page' )
        );
    }

    /**
     * Standalone reports page
     */
    public function reports_page() {
        if ( ! class_exists( 'Donations_Custom_Payment_Reports' ) ) {
            return;
        }

        echo '<div class="wrap">';
        echo '<h1>' . esc_html( __( 'Reports', 'donations-custom-payment' ) ) . '</h1>';
        Donations_Custom_Payment_Reports::render_reports_tab();
        echo '</div>';
    }

    /**
     * Save settings
     */
    public function save_settings() {
        if ( isset( $_POST['donations_custom_payment_save_settings'] ) &&
             isset( $_POST['donations_custom_payment_settings_nonce'] ) &&
             wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_settings_nonce'] ) ), 'donations_custom_payment_save_settings_action' ) &&
             current_user_can( 'manage_options' ) ) {
            $this->process_settings_save();
        }
    }

    /**
     * Sanitize, validate and persist all settings in one pass.
     */
    private function process_settings_save() {
        $schema   = Donations_Custom_Payment_Helpers::get_settings_schema();
        $settings = array();

        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce verification is done in save_settings() method
        foreach ( $schema as $key => $field ) {
            $post_key         = 'donations_custom_payment_' . $key;
            $raw              = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per-type below.
            $settings[ $key ] = $this->sanitize_setting( $raw, $field );
        }
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        // Relational validation
        if ( $settings['min_amount'] < 100 ) {
            $settings['min_amount'] = 1000;
        }
        if ( $settings['max_amount'] < $settings['min_amount'] ) {
            $settings['max_amount'] = $settings['min_amount'] * 100;
        }

        update_option( Donations_Custom_Payment_Helpers::SETTINGS_OPTION, $settings );
        Donations_Custom_Payment_Helpers::flush_settings_cache();

        // Keep the WooCommerce product in sync with the settings
        $this->update_product_in_woocommerce( $settings['product_name'], $settings['product_description'], $settings['product_image_id'] );

        // Notice is printed later on the admin_notices hook
        $this->settings_saved = true;
    }

    /**
     * Sanitize a single setting value according to its schema definition.
     *
     * @param mixed $raw   Raw (unslashed) submitted value or null.
     * @param array $field Schema definition with 'type' and 'default'.
     * @return mixed
     */
    private function sanitize_setting( $raw, $field ) {
        switch ( $field['type'] ) {
            case 'int':
                return absint( $raw );

            case 'alpha':
                if ( null === $raw || '' === $raw ) {
                    return 1.0;
                }
                return max( 0, min( 1, floatval( $raw ) ) );

            case 'yesno':
                return in_array( $raw, array( 'yes', 'no' ), true ) ? $raw : $field['default'];

            case 'color':
                $value = sanitize_hex_color( (string) $raw );
                return $value ? $value : $field['default'];

            case 'textarea':
                return sanitize_textarea_field( (string) $raw );

            case 'amount_list':
                $amounts = array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) );
                return implode( ',', $amounts );

            case 'text':
            default:
                $value = sanitize_text_field( (string) $raw );
                return ( '' === $value ) ? $field['default'] : $value;
        }
    }

    /**
     * Settings page
     */
    public function settings_page() {
        // Check if helper class exists
        if ( ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            echo '<div class="notice notice-error"><p>' . esc_html__( 'Plugin error: Helper class not found.', 'donations-custom-payment' ) . '</p></div>';
            return;
        }

        $view_args = array(
            'settings'      => Donations_Custom_Payment_Helpers::get_form_settings(),
            'currency_info' => Donations_Custom_Payment_Helpers::get_currency_info(),
            'product_info'  => $this->get_product_info(),
        );

        $view_file = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . 'includes/views/admin-settings-page.php';

        if ( file_exists( $view_file ) ) {
            include $view_file;
        }
    }

    /**
     * Get product information from WooCommerce
     */
    private function get_product_info() {
        $settings = Donations_Custom_Payment_Helpers::get_form_settings();

        $default_info = array(
            'exists'        => false,
            'name'          => $settings['product_name'],
            'description'   => $settings['product_description'],
            'image_id'      => $settings['product_image_id'],
            'image_url'     => '',
            'sku'           => 'custom-payment-fee',
            'last_modified' => ''
        );

        // Check if WooCommerce functions are available
        if ( ! function_exists( 'wc_get_product_id_by_sku' ) || ! function_exists( 'wc_get_product' ) ) {
            return $default_info;
        }

        // Search for product by SKU
        $product_id = wc_get_product_id_by_sku( 'custom-payment-fee' );

        if ( ! $product_id ) {
            return $default_info;
        }

        $product = wc_get_product( $product_id );
        if ( ! $product ) {
            return $default_info;
        }

        // Get product image
        $image_id  = $product->get_image_id();
        $image_url = '';
        if ( $image_id ) {
            $image_url = wp_get_attachment_image_url( $image_id, 'thumbnail' );
        }

        return array(
            'exists'        => true,
            'name'          => $product->get_name(),
            'description'   => $product->get_short_description(),
            'image_id'      => $image_id,
            'image_url'     => $image_url,
            'sku'           => $product->get_sku(),
            'last_modified' => $product->get_date_modified() ? $product->get_date_modified()->format( 'Y-m-d H:i:s' ) : ''
        );
    }

    /**
     * Update product in WooCommerce
     */
    private function update_product_in_woocommerce( $product_name, $description = '', $image_id = '' ) {
        // Check if WooCommerce is available
        if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'wc_get_product_id_by_sku' ) ) {
            return false;
        }

        // Sanitize inputs
        $product_name = sanitize_text_field( $product_name );
        $description  = sanitize_textarea_field( $description );
        $image_id     = absint( $image_id );

        // Create or get custom-payment-fee category
        $category_id = $this->get_or_create_category();

        // Get existing product or create it via the shared helper
        $product_id = wc_get_product_id_by_sku( 'custom-payment-fee' );

        if ( ! $product_id && class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            $product_id = Donations_Custom_Payment_Helpers::create_payment_product();
        }

        if ( ! $product_id ) {
            return false;
        }

        $product = wc_get_product( $product_id );

        if ( ! $product ) {
            return false;
        }

        $product->set_name( $product_name );

        // Update category
        if ( $category_id ) {
            $product->set_category_ids( array( $category_id ) );
        }

        // Set description (empty value removes it)
        $product->set_short_description( $description );

        // Set image (empty value removes it)
        $product->set_image_id( ! empty( $image_id ) ? $image_id : '' );

        // Save product
        return $product->save();
    }

    /**
     * Create or get custom-payment-fee category
     */
    private function get_or_create_category() {
        // Check if taxonomy functions are available
        if ( ! function_exists( 'get_term_by' ) || ! function_exists( 'wp_insert_term' ) ) {
            return 0;
        }

        // Search for existing category
        $category = get_term_by( 'slug', 'custom-payment-fee', 'product_cat' );

        if ( $category && ! is_wp_error( $category ) ) {
            return absint( $category->term_id );
        }

        // Create new category
        $result = wp_insert_term(
            __( 'Custom Payment Fee', 'donations-custom-payment' ),
            'product_cat',
            array(
                'slug' => 'custom-payment-fee',
                'description' => __( 'Products related to custom payment form', 'donations-custom-payment' )
            )
        );

        if ( is_wp_error( $result ) ) {
            return 0; // In case of error, without category
        }

        return isset( $result['term_id'] ) ? absint( $result['term_id'] ) : 0;
    }

    /**
     * Add configuration button on plugins page
     */
    public function add_plugin_action_links( $links ) {
        $settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=donations-custom-payment-settings' ) ) . '">' . esc_html( __( 'Configure', 'donations-custom-payment' ) ) . '</a>';
        array_unshift( $links, $settings_link );
        return $links;
    }

}
