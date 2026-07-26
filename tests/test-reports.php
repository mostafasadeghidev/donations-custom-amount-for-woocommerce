<?php
/**
 * Tests for Donations_Custom_Payment_Reports (pure filtering / stats logic).
 *
 * @package Donations_Custom_Payment
 */

class Test_Donations_Custom_Payment_Reports extends WP_UnitTestCase {

    /**
     * Build a sample index row.
     */
    private function row( $args = array() ) {
        return array_merge(
            array(
                'id'         => 1,
                'timestamp'  => strtotime( '2026-01-15 12:00:00 UTC' ),
                'date'       => '2026/01/15 12:00',
                'status'     => 'completed',
                'first_name' => 'Ali',
                'last_name'  => 'Ahmadi',
                'email'      => 'ali@example.com',
                'total'      => 5000.0,
                'purpose'    => '',
                'code'       => '',
            ),
            $args
        );
    }

    /* ------------------------------------------------------------------ get_stats */

    public function test_get_stats_counts_all_rows() {
        $rows = array(
            $this->row( array( 'status' => 'completed', 'total' => 100.0 ) ),
            $this->row( array( 'status' => 'pending', 'total' => 50.0 ) ),
            $this->row( array( 'status' => 'processing', 'total' => 200.0 ) ),
        );
        $stats = Donations_Custom_Payment_Reports::get_stats( $rows );
        $this->assertSame( 3, $stats['total_orders'] );
        $this->assertEquals( 350.0, $stats['total_amount'] );
        $this->assertEquals( 350.0 / 3, $stats['avg_amount'] );
    }

    public function test_get_stats_only_successful_filters_statuses() {
        $rows = array(
            $this->row( array( 'status' => 'completed', 'total' => 100.0 ) ),
            $this->row( array( 'status' => 'pending', 'total' => 50.0 ) ),
            $this->row( array( 'status' => 'processing', 'total' => 200.0 ) ),
            $this->row( array( 'status' => 'failed', 'total' => 999.0 ) ),
        );
        $stats = Donations_Custom_Payment_Reports::get_stats( $rows, true );
        $this->assertSame( 2, $stats['total_orders'] );
        $this->assertEquals( 300.0, $stats['total_amount'] );
        $this->assertEquals( 150.0, $stats['avg_amount'] );
    }

    public function test_get_stats_empty_returns_zero_average() {
        $stats = Donations_Custom_Payment_Reports::get_stats( array() );
        $this->assertSame( 0, $stats['total_orders'] );
        $this->assertEquals( 0, $stats['avg_amount'] );
    }

    /* ------------------------------------------------------------------ filter_rows: search */

    public function test_filter_rows_search_by_code() {
        $rows = array(
            $this->row( array( 'id' => 1, 'code' => 'MOB-AHM' ) ),
            $this->row( array( 'id' => 2, 'code' => 'LAP-REZ' ) ),
        );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'all', 'MOB' );
        $this->assertCount( 1, $found );
        $this->assertSame( 1, $found[0]['id'] );
    }

    public function test_filter_rows_search_by_amount() {
        $rows = array(
            $this->row( array( 'id' => 1, 'total' => 34000.0 ) ),
            $this->row( array( 'id' => 2, 'total' => 12000.0 ) ),
        );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'all', '34000' );
        $this->assertCount( 1, $found );
        $this->assertSame( 1, $found[0]['id'] );
    }

    public function test_filter_rows_search_by_name() {
        $rows = array(
            $this->row( array( 'id' => 1, 'last_name' => 'Ahmadi' ) ),
            $this->row( array( 'id' => 2, 'last_name' => 'Karimi' ) ),
        );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'all', 'karimi' );
        $this->assertCount( 1, $found );
        $this->assertSame( 2, $found[0]['id'] );
    }

    public function test_filter_rows_search_by_purpose() {
        $rows = array(
            $this->row( array( 'id' => 1, 'purpose' => 'Second installment' ) ),
            $this->row( array( 'id' => 2, 'purpose' => 'Donation' ) ),
        );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'all', 'installment' );
        $this->assertCount( 1, $found );
        $this->assertSame( 1, $found[0]['id'] );
    }

    /* ------------------------------------------------------------------ filter_rows: custom date range */

    public function test_filter_rows_custom_date_range() {
        $rows = array(
            $this->row( array( 'id' => 1, 'timestamp' => strtotime( '2026-01-15 12:00:00 UTC' ) ) ),
            $this->row( array( 'id' => 2, 'timestamp' => strtotime( '2026-02-15 12:00:00 UTC' ) ) ),
        );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'custom', '', '2026-01-01', '2026-01-31' );
        $this->assertCount( 1, $found );
        $this->assertSame( 1, $found[0]['id'] );
    }

    public function test_filter_rows_all_returns_everything() {
        $rows = array( $this->row( array( 'id' => 1 ) ), $this->row( array( 'id' => 2 ) ) );
        $found = Donations_Custom_Payment_Reports::filter_rows( $rows, 'all', '' );
        $this->assertCount( 2, $found );
    }
}
