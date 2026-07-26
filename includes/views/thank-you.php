<?php
/**
 * Custom thank-you message shown on the order-received page.
 *
 * In scope: $title (string), $message (string), $accent (rgba string).
 *
 * @package Donations_Custom_Payment
 * @version 7.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="cpf-thankyou" style="--cpf-thankyou-accent: <?php echo esc_attr( $accent ); ?>;">
    <div class="cpf-thankyou-badge" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="30" height="30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M5 13l4 4L19 7" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <?php if ( '' !== $title ) : ?>
        <h2 class="cpf-thankyou-title"><?php echo esc_html( $title ); ?></h2>
    <?php endif; ?>
    <?php if ( '' !== $message ) : ?>
        <div class="cpf-thankyou-text"><?php echo wp_kses_post( nl2br( $message ) ); ?></div>
    <?php endif; ?>
</div>
