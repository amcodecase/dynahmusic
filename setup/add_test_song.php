<?php
/**
 * Add Test Song: Yo Maps - Kondwa ft Daxon MaAfrica
 * This script adds the test song to the database
 */

require_once __DIR__ . '/../config/database.php';

function addTestSong() {
    global $pdo;
    
    try {
        echo "Adding test song: Yo Maps - Kondwa ft Daxon MaAfrica...\n";
        
        // First, check if Yo Maps artist exists, if not create
        $stmt = $pdo->prepare("SELECT id FROM artists WHERE slug = 'yo-maps'");
        $stmt->execute();
        $artist = $stmt->fetch();
        
        if (!$artist) {
            // Create Yo Maps artist
            $stmt = $pdo->prepare("
                INSERT INTO artists (name, slug, bio, hometown, is_featured, is_emerging, monthly_listeners, total_downloads) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                'Yo Maps',
                'yo-maps',
                'The Afro Pop sensation taking Zambian music to new heights with his melodic vocals and catchy beats.',
                'Kasama',
                1, // is_featured
                0, // is_emerging
                120000, // monthly_listeners
                350000  // total_downloads
            ]);
            $artist_id = $pdo->lastInsertId();
            echo "✓ Created Yo Maps artist (ID: {$artist_id})\n";
        } else {
            $artist_id = $artist['id'];
            echo "✓ Found existing Yo Maps artist (ID: {$artist_id})\n";
        }
        
        // Check if Afro Pop category exists
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = 'afro-pop'");
        $stmt->execute();
        $category = $stmt->fetch();
        
        if (!$category) {
            // Create Afro Pop category
            $stmt = $pdo->prepare("
                INSERT INTO categories (name, slug, description, sort_order) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                'Afro Pop',
                'afro-pop',
                'Afrobeat and Pop fusion music',
                3
            ]);
            $category_id = $pdo->lastInsertId();
            echo "✓ Created Afro Pop category (ID: {$category_id})\n";
        } else {
            $category_id = $category['id'];
            echo "✓ Found existing Afro Pop category (ID: {$category_id})\n";
        }
        
        // Check if song already exists
        $stmt = $pdo->prepare("SELECT id FROM songs WHERE slug = 'kondwa-ft-daxon'");
        $stmt->execute();
        $existing_song = $stmt->fetch();
        
        if ($existing_song) {
            echo "⚠️ Song already exists (ID: {$existing_song['id']})\n";
            return $existing_song['id'];
        }
        
        // Add the test song
        $stmt = $pdo->prepare("
            INSERT INTO songs (
                title, slug, artist_id, category_id, album, release_date, 
                file_path, cover_image, download_count, play_count, 
                is_trending, is_featured, is_popular, duration, file_size
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $song_data = [
            'Kondwa ft Daxon MaAfrica',           // title
            'kondwa-ft-daxon',                    // slug
            $artist_id,                           // artist_id
            $category_id,                         // category_id
            'Single',                             // album
            '2025-04-10',                         // release_date
            'uploads/sounds/yo-maps-kondwa-ft-daxon.mp3',  // file_path
            'uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg', // cover_image
            2500,                                 // download_count
            15000,                                // play_count
            1,                                    // is_trending
            1,                                    // is_featured
            1,                                    // is_popular
            '03:45',                              // duration
            '8.5MB'                               // file_size
        ];
        
        $stmt->execute($song_data);
        $song_id = $pdo->lastInsertId();
        
        echo "✅ Successfully added test song!\n";
        echo "   Song ID: {$song_id}\n";
        echo "   Title: Yo Maps - Kondwa ft Daxon MaAfrica\n";
        echo "   File Path: uploads/sounds/yo-maps-kondwa-ft-daxon.mp3\n";
        echo "   Cover Image: uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg\n";
        echo "   Status: Trending, Featured, Popular\n\n";
        
        // Update artist's total downloads
        $stmt = $pdo->prepare("UPDATE artists SET total_downloads = total_downloads + 2500 WHERE id = ?");
        $stmt->execute([$artist_id]);
        
        echo "📁 File Structure Created:\n";
        echo "   📂 dynah/uploads/sounds/\n";
        echo "   📂 dynah/uploads/thumbnails/\n\n";
        
        echo "📝 Next Steps:\n";
        echo "   1. Place your MP3 file at: uploads/sounds/yo-maps-kondwa-ft-daxon.mp3\n";
        echo "   2. Place cover image at: uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg\n";
        echo "   3. Visit your website to see the song in trending/featured sections\n";
        
        return $song_id;
        
    } catch (PDOException $e) {
        echo "❌ Error adding test song: " . $e->getMessage() . "\n";
        return false;
    }
}

// Create placeholder files for the song
function createPlaceholderFiles() {
    $sound_file = __DIR__ . '/../uploads/sounds/yo-maps-kondwa-ft-daxon.mp3';
    $thumbnail_file = __DIR__ . '/../uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg';
    
    // Create placeholder MP3 file info
    if (!file_exists($sound_file)) {
        file_put_contents($sound_file . '.placeholder', 
            "PLACEHOLDER: Place the actual MP3 file here\n" .
            "Expected filename: yo-maps-kondwa-ft-daxon.mp3\n" .
            "Song: Yo Maps - Kondwa ft Daxon MaAfrica\n" .
            "Format: MP3, 320kbps recommended\n"
        );
        echo "📄 Created placeholder file: {$sound_file}.placeholder\n";
    }
    
    // Create placeholder thumbnail file info
    if (!file_exists($thumbnail_file)) {
        file_put_contents($thumbnail_file . '.placeholder', 
            "PLACEHOLDER: Place the actual cover image here\n" .
            "Expected filename: yo-maps-kondwa-ft-daxon.jpg\n" .
            "Song: Yo Maps - Kondwa ft Daxon MaAfrica\n" .
            "Format: JPG, 400x400px recommended\n"
        );
        echo "🖼️ Created placeholder file: {$thumbnail_file}.placeholder\n";
    }
}

// Run if accessed directly
if (basename($_SERVER['PHP_SELF']) === 'add_test_song.php') {
    if (php_sapi_name() === 'cli') {
        // Command line execution
        $song_id = addTestSong();
        if ($song_id) {
            createPlaceholderFiles();
        }
    } else {
        // Web browser execution
        echo "<h1>🎵 Add Test Song: Yo Maps - Kondwa ft Daxon MaAfrica</h1>";
        echo "<style>body{font-family:Arial,sans-serif;max-width:800px;margin:50px auto;padding:20px;background:#f5f5f5;} .card{background:white;padding:20px;border-radius:8px;margin:20px 0;box-shadow:0 2px 4px rgba(0,0,0,0.1);} .success{border-left:4px solid #4CAF50;} .info{border-left:4px solid #2196F3;} .btn{display:inline-block;padding:10px 20px;background:#2196F3;color:white;text-decoration:none;border-radius:4px;margin:5px;} .btn:hover{background:#1976D2;} pre{background:#f0f0f0;padding:10px;border-radius:4px;}</style>";
        
        echo "<div class='card info'><p>Adding test song to database...</p></div>";
        echo "<div class='card'><pre>";
        
        $song_id = addTestSong();
        
        echo "</pre></div>";
        
        if ($song_id) {
            createPlaceholderFiles();
            
            echo "<div class='card success'>";
            echo "<h2>✅ Test Song Added Successfully!</h2>";
            echo "<p><strong>Song:</strong> Yo Maps - Kondwa ft Daxon MaAfrica</p>";
            echo "<p><strong>Database ID:</strong> {$song_id}</p>";
            echo "<p><strong>Status:</strong> Trending, Featured, Popular</p>";
            
            echo "<h3>📁 File Locations:</h3>";
            echo "<ul>";
            echo "<li><strong>Audio File:</strong> <code>uploads/sounds/yo-maps-kondwa-ft-daxon.mp3</code></li>";
            echo "<li><strong>Cover Image:</strong> <code>uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg</code></li>";
            echo "</ul>";
            
            echo "<h3>📝 Next Steps:</h3>";
            echo "<ol>";
            echo "<li>Upload your MP3 file to <code>uploads/sounds/yo-maps-kondwa-ft-daxon.mp3</code></li>";
            echo "<li>Upload cover image to <code>uploads/thumbnails/yo-maps-kondwa-ft-daxon.jpg</code></li>";
            echo "<li>Visit your website to see the song appear in trending sections</li>";
            echo "</ol>";
            
            echo "<p><a href='../index.php' class='btn'>🎵 View Website</a> <a href='check.php' class='btn'>🔍 Check Status</a></p>";
            echo "</div>";
        } else {
            echo "<div class='card' style='border-left:4px solid #f44336;'>";
            echo "<h2>❌ Failed to Add Test Song</h2>";
            echo "<p>Please check the error messages above.</p>";
            echo "</div>";
        }
    }
}
?>
