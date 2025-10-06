<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Get trending songs (top charts)
$trendingSongs = getTrendingSongs(50); // Get top 50 for full chart
$popularDownloads = getPopularDownloads(20); // Get top 20 weekly downloads

// Get categories for additional stats
$categories = getMusicCategories(10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Top Zambian music charts and trending songs on Dynah Music">
    <title>Music Charts - Dynah Music</title>
    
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
                    <i class="fas fa-chart-line"></i> Music Charts
                </h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem;">
                    Top trending Zambian music tracks
                </p>
            </div>
            
            <!-- Charts Navigation -->
            <div class="charts-nav" style="display: flex; justify-content: center; gap: 20px; margin-bottom: 40px; flex-wrap: wrap;">
                <button class="chart-tab active" data-chart="trending" 
                        style="padding: 12px 24px; background: var(--primary-blue); color: white; border: none; border-radius: 25px; cursor: pointer; font-size: 16px; transition: all 0.3s ease;">
                    <i class="fas fa-fire"></i> Top Downloads
                </button>
                <button class="chart-tab" data-chart="weekly" 
                        style="padding: 12px 24px; background: #f8f9fa; color: var(--text-secondary); border: none; border-radius: 25px; cursor: pointer; font-size: 16px; transition: all 0.3s ease;">
                    <i class="fas fa-calendar-week"></i> This Week
                </button>
            </div>
            
            <!-- Top Downloads Chart -->
            <div id="trending-chart" class="chart-section">
                <div class="section-header" style="margin-bottom: 30px;">
                    <h2 style="color: var(--text-primary); font-size: 1.8rem;">
                        <i class="fas fa-trophy" style="color: #ffd700;"></i> Top Downloads of All Time
                    </h2>
                    <p style="color: var(--text-secondary);">Most downloaded songs on Dynah Music</p>
                </div>
                
                <?php if (!empty($trendingSongs)): ?>
                    <div class="chart-list" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <?php foreach ($trendingSongs as $index => $song): ?>
                            <div class="chart-item" style="display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #f0f0f0; transition: background 0.3s ease;">
                                <!-- Rank -->
                                <div class="rank" style="width: 60px; text-align: center;">
                                    <?php if ($index < 3): ?>
                                        <div style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 18px;
                                                    background: <?php echo $index === 0 ? '#ffd700' : ($index === 1 ? '#c0c0c0' : '#cd7f32'); ?>;">
                                            <?php echo $index + 1; ?>
                                        </div>
                                    <?php else: ?>
                                        <div style="font-size: 24px; font-weight: bold; color: var(--primary-blue);">
                                            <?php echo $index + 1; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Song Image -->
                                <div class="song-image" style="width: 60px; height: 60px; margin: 0 20px; position: relative; border-radius: 8px; overflow: hidden;">
                                    <?php if ($song['cover_image']): ?>
                                        <img src="uploads/covers/<?php echo $song['cover_image']; ?>" 
                                             alt="<?php echo htmlspecialchars($song['title']); ?>"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--primary-blue), var(--primary-blue-800)); display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-music" style="color: white; font-size: 20px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <button class="play-btn-small" data-song-id="<?php echo $song['id']; ?>" 
                                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; transition: opacity 0.3s ease;">
                                        <i class="fas fa-play" style="font-size: 12px; color: var(--primary-blue);"></i>
                                    </button>
                                </div>
                                
                                <!-- Song Info -->
                                <div class="song-info" style="flex: 1;">
                                    <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: var(--text-primary);">
                                        <?php echo htmlspecialchars($song['title']); ?>
                                    </h3>
                                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                                        by <?php echo htmlspecialchars($song['artist_name']); ?>
                                    </p>
                                    <p style="margin: 5px 0 0 0; color: var(--text-muted); font-size: 0.8rem;">
                                        <?php echo htmlspecialchars($song['category_name']); ?>
                                    </p>
                                </div>
                                
                                <!-- Stats -->
                                <div class="song-stats" style="text-align: right; margin-right: 20px;">
                                    <div style="font-size: 1.2rem; font-weight: bold; color: var(--primary-blue); margin-bottom: 5px;">
                                        <?php echo number_format($song['download_count']); ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">
                                        downloads
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px;">
                                        <?php echo number_format($song['play_count']); ?> plays
                                    </div>
                                </div>
                                
                                <!-- Download Button -->
                                <div class="song-actions">
                                    <a href="download.php?id=<?php echo $song['id']; ?>" 
                                       style="padding: 8px 16px; background: var(--primary-blue); color: white; text-decoration: none; border-radius: 20px; font-size: 0.9rem; transition: background 0.3s ease;">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                        <i class="fas fa-chart-line" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                        <h3 style="color: var(--text-secondary);">No chart data available</h3>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Weekly Chart -->
            <div id="weekly-chart" class="chart-section" style="display: none;">
                <div class="section-header" style="margin-bottom: 30px;">
                    <h2 style="color: var(--text-primary); font-size: 1.8rem;">
                        <i class="fas fa-calendar-week" style="color: var(--success);"></i> This Week's Hottest
                    </h2>
                    <p style="color: var(--text-secondary);">Most downloaded songs in the last 7 days</p>
                </div>
                
                <?php if (!empty($popularDownloads)): ?>
                    <div class="chart-list" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <?php foreach ($popularDownloads as $index => $song): ?>
                            <div class="chart-item" style="display: flex; align-items: center; padding: 20px; border-bottom: 1px solid #f0f0f0;">
                                <div class="rank" style="width: 60px; text-align: center; font-size: 24px; font-weight: bold; color: var(--success);">
                                    <?php echo $index + 1; ?>
                                </div>
                                
                                <div class="song-image" style="width: 60px; height: 60px; margin: 0 20px; position: relative; border-radius: 8px; overflow: hidden;">
                                    <?php if ($song['cover_image']): ?>
                                        <img src="uploads/covers/<?php echo $song['cover_image']; ?>" 
                                             alt="<?php echo htmlspecialchars($song['title']); ?>"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--success), #28a745); display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-music" style="color: white; font-size: 20px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <button class="play-btn-small" data-song-id="<?php echo $song['id']; ?>" 
                                            style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(255,255,255,0.9); border: none; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; opacity: 0; transition: opacity 0.3s ease;">
                                        <i class="fas fa-play" style="font-size: 12px; color: var(--success);"></i>
                                    </button>
                                </div>
                                
                                <div class="song-info" style="flex: 1;">
                                    <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: var(--text-primary);">
                                        <?php echo htmlspecialchars($song['title']); ?>
                                    </h3>
                                    <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                                        by <?php echo htmlspecialchars($song['artist_name']); ?>
                                    </p>
                                    <p style="margin: 5px 0 0 0; color: var(--text-muted); font-size: 0.8rem;">
                                        <?php echo htmlspecialchars($song['category_name']); ?>
                                    </p>
                                </div>
                                
                                <div class="song-stats" style="text-align: right; margin-right: 20px;">
                                    <div style="font-size: 1.2rem; font-weight: bold; color: var(--success); margin-bottom: 5px;">
                                        <?php echo number_format($song['weekly_downloads'] ?? 0); ?>
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">
                                        this week
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--text-secondary); margin-top: 2px;">
                                        <?php echo number_format($song['download_count']); ?> total
                                    </div>
                                </div>
                                
                                <div class="song-actions">
                                    <a href="download.php?id=<?php echo $song['id']; ?>" 
                                       style="padding: 8px 16px; background: var(--success); color: white; text-decoration: none; border-radius: 20px; font-size: 0.9rem;">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 12px;">
                        <i class="fas fa-calendar-week" style="font-size: 4rem; color: #ccc; margin-bottom: 20px;"></i>
                        <h3 style="color: var(--text-secondary);">No weekly data available</h3>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Categories Stats -->
            <div class="categories-stats" style="margin-top: 60px;">
                <div class="section-header" style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: var(--text-primary); font-size: 1.8rem;">
                        <i class="fas fa-tags"></i> Popular Categories
                    </h2>
                    <p style="color: var(--text-secondary);">Browse music by genre</p>
                </div>
                
                <div class="categories-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <?php foreach ($categories as $category): ?>
                        <a href="category.php?slug=<?php echo $category['slug']; ?>" 
                           style="display: block; background: white; padding: 20px; border-radius: 12px; text-decoration: none; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: transform 0.3s ease;">
                            <div style="font-size: 2.5rem; margin-bottom: 10px;">🎶</div>
                            <h3 style="margin: 0 0 8px 0; color: var(--text-primary); font-size: 1.1rem;">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </h3>
                            <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                                <?php echo number_format($category['song_count']); ?> songs
                            </p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Include Footer -->
    <?php include 'common/footer.php'; ?>
    
    <!-- Audio Player Script -->
    <script src="assets/js/audio-player.js"></script>
    
    <script>
        // Chart tabs functionality
        document.addEventListener('DOMContentLoaded', function() {
            const chartTabs = document.querySelectorAll('.chart-tab');
            const chartSections = document.querySelectorAll('.chart-section');
            
            chartTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const chartType = this.dataset.chart;
                    
                    // Update active tab
                    chartTabs.forEach(t => {
                        t.style.background = '#f8f9fa';
                        t.style.color = 'var(--text-secondary)';
                        t.classList.remove('active');
                    });
                    this.style.background = 'var(--primary-blue)';
                    this.style.color = 'white';
                    this.classList.add('active');
                    
                    // Show corresponding chart
                    chartSections.forEach(section => {
                        section.style.display = 'none';
                    });
                    document.getElementById(chartType + '-chart').style.display = 'block';
                });
            });
            
            // Hover effects for chart items
            const chartItems = document.querySelectorAll('.chart-item');
            chartItems.forEach(item => {
                const playBtn = item.querySelector('.play-btn-small');
                
                item.addEventListener('mouseenter', function() {
                    this.style.background = '#f8f9fa';
                    if (playBtn) playBtn.style.opacity = '1';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.background = 'white';
                    if (playBtn) playBtn.style.opacity = '0';
                });
            });
            
            // Category card hover effects
            const categoryCards = document.querySelectorAll('.categories-grid a');
            categoryCards.forEach(card => {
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
