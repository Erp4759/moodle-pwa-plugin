<?php
// This file is part of moodle-pwa-plugin
//
// @author    Erik Paperniuk <erikpaperniuk@gmail.com>
// @copyright 2026 Erik Paperniuk
// @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later

/**
 * Dynamically serves the site logo resized to the requested square size.
 *
 * Resolution order (first found wins):
 *   1. Compact logo  (core_admin | logocompact)
 *   2. Full logo     (core_admin | logo)
 *   3. Favicon       (core_admin | favicon)
 *   4. Generated fallback — coloured circle with site initials
 *
 * Usage:
 *   /local/pwa/icon.php?size=192
 *   /local/pwa/icon.php?size=512
 */

define('NO_MOODLE_COOKIES', true);
require_once('../../config.php');

$size = required_param('size', PARAM_INT);
$size = in_array($size, [192, 512]) ? $size : 192;

$fs         = get_file_storage();
$syscontext = context_system::instance();

$sources = [
    ['component' => 'core_admin', 'filearea' => 'logocompact'],
    ['component' => 'core_admin', 'filearea' => 'logo'],
    ['component' => 'core_admin', 'filearea' => 'favicon'],
];

$file = null;
foreach ($sources as $src) {
    $files = $fs->get_area_files(
        $syscontext->id, $src['component'], $src['filearea'],
        false, 'timemodified DESC', false
    );
    if ($files) {
        $file = reset($files);
        break;
    }
}

// --- Resize and serve the logo if found ---
if ($file) {
    $imagedata = $file->get_content();
    $src_img   = @imagecreatefromstring($imagedata);

    if ($src_img) {
        $sw = imagesx($src_img);
        $sh = imagesy($src_img);

        $dst = imagecreatetruecolor($size, $size);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
        imagefill($dst, 0, 0, $transparent);
        imagealphablending($dst, true);

        // Scale keeping aspect ratio, centred on the canvas.
        $ratio = min($size / $sw, $size / $sh);
        $nw    = (int)($sw * $ratio);
        $nh    = (int)($sh * $ratio);
        $ox    = (int)(($size - $nw) / 2);
        $oy    = (int)(($size - $nh) / 2);

        imagecopyresampled($dst, $src_img, $ox, $oy, 0, 0, $nw, $nh, $sw, $sh);
        imagedestroy($src_img);

        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=86400');
        imagepng($dst);
        imagedestroy($dst);
        exit;
    }
}

// --- Fallback: coloured circle with site initials ---
$dst = imagecreatetruecolor($size, $size);
$bg  = imagecolorallocate($dst, 15, 108, 191);  // #0f6cbf
$fg  = imagecolorallocate($dst, 255, 255, 255);

imagefilledellipse($dst, $size / 2, $size / 2, (int)($size * 0.85), (int)($size * 0.85), $fg);

$site     = get_site();
$words    = preg_split('/\s+/', trim($site->shortname ?: $site->fullname));
$initials = strtoupper(implode('', array_map(fn($w) => $w[0], array_slice($words, 0, 2))));

$font_size = (int)($size * 0.28);
$font_file = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';

if (function_exists('imagettftext') && file_exists($font_file)) {
    $bbox = imagettfbbox($font_size, 0, $font_file, $initials);
    $tw   = abs($bbox[4] - $bbox[0]);
    $th   = abs($bbox[5] - $bbox[1]);
    imagettftext($dst, $font_size, 0, (int)(($size - $tw) / 2), (int)(($size + $th) / 2), $bg, $font_file, $initials);
} else {
    $gd_font = 5;
    $tw      = imagefontwidth($gd_font) * strlen($initials);
    $th      = imagefontheight($gd_font);
    imagestring($dst, $gd_font, (int)(($size - $tw) / 2), (int)(($size - $th) / 2), $initials, $bg);
}

header('Content-Type: image/png');
header('Cache-Control: public, max-age=86400');
imagepng($dst);
imagedestroy($dst);
