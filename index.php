<?php
// Start session for any session-based functionality
session_start();

// Include database functions
require_once __DIR__ . '/includes/functions.php';

// Fetch data for homepage sections
$trendingSongs = getTrendingSongs(6);
$emergingArtists = getEmergingArtists(4);
$popularDownloads = getPopularDownloads(8);
$featuredSongs = getFeaturedSongs(5);
$artistSpotlight = getArtistSpotlight();
$musicCategories = getMusicCategories(8);
$latestNews = getLatestNews(3);
$latestInterviews = getLatestInterviews(2);
$currentCharts = getCurrentCharts(10);
$sponsors = getSponsors('sidebar', 3);
?>
<!DOCTYPE html>
<html lang="en" id="top">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Dynah Music - Your go-to hub for the hottest Zambian music tracks and artists">
    <meta name="keywords" content="Zambian music, Zambian artists, African music, Dynah Music">
    <meta name="author" content="EMMANUEL MUKOTOKA">
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/root.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/index.css">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <title>Dynah Music - Home of Zambian Music</title>
</head>
<body>
    <!-- Include Navbar -->
    <?php include 'common/navbar.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <!-- Background Video -->
            <video class="welcome-video" autoplay muted loop playsinline>
                <source src="assets/images/background.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            
            <!-- Dark Overlay -->
            <div class="welcome-overlay"></div>
            
            <!-- Content -->
            <div class="container welcome-content">
                <h1 class="welcome-title">WELCOME TO DYNAH MUSIC</h1>
                <p class="welcome-subtitle">Your go-to hub for the hottest Zambian tracks!</p>
                <p class="welcome-description">Explore love songs, classic hits, gospel, and more from Zambia's finest musicians.</p>
                <div class="cta-buttons">
                    <a href="music.php" class="cta-button primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M12 1v6m0 6v6"></path>
                        </svg>
                        Browse Music
                    </a>
                    <a href="charts.php" class="cta-button secondary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                        View Charts
                    </a>
                </div>
            </div>
        </section>

        <div class="container">
            <!-- Trending Now Section -->
            <?php if (!empty($trendingSongs)): ?>
            <section class="content-section">
                <div class="section-header">
                    <h2 class="section-title">🔥 Trending Now</h2>
                    <a href="trending.php" class="view-all-link">View All</a>
                </div>
                <div class="songs-grid">
                    <?php foreach ($trendingSongs as $song): ?>
                    <div class="song-card">
                        <div class="song-image">
                            <?php if ($song['cover_image']): ?>
                                <img src="uploads/covers/<?php echo $song['cover_image']; ?>" alt="<?php echo htmlspecialchars($song['title']); ?>">
                            <?php else: ?>
                                <img src="assets/images/default-song.jpg" alt="<?php echo htmlspecialchars($song['title']); ?>">
                            <?php endif; ?>
                            <div class="play-overlay">
                                <button class="play-btn" data-song-id="<?php echo $song['id']; ?>">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>
                        </div>
                        <div class="song-info">
                            <h3 class="song-title"><?php echo htmlspecialchars($song['title']); ?></h3>
                            <p class="song-artist"><?php echo htmlspecialchars($song['artist_name']); ?></p>
                            <div class="song-stats">
                                <span class="plays"><?php echo formatNumber($song['play_count']); ?> plays</span>
                                <span class="downloads"><?php echo formatNumber($song['download_count']); ?> downloads</span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Artist Spotlight Section -->
            <?php if ($artistSpotlight): ?>
            <section class="content-section artist-spotlight">
                <div class="section-header">
                    <h2 class="section-title">🌟 Artist Spotlight</h2>
                </div>
                <div class="spotlight-card">
                    <div class="spotlight-image">
                        <?php if ($artistSpotlight['profile_image']): ?>
                            <img src="uploads/artists/<?php echo $artistSpotlight['profile_image']; ?>" alt="<?php echo htmlspecialchars($artistSpotlight['name']); ?>">
                        <?php else: ?>
                            <img src="assets/images/default-artist.jpg" alt="<?php echo htmlspecialchars($artistSpotlight['name']); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="spotlight-content">
                        <h3 class="spotlight-name"><?php echo htmlspecialchars($artistSpotlight['name']); ?></h3>
                        <p class="spotlight-hometown">From <?php echo htmlspecialchars($artistSpotlight['hometown']); ?></p>
                        <?php if ($artistSpotlight['breakthrough_song']): ?>
                        <p class="breakthrough-song">Breakthrough: <strong><?php echo htmlspecialchars($artistSpotlight['breakthrough_song']); ?></strong></p>
                        <?php endif; ?>
                        <p class="spotlight-bio"><?php echo truncateText($artistSpotlight['bio'], 200); ?></p>
                        <div class="artist-stats">
                            <div class="stat">
                                <span class="stat-number"><?php echo formatNumber($artistSpotlight['song_plays'] ?? 0); ?></span>
                                <span class="stat-label">Song Plays</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number"><?php echo formatNumber($artistSpotlight['total_downloads']); ?></span>
                                <span class="stat-label">Total Downloads</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <!-- Popular Downloads Section -->
            <?php if (!empty($popularDownloads)): ?>
            <section class="content-section">
                <div class="section-header">
                    <h2 class="section-title">📥 Popular Downloads</h2>
                    <a href="popular.php" class="view-all-link">View All</a>
                </div>
                <div class="songs-list">
                    <?php foreach ($popularDownloads as $index => $song): ?>
                    <div class="song-item">
                        <div class="song-rank"><?php echo $index + 1; ?></div>
                        <div class="song-image-small">
                            <?php if ($song['cover_image']): ?>
                                <img src="uploads/covers/<?php echo $song['cover_image']; ?>" alt="<?php echo htmlspecialchars($song['title']); ?>">
                            <?php else: ?>
                                <img src="assets/images/default-song.jpg" alt="<?php echo htmlspecialchars($song['title']); ?>">
                            <?php endif; ?>
                            <button class="play-btn-small" data-song-id="<?php echo $song['id']; ?>">
                                <i class="fas fa-play"></i>
                            </button>
                        </div>
                        <div class="song-details">
                            <h4 class="song-title"><?php echo htmlspecialchars($song['title']); ?></h4>
                            <p class="song-artist"><?php echo htmlspecialchars($song['artist_name']); ?></p>
                            <span class="song-category"><?php echo htmlspecialchars($song['category_name']); ?></span>
                        </div>
                        <div class="song-actions">
                            <span class="download-count"><?php echo formatNumber($song['download_count']); ?> downloads</span>
                            <a href="download.php?id=<?php echo $song['id']; ?>" class="download-btn">Download</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Two Column Layout -->
            <div class="two-column-layout">
                <!-- Left Column -->
                <div class="left-column">
                    <!-- Featured This Week Section -->
                    <?php if (!empty($featuredSongs)): ?>
                    <section class="content-section">
                        <div class="section-header">
                            <h2 class="section-title">⭐ Featured This Week</h2>
                        </div>
                        <div class="featured-songs">
                            <?php foreach ($featuredSongs as $song): ?>
                            <div class="featured-song-item">
                                <div class="song-image-small">
                                    <img src="<?php echo $song['cover_image'] ?: 'assets/images/default-song.jpg'; ?>" alt="<?php echo htmlspecialchars($song['title']); ?>">
                                </div>
                                <div class="song-info">
                                    <h4 class="song-title"><?php echo htmlspecialchars($song['title']); ?></h4>
                                    <p class="song-artist"><?php echo htmlspecialchars($song['artist_name']); ?></p>
                                    <span class="release-date"><?php echo date('M j, Y', strtotime($song['release_date'])); ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <!-- Music Categories Section -->
                    <?php if (!empty($musicCategories)): ?>
                    <section class="content-section">
                        <div class="section-header">
                            <h2 class="section-title">🎵 Browse Music Categories</h2>
                        </div>
                        <div class="categories-grid">
                            <?php foreach ($musicCategories as $category): ?>
                            <a href="category.php?slug=<?php echo $category['slug']; ?>" class="category-card">
                                <div class="category-icon">🎶</div>
                                <h3 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h3>
                                <p class="category-count"><?php echo $category['song_count']; ?> songs</p>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </div>

                <!-- Right Column -->
                <div class="right-column">
                    <!-- Current Charts Section -->
                    <?php if (!empty($currentCharts)): ?>
                    <section class="content-section">
                        <div class="section-header">
                            <h2 class="section-title">📊 Top Charts</h2>
                            <a href="charts.php" class="view-all-link">View Full Chart</a>
                        </div>
                        <div class="chart-list">
                            <?php foreach (array_slice($currentCharts, 0, 5) as $song): ?>
                            <div class="chart-item">
                                <div class="chart-position"><?php echo $song['chart_position']; ?></div>
                                <div class="song-info">
                                    <h4 class="song-title"><?php echo htmlspecialchars($song['title']); ?></h4>
                                    <p class="song-artist"><?php echo htmlspecialchars($song['artist_name']); ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <!-- Emerging Artists Section -->
                    <?php if (!empty($emergingArtists)): ?>
                    <section class="content-section">
                        <div class="section-header">
                            <h2 class="section-title">🚀 Emerging Stars</h2>
                        </div>
                        <div class="emerging-artists">
                            <?php foreach ($emergingArtists as $artist): ?>
                            <div class="artist-card-small">
                                <div class="artist-image">
                                    <img src="<?php echo $artist['profile_image'] ?: 'assets/images/default-artist.jpg'; ?>" alt="<?php echo htmlspecialchars($artist['name']); ?>">
                                </div>
                                <div class="artist-info">
                                    <h4 class="artist-name"><?php echo htmlspecialchars($artist['name']); ?></h4>
                                    <p class="artist-hometown"><?php echo htmlspecialchars($artist['hometown']); ?></p>
                                    <span class="song-count"><?php echo formatNumber($artist['song_count']); ?> songs</span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>

                    <!-- Sponsors Section -->
                    <?php if (!empty($sponsors)): ?>
                    <section class="content-section sponsors-section">
                        <div class="section-header">
                            <h2 class="section-title">🤝 Our Partners</h2>
                        </div>
                        <div class="sponsors-list">
                            <?php foreach ($sponsors as $sponsor): ?>
                            <a href="<?php echo $sponsor['website_url']; ?>" target="_blank" class="sponsor-card">
                                <?php if ($sponsor['logo_url']): ?>
                                <img src="<?php echo $sponsor['logo_url']; ?>" alt="<?php echo htmlspecialchars($sponsor['name']); ?>">
                                <?php else: ?>
                                <div class="sponsor-name"><?php echo htmlspecialchars($sponsor['name']); ?></div>
                                <?php endif; ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Music News Section -->
            <?php if (!empty($latestNews)): ?>
            <section class="content-section">
                <div class="section-header">
                    <h2 class="section-title">📰 Music News</h2>
                    <a href="news.php" class="view-all-link">All News</a>
                </div>
                <div class="news-grid">
                    <?php foreach ($latestNews as $article): ?>
                    <article class="news-card">
                        <?php if ($article['featured_image']): ?>
                        <div class="news-image">
                            <img src="<?php echo $article['featured_image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="news-content">
                            <h3 class="news-title"><?php echo htmlspecialchars($article['title']); ?></h3>
                            <p class="news-excerpt"><?php echo htmlspecialchars($article['excerpt']); ?></p>
                            <div class="news-meta">
                                <span class="news-date"><?php echo timeAgo($article['published_at']); ?></span>
                                <?php if ($article['first_name']): ?>
                                <span class="news-author">by <?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Latest Interviews Section -->
            <?php if (!empty($latestInterviews)): ?>
            <section class="content-section">
                <div class="section-header">
                    <h2 class="section-title">🎤 Latest Interviews</h2>
                    <a href="interviews.php" class="view-all-link">All Interviews</a>
                </div>
                <div class="interviews-grid">
                    <?php foreach ($latestInterviews as $interview): ?>
                    <article class="interview-card">
                        <div class="interview-content">
                            <h3 class="interview-title"><?php echo htmlspecialchars($interview['title']); ?></h3>
                            <p class="interview-artist">with <?php echo htmlspecialchars($interview['artist_name']); ?></p>
                            <p class="interview-excerpt"><?php echo htmlspecialchars($interview['excerpt']); ?></p>
                            <div class="interview-meta">
                                <span class="interview-date"><?php echo timeAgo($interview['published_at']); ?></span>
                                <span class="interviewer">by <?php echo htmlspecialchars($interview['interviewer']); ?></span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </div>
    </main>
    
    <!-- Include Footer -->
    <?php include 'common/footer.php'; ?>
    
    <!-- JavaScript for mobile menu toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const navMenu = document.querySelector('.nav-menu');
            
            if (mobileToggle && navMenu) {
                mobileToggle.addEventListener('click', function() {
                    navMenu.classList.toggle('active');
                });
            }
            
            // Smooth scroll for back to top
            const backToTopLink = document.querySelector('.back-to-top-link');
            if (backToTopLink) {
                backToTopLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        });
    </script>
    
    <!-- Audio Player Script -->
    <script src="assets/js/audio-player.js"></script>
</body>
</html>