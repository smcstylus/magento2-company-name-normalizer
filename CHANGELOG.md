# Changelog

All notable changes to this module are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.7] - 2026-10-26

### Changed

- Stores > Configuration: the section label no longer repeats "SMCstylus" (the SMCstylus tab already says it).

## [Unreleased]

## [1.1.6] - 2026-10-19

### Changed

- Requires SMCstylus Main Core 1.8.4 or later: before 1.7.5 Main Core writes no module log in production mode, errors included, and before 1.8.3 the About page links documentation and support to a site that does not exist yet.

## [1.1.5] - 2026-10-19

### Changed

- PHP support is stated as 8.1 – 8.2, the versions Magento 2.4.6 supports; it said 8.3, which needs Magento 2.4.7 or later.

## [1.1.4] - 2026-10-19

### Changed

- The documentation and support links in `composer.json`, the README and the module catalogue point at the GitHub repository: its README and its issues.

## [1.1.3] - 2026-10-19

### Changed

- File headers give the author with email, website and the module's GitHub repository, in one format; the per-file `@version` tags, which no longer matched the module version, and the repeated feature lists are gone.
- The changelog, issues and home page links in `composer.json`, the README and the module catalogue point at the GitHub repository.

## [1.1.2] - 2026-10-19

### Fixed

- `composer.json` requires SMCstylus Main Core 1.7.0 or later, the version that provides the shared Help page this module uses (it asked for 1.6.0).
- The **Prefixes to remove** note and a Help table heading showed literal backticks; the note now shows its examples as code and the heading reads plainly, in every language.

## [1.1.1] - 2026-10-18

### Changed

- Errors are written to `var/log/smcstylus_companynamenormalizer.log`, through SMCstylus Main Core's logger, instead of Magento's general log.

### Fixed

- `composer.json` did not require Main Core, which the module needs.
- `etc/adminhtml/routes.xml` declared a schema that does not exist.

## [1.1.0] - 2026-10-17

### Added

- Translations: en, ro, fr, de, it (`xx.csv` and `xx_XX.csv`) for every admin text,
  including Settings, Help and About.
- Help and the Settings field explain that the dotted form `S.C.` is its own prefix entry.

### Fixed

- The quote-to-order step can no longer stop an order: a quote address without its quote,
  or any error while normalizing, is logged and the company name is left unchanged.
- The Help example table said "Unchanged" without translating it.

### Changed

- `LICENSE.txt` renamed to `LICENSE`; every PHP file carries the MIT header.
- README describes the current behaviour and the right admin paths.

## [1.0.2] - 2026-10-08

### Fixed

- Normalize the quote address again at Magento's quote-to-order conversion, so checkout paths that bypass the usual address-save services cannot retain a configured prefix in the order.

## [1.0.1] - 2026-09-30

### Changed

- Replaced client-specific company-name examples in settings, Help and project documentation with generic Company examples.
- Replaced the all/selected-store rule with native Magento Store View inheritance and per-Store-View overrides for enabled state and prefixes.
- Documented comma-separated and one-per-line prefix lists, with case-insensitive matching.

## [1.0.0] - 2026-09-30

### Added

- Initial MIT-licensed Magento module with Settings, Help and About pages.
- Safe literal-prefix normalization for checkout billing and shipping companies.
- Store-view targeting for all stores or a selected list of store views.
