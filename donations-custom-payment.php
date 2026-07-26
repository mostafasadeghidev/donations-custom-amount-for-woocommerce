<?php
/**
 * Plugin Name: Donations & Custom Amount for WooCommerce
 * Plugin URI: https://github.com/mostafasadeghidev/donations-custom-amount-for-woocommerce
 * Description: Let visitors pay a custom amount through WooCommerce - perfect for donations, fundraising, pay-what-you-want, and installment payments. Includes a flexible payment form, smart pre-filled links, tracking codes, and a full reporting system. Use shortcode [donations_custom_payment_form].
 * Version: 7.7.3
 * Author: Mostafa Sadeghi
 * Author URI: https://github.com/mostafasadeghidev
 * Text Domain: donations-custom-payment
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 7.0
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 10.2
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html

 * 
 * @package Donations_Custom_Payment
 * @version 7.7.3
 * @author Mostafa Sadeghi
 * @license GPL v2 or later
 * @copyright 2025 Mostafa Sadeghi
 * 
 * Donations & Custom Amount for WooCommerce is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 2 of the License, or
 * any later version.
 * 
 * Donations & Custom Amount for WooCommerce is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * 
 * You should have received a copy of the GNU General Public License
 * along with Donations & Custom Amount for WooCommerce. If not, see https://www.gnu.org/licenses/gpl-2.0.html.
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Load main plugin file
require_once plugin_dir_path( __FILE__ ) . 'includes/class-donations-custom-payment-core.php';
