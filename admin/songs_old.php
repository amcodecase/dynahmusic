<?php
$page_title = 'Songs Management';
require_once 'includes/admin_header.php';
require_once 'includes/file_handler.php';

$fileHandler = new FileHandler();

// Handle actions
$action = $_GET['action'] ?? 'list';
$song_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'] ?? $action;
    
    if ($action === 'create' || $action === 'edit') {
        $uploadResult = null;
        $coverUploadResult = null;
        
        // Handle audio file upload for new songs
        if ($action === 'create' && isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $fileHandler->uploadAudioFile($_FILES['audio_file'], $_POST['title'] ?? 'song');
            if (!$uploadResult['success']) {
                $message = 'Audio upload error: ' . $uploadResult['error'];
                $message_type = 'error';
            }
        }
        
        // Handle cover image upload
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $coverUploadResult = $fileHandler->uploadImageFile($_FILES['cover_image'], 'cover_' . ($_POST['title'] ?? 'song'));
            if (!$coverUploadResult['success']) {
                $message = 'Cover upload error: ' . $coverUploadResult['error'];
                $message_type = 'error';
            }
        }
        
        // Only proceed if uploads were successful (or no uploads)
        if ((!isset($_FILES['audio_file']) || $_FILES['audio_file']['error'] === UPLOAD_ERR_NO_FILE || $uploadResult['success']) &&
            (!isset($_FILES['cover_image']) || $_FILES['cover_image']['error'] === UPLOAD_ERR_NO_FILE || $coverUploadResult['success'])) {
            $title = trim($_POST['title'] ?? '');
            $artist_id = (int)($_POST['artist_id'] ?? 0);
            $category_id = (int)($_POST['category_id'] ?? 0);
            $album = trim($_POST['album'] ?? '');
            $release_date = $_POST['release_date'] ?? null;
            $lyrics = trim($_POST['lyrics'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $is_trending = isset($_POST['is_trending']) ? 1 : 0;
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            $is_popular = isset($_POST['is_popular']) ? 1 : 0;
            $chart_position = !empty($_POST['chart_position']) ? (int)$_POST['chart_position'] : null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // File paths from uploads
            $file_path = $uploadResult ? $uploadResult['filepath'] : null;
            $file_size = $uploadResult ? $uploadResult['size'] : null;
            $duration = $uploadResult ? $uploadResult['duration'] : null;
            $cover_image = $coverUploadResult ? $coverUploadResult['filepath'] : null;
        
            // Create slug from title
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        
            try {
                if ($action === 'create') {
                    // For editing, preserve existing file paths if no new upload
                    if ($action === 'edit') {
                        $song_id = (int)$_POST['song_id'];
                        $stmt = $pdo->prepare("SELECT file_path, file_size, duration, cover_image FROM songs WHERE id = ?");
                        $stmt->execute([$song_id]);
                        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        $file_path = $file_path ?: $existing['file_path'];
                        $file_size = $file_size ?: $existing['file_size'];
                        $duration = $duration ?: $existing['duration'];
                        $cover_image = $cover_image ?: $existing['cover_image'];
                    }
                    
                    $stmt = $pdo->prepare("
                        INSERT INTO songs (title, slug, artist_id, category_id, album, release_date, 
                                         file_path, file_size, duration, cover_image, lyrics, description, 
                                         is_trending, is_featured, is_popular, chart_position, is_active) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$title, $slug, $artist_id, $category_id, $album, $release_date,
                                  $file_path, $file_size, $duration, $cover_image, $lyrics, $description,
                                  $is_trending, $is_featured, $is_popular, $chart_position, $is_active]);
                    $message = 'Song created successfully!';
                    $message_type = 'success';
                } else {
                    $song_id = (int)$_POST['song_id'];
                    
                    // Get existing file info for updates
                    $stmt = $pdo->prepare("SELECT file_path, file_size, duration, cover_image FROM songs WHERE id = ?");
                    $stmt->execute([$song_id]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Use new upload or keep existing
                    $file_path = $file_path ?: $existing['file_path'];
                    $file_size = $file_size ?: $existing['file_size'];
                    $duration = $duration ?: $existing['duration'];
                    $cover_image = $cover_image ?: $existing['cover_image'];
                    
                    $stmt = $pdo->prepare("
                        UPDATE songs SET title = ?, slug = ?, artist_id = ?, category_id = ?, 
                                        album = ?, release_date = ?, file_path = ?, file_size = ?, 
                                        duration = ?, cover_image = ?, lyrics = ?, description = ?, 
                                        is_trending = ?, is_featured = ?, is_popular = ?, 
                                        chart_position = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
                        WHERE id = ?
                    ");
                    $stmt->execute([$title, $slug, $artist_id, $category_id, $album, $release_date,
                                  $file_path, $file_size, $duration, $cover_image, $lyrics, $description,
                                  $is_trending, $is_featured, $is_popular, $chart_position, $is_active, $song_id]);
                    $message = 'Song updated successfully!';
                    $message_type = 'success';
                }
                $action = 'list';
            } catch (PDOException $e) {
                $message = 'Error: ' . $e->getMessage();
                $message_type = 'error';
            }
        } else {
            // Upload failed, don't proceed
        }
    }
    
    if ($action === 'delete' && $song_id) {
        try {
            $stmt = $pdo->prepare("UPDATE songs SET is_active = 0 WHERE id = ?");
            $stmt->execute([$song_id]);
            $message = 'Song deleted successfully!';
            $message_type = 'success';
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error deleting song: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'toggle_status' && $song_id) {
        try {
            $stmt = $pdo->prepare("UPDATE songs SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$song_id]);
            $message = 'Song status updated successfully!';
            $message_type = 'success';
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error updating status: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Get artists for dropdown
$artists = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM artists WHERE is_active = 1 ORDER BY name ASC");
    $artists = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching artists: " . $e->getMessage());
}

// Get categories for dropdown
$categories = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching categories: " . $e->getMessage());
}
?>

<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-music"></i>
        Songs Management
    </h1>
    <div class="page-actions">
        <?php if ($action === 'list'): ?>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add New Song
            </a>
        <?php else: ?>
            <a href="songs.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Back to List
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>">
        <?php echo htmlspecialchars($message); ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <!-- Songs List -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">All Songs</h2>
        </div>
        <div class="card-body">
            <?php
            // Get songs with pagination
            $page = (int)($_GET['page'] ?? 1);
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            try {
                // Get total count
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM songs");
                $total_songs = $stmt->fetch()['total'];
                $total_pages = ceil($total_songs / $limit);
                
                // Get songs
                $stmt = $pdo->prepare("
                    SELECT s.*, a.name as artist_name, c.name as category_name 
                    FROM songs s 
                    LEFT JOIN artists a ON s.artist_id = a.id 
                    LEFT JOIN categories c ON s.category_id = c.id 
                    ORDER BY s.created_at DESC 
                    LIMIT ? OFFSET ?
                ");
                $stmt->execute([$limit, $offset]);
                $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $songs = [];
                $total_pages = 1;
                error_log("Error fetching songs: " . $e->getMessage());
            }
            ?>
            
            <?php if (!empty($songs)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Artist</th>
                                <th>Category</th>
                                <th>Album</th>
                                <th>Files</th>
                                <th>Stats</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($songs as $song): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($song['title']); ?></strong>
                                        <div style="font-size: 11px; color: #666;">
                                            <?php if ($song['is_trending']): ?>
                                                <span class="status-badge status-trending">Trending</span>
                                            <?php endif; ?>
                                            <?php if ($song['is_featured']): ?>
                                                <span class="status-badge status-featured">Featured</span>
                                            <?php endif; ?>
                                            <?php if ($song['is_popular']): ?>
                                                <span class="status-badge status-active">Popular</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($song['artist_name'] ?? 'Unknown'); ?></td>
                                    <td><?php echo htmlspecialchars($song['category_name'] ?? 'Unknown'); ?></td>
                                    <td><?php echo htmlspecialchars($song['album'] ?? '-'); ?></td>
                                    <td>
                                        <small>
                                            <?php if ($song['file_path']): ?>
                                                <div style="color: var(--success);"><i class="fas fa-music"></i> Audio</div>
                                                <?php if ($song['duration']): ?>
                                                    <div>Duration: <?php echo gmdate('i:s', $song['duration']); ?></div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div style="color: var(--error);"><i class="fas fa-exclamation-triangle"></i> No audio</div>
                                            <?php endif; ?>
                                            <?php if ($song['cover_image']): ?>
                                                <div style="color: var(--success);"><i class="fas fa-image"></i> Cover</div>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td>
                                        <small>
                                            <?php echo number_format($song['play_count']); ?> plays<br>
                                            <?php echo number_format($song['download_count']); ?> downloads
                                        </small>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $song['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $song['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?action=edit&id=<?php echo $song['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?php echo $song['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-warning" title="Toggle Status">
                                                    <i class="fas fa-toggle-<?php echo $song['is_active'] ? 'on' : 'off'; ?>"></i>
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $song['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-delete" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="btn btn-sm <?php echo $i === $page ? 'btn-primary' : 'btn-secondary'; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p>No songs found. <a href="?action=create">Add the first song</a>.</p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create' || $action === 'edit'): ?>
    <?php
    $song = [];
    if ($action === 'edit' && $song_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM songs WHERE id = ?");
            $stmt->execute([$song_id]);
            $song = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$song) {
                header('Location: songs.php');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: songs.php');
            exit;
        }
    }
    ?>
    
    <!-- Song Form -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title"><?php echo $action === 'create' ? 'Add New Song' : 'Edit Song'; ?></h2>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="song_id" value="<?php echo $song['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="title" class="form-label required">Song Title</label>
                        <input type="text" id="title" name="title" class="form-input" 
                               value="<?php echo htmlspecialchars($song['title'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="artist_id" class="form-label required">Artist</label>
                        <select id="artist_id" name="artist_id" class="form-select" required>
                            <option value="">Select Artist</option>
                            <?php foreach ($artists as $artist): ?>
                                <option value="<?php echo $artist['id']; ?>" 
                                        <?php echo ($song['artist_id'] ?? '') == $artist['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($artist['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="category_id" class="form-label required">Category</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" 
                                        <?php echo ($song['category_id'] ?? '') == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="album" class="form-label">Album</label>
                        <input type="text" id="album" name="album" class="form-input" 
                               value="<?php echo htmlspecialchars($song['album'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="release_date" class="form-label">Release Date</label>
                        <input type="date" id="release_date" name="release_date" class="form-input" 
                               value="<?php echo $song['release_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="chart_position" class="form-label">Chart Position</label>
                        <input type="number" id="chart_position" name="chart_position" class="form-input" 
                               value="<?php echo $song['chart_position'] ?? ''; ?>" min="1" max="100">
                    </div>
                </div>
                
                <!-- File Upload Section -->
                <div class="form-section" style="border: 2px dashed var(--border-medium); padding: 20px; border-radius: 8px; margin: 20px 0; background: var(--bg-tertiary);">
                    <h3 style="margin-top: 0; color: var(--primary-blue-600);"><i class="fas fa-upload"></i> File Uploads</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="audio_file" class="form-label <?php echo $action === 'create' ? 'required' : ''; ?>">Audio File</label>
                            <input type="file" id="audio_file" name="audio_file" class="form-input" 
                                   accept=".mp3,.wav,.flac,.m4a,.aac" <?php echo $action === 'create' ? 'required' : ''; ?>>
                            <small style="color: var(--text-muted); font-size: 0.8rem;">
                                Supported formats: MP3, WAV, FLAC, M4A, AAC (Max: 50MB)
                            </small>
                            <?php if ($action === 'edit' && !empty($song['file_path'])): ?>
                                <div style="margin-top: 8px; padding: 8px; background: var(--success-light); border-radius: 4px; font-size: 0.85rem;">
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    Current file: <?php echo basename($song['file_path']); ?>
                                    <?php if ($song['duration']): ?>
                                        (Duration: <?php echo gmdate('i:s', $song['duration']); ?>)
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="cover_image" class="form-label">Cover Image</label>
                            <input type="file" id="cover_image" name="cover_image" class="form-input" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp">
                            <small style="color: var(--text-muted); font-size: 0.8rem;">
                                Supported formats: JPG, PNG, GIF, WebP (Max: 5MB)
                            </small>
                            <?php if ($action === 'edit' && !empty($song['cover_image'])): ?>
                                <div style="margin-top: 8px; padding: 8px; background: var(--success-light); border-radius: 4px; font-size: 0.85rem;">
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    Current cover: <?php echo basename($song['cover_image']); ?>
                                    <br>
                                    <img src="../<?php echo $song['cover_image']; ?>" style="max-width: 100px; max-height: 100px; margin-top: 5px; border-radius: 4px;" alt="Current cover">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" rows="3"><?php echo htmlspecialchars($song['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="lyrics" class="form-label">Lyrics</label>
                    <textarea id="lyrics" name="lyrics" class="form-textarea" rows="8"><?php echo htmlspecialchars($song['lyrics'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Status Flags</label>
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="is_trending" <?php echo ($song['is_trending'] ?? 0) ? 'checked' : ''; ?>>
                                Trending
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="is_featured" <?php echo ($song['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                                Featured
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="is_popular" <?php echo ($song['is_popular'] ?? 0) ? 'checked' : ''; ?>>
                                Popular
                            </label>
                            <label style="display: flex; align-items: center; gap: 5px;">
                                <input type="checkbox" name="is_active" <?php echo ($song['is_active'] ?? 1) ? 'checked' : ''; ?>>
                                Active
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <a href="songs.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'create' ? 'Create Song' : 'Update Song'; ?>
                    </button>
                </div>
                
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // File upload preview and validation
                    const audioInput = document.getElementById('audio_file');
                    const coverInput = document.getElementById('cover_image');
                    
                    if (audioInput) {
                        audioInput.addEventListener('change', function() {
                            const file = this.files[0];
                            if (file) {
                                if (file.size > 50 * 1024 * 1024) {
                                    alert('Audio file is too large. Maximum size is 50MB.');
                                    this.value = '';
                                    return;
                                }
                                
                                const allowedTypes = ['audio/mpeg', 'audio/wav', 'audio/flac', 'audio/mp4', 'audio/aac'];
                                if (!allowedTypes.includes(file.type)) {
                                    alert('Invalid audio file type. Please select MP3, WAV, FLAC, M4A, or AAC file.');
                                    this.value = '';
                                    return;
                                }
                            }
                        });
                    }
                    
                    if (coverInput) {
                        coverInput.addEventListener('change', function() {
                            const file = this.files[0];
                            if (file) {
                                if (file.size > 5 * 1024 * 1024) {
                                    alert('Image file is too large. Maximum size is 5MB.');
                                    this.value = '';
                                    return;
                                }
                                
                                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                                if (!allowedTypes.includes(file.type)) {
                                    alert('Invalid image file type. Please select JPG, PNG, GIF, or WebP file.');
                                    this.value = '';
                                    return;
                                }
                            }
                        });
                    }
                });
                </script>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/admin_footer.php'; ?>