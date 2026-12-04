# Changelog

All notable changes to this project are documented here.

## [1.1.2] - 2026-12-04

### Fixed

- Detects the prefixed Loupe library shipped by Loupe Search 1.7+, so the Loupe-powered media search works again instead of falling back to core search.

### Changed

- Minimum WordPress version is now 7.0.
- Updated dependencies, including Action Scheduler 4.2, Pest 5, Vitest 5 and jsdom 30.
- Updated GitHub Actions (actions/checkout v7).

## [1.1.1] - 2026-12-04

### Changed

- Tested up to WordPress 7.2.

## [1.1.0] - 2026-10-26

- Changed: Styles use WordPress Design System (`--wpds-*`) tokens, so the UI follows WordPress 7.0+ styling automatically. With Virtual Media Folders 2.2.0+ on WordPress 6.8–6.9, the classic admin palette is used.
- Changed: Every token has an inline WP 7 fallback value, so the settings tab still renders correctly with Virtual Media Folders < 2.2.0 on WordPress < 7.
- Changed: The settings stylesheet depends on the `vmfo-tokens` style when Virtual Media Folders registers it.

## 1.0.1

- Fixed: Prevent a fatal error when the "Virtual Media Folders" parent plugin is missing or older than 2.0.0; show an admin notice instead.

## 1.0.0

- Initial release.
- Upgrades the native Media Library search field with typo-tolerant, content-aware search (intercepts `s` in grid and list views).
- Dedicated Loupe-backed media index (title, filename, alt text, caption, description), separate from Loupe Search's post indexes.
- Library-wide: entering a search term searches the whole library, even while a folder is selected.
- Automatic incremental indexing on upload, edit, delete, and folder change.
- Background full rebuild via Action Scheduler, with status and a "Rebuild media index" button in **VMF Settings → Search**.
- REST API: `index-status`, `rebuild`, and `search` under `vmfa-search/v1`.
- Graceful fallback to native WordPress search until the index is built, and when the Loupe Search plugin is inactive.
