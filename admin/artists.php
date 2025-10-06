<?php
$page_title = 'Artists Management';
require_once 'includes/admin_header.php';
require_once 'includes/file_handler.php';

$fileHandler = new FileHandler();

$action = $_GET['action'] ?? 'list';
$artist_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

if ($_POST) {
    $action = $_POST['action'] ?? $action;
    
    if ($action === 'create' || $action === 'edit') {
        $profileUploadResult = null;
        $coverUploadResult = null;
        
        // Handle profile image upload
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $profileUploadResult = $fileHandler->uploadImageFile($_FILES['profile_image'], 'profile_' . ($_POST['name'] ?? 'artist'));
            if (!$profileUploadResult['success']) {
                $message = 'Profile image upload error: ' . $profileUploadResult['error'];
                $message_type = 'error';
            }
        }
        
        // Handle cover image upload
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $coverUploadResult = $fileHandler->uploadImageFile($_FILES['cover_image'], 'cover_' . ($_POST['name'] ?? 'artist'));
            if (!$coverUploadResult['success']) {
                $message = 'Cover image upload error: ' . $coverUploadResult['error'];
                $message_type = 'error';
            }
        }
        
        // Only proceed if uploads were successful (or no uploads)
        if ((!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE || $profileUploadResult['success']) &&
            (!isset($_FILES['cover_image']) || $_FILES['cover_image']['error'] === UPLOAD_ERR_NO_FILE || $coverUploadResult['success'])) {
            $name = trim($_POST['name'] ?? '');
            $bio = trim($_POST['bio'] ?? '');
            $hometown = trim($_POST['hometown'] ?? '');
            $birth_date = $_POST['birth_date'] ?? null;
            $social_facebook = trim($_POST['social_facebook'] ?? '');
            $social_twitter = trim($_POST['social_twitter'] ?? '');
            $social_instagram = trim($_POST['social_instagram'] ?? '');
            $social_youtube = trim($_POST['social_youtube'] ?? '');
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            $is_emerging = isset($_POST['is_emerging']) ? 1 : 0;
            $monthly_listeners = (int)($_POST['monthly_listeners'] ?? 0);
            $chart_position = !empty($_POST['chart_position']) ? (int)$_POST['chart_position'] : null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;
            
            // Image paths from uploads
            $profile_image = $profileUploadResult ? $profileUploadResult['filepath'] : null;
            $cover_image = $coverUploadResult ? $coverUploadResult['filepath'] : null;
        
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        
            try {
                if ($action === 'create') {
                    $stmt = $pdo->prepare("
                        INSERT INTO artists (name, slug, bio, hometown, birth_date, profile_image, 
                                           cover_image, social_facebook, social_twitter, social_instagram, 
                                           social_youtube, is_featured, is_emerging, monthly_listeners, 
                                           chart_position, is_active) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$name, $slug, $bio, $hometown, $birth_date, $profile_image,
                                  $cover_image, $social_facebook, $social_twitter, $social_instagram,
                                  $social_youtube, $is_featured, $is_emerging, $monthly_listeners,
                                  $chart_position, $is_active]);
                    $message = 'Artist created successfully!';
                    $message_type = 'success';
                } else {
                    $artist_id = (int)$_POST['artist_id'];
                    
                    // Get existing image info for updates
                    $stmt = $pdo->prepare("SELECT profile_image, cover_image FROM artists WHERE id = ?");
                    $stmt->execute([$artist_id]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Use new upload or keep existing
                    $profile_image = $profile_image ?: $existing['profile_image'];
                    $cover_image = $cover_image ?: $existing['cover_image'];
                    
                    $stmt = $pdo->prepare("
                        UPDATE artists SET name = ?, slug = ?, bio = ?, hometown = ?, birth_date = ?, 
                                         profile_image = ?, cover_image = ?, social_facebook = ?, 
                                         social_twitter = ?, social_instagram = ?, social_youtube = ?, 
                                         is_featured = ?, is_emerging = ?, monthly_listeners = ?, 
                                         chart_position = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
                        WHERE id = ?
                    ");
                    $stmt->execute([$name, $slug, $bio, $hometown, $birth_date, $profile_image,
                                  $cover_image, $social_facebook, $social_twitter, $social_instagram,
                                  $social_youtube, $is_featured, $is_emerging, $monthly_listeners,
                                  $chart_position, $is_active, $artist_id]);
                    $message = 'Artist updated successfully!';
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
    
    if ($action === 'delete' && $artist_id) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM songs WHERE artist_id = ?");
            $stmt->execute([$artist_id]);
            $song_count = $stmt->fetch()['count'];
            
            if ($song_count > 0) {
                $message = 'Cannot delete artist with existing songs.';
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("UPDATE artists SET is_active = 0 WHERE id = ?");
                $stmt->execute([$artist_id]);
                $message = 'Artist deleted successfully!';
                $message_type = 'success';
            }
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error deleting artist: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-microphone"></i>
        Artists Management
    </h1>
    <div class="page-actions">
        <?php if ($action === 'list'): ?>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add New Artist
            </a>
        <?php else: ?>
            <a href="artists.php" class="btn btn-secondary">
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
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">All Artists</h2>
        </div>
        <div class="card-body">
            <?php
            $page = (int)($_GET['page'] ?? 1);
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM artists");
                $total_artists = $stmt->fetch()['total'];
                $total_pages = ceil($total_artists / $limit);
                
                $stmt = $pdo->prepare("
                    SELECT a.*, COUNT(s.id) as song_count
                    FROM artists a 
                    LEFT JOIN songs s ON a.id = s.artist_id AND s.is_active = 1
                    GROUP BY a.id
                    ORDER BY a.created_at DESC 
                    LIMIT ? OFFSET ?
                ");
                $stmt->execute([$limit, $offset]);
                $artists = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $artists = [];
                $total_pages = 1;
            }
            ?>
            
            <?php if (!empty($artists)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Artist</th>
                                <th>Hometown</th>
                                <th>Songs</th>
                                <th>Listeners</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($artists as $artist): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <?php if ($artist['profile_image']): ?>
                                                <img src="../<?php echo $artist['profile_image']; ?>" 
                                                     style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;" 
                                                     alt="<?php echo htmlspecialchars($artist['name']); ?>">
                                            <?php else: ?>
                                                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--gray-300); display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user" style="color: var(--gray-500);"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <strong><?php echo htmlspecialchars($artist['name']); ?></strong>
                                                <div style="font-size: 11px;">
                                                    <?php if ($artist['is_featured']): ?>
                                                        <span class="status-badge status-featured">Featured</span>
                                                    <?php endif; ?>
                                                    <?php if ($artist['is_emerging']): ?>
                                                        <span class="status-badge status-trending">Emerging</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($artist['hometown'] ?? '-'); ?></td>
                                    <td><?php echo number_format($artist['song_count']); ?> songs</td>
                                    <td><?php echo number_format($artist['monthly_listeners']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $artist['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $artist['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?action=edit&id=<?php echo $artist['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $artist['id']; ?>">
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
            <?php else: ?>
                <p>No artists found. <a href="?action=create">Add the first artist</a>.</p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create' || $action === 'edit'): ?>
    <?php
    $artist = [];
    if ($action === 'edit' && $artist_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM artists WHERE id = ?");
            $stmt->execute([$artist_id]);
            $artist = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$artist) {
                header('Location: artists.php');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: artists.php');
            exit;
        }
    }
    ?>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title"><?php echo $action === 'create' ? 'Add New Artist' : 'Edit Artist'; ?></h2>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="artist_id" value="<?php echo $artist['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Artist Name</label>
                        <input type="text" id="name" name="name" class="form-input" 
                               value="<?php echo htmlspecialchars($artist['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="hometown" class="form-label">Hometown</label>
                        <input type="text" id="hometown" name="hometown" class="form-input" 
                               value="<?php echo htmlspecialchars($artist['hometown'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="birth_date" class="form-label">Birth Date</label>
                        <input type="date" id="birth_date" name="birth_date" class="form-input" 
                               value="<?php echo $artist['birth_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="monthly_listeners" class="form-label">Monthly Listeners</label>
                        <input type="number" id="monthly_listeners" name="monthly_listeners" class="form-input" 
                               value="<?php echo $artist['monthly_listeners'] ?? 0; ?>" min="0">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="bio" class="form-label">Biography</label>
                    <textarea id="bio" name="bio" class="form-textarea" rows="4"><?php echo htmlspecialchars($artist['bio'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="social_facebook" class="form-label">Facebook URL</label>
                        <input type="url" id="social_facebook" name="social_facebook" class="form-input" 
                               value="<?php echo htmlspecialchars($artist['social_facebook'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="social_instagram" class="form-label">Instagram URL</label>
                        <input type="url" id="social_instagram" name="social_instagram" class="form-input" 
                               value="<?php echo htmlspecialchars($artist['social_instagram'] ?? ''); ?>">
                    </div>
                </div>
                
                <!-- Image Upload Section -->
                <div class="form-section" style="border: 2px dashed var(--border-medium); padding: 20px; border-radius: 8px; margin: 20px 0; background: var(--bg-tertiary);">
                    <h3 style="margin-top: 0; color: var(--primary-blue-600);"><i class="fas fa-image"></i> Profile Images</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            <input type="file" id="profile_image" name="profile_image" class="form-input" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp">
                            <small style="color: var(--text-muted); font-size: 0.8rem;">
                                Recommended: Square image, at least 400x400px (Max: 5MB)
                            </small>
                            <?php if ($action === 'edit' && !empty($artist['profile_image'])): ?>
                                <div style="margin-top: 8px; padding: 8px; background: var(--success-light); border-radius: 4px; font-size: 0.85rem;">
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    Current profile image:
                                    <br>
                                    <img src="../<?php echo $artist['profile_image']; ?>" 
                                         style="max-width: 100px; max-height: 100px; margin-top: 5px; border-radius: 4px; object-fit: cover;" 
                                         alt="Current profile">
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <label for="cover_image" class="form-label">Cover Image</label>
                            <input type="file" id="cover_image" name="cover_image" class="form-input" 
                                   accept=".jpg,.jpeg,.png,.gif,.webp">
                            <small style="color: var(--text-muted); font-size: 0.8rem;">
                                Recommended: Wide format, at least 1200x400px (Max: 5MB)
                            </small>
                            <?php if ($action === 'edit' && !empty($artist['cover_image'])): ?>
                                <div style="margin-top: 8px; padding: 8px; background: var(--success-light); border-radius: 4px; font-size: 0.85rem;">
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    Current cover image:
                                    <br>
                                    <img src="../<?php echo $artist['cover_image']; ?>" 
                                         style="max-width: 200px; max-height: 100px; margin-top: 5px; border-radius: 4px; object-fit: cover;" 
                                         alt="Current cover">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status & Flags</label>
                    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_featured" <?php echo ($artist['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                            Featured Artist
                        </label>
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_emerging" <?php echo ($artist['is_emerging'] ?? 0) ? 'checked' : ''; ?>>
                            Emerging Artist
                        </label>
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_active" <?php echo ($artist['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            Active
                        </label>
                    </div>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <a href="artists.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'create' ? 'Create Artist' : 'Update Artist'; ?>
                    </button>
                </div>
                
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Image upload validation
                    const profileInput = document.getElementById('profile_image');
                    const coverInput = document.getElementById('cover_image');
                    
                    function validateImageFile(input) {
                        input.addEventListener('change', function() {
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
                    
                    if (profileInput) validateImageFile(profileInput);
                    if (coverInput) validateImageFile(coverInput);
                });
                </script>
                
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Image upload validation
                    const profileInput = document.getElementById('profile_image');
                    const coverInput = document.getElementById('cover_image');
                    
                    function validateImageFile(input) {
                        input.addEventListener('change', function() {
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
                    
                    if (profileInput) validateImageFile(profileInput);
                    if (coverInput) validateImageFile(coverInput);
                });
                </script>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/admin_footer.php'; ?>