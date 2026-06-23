<?php
// This file is part of moodle-pwa-plugin
//
// @author    Erik Paperniuk <erikpaperniuk@gmail.com>
// @copyright 2026 Erik Paperniuk
// @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

/**
 * Serves the Web App Manifest (manifest.webmanifest / manifest.json).
 *
 * Reads site name and icon from Moodle's own admin settings so
 * the manifest always reflects the current branding automatically.
 * No authentication required — Chrome fetches this unauthenticated.
 */

define('NO_MOODLE_COOKIES', true);
require_once('../../config.php');

header('Content-Type: application/manifest+json; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('Access-Control-Allow-Origin: *');

$site = get_site();
$name = format_string($site->fullname);
$base = $CFG->wwwroot;

$manifest = [
    'name'             => $name,
    'short_name'       => format_string($site->shortname ?: $site->fullname),
    'description'      => format_string($site->summary),
    'start_url'        => $base . '/',
    'scope'            => $base . '/',
    'display'          => 'standalone',
    'orientation'      => 'any',
    'background_color' => '#ffffff',
    'theme_color'      => '#0f6cbf',
    'icons'            => [
        [
            'src'     => $base . '/local/pwa/icon.php?size=192',
            'sizes'   => '192x192',
            'type'    => 'image/png',
            'purpose' => 'any maskable',
        ],
        [
            'src'     => $base . '/local/pwa/icon.php?size=512',
            'sizes'   => '512x512',
            'type'    => 'image/png',
            'purpose' => 'any maskable',
        ],
    ],
];

echo json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
