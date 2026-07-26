<?php
/**
 * Tests for Donations_Custom_Payment_Helpers.
 *
 * @package Donations_Custom_Payment
 */

class Test_Donations_Custom_Payment_Helpers extends WP_UnitTestCase {

    /* ------------------------------------------------------------------ hex_to_rgba */

    public function test_hex_to_rgba_six_digit() {
        $this->assertSame(
            'rgba(255, 0, 0, 1)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '#ff0000', 1.0 )
        );
    }

    public function test_hex_to_rgba_three_digit_shorthand() {
        $this->assertSame(
            'rgba(255, 0, 0, 1)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '#f00', 1.0 )
        );
    }

    public function test_hex_to_rgba_applies_alpha() {
        $this->assertSame(
            'rgba(0, 124, 186, 0.5)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '#007cba', 0.5 )
        );
    }

    public function test_hex_to_rgba_clamps_alpha_above_one() {
        $this->assertSame(
            'rgba(0, 0, 0, 1)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '#000000', 5 )
        );
    }

    public function test_hex_to_rgba_clamps_alpha_below_zero() {
        $this->assertSame(
            'rgba(0, 0, 0, 0)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '#000000', -1 )
        );
    }

    public function test_hex_to_rgba_empty_falls_back_to_black() {
        $this->assertSame(
            'rgba(0, 0, 0, 1)',
            Donations_Custom_Payment_Helpers::hex_to_rgba( '', 1.0 )
        );
    }

    /* ------------------------------------------------------------------ validate_amount */

    public function test_validate_amount_accepts_value_in_range() {
        $result = Donations_Custom_Payment_Helpers::validate_amount( '5000', 1000, 10000 );
        $this->assertTrue( $result['valid'] );
        $this->assertSame( 5000, $result['amount'] );
    }

    public function test_validate_amount_strips_commas() {
        $result = Donations_Custom_Payment_Helpers::validate_amount( '5,000', 1000, 10000 );
        $this->assertTrue( $result['valid'] );
        $this->assertSame( 5000, $result['amount'] );
    }

    public function test_validate_amount_rejects_below_minimum() {
        $result = Donations_Custom_Payment_Helpers::validate_amount( '500', 1000, 10000 );
        $this->assertFalse( $result['valid'] );
        $this->assertSame( 'min_amount', $result['code'] );
    }

    public function test_validate_amount_rejects_above_maximum() {
        $result = Donations_Custom_Payment_Helpers::validate_amount( '99999', 1000, 10000 );
        $this->assertFalse( $result['valid'] );
        $this->assertSame( 'max_amount', $result['code'] );
    }

    public function test_validate_amount_rejects_empty() {
        $result = Donations_Custom_Payment_Helpers::validate_amount( '0', 1000, 10000 );
        $this->assertFalse( $result['valid'] );
        $this->assertSame( 'empty_amount', $result['code'] );
    }

    public function test_validate_amount_accepts_boundaries() {
        $min = Donations_Custom_Payment_Helpers::validate_amount( '1000', 1000, 10000 );
        $max = Donations_Custom_Payment_Helpers::validate_amount( '10000', 1000, 10000 );
        $this->assertTrue( $min['valid'] );
        $this->assertTrue( $max['valid'] );
    }

    /* ------------------------------------------------------------------ get_error_message */

    public function test_get_error_message_returns_non_empty_for_known_codes() {
        foreach ( array( 'security', 'empty_amount', 'min_amount', 'max_amount', 'purpose_required', 'code_required', 'too_fast', 'too_many', 'cart_error' ) as $code ) {
            $this->assertNotEmpty( Donations_Custom_Payment_Helpers::get_error_message( $code ), "Empty message for code: {$code}" );
        }
    }

    public function test_get_error_message_unknown_code_returns_generic() {
        $this->assertNotEmpty( Donations_Custom_Payment_Helpers::get_error_message( 'not_a_real_code' ) );
    }

    /* ------------------------------------------------------------------ settings schema */

    public function test_settings_schema_has_expected_keys_and_defaults() {
        $schema = Donations_Custom_Payment_Helpers::get_settings_schema();
        $this->assertArrayHasKey( 'min_amount', $schema );
        $this->assertArrayHasKey( 'show_tracking_code', $schema );
        $this->assertArrayHasKey( 'show_thank_you', $schema );
        $this->assertSame( 'no', $schema['show_tracking_code']['default'] );
        $this->assertSame( 'yes', $schema['show_preset_amounts']['default'] );
    }
}
