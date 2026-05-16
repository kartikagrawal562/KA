<?php
session_start();
header('Content-Type: image/png');

$code = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);
$_SESSION['captcha_code'] = $code;

$image = imagecreatetruecolor(120, 45);
$background = imagecolorallocate($image, 255, 230, 230); // Light reddish bg
$text_color = imagecolorallocate($image, 165, 42, 42); // Brownish text

imagefilledrectangle($image, 0, 0, 120, 45, $background);
// Add some noise (lines)
for($i=0; $i<5; $i++) {
    imageline($image, 0, rand(0,45), 120, rand(0,45), $text_color);
}

imagestring($image, 5, 30, 15, $code, $text_color);
imagepng($image);
imagedestroy($image);
?>