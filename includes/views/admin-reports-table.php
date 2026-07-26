<?php
/**
 * Admin reports results partial: orders table + pagination.
 *
 * Included from admin-reports.php (page render) and from
 * Donations_Custom_Payment_Reports::render_results_partial() (live search).
 * Reads everything from $view_args so both paths behave identically.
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
$currency_info = $view_args['currency_info'];
$orders        = $view_args['orders'];
$total_orders  = $view_args['total_orders'];
$total_pages   = $view_args['total_pages'];
$page          = $view_args['page'];
$per_page      = $view_args['per_page'];
$date_filter   = $view_args['date_filter'];
$search        = $view_args['search'];
$date_from     = $view_args['date_from'];
$date_to       = $view_args['date_to'];
$show_purpose  = ! empty( $view_args['show_purpose'] );
$show_code     = ! empty( $view_args['show_code'] );

$status_badge_classes = array( 'completed', 'processing', 'on-hold', 'pending', 'cancelled', 'refunded', 'failed' );

$pagination_args = array(
    'date_filter' => $date_filter,
    'search'      => $search,
);

if ( '' !== $date_from ) {
    $pagination_args['date_from'] = $date_from;
}
if ( '' !== $date_to ) {
    $pagination_args['date_to'] = $date_to;
}
?>

<?php if ( ! empty( $orders ) ) : ?>
    <div class="cpf-orders-table-wrap">
        <table class="cpf-orders-table">
            <thead>
                <tr>
                    <th><?php echo esc_html( __( 'Order Number', 'donations-custom-payment' ) ); ?></th>
                    <th><?php echo esc_html( __( 'Customer Name', 'donations-custom-payment' ) ); ?></th>
                    <th><?php echo esc_html( __( 'Email', 'donations-custom-payment' ) ); ?></th>
                    <th><?php echo esc_html( __( 'Amount', 'donations-custom-payment' ) ); ?></th>
                    <?php if ( $show_code ) : ?>
                        <th><?php echo esc_html( __( 'Tracking Code', 'donations-custom-payment' ) ); ?></th>
                    <?php endif; ?>
                    <?php if ( $show_purpose ) : ?>
                        <th><?php echo esc_html( __( 'Payment For', 'donations-custom-payment' ) ); ?></th>
                    <?php endif; ?>
                    <th><?php echo esc_html( __( 'Date', 'donations-custom-payment' ) ); ?></th>
                    <th><?php echo esc_html( __( 'Status', 'donations-custom-payment' ) ); ?></th>
                    <th><?php echo esc_html( __( 'Actions', 'donations-custom-payment' ) ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $orders as $order_row ) : ?>
                    <tr>
                        <td>#<?php echo esc_html( $order_row['id'] ); ?></td>
                        <td><?php echo esc_html( trim( $order_row['first_name'] . ' ' . $order_row['last_name'] ) ); ?></td>
                        <td><?php echo esc_html( $order_row['email'] ); ?></td>
                        <td class="cpf-amount-cell">
                            <?php
                            if ( $currency_info['position'] === 'right' ) {
                                echo esc_html( number_format( $order_row['total'] ) ) . ' ' . esc_html( $currency_info['symbol'] );
                            } else {
                                echo esc_html( $currency_info['symbol'] ) . ' ' . esc_html( number_format( $order_row['total'] ) );
                            }
                            ?>
                        </td>
                        <?php if ( $show_code ) : ?>
                            <td>
                                <?php if ( ! empty( $order_row['code'] ) ) : ?>
                                    <span class="cpf-code-badge"><?php echo esc_html( $order_row['code'] ); ?></span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                        <?php if ( $show_purpose ) : ?>
                            <td><?php echo esc_html( isset( $order_row['purpose'] ) ? $order_row['purpose'] : '' ); ?></td>
                        <?php endif; ?>
                        <td><?php echo esc_html( $order_row['date'] ); ?></td>
                        <td>
                            <?php
                            $badge_class = in_array( $order_row['status'], $status_badge_classes, true )
                                ? 'cpf-status-' . $order_row['status']
                                : 'cpf-status-default';
                            ?>
                            <span class="cpf-status-badge <?php echo esc_attr( $badge_class ); ?>">
                                <?php echo esc_html( wc_get_order_status_name( $order_row['status'] ) ); ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?php echo esc_url( $order_row['edit_url'] ); ?>" target="_blank" class="cpf-view-btn">
                                <?php echo esc_html( __( 'View', 'donations-custom-payment' ) ); ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else : ?>
    <div class="cpf-empty-state">
        <h3><?php echo esc_html( __( '😔 No orders found', 'donations-custom-payment' ) ); ?></h3>
        <p><?php echo esc_html( __( 'No orders have been registered in the selected time range or with the searched keyword.', 'donations-custom-payment' ) ); ?></p>
    </div>
<?php endif; ?>

<!-- Pagination -->
<?php if ( $total_pages > 1 ) : ?>
    <div class="cpf-pagination">

        <!-- Page Information -->
        <div class="cpf-pagination-info">
            <?php
            printf(
                // translators: %1$s: first order number on this page, %2$s: last order number on this page, %3$s: total number of orders
                esc_html__( 'Showing %1$s to %2$s of %3$s orders', 'donations-custom-payment' ),
                esc_html( number_format( ( ( $page - 1 ) * $per_page ) + 1 ) ),
                esc_html( number_format( min( $page * $per_page, $total_orders ) ) ),
                esc_html( number_format( $total_orders ) )
            );
            ?>
        </div>

        <!-- Pagination Controls -->
        <div class="cpf-pagination-controls">

            <!-- Previous Page -->
            <?php if ( $page > 1 ) : ?>
                <a href="<?php echo esc_url( Donations_Custom_Payment_Reports::filter_url( array_merge( $pagination_args, array( 'paged' => $page - 1 ) ) ) ); ?>" class="cpf-pagination-btn nav">
                    <?php echo esc_html( __( '← Previous', 'donations-custom-payment' ) ); ?>
                </a>
            <?php else : ?>
                <span class="cpf-pagination-btn disabled"><?php echo esc_html( __( '← Previous', 'donations-custom-payment' ) ); ?></span>
            <?php endif; ?>

            <!-- Page Numbers -->
            <?php
            $start_page = max( 1, $page - 2 );
            $end_page   = min( $total_pages, $page + 2 );

            if ( $start_page > 1 ) {
                echo '<a href="' . esc_url( Donations_Custom_Payment_Reports::filter_url( array_merge( $pagination_args, array( 'paged' => 1 ) ) ) ) . '" class="cpf-pagination-btn">1</a>';
                if ( $start_page > 2 ) {
                    echo '<span class="cpf-pagination-ellipsis">...</span>';
                }
            }

            for ( $i = $start_page; $i <= $end_page; $i++ ) {
                if ( $i === $page ) {
                    echo '<span class="cpf-pagination-btn current">' . esc_html( $i ) . '</span>';
                } else {
                    echo '<a href="' . esc_url( Donations_Custom_Payment_Reports::filter_url( array_merge( $pagination_args, array( 'paged' => $i ) ) ) ) . '" class="cpf-pagination-btn">' . esc_html( $i ) . '</a>';
                }
            }

            if ( $end_page < $total_pages ) {
                if ( $end_page < $total_pages - 1 ) {
                    echo '<span class="cpf-pagination-ellipsis">...</span>';
                }
                echo '<a href="' . esc_url( Donations_Custom_Payment_Reports::filter_url( array_merge( $pagination_args, array( 'paged' => $total_pages ) ) ) ) . '" class="cpf-pagination-btn">' . esc_html( $total_pages ) . '</a>';
            }
            ?>

            <!-- Next Page -->
            <?php if ( $page < $total_pages ) : ?>
                <a href="<?php echo esc_url( Donations_Custom_Payment_Reports::filter_url( array_merge( $pagination_args, array( 'paged' => $page + 1 ) ) ) ); ?>" class="cpf-pagination-btn nav">
                    <?php echo esc_html( __( 'Next →', 'donations-custom-payment' ) ); ?>
                </a>
            <?php else : ?>
                <span class="cpf-pagination-btn disabled"><?php echo esc_html( __( 'Next →', 'donations-custom-payment' ) ); ?></span>
            <?php endif; ?>

        </div>
    </div>
<?php endif; ?>
