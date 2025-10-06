<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Get latest songs (newest releases)
try {
    global $pdo;
    
    // Get pagination
    $page = (int)($_GET['page'] ?? 1);
    $limit = 12;
    $offset = ($page - 1) * $limit;
    
    // Get total count
    $stmt = $pdo->query("
        SELECT COUNT(*) as total 
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        WHERE s.is_active = 1 AND a.is_active = 1
    ");
    $total_songs = $stmt->fetch()['total'];
    $total_pages = ceil($total_songs / $limit);
    
    // Get latest songs
    $stmt = $pdo->prepare("
        SELECT s.*, a.name as artist_name, a.slug as artist_slug, 
               c.name as category_name, c.slug as category_slug
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        JOIN categories c ON s.category_id = c.id 
        WHERE s.is_active = 1 AND a.is_active = 1 AND c.is_active = 1
        ORDER BY s.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->execute([$limit, $offset]);
    $latest_songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Error fetching latest songs: " . $e->getMessage());
    $latest_songs = [];
    $total_pages = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Latest Zambian music releases on Dynah Music">
    <title>Latest Music - Dynah Music</title>
    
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
            <!-- Page Header -->
            <div class="page-header" style="text-align: center; padding: 40px 0;">
                <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--primary-blue);">
                    <i class="fas fa-plus"></i> Latest Music
                </h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem;">
                    Newest releases from Zambian artists
                </p>
            </div>
            
            <!-- Latest Songs Grid -->
            <?php if (!empty($latest_songs)): ?>
                <div class="songs-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 40px;">
                    <?php foreach ($latest_songs as $song): ?>
                        <div class="song-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease; position: relative;">
                            <!-- New Badge -->
                            <div style="position: absolute; top: 10px; right: 10px; background: #ff4757; color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.7rem; font-weight: bold; z-index: 2;">
                                NEW
                            </div>
                            
                            <div class="song-image" style="position: relative; height: 200px; overflow: hidden;">
                                <?php if ($song['cover_image']): ?>
                                    <img src="uploads/covers/<?php echo $song['cover_image']; ?>" 
                                         alt="<?php echo htmlspecialchars($song['title']); ?>"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-800)); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-music" style="font-size: 3rem; color: white; opacity: 0.7;"></i>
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
                                <p style="margin: 0 0 8px 0; color: var(--text-secondary);">
                                    by <?php echo htmlspecialchars($song['artist_name']); ?>
                                </p>
                                <p style="margin: 0 0 8px 0; font-size: 0.9rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($song['category_name']); ?>
                                </p>
                                <p style="margin: 0 0 15px 0; font-size: 0.8rem; color: var(--success);">
                                    <i class="fas fa-calendar"></i> Released <?php echo date('M j, Y', strtotime($song['created_at'])); ?>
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
                            <a href="?page=<?php echo $page - 1; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php endif; ?>
                        
                        <span style="padding: 10px 20px; background: #f8f9fa; border-radius: 5px;">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                        </span>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                    <i class="fas fa-plus" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-secondary); margin-bottom: 10px;">No latest songs found</h3>
                    <p style="color: var(--text-muted);">Check back later for new releases!</p>
                    <a href="music.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px;">
                        <i class="fas fa-music"></i> Browse All Music
                    </a>
                </div>
            <?php endif; ?>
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
