<?php
// Preview handler for songs (30-second samples)
session_start();
require_once __DIR__ . '/includes/functions.php';

// Check if song ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(404);
    die('Song not found');
}

$song_id = (int)$_GET['id'];

// Get song details
$song = getSongById($song_id);
if (!$song) {
    http_response_code(404);
    die('Song not found');
}

// Check if preview file exists, fallback to main audio file
$preview_file = $song['preview_file'];
$audio_file = $song['audio_file'];

$file_path = null;
if ($preview_file && file_exists('uploads/previews/' . $preview_file)) {
    $file_path = 'uploads/previews/' . $preview_file;
} elseif ($audio_file && file_exists('uploads/songs/' . $audio_file)) {
    $file_path = 'uploads/songs/' . $audio_file;
} else {
    http_response_code(404);
    die('Audio file not found');
}

// Set headers for audio streaming
header('Content-Type: audio/mpeg');
header('Accept-Ranges: bytes');
header('Cache-Control: public, max-age=3600');

// Handle range requests for better audio streaming
$file_size = filesize($file_path);
$start = 0;
$end = $file_size - 1;

if (isset($_SERVER['HTTP_RANGE'])) {
    $range = $_SERVER['HTTP_RANGE'];
    if (preg_match('/bytes=(\d+)-(\d*)/', $range, $matches)) {
        $start = intval($matches[1]);
        if (!empty($matches[2])) {
            $end = intval($matches[2]);
        }
    }
    
    header('HTTP/1.1 206 Partial Content');
    header("Content-Range: bytes $start-$end/$file_size");
    header('Content-Length: ' . ($end - $start + 1));
} else {
    header('Content-Length: ' . $file_size);
}

// Output file content
$fp = fopen($file_path, 'rb');
fseek($fp, $start);
$buffer = 8192;
$bytes_left = $end - $start + 1;

while ($bytes_left > 0 && !feof($fp)) {
    $bytes_to_read = min($buffer, $bytes_left);
    echo fread($fp, $bytes_to_read);
    $bytes_left -= $bytes_to_read;
    flush();
}

fclose($fp);
exit;
?>
