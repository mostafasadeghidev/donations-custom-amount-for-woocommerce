<?php
/**
 * Admin settings page view
 *
 * Expects $view_args with:
 * - settings      (array) Plugin settings
 * - currency_info (array) Currency information from WooCommerce
 * - product_info  (array) Payment product information
 *
 * @package Donations_Custom_Payment
 * @version 7.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// This partial is always include()d from within a class method, so the
// variables here are locals in that method scope, not real globals. The prefix
// sniff cannot see the include context, so it is a false positive.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Scoped template variables; see note above.
$settings      = $view_args['settings'];
$currency_info = $view_args['currency_info'];
$product_info  = $view_args['product_info'];
?>
<div class="wrap">
    <h1>
        <?php echo esc_html( __( '⚙️ Custom Amount Settings', 'donations-custom-payment' ) ); ?>
        <a href="<?php echo esc_url( admin_url( 'admin.php?page=donations-custom-payment-reports' ) ); ?>" class="page-title-action"><?php echo esc_html( __( 'Reports', 'donations-custom-payment' ) ); ?></a>
    </h1>

    <div class="cpf-admin-container cpf-js-tabs">

        <?php // With JavaScript disabled, reveal every tab panel so the page stays fully usable. ?>
        <noscript>
            <style>
                .cpf-js-tabs .cpf-tab-content {
                    display: block !important;
                    position: static !important;
                    visibility: visible !important;
                    opacity: 1 !important;
                    height: auto !important;
                    overflow: visible !important;
                }
            </style>
        </noscript>

        <!-- General Stats -->
        <div class="cpf-stats">
            <div class="cpf-stat-card">
                <div class="cpf-stat-number"><?php echo esc_html( number_format( $settings['min_amount'] ) ); ?></div>
                <div class="cpf-stat-label"><?php
                // translators: %s is the currency name
                echo sprintf( esc_html( __( 'Minimum Amount (%s)', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?></div>
            </div>
            <div class="cpf-stat-card">
                <div class="cpf-stat-number"><?php echo esc_html( number_format( $settings['max_amount'] ) ); ?></div>
                <div class="cpf-stat-label"><?php
                // translators: %s is the currency name
                echo sprintf( esc_html( __( 'Maximum Amount (%s)', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?></div>
            </div>
            <div class="cpf-stat-card">
                <div class="cpf-stat-number"><?php echo esc_html( count( array_filter( explode( ',', $settings['preset_amounts'] ) ) ) ); ?></div>
                <div class="cpf-stat-label"><?php echo esc_html( __( 'Suggested Options', 'donations-custom-payment' ) ); ?></div>
            </div>
            <div class="cpf-stat-card cpf-stat-card-pink">
                <div class="cpf-stat-number"><?php echo esc_html( $currency_info['symbol'] ); ?></div>
                <div class="cpf-stat-label"><?php
                // translators: %s is the currency name
                echo sprintf( esc_html( __( 'Current Currency: %s', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?></div>
            </div>
        </div>

        <!-- Usage Guide -->
        <div class="cpf-shortcode-box">
            <h3><?php echo esc_html( __( '📝 How to Use:', 'donations-custom-payment' ) ); ?></h3>
            <p><?php echo esc_html( __( 'To display the payment form on any page or post, use the shortcode below:', 'donations-custom-payment' ) ); ?></p>
            <p><code>[donations_custom_payment_form]</code></p>

            <div class="cpf-guide-note">
                <h4><?php echo esc_html( __( '🔗 Support for links containing amounts', 'donations-custom-payment' ) ); ?></h4>
                <p>
                    <?php echo esc_html( __( 'This plugin supports links containing amounts. Example:', 'donations-custom-payment' ) ); ?>
                </p>
                <p>
                    <code><?php echo esc_url( home_url( '/pay/?55000' ) ); ?></code>
                </p>
                <p>
                    <?php echo esc_html( __( 'In this example, the amount 55000 is automatically placed in the amount field.', 'donations-custom-payment' ) ); ?>
                </p>
                <p>
                    <?php echo esc_html( __( 'You can also pass an optional description that pre-fills the "Payment For" field:', 'donations-custom-payment' ) ); ?>
                </p>
                <p>
                    <code><?php echo esc_url( home_url( '/pay/?amount=55000&desc=Installment 2' ) ); ?></code>
                </p>
                <p class="cpf-note-muted">
                    <?php echo esc_html( __( 'Note: the "Payment For" field must be enabled in the settings for the description to be filled in.', 'donations-custom-payment' ) ); ?>
                </p>
                <p class="cpf-note-muted">
                    <strong><?php echo esc_html( __( 'Note:', 'donations-custom-payment' ) ); ?></strong>
                    <?php echo esc_html( __( 'To use this feature, create a page or post with the name "pay" or any name you want, and place the shortcode in it.', 'donations-custom-payment' ) ); ?>
                </p>
            </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="cpf-tabs">
            <ul class="cpf-tab-nav">
                <li><a href="#tab-general" class="cpf-tab-link active" data-tab="general"><?php echo esc_html( __( '⚙️ General Settings', 'donations-custom-payment' ) ); ?></a></li>
                <li><a href="#tab-content" class="cpf-tab-link" data-tab="content"><?php echo esc_html( __( '📝 Texts and Titles', 'donations-custom-payment' ) ); ?></a></li>
                <li><a href="#tab-design" class="cpf-tab-link" data-tab="design"><?php echo esc_html( __( '🎨 Colors and Design', 'donations-custom-payment' ) ); ?></a></li>
                <li><a href="#tab-help" class="cpf-tab-link" data-tab="help"><?php echo esc_html( __( '❓ Guide', 'donations-custom-payment' ) ); ?></a></li>
            </ul>
        </div>

        <form id="cpf-settings-form" method="post" action="">
            <?php wp_nonce_field( 'donations_custom_payment_save_settings_action', 'donations_custom_payment_settings_nonce' ); ?>

            <!-- General Settings Tab -->
            <div id="tab-general" class="cpf-tab-content active">
                <?php include __DIR__ . '/admin-tab-general.php'; ?>
            </div>

            <!-- Texts and Titles Tab -->
            <div id="tab-content" class="cpf-tab-content">
                <?php include __DIR__ . '/admin-tab-content.php'; ?>
            </div>

            <!-- Colors and Design Tab -->
            <div id="tab-design" class="cpf-tab-content">
                <?php include __DIR__ . '/admin-tab-design.php'; ?>
            </div>

            <div class="cpf-save-wrap">
                <?php submit_button( __( 'Save Settings', 'donations-custom-payment' ), 'primary', 'donations_custom_payment_save_settings' ); ?>
            </div>
        </form>

        <!-- Guide Tab (outside the settings form) -->
        <div id="tab-help" class="cpf-tab-content">
            <?php include __DIR__ . '/admin-tab-help.php'; ?>
        </div>
    </div>
</div>
