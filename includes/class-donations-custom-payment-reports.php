<?php
/**
 * Reports class for Custom Payment Form plugin
 *
 * Storage-agnostic reporting: order IDs are discovered from two complementary
 * sources - the per-order meta flag (via wc_get_orders) and the payment
 * product's line item - so a deleted or renamed product can never hide the
 * history. Order data is then read through the WooCommerce CRUD API
 * (wc_get_order). The same single code path therefore works identically with
 * High-Performance Order Storage (HPOS) and with legacy WordPress post storage.
 * See discover_order_ids() for details.
 *
 * Results are cached in a transient and invalidated when orders change.
 *
 * @package Donations_Custom_Payment
 * @version 7.7.2
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Reports {

    /**
     * Transient key for the cached orders index.
     * Versioned suffix: bump when the row structure changes.
     */
    const CACHE_KEY = 'donations_custom_payment_orders_v3';

    /**
     * Cache lifetime in seconds
     */
    const CACHE_TTL = 300;

    /**
     * Orders per page in the reports table
     */
    const PER_PAGE = 20;

    /**
     * Statuses counted as successful payments
     *
     * @var array
     */
    private static $success_statuses = array( 'completed', 'processing' );

    /**
     * Statuses excluded from the report entirely
     *
     * @var array
     */
    private static $excluded_statuses = array( 'trash', 'auto-draft', 'checkout-draft', 'draft' );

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
        // Invalidate the cached report whenever orders change
        add_action( 'woocommerce_new_order', array( __CLASS__, 'flush_cache' ) );
        add_action( 'woocommerce_order_status_changed', array( __CLASS__, 'flush_cache' ) );
        add_action( 'woocommerce_delete_order', array( __CLASS__, 'flush_cache' ) );
        add_action( 'woocommerce_trash_order', array( __CLASS__, 'flush_cache' ) );

        // CSV export endpoint (admin-post.php)
        add_action( 'admin_post_donations_custom_payment_export_csv', array( __CLASS__, 'handle_csv_export' ) );

        // Live search endpoint (admin-ajax.php)
        add_action( 'wp_ajax_donations_custom_payment_reports_search', array( __CLASS__, 'handle_live_search' ) );
    }

    /**
     * Delete the cached orders index
     */
    public static function flush_cache() {
        delete_transient( self::CACHE_KEY );
    }

    /**
     * Get the index of all orders created through this plugin.
     *
     * Each row: id, timestamp (site-local), date (formatted), status
     * (without wc- prefix), first_name, last_name, email, total, edit_url.
     *
     * @return array
     */
    public static function get_orders_index() {
        $index = get_transient( self::CACHE_KEY );

        if ( is_array( $index ) ) {
            return $index;
        }

        $index = array();

        if ( function_exists( 'wc_get_order' ) ) {
            foreach ( self::discover_order_ids() as $order_id ) {
                $order = wc_get_order( $order_id );

                // Skip refunds and invalid orders
                if ( ! $order instanceof WC_Order ) {
                    continue;
                }

                // Skip trashed orders and drafts
                if ( in_array( $order->get_status(), self::$excluded_statuses, true ) ) {
                    continue;
                }

                $date      = $order->get_date_created();
                $timestamp = $date ? $date->getOffsetTimestamp() : 0;

                $index[] = array(
                    'id'         => $order->get_id(),
                    'timestamp'  => $timestamp,
                    'date'       => $date ? date_i18n( 'Y/m/d H:i', $timestamp ) : '',
                    'status'     => $order->get_status(),
                    'first_name' => $order->get_billing_first_name(),
                    'last_name'  => $order->get_billing_last_name(),
                    'email'      => $order->get_billing_email(),
                    'total'      => (float) $order->get_total(),
                    'purpose'    => (string) $order->get_meta( '_donations_custom_payment_purpose' ),
                    'code'       => (string) $order->get_meta( '_donations_custom_payment_code' ),
                    'edit_url'   => $order->get_edit_order_url(),
                );
            }

            // Newest first
            usort(
                $index,
                function ( $a, $b ) {
                    return $b['timestamp'] <=> $a['timestamp'];
                }
            );
        }

        set_transient( self::CACHE_KEY, $index, self::CACHE_TTL );

        return $index;
    }

    /**
     * Collect the IDs of every order created through this plugin.
     *
     * Two complementary sources are merged so that a single deleted or renamed
     * payment product can never hide the payment history:
     *
     *   1. The per-order meta flag (_donations_custom_payment = yes) written on
     *      every submission. Queried through wc_get_orders(), so it works on
     *      both HPOS and legacy storage and does not depend on the product.
     *   2. The payment product's line item (looked up by SKU). Kept as a
     *      fallback so orders created before the meta flag existed are still
     *      found. The order item tables are shared by both storage modes.
     *
     * The union guarantees every order visible today stays visible, while
     * removing the previous hard dependency on the product / SKU. In normal
     * operation both sources return the same orders, so the result is identical
     * to the old product-only lookup.
     *
     * @return int[] Unique, positive order IDs.
     */
    private static function discover_order_ids() {
        $ids = array();

        // Source 1: the per-order meta flag (storage-agnostic CRUD query).
        if ( function_exists( 'wc_get_orders' ) ) {
            $meta_ids = wc_get_orders(
                array(
                    'limit'      => -1,
                    'return'     => 'ids',
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
                    'meta_key'   => '_donations_custom_payment',
                    // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
                    'meta_value' => 'yes',
                )
            );

            if ( is_array( $meta_ids ) ) {
                $ids = $meta_ids;
            }
        }

        // Source 2: the payment product's line item (legacy fallback).
        if ( function_exists( 'wc_get_product_id_by_sku' ) ) {
            $product_id = wc_get_product_id_by_sku( 'custom-payment-fee' );

            if ( $product_id ) {
                global $wpdb;

                // The WooCommerce order item tables are shared between HPOS and
                // legacy storage, so this lookup is storage-agnostic.
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Result is cached in a transient by the caller.
                $product_order_ids = $wpdb->get_col(
                    $wpdb->prepare(
                        "SELECT DISTINCT items.order_id
                         FROM {$wpdb->prefix}woocommerce_order_items items
                         INNER JOIN {$wpdb->prefix}woocommerce_order_itemmeta itemmeta
                             ON items.order_item_id = itemmeta.order_item_id
                         WHERE itemmeta.meta_key = '_product_id'
                         AND itemmeta.meta_value = %d",
                        $product_id
                    )
                );

                if ( is_array( $product_order_ids ) ) {
                    $ids = array_merge( $ids, $product_order_ids );
                }
            }
        }

        // Normalise to a unique list of positive integers.
        $ids = array_filter( array_map( 'absint', $ids ) );

        return array_values( array_unique( $ids ) );
    }

    /**
     * Filter index rows by date range and search term.
     *
     * @param array  $rows        Rows from get_orders_index().
     * @param string $date_filter One of all|today|week|month|year|custom.
     * @param string $search      Search term (order id, name, email or purpose).
     * @param string $date_from   Y-m-d start date (used when $date_filter is custom).
     * @param string $date_to     Y-m-d end date (used when $date_filter is custom).
     * @return array
     */
    public static function filter_rows( $rows, $date_filter = 'all', $search = '', $date_from = '', $date_to = '' ) {
        $search = trim( (string) $search );

        // Site-local timestamp, to match the getOffsetTimestamp() values in the index.
        // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- Intentional: compared against WC_DateTime::getOffsetTimestamp().
        $now = current_time( 'timestamp' );

        // Custom range boundaries. Index timestamps are site-local
        // pseudo-epochs, so the boundaries are parsed as UTC to match.
        $from_ts = 0;
        $to_ts   = 0;

        if ( 'custom' === $date_filter ) {
            if ( '' !== $date_from ) {
                $from_ts = (int) strtotime( $date_from . ' 00:00:00 UTC' );
            }
            if ( '' !== $date_to ) {
                $to_ts = (int) strtotime( $date_to . ' 23:59:59 UTC' );
            }
        }

        $filtered = array();

        foreach ( $rows as $row ) {
            if ( 'custom' === $date_filter ) {
                if ( $from_ts && $row['timestamp'] < $from_ts ) {
                    continue;
                }
                if ( $to_ts && $row['timestamp'] > $to_ts ) {
                    continue;
                }
            } elseif ( 'all' !== $date_filter && ! self::matches_date_filter( $row['timestamp'], $date_filter, $now ) ) {
                continue;
            }

            if ( '' !== $search && ! self::matches_search( $row, $search ) ) {
                continue;
            }

            $filtered[] = $row;
        }

        return $filtered;
    }

    /**
     * Validate a Y-m-d date string; returns the value or an empty string.
     */
    private static function sanitize_date( $value ) {
        $value = sanitize_text_field( (string) $value );
        return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
    }

    /**
     * Validate a date filter value against the allowed list.
     */
    private static function sanitize_date_filter( $value ) {
        $value = sanitize_text_field( (string) $value );
        return in_array( $value, array( 'all', 'today', 'week', 'month', 'year', 'custom' ), true ) ? $value : 'all';
    }

    /**
     * Check a row timestamp against a date filter.
     */
    private static function matches_date_filter( $timestamp, $date_filter, $now ) {
        switch ( $date_filter ) {
            case 'today':
                return gmdate( 'Y-m-d', $timestamp ) === gmdate( 'Y-m-d', $now );
            case 'week':
                return $timestamp >= ( $now - WEEK_IN_SECONDS );
            case 'month':
                return $timestamp >= ( $now - MONTH_IN_SECONDS );
            case 'year':
                return $timestamp >= ( $now - YEAR_IN_SECONDS );
            default:
                return true;
        }
    }

    /**
     * Check a row against a search term.
     *
     * Searchable fields: order id, customer name, email, "Payment For",
     * tracking code and amount (both raw "34000" and formatted "34,000").
     */
    private static function matches_search( $row, $search ) {
        $purpose    = isset( $row['purpose'] ) ? $row['purpose'] : '';
        $code       = isset( $row['code'] ) ? $row['code'] : '';
        $amount_raw = (string) $row['total'];
        $amount_fmt = number_format( (float) $row['total'] );

        $haystack = $row['id'] . ' ' . $row['first_name'] . ' ' . $row['last_name'] . ' ' . $row['email']
            . ' ' . $purpose . ' ' . $code . ' ' . $amount_raw . ' ' . $amount_fmt;

        if ( function_exists( 'mb_stripos' ) ) {
            return false !== mb_stripos( $haystack, $search );
        }

        return false !== stripos( $haystack, $search );
    }

    /**
     * Compute stats (count, sum, average) for a set of rows.
     *
     * @param array $rows            Rows to aggregate.
     * @param bool  $only_successful Restrict to completed/processing orders.
     * @return array
     */
    public static function get_stats( $rows, $only_successful = false ) {
        $count = 0;
        $sum   = 0.0;

        foreach ( $rows as $row ) {
            if ( $only_successful && ! in_array( $row['status'], self::$success_statuses, true ) ) {
                continue;
            }
            $count++;
            $sum += (float) $row['total'];
        }

        return array(
            'total_orders' => $count,
            'total_amount' => $sum,
            'avg_amount'   => $count > 0 ? $sum / $count : 0,
        );
    }

    /**
     * Build a reports URL with the given filter arguments and a fresh nonce.
     *
     * @param array $args Extra query args (date_filter, search, paged).
     * @return string
     */
    public static function filter_url( $args = array() ) {
        $args = array_merge(
            array(
                'page' => 'donations-custom-payment-reports',
            ),
            $args,
            array(
                'reports_nonce' => wp_create_nonce( 'donations_custom_payment_reports_filter' ),
            )
        );

        return add_query_arg( $args, admin_url( 'admin.php' ) );
    }

    /**
     * Stream the filtered report as a CSV download (admin-post handler).
     */
    public static function handle_csv_export() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to export reports.', 'donations-custom-payment' ) );
        }

        if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'donations_custom_payment_export_csv' ) ) {
            wp_die( esc_html( Donations_Custom_Payment_Helpers::get_error_message( 'security' ) ) );
        }

        $date_filter = isset( $_GET['date_filter'] ) ? self::sanitize_date_filter( sanitize_text_field( wp_unslash( $_GET['date_filter'] ) ) ) : 'all';
        $search      = isset( $_GET['search'] ) ? sanitize_text_field( wp_unslash( $_GET['search'] ) ) : '';
        $date_from   = isset( $_GET['date_from'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) ) : '';
        $date_to     = isset( $_GET['date_to'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) ) : '';

        $rows          = self::filter_rows( self::get_orders_index(), $date_filter, $search, $date_from, $date_to );
        $currency_info = Donations_Custom_Payment_Helpers::get_currency_info();
        $filename      = 'custom-payments-' . gmdate( 'Y-m-d-His' ) . '.csv';

        nocache_headers();
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

        // UTF-8 BOM so Excel renders Persian/Arabic-script text correctly
        echo "\xEF\xBB\xBF";

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Streaming CSV directly to the response body.
        $output = fopen( 'php://output', 'w' );

        fputcsv(
            $output,
            array(
                __( 'Order Number', 'donations-custom-payment' ),
                __( 'Customer Name', 'donations-custom-payment' ),
                __( 'Email', 'donations-custom-payment' ),
                __( 'Amount', 'donations-custom-payment' ),
                __( 'Currency', 'donations-custom-payment' ),
                __( 'Tracking Code', 'donations-custom-payment' ),
                __( 'Payment For', 'donations-custom-payment' ),
                __( 'Date', 'donations-custom-payment' ),
                __( 'Status', 'donations-custom-payment' ),
            )
        );

        foreach ( $rows as $row ) {
            fputcsv(
                $output,
                array(
                    $row['id'],
                    self::csv_safe( trim( $row['first_name'] . ' ' . $row['last_name'] ) ),
                    self::csv_safe( $row['email'] ),
                    $row['total'],
                    $currency_info['code'],
                    self::csv_safe( isset( $row['code'] ) ? $row['code'] : '' ),
                    self::csv_safe( isset( $row['purpose'] ) ? $row['purpose'] : '' ),
                    $row['date'],
                    wc_get_order_status_name( $row['status'] ),
                )
            );
        }

        // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Closing the output stream.
        fclose( $output );

        exit;
    }

    /**
     * Neutralize CSV formula injection in user-supplied values.
     */
    private static function csv_safe( $value ) {
        $value = (string) $value;

        if ( '' !== $value && in_array( $value[0], array( '=', '+', '-', '@' ), true ) ) {
            $value = "'" . $value;
        }

        return $value;
    }

    /**
     * Build the CSV export URL for the current filters.
     */
    public static function export_url( $date_filter = 'all', $search = '', $date_from = '', $date_to = '' ) {
        $args = array(
            'action'      => 'donations_custom_payment_export_csv',
            'date_filter' => $date_filter,
            'search'      => $search,
        );

        if ( '' !== $date_from ) {
            $args['date_from'] = $date_from;
        }
        if ( '' !== $date_to ) {
            $args['date_to'] = $date_to;
        }

        return wp_nonce_url(
            add_query_arg( $args, admin_url( 'admin-post.php' ) ),
            'donations_custom_payment_export_csv'
        );
    }

    /**
     * Build all data needed by the reports views for the given filters.
     *
     * @return array View args for admin-reports.php / admin-reports-table.php.
     */
    private static function get_report_view_args( $date_filter, $search, $page, $date_from = '', $date_to = '' ) {
        $per_page = self::PER_PAGE;
        $offset   = ( $page - 1 ) * $per_page;

        // Build data from the cached, storage-agnostic index
        $all_rows  = self::get_orders_index();
        $date_rows = self::filter_rows( $all_rows, $date_filter, '', $date_from, $date_to );

        $stats            = self::get_stats( $date_rows );
        $successful_stats = self::get_stats( $date_rows, true );

        $filtered     = self::filter_rows( $all_rows, $date_filter, $search, $date_from, $date_to );
        $total_orders = count( $filtered );
        $total_pages  = (int) ceil( $total_orders / $per_page );
        $orders       = array_slice( $filtered, $offset, $per_page );

        // Show the "Payment For" / "Tracking Code" columns when the matching
        // field is enabled or any filtered order actually has that value.
        $settings     = Donations_Custom_Payment_Helpers::get_form_settings();
        $show_purpose = ( 'yes' === $settings['show_payment_purpose'] );
        $show_code    = ( 'yes' === $settings['show_tracking_code'] );

        if ( ! $show_purpose || ! $show_code ) {
            foreach ( $filtered as $filtered_row ) {
                if ( ! $show_purpose && ! empty( $filtered_row['purpose'] ) ) {
                    $show_purpose = true;
                }
                if ( ! $show_code && ! empty( $filtered_row['code'] ) ) {
                    $show_code = true;
                }
                if ( $show_purpose && $show_code ) {
                    break;
                }
            }
        }

        return array(
            'hpos_info'        => Donations_Custom_Payment_Helpers::get_hpos_debug_info(),
            'stats'            => $stats,
            'successful_stats' => $successful_stats,
            'currency_info'    => Donations_Custom_Payment_Helpers::get_currency_info(),
            'orders'           => $orders,
            'total_orders'     => $total_orders,
            'total_pages'      => $total_pages,
            'page'             => $page,
            'per_page'         => $per_page,
            'date_filter'      => $date_filter,
            'search'           => $search,
            'date_from'        => $date_from,
            'date_to'          => $date_to,
            'show_purpose'     => $show_purpose,
            'show_code'        => $show_code,
        );
    }

    /**
     * Render the results partial (table + pagination) for the given view args.
     */
    private static function render_results_partial( $view_args ) {
        $view_file = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . 'includes/views/admin-reports-table.php';

        if ( file_exists( $view_file ) ) {
            include $view_file;
        }
    }

    /**
     * Handle the live search AJAX request: returns the rendered results
     * partial for the requested filters.
     */
    public static function handle_live_search() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'You do not have permission to view reports.', 'donations-custom-payment' ) ), 403 );
        }

        check_ajax_referer( 'donations_custom_payment_reports_live', 'nonce' );

        $date_filter = isset( $_POST['date_filter'] ) ? self::sanitize_date_filter( sanitize_text_field( wp_unslash( $_POST['date_filter'] ) ) ) : 'all';
        $search      = isset( $_POST['search'] ) ? sanitize_text_field( wp_unslash( $_POST['search'] ) ) : '';
        $date_from   = isset( $_POST['date_from'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_POST['date_from'] ) ) ) : '';
        $date_to     = isset( $_POST['date_to'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_POST['date_to'] ) ) ) : '';
        $page        = isset( $_POST['paged'] ) ? max( 1, absint( wp_unslash( $_POST['paged'] ) ) ) : 1;

        $view_args = self::get_report_view_args( $date_filter, $search, $page, $date_from, $date_to );

        ob_start();
        self::render_results_partial( $view_args );
        $html = ob_get_clean();

        wp_send_json_success(
            array(
                'html'  => $html,
                'total' => $view_args['total_orders'],
            )
        );
    }

    /**
     * Render reports tab
     */
    public static function render_reports_tab() {
        // Get filter parameters with nonce verification for security
        $date_filter = 'all';
        $search      = '';
        $date_from   = '';
        $date_to     = '';
        $page        = 1;

        if ( isset( $_GET['date_filter'] ) || isset( $_GET['search'] ) || isset( $_GET['paged'] ) || isset( $_GET['date_from'] ) || isset( $_GET['date_to'] ) ) {
            if ( isset( $_GET['reports_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['reports_nonce'] ) ), 'donations_custom_payment_reports_filter' ) ) {
                $date_filter = isset( $_GET['date_filter'] ) ? self::sanitize_date_filter( sanitize_text_field( wp_unslash( $_GET['date_filter'] ) ) ) : 'all';
                $search      = isset( $_GET['search'] ) ? sanitize_text_field( wp_unslash( $_GET['search'] ) ) : '';
                $date_from   = isset( $_GET['date_from'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_GET['date_from'] ) ) ) : '';
                $date_to     = isset( $_GET['date_to'] ) ? self::sanitize_date( sanitize_text_field( wp_unslash( $_GET['date_to'] ) ) ) : '';
                $page        = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
            }
        }

        $view_args = self::get_report_view_args( $date_filter, $search, $page, $date_from, $date_to );

        $view_file = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . 'includes/views/admin-reports.php';

        if ( file_exists( $view_file ) ) {
            include $view_file;
        }
    }
}
