<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Get category slug from URL
$category_slug = $_GET['slug'] ?? '';

if (!$category_slug) {
    header('Location: music.php');
    exit;
}

// Get category info and songs
try {
    global $pdo;
    
    // Get category details
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ? AND is_active = 1");
    $stmt->execute([$category_slug]);
    $category = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$category) {
        header('Location: music.php');
        exit;
    }
    
    // Get pagination
    $page = (int)($_GET['page'] ?? 1);
    $limit = 12;
    $offset = ($page - 1) * $limit;
    
    // Get total songs count
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total 
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        WHERE s.category_id = ? AND s.is_active = 1 AND a.is_active = 1
    ");
    $stmt->execute([$category['id']]);
    $total_songs = $stmt->fetch()['total'];
    $total_pages = ceil($total_songs / $limit);
    
    // Get songs for this category
    $stmt = $pdo->prepare("
        SELECT s.*, a.name as artist_name, a.slug as artist_slug
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        WHERE s.category_id = ? AND s.is_active = 1 AND a.is_active = 1
        ORDER BY s.download_count DESC, s.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$category['id'], $limit, $offset]);
    $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get category stats
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_songs,
            SUM(s.download_count) as total_downloads,
            SUM(s.play_count) as total_plays
        FROM songs s 
        WHERE s.category_id = ? AND s.is_active = 1
    ");
    $stmt->execute([$category['id']]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Error fetching category: " . $e->getMessage());
    header('Location: music.php');
    exit;
}

// Get category icon based on name
function getCategoryIcon($categoryName) {
    $icons = [
        'Hip Hop' => '🎤',
        'Gospel' => '🙏',
        'Afro Pop' => '🌍',
        'Traditional' => '🥁',
        'R&B' => '💫',
        'Reggae' => '🌴',
        'Jazz' => '🎷',
        'Electronic' => '🎧'
    ];
    return $icons[$categoryName] ?? '🎶';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($category['name']); ?> music on Dynah Music - <?php echo htmlspecialchars($category['description']); ?>">
    <title><?php echo htmlspecialchars($category['name']); ?> Music - Dynah Music</title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/root.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/index.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Include Navbar -->
    <?php include 'common/navbar.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <!-- Category Header -->
            <div class="category-header" style="text-align: center; padding: 40px 0; background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-800)); color: white; border-radius: 20px; margin-bottom: 40px;">
                <div style="font-size: 4rem; margin-bottom: 20px;">
                    <?php echo getCategoryIcon($category['name']); ?>
                </div>
                <h1 style="font-size: 2.5rem; margin-bottom: 10px;">
                    <?php echo htmlspecialchars($category['name']); ?> Music
                </h1>
                <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
                    <?php echo htmlspecialchars($category['description']); ?>
                </p>
                
                <!-- Category Stats -->
                <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
                    <div style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 5px;">
                            <?php echo number_format($stats['total_songs']); ?>
                        </div>
                        <div style="opacity: 0.8; font-size: 0.9rem;">Songs</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 5px;">
                            <?php echo number_format($stats['total_downloads']); ?>
                        </div>
                        <div style="opacity: 0.8; font-size: 0.9rem;">Downloads</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 2rem; font-weight: bold; margin-bottom: 5px;">
                            <?php echo number_format($stats['total_plays']); ?>
                        </div>
                        <div style="opacity: 0.8; font-size: 0.9rem;">Plays</div>
                    </div>
                </div>
            </div>
            
            <!-- Breadcrumb -->
            <nav style="margin-bottom: 30px;">
                <div style="display: flex; align-items: center; gap: 10px; color: var(--text-secondary); font-size: 0.9rem;">
                    <a href="index.php" style="color: var(--primary-blue); text-decoration: none;">Home</a>
                    <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                    <a href="music.php" style="color: var(--primary-blue); text-decoration: none;">Music</a>
                    <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                    <span><?php echo htmlspecialchars($category['name']); ?></span>
                </div>
            </nav>
            
            <!-- Songs Grid -->
            <?php if (!empty($songs)): ?>
                <div class="songs-section">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                        <h2 style="color: var(--text-primary); font-size: 1.5rem; margin: 0;">
                            All <?php echo htmlspecialchars($category['name']); ?> Songs
                        </h2>
                        <div style="color: var(--text-secondary);">
                            Showing <?php echo count($songs); ?> of <?php echo number_format($total_songs); ?> songs
                        </div>
                    </div>
                    
                    <div class="songs-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px;">
                        <?php foreach ($songs as $song): ?>
                            <div class="song-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                                <div class="song-image" style="position: relative; height: 200px; overflow: hidden;">
                                    <?php if ($song['cover_image']): ?>
                                        <img src="uploads/covers/<?php echo $song['cover_image']; ?>" 
                                             alt="<?php echo htmlspecialchars($song['title']); ?>"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-800)); display: flex; align-items: center; justify-content: center;">
                                            <div style="text-align: center; color: white;">
                                                <div style="font-size: 2rem; margin-bottom: 10px;">
                                                    <?php echo getCategoryIcon($category['name']); ?>
                                                </div>
                                                <i class="fas fa-music" style="font-size: 2rem; opacity: 0.7;"></i>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="play-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;">
                                        <button class="play-btn" data-song-id="<?php echo $song['id']; ?>" 
                                                style="background: white; border: none; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 20px; color: var(--primary-blue);">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="song-info" style="padding: 20px;">
                                    <h3 style="margin: 0 0 8px 0; font-size: 1.2rem; color: var(--text-primary);">
                                        <?php echo htmlspecialchars($song['title']); ?>
                                    </h3>
                                    <p style="margin: 0 0 15px 0; color: var(--text-secondary);">
                                        by <?php echo htmlspecialchars($song['artist_name']); ?>
                                    </p>
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                        <span style="font-size: 0.9rem; color: var(--text-secondary);">
                                            <i class="fas fa-play"></i> <?php echo number_format($song['play_count']); ?>
                                        </span>
                                        <span style="font-size: 0.9rem; color: var(--text-secondary);">
                                            <i class="fas fa-download"></i> <?php echo number_format($song['download_count']); ?>
                                        </span>
                                    </div>
                                    <a href="download.php?id=<?php echo $song['id']; ?>" 
                                       style="display: block; text-align: center; padding: 10px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s ease;">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin: 40px 0;">
                            <?php if ($page > 1): ?>
                                <a href="?slug=<?php echo urlencode($category_slug); ?>&page=<?php echo $page - 1; ?>" 
                                   style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                    <i class="fas fa-chevron-left"></i> Previous
                                </a>
                            <?php endif; ?>
                            
                            <span style="padding: 10px 20px; background: #f8f9fa; border-radius: 5px;">
                                Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                            </span>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?slug=<?php echo urlencode($category_slug); ?>&page=<?php echo $page + 1; ?>" 
                                   style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                    Next <i class="fas fa-chevron-right"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                    <div style="font-size: 4rem; margin-bottom: 20px;">
                        <?php echo getCategoryIcon($category['name']); ?>
                    </div>
                    <h3 style="color: var(--text-secondary); margin-bottom: 10px;">No songs found in this category</h3>
                    <p style="color: var(--text-muted); margin-bottom: 20px;">Check back later for new releases!</p>
                    <a href="music.php" style="display: inline-block; padding: 12px 24px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px;">
                        <i class="fas fa-music"></i> Browse All Music
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Back to Categories -->
            <div style="text-align: center; margin-top: 40px;">
                <a href="music.php" style="display: inline-block; padding: 12px 24px; background: #f8f9fa; color: var(--text-primary); text-decoration: none; border-radius: 8px; border: 2px solid #e0e0e0;">
                    <i class="fas fa-arrow-left"></i> Back to All Music
                </a>
            </div>
        </div>
    </main>
    
    <!-- Include Footer -->
    <?php include 'common/footer.php'; ?>
    
    <!-- Audio Player Script -->
    <script src="assets/js/audio-player.js"></script>
    
    <script>
        // Song card hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const songCards = document.querySelectorAll('.song-card');
            
            songCards.forEach(card => {
                const playOverlay = card.querySelector('.play-overlay');
                
                card.addEventListener('mouseenter', function() {
                    if (playOverlay) playOverlay.style.opacity = '1';
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    if (playOverlay) playOverlay.style.opacity = '0';
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
