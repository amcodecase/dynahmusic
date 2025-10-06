<?php
$page_title = 'Dashboard';
require_once 'includes/admin_header.php';

// Get enhanced dashboard statistics
try {
    // Basic counts
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM songs WHERE is_active = 1");
    $totalSongs = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM artists WHERE is_active = 1");
    $totalArtists = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT SUM(download_count) as total FROM songs WHERE is_active = 1");
    $totalDownloads = $stmt->fetch()['total'] ?: 0;
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categories WHERE is_active = 1");
    $totalCategories = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM sponsors WHERE is_active = 1");
    $totalSponsors = $stmt->fetch()['total'];
    
    // Weekly downloads
    $stmt = $pdo->query("
        SELECT COUNT(*) as weekly_downloads 
        FROM downloads 
        WHERE downloaded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");
    $weeklyDownloads = $stmt->fetch()['weekly_downloads'];
    
    // Recent activity
    $stmt = $pdo->prepare("
        SELECT s.title, a.name as artist_name, s.created_at, s.download_count, s.play_count 
        FROM songs s 
        LEFT JOIN artists a ON s.artist_id = a.id 
        WHERE s.is_active = 1 
        ORDER BY s.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $recentSongs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Top performing content
    $stmt = $pdo->prepare("
        SELECT s.title, a.name as artist_name, s.download_count, s.play_count 
        FROM songs s 
        LEFT JOIN artists a ON s.artist_id = a.id 
        WHERE s.is_active = 1 
        ORDER BY s.download_count DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $topSongs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Monthly stats (last 30 days)
    $stmt = $pdo->query("
        SELECT COUNT(*) as monthly_songs 
        FROM songs 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $monthlySongs = $stmt->fetch()['monthly_songs'];
    
    $stmt = $pdo->query("
        SELECT COUNT(*) as monthly_artists 
        FROM artists 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $monthlyArtists = $stmt->fetch()['monthly_artists'];
    
    // Upload configuration check
    $maxUploadSize = ini_get('upload_max_filesize');
    $maxPostSize = ini_get('post_max_size');
    $uploadsDir = __DIR__ . '/../uploads/';
    $uploadDirWritable = is_writable($uploadsDir);
    
    // Check if directories exist and are writable
    $songsDir = $uploadsDir . 'songs/';
    $previewsDir = $uploadsDir . 'previews/';
    $coversDir = $uploadsDir . 'covers/';
    $sponsorsDir = $uploadsDir . 'sponsors/';
    
    $songsDirOk = is_dir($songsDir) && is_writable($songsDir);
    $previewsDirOk = is_dir($previewsDir) && is_writable($previewsDir);
    $coversDirOk = is_dir($coversDir) && is_writable($coversDir);
    $sponsorsDirOk = is_dir($sponsorsDir) && is_writable($sponsorsDir);
    
} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $totalSongs = $totalArtists = $totalDownloads = $totalCategories = $totalSponsors = $weeklyDownloads = 0;
    $monthlySongs = $monthlyArtists = 0;
    $recentSongs = $topSongs = [];
    $maxUploadSize = $maxPostSize = 'Unknown';
    $uploadDirWritable = $songsDirOk = $previewsDirOk = $coversDirOk = $sponsorsDirOk = false;
}
?>
<!-- Enhanced Dashboard Content -->
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-tachometer-alt"></i>
        Dashboard Overview
    </h1>
    <div class="page-actions">
        <a href="../index.php" class="btn btn-secondary">
            <i class="fas fa-external-link-alt"></i>
            View Website
        </a>
    </div>
</div>

<!-- Welcome Message -->
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    Welcome back, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>! 
    Here's what's happening with your music platform.
</div>
        
<!-- Enhanced Statistics Grid -->
<div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-music" style="font-size: 2rem; color: var(--primary-blue-600); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-blue-600);"><?php echo number_format($totalSongs); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Total Songs</div>
            <?php if ($monthlySongs > 0): ?>
                <div style="font-size: 0.8rem; color: var(--success); margin-top: 5px;">
                    <i class="fas fa-arrow-up"></i> +<?php echo $monthlySongs; ?> this month
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-microphone" style="font-size: 2rem; color: var(--success); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--success);"><?php echo number_format($totalArtists); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Total Artists</div>
            <?php if ($monthlyArtists > 0): ?>
                <div style="font-size: 0.8rem; color: var(--success); margin-top: 5px;">
                    <i class="fas fa-arrow-up"></i> +<?php echo $monthlyArtists; ?> this month
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-download" style="font-size: 2rem; color: var(--warning); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--warning);"><?php echo number_format($totalDownloads); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Total Downloads</div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-chart-line" style="font-size: 2rem; color: var(--error); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--error);"><?php echo number_format($weeklyDownloads); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Weekly Downloads</div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-tags" style="font-size: 2rem; color: var(--accent-purple); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--accent-purple);"><?php echo number_format($totalCategories); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Categories</div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="card-body" style="text-align: center; padding: 20px;">
            <i class="fas fa-handshake" style="font-size: 2rem; color: var(--accent-cyan); margin-bottom: 10px;"></i>
            <div style="font-size: 2rem; font-weight: bold; color: var(--accent-cyan);"><?php echo number_format($totalSponsors); ?></div>
            <div style="color: var(--text-secondary); font-size: 0.9rem;">Active Sponsors</div>
        </div>
    </div>
</div>

<!-- Upload System Status -->
<div class="content-card" style="margin-bottom: 30px;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-upload"></i>
            Upload System Status
        </h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-cog" style="color: var(--primary-blue-600);"></i>
                    <strong>PHP Configuration</strong>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">
                    Max Upload: <?php echo $maxUploadSize; ?><br>
                    Max Post: <?php echo $maxPostSize; ?>
                </div>
            </div>
            
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-folder" style="color: <?php echo $uploadDirWritable ? 'var(--success)' : 'var(--error)'; ?>;"></i>
                    <strong>Upload Directory</strong>
                </div>
                <div style="font-size: 0.85rem; color: <?php echo $uploadDirWritable ? 'var(--success)' : 'var(--error)'; ?>;">
                    <?php echo $uploadDirWritable ? '✅ Writable' : '❌ Not Writable'; ?>
                </div>
            </div>
            
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-music" style="color: <?php echo $songsDirOk ? 'var(--success)' : 'var(--error)'; ?>;"></i>
                    <strong>Songs Directory</strong>
                </div>
                <div style="font-size: 0.85rem; color: <?php echo $songsDirOk ? 'var(--success)' : 'var(--error)'; ?>;">
                    <?php echo $songsDirOk ? '✅ Ready' : '❌ Not Ready'; ?>
                </div>
            </div>
            
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-play" style="color: <?php echo $previewsDirOk ? 'var(--success)' : 'var(--error)'; ?>;"></i>
                    <strong>Previews Directory</strong>
                </div>
                <div style="font-size: 0.85rem; color: <?php echo $previewsDirOk ? 'var(--success)' : 'var(--error)'; ?>;">
                    <?php echo $previewsDirOk ? '✅ Ready' : '❌ Not Ready'; ?>
                </div>
            </div>
            
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-image" style="color: <?php echo $coversDirOk ? 'var(--success)' : 'var(--error)'; ?>;"></i>
                    <strong>Covers Directory</strong>
                </div>
                <div style="font-size: 0.85rem; color: <?php echo $coversDirOk ? 'var(--success)' : 'var(--error)'; ?>;">
                    <?php echo $coversDirOk ? '✅ Ready' : '❌ Not Ready'; ?>
                </div>
            </div>
            
            <div style="padding: 15px; border-radius: 8px; background: var(--bg-tertiary);">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                    <i class="fas fa-handshake" style="color: <?php echo $sponsorsDirOk ? 'var(--success)' : 'var(--error)'; ?>;"></i>
                    <strong>Sponsors Directory</strong>
                </div>
                <div style="font-size: 0.85rem; color: <?php echo $sponsorsDirOk ? 'var(--success)' : 'var(--error)'; ?>;">
                    <?php echo $sponsorsDirOk ? '✅ Ready' : '❌ Not Ready'; ?>
                </div>
            </div>
        </div>
        
        <?php if (!$uploadDirWritable || !$songsDirOk || !$previewsDirOk || !$coversDirOk || !$sponsorsDirOk): ?>
            <div style="margin-top: 15px; padding: 10px; background: var(--red-50); border: 1px solid var(--red-200); border-radius: 4px; color: var(--red-700);">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Action Required:</strong> Some upload directories are not writable. 
                Please check file permissions for proper file uploads.
            </div>
        <?php else: ?>
            <div style="margin-top: 15px; padding: 10px; background: var(--success-light); border: 1px solid var(--success); border-radius: 4px; color: var(--success-dark);">
                <i class="fas fa-check-circle"></i>
                <strong>System Ready:</strong> File upload system is properly configured and ready for use.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Two Column Layout -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
        
    <!-- Recent Activity -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clock"></i>
                Recent Songs Added
            </h3>
        </div>
        <div class="card-body">
            <?php if (!empty($recentSongs)): ?>
                <?php foreach ($recentSongs as $song): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid var(--border-light);">
                        <div>
                            <strong><?php echo htmlspecialchars($song['title']); ?></strong>
                            <div style="font-size: 0.85rem; color: var(--text-secondary);">
                                by <?php echo htmlspecialchars($song['artist_name'] ?? 'Unknown'); ?>
                            </div>
                        </div>
                        <div style="text-align: right; font-size: 0.8rem; color: var(--text-muted);">
                            <div><?php echo number_format($song['download_count']); ?> downloads</div>
                            <div><?php echo date('M j, Y', strtotime($song['created_at'])); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div style="text-align: center; margin-top: 15px;">
                    <a href="songs.php" class="btn btn-sm btn-primary">
                        <i class="fas fa-music"></i> Manage All Songs
                    </a>
                </div>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-muted);">No songs found. <a href="songs.php?action=create">Add the first song</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <!-- Top Performing Songs -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-line"></i>
                Top Downloads
            </h3>
        </div>
        <div class="card-body">
            <?php if (!empty($topSongs)): ?>
                <?php foreach ($topSongs as $index => $song): ?>
                    <div style="display: flex; align-items: center; padding: 8px 0; border-bottom: 1px solid var(--border-light);">
                        <div style="width: 25px; text-align: center; font-weight: bold; color: var(--primary-blue-600);">
                            #<?php echo $index + 1; ?>
                        </div>
                        <div style="flex: 1; margin-left: 10px;">
                            <strong><?php echo htmlspecialchars($song['title']); ?></strong>
                            <div style="font-size: 0.8rem; color: var(--text-secondary);">
                                by <?php echo htmlspecialchars($song['artist_name'] ?? 'Unknown'); ?>
                            </div>
                        </div>
                        <div style="text-align: right; font-size: 0.8rem;">
                            <div style="font-weight: bold; color: var(--warning);"><?php echo number_format($song['download_count']); ?></div>
                            <div style="color: var(--text-muted);"><?php echo number_format($song['play_count']); ?> plays</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: var(--text-muted);">No data available.</p>
            <?php endif; ?>
        </div>
    </div>
        
    <!-- Quick Actions -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-bolt"></i>
                Quick Actions
            </h3>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px;">
                <a href="songs.php?action=create" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Song
                </a>
                <a href="artists.php?action=create" class="btn btn-success btn-sm">
                    <i class="fas fa-user-plus"></i> Add Artist
                </a>
                <a href="categories.php?action=create" class="btn btn-secondary btn-sm">
                    <i class="fas fa-tag"></i> Add Category
                </a>
                <a href="sponsors.php?action=create" class="btn btn-warning btn-sm">
                    <i class="fas fa-handshake"></i> Add Sponsor
                </a>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px;">
                <a href="songs.php" class="btn btn-primary">
                    <i class="fas fa-music"></i> Songs
                </a>
                <a href="artists.php" class="btn btn-success">
                    <i class="fas fa-microphone"></i> Artists
                </a>
                <a href="categories.php" class="btn btn-secondary">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="sponsors.php" class="btn btn-warning">
                    <i class="fas fa-handshake"></i> Sponsors
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
