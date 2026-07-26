<?php
/**
 * Form handling class for Donations & Custom Payment
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.0
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Form {
    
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
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Register shortcode
        add_shortcode( 'donations_custom_payment_form', array( $this, 'display_form' ) );
        
        // Process form
        add_action( 'template_redirect', array( $this, 'process_form' ) );

        // Set custom price
        add_action( 'woocommerce_before_calculate_totals', array( $this, 'set_custom_price' ) );

        // Show the purpose / tracking code in cart/checkout review
        add_filter( 'woocommerce_get_item_data', array( $this, 'display_item_data_in_cart' ), 10, 2 );

        // Persist the purpose / tracking code on the order
        add_action( 'woocommerce_checkout_create_order_line_item', array( $this, 'add_order_item_meta' ), 10, 4 );

        // Custom thank-you message on the order-received page
        add_action( 'woocommerce_thankyou', array( $this, 'render_thank_you_message' ), 20 );
    }

    /**
     * Show a custom thank-you message on the order-received page, but only
     * for orders created through this plugin and only when enabled.
     *
     * @param int $order_id Order ID.
     */
    public function render_thank_you_message( $order_id ) {
        if ( ! $order_id || ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            return;
        }

        $order = wc_get_order( $order_id );

        if ( ! $order instanceof WC_Order ) {
            return;
        }

        // Only for our own orders
        if ( 'yes' !== $order->get_meta( '_donations_custom_payment' ) ) {
            return;
        }

        $settings = Donations_Custom_Payment_Helpers::get_form_settings();

        if ( 'yes' !== $settings['show_thank_you'] ) {
            return;
        }

        $title   = trim( (string) $settings['thank_you_title'] );
        $message = trim( (string) $settings['thank_you_message'] );

        if ( '' === $title && '' === $message ) {
            return;
        }

        // Accent color follows the form's button color for a branded look
        $accent = Donations_Custom_Payment_Helpers::hex_to_rgba( $settings['button_color'], $settings['button_color_alpha'] );

        // The thank-you box needs the frontend stylesheet on the order-received
        // page, which does not contain the shortcode.
        wp_enqueue_style( 'donations-custom-payment-front-style' );

        $view_file = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . 'includes/views/thank-you.php';

        if ( file_exists( $view_file ) ) {
            include $view_file;
        }
    }
    
    /**
     * Display payment form
     */
    public function display_form() {
        // Check if helper class exists
        if ( ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            return '<div class="cpf-error-message">' . esc_html__( 'Plugin error: Helper class not found.', 'donations-custom-payment' ) . '</div>';
        }

        // Get settings
        $settings = Donations_Custom_Payment_Helpers::get_form_settings();

        // Error message: an error code comes from the redirect and is mapped
        // to a known translated message - never raw URL text.
        $error_message = '';
        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- These are redirect messages, not form submissions
        if ( isset( $_GET['donations_custom_payment_error'] ) ) {
            $error_code    = sanitize_key( wp_unslash( $_GET['donations_custom_payment_error'] ) );
            $error_message = Donations_Custom_Payment_Helpers::get_error_message( $error_code );
        }
        // phpcs:enable WordPress.Security.NonceVerification.Recommended

        // Load the form's CSS/JS only now that the form is actually rendered
        if ( class_exists( 'Donations_Custom_Payment_Assets' ) ) {
            Donations_Custom_Payment_Assets::enqueue_front();
        }

        $view_args = array(
            'settings'       => $settings,
            'preset_amounts' => array_filter( array_map( 'absint', explode( ',', $settings['preset_amounts'] ) ) ),
            'error_message'  => $error_message,
        );

        $view_file = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . 'includes/views/form-front.php';

        if ( ! file_exists( $view_file ) ) {
            return '';
        }

        ob_start();
        include $view_file;
        return ob_get_clean();
    }
    
    /**
     * Process form and redirect to payment page
     */
    public function process_form() {
        // Check if form is submitted
        if ( ! isset( $_POST['donations_custom_payment_submit'] ) ) {
            return;
        }

        // Honeypot: a visually hidden field humans never see - bots fill it.
        // Triggered submissions are dropped silently.
        // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Anti-spam pre-check; nonce is verified right below.
        if ( ! empty( $_POST['donations_custom_payment_website'] ) ) {
            $this->redirect_back();
        }

        // Per-IP rate limit against burst submissions
        if ( $this->is_rate_limited() ) {
            $this->redirect_with_error( 'too_many' );
        }

        // Verify nonce for security
        if ( ! isset( $_POST['donations_custom_payment_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_nonce'] ) ), 'donations_custom_payment_nonce_action' ) ) {
            $this->redirect_with_error( 'security' );
        }

        // Time trap: humans need a few seconds between seeing the form and
        // submitting it; bots post instantly. A real user who was too quick
        // just retries and passes.
        if ( $this->is_submitted_too_fast() ) {
            $this->redirect_with_error( 'too_fast' );
        }

        // Check if WooCommerce is active
        if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'WC' ) ) {
            wp_die( esc_html( __( 'Please install and activate WooCommerce plugin first.', 'donations-custom-payment' ) ) );
        }

        // Check if helper class exists
        if ( ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            $this->redirect_with_error( 'error' );
        }

        // Get and validate amount
        if ( ! isset( $_POST['donations_custom_payment_amount'] ) ) {
            $this->redirect_with_error( 'empty_amount' );
        }
        $amount_raw = sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_amount'] ) );

        $validation = Donations_Custom_Payment_Helpers::validate_amount( $amount_raw );

        if ( ! $validation['valid'] ) {
            $this->redirect_with_error( $validation['code'] );
        }

        $amount = $validation['amount'];

        // Payment purpose (optional field, only honored when enabled in settings)
        $settings = Donations_Custom_Payment_Helpers::get_form_settings();
        $purpose  = '';

        if ( 'yes' === $settings['show_payment_purpose'] ) {
            if ( isset( $_POST['donations_custom_payment_purpose'] ) ) {
                $purpose = sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_purpose'] ) );
                $purpose = function_exists( 'mb_substr' ) ? mb_substr( $purpose, 0, 200 ) : substr( $purpose, 0, 200 );
            }

            if ( 'yes' === $settings['payment_purpose_required'] && '' === $purpose ) {
                $this->redirect_with_error( 'purpose_required' );
            }
        }

        // Tracking code (optional). Always captured when present so links
        // carrying ?code=... work even if the visible field is disabled.
        $code = '';
        if ( isset( $_POST['donations_custom_payment_code'] ) ) {
            $code = sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_code'] ) );
            $code = function_exists( 'mb_substr' ) ? mb_substr( $code, 0, 60 ) : substr( $code, 0, 60 );
        }

        if ( '' === $code && 'yes' === $settings['show_tracking_code'] && 'yes' === $settings['tracking_code_required'] ) {
            $this->redirect_with_error( 'code_required' );
        }

        // Empty cart to prevent conflicts
        WC()->cart->empty_cart();

        // Get (or create) the hidden payment product
        $product_id = Donations_Custom_Payment_Helpers::get_payment_product_id();

        if ( ! $product_id ) {
            $this->redirect_with_error( 'cart_error' );
        }

        // Add product to cart with custom price
        $cart_item_data = array(
            'custom_price' => $amount,
            'unique_key' => md5( microtime() . wp_rand() ) // Ensure unique item each time
        );

        if ( '' !== $purpose ) {
            $cart_item_data['payment_purpose'] = $purpose;
        }

        if ( '' !== $code ) {
            $cart_item_data['payment_code'] = $code;
        }

        try {
            WC()->cart->add_to_cart( $product_id, 1, 0, array(), $cart_item_data );
        } catch ( Exception $e ) {
            $this->redirect_with_error( 'cart_error' );
        }

        // Check if product was added to cart
        if ( WC()->cart->get_cart_contents_count() > 0 ) {
            // Redirect to checkout
            wp_safe_redirect( wc_get_checkout_url() );
            exit;
        }

        // If product wasn't added, show error
        $this->redirect_with_error( 'cart_error' );
    }

    /**
     * Show the purpose / tracking code under the product in cart & checkout.
     *
     * @param array $item_data Existing item data rows.
     * @param array $cart_item Cart item.
     * @return array
     */
    public function display_item_data_in_cart( $item_data, $cart_item ) {
        if ( ! empty( $cart_item['payment_purpose'] ) ) {
            $item_data[] = array(
                'key'   => __( 'Payment For', 'donations-custom-payment' ),
                'value' => wc_clean( $cart_item['payment_purpose'] ),
            );
        }

        if ( ! empty( $cart_item['payment_code'] ) ) {
            $item_data[] = array(
                'key'   => __( 'Tracking Code', 'donations-custom-payment' ),
                'value' => wc_clean( $cart_item['payment_code'] ),
            );
        }

        return $item_data;
    }

    /**
     * Persist the purpose / tracking code on the order.
     *
     * Adds visible line-item meta (shown in the admin order screen and
     * customer emails) plus hidden order meta with stable keys used by the
     * reports, CSV export and the orders-list column. Also flags the order
     * as a custom-payment order.
     *
     * @param WC_Order_Item_Product $item          Order line item.
     * @param string                $cart_item_key Cart item key.
     * @param array                 $values        Cart item values.
     * @param WC_Order              $order         Order object.
     */
    public function add_order_item_meta( $item, $cart_item_key, $values, $order ) {
        // Only our own line items carry a custom_price
        if ( ! isset( $values['custom_price'] ) ) {
            return;
        }

        // Flag the order so it can be identified at a glance
        $order->update_meta_data( '_donations_custom_payment', 'yes' );

        if ( ! empty( $values['payment_purpose'] ) ) {
            $item->add_meta_data( __( 'Payment For', 'donations-custom-payment' ), $values['payment_purpose'], true );
            $order->update_meta_data( '_donations_custom_payment_purpose', $values['payment_purpose'] );
        }

        if ( ! empty( $values['payment_code'] ) ) {
            $item->add_meta_data( __( 'Tracking Code', 'donations-custom-payment' ), $values['payment_code'], true );
            $order->update_meta_data( '_donations_custom_payment_code', $values['payment_code'] );
        }
    }

    /**
     * Per-IP rate limiting for form submissions.
     *
     * The limit is generous (15/minute by default) because mobile carriers
     * often place many users behind one shared IP (CGNAT). Filterable via
     * 'donations_custom_payment_rate_limit'; return 0 to disable.
     */
    private function is_rate_limited() {
        $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

        if ( '' === $ip ) {
            return false;
        }

        $limit = (int) apply_filters( 'donations_custom_payment_rate_limit', 15 );

        if ( $limit < 1 ) {
            return false;
        }

        $key   = 'donations_custom_payment_rl_' . md5( $ip );
        $count = (int) get_transient( $key );

        if ( $count >= $limit ) {
            return true;
        }

        set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

        return false;
    }

    /**
     * Time trap: reject submissions posted faster than a human could.
     *
     * The form embeds a signed render timestamp; the signature prevents
     * forgery and missing/invalid values are treated as too fast. Page
     * caching only makes the timestamp older, which still passes.
     * Threshold filterable via 'donations_custom_payment_min_submit_seconds'.
     */
    private function is_submitted_too_fast() {
        // phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce is verified in process_form() before this runs.
        $ts  = isset( $_POST['donations_custom_payment_ts'] ) ? absint( wp_unslash( $_POST['donations_custom_payment_ts'] ) ) : 0;
        $sig = isset( $_POST['donations_custom_payment_sig'] ) ? sanitize_text_field( wp_unslash( $_POST['donations_custom_payment_sig'] ) ) : '';
        // phpcs:enable WordPress.Security.NonceVerification.Missing

        if ( ! $ts || '' === $sig || ! hash_equals( wp_hash( 'donations_custom_payment' . $ts ), $sig ) ) {
            return true;
        }

        $min_seconds = (int) apply_filters( 'donations_custom_payment_min_submit_seconds', 3 );

        return ( time() - $ts ) < $min_seconds;
    }

    /**
     * Silently redirect back to the form without an error (honeypot hits).
     */
    private function redirect_back() {
        $url = wp_get_referer();

        if ( ! $url ) {
            $url = home_url( '/' );
        }

        wp_safe_redirect( $url );
        exit;
    }

    /**
     * Redirect back to the form with an error code and stop execution.
     */
    private function redirect_with_error( $code ) {
        $url = wp_get_referer();

        if ( ! $url ) {
            $url = home_url( '/' );
        }

        wp_safe_redirect( add_query_arg( 'donations_custom_payment_error', sanitize_key( $code ), $url ) );
        exit;
    }
    
    /**
     * Hook to set custom price before cart totals calculation
     */
    public function set_custom_price( $cart_obj ) {
        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
            return;
        }

        foreach ( $cart_obj->get_cart() as $key => $value ) {
            if ( isset( $value['custom_price'] ) ) {
                $value['data']->set_price( (float) $value['custom_price'] );
            }
        }
    }
}
