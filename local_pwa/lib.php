<?php
// This file is part of moodle-pwa-plugin
//
// @author    Erik Paperniuk <erikpaperniuk@gmail.com>
// @copyright 2026 Erik Paperniuk
// @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

defined('MOODLE_INTERNAL') || die();

/**
 * Inject PWA manifest <link> and meta tags into every page's <head>.
 *
 * Hooks into Moodle's before_standard_html_head callback so the manifest
 * and related meta tags are present on every page without touching core files.
 * The icon is served dynamically from the site's configured logo/favicon.
 *
 * @author  Erik Paperniuk <erikpaperniuk@gmail.com>
 * @return  string  HTML to inject into <head>
 */
function local_pwa_before_standard_html_head() {
    global $CFG;

    $manifesturl = $CFG->wwwroot . '/local/pwa/manifest.php';
    $iconurl     = $CFG->wwwroot . '/local/pwa/icon.php?size=192';

    $html  = '<link rel="manifest" href="' . $manifesturl . '">' . "\n";
    $html .= '<meta name="theme-color" content="#0f6cbf">' . "\n";
    $html .= '<meta name="mobile-web-app-capable" content="yes">' . "\n";
    $html .= '<meta name="apple-mobile-web-app-capable" content="yes">' . "\n";
    $html .= '<meta name="apple-mobile-web-app-status-bar-style" content="default">' . "\n";
    $html .= '<link rel="apple-touch-icon" href="' . $iconurl . '">' . "\n";

    return $html;
}
