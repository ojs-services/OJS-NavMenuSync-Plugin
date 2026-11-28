# Changelog

## [1.1.0.0] - 2026-11-28

### Added
- CSRF token validation on all state-changing operations (preview, sync, restore)
- Automatic backup before every synchronization
- Restore from last backup (per journal)
- Content scope selection: "structure only" vs "full" (default)
- Target journal preview with menu/item counts and overwrite warnings
- Mandatory preview step before synchronization
- Confirmation checkbox and double-click protection
- Advanced options section (collapsed by default)
- Operation logging with last operation info display
- English language fallback for missing translations
- Locale cache refresh on plugin file changes
- OJS compatibility declaration (3.3.0.0 – 3.3.0.21)

### Changed
- "Clear existing menus" moved to Advanced section with prominent red warning
- Journal names HTML-escaped in all template outputs
- Preview is now the only primary action; sync triggered from preview confirmation
- Synchronize button replaced with "Copy and Replace" in confirmation area

### Security
- CSRF protection on all POST operations (sync, preview, restore)

## [1.0.0.0] - 2024-12-01

### Added
- Initial release
- Full menu replication (menus, items, hierarchy, assignments, localized settings)
- Multi-locale support for titles, content, and remote URLs
- Preview before sync
- Copy mode selection (active only / all items including unassigned)
- Site administrator restriction
