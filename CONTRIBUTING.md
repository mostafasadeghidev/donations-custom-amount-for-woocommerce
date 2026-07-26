# Contributing

Thanks for your interest in improving **Donations & Custom Amount for WooCommerce**! 🎉

## Reporting bugs

Open an issue and include:

- WordPress, WooCommerce and PHP versions
- Whether **HPOS** (High-Performance Order Storage) is enabled
- Clear steps to reproduce, and what you expected vs. what happened
- Any relevant errors from your debug log

## Suggesting features

Open an issue describing the use case. This plugin intentionally stays **simple and focused** on collecting custom amounts (donations + custom/installment payments), so features that turn it into a full inventory or subscription system are usually out of scope.

## Pull requests

1. Fork the repository and create a branch from `main`.
2. Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/).
3. Keep all user-facing text translatable with the `donations-custom-payment` text domain.
4. Do **not** change internal identifiers (text domain, option names, the `custom-payment-fee` SKU, or `_donations_custom_payment*` meta keys) — existing sites depend on them.
5. If you add or change strings, update the language files under `/languages` (`.pot`, `.po`, `.mo`) for all bundled locales: English, Persian (`fa_IR`), Kurdish/Sorani (`ckb`), German (`de_DE`), Spanish (`es_ES`), French (`fr_FR`) and Arabic (`ar`).
6. Update `changelog.txt`, `CHANGELOG.md` and the `Stable tag` / version headers.

## Development

The repo ships a `phpcs.xml.dist` ruleset. To lint locally:

```bash
composer install
composer lint       # report issues
composer lint:fix   # auto-fix what can be fixed
```

A GitHub Actions workflow runs the official **WordPress Plugin Check** on every push and pull request.

## Translations

The plugin ships fully translated in **7 languages**: English, Persian (فارسی), Kurdish — Sorani (کوردی), German, Spanish, French and Arabic (العربية). Contributions that improve these or add a new language are very welcome — add a matching `.po`/`.mo` pair under `/languages`.

## License

By contributing, you agree that your contributions are licensed under the **GPL v2 or later**.
