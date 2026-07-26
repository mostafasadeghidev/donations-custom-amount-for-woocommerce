<?php
/**
 * Admin settings - General tab view
 *
 * Included from admin-settings-page.php; $settings, $currency_info and
 * $product_info are available in scope.
 *
 * @package Donations_Custom_Payment
 * @version 7.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- Amount Settings -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '💰 Amount Settings', 'donations-custom-payment' ) ); ?></h3>

    <div class="cpf-info-box">
        <h4><?php echo esc_html( __( '💱 Current Currency Information', 'donations-custom-payment' ) ); ?></h4>
        <p>
            <strong><?php echo esc_html( __( 'Currency:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( $currency_info['name'] ); ?> (<?php echo esc_html( $currency_info['code'] ); ?>) |
            <strong><?php echo esc_html( __( 'Symbol:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( $currency_info['symbol'] ); ?> |
            <strong><?php echo esc_html( __( 'Position:', 'donations-custom-payment' ) ); ?></strong> <?php echo $currency_info['position'] === 'right' ? esc_html( __( 'Right', 'donations-custom-payment' ) ) : esc_html( __( 'Left', 'donations-custom-payment' ) ); ?>
            <br><small><?php echo esc_html( __( 'These settings are read from WooCommerce. For changes, refer to WooCommerce settings.', 'donations-custom-payment' ) ); ?></small>
        </p>
    </div>

    <p>
        <label for="donations_custom_payment_min_amount" class="cpf-admin-label"><?php
        // translators: %s is the currency name
        echo sprintf( esc_html( __( 'Minimum Amount (%s):', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?></label>
        <input type="number" id="donations_custom_payment_min_amount" name="donations_custom_payment_min_amount"
               class="cpf-admin-input" value="<?php echo esc_attr( $settings['min_amount'] ); ?>"
               min="100" required>
        <div class="cpf-admin-help"><?php echo esc_html( __( 'Minimum payment amount by users', 'donations-custom-payment' ) ); ?></div>
    </p>

    <p>
        <label for="donations_custom_payment_max_amount" class="cpf-admin-label"><?php
        // translators: %s is the currency name
        echo sprintf( esc_html( __( 'Maximum Amount (%s):', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?></label>
        <input type="number" id="donations_custom_payment_max_amount" name="donations_custom_payment_max_amount"
               class="cpf-admin-input" value="<?php echo esc_attr( $settings['max_amount'] ); ?>"
               min="1000" required>
        <div class="cpf-admin-help"><?php echo esc_html( __( 'Maximum payment amount by users', 'donations-custom-payment' ) ); ?></div>
    </p>
</div>

<!-- Product Settings -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '🛒 Product Settings', 'donations-custom-payment' ) ); ?></h3>

    <div class="cpf-info-box">
        <h4><?php echo esc_html( __( '📋 Current Product Information', 'donations-custom-payment' ) ); ?></h4>
        <p>
            <strong><?php echo esc_html( __( 'Status:', 'donations-custom-payment' ) ); ?></strong>
            <?php if ( $product_info['exists'] ) : ?>
                <span class="cpf-status-exists">✅ <?php echo esc_html( __( 'Product exists', 'donations-custom-payment' ) ); ?></span>
            <?php else : ?>
                <span class="cpf-status-missing">❌ <?php echo esc_html( __( 'Product does not exist', 'donations-custom-payment' ) ); ?></span>
            <?php endif; ?>
            <br>
            <?php if ( $product_info['exists'] ) : ?>
                <strong><?php echo esc_html( __( 'SKU:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( $product_info['sku'] ); ?> |
                <strong><?php echo esc_html( __( 'Last Updated:', 'donations-custom-payment' ) ); ?></strong> <?php echo esc_html( $product_info['last_modified'] ); ?>
            <?php endif; ?>
        </p>
    </div>

    <p>
        <label for="donations_custom_payment_product_name" class="cpf-admin-label"><?php echo esc_html( __( 'Product Name:', 'donations-custom-payment' ) ); ?></label>
        <input type="text" id="donations_custom_payment_product_name" name="donations_custom_payment_product_name"
               class="cpf-admin-input" value="<?php echo esc_attr( $product_info['name'] ); ?>"
               required>
        <div class="cpf-admin-help">
            <?php echo esc_html( __( 'Name displayed in cart and invoice', 'donations-custom-payment' ) ); ?>
            <?php if ( $product_info['exists'] ) : ?>
                <br><small class="cpf-help-highlight"><?php echo esc_html( __( 'This name is read from the existing product in WooCommerce.', 'donations-custom-payment' ) ); ?></small>
            <?php endif; ?>
        </div>
    </p>

    <p>
        <label for="donations_custom_payment_product_description" class="cpf-admin-label"><?php echo esc_html( __( 'Short Description:', 'donations-custom-payment' ) ); ?></label>
        <textarea id="donations_custom_payment_product_description" name="donations_custom_payment_product_description"
                  class="cpf-admin-textarea" rows="3"><?php echo esc_textarea( $product_info['description'] ); ?></textarea>
        <div class="cpf-admin-help"><?php echo esc_html( __( 'Short product description displayed in cart', 'donations-custom-payment' ) ); ?></div>
    </p>

    <p>
        <label for="donations_custom_payment_product_image" class="cpf-admin-label"><?php echo esc_html( __( 'Product Image:', 'donations-custom-payment' ) ); ?></label>
        <span class="cpf-image-row">
            <input type="hidden" id="donations_custom_payment_product_image_id" name="donations_custom_payment_product_image_id" value="<?php echo esc_attr( $product_info['image_id'] ); ?>">
            <span id="donations_custom_payment_product_image_preview" class="cpf-image-preview">
                <?php if ( $product_info['image_url'] ) : ?>
                    <img src="<?php echo esc_url( $product_info['image_url'] ); ?>" alt="">
                <?php else : ?>
                    <span class="cpf-image-placeholder"><?php echo esc_html( __( 'No Image', 'donations-custom-payment' ) ); ?></span>
                <?php endif; ?>
            </span>
            <button type="button" id="donations_custom_payment_select_image" class="button"><?php echo esc_html( __( 'Select Image', 'donations-custom-payment' ) ); ?></button>
            <button type="button" id="donations_custom_payment_remove_image" class="button" <?php echo $product_info['image_url'] ? '' : 'style="display:none;"'; ?>><?php echo esc_html( __( 'Remove Image', 'donations-custom-payment' ) ); ?></button>
        </span>
        <div class="cpf-admin-help"><?php echo esc_html( __( 'Product image displayed in cart and invoice', 'donations-custom-payment' ) ); ?></div>
    </p>

</div>

<!-- Suggested Amounts -->
<div class="cpf-admin-section">
    <h3><?php echo esc_html( __( '⚡ Suggested Amounts', 'donations-custom-payment' ) ); ?></h3>

    <p>
        <label for="donations_custom_payment_preset_amounts" class="cpf-admin-label"><?php echo esc_html( __( 'Suggested Amounts:', 'donations-custom-payment' ) ); ?></label>
        <textarea id="donations_custom_payment_preset_amounts" name="donations_custom_payment_preset_amounts"
                  class="cpf-admin-textarea" rows="3"><?php echo esc_textarea( $settings['preset_amounts'] ); ?></textarea>
        <div class="cpf-admin-help">
            <?php
            // translators: %s is the example amounts
            echo sprintf( esc_html( __( 'Separate suggested amounts with commas. Example: %s', 'donations-custom-payment' ) ), '50000,100000,200000,500000' ); ?><br>
            <?php
            // translators: %s is the currency name
            echo sprintf( esc_html( __( 'These amounts will be displayed in your current currency (%s).', 'donations-custom-payment' ) ), esc_html( $currency_info['name'] ) ); ?>
        </div>
    </p>
</div>
