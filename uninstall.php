<?php
/**
 * Uninstall handler for Donations & Custom Amount for WooCommerce.
 *
 * Runs when the plugin is deleted from the Plugins screen. It removes only the
 * plugin's OWN configuration (its options) and its cached data (transients).
 *
 * It deliberately does NOT delete the WooCommerce payment product, its category
 * or any orders: those are part of the store's commerce history (real orders
 * reference the product), so removing them could damage order records. If you
 * ever want to remove the payment product, delete it manually from
 * Products in WooCommerce. Keeping it also means a later re-install reuses the
 * same product (matched by SKU), so past reports stay linked.
 *
 * @package Donations_Custom_Payment
 * @version 7.7.2
 * @author Mostafa Sadeghi
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Check if user has permission to uninstall
if ( ! current_user_can( 'activate_plugins' ) ) {
    return;
}

// Remove the consolidated settings option (7.7.0+)
delete_option( 'donations_custom_payment_settings' );

// Remove legacy per-key plugin options (pre-7.7.0 installs)
delete_option( 'donations_custom_payment_min_amount' );
delete_option( 'donations_custom_payment_max_amount' );
delete_option( 'donations_custom_payment_product_name' );
delete_option( 'donations_custom_payment_preset_amounts' );
delete_option( 'donations_custom_payment_form_title' );
delete_option( 'donations_custom_payment_show_form_title' );
delete_option( 'donations_custom_payment_button_text' );
delete_option( 'donations_custom_payment_button_color' );
delete_option( 'donations_custom_payment_form_bg_color' );
delete_option( 'donations_custom_payment_show_amount_info' );
delete_option( 'donations_custom_payment_amount_field_label' );
delete_option( 'donations_custom_payment_amount_field_bg_color' );
delete_option( 'donations_custom_payment_description_text' );
delete_option( 'donations_custom_payment_show_description' );
delete_option( 'donations_custom_payment_form_title_color' );
delete_option( 'donations_custom_payment_field_label_color' );
delete_option( 'donations_custom_payment_input_text_color' );
delete_option( 'donations_custom_payment_button_text_color' );
delete_option( 'donations_custom_payment_description_bg_color' );
delete_option( 'donations_custom_payment_description_text_color' );
delete_option( 'donations_custom_payment_preset_btn_bg_color' );
delete_option( 'donations_custom_payment_preset_btn_text_color' );
delete_option( 'donations_custom_payment_amount_info_text_color' );
delete_option( 'donations_custom_payment_form_bg_color_alpha' );
delete_option( 'donations_custom_payment_form_title_color_alpha' );
delete_option( 'donations_custom_payment_field_label_color_alpha' );
delete_option( 'donations_custom_payment_input_text_color_alpha' );
delete_option( 'donations_custom_payment_button_color_alpha' );
delete_option( 'donations_custom_payment_button_text_color_alpha' );
delete_option( 'donations_custom_payment_description_bg_color_alpha' );
delete_option( 'donations_custom_payment_description_text_color_alpha' );
delete_option( 'donations_custom_payment_amount_field_bg_color_alpha' );
delete_option( 'donations_custom_payment_preset_btn_bg_color_alpha' );
delete_option( 'donations_custom_payment_preset_btn_text_color_alpha' );
delete_option( 'donations_custom_payment_amount_info_text_color_alpha' );
delete_option( 'donations_custom_payment_preset_amounts_label' );
delete_option( 'donations_custom_payment_amount_info_min_text' );
delete_option( 'donations_custom_payment_amount_info_max_text' );
delete_option( 'donations_custom_payment_product_description' );
delete_option( 'donations_custom_payment_product_image_id' );

// Clear cached reports (current and legacy cache keys). The WooCommerce payment
// product, its category and all orders are intentionally left untouched.
delete_transient( 'donations_custom_payment_stats' );
delete_transient( 'donations_custom_payment_orders' );
delete_transient( 'donations_custom_payment_orders_v2' );
delete_transient( 'donations_custom_payment_orders_v3' );
