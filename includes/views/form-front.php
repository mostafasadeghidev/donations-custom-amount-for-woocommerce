<?php
/**
 * Frontend payment form view
 *
 * Expects $view_args with:
 * - settings       (array)  Plugin settings from Donations_Custom_Payment_Helpers::get_form_settings()
 * - preset_amounts (array)  Preset amounts as integers
 * - error_message  (string) Optional error message to display above the form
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
$settings       = $view_args['settings'];
$preset_amounts = $view_args['preset_amounts'];
$error_message  = $view_args['error_message'];
?>
<?php if ( ! empty( $error_message ) ) : ?>
    <div class="cpf-error-message"><?php echo esc_html( $error_message ); ?></div>
<?php endif; ?>
<div class="donations-custom-payment-container">

    <?php if ( $settings['show_form_title'] === 'yes' ) : ?>
        <h3 class="cpf-form-title"><?php echo esc_html( $settings['form_title'] ); ?></h3>
    <?php endif; ?>

    <form id="donations-custom-payment" action="" method="post">
        <?php wp_nonce_field( 'donations_custom_payment_nonce_action', 'donations_custom_payment_nonce' ); ?>

        <?php $cpf_form_ts = time(); ?>
        <input type="hidden" name="donations_custom_payment_ts" value="<?php echo esc_attr( $cpf_form_ts ); ?>">
        <input type="hidden" name="donations_custom_payment_sig" value="<?php echo esc_attr( wp_hash( 'donations_custom_payment' . $cpf_form_ts ) ); ?>">

        <!-- Honeypot: hidden from humans, bots fill it and get rejected -->
        <div class="cpf-hp-wrap" aria-hidden="true">
            <input type="text" name="donations_custom_payment_website" tabindex="-1" autocomplete="off" value="">
        </div>

        <?php if ( $settings['show_preset_amounts'] === 'yes' && ! empty( $preset_amounts ) ) : ?>
            <div class="cpf-form-group">
                <label class="cpf-label"><?php echo esc_html( $settings['preset_amounts_label'] ); ?></label>
                <div class="cpf-preset-amounts">
                    <?php foreach ( $preset_amounts as $preset ) : ?>
                        <div class="cpf-preset-btn" role="button" tabindex="0" data-amount="<?php echo esc_attr( $preset ); ?>">
                            <?php echo esc_html( number_format( $preset ) ); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="cpf-form-group">
            <label for="donations_custom_payment_amount" class="cpf-label">
                <?php echo esc_html( $settings['amount_field_label'] ); ?> <span class="cpf-required">*</span>
            </label>
            <input type="text" id="donations_custom_payment_amount" name="donations_custom_payment_amount"
                   class="cpf-input"
                   required
                   inputmode="numeric"
                   placeholder="<?php
                   // translators: %s is the minimum amount example
                   echo esc_attr( sprintf( __( 'Example: %s', 'donations-custom-payment' ), number_format( $settings['min_amount'] ) ) ); ?>"
                   data-min="<?php echo esc_attr( $settings['min_amount'] ); ?>"
                   data-max="<?php echo esc_attr( $settings['max_amount'] ); ?>">
            <?php if ( $settings['show_amount_info'] === 'yes' ) : ?>
                <div class="cpf-amount-info">
                    <?php
                    echo esc_html( $settings['amount_info_min_text'] . ' ' . number_format( $settings['min_amount'] ) . ' ' . $settings['currency_info']['name'] . ' | ' );
                    echo esc_html( $settings['amount_info_max_text'] . ' ' . number_format( $settings['max_amount'] ) . ' ' . $settings['currency_info']['name'] );
                    ?>
                </div>
            <?php endif; ?>

            <?php if ( $settings['show_description'] === 'yes' && ! empty( $settings['description_text'] ) ) : ?>
                <div class="cpf-description">
                    <?php echo wp_kses_post( nl2br( $settings['description_text'] ) ); ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ( $settings['show_payment_purpose'] === 'yes' ) : ?>
            <div class="cpf-form-group">
                <label for="donations_custom_payment_purpose" class="cpf-label">
                    <?php echo esc_html( $settings['payment_purpose_label'] ); ?>
                    <?php if ( $settings['payment_purpose_required'] === 'yes' ) : ?>
                        <span class="cpf-required">*</span>
                    <?php endif; ?>
                </label>
                <input type="text" id="donations_custom_payment_purpose" name="donations_custom_payment_purpose"
                       class="cpf-input"
                       maxlength="200"
                       <?php echo $settings['payment_purpose_required'] === 'yes' ? 'required' : ''; ?>
                       placeholder="<?php echo esc_attr( __( 'Example: Second installment', 'donations-custom-payment' ) ); ?>">
            </div>
        <?php endif; ?>

        <?php if ( $settings['show_tracking_code'] === 'yes' ) : ?>
            <div class="cpf-form-group">
                <label for="donations_custom_payment_code" class="cpf-label">
                    <?php echo esc_html( $settings['tracking_code_label'] ); ?>
                    <?php if ( $settings['tracking_code_required'] === 'yes' ) : ?>
                        <span class="cpf-required">*</span>
                    <?php endif; ?>
                </label>
                <input type="text" id="donations_custom_payment_code" name="donations_custom_payment_code"
                       class="cpf-input"
                       maxlength="60"
                       <?php echo $settings['tracking_code_required'] === 'yes' ? 'required' : ''; ?>
                       placeholder="<?php echo esc_attr( __( 'Example: MOB-AHM', 'donations-custom-payment' ) ); ?>">
            </div>
        <?php else : ?>
            <?php // Field hidden, but a code passed via ?code= in the URL is still captured. ?>
            <input type="hidden" id="donations_custom_payment_code" name="donations_custom_payment_code" value="">
        <?php endif; ?>

        <button type="submit" name="donations_custom_payment_submit" class="cpf-submit-btn" id="cpf-submit-btn">
            <span class="cpf-btn-text"><?php echo esc_html( $settings['button_text'] ); ?></span>
            <div class="cpf-loading">
                <div class="cpf-spinner"></div>
            </div>
        </button>
    </form>
</div>
