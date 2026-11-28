# Navigation Menu Synchronizer Plugin for OJS 3.3

A utility plugin for multi-journal Open Journal Systems (OJS) installations. Designed to streamline the initial setup of new journals by replicating the complete navigation menu structure from an already-configured journal to others — preserving items, hierarchy, assignments, and all locale settings in a single operation.

Particularly useful when setting up multiple journals: once the first journal's menus are fully configured, this plugin allows you to quickly propagate the same structure to all other journals without manual recreation.

![Navigation Menu Synchronizer - Preview](screenshot.png)

## Features

- **Full Menu Replication** — Copies menus, menu items, parent-child hierarchy, display order, and all locale-specific settings (title, content, remote URL) across journals.
- **Built-in Type Support** — Handles all OJS built-in menu item types (About, Contact, Editorial Team, Submissions, Archives, Privacy, etc.) alongside custom items.
- **Multi-locale Aware** — Preserves translations in all configured languages (e.g., English, Turkish, French) during synchronization.
- **Mandatory Preview** — Preview the source journal's full menu structure and see target journal status (menu/item counts, affected areas) before any changes are made.
- **Content Scope** — Copy the full menu structure with content (default), or structure only (types and titles without custom page content and remote URLs).
- **Copy Mode Selection** — Choose between copying only active (assigned) menu items or all items including unassigned ones.
- **Clear & Replace** — Option to clear all existing menus in the target journal before synchronization, or selectively replace menus by area.
- **Automatic Backup** — A full backup of the target journal's menus is created before every synchronization. Restore with one click if needed.
- **Operation Logging** — Each synchronization is logged with timestamp, operator, source/target, and result counts.
- **CSRF Protection** — All state-changing operations are protected with CSRF token validation.
- **Site Admin Restricted** — Only site administrators can access synchronization features, preventing unauthorized cross-journal data access.
- **Language Fallback** — English translations are used as fallback for any missing locale strings.

## Requirements

- OJS 3.3.0.0 – 3.3.0.21
- PHP 7.3 or higher
- Site administrator access

## Installation

1. Download the latest release from the [Releases](https://github.com/ojs-services/OJS-NavMenuSync-Plugin/releases) page.

2. Extract to your OJS plugins directory:

   ```
   plugins/generic/navMenuSync/
   ```

3. Navigate to **Settings > Website > Plugins > Generic Plugins** in any journal.

4. Enable **Navigation Menu Synchronizer**.

## Usage

1. Go to the target journal (the journal you want to copy menus **into**).
2. Navigate to **Settings > Website > Plugins > Generic Plugins**.
3. Find **Navigation Menu Synchronizer** and click **Synchronize Menus**.
4. Select the source journal from the dropdown.
5. Choose your options:
   - **Content scope** — full (menus + content) or structure only (types and titles).
   - Expand **Advanced Options** for additional settings:
     - **Clear existing menus** — removes all current menus in the target journal before copying.
     - **Copy mode** — select whether to copy only active menu items or include unassigned items.
     - **Restore** — restore the last backup (if available).
6. Click **Preview Source Menus** to review the menu structure and see the impact on the target journal.
7. Review the preview, check the confirmation checkbox, and click **Copy and Replace**.
8. Refresh the page or go to **Settings > Website > Navigation** to verify.

## Backup & Restore

Before every synchronization, a backup of the target journal's navigation menus is automatically created. The backup includes all menus, items, and assignments.

To restore:
1. Open the plugin settings (Synchronize Menus).
2. Expand **Advanced Options**.
3. Click **Restore Last Backup**.

Backups are stored per journal. Only the most recent backup is kept.

## Localization

The plugin includes translations for:

- English (`en_US`)
- Turkish (`tr_TR`)

Missing translations fall back to English automatically. Additional translations can be added by creating a new locale directory under `locale/`.

## Compatibility

| OJS Version | Plugin Version |
|---|---|
| 3.3.0.0 – 3.3.0.21 | 1.1.0.0 |
| 3.3.x | 1.0.0.0 |

## License

This plugin is licensed under the GNU General Public License v3.0. See [LICENSE](LICENSE) for details.

## Credits

Developed by [OJS Services](https://github.com/ojs-services).
