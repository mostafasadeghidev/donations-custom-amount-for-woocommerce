# Changelog

All notable changes to **Donations & Custom Amount for WooCommerce**.
This project adheres to [Semantic Versioning](https://semver.org/).

## [7.7.3]
- **Compliance (Plugin Check):** cleared the remaining `PrefixAllGlobals` notices. The template render helpers (`donations_custom_payment_field_text`, `_field_select`, `_render_color_card`) are now prefixed, and each view partial annotates its scoped template variables — they are locals inside the view-loader method, not real globals, which the sniff cannot detect. No behavior change.

## [7.7.2]
- **Compliance (Plugin Check):** bumped "Tested up to" and rewrote the readme short description in English, as required by the WordPress.org Plugin Directory.
- **Hardening:** added explicit input sanitization at the point of access for the reports date filter and date range. Functionally unchanged — the values were already validated via internal helpers; this satisfies the static analyzer.
- **Safer uninstall:** deleting the plugin now removes only its own settings and cached data. The WooCommerce payment product, its category and all orders are preserved, so removing the plugin can never destroy commerce history (delete the product manually if you ever want it gone). A later re-install reuses the same product by SKU, keeping reports linked.
- Aligned internal `@version` tags with the release version.

## [7.7.1]
- **Resilience:** reports (and the CSV export) now discover orders from two complementary sources — the per-order payment flag written on every submission **and** the payment product's line item. If the payment product is ever deleted or its SKU changed, the full history keeps showing instead of appearing empty. In normal operation the output is identical to before.
- Read-only change: no settings, orders or stored data are modified. Works on both HPOS and legacy order storage.

## [7.7.0]
- **Performance:** frontend CSS/JS now load only on pages that show the form or thank-you message (via shortcode detection), not site-wide.
- **Scoped styling:** the form's RTL/LTR direction and font are applied only inside the form container through CSS variables, so the plugin no longer affects the rest of the theme.
- Fixed the color/design controls to be fully driven by container CSS variables (removes an inline-style edge case on RTL admin languages).
- **Accessibility:** settings tabs degrade gracefully without JavaScript (a `<noscript>` fallback keeps every tab reachable) and no longer flash all tabs when JavaScript is enabled.
- **Dev:** added a PHPUnit test suite (amount validation, color conversion, error messages, report filtering/stats). Test files are excluded from the released package.

## [7.6.0]
- Added German, Spanish, French and Arabic translations (now 7 languages total).

## [7.5.1]
- Fixed the "Save Settings" button appearing on the read-only Guide tab.

## [7.5.0]
- **Rebrand:** display name is now "Donations & Custom Amount for WooCommerce"; dashboard menu reads "Custom Amount". Display-name only — slug, text domain, SKU, settings, orders and tracking codes are unchanged.

## [7.4.1]
- Reports search now also matches the payment amount (`34000` and `34,000`).
- Search box placeholder reflects all searchable fields.

## [7.4.0]
- **New:** custom thank-you message on the order-received page (configurable title + message, shown only for this form's payments, styled card, off by default).

## [7.3.1]
- Removed the obsolete "leave empty to disable" hint under Suggested Amounts.

## [7.3.0]
- **New:** "Show Suggested Amounts" toggle to hide/show the suggested amount buttons directly.

## [7.2.0]
- Reorganized the "Texts and Titles" tab into grouped sections with a responsive two-column grid.

## [7.1.1]
- Fixed the transparency slider gradient being reversed on RTL admin languages.
- Saving settings now keeps you on the current tab.

## [7.1.0]
- Redesigned the "Colors and Design" tab as a responsive grid of compact color cards with a modern transparency control.

## [7.0.0]
- **New:** tracking code to group related installment/campaign payments (searchable in reports).
- **New:** smart links support a `code` parameter; captured even when the field is hidden.
- **New:** "Custom Payment" column in the WooCommerce Orders list (HPOS + legacy).
- **New:** Guide tab in settings covering usage, smart links and limitations.

## [6.9.0]
- **Security:** three-layer anti-spam — honeypot, signed time-trap and per-IP rate limiting (invisible to real users).

## [6.8.1]
- Fixed reports JavaScript (custom date range + live search) on the standalone reports page.

## [6.8.0]
- **New:** custom date range filter and live (AJAX) search in reports.

## [6.7.0]
- **New:** optional "Payment For" field, CSV export of reports, smart `amount`/`desc` links, and a Kurdish (Sorani) translation.

## [6.6.0]
- **New:** dedicated top-level "Custom Payment" dashboard menu with separate Settings and Reports pages.

## [6.5.0]
- Storage-agnostic reports via the WooCommerce CRUD API (HPOS + legacy), transient caching, consolidated settings storage, and template-based markup.

## [6.4.0]
- Fixed translation loading, reports tab navigation and HPOS order links; hardened redirect/error handling.

---

Older history is kept in [`changelog.txt`](changelog.txt).
