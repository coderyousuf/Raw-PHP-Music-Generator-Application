<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/PRNG.php';

use App\PRNG;
use Faker\Factory;

// --------------------
// Parameters
// --------------------
$lang = $_GET['lang'] ?? 'en_US';
$seed = $_GET['seed'] ?? 'random';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = max(1, min(100, (int)($_GET['per_page'] ?? 20)));
$likesAvg = (float)($_GET['likesAvg'] ?? 1.0);

// --------------------
// Load locale
// --------------------
$localeFile = __DIR__ . "/../locales/{$lang}.php";
$locale = file_exists($localeFile) ? include $localeFile : include __DIR__ . '/../locales/en_US.php';

// --------------------
// Faker
// --------------------
$faker = Factory::create($lang);

// --------------------
// Seed for PRNG
// --------------------
$seedStr = ($seed === 'random') ? bin2hex(random_bytes(8)) : (string)$seed;
$combinedSeed = $seedStr . ":page=" . $page;
$prng = new PRNG($combinedSeed);

// --------------------
// Generate music data
// --------------------
$results = [];
$startIndex = ($page - 1) * $perPage + 1;

for ($i = 0; $i < $perPage; $i++) {
    $index = $startIndex + $i;

    // Title
    $titleWords = [];
    $titleLen = $prng->nextInt(1, 4);
    for ($w = 0; $w < $titleLen; $w++) {
        $titleWords[] = ucfirst($faker->unique()->word());
    }
    $title = implode(' ', $titleWords);

    // Artist
    $isBand = ($prng->nextFloat() < 0.4);
    if ($isBand) {
        $bandParts = [];
        $bandParts[] = ucfirst($faker->unique()->word());
        if ($prng->nextFloat() < 0.6) {
            $bandParts[] = ucfirst($faker->unique()->word());
        }
        $artistTypes = ['Band','Collective','Ensemble'];
        $artist = implode(' ', $bandParts) . ' ' . $artistTypes[$prng->nextInt(0,2)];
    } else {
        $artist = $faker->name();
    }

    // Album / Single
    $isSingle = ($prng->nextFloat() < 0.35);
    $album = $isSingle ? 'Single' : $faker->words($prng->nextInt(1, 3), true);

    // Genre & Likes
    $genre = $faker->word();
    $likes = round($prng->nextFloat() * 100 * $likesAvg);

    // Cover & Audio URLs (deterministic)
    $cover_url = "/iTransition/Task5-myMusic/Raw-php-music-generator/api/cover.php?seed={$seedStr}&page={$page}&index={$index}&title=" . urlencode($title) . "&artist=" . urlencode($artist);
    $audio_url = "/iTransition/Task5-myMusic/Raw-php-music-generator/api/audio.php?seed={$seedStr}&page={$page}&index={$index}";

    // Add result
    $results[] = [
        'index'     => $index,
        'title'     => $title,
        'artist'    => $artist,
        'album'     => $album,
        'genre'     => $genre,
        'likes'     => $likes,
        'cover_url' => $cover_url,
        'audio_url' => $audio_url
    ];
}

// --------------------
// Output JSON
// --------------------
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'results' => $results,
    'page' => $page
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
exit;
