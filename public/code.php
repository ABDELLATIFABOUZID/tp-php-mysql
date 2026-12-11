<?php
require __DIR__ . '/_app.php';

$code = $_SESSION['challenge'] ?? '';
session_write_close();
header('Content-Type: image/png');
header('Cache-Control: no-store');
$image = imagecreatetruecolor(240, 80);
$background = imagecolorallocate($image, 233, 238, 245);
$noise = imagecolorallocate($image, 155, 172, 194);
$ink = imagecolorallocate($image, 23, 48, 77);
imagefill($image, 0, 0, $background);
for ($i = 0; $i < 12; $i++) {
    imageline($image, 0, random_int(0, 79), 239, random_int(0, 79), $noise);
}
$font = 5;
foreach (str_split($code) as $i => $letter) {
    $glyph = imagecreatetruecolor(imagefontwidth($font), imagefontheight($font));
    imagefill($glyph, 0, 0, $background);
    imagestring($glyph, $font, 0, 0, $letter, $ink);
    $scaled = imagescale($glyph, 22, 38, IMG_NEAREST_NEIGHBOUR);
    imagecolortransparent($scaled, $background);
    $rotated = imagerotate($scaled, random_int(-16, 16), $background);
    imagecolortransparent($rotated, $background);
    imagecopy($image, $rotated, 14 + $i * 35, random_int(12, 27), 0, 0, imagesx($rotated), imagesy($rotated));
}
imagepng($image);
