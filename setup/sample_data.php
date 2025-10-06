<?php
/**
 * Sample Data Insertion Script
 * Populates the database with sample content for testing
 */

require_once __DIR__ . '/../config/database.php';

function insertSampleData() {
    global $pdo;
    
    try {
        echo "Inserting sample data...\n";
        
        // Insert music categories
        $categories = [
            ['Hip Hop', 'hip-hop', 'Zambian Hip Hop and Rap music', 1],
            ['Gospel', 'gospel', 'Christian and Gospel music', 2],
            ['Afro Pop', 'afro-pop', 'Afrobeat and Pop fusion', 3],
            ['Dancehall', 'dancehall', 'Dancehall and Reggae influenced music', 4],
            ['Traditional', 'traditional', 'Traditional Zambian music', 5],
            ['R&B', 'rnb', 'Rhythm and Blues', 6],
            ['Kalindula', 'kalindula', 'Traditional Zambian Kalindula music', 7],
            ['Jazz', 'jazz', 'Jazz and contemporary fusion', 8]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, slug, description, sort_order) VALUES (?, ?, ?, ?)");
        foreach ($categories as $category) {
            $stmt->execute($category);
        }
        echo "✓ Categories inserted\n";
        
        // Insert sample artists
        $artists = [
            ['Chef 187', 'chef-187', 'Known for his clever wordplay and captivating beats, Chef 187 continues to dominate the Zambian music scene.', 'Lusaka', 1, 0, 150000, 500000, 1],
            ['Yo Maps', 'yo-maps', 'The Afro Pop sensation taking Zambian music to new heights.', 'Kasama', 1, 0, 120000, 350000, 2],
            ['Slapdee', 'slapdee', 'Pioneer of Zambian Hip Hop and multiple award winner.', 'Lusaka', 1, 0, 100000, 450000, 3],
            ['Roberto', 'roberto', 'R&B crooner with smooth vocals and international appeal.', 'Ndola', 1, 0, 80000, 200000, 4],
            ['Mampi', 'mampi', 'The Queen Diva of Zambian music with over 15 years in the industry.', 'Lusaka', 1, 0, 75000, 300000, 5],
            ['Pompi', 'pompi', 'Gospel artist spreading positive messages through music.', 'Lusaka', 0, 0, 60000, 180000, null],
            ['T-Sean', 't-sean', 'Versatile artist blending different genres seamlessly.', 'Kitwe', 0, 0, 55000, 160000, null],
            ['Bobby East', 'bobby-east', 'Rising star in the Hip Hop scene.', 'Lusaka', 0, 1, 45000, 120000, null],
            ['Towela', 'towela', 'Female artist making waves in Afro Pop.', 'Lusaka', 0, 1, 40000, 100000, null],
            ['King Illest', 'king-illest', 'Hip Hop artist with powerful lyrics.', 'Lusaka', 0, 1, 35000, 90000, null]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO artists (name, slug, bio, hometown, is_featured, is_emerging, monthly_listeners, total_downloads, chart_position) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($artists as $artist) {
            $stmt->execute($artist);
        }
        echo "✓ Artists inserted\n";
        
        // Insert sample songs
        $songs = [
            ['Bon Appetite', 'bon-appetite', 1, 1, 'Bon Appetite Album', '2025-03-15', 25000, 150000, 1, 1, 1, 1],
            ['Forget', 'forget', 2, 3, 'Finally', '2025-02-20', 22000, 140000, 1, 1, 1, 2],
            ['Akalubalala', 'akalubalala', 8, 1, 'Single', '2025-01-10', 18000, 120000, 1, 0, 1, 3],
            ['Mpendwa', 'mpendwa', 7, 6, 'Purpose', '2025-02-05', 15000, 100000, 0, 1, 1, 4],
            ['Blessing', 'blessing', 6, 2, 'Broken English', '2025-01-25', 14000, 95000, 0, 0, 1, 5],
            ['Kondaine', 'kondaine', 2, 3, 'Single', '2025-04-05', 12000, 80000, 1, 0, 0, null],
            ['Nikokole', 'nikokole', 5, 3, 'Single', '2025-04-02', 11000, 75000, 1, 0, 0, null],
            ['Amarula', 'amarula', 4, 6, 'Single', '2025-03-28', 10000, 70000, 0, 1, 0, null],
            ['Delay', 'delay', 9, 3, 'Single', '2025-03-25', 9000, 65000, 0, 0, 0, null],
            ['Nalema', 'nalema', 10, 1, 'Single', '2025-03-20', 8500, 60000, 0, 0, 0, null]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO songs (title, slug, artist_id, category_id, album, release_date, download_count, play_count, is_trending, is_featured, is_popular, chart_position) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($songs as $song) {
            $stmt->execute($song);
        }
        echo "✓ Songs inserted\n";
        
        // Insert sample news articles
        $news = [
            ['Zambian Music Awards 2025 Nominations Open', 'zambian-music-awards-2025-nominations', 'The nominations for the prestigious Zambian Music Awards 2025 are now open. Artists and fans can submit nominations across 20 different categories including Best Hip Hop, Best Gospel, Best Afro Pop, and many more. This year promises to be the biggest yet with increased prize money and international recognition.', 'ZMA 2025 nominations are now open across 20 categories.', 'awards', 1, 1, '2025-04-03 10:00:00'],
            ['Chef 187 Signs International Record Deal', 'chef-187-international-record-deal', 'In a groundbreaking move for Zambian music, Chef 187 has signed with Universal Music Group African division. This deal will see his music distributed across the continent and internationally, marking a significant milestone for Zambian Hip Hop on the global stage.', 'Chef 187 signs with Universal Music Group Africa.', 'artist_news', 1, 1, '2025-03-28 14:30:00'],
            ['New Music Studio Opens in Kitwe', 'new-studio-kitwe', 'Rhythm Nation, a state-of-the-art recording studio, has opened its doors in Kitwe. The facility features the latest recording equipment and is expected to boost music production in the Copperbelt region. Local artists are already booking sessions.', 'New professional recording studio opens in Kitwe.', 'industry', 0, 1, '2025-03-22 09:15:00']
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO news (title, slug, content, excerpt, category, is_featured, is_published, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($news as $article) {
            $stmt->execute($article);
        }
        echo "✓ News articles inserted\n";
        
        // Insert sample interviews
        $interviews = [
            ['Roberto Talks About His African Tour', 'roberto-african-tour-interview', 4, 'Roberto discusses his experiences performing across the continent, sharing insights about different music cultures and his plans for future collaborations with other African artists.', 'Roberto shares insights from his continental tour.', 'Music Journalist', '2025-03-15', 1, 1, '2025-03-20 11:00:00'],
            ['Mampi Journey in Music', 'mampi-music-journey', 5, 'The Queen Diva reflects on her 15-year career in the music industry, discussing her evolution as an artist, challenges faced, and advice for upcoming female artists in Zambia.', 'Mampi reflects on 15 years in the music industry.', 'Entertainment Weekly', '2025-03-10', 1, 1, '2025-03-18 16:45:00']
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO interviews (title, slug, artist_id, content, excerpt, interviewer, interview_date, is_featured, is_published, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($interviews as $interview) {
            $stmt->execute($interview);
        }
        echo "✓ Interviews inserted\n";
        
        // Insert sample sponsors
        $sponsors = [
            ['Zambian Breweries', 'https://zambianbreweries.com', 'Premium beer and beverage company', 'sidebar', 1, '2025-01-01', '2025-12-31', 1],
            ['MTN Zambia', 'https://mtn.zm', 'Leading telecommunications provider', 'header', 1, '2025-01-01', '2025-06-30', 2],
            ['Shoprite', 'https://shoprite.co.zm', 'Retail and grocery chain', 'footer', 1, '2025-02-01', '2025-07-31', 3]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO sponsors (name, website_url, description, placement, is_active, start_date, end_date, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($sponsors as $sponsor) {
            $stmt->execute($sponsor);
        }
        echo "✓ Sponsors inserted\n";
        
        // Insert sample events
        $events = [
            ['Lusaka Music Festival', 'lusaka-music-festival', 'The annual music celebration featuring Zambia top artists across all genres.', 'Heroes Stadium', '2025-04-15 18:00:00', 1, 1],
            ['Gospel Night 2025', 'gospel-night-2025', 'A spiritual evening featuring gospel artists.', 'Mulungushi Conference Center', '2025-04-22 19:00:00', 1, 1],
            ['Chef 187 Album Launch', 'chef-187-album-launch', 'Official launch of Chef 187 highly anticipated Bon Appetite album.', 'Levy Mwanawasa Stadium', '2025-05-05 20:00:00', 1, 1]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO events (title, slug, description, venue, event_date, is_featured, is_published) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($events as $event) {
            $stmt->execute($event);
        }
        echo "✓ Events inserted\n";
        
        // Insert sample playlists
        $playlists = [
            ['Top Zambian Hits 2025', 'top-zambian-hits-2025', 'The biggest hits from Zambian artists this year', 1, 1, 10],
            ['Gospel Favorites', 'gospel-favorites', 'Uplifting gospel music collection', 1, 1, 8],
            ['Hip Hop Essentials', 'hip-hop-essentials', 'Must-have Zambian Hip Hop tracks', 0, 1, 12]
        ];
        
        $stmt = $pdo->prepare("INSERT IGNORE INTO playlists (name, slug, description, is_featured, created_by, total_songs) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($playlists as $playlist) {
            $stmt->execute($playlist);
        }
        echo "✓ Playlists inserted\n";
        
        echo "\n🎉 Sample data insertion completed successfully!\n";
        echo "You can now visit the website to see the content.\n";
        
        return true;
        
    } catch (PDOException $e) {
        echo "❌ Error inserting sample data: " . $e->getMessage() . "\n";
        return false;
    }
}

// Check if data already exists
function checkDataExists() {
    global $pdo;
    
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM songs");
        $result = $stmt->fetch();
        return $result['count'] > 0;
    } catch (PDOException $e) {
        return false;
    }
}

// Run if accessed directly
if (basename($_SERVER['PHP_SELF']) === 'sample_data.php') {
    if (php_sapi_name() === 'cli') {
        // Command line execution
        if (!checkDataExists()) {
            insertSampleData();
        } else {
            echo "Sample data already exists.\n";
        }
    } else {
        // Web browser execution
        echo "<h1>🎵 Dynah Music - Sample Data Insertion</h1>";
        echo "<style>body{font-family:Arial,sans-serif;max-width:800px;margin:50px auto;padding:20px;background:#f5f5f5;} .card{background:white;padding:20px;border-radius:8px;margin:20px 0;box-shadow:0 2px 4px rgba(0,0,0,0.1);} .success{border-left:4px solid #4CAF50;} .info{border-left:4px solid #2196F3;} .btn{display:inline-block;padding:10px 20px;background:#2196F3;color:white;text-decoration:none;border-radius:4px;margin:5px;} .btn:hover{background:#1976D2;}</style>";
        
        if (!checkDataExists()) {
            echo "<div class='card info'><p>Inserting sample data...</p></div>";
            echo "<div class='card'><pre>";
            if (insertSampleData()) {
                echo "</pre></div>";
                echo "<div class='card success'>";
                echo "<h2>✅ Sample Data Inserted Successfully!</h2>";
                echo "<p>Your database now contains:</p>";
                echo "<ul>";
                echo "<li>10 Artists (Chef 187, Yo Maps, Slapdee, etc.)</li>";
                echo "<li>10 Songs with trending/featured flags</li>";
                echo "<li>8 Music Categories</li>";
                echo "<li>3 News Articles</li>";
                echo "<li>2 Interviews</li>";
                echo "<li>3 Sponsors</li>";
                echo "<li>3 Events</li>";
                echo "<li>3 Playlists</li>";
                echo "</ul>";
                echo "<p><a href='../index.php' class='btn'>🎵 View Website</a> <a href='../admin/login.php' class='btn'>👤 Admin Login</a></p>";
                echo "</div>";
            } else {
                echo "</pre></div>";
                echo "<div class='card' style='border-left:4px solid #f44336;'>";
                echo "<h2>❌ Sample Data Insertion Failed</h2>";
                echo "<p>Please check the error messages above.</p>";
                echo "</div>";
            }
        } else {
            echo "<div class='card info'>";
            echo "<h2>ℹ️ Sample Data Already Exists</h2>";
            echo "<p>Your database already contains sample data.</p>";
            echo "<p><a href='../index.php' class='btn'>🎵 View Website</a> <a href='check.php' class='btn'>🔍 Check Status</a></p>";
            echo "</div>";
        }
    }
}
?>
