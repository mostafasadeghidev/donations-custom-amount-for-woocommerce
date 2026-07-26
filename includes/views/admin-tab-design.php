<?php
/**
 * Admin settings - Colors and Design tab view
 *
 * Included from admin-settings-page.php; $settings is available in scope.
 * Each colour is rendered as a compact card in a responsive grid. The
 * markup here is enhanced (live preview + alpha handling) by
 * donations-custom-payment-simple-color-fix.js.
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
$cpf_bg_color_fields = array(
    'form_bg_color' => array(
        'label' => __( 'Form Background', 'donations-custom-payment' ),
        'help'  => __( 'Background color for the entire form', 'donations-custom-payment' ),
    ),
    'button_color' => array(
        'label' => __( 'Payment Button', 'donations-custom-payment' ),
        'help'  => __( 'Background color for the payment button', 'donations-custom-payment' ),
    ),
    'amount_field_bg_color' => array(
        'label' => __( 'Amount Field', 'donations-custom-payment' ),
        'help'  => __( 'Background color for the amount input field', 'donations-custom-payment' ),
    ),
    'description_bg_color' => array(
        'label' => __( 'Description Box', 'donations-custom-payment' ),
        'help'  => __( 'Background color of the description box', 'donations-custom-payment' ),
    ),
);

$cpf_text_color_fields = array(
    'form_title_color' => array(
        'label' => __( 'Form Title', 'donations-custom-payment' ),
        'help'  => __( 'Color of the main form title text', 'donations-custom-payment' ),
    ),
    'field_label_color' => array(
        'label' => __( 'Amount Field Label', 'donations-custom-payment' ),
        'help'  => __( 'Color of the amount input field label text', 'donations-custom-payment' ),
    ),
    'input_text_color' => array(
        'label' => __( 'Amount Input Text', 'donations-custom-payment' ),
        'help'  => __( 'Color of the text that user enters in the amount field', 'donations-custom-payment' ),
    ),
    'button_text_color' => array(
        'label' => __( 'Payment Button Text', 'donations-custom-payment' ),
        'help'  => __( 'Color of the text on the payment button', 'donations-custom-payment' ),
    ),
    'description_text_color' => array(
        'label' => __( 'Description Text', 'donations-custom-payment' ),
        'help'  => __( 'Color of the text inside the description box', 'donations-custom-payment' ),
    ),
    'preset_btn_bg_color' => array(
        'label' => __( 'Suggested Buttons', 'donations-custom-payment' ),
        'help'  => __( 'Background color of the suggested amount buttons', 'donations-custom-payment' ),
    ),
    'preset_btn_text_color' => array(
        'label' => __( 'Suggested Buttons Text', 'donations-custom-payment' ),
        'help'  => __( 'Text color inside the suggested amount buttons', 'donations-custom-payment' ),
    ),
    'amount_info_text_color' => array(
        'label' => __( 'Amount Info Text', 'donations-custom-payment' ),
        'help'  => __( 'Color of the text showing minimum and maximum amount', 'donations-custom-payment' ),
    ),
);

/**
 * Render a single colour card.
 *
 * @param string $key      Setting key (e.g. form_bg_color).
 * @param array  $field    label + help.
 * @param array  $settings All settings.
 */
if ( ! function_exists( 'donations_custom_payment_render_color_card' ) ) {
    function donations_custom_payment_render_color_card( $key, $field, $settings ) {
        $value = isset( $settings[ $key ] ) ? $settings[ $key ] : '#000000';
        $alpha = isset( $settings[ $key . '_alpha' ] ) ? $settings[ $key . '_alpha' ] : 1.0;
        $input_id = 'donations_custom_payment_' . $key;
        ?>
        <div class="cpf-color-card">
            <div class="cpf-color-card-head">
                <span class="cpf-color-swatch" aria-hidden="true">
                    <span class="cpf-color-swatch-fill"></span>
                </span>
                <label class="cpf-color-card-label" for="<?php echo esc_attr( $input_id ); ?>">
                    <?php echo esc_html( $field['label'] ); ?>
                </label>
            </div>

            <div class="cpf-color-card-controls">
                <input type="color" id="<?php echo esc_attr( $input_id ); ?>" name="<?php echo esc_attr( $input_id ); ?>"
                       class="cpf-color-input" value="<?php echo esc_attr( $value ); ?>"
                       data-saved-alpha="<?php echo esc_attr( $alpha ); ?>">

                <div class="cpf-alpha-control" title="<?php echo esc_attr( __( 'Transparency:', 'donations-custom-payment' ) ); ?>">
                    <input type="range" class="cpf-alpha-slider" min="0" max="100" value="100"
                           aria-label="<?php echo esc_attr( __( 'Transparency:', 'donations-custom-payment' ) ); ?>">
                    <span class="cpf-alpha-value">100%</span>
                </div>
            </div>

            <p class="cpf-color-card-help"><?php echo esc_html( $field['help'] ); ?></p>
        </div>
        <?php
    }
}
?>
<!-- Background Color Controls -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🎨 Background Colors', 'donations-custom-payment' ) ); ?></h3>

    <div class="cpf-color-grid">
        <?php foreach ( $cpf_bg_color_fields as $cpf_key => $cpf_field ) : ?>
            <?php donations_custom_payment_render_color_card( $cpf_key, $cpf_field, $settings ); ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- Text Color Controls -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '✨ Text Colors', 'donations-custom-payment' ) ); ?></h3>

    <div class="cpf-color-grid">
        <?php foreach ( $cpf_text_color_fields as $cpf_key => $cpf_field ) : ?>
            <?php donations_custom_payment_render_color_card( $cpf_key, $cpf_field, $settings ); ?>
        <?php endforeach; ?>
    </div>
</div>
