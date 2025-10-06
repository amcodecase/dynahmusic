<?php
// Upload Configuration Check
// This file checks and displays current PHP upload settings

require_once __DIR__ . '/../config/database.php';
require_once 'file_handler.php';

$fileHandler = new FileHandler();

// Check PHP settings
$maxFileSize = ini_get('upload_max_filesize');
$maxPostSize = ini_get('post_max_size');
$memoryLimit = ini_get('memory_limit');
$maxExecutionTime = ini_get('max_execution_time');

// Convert to bytes for comparison
function convertToBytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val)-1]);
    $val = (int)$val;
    switch($last) {
        case 'g':
            $val *= 1024;
        case 'm':
            $val *= 1024;
        case 'k':
            $val *= 1024;
    }
    return $val;
}

$maxFileSizeBytes = convertToBytes($maxFileSize);
$maxPostSizeBytes = convertToBytes($maxPostSize);
$recommendedFileSize = 50 * 1024 * 1024; // 50MB
$recommendedPostSize = 60 * 1024 * 1024; // 60MB

// Check directory permissions
$uploadsDir = __DIR__ . '/../../uploads/';
$soundsDir = $uploadsDir . 'sounds/';
$thumbnailsDir = $uploadsDir . 'thumbnails/';

$directories = [
    'uploads' => $uploadsDir,
    'sounds' => $soundsDir,
    'thumbnails' => $thumbnailsDir
];

$dirStatus = [];
foreach ($directories as $name => $path) {
    $dirStatus[$name] = [
        'exists' => is_dir($path),
        'writable' => is_writable($path),
        'path' => $path
    ];
}

// Check if we can create test files
$testUpload = false;
try {
    $testFile = $uploadsDir . 'test_' . time() . '.txt';
    if (file_put_contents($testFile, 'test upload') !== false) {
        $testUpload = true;
        unlink($testFile);
    }
} catch (Exception $e) {
    $testUpload = false;
}

// Output as JSON for AJAX or HTML for direct access
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    header('Content-Type: application/json');
    echo json_encode([
        'php_settings' => [
            'upload_max_filesize' => $maxFileSize,
            'post_max_size' => $maxPostSize,
            'memory_limit' => $memoryLimit,
            'max_execution_time' => $maxExecutionTime
        ],
        'recommendations' => [
            'file_size_ok' => $maxFileSizeBytes >= $recommendedFileSize,
            'post_size_ok' => $maxPostSizeBytes >= $recommendedPostSize
        ],
        'directories' => $dirStatus,
        'test_upload' => $testUpload
    ]);
} else {
    // HTML output for debugging
    echo '<html><head><title>Upload Configuration</title></head><body>';
    echo '<h1>PHP Upload Configuration</h1>';
    
    echo '<h2>Current Settings</h2>';
    echo '<ul>';
    echo '<li>upload_max_filesize: ' . $maxFileSize . '</li>';
    echo '<li>post_max_size: ' . $maxPostSize . '</li>';
    echo '<li>memory_limit: ' . $memoryLimit . '</li>';
    echo '<li>max_execution_time: ' . $maxExecutionTime . 's</li>';
    echo '</ul>';
    
    echo '<h2>Recommendations</h2>';
    echo '<ul>';
    if ($maxFileSizeBytes < $recommendedFileSize) {
        echo '<li style="color: red;">❌ upload_max_filesize should be at least 50M</li>';
    } else {
        echo '<li style="color: green;">✅ upload_max_filesize is sufficient</li>';
    }
    
    if ($maxPostSizeBytes < $recommendedPostSize) {
        echo '<li style="color: red;">❌ post_max_size should be at least 60M</li>';
    } else {
        echo '<li style="color: green;">✅ post_max_size is sufficient</li>';
    }
    echo '</ul>';
    
    echo '<h2>Directory Status</h2>';
    echo '<ul>';
    foreach ($dirStatus as $name => $status) {
        $color = ($status['exists'] && $status['writable']) ? 'green' : 'red';
        $icon = ($status['exists'] && $status['writable']) ? '✅' : '❌';
        echo '<li style="color: ' . $color . ';">' . $icon . ' ' . $name . ': ' . ($status['exists'] ? 'exists' : 'missing') . ', ' . ($status['writable'] ? 'writable' : 'not writable') . '</li>';
    }
    echo '</ul>';
    
    echo '<h2>Test Upload</h2>';
    if ($testUpload) {
        echo '<p style="color: green;">✅ File upload test successful</p>';
    } else {
        echo '<p style="color: red;">❌ File upload test failed</p>';
    }
    
    echo '</body></html>';
}
?>