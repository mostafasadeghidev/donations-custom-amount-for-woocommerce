<?php
/**
 * Admin settings - Texts and Titles tab view
 *
 * Included from admin-settings-page.php; $settings is available in scope.
 * Fields are grouped into logical sections and laid out in a responsive
 * two-column grid.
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

/**
 * Render a text field block.
 */
if ( ! function_exists( 'donations_custom_payment_field_text' ) ) {
    function donations_custom_payment_field_text( $key, $label, $help, $settings, $full = false ) {
        $id      = 'donations_custom_payment_' . $key;
        $value   = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
        $classes = 'cpf-field' . ( $full ? ' cpf-field-full' : '' );
        ?>
        <div class="<?php echo esc_attr( $classes ); ?>">
            <label for="<?php echo esc_attr( $id ); ?>" class="cpf-admin-label"><?php echo esc_html( $label ); ?></label>
            <input type="text" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>"
                   class="cpf-admin-input" value="<?php echo esc_attr( $value ); ?>">
            <div class="cpf-admin-help"><?php echo esc_html( $help ); ?></div>
        </div>
        <?php
    }
}

/**
 * Render a select (dropdown) field block.
 */
if ( ! function_exists( 'donations_custom_payment_field_select' ) ) {
    function donations_custom_payment_field_select( $key, $label, $help, $options, $settings ) {
        $id      = 'donations_custom_payment_' . $key;
        $current = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
        ?>
        <div class="cpf-field">
            <label for="<?php echo esc_attr( $id ); ?>" class="cpf-admin-label"><?php echo esc_html( $label ); ?></label>
            <select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $id ); ?>" class="cpf-admin-input">
                <?php foreach ( $options as $opt_value => $opt_label ) : ?>
                    <option value="<?php echo esc_attr( $opt_value ); ?>" <?php selected( $current, $opt_value ); ?>><?php echo esc_html( $opt_label ); ?></option>
                <?php endforeach; ?>
            </select>
            <div class="cpf-admin-help"><?php echo esc_html( $help ); ?></div>
        </div>
        <?php
    }
}

$cpf_show_hide     = array( 'yes' => __( 'Show', 'donations-custom-payment' ), 'no' => __( 'Hide', 'donations-custom-payment' ) );
$cpf_hide_show     = array( 'no' => __( 'Hide', 'donations-custom-payment' ), 'yes' => __( 'Show', 'donations-custom-payment' ) );
$cpf_opt_required  = array( 'no' => __( 'Optional', 'donations-custom-payment' ), 'yes' => __( 'Required', 'donations-custom-payment' ) );
?>

<!-- Titles & Button -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🏷️ Titles & Button', 'donations-custom-payment' ) ); ?></h3>
    <div class="cpf-field-grid">
        <?php
        donations_custom_payment_field_text( 'form_title', __( 'Form Title:', 'donations-custom-payment' ), __( 'Title displayed at the top of the form (you can use emojis)', 'donations-custom-payment' ), $settings );
        donations_custom_payment_field_select( 'show_form_title', __( 'Show Form Title:', 'donations-custom-payment' ), __( 'Whether to show the form title or not', 'donations-custom-payment' ), $cpf_show_hide, $settings );
        donations_custom_payment_field_text( 'button_text', __( 'Payment Button Text:', 'donations-custom-payment' ), __( 'Text displayed on the payment button (you can use emojis)', 'donations-custom-payment' ), $settings );
        donations_custom_payment_field_select( 'show_preset_amounts', __( 'Show Suggested Amounts:', 'donations-custom-payment' ), __( 'Whether to show the suggested amount buttons on the form', 'donations-custom-payment' ), $cpf_show_hide, $settings );
        donations_custom_payment_field_text( 'preset_amounts_label', __( 'Suggested Amounts Text:', 'donations-custom-payment' ), __( 'Text displayed above the suggested amount buttons', 'donations-custom-payment' ), $settings );
        ?>
    </div>
</div>

<!-- Amount Field -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '💰 Amount Field', 'donations-custom-payment' ) ); ?></h3>
    <div class="cpf-field-grid">
        <?php
        donations_custom_payment_field_text( 'amount_field_label', __( 'Amount Field Label:', 'donations-custom-payment' ), __( 'Label for the amount input field (you can use emojis)', 'donations-custom-payment' ), $settings );
        donations_custom_payment_field_select( 'show_amount_info', __( 'Show Min/Max Information:', 'donations-custom-payment' ), __( 'Whether to show minimum and maximum amount information below the input field', 'donations-custom-payment' ), $cpf_show_hide, $settings );
        donations_custom_payment_field_text( 'amount_info_min_text', __( 'Minimum Text:', 'donations-custom-payment' ), __( 'Text displayed before the minimum amount', 'donations-custom-payment' ), $settings );
        donations_custom_payment_field_text( 'amount_info_max_text', __( 'Maximum Text:', 'donations-custom-payment' ), __( 'Text displayed before the maximum amount', 'donations-custom-payment' ), $settings );
        ?>
    </div>
</div>

<!-- Description -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '📄 Description', 'donations-custom-payment' ) ); ?></h3>
    <div class="cpf-field-grid">
        <div class="cpf-field cpf-field-full">
            <label for="donations_custom_payment_description_text" class="cpf-admin-label"><?php echo esc_html( __( 'Description Text:', 'donations-custom-payment' ) ); ?></label>
            <textarea id="donations_custom_payment_description_text" name="donations_custom_payment_description_text"
                      class="cpf-admin-textarea" rows="4" placeholder="<?php echo esc_attr( __( 'Additional description displayed below the amount field...', 'donations-custom-payment' ) ); ?>"><?php echo esc_textarea( $settings['description_text'] ); ?></textarea>
            <div class="cpf-admin-help">
                <?php echo esc_html( __( 'Description text displayed below the amount field. You can write useful information, guidance, or necessary warnings here.', 'donations-custom-payment' ) ); ?><br>
                <?php echo esc_html( __( 'Press Enter for new line. Simple HTML is supported.', 'donations-custom-payment' ) ); ?>
            </div>
        </div>
        <?php
        donations_custom_payment_field_select( 'show_description', __( 'Show Description:', 'donations-custom-payment' ), __( 'Whether to show description text in the form or not', 'donations-custom-payment' ), $cpf_hide_show, $settings );
        ?>
    </div>
</div>

<!-- "Payment For" Field -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '📝 "Payment For" Field', 'donations-custom-payment' ) ); ?></h3>
    <div class="cpf-field-grid">
        <?php
        donations_custom_payment_field_select( 'show_payment_purpose', __( 'Show "Payment For" Field:', 'donations-custom-payment' ), __( 'An optional text field where the payer writes what the payment is for (e.g. installment number or donation intent). It is saved on the order and shown in reports.', 'donations-custom-payment' ), $cpf_hide_show, $settings );
        donations_custom_payment_field_select( 'payment_purpose_required', __( 'Require "Payment For" Field:', 'donations-custom-payment' ), __( 'Whether filling the payment purpose field is mandatory', 'donations-custom-payment' ), $cpf_opt_required, $settings );
        donations_custom_payment_field_text( 'payment_purpose_label', __( '"Payment For" Field Label:', 'donations-custom-payment' ), __( 'Label displayed above the payment purpose field (you can use emojis)', 'donations-custom-payment' ), $settings, true );
        ?>
    </div>
</div>

<!-- "Tracking Code" Field -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🔖 "Tracking Code" Field', 'donations-custom-payment' ) ); ?></h3>
    <div class="cpf-field-grid">
        <?php
        donations_custom_payment_field_select( 'show_tracking_code', __( 'Show "Tracking Code" Field:', 'donations-custom-payment' ), __( 'A short code (e.g. an installment contract or a donation campaign) used to group related payments in reports. It can be pre-filled from a link with ?code=... even while this field is hidden.', 'donations-custom-payment' ), $cpf_hide_show, $settings );
        donations_custom_payment_field_select( 'tracking_code_required', __( 'Require "Tracking Code" Field:', 'donations-custom-payment' ), __( 'Whether filling the tracking code field is mandatory (only applies when the field is shown)', 'donations-custom-payment' ), $cpf_opt_required, $settings );
        donations_custom_payment_field_text( 'tracking_code_label', __( '"Tracking Code" Field Label:', 'donations-custom-payment' ), __( 'Label displayed above the tracking code field (you can use emojis)', 'donations-custom-payment' ), $settings, true );
        ?>
    </div>
</div>

<!-- Thank-You Message -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🎉 Thank-You Message', 'donations-custom-payment' ) ); ?></h3>
    <p class="cpf-section-intro"><?php echo esc_html( __( 'A message shown to the customer on the "order received" page after a successful payment (only for payments made through this form). Word it to match your use case - e.g. a warm note for donations, or a confirmation for installment payments.', 'donations-custom-payment' ) ); ?></p>
    <div class="cpf-field-grid">
        <?php
        donations_custom_payment_field_select( 'show_thank_you', __( 'Show Thank-You Message:', 'donations-custom-payment' ), __( 'Whether to show the custom thank-you message after payment', 'donations-custom-payment' ), $cpf_hide_show, $settings );
        donations_custom_payment_field_text( 'thank_you_title', __( 'Thank-You Title:', 'donations-custom-payment' ), __( 'The heading of the thank-you box (you can use emojis)', 'donations-custom-payment' ), $settings );
        ?>
        <div class="cpf-field cpf-field-full">
            <label for="donations_custom_payment_thank_you_message" class="cpf-admin-label"><?php echo esc_html( __( 'Thank-You Message:', 'donations-custom-payment' ) ); ?></label>
            <textarea id="donations_custom_payment_thank_you_message" name="donations_custom_payment_thank_you_message"
                      class="cpf-admin-textarea" rows="4" placeholder="<?php echo esc_attr( __( 'Example: Thank you for your generous support! Your payment has been received.', 'donations-custom-payment' ) ); ?>"><?php echo esc_textarea( $settings['thank_you_message'] ); ?></textarea>
            <div class="cpf-admin-help">
                <?php echo esc_html( __( 'The body text of the thank-you box.', 'donations-custom-payment' ) ); ?><br>
                <?php echo esc_html( __( 'Press Enter for new line. Simple HTML is supported.', 'donations-custom-payment' ) ); ?>
            </div>
        </div>
    </div>
</div>
