<?php
/**
 * PHPUnit bootstrap for Donations & Custom Amount for WooCommerce.
 *
 * Requires the WordPress test library. Set WP_TESTS_DIR (or use wp-env /
 * the WP-CLI scaffold) so this can find includes/functions.php.
 *
 * These tests exercise pure logic in the Helpers and Reports classes and do
 * NOT require WooCommerce - the class files are loaded directly.
 *
 * @package Donations_Custom_Payment
 */

$_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $_tests_dir ) {
    $_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

$_functions = $_tests_dir . '/includes/functions.php';

if ( ! file_exists( $_functions ) ) {
    echo "Could not find the WordPress test library at {$_tests_dir}.\n";
    echo "Set the WP_TESTS_DIR environment variable to your wordpress-tests-lib path.\n";
    exit( 1 );
}

require_once $_functions;

/**
 * Load only the plugin classes under test (no WooCommerce dependency).
 */
function _cpf_manually_load_classes() {
    require dirname( __DIR__ ) . '/includes/class-donations-custom-payment-helpers.php';
    require dirname( __DIR__ ) . '/includes/class-donations-custom-payment-reports.php';
}
tests_add_filter( 'muplugins_loaded', '_cpf_manually_load_classes' );

require $_tests_dir . '/includes/bootstrap.php';
