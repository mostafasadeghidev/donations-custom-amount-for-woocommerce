<?php
/**
 * Main plugin class for Donations & Custom Payment
 * 
 * @package Donations_Custom_Payment
 * @version 7.7.3
 * @author Mostafa Sadeghi
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Donations_Custom_Payment_Core {
    
    /**
     * Plugin version
     */
    const VERSION = '7.7.3';
    
    /**
     * Plugin instance
     */
    private static $instance = null;
    
    /**
     * Get plugin instance
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Define paths
        if ( ! defined( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL' ) ) {
            define( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_URL', plugin_dir_url( dirname( __FILE__ ) ) );
        }
        if ( ! defined( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH' ) ) {
            define( 'DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH', plugin_dir_path( dirname( __FILE__ ) ) );
        }
        
        // Load dependencies
        add_action( 'plugins_loaded', array( $this, 'load_dependencies' ) );

        // Load text domain (on init, as required since WordPress 6.7)
        add_action( 'init', array( $this, 'load_textdomain' ) );

        // Declare HPOS compatibility
        add_action( 'before_woocommerce_init', array( $this, 'declare_hpos_compatibility' ) );
    }
    
    /**
     * Load required files
     */
    public function load_dependencies() {
        // Check if WooCommerce is available
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
            return;
        }
        
        // Load helper classes
        $files = array(
            'includes/class-donations-custom-payment-helpers.php',
            'includes/class-donations-custom-payment-form.php',
            'includes/class-donations-custom-payment-admin.php',
            'includes/class-donations-custom-payment-assets.php',
            'includes/class-donations-custom-payment-reports.php'
        );
        
        foreach ( $files as $file ) {
            $file_path = DONATIONS_CUSTOM_PAYMENT_PLUGIN_PATH . $file;
            if ( file_exists( $file_path ) ) {
                require_once $file_path;
            }
        }

        // One-time migration of legacy per-key options to the single settings array
        $this->maybe_migrate_settings();

        // Initialize classes
        if ( class_exists( 'Donations_Custom_Payment_Form' ) ) {
            Donations_Custom_Payment_Form::get_instance();
        }
        if ( class_exists( 'Donations_Custom_Payment_Admin' ) ) {
            Donations_Custom_Payment_Admin::get_instance();
        }
        if ( class_exists( 'Donations_Custom_Payment_Assets' ) ) {
            Donations_Custom_Payment_Assets::get_instance();
        }
        if ( class_exists( 'Donations_Custom_Payment_Reports' ) ) {
            Donations_Custom_Payment_Reports::get_instance();
        }
    }
    
    /**
     * Migrate legacy per-key options into the single settings array option.
     *
     * Runs once: skipped as soon as the new option exists, or on fresh
     * installs where no legacy options are present.
     */
    private function maybe_migrate_settings() {
        if ( ! class_exists( 'Donations_Custom_Payment_Helpers' ) ) {
            return;
        }

        // Already migrated (or saved at least once with the new format)
        if ( false !== get_option( Donations_Custom_Payment_Helpers::SETTINGS_OPTION, false ) ) {
            return;
        }

        // Fresh install: no legacy options to migrate, defaults apply virtually
        if ( false === get_option( 'donations_custom_payment_min_amount', false ) ) {
            return;
        }

        $schema   = Donations_Custom_Payment_Helpers::get_settings_schema();
        $migrated = array();

        foreach ( $schema as $key => $field ) {
            $value = get_option( 'donations_custom_payment_' . $key, null );
            if ( null !== $value ) {
                $migrated[ $key ] = $value;
            }
        }

        update_option( Donations_Custom_Payment_Helpers::SETTINGS_OPTION, $migrated );

        // Remove the legacy options
        foreach ( array_keys( $schema ) as $key ) {
            delete_option( 'donations_custom_payment_' . $key );
        }

        Donations_Custom_Payment_Helpers::flush_settings_cache();
    }

    /**
     * Load text domain
     *
     * WordPress.org language packs load automatically, but the translations
     * bundled in /languages must be loaded explicitly.
     */
    public function load_textdomain() {
        // Kept intentionally: the plugin supports WordPress 5.0+, where bundled
        // translations are NOT auto-loaded (reliable just-in-time loading of a
        // plugin's own /languages folder only arrived in WP 6.7). It also ships
        // locales that have no translate.wordpress.org language pack (e.g. ckb).
        // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- See note above; required for WP 5.0-6.6 and bundle-only locales.
        load_plugin_textdomain(
            'donations-custom-payment',
            false,
            dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages'
        );
    }
    
    /**
     * Display WooCommerce missing notice
     */
    public function woocommerce_missing_notice() {
        echo '<div class="notice notice-error"><p>' . 
             esc_html( __( 'Donations & Custom Payment requires WooCommerce to be installed and activated.', 'donations-custom-payment' ) ) . 
             '</p></div>';
    }
    
    /**
     * Declare HPOS compatibility
     */
    public function declare_hpos_compatibility() {
        if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
            $plugin_file = dirname( dirname( __FILE__ ) ) . '/donations-custom-payment.php';
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', $plugin_file, true );
        }
    }
    
    /**
     * Plugin activation
     *
     * No option seeding needed: defaults come from the settings schema and
     * apply automatically until the admin saves the settings once.
     */
    public static function activate() {
        // Nothing to do on activation.
    }

    /**
     * Plugin deactivation
     */
    public static function deactivate() {
        // Nothing to clean up on deactivation. Data removal happens in uninstall.php.
    }
}

// Initialize main class
Donations_Custom_Payment_Core::get_instance();

// Activation and deactivation hooks
register_activation_hook( dirname( dirname( __FILE__ ) ) . '/donations-custom-payment.php', array( 'Donations_Custom_Payment_Core', 'activate' ) );
register_deactivation_hook( dirname( dirname( __FILE__ ) ) . '/donations-custom-payment.php', array( 'Donations_Custom_Payment_Core', 'deactivate' ) );
