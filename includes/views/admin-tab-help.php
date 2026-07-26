<?php
/**
 * Admin settings - Guide / Help tab view
 *
 * Included from admin-settings-page.php.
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
$cpf_pay_base = home_url( '/pay/' );
?>
<!-- How it works -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '💡 What this plugin does', 'donations-custom-payment' ) ); ?></h3>
    <p class="cpf-help-text">
        <?php echo esc_html( __( 'This plugin adds a form where visitors enter a custom amount and pay it through WooCommerce. It is ideal for two use cases:', 'donations-custom-payment' ) ); ?>
    </p>
    <ul class="cpf-help-list">
        <li><strong><?php echo esc_html( __( 'Donations / fundraising:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( __( 'supporters choose how much to give.', 'donations-custom-payment' ) ); ?></li>
        <li><strong><?php echo esc_html( __( 'Installment payments:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( __( 'a customer pays a purchase in several parts, one payment at a time.', 'donations-custom-payment' ) ); ?></li>
    </ul>
</div>

<!-- Basic usage -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '📝 Basic usage', 'donations-custom-payment' ) ); ?></h3>
    <p class="cpf-help-text">
        <?php echo esc_html( __( 'Create a page (for example named "pay"), and place this shortcode inside it:', 'donations-custom-payment' ) ); ?>
    </p>
    <p><code class="cpf-help-code">[donations_custom_payment_form]</code></p>
</div>

<!-- Smart links -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🔗 Smart payment links', 'donations-custom-payment' ) ); ?></h3>
    <p class="cpf-help-text">
        <?php echo esc_html( __( 'You can pre-fill the form through the link you send to customers. Three optional parameters are supported:', 'donations-custom-payment' ) ); ?>
    </p>

    <table class="cpf-help-table">
        <thead>
            <tr>
                <th><?php echo esc_html( __( 'Parameter', 'donations-custom-payment' ) ); ?></th>
                <th><?php echo esc_html( __( 'What it does', 'donations-custom-payment' ) ); ?></th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><code>amount</code></td>
                <td><?php echo esc_html( __( 'Pre-fills the amount field.', 'donations-custom-payment' ) ); ?></td>
            </tr>
            <tr>
                <td><code>code</code></td>
                <td><?php echo esc_html( __( 'Pre-fills the tracking code (installment contract or campaign).', 'donations-custom-payment' ) ); ?></td>
            </tr>
            <tr>
                <td><code>desc</code></td>
                <td><?php echo esc_html( __( 'Pre-fills the "Payment For" field.', 'donations-custom-payment' ) ); ?></td>
            </tr>
        </tbody>
    </table>

    <h4 class="cpf-help-subtitle"><?php echo esc_html( __( 'Example - installment payment', 'donations-custom-payment' ) ); ?></h4>
    <p class="cpf-help-text"><?php echo esc_html( __( 'Set the amount of each installment and use one unique code for the whole purchase:', 'donations-custom-payment' ) ); ?></p>
    <p><code class="cpf-help-code"><?php echo esc_html( add_query_arg( array( 'amount' => '34000', 'code' => 'MOB-AHM' ), $cpf_pay_base ) ); ?></code></p>

    <h4 class="cpf-help-subtitle"><?php echo esc_html( __( 'Example - donation campaign', 'donations-custom-payment' ) ); ?></h4>
    <p class="cpf-help-text"><?php echo esc_html( __( 'Leave the amount out so supporters choose it, and use a campaign code:', 'donations-custom-payment' ) ); ?></p>
    <p><code class="cpf-help-code"><?php echo esc_html( add_query_arg( array( 'code' => 'SCHOOL' ), $cpf_pay_base ) ); ?></code></p>

    <p class="cpf-help-note">
        <?php echo esc_html( __( 'Tip: to use the code parameter, no visible field is required - a code in the link is captured automatically. Turn on the "Tracking Code" field (in the Texts tab) only if you also want customers to type it themselves.', 'donations-custom-payment' ) ); ?>
    </p>
</div>

<!-- Tracking code -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🔖 Tracking code &amp; reports', 'donations-custom-payment' ) ); ?></h3>
    <p class="cpf-help-text">
        <?php echo esc_html( __( 'The tracking code is what ties related payments together. Give every installment of one purchase (or every payment of one campaign) the same code. Then, in the Reports page, search that code to see all related payments side by side, with their total and count.', 'donations-custom-payment' ) ); ?>
    </p>
    <p class="cpf-help-text">
        <?php echo esc_html( __( 'Orders created through this plugin are also marked in the WooCommerce Orders list (the "Custom Payment" column shows the code), so you can spot them at a glance.', 'donations-custom-payment' ) ); ?>
    </p>
</div>

<!-- Limitations -->
<div class="cpf-admin-section">
    <div class="cpf-help-warning">
        <h3><?php echo esc_html( __( '⚠️ Good to know (limitations)', 'donations-custom-payment' ) ); ?></h3>
        <ul class="cpf-help-list">
            <li><?php echo esc_html( __( 'Payments are collected under a single virtual product ("Custom Payment"). They are not linked to your real store products, so product stock is not reduced and the amount does not appear under a specific product in WooCommerce sales reports.', 'donations-custom-payment' ) ); ?></li>
            <li><?php echo esc_html( __( 'Installments are tracked by code, not counted automatically. The plugin groups payments that share a code, but it does not calculate "how many installments remain" for you - you read that from the grouped list.', 'donations-custom-payment' ) ); ?></li>
            <li><?php echo esc_html( __( 'There is no automatic recurring charge. Each installment is paid manually by the customer (most local gateways do not allow charging a card without the customer present). Send them the next installment link when it is due.', 'donations-custom-payment' ) ); ?></li>
            <li><?php echo esc_html( __( 'Each installment becomes its own separate order, linked to the others only by the shared tracking code.', 'donations-custom-payment' ) ); ?></li>
        </ul>
    </div>
</div>
