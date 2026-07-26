<?php
/**
 * Admin reports page view
 *
 * Expects $view_args built by Donations_Custom_Payment_Reports::get_report_view_args().
 * The orders table + pagination live in admin-reports-table.php so the live
 * search endpoint can re-render them independently.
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
$hpos_info        = $view_args['hpos_info'];
$stats            = $view_args['stats'];
$successful_stats = $view_args['successful_stats'];
$currency_info    = $view_args['currency_info'];
$total_orders     = $view_args['total_orders'];
$date_filter      = $view_args['date_filter'];
$search           = $view_args['search'];
$date_from        = $view_args['date_from'];
$date_to          = $view_args['date_to'];
?>

<!-- System Status Information -->
<div class="cpf-system-info">
    <strong><?php esc_html_e( 'Reporting System Status:', 'donations-custom-payment' ); ?></strong>
    <?php if ( $hpos_info['hpos_enabled'] ) : ?>
        <span class="cpf-hpos-on"><?php esc_html_e( 'Using HPOS tables (New)', 'donations-custom-payment' ); ?></span>
    <?php else : ?>
        <span class="cpf-hpos-off"><?php esc_html_e( 'Using traditional WordPress tables', 'donations-custom-payment' ); ?></span>
    <?php endif; ?>
</div>

<!-- General Reports Statistics -->
<div class="cpf-reports-stats">
    <!-- Card 1: Total Orders -->
    <div class="cpf-stat-card cpf-stat-card-purple">
        <div class="cpf-stat-number"><?php echo esc_html( number_format( $stats['total_orders'] ) ); ?></div>
        <div class="cpf-stat-label"><?php echo esc_html( __( 'All Orders', 'donations-custom-payment' ) ); ?></div>
    </div>

    <!-- Card 2: Total Successful Orders -->
    <div class="cpf-stat-card cpf-stat-card-green">
        <div class="cpf-stat-number"><?php echo esc_html( number_format( $successful_stats['total_orders'] ) ); ?></div>
        <div class="cpf-stat-label"><?php echo esc_html( __( 'Successful Orders', 'donations-custom-payment' ) ); ?></div>
    </div>

    <!-- Card 3: Total Sales (Successful Only) -->
    <div class="cpf-stat-card cpf-stat-card-pink">
        <div class="cpf-stat-number"><?php echo esc_html( number_format( $successful_stats['total_amount'] ) ); ?></div>
        <div class="cpf-stat-label"><?php echo esc_html( __( 'Total Sales', 'donations-custom-payment' ) ); ?> (<?php echo esc_html( $currency_info['name'] ); ?>)</div>
    </div>

    <!-- Card 4: Average Sales (Successful Only) -->
    <div class="cpf-stat-card cpf-stat-card-blue">
        <div class="cpf-stat-number"><?php echo esc_html( number_format( $successful_stats['avg_amount'] ) ); ?></div>
        <div class="cpf-stat-label"><?php echo esc_html( __( 'Average Sales', 'donations-custom-payment' ) ); ?> (<?php echo esc_html( $currency_info['name'] ); ?>)</div>
    </div>
</div>

<!-- Filters -->
<div class="cpf-filters-box">
    <form method="get" class="cpf-filters-form">
        <input type="hidden" name="page" value="donations-custom-payment-reports">
        <?php wp_nonce_field( 'donations_custom_payment_reports_filter', 'reports_nonce', false ); ?>

        <div class="cpf-filter-field">
            <label for="cpf-date-filter"><?php echo esc_html( __( '📅 Time Filter:', 'donations-custom-payment' ) ); ?></label>
            <select id="cpf-date-filter" name="date_filter">
                <option value="all" <?php selected( $date_filter, 'all' ); ?>><?php echo esc_html( __( 'All Times', 'donations-custom-payment' ) ); ?></option>
                <option value="today" <?php selected( $date_filter, 'today' ); ?>><?php echo esc_html( __( 'Today', 'donations-custom-payment' ) ); ?></option>
                <option value="week" <?php selected( $date_filter, 'week' ); ?>><?php echo esc_html( __( 'Last Week', 'donations-custom-payment' ) ); ?></option>
                <option value="month" <?php selected( $date_filter, 'month' ); ?>><?php echo esc_html( __( 'Last Month', 'donations-custom-payment' ) ); ?></option>
                <option value="year" <?php selected( $date_filter, 'year' ); ?>><?php echo esc_html( __( 'Last Year', 'donations-custom-payment' ) ); ?></option>
                <option value="custom" <?php selected( $date_filter, 'custom' ); ?>><?php echo esc_html( __( 'Custom Range', 'donations-custom-payment' ) ); ?></option>
            </select>
        </div>

        <div id="cpf-custom-range" class="cpf-custom-range" <?php echo 'custom' === $date_filter ? '' : 'style="display:none;"'; ?>>
            <div class="cpf-filter-field">
                <label for="cpf-date-from"><?php echo esc_html( __( 'From:', 'donations-custom-payment' ) ); ?></label>
                <input type="date" id="cpf-date-from" name="date_from" value="<?php echo esc_attr( $date_from ); ?>">
            </div>
            <div class="cpf-filter-field">
                <label for="cpf-date-to"><?php echo esc_html( __( 'To:', 'donations-custom-payment' ) ); ?></label>
                <input type="date" id="cpf-date-to" name="date_to" value="<?php echo esc_attr( $date_to ); ?>">
            </div>
        </div>

        <div class="cpf-filter-field">
            <label for="cpf-search"><?php echo esc_html( __( '🔍 Search:', 'donations-custom-payment' ) ); ?></label>
            <input type="text" id="cpf-search" name="search" value="<?php echo esc_attr( $search ); ?>"
                   autocomplete="off"
                   placeholder="<?php echo esc_attr( __( 'Name, email, order #, amount, code or "Payment For"...', 'donations-custom-payment' ) ); ?>">
        </div>

        <button type="submit" class="cpf-filter-submit">
            <?php echo esc_html( __( 'Apply Filter', 'donations-custom-payment' ) ); ?>
        </button>

        <?php if ( $date_filter !== 'all' || ! empty( $search ) ) : ?>
            <a href="<?php echo esc_url( Donations_Custom_Payment_Reports::filter_url() ); ?>" class="cpf-filter-clear">
                <?php echo esc_html( __( 'Clear Filter', 'donations-custom-payment' ) ); ?>
            </a>
        <?php endif; ?>

        <?php if ( $total_orders > 0 ) : ?>
            <a href="<?php echo esc_url( Donations_Custom_Payment_Reports::export_url( $date_filter, $search, $date_from, $date_to ) ); ?>" class="cpf-filter-export">
                📥 <?php echo esc_html( __( 'Export CSV', 'donations-custom-payment' ) ); ?>
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Orders table + pagination (re-rendered in place by the live search) -->
<div id="cpf-orders-results" aria-live="polite">
    <?php include __DIR__ . '/admin-reports-table.php'; ?>
</div>
