<?php
/**
 * Placeholder image generator
 * This creates simple placeholder images when actual images are not available
 */

$width = isset($_GET['w']) ? intval($_GET['w']) : 200;
$height = isset($_GET['h']) ? intval($_GET['h']) : 200;
$text = isset($_GET['t']) ? sanitize($_GET['t']) : 'Placeholder';
$bg_color = isset($_GET['bg']) ? sanitize($_GET['bg']) : 'cccccc';
$text_color = isset($_GET['color']) ? sanitize($_GET['color']) : '333333';

// Create image
$image = imagecreatetruecolor($width, $height);

// Parse colors
$bg_rgb = hex2rgb($bg_color);
$text_rgb = hex2rgb($text_color);

$bg = imagecolorallocate($image, $bg_rgb[0], $bg_rgb[1], $bg_rgb[2]);
$text = imagecolorallocate($image, $text_rgb[0], $text_rgb[1], $text_rgb[2]);

// Fill background
imagefill($image, 0, 0, $bg);

// Add text
$text_content = isset($_GET['t']) ? $_GET['t'] : $width . 'x' . $height;
$font_size = $width / 10;
if ($font_size > 5) $font_size = 5;

imagestring($image, $font_size, 50, 90, $text_content, $text);

// Output
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);

function hex2rgb($hex) {
    $hex = str_replace('#', '', $hex);
    if (strlen($hex) == 3) {
        $r = hexdec(str_repeat($hex[0], 2));
        $g = hexdec(str_repeat($hex[1], 2));
        $b = hexdec(str_repeat($hex[2], 2));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    return array($r, $g, $b);
}
?>
