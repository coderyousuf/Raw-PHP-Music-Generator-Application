<?php
require_once __DIR__ . '/../vendor/autoload.php';

$lang = $_GET['lang'] ?? 'en_US';
$seed = $_GET['seed'] ?? 'random';
$page = max(1, (int)($_GET['page'] ?? 1));
$index = max(1, (int)($_GET['index'] ?? 1));

$mix = md5($seed . ':' . $page . ':' . $index);
$bgR = hexdec(substr($mix,0,2));
$bgG = hexdec(substr($mix,2,2));
$bgB = hexdec(substr($mix,4,2));

$title = $_GET['title'] ?? "Title {$index}";
$artist = $_GET['artist'] ?? "Artist";

$w = 600; $h = 600;
$img = imagecreatetruecolor($w,$h);
$bg = imagecolorallocate($img, $bgR, $bgG, $bgB);
imagefilledrectangle($img,0,0,$w,$h,$bg);

// simple pattern
for ($i=0;$i<20;$i++){
    $alpha = ($i*10) % 127;
    $col = imagecolorallocatealpha($img, ($bgR+$i*7)%255, ($bgG+$i*11)%255, ($bgB+$i*13)%255, $alpha);
    imageline($img, ($i*37)%$w, 0, ($i*53)%$w, $h, $col);
}

// Write Title & Artist
$white = imagecolorallocate($img, 255,255,255);
$fontSize = 5;
imagestring($img, $fontSize, 20, 20, $title, $white);
imagestring($img, $fontSize, 20, 40, $artist, $white);

header('Content-Type: image/png');
imagepng($img);
imagedestroy($img);
exit;
