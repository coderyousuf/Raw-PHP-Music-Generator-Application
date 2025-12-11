<?php
$lang = $_GET['lang'] ?? 'en_US';
$seed = $_GET['seed'] ?? 'random';
$page = max(1, (int)($_GET['page'] ?? 1));
$index = max(1, (int)($_GET['index'] ?? 1));

// deterministic seed
$mix = md5($seed . ':' . $page . ':' . $index);
$seedNum = hexdec(substr($mix,0,8)); // safe 32-bit
mt_srand($seedNum);

$sampleRate = 44100;
$duration = 2 + mt_rand(0, 4); // 2..6s
$frames = $sampleRate * $duration;

// Simple melody
$scale = [440.00, 493.88, 523.25, 587.33, 659.25, 698.46, 783.99];
$melodyLen = 8 + mt_rand(0, 8);
$notes = [];
for ($i = 0; $i < $melodyLen; $i++) {
    $notes[] = $scale[mt_rand(0, count($scale)-1)] * pow(2, mt_rand(-1,1));
}

// Build waveform (PCM 16-bit signed)
$data = '';
for ($t = 0; $t < $frames; $t++) {
    $time = $t / $sampleRate;
    $pos = ($time / $duration) * $melodyLen;
    $noteIdx = floor($pos) % $melodyLen;
    $freq = $notes[$noteIdx];
    $amp = 0.2; 
    $sample = (int)(sin(2 * M_PI * $freq * $time) * 32767 * $amp);
    $data .= pack('s', $sample); // signed 16-bit
}

// WAV header
$datasize = strlen($data);
$filesize = 36 + $datasize;
$header = "RIFF" . pack('V', $filesize) . "WAVE";
$header .= "fmt " . pack('V', 16) . pack('v', 1) . pack('v', 1) . pack('V', $sampleRate) . pack('V', $sampleRate*2) . pack('v', 2) . pack('v', 16);
$header .= "data" . pack('V', $datasize);

header('Content-Type: audio/wav');
header('Content-Length: ' . (strlen($header) + $datasize));
echo $header . $data;
exit;
