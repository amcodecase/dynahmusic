<?php
/**
 * Simple File Upload Utility
 * Upload audio files and thumbnails for songs
 */

$upload_message = '';
$upload_success = false;

// Handle file uploads
if ($_POST && isset($_FILES)) {
    $upload_dir_sounds = __DIR__ . '/../uploads/sounds/';
    $upload_dir_thumbnails = __DIR__ . '/../uploads/thumbnails/';
    
    // Create directories if they don't exist
    if (!is_dir($upload_dir_sounds)) {
        mkdir($upload_dir_sounds, 0755, true);
    }
    if (!is_dir($upload_dir_thumbnails)) {
        mkdir($upload_dir_thumbnails, 0755, true);
    }
    
    // Upload audio file
    if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
        $audio_file = $_FILES['audio_file'];
        $audio_filename = 'yo-maps-kondwa-ft-daxon.mp3';
        $audio_path = $upload_dir_sounds . $audio_filename;
        
        // Check file type
        $allowed_audio = ['audio/mpeg', 'audio/mp3', 'audio/wav'];
        if (in_array($audio_file['type'], $allowed_audio)) {
            if (move_uploaded_file($audio_file['tmp_name'], $audio_path)) {
                $upload_message .= "✅ Audio file uploaded successfully!<br>";
                $upload_success = true;
            } else {
                $upload_message .= "❌ Failed to upload audio file.<br>";
            }
        } else {
            $upload_message .= "❌ Invalid audio file type. Please upload MP3 or WAV.<br>";
        }
    }
    
    // Upload thumbnail
    if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] === UPLOAD_ERR_OK) {
        $thumbnail_file = $_FILES['thumbnail_file'];
        $thumbnail_filename = 'yo-maps-kondwa-ft-daxon.jpg';
        $thumbnail_path = $upload_dir_thumbnails . $thumbnail_filename;
        
        // Check file type
        $allowed_images = ['image/jpeg', 'image/jpg', 'image/png'];
        if (in_array($thumbnail_file['type'], $allowed_images)) {
            if (move_uploaded_file($thumbnail_file['tmp_name'], $thumbnail_path)) {
                $upload_message .= "✅ Thumbnail uploaded successfully!<br>";
                $upload_success = true;
            } else {
                $upload_message .= "❌ Failed to upload thumbnail.<br>";
            }
        } else {
            $upload_message .= "❌ Invalid image file type. Please upload JPG or PNG.<br>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Files - Dynah Music</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .success { border-left: 4px solid #4CAF50; }
        .error { border-left: 4px solid #f44336; }
        .info { border-left: 4px solid #2196F3; }
        .form-group {
            margin: 15px 0;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 2px dashed #ddd;
            border-radius: 4px;
            background: #fafafa;
        }
        .btn {
            background: #2196F3;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover { background: #1976D2; }
        .file-info {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
            font-family: monospace;
            font-size: 14px;
        }
        .nav-links {
            text-align: center;
            margin: 20px 0;
        }
        .nav-links a {
            display: inline-block;
            padding: 10px 20px;
            background: #2196F3;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px;
        }
        .nav-links a:hover { background: #1976D2; }
    </style>
</head>
<body>
    <h1>🎵 Upload Files for: Yo Maps - Kondwa ft Daxon MaAfrica</h1>
    
    <?php if ($upload_message): ?>
    <div class="card <?php echo $upload_success ? 'success' : 'error'; ?>">
        <h2>Upload Result</h2>
        <p><?php echo $upload_message; ?></p>
        <?php if ($upload_success): ?>
        <p><strong>Files uploaded to:</strong></p>
        <ul>
            <li>Audio: <code>uploads/sounds/yo-maps-kondwa-ft-daxon.mp3</code></li>
            <li>Thumbnail: <code>uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg</code></li>
        </ul>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <div class="card info">
        <h2>📁 File Upload</h2>
        <p>Upload the audio file and cover image for the test song.</p>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="audio_file">🎵 Audio File (MP3/WAV):</label>
                <input type="file" id="audio_file" name="audio_file" accept=".mp3,.wav,audio/*">
                <div class="file-info">
                    Expected filename: yo-maps-kondwa-ft-daxon.mp3<br>
                    Recommended: MP3, 320kbps, under 15MB
                </div>
            </div>
            
            <div class="form-group">
                <label for="thumbnail_file">🖼️ Cover Image (JPG/PNG):</label>
                <input type="file" id="thumbnail_file" name="thumbnail_file" accept=".jpg,.jpeg,.png,image/*">
                <div class="file-info">
                    Expected filename: yo-maps-kondwa-ft-daxon.jpg<br>
                    Recommended: 400x400px, under 2MB
                </div>
            </div>
            
            <button type="submit" class="btn">📤 Upload Files</button>
        </form>
    </div>
    
    <div class="card info">
        <h2>📋 Current File Status</h2>
        <?php
        $audio_file = __DIR__ . '/../uploads/sounds/yo-maps-kondwa-ft-daxon.mp3';
        $thumbnail_file = __DIR__ . '/../uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg';
        ?>
        <p><strong>Audio File:</strong> 
            <?php if (file_exists($audio_file)): ?>
                ✅ Exists (<?php echo formatBytes(filesize($audio_file)); ?>)
            <?php else: ?>
                ❌ Not found
            <?php endif; ?>
        </p>
        <p><strong>Thumbnail:</strong> 
            <?php if (file_exists($thumbnail_file)): ?>
                ✅ Exists (<?php echo formatBytes(filesize($thumbnail_file)); ?>)
            <?php else: ?>
                ❌ Not found
            <?php endif; ?>
        </p>
    </div>
    
    <div class="nav-links">
        <a href="add_test_song.php">📊 Add Song to Database</a>
        <a href="check.php">🔍 Check System Status</a>
        <a href="../index.php">🎵 View Website</a>
    </div>
    
    <div class="card info">
        <h2>💡 Instructions</h2>
        <ol>
            <li><strong>Prepare your files:</strong>
                <ul>
                    <li>Audio file: Yo Maps - Kondwa ft Daxon MaAfrica (MP3 format)</li>
                    <li>Cover image: Album artwork or song thumbnail (JPG/PNG, square format)</li>
                </ul>
            </li>
            <li><strong>Upload files</strong> using the form above</li>
            <li><strong>Add to database</strong> by clicking "Add Song to Database"</li>
            <li><strong>View website</strong> to see your song in the trending section</li>
        </ol>
    </div>
</body>
</html>

<?php
function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    return round($size, $precision) . ' ' . $units[$i];
}
?>
