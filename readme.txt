=== Donations & Custom Amount for WooCommerce ===
Contributors: mostafasadeghi020
Tags: donations, custom amount, pay what you want, fundraising, installment
Requires at least: 5.0
Tested up to: 7.0
Requires PHP: 7.4
WC requires at least: 5.0
WC tested up to: 10.2
Stable tag: 7.7.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let visitors pay a custom amount through WooCommerce - perfect for donations, fundraising, pay-what-you-want and installment payments.

== Description ==

**Donations & Custom Payment** is a comprehensive WooCommerce donation and custom payment plugin that creates flexible payment forms with custom amounts. Perfect for charities, non-profits, crowdfunding campaigns, and businesses that want to offer pay-what-you-want options.

**Key Features:**
* **WooCommerce Donation System**: Seamless integration with WooCommerce for secure payments
* **Custom Payment Forms**: Create flexible payment forms with custom amount inputs
* **Pay What You Want**: Allow customers to choose their own payment amount
* **Flexible Payment Options**: Set minimum and maximum amounts with preset buttons
* **Donation Management**: Track and manage all donations through WooCommerce
* **Multi-language Support**: Fully translatable with Persian and English included
* **Color Customization**: Complete control over colors with alpha transparency
* **Admin Reports**: Track orders and sales with filtering options
* **Mobile Responsive**: Works perfectly on all devices

= Key Features =

* 💰 **WooCommerce Donation System**: Seamless integration with WooCommerce
* 🎯 **Custom Payment Forms**: Create flexible payment forms
* 💸 **Pay What You Want**: Allow customers to choose their own amount
* 🎨 **Advanced Color Controls**: Colors with transparency support
* 📊 **Comprehensive Reports**: Order tracking with date filtering
* 🌐 **Internationalization**: Ready for translation (Persian & English)
* ⚙️ **Easy Configuration**: User-friendly admin panel
* 📱 **Mobile Friendly**: Responsive design for all devices

= Usage =

Simply use the shortcode `[donations_custom_payment_form]` anywhere you want to display the payment form.

= Languages =

* English - en_US
* Persian (Farsi) - fa_IR
* Kurdish (Sorani) - ckb
* German - de_DE
* Spanish - es_ES
* French - fr_FR
* Arabic - ar

= Requirements =

* WordPress 5.0 or higher
* WooCommerce plugin
* PHP 7.4 or higher

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/donations-custom-payment` directory
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Make sure WooCommerce is installed and activated
4. Configure the plugin from the "Custom Payment" menu in your WordPress dashboard
5. Add the shortcode `[donations_custom_payment_form]` to any page or post

== Frequently Asked Questions ==

= Does this plugin require WooCommerce? =

Yes, this plugin requires WooCommerce to be installed and activated for the checkout functionality.

= Can I customize the colors? =

Yes! The plugin includes advanced color customization with transparency support for all elements.

= Is the plugin translatable? =

Yes, the plugin is fully translation-ready and includes Persian and English translations out of the box.

= Can I track orders? =

Yes, the plugin includes a comprehensive reports section showing all orders with filtering options.

= Does it work on mobile devices? =

Yes, the plugin is fully responsive and works perfectly on all devices.

= Is the plugin compatible with WooCommerce HPOS? =

Yes, the plugin is fully compatible with WooCommerce High-Performance Order Storage (HPOS) feature.

== Screenshots ==

1. Payment form with custom amount input
2. Admin settings panel with color customization
3. Order reports and tracking
4. Mobile responsive design

== Changelog ==

= 7.7.3 =
* COMPLIANCE: Resolved the remaining Plugin Check notices. The template render helpers are now prefixed, and the reports/settings/form partials mark their scoped template variables so the "prefix all globals" check no longer flags them (these variables are locals inside the view-loader method, not real globals). No behavior change.

= 7.7.2 =
* COMPLIANCE: Updated "Tested up to" and rewrote the readme short description in English, per the WordPress.org Plugin Directory requirements.
* HARDENING: Added explicit input sanitization at the point of access for the reports date filter and date range (functionally unchanged - the values were already validated).
* SAFER UNINSTALL: Deleting the plugin now removes only its own settings and cached data. The WooCommerce payment product, its category and all orders are kept, so your commerce history is never destroyed by removing the plugin (delete the product manually if you ever want it gone).
* HOUSEKEEPING: Aligned internal @version tags with the release version.

= 7.7.1 =
* IMPROVEMENT: Reports are now much more resilient. Orders are discovered from two sources - the per-order flag saved on every payment AND the payment product - so if the payment product is ever deleted or its SKU changed, the reports (and CSV export) keep showing the full history instead of appearing empty. In normal operation the results are identical to before.
* NOTE: Read-only change - no settings, orders or stored data are modified. Fully compatible with both HPOS and legacy order storage.

= 7.7.0 =
* IMPROVEMENT: The frontend stylesheet and script now load only on pages that actually show the payment form or the thank-you message (detected via the shortcode), instead of on every page. Lighter, faster site-wide.
* IMPROVEMENT: The form's text direction (RTL/LTR) and Tahoma-style font are now applied only inside the form container via CSS variables, so the plugin no longer risks affecting the rest of the theme's layout or fonts.
* FIX: On right-to-left admin languages, the color/design controls are fully driven by CSS variables set on the container, removing an inline-style edge case.
* ACCESSIBILITY: The settings tabs now degrade gracefully without JavaScript - every tab section stays visible and reachable (via a <noscript> fallback) if a script fails to load, with no flash of all tabs when JavaScript is enabled.
* DEV: Added a PHPUnit test suite (amount validation, color conversion, error messages, report filtering and stats) plus bootstrap and configuration. Test files are excluded from the released package.

= 7.6.0 =
* NEW: Four more translations added - German (de_DE), Spanish (es_ES), French (fr_FR) and Arabic (ar). The plugin now ships fully translated in 7 languages.

= 7.5.1 =
* FIX: The "Save Settings" button no longer appears on the Guide tab (which is read-only documentation with nothing to save). It now shows only on the settings tabs.

= 7.5.0 =
* REBRAND: The plugin's display name is now "Donations & Custom Amount for WooCommerce" for a clearer description of what it does. The dashboard menu now reads "Custom Amount".
* NOTE: This is a display-name change only. The internal plugin slug, text domain, product SKU, settings, orders and tracking codes are all unchanged - your existing data and links keep working exactly as before.

= 7.4.1 =
* IMPROVEMENT: Reports search now also matches the payment amount (both "34000" and "34,000" formats work).
* IMPROVEMENT: The reports search box placeholder now reflects everything you can search by (name, email, order number, amount, tracking code, "Payment For").

= 7.4.0 =
* NEW: Custom thank-you message shown to the customer on the "order received" page after a successful payment. Configure a title and message in the Texts tab; word it for donations or installment payments as you like. It appears only for payments made through this form, in a clean card whose accent matches your button color. Off by default.

= 7.3.1 =
* CLEANUP: Removed the now-obsolete "To disable this section, leave the content empty" hint under Suggested Amounts, since a dedicated Show/Hide toggle now controls it.

= 7.3.0 =
* NEW: A "Show Suggested Amounts" toggle in the Texts tab lets you hide/show the suggested amount buttons directly, matching the other show/hide options. (Previously the only way to hide them was to clear the amounts list in the General tab.) Defaults to shown, so existing forms are unchanged.

= 7.2.0 =
* IMPROVEMENT: Reorganized the "Texts and Titles" tab - fields are now grouped into clear sections (Titles & Button, Amount Field, Description, "Payment For" Field, "Tracking Code" Field) and laid out in a responsive two-column grid instead of one long list.

= 7.1.1 =
* FIX: Transparency slider gradient was reversed on RTL admin languages (a 5% value looked like 95%). The gradient now follows the slider direction.
* IMPROVEMENT: After saving settings, the page now returns to the tab you were on instead of jumping back to the first tab.

= 7.1.0 =
* IMPROVEMENT: Redesigned the "Colors and Design" tab - colors are now shown as compact cards in a responsive grid instead of a long vertical list.
* IMPROVEMENT: Each color card has a cleaner control: a rounded color picker, a modern transparency slider with a live percentage, and a checkerboard swatch that previews the exact color + transparency result.
* IMPROVEMENT: The color controls are now rendered server-side (markup + CSS) with minimal JavaScript, so they appear instantly without the previous load delay.

= 7.0.0 =
* NEW: Tracking code - an optional short code (e.g. an installment contract or a donation campaign) that ties related payments together. Search it in Reports to see all related payments side by side with their total and count.
* NEW: Smart links now support a "code" parameter: /pay/?amount=34000&code=MOB-AHM pre-fills both the amount and the tracking code. A code in the link is captured even when the field is hidden. Existing links (?55000 and ?amount=&desc=) are unchanged.
* NEW: "Custom Payment" column in the WooCommerce Orders list (works on both HPOS and legacy screens) - shows the tracking code, so plugin orders are identifiable at a glance.
* NEW: Tracking code appears in the reports table (with search), the CSV export, the cart/checkout review, the admin order screen and customer emails.
* NEW: Optional visible "Tracking Code" field on the form (with optional required mode) for customers who type it themselves.
* NEW: A "Guide" tab in the settings page explaining usage, smart links, and the plugin's limitations.
* NOTE: Fully backward compatible - existing settings, product, orders and links are untouched.

= 6.9.0 =
* SECURITY: Three-layer anti-spam protection on the payment form, fully invisible to real users (no CAPTCHA):
* SECURITY: Honeypot - a visually hidden field that bots fill in; triggered submissions are dropped silently
* SECURITY: Signed time-trap - submissions posted faster than a human could (default 3 seconds, forgery-proof HMAC timestamp) are rejected with a friendly retry message; page caching is handled correctly
* SECURITY: Per-IP rate limiting - max 15 submissions per minute per IP (generous on purpose for carrier-grade NAT); both thresholds filterable via donations_custom_payment_rate_limit and donations_custom_payment_min_submit_seconds

= 6.8.1 =
* FIX: Custom date range fields now appear immediately when "Custom Range" is selected, and live search works on the reports page. An early return in the admin script (left over from the tabbed layout) was stopping all reports JavaScript from running on the standalone reports page.

= 6.8.0 =
* NEW: Custom date range filter in reports - pick any from/to dates via native date pickers ("Custom Range" option in the time filter)
* NEW: Live search in reports - results update as you type (debounced AJAX, secured with nonce + capability check); changing the time filter or date range also refreshes results instantly without a page reload
* IMPROVEMENT: CSV export and pagination links respect the custom date range
* IMPROVEMENT: Results area announces updates to screen readers (aria-live)
* REFACTOR: Orders table + pagination extracted to a shared partial rendered by both the page and the AJAX endpoint

= 6.7.0 =
* NEW: Optional "Payment For" field on the payment form - the payer writes what the payment is for (installment number, donation intent, ...). Shown in cart, checkout, admin order screen, customer emails and reports, and saved as order meta. Can be made required in settings.
* NEW: CSV export of reports - one click exports the currently filtered orders (with UTF-8 BOM so Excel renders Persian/Arabic-script text correctly), secured with nonce + capability check and hardened against CSV formula injection
* NEW: Smart payment links - /pay/?amount=55000&desc=Installment%202 pre-fills both the amount and the "Payment For" field, so sellers can send customers a personalized payment link; the legacy /pay/?55000 format still works
* NEW: Kurdish (Sorani, ckb) translation added alongside Persian and English
* IMPROVEMENT: Report search now also matches the "Payment For" text
* IMPROVEMENT: Reports table shows a "Payment For" column when the field is enabled or any order has one
* NOTE: All changes are backward compatible - existing settings, the payment product and previous orders remain untouched

= 6.6.0 =
* NEW: Dedicated top-level "Custom Payment" menu in the WordPress dashboard with two submenus: Settings and Reports
* NEW: Reports now live on their own standalone admin page instead of a tab inside the settings screen
* IMPROVEMENT: "Reports" quick-access button added next to the settings page title
* IMPROVEMENT: Settings page keeps three focused tabs (General, Texts, Design)
* IMPROVEMENT: Plugin "Configure" action link and all report filter/pagination URLs updated to the new menu locations

= 6.5.0 =
* HPOS: Reports fully rewritten to be storage-agnostic - order data is now read through the WooCommerce CRUD API (wc_get_order), so a single code path works identically with High-Performance Order Storage (recommended) and legacy post storage
* HPOS: Customer first/last name now displays correctly in reports when HPOS is enabled (previously empty)
* HPOS: Order edit links now always point to the correct screen via WC_Order::get_edit_order_url()
* PERFORMANCE: Reports are cached in a transient (5 minutes) and automatically invalidated when orders are created, change status, or are deleted
* PERFORMANCE: Removed ~900 lines of duplicated raw SQL (parallel HPOS/legacy query paths no longer needed)
* REFACTOR: All ~40 settings consolidated into a single array option (donations_custom_payment_settings) with a central schema defining type, sanitization and default for every field; legacy options migrate automatically on upgrade
* REFACTOR: All admin and frontend markup moved to template files under includes/views/ - PHP classes now contain logic only
* REFACTOR: Inline styles in the admin (reports table, filters, pagination, info boxes) replaced with CSS classes
* IMPROVEMENT: Frontend validation errors now display inline below the amount field (accessible role="alert") instead of a browser alert() popup
* IMPROVEMENT: Reports order-status labels now come from wc_get_order_status_name(), so custom statuses display correctly and translations follow WooCommerce
* IMPROVEMENT: Trashed and draft orders are excluded from reports
* IMPROVEMENT: "No Image" placeholder in the admin media picker is now translatable
* NOTE: Donation and installment-payment use cases are both fully supported - customize the product name, form title, button text and amounts per use case in settings

= 6.4.0 =
* FIX: Bundled translations in /languages now load correctly via load_plugin_textdomain() on the init hook (WordPress 6.7+ standard)
* FIX: Reports tab no longer jumps back to the General tab after applying filters or paginating - the active tab is read from the URL
* FIX: Shortcode output no longer echoes error messages outside the returned content (messages now render in the correct position on the page)
* FIX: Order "View" link in reports now opens the correct HPOS order edit screen when High-Performance Order Storage is enabled
* FIX: Removed wpdb::prepare() calls without placeholders that triggered PHP notices in debug mode
* FIX: Corrected product meta saving (set_meta_data was silently failing; now uses update_meta_data)
* SECURITY: Error messages are now passed as whitelisted error codes in redirect URLs instead of raw text, eliminating reflected-content output
* SECURITY: All redirects now use wp_safe_redirect() with a safe fallback when no referer exists
* SECURITY: Select field values (show/hide options) are validated against a whitelist before saving
* IMPROVEMENT: Preset amounts are normalized to clean comma-separated integers on save
* IMPROVEMENT: Unified the payment product creation logic into a single shared helper (used by both the form and admin settings)
* IMPROVEMENT: Settings saved notice now uses the standard admin_notices hook and is dismissible
* IMPROVEMENT: Asset versions now include file modification time for automatic cache busting
* IMPROVEMENT: Preset amount buttons are keyboard accessible (Enter/Space) with proper button roles
* IMPROVEMENT: Amount field uses inputmode="numeric" for a better mobile keyboard and valid HTML (data-min/data-max instead of min/max on text input)
* I18N: Reports pagination summary ("Showing X to Y of Z orders") is now translatable
* CLEANUP: Removed unused AJAX nonce, dead success-message code, and unnecessary cache/rewrite flushes

= 6.3.3 =
* Removed border from preset amount buttons for cleaner design
* Changed amount info display format to show currency name after amount
* Improved amount range display: now shows "Minimum: 2,000,000 IRR | Maximum: 10,000,000 IRR"
* Enhanced visual consistency across form elements

= 6.3.2 =
* Fixed alpha transparency value not saving correctly in admin panel
* Improved alpha slider value detection with multiple fallback methods
* Enhanced form submission to read alpha values from slider, dataset, and saved attributes
* Better reliability for color transparency settings

= 6.3.1 =
* Fixed inline CSS loading timing issue for custom colors
* Moved dynamic color styles from shortcode to wp_enqueue_scripts hook
* Improved WordPress Coding Standards compliance
* Enhanced performance by loading styles at correct time
* Better compatibility with caching plugins

= 6.3.0 =
* VERSION: Updated to version 6.3.0 for enhanced WordPress.org compliance
* SECURITY: Improved WooCommerce dependency check using class_exists() instead of in_array()
* MAINTENANCE: Updated copyright year to 2025
* COMPATIBILITY: Enhanced multisite compatibility for WooCommerce detection
* CODE QUALITY: Comprehensive code review and optimization
* TRANSLATION: Updated all translation files with new shortcode references
* STANDARDS: Full compliance with latest WordPress.org Plugin Directory guidelines

= 6.2.3 =
* COMPLIANCE: Fixed Contributors field to use correct WordPress.org username (mostafasadeghi020)
* COMPLIANCE: Replaced all direct script/style tags with proper wp_enqueue_script() and wp_enqueue_style() functions
* COMPLIANCE: Added comprehensive nonce verification for all input handling and form submissions
* COMPLIANCE: Updated all generic function/class prefixes to unique identifiers (4+ characters)
* COMPLIANCE: Changed shortcode from [custom_payment_form] to [donations_custom_payment_form] for uniqueness
* SECURITY: Enhanced output escaping for all number_format() outputs
* SECURITY: Added proper nonce verification for reports filtering system
* CODE QUALITY: Updated all JavaScript localization handles to use unique prefixes
* CODE QUALITY: Improved inline CSS handling using wp_add_inline_style() instead of direct echo
* COMPATIBILITY: Full compliance with WordPress.org Plugin Directory security requirements

= 6.2.2 =
* Enhanced security documentation and code review compliance
* Comprehensive WordPress.org repository standards implementation
* Complete wp_enqueue_scripts and wp_enqueue_style implementation verification
* Comprehensive nonce verification and user permission validation
* Enhanced input sanitization and data validation throughout the plugin
* Full compliance with WordPress Plugin Directory security requirements
* SECURITY FIX: Added proper esc_html() escaping for number_format() outputs
* SECURITY: Enhanced output escaping validation across all template files
* SECURITY: Verified all database queries use proper $wpdb->prepare() and $wpdb->esc_like()
* CODE QUALITY: Updated all file version numbers to maintain consistency
* CODE QUALITY: Comprehensive security audit completed for WordPress.org compliance

= 6.2.1 =
* Code optimization for WordPress.org repository release
* Fixed all WordPress coding standards issues
* Updated plugin prefix from 'cpf' to 'donations_custom_payment_'
* Enhanced security with proper nonce verification
* Improved data sanitization and validation
* Updated all file names and class names for better compatibility

= 6.2.0 =
* Improved translation system
* Enhanced code comments
* Improved reporting calculations
* Added Settings link on WordPress plugins page for easy access
* Implemented search and filter functionality in reports section
* Improved admin panel accessibility and user experience
* Enhanced product management capabilities

= 5.0.1 =
* Enhanced virtual product editing capabilities
* Added product category management
* Implemented product image upload functionality
* Improved product customization options

= 4.0.1 =
* Added comprehensive payment reporting system
* Enhanced translation support and localization
* Implemented High-Performance Order Storage (HPOS) compatibility
* Fixed styling issues and improved visual consistency
* Added support for amount-containing links
* Implemented comprehensive guide for amount link usage

= 3.0.0 =
* Added active WooCommerce currency selection
* Implemented form text and title editing capabilities
* Added form style and button customization options
* Enhanced translation system and localization

= 2.2.0 =
* Added preset amount suggestions for quick selection
* Enhanced admin panel styling and visual appeal
* Implemented comprehensive usage guide and documentation
* Improved user interface and experience

= 1.0.1 =
* Implemented amount input form with WooCommerce payment integration
* Added admin panel for minimum and maximum price configuration
* Created custom product management system
* Established core payment form functionality

== Upgrade Notice ==

= 7.7.3 =
Final Plugin Check cleanup: prefixed template helpers and annotated scoped template variables. No functional change.

= 7.7.2 =
Compliance and safety polish: WordPress.org readme fixes, extra input sanitization on the reports filters, and a safer uninstall that preserves your payment product and orders. Fully backward compatible.

= 7.7.1 =
Reports are now resilient: even if the payment product is deleted or its SKU is changed, your full payment history keeps showing. Read-only change, fully backward compatible.

= 7.7.0 =
Performance and polish: frontend assets now load only where the form appears, the form's RTL/font styling is scoped to the form container, and the settings tabs work without JavaScript. Fully backward compatible.

= 7.0.0 =
Adds a tracking code to group related installment or campaign payments, a "code" link parameter, an orders-list column, and a Guide tab. Fully backward compatible.

= 6.6.0 =
The plugin now has its own "Custom Payment" dashboard menu with separate Settings and Reports pages for faster access.

= 6.5.0 =
Major internal upgrade: fully storage-agnostic reports (HPOS + legacy), cached reporting, consolidated settings storage with automatic migration, and template-based markup. Recommended for all users.

= 6.4.0 =
Recommended update: fixes translation loading, reports tab navigation, HPOS order links, and hardens redirect/error handling per WordPress.org standards.

= 6.2.0 =
Major update with improved translation system, enhanced code comments, and improved reporting calculations.

= 5.0.1 =
Feature update with enhanced virtual product editing, category management, and image upload functionality.

= 4.0.1 =
Comprehensive update with payment reporting system, HPOS compatibility, and amount link support.

= 3.0.0 =
Feature update with WooCommerce currency selection, form customization, and enhanced localization.

= 2.2.0 =
Interface update with preset amount suggestions, improved admin styling, and comprehensive documentation.

= 1.0.1 =
Initial stable release with core payment form functionality and WooCommerce integration.

== Support ==

For support, feature requests, or bug reports, please visit our [GitHub repository](https://github.com/mostafasadeghidev).

== Privacy ==

This plugin does not collect or store any personal data beyond what is already collected by WooCommerce for order processing.

== Credits ==

* Developed by [Mostafa Sadeghi](https://github.com/mostafasadeghidev)
* Icons by [WordPress Dashicons](https://developer.wordpress.org/resource/dashicons/)
* Color picker components inspired by WordPress core
