<?php
$page_title = 'Sponsors Management';
require_once 'includes/admin_header.php';

// Handle actions
$action = $_GET['action'] ?? 'list';
$sponsor_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $action = $_POST['action'] ?? $action;
    
    if ($action === 'create' || $action === 'edit') {
        $name = trim($_POST['name'] ?? '');
        $website_url = trim($_POST['website_url'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle logo upload
        $logo_file = null;
        
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/sponsors/';
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $file_name = time() . '_sponsor_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['logo']['name']);
                $upload_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_path)) {
                    $logo_file = $file_name;
                } else {
                    $message = 'Failed to upload logo file';
                    $message_type = 'error';
                }
            } else {
                $message = 'Invalid file type. Please upload JPG, PNG, GIF, or WebP files only.';
                $message_type = 'error';
            }
        }
        
        // Create slug from name
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        
        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare("
                    INSERT INTO sponsors (name, slug, logo, website_url, description, is_active) 
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $slug, $logo_file, $website_url, $description, $is_active]);
                $message = 'Sponsor created successfully!';
                $message_type = 'success';
            } else {
                $sponsor_id = (int)$_POST['sponsor_id'];
                
                // Get existing logo if no new upload
                if (!$logo_file) {
                    $stmt = $pdo->prepare("SELECT logo FROM sponsors WHERE id = ?");
                    $stmt->execute([$sponsor_id]);
                    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
                    $logo_file = $existing['logo'];
                }
                
                $stmt = $pdo->prepare("
                    UPDATE sponsors SET name = ?, slug = ?, logo = ?, website_url = ?, 
                                      description = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $stmt->execute([$name, $slug, $logo_file, $website_url, $description, $is_active, $sponsor_id]);
                $message = 'Sponsor updated successfully!';
                $message_type = 'success';
            }
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'delete' && $sponsor_id) {
        try {
            $stmt = $pdo->prepare("UPDATE sponsors SET is_active = 0 WHERE id = ?");
            $stmt->execute([$sponsor_id]);
            $message = 'Sponsor deleted successfully!';
            $message_type = 'success';
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error deleting sponsor: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'toggle_status' && $sponsor_id) {
        try {
            $stmt = $pdo->prepare("UPDATE sponsors SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$sponsor_id]);
            $message = 'Sponsor status updated successfully!';
            $message_type = 'success';
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error updating status: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-handshake"></i>
        Sponsors Management
    </h1>
    <div class="page-actions">
        <?php if ($action === 'list'): ?>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add New Sponsor
            </a>
        <?php else: ?>
            <a href="sponsors.php" class="btn btn-secondary">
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
    <!-- Sponsors List -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title">All Sponsors</h2>
        </div>
        <div class="card-body">
            <?php
            try {
                $stmt = $pdo->query("
                    SELECT * FROM sponsors 
                    ORDER BY created_at DESC
                ");
                $sponsors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $sponsors = [];
                error_log("Error fetching sponsors: " . $e->getMessage());
            }
            ?>
            
            <?php if (!empty($sponsors)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Logo</th>
                                <th>Name</th>
                                <th>Website</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sponsors as $sponsor): ?>
                                <tr>
                                    <td>
                                        <?php if ($sponsor['logo']): ?>
                                            <img src="../uploads/sponsors/<?php echo $sponsor['logo']; ?>" 
                                                 style="max-width: 60px; max-height: 40px; object-fit: contain;" 
                                                 alt="<?php echo htmlspecialchars($sponsor['name']); ?>">
                                        <?php else: ?>
                                            <div style="width: 60px; height: 40px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                                <i class="fas fa-image" style="color: #ccc;"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($sponsor['name']); ?></strong>
                                        <?php if ($sponsor['description']): ?>
                                            <div style="font-size: 11px; color: #666; margin-top: 2px;">
                                                <?php echo htmlspecialchars(substr($sponsor['description'], 0, 50)); ?>
                                                <?php echo strlen($sponsor['description']) > 50 ? '...' : ''; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($sponsor['website_url']): ?>
                                            <a href="<?php echo htmlspecialchars($sponsor['website_url']); ?>" 
                                               target="_blank" class="btn btn-sm btn-secondary">
                                                <i class="fas fa-external-link-alt"></i>
                                                Visit
                                            </a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $sponsor['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $sponsor['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?action=edit&id=<?php echo $sponsor['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?php echo $sponsor['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-warning" title="Toggle Status">
                                                    <i class="fas fa-toggle-<?php echo $sponsor['is_active'] ? 'on' : 'off'; ?>"></i>
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this sponsor?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $sponsor['id']; ?>">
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
                <p>No sponsors found. <a href="?action=create">Add the first sponsor</a>.</p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create' || $action === 'edit'): ?>
    <?php
    $sponsor = [];
    if ($action === 'edit' && $sponsor_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM sponsors WHERE id = ?");
            $stmt->execute([$sponsor_id]);
            $sponsor = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$sponsor) {
                header('Location: sponsors.php');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: sponsors.php');
            exit;
        }
    }
    ?>
    
    <!-- Sponsor Form -->
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title"><?php echo $action === 'create' ? 'Add New Sponsor' : 'Edit Sponsor'; ?></h2>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="sponsor_id" value="<?php echo $sponsor['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Sponsor Name</label>
                        <input type="text" id="name" name="name" class="form-input" 
                               value="<?php echo htmlspecialchars($sponsor['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="website_url" class="form-label">Website URL</label>
                        <input type="url" id="website_url" name="website_url" class="form-input" 
                               value="<?php echo htmlspecialchars($sponsor['website_url'] ?? ''); ?>" 
                               placeholder="https://example.com">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" id="logo" name="logo" class="form-input" 
                           accept=".jpg,.jpeg,.png,.gif,.webp">
                    <small style="color: var(--text-muted); font-size: 0.8rem;">
                        Supported formats: JPG, PNG, GIF, WebP (Max: 2MB)
                    </small>
                    <?php if ($action === 'edit' && !empty($sponsor['logo'])): ?>
                        <div style="margin-top: 8px; padding: 8px; background: var(--success-light); border-radius: 4px; font-size: 0.85rem;">
                            <i class="fas fa-check-circle" style="color: var(--success);"></i>
                            Current logo: <?php echo basename($sponsor['logo']); ?>
                            <br>
                            <img src="../uploads/sponsors/<?php echo $sponsor['logo']; ?>" 
                                 style="max-width: 150px; max-height: 100px; margin-top: 5px; border-radius: 4px;" 
                                 alt="Current logo">
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" rows="3"><?php echo htmlspecialchars($sponsor['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 5px;">
                        <input type="checkbox" name="is_active" <?php echo ($sponsor['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        Active (visible to users)
                    </label>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <a href="sponsors.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'create' ? 'Create Sponsor' : 'Update Sponsor'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/admin_footer.php'; ?>
