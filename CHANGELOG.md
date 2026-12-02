# Changelog

## 2.2.6 - 2026-12-02

### Fixed
- Fixed password warnings cluttering the database import output.

## 2.2.5 - 2026-12-02

### Fixed
- Fixed database imports failing on tables left over from the previous database.
- Fixed a failed database import reporting success.

## 2.2.4 - 2026-09-01

### Changed
- Refined which caches get cleared on import.

## 2.2.3 - 2026-08-27

### Fixed
- Count badges no longer override a source's own status filter.

## 2.2.2 - 2026-07-28

### Fixed
- Count badges now show the correct total for each site.

## 2.2.1 - 2025-03-07

### Fixed
- Fixed autologin bug.

## 2.2.0 - 2025-01-15

### Changed
- Use composer-based console scripts.

## 2.1.2 - 2025-01-11

### Fixed
- Don't automatically log in via console.

## 2.1.1 - 2025-01-11

### Added
- Automatically log in if conditions are met.

## 2.1.0 - 2025-01-11

### Changed
- Compatible with both Craft 4 and Craft 5.

## 2.0.2 - 2024-04-16

### Changed
- Adjusted plugin icon.
- Adjusted requirements.

## 2.0.1 - 2024-02-20

### Added
- Added plugin icon.

## 2.0.0 - 2024-02-20

### Changed
- Compatible with Craft 5.

## 1.0.0 - 2023-05-07

### Added
- Added globally available `resourcesUrl` Twig variable.
- Added globally available `assetsUrl` Twig variable.
- Hides the "Dashboard" link from the main navigation.
- Hides the "Utilities" badge from the main navigation.
- Hides the "All Entries" link from the secondary navigation.
- Shows the total number of elements in each section.

Initial release.
