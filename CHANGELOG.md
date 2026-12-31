# Changelog

## 1.1.0 - Unreleased

### Added
- Versions 25, 26 and 27 of `facebook/php-business-sdk`. Version 24 still works.
- Tests on GitHub Actions, for PHP 8.3 to 8.5 and every supported SDK version.

### Fixed
- `sendEvent()` and `sendEvents()` ignored the pixel id and always used the first pixel.
- Sending an event without `value` or `currency` raised PHP warnings.
- Events kept in the session were imported for the first pixel only.
- Integer pixel ids raised a `TypeError` when an event was added.
- Property values that contain `":`, and texts that are not valid UTF-8, broke the rendered script.
- Pixel ids, event names and event ids are escaped in the rendered script.
- Deprecation notice on PHP 8.5 when `pixel()` is called without an id.
- A session entry that is not an event no longer breaks the page.

### Changed
- `ext-openssl` is no longer required.
- `symfony/http-foundation` is suggested. It is only needed for `UserDataFactory::fromRequest()`.
