# Tests

PHPUnit tests for the plugin's sensitive logic (amount validation, colour
conversion, report stats, report filtering/search, and error messages).

These require the **WordPress test library** — they are not meant to run inside
a normal WordPress install.

## Running locally

The quickest way is [`wp-env`](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/):

```bash
npm -g install @wordpress/env
wp-env start
wp-env run tests-cli --env-cwd=wp-content/plugins/donations-custom-payment phpunit
```

Or, with the classic WP-CLI scaffold:

```bash
# once: install the test library (needs MySQL)
bash bin/install-wp-tests.sh wordpress_test root '' localhost latest

# then run
WP_TESTS_DIR=/tmp/wordpress-tests-lib phpunit
```

## What is covered

| File | Covers |
| --- | --- |
| `test-helpers.php` | `hex_to_rgba()`, `validate_amount()`, `get_error_message()`, settings schema defaults |
| `test-reports.php` | `get_stats()`, `filter_rows()` (search by code/amount/name/purpose, custom date range) |

The tests load only the Helpers and Reports classes directly, so they do **not**
require WooCommerce to be installed.
