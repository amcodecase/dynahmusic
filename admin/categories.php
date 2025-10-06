<?php
$page_title = 'Categories Management';
require_once 'includes/admin_header.php';

$action = $_GET['action'] ?? 'list';
$category_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

if ($_POST) {
    $action = $_POST['action'] ?? $action;
    
    if ($action === 'create' || $action === 'edit') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        
        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare("
                    INSERT INTO categories (name, slug, description, sort_order, is_active) 
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $slug, $description, $sort_order, $is_active]);
                $message = 'Category created successfully!';
                $message_type = 'success';
            } else {
                $category_id = (int)$_POST['category_id'];
                $stmt = $pdo->prepare("
                    UPDATE categories SET name = ?, slug = ?, description = ?, sort_order = ?, 
                                        is_active = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $stmt->execute([$name, $slug, $description, $sort_order, $is_active, $category_id]);
                $message = 'Category updated successfully!';
                $message_type = 'success';
            }
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'delete' && $category_id) {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM songs WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $song_count = $stmt->fetch()['count'];
            
            if ($song_count > 0) {
                $message = 'Cannot delete category with existing songs. Please reassign songs first.';
                $message_type = 'error';
            } else {
                $stmt = $pdo->prepare("UPDATE categories SET is_active = 0 WHERE id = ?");
                $stmt->execute([$category_id]);
                $message = 'Category deleted successfully!';
                $message_type = 'success';
            }
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error deleting category: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}
?>

<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-tags"></i>
        Categories Management
    </h1>
    <div class="page-actions">
        <?php if ($action === 'list'): ?>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add New Category
            </a>
        <?php else: ?>
            <a href="categories.php" class="btn btn-secondary">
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
            <h2 class="card-title">All Categories</h2>
        </div>
        <div class="card-body">
            <?php
            try {
                $stmt = $pdo->prepare("
                    SELECT c.*, COUNT(s.id) as song_count
                    FROM categories c 
                    LEFT JOIN songs s ON c.id = s.category_id AND s.is_active = 1
                    GROUP BY c.id
                    ORDER BY c.sort_order ASC, c.name ASC
                ");
                $stmt->execute();
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $categories = [];
                error_log("Error fetching categories: " . $e->getMessage());
            }
            ?>
            
            <?php if (!empty($categories)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Sort Order</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Songs</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td>
                                        <span style="background: var(--primary-blue-100); color: var(--primary-blue-700); padding: 4px 8px; border-radius: 4px; font-weight: bold;">
                                            <?php echo $category['sort_order']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                        <div style="font-size: 11px; color: #666;">
                                            Slug: <?php echo htmlspecialchars($category['slug']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($category['description'] ?: '-'); ?>
                                    </td>
                                    <td>
                                        <strong><?php echo number_format($category['song_count']); ?></strong> songs
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $category['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                            <?php echo $category['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?action=edit&id=<?php echo $category['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if ($category['song_count'] == 0): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-delete" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="btn btn-sm btn-secondary" title="Cannot delete - has songs" style="opacity: 0.5; cursor: not-allowed;">
                                                    <i class="fas fa-trash"></i>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No categories found. <a href="?action=create">Add the first category</a>.</p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create' || $action === 'edit'): ?>
    <?php
    $category = [];
    if ($action === 'edit' && $category_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$category_id]);
            $category = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$category) {
                header('Location: categories.php');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: categories.php');
            exit;
        }
    }
    ?>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title"><?php echo $action === 'create' ? 'Add New Category' : 'Edit Category'; ?></h2>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Category Name</label>
                        <input type="text" id="name" name="name" class="form-input" 
                               value="<?php echo htmlspecialchars($category['name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="sort_order" class="form-label">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" class="form-input" 
                               value="<?php echo $category['sort_order'] ?? 0; ?>" min="0">
                        <small style="color: var(--text-muted); font-size: 0.8rem;">Lower numbers appear first</small>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-textarea" rows="3"><?php echo htmlspecialchars($category['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div style="display: flex; gap: 10px;">
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_active" <?php echo ($category['is_active'] ?? 1) ? 'checked' : ''; ?>>
                            Active Category
                        </label>
                    </div>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <a href="categories.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'create' ? 'Create Category' : 'Update Category'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/admin_footer.php'; ?>