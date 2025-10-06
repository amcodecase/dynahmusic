<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Get all artists with their song counts
try {
    global $pdo;
    
    // Get pagination
    $page = (int)($_GET['page'] ?? 1);
    $limit = 12;
    $offset = ($page - 1) * $limit;
    
    // Get search query
    $search_query = $_GET['search'] ?? '';
    
    // Build query conditions
    $where_conditions = ['a.is_active = 1'];
    $params = [];
    
    if ($search_query) {
        $where_conditions[] = 'a.name LIKE ?';
        $params[] = '%' . $search_query . '%';
    }
    
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
    
    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM artists a $where_clause";
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_artists = $stmt->fetch()['total'];
    $total_pages = ceil($total_artists / $limit);
    
    // Get artists with song counts
    $artists_sql = "
        SELECT a.*, COUNT(s.id) as song_count, SUM(s.download_count) as total_downloads
        FROM artists a 
        LEFT JOIN songs s ON a.id = s.artist_id AND s.is_active = 1
        $where_clause
        GROUP BY a.id
        ORDER BY total_downloads DESC, song_count DESC, a.name ASC
        LIMIT ? OFFSET ?
    ";
    $stmt = $pdo->prepare($artists_sql);
    $stmt->execute([...$params, $limit, $offset]);
    $artists = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Error fetching artists: " . $e->getMessage());
    $artists = [];
    $total_pages = 1;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Discover Zambian music artists on Dynah Music">
    <title>Artists - Dynah Music</title>
    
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
                    <i class="fas fa-microphone"></i> Artists
                </h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem;">
                    Discover talented Zambian music artists
                </p>
            </div>
            
            <!-- Search Section -->
            <div class="search-section" style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <form method="GET" style="display: flex; gap: 15px; align-items: center; justify-content: center; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px; max-width: 500px;">
                        <input type="text" name="search" placeholder="Search artists..." 
                               value="<?php echo htmlspecialchars($search_query); ?>"
                               style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px;">
                    </div>
                    <button type="submit" style="padding: 12px 24px; background: var(--primary-blue); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px;">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <?php if ($search_query): ?>
                        <a href="artists.php" style="padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px; font-size: 16px;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Results Info -->
            <div style="margin-bottom: 20px; color: var(--text-secondary);">
                <p>Showing <?php echo count($artists); ?> of <?php echo number_format($total_artists); ?> artists
                <?php if ($search_query): ?>
                    for "<?php echo htmlspecialchars($search_query); ?>"
                <?php endif; ?>
                </p>
            </div>
            
            <!-- Artists Grid -->
            <?php if (!empty($artists)): ?>
                <div class="artists-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 40px;">
                    <?php foreach ($artists as $artist): ?>
                        <div class="artist-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                            <div class="artist-image" style="height: 200px; overflow: hidden; position: relative;">
                                <?php if ($artist['profile_image']): ?>
                                    <img src="uploads/artists/<?php echo $artist['profile_image']; ?>" 
                                         alt="<?php echo htmlspecialchars($artist['name']); ?>"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-800)); display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user-music" style="font-size: 4rem; color: white; opacity: 0.7;"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Artist Stats Overlay -->
                                <div style="position: absolute; top: 10px; right: 10px; background: rgba(0,0,0,0.7); color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;">
                                    <?php echo $artist['song_count']; ?> songs
                                </div>
                            </div>
                            
                            <div class="artist-info" style="padding: 20px;">
                                <h3 style="margin: 0 0 8px 0; font-size: 1.3rem; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($artist['name']); ?>
                                </h3>
                                
                                <?php if ($artist['hometown']): ?>
                                    <p style="margin: 0 0 8px 0; color: var(--text-secondary); font-size: 0.9rem;">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($artist['hometown']); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if ($artist['bio']): ?>
                                    <p style="margin: 0 0 15px 0; color: var(--text-muted); font-size: 0.9rem; line-height: 1.4;">
                                        <?php echo htmlspecialchars(substr($artist['bio'], 0, 100)); ?>
                                        <?php echo strlen($artist['bio']) > 100 ? '...' : ''; ?>
                                    </p>
                                <?php endif; ?>
                                
                                <!-- Artist Stats -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                    <div style="text-align: center;">
                                        <div style="font-weight: bold; color: var(--primary-blue);">
                                            <?php echo number_format($artist['song_count']); ?>
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">Songs</div>
                                    </div>
                                    <div style="text-align: center;">
                                        <div style="font-weight: bold; color: var(--success);">
                                            <?php echo number_format($artist['total_downloads'] ?? 0); ?>
                                        </div>
                                        <div style="font-size: 0.8rem; color: var(--text-muted);">Downloads</div>
                                    </div>
                                </div>
                                
                                <!-- View Songs Button -->
                                <?php if ($artist['song_count'] > 0): ?>
                                    <a href="music.php?search=<?php echo urlencode($artist['name']); ?>" 
                                       style="display: block; text-align: center; padding: 10px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px; transition: background 0.3s ease;">
                                        <i class="fas fa-music"></i> View Songs (<?php echo $artist['song_count']; ?>)
                                    </a>
                                <?php else: ?>
                                    <div style="text-align: center; padding: 10px; background: #f8f9fa; color: var(--text-muted); border-radius: 8px;">
                                        <i class="fas fa-info-circle"></i> No songs available
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin: 40px 0;">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php endif; ?>
                        
                        <span style="padding: 10px 20px; background: #f8f9fa; border-radius: 5px;">
                            Page <?php echo $page; ?> of <?php echo $total_pages; ?>
                        </span>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>" 
                               style="padding: 10px 15px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 5px;">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                    <i class="fas fa-microphone" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                    <h3 style="color: var(--text-secondary); margin-bottom: 10px;">No artists found</h3>
                    <p style="color: var(--text-muted);">Try adjusting your search criteria</p>
                    <a href="artists.php" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 8px;">
                        <i class="fas fa-refresh"></i> View All Artists
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <!-- Include Footer -->
    <?php include 'common/footer.php'; ?>
    
    <script>
        // Artist card hover effects
        document.addEventListener('DOMContentLoaded', function() {
            const artistCards = document.querySelectorAll('.artist-card');
            
            artistCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
