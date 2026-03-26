<?php
$img = imagecreatefromjpeg('d:/laragon/www/ablers/public/logo/logo0.jpeg');
if (!$img) {
    die("Failed to load image");
}
$width = imagesx($img);
$height = imagesy($img);
$colors = [];
for($x = 0; $x < $width; $x += 5) {
    for($y = 0; $y < $height; $y += 5) {
        $rgb = imagecolorat($img, $x, $y);
        $r = ($rgb >> 16) & 0xFF;
        $g = ($rgb >> 8) & 0xFF;
        $b = $rgb & 0xFF;
        $r = round($r / 16) * 16;
        $g = round($g / 16) * 16;
        $b = round($b / 16) * 16;
        if ($r > 255) $r = 255;
        if ($g > 255) $g = 255;
        if ($b > 255) $b = 255;
        $hex = sprintf("%02X%02X%02X", $r, $g, $b);
        if(!isset($colors[$hex])) $colors[$hex] = 0;
        $colors[$hex]++;
    }
}
arsort($colors);
$top = array_slice($colors, 0, 10, true);
foreach($top as $hex => $count) {
    echo "#$hex - $count pixels\n";
}
?>
