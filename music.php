<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Get all songs with pagination
$page = (int)($_GET['page'] ?? 1);
$limit = 12;
$offset = ($page - 1) * $limit;

// Get filter parameters
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';

// Build query conditions
$where_conditions = ['s.is_active = 1', 'a.is_active = 1', 'c.is_active = 1'];
$params = [];

if ($category_filter) {
    $where_conditions[] = 'c.slug = ?';
    $params[] = $category_filter;
}

if ($search_query) {
    $where_conditions[] = '(s.title LIKE ? OR a.name LIKE ?)';
    $params[] = '%' . $search_query . '%';
    $params[] = '%' . $search_query . '%';
}

$where_clause = 'WHERE ' . implode(' AND ', $where_conditions);

try {
    global $pdo;
    
    // Get total count for pagination
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        JOIN categories c ON s.category_id = c.id 
        $where_clause
    ";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_songs = $stmt->fetch()['total'];
    $total_pages = ceil($total_songs / $limit);
    
    // Get songs for current page
    $songs_sql = "
        SELECT s.*, a.name as artist_name, a.slug as artist_slug, 
               c.name as category_name, c.slug as category_slug
        FROM songs s 
        JOIN artists a ON s.artist_id = a.id 
        JOIN categories c ON s.category_id = c.id 
        $where_clause
        ORDER BY s.created_at DESC 
        LIMIT ? OFFSET ?
    ";
    $stmt = $pdo->prepare($songs_sql);
    $stmt->execute([...$params, $limit, $offset]);
    $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get categories for filter
    $categories = getMusicCategories(20);
    
} catch (PDOException $e) {
    error_log("Error fetching music: " . $e->getMessage());
    $songs = [];
    $categories = [];
    $total_pages = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Browse all Zambian music tracks and artists on Dynah Music">
    <title>Browse Music - Dynah Music</title>
    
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
                    <i class="fas fa-music"></i> Browse Music
                </h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem;">
                    Discover the best Zambian music tracks
                </p>
            </div>
            
            <!-- Search and Filter Section -->
            <div class="filters-section" style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <form method="GET" class="filters-form" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
                    <!-- Search Input -->
                    <div style="flex: 1; min-width: 250px;">
                        <input type="text" name="search" placeholder="Search songs or artists..." 
                               value="<?php echo htmlspecialchars($search_query); ?>"
                               style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                    </div>
                    
                    <!-- Category Filter -->
                    <div style="min-width: 200px;">
                        <select name="category" style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['slug']; ?>" 
                                        <?php echo $category_filter === $category['slug'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?> (<?php echo $category['song_count']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Search Button -->
                    <button type="submit" style="padding: 12px 24px; background: var(--primary-blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
                        <i class="fas fa-search"></i> Search
                    </button>
                    
                    <!-- Clear Button -->
                    <?php if ($search_query || $category_filter): ?>
                        <a href="music.php" style="padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px; font-size: 16px;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Results Info -->
            <div style="margin-bottom: 20px; color: var(--text-secondary);">
                <p>Showing <?php echo count($songs); ?> of <?php echo number_format($total_songs); ?> songs
                <?php if ($search_query): ?>
                    for "<?php echo htmlspecialchars($search_query); ?>"
                <?php endif; ?>
                <?php if ($category_filter): ?>
                    in <?php echo htmlspecialchars($category_filter); ?>
                <?php endif; ?>
                </p>
            </div>
            
            <!-- Songs Grid -->
            <?php if (!empty($songs)): ?>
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
                                <p style="margin: 0 0 15px 0; font-size: 0.9rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($song['category_name']); ?>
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
                            <a href="?page=<?php echo $page - 1; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?><?php echo $category_filter ? '&category=' . urlencode($category_filter) : ''; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php endif; ?>
                        
                        <span style="padding: 10px 20px; background: #f8f9fa; border-radius: 5px;">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                        </span>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?><?php echo $category_filter ? '&category=' . urlencode($category_filter) : ''; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                    <i class="fas fa-music" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-secondary); margin-bottom: 10px;">No songs found</h3>
                    <p style="color: var(--text-muted);">Try adjusting your search or filter criteria</p>
                    <a href="music.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px;">
                        <i class="fas fa-refresh"></i> View All Music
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
        // Hover effects for song cards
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
