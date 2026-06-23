# moodle-pwa-plugin

A lightweight Moodle local plugin that turns any Moodle 4.4+ site into a **Progressive Web App (PWA)** — letting users install it to their desktop or home screen directly from Chrome, Edge, or Safari with a single click.

## Features

- Injects a `<link rel="manifest">` into every Moodle page automatically
- Serves a valid Web App Manifest (`manifest.json`) with your site's name and branding
- Dynamically generates PWA icons from your **existing Moodle logo** (compact logo → logo → favicon → generated fallback) — no manual icon preparation needed
- Icons are resized on-the-fly to 192×192 and 512×512 via PHP GD
- Works without touching any Moodle core files
- No database tables, no configuration UI — install and forget

## Requirements

- Moodle 4.4 or later
- PHP with GD extension (standard on most hosts)
- HTTPS (required by all browsers for PWA install)

## Installation

1. Download the latest release zip
2. In Moodle: **Site administration → Plugins → Install plugins**
3. Upload the zip and follow the on-screen steps
4. Done — the install button (⊕) will appear in Chrome's address bar on your next visit

## How it works

| File | Purpose |
|---|---|
| `lib.php` | Hooks into `before_standard_html_head` to inject manifest + meta tags |
| `manifest.php` | Serves the Web App Manifest JSON, reading site name from Moodle DB |
| `icon.php` | Dynamically resizes the admin-configured logo to 192px / 512px PNG |
| `version.php` | Plugin metadata |

The icon resolution order is: **compact logo → full logo → favicon → generated initials**. If you update your logo in Moodle admin, the PWA icon updates automatically on the next cache refresh.

## Updating the icon

No action needed — the plugin reads whatever logo is set in **Site administration → Appearance → Logos** automatically.

## License

GNU GPL v3 or later — see [LICENSE](LICENSE)

## Author

**Erik Paperniuk** — [github.com/Erp4759](https://github.com/Erp4759)
