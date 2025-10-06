<?php
// Database functions for Dynah Music - Simplified Schema

require_once __DIR__ . '/../config/database.php';

/**
 * Get trending songs (top 10 by downloads)
 */
function getTrendingSongs($limit = 6) {
    global $pdo;
    
    // Check if PDO connection exists
    if (!$pdo) {
        error_log("Database connection not available in getTrendingSongs");
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM trending_songs 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching trending songs: " . $e->getMessage());
        return [];
    }
}

/**
 * Get emerging artists (newest artists with songs)
 */
function getEmergingArtists($limit = 4) {
    global $pdo;
    
    if (!$pdo) {
        error_log("Database connection not available in getEmergingArtists");
        return [];
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, COUNT(s.id) as song_count 
            FROM artists a 
            LEFT JOIN songs s ON a.id = s.artist_id AND s.is_active = 1
            WHERE a.is_active = 1 
            GROUP BY a.id
            HAVING song_count > 0
            ORDER BY a.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching emerging artists: " . $e->getMessage());
        return [];
    }
}

/**
 * Get popular downloads (using view for weekly downloads)
 */
function getPopularDownloads($limit = 8) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM popular_downloads 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching popular downloads: " . $e->getMessage());
        return [];
    }
}

/**
 * Get featured songs (latest songs)
 */
function getFeaturedSongs($limit = 5) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, a.name as artist_name, a.slug as artist_slug, c.name as category_name 
            FROM songs s 
            JOIN artists a ON s.artist_id = a.id 
            JOIN categories c ON s.category_id = c.id 
            WHERE s.is_active = 1 AND a.is_active = 1 AND c.is_active = 1
            ORDER BY s.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching featured songs: " . $e->getMessage());
        return [];
    }
}

/**
 * Get artist spotlight (artist with most downloads)
 */
function getArtistSpotlight() {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, 
                   s.title as breakthrough_song, 
                   s.slug as song_slug,
                   s.play_count as song_plays,
                   s.download_count as song_downloads
            FROM artists a 
            LEFT JOIN songs s ON a.id = s.artist_id 
            WHERE a.is_active = 1 AND a.total_downloads > 0
            ORDER BY a.total_downloads DESC, s.download_count DESC
            LIMIT 1
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching artist spotlight: " . $e->getMessage());
        return null;
    }
}

/**
 * Get music categories
 */
function getMusicCategories($limit = 8) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT c.*, COUNT(s.id) as song_count 
            FROM categories c 
            LEFT JOIN songs s ON c.id = s.category_id AND s.is_active = 1
            WHERE c.is_active = 1 
            GROUP BY c.id 
            ORDER BY c.sort_order ASC, c.name ASC 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching music categories: " . $e->getMessage());
        return [];
    }
}

/**
 * Get latest music news (placeholder - returns empty for simplified schema)
 */
function getLatestNews($limit = 3) {
    return []; // Removed news functionality for simplified schema
}

/**
 * Get latest interviews (placeholder - returns empty for simplified schema)
 */
function getLatestInterviews($limit = 2) {
    return []; // Removed interviews functionality for simplified schema
}

/**
 * Get current charts (top 10 trending songs)
 */
function getCurrentCharts($limit = 10) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM trending_songs 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching current charts: " . $e->getMessage());
        return [];
    }
}

/**
 * Get sponsors
 */
function getSponsors($placement = 'sidebar', $limit = 3) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM sponsors 
            WHERE is_active = 1 
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching sponsors: " . $e->getMessage());
        return [];
    }
}

/**
 * Record a song download
 */
function recordDownload($song_id, $ip_address = null, $user_agent = null) {
    global $pdo;
    try {
        if (!$ip_address) {
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
        }
        if (!$user_agent) {
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? null;
        }
        
        $stmt = $pdo->prepare("
            INSERT INTO downloads (song_id, ip_address, user_agent) 
            VALUES (:song_id, :ip_address, :user_agent)
        ");
        $stmt->bindParam(':song_id', $song_id, PDO::PARAM_INT);
        $stmt->bindParam(':ip_address', $ip_address, PDO::PARAM_STR);
        $stmt->bindParam(':user_agent', $user_agent, PDO::PARAM_STR);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Error recording download: " . $e->getMessage());
        return false;
    }
}

/**
 * Get song by ID with artist and category info
 */
function getSongById($id) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, a.name as artist_name, a.slug as artist_slug, 
                   c.name as category_name, c.slug as category_slug
            FROM songs s 
            JOIN artists a ON s.artist_id = a.id 
            JOIN categories c ON s.category_id = c.id 
            WHERE s.id = :id AND s.is_active = 1
        ");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching song: " . $e->getMessage());
        return null;
    }
}

/**
 * Get songs by category
 */
function getSongsByCategory($category_id, $limit = 20) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, a.name as artist_name, a.slug as artist_slug, 
                   c.name as category_name, c.slug as category_slug
            FROM songs s 
            JOIN artists a ON s.artist_id = a.id 
            JOIN categories c ON s.category_id = c.id 
            WHERE s.category_id = :category_id AND s.is_active = 1
            ORDER BY s.download_count DESC, s.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching songs by category: " . $e->getMessage());
        return [];
    }
}

/**
 * Get songs by artist
 */
function getSongsByArtist($artist_id, $limit = 20) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("
            SELECT s.*, a.name as artist_name, a.slug as artist_slug, 
                   c.name as category_name, c.slug as category_slug
            FROM songs s 
            JOIN artists a ON s.artist_id = a.id 
            JOIN categories c ON s.category_id = c.id 
            WHERE s.artist_id = :artist_id AND s.is_active = 1
            ORDER BY s.download_count DESC, s.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindParam(':artist_id', $artist_id, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching songs by artist: " . $e->getMessage());
        return [];
    }
}

/**
 * Format number for display (e.g., 1000 -> 1K)
 */
function formatNumber($number) {
    if ($number >= 1000000) {
        return round($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return round($number / 1000, 1) . 'K';
    }
    return number_format($number);
}

/**
 * Format duration from seconds to MM:SS
 */
function formatDuration($seconds) {
    if (!$seconds) return '0:00';
    $minutes = floor($seconds / 60);
    $seconds = $seconds % 60;
    return sprintf('%d:%02d', $minutes, $seconds);
}

/**
 * Get time ago format
 */
function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    if ($time < 31536000) return floor($time/2592000) . ' months ago';
    
    return floor($time/31536000) . ' years ago';
}

/**
 * Truncate text to specified length
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}
?>
