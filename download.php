<?php
// Download handler for songs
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

// Check if audio file exists
$audio_file = $song['audio_file'];
if (!$audio_file || !file_exists('uploads/songs/' . $audio_file)) {
    http_response_code(404);
    die('Audio file not found');
}

// Record the download
recordDownload($song_id);

// Set headers for file download
$file_path = 'uploads/songs/' . $audio_file;
$file_name = $song['artist_name'] . ' - ' . $song['title'] . '.mp3';

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $file_name . '"');
header('Content-Length: ' . filesize($file_path));
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

// Output file
readfile($file_path);
exit;
?>
