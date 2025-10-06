<?php
$page_title = 'News Management';
require_once 'includes/admin_header.php';

$action = $_GET['action'] ?? 'list';
$news_id = $_GET['id'] ?? null;
$message = '';
$message_type = '';

if ($_POST) {
    $action = $_POST['action'] ?? $action;
    
    if ($action === 'create' || $action === 'edit') {
        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $category = $_POST['category'] ?? 'general';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_published = isset($_POST['is_published']) ? 1 : 0;
        $published_at = $is_published ? date('Y-m-d H:i:s') : null;
        
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        
        // Auto-generate excerpt if not provided
        if (empty($excerpt) && !empty($content)) {
            $excerpt = substr(strip_tags($content), 0, 200) . '...';
        }
        
        try {
            if ($action === 'create') {
                $stmt = $pdo->prepare("
                    INSERT INTO news (title, slug, content, excerpt, author_id, category, 
                                    is_featured, is_published, published_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$title, $slug, $content, $excerpt, $_SESSION['user_id'], 
                              $category, $is_featured, $is_published, $published_at]);
                $message = 'News article created successfully!';
                $message_type = 'success';
            } else {
                $news_id = (int)$_POST['news_id'];
                $stmt = $pdo->prepare("
                    UPDATE news SET title = ?, slug = ?, content = ?, excerpt = ?, 
                                  category = ?, is_featured = ?, is_published = ?, 
                                  published_at = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE id = ?
                ");
                $stmt->execute([$title, $slug, $content, $excerpt, $category, 
                              $is_featured, $is_published, $published_at, $news_id]);
                $message = 'News article updated successfully!';
                $message_type = 'success';
            }
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'delete' && $news_id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
            $stmt->execute([$news_id]);
            $message = 'News article deleted successfully!';
            $message_type = 'success';
            $action = 'list';
        } catch (PDOException $e) {
            $message = 'Error deleting article: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
    
    if ($action === 'toggle_publish' && $news_id) {
        try {
            $stmt = $pdo->prepare("
                UPDATE news SET 
                    is_published = NOT is_published,
                    published_at = CASE 
                        WHEN is_published = 0 THEN NOW() 
                        ELSE published_at 
                    END
                WHERE id = ?
            ");
            $stmt->execute([$news_id]);
            $message = 'Article publish status updated!';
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
        <i class="fas fa-newspaper"></i>
        News Management
    </h1>
    <div class="page-actions">
        <?php if ($action === 'list'): ?>
            <a href="?action=create" class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Add News Article
            </a>
        <?php else: ?>
            <a href="news.php" class="btn btn-secondary">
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
            <h2 class="card-title">All News Articles</h2>
        </div>
        <div class="card-body">
            <?php
            $page = (int)($_GET['page'] ?? 1);
            $limit = 20;
            $offset = ($page - 1) * $limit;
            
            try {
                $stmt = $pdo->query("SELECT COUNT(*) as total FROM news");
                $total_news = $stmt->fetch()['total'];
                $total_pages = ceil($total_news / $limit);
                
                $stmt = $pdo->prepare("
                    SELECT n.*, u.first_name, u.last_name
                    FROM news n 
                    LEFT JOIN users u ON n.author_id = u.id
                    ORDER BY n.created_at DESC 
                    LIMIT ? OFFSET ?
                ");
                $stmt->execute([$limit, $offset]);
                $news_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $news_articles = [];
                $total_pages = 1;
                error_log("Error fetching news: " . $e->getMessage());
            }
            ?>
            
            <?php if (!empty($news_articles)): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Published</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($news_articles as $article): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                                        <?php if ($article['excerpt']): ?>
                                            <div style="font-size: 11px; color: #666; margin-top: 4px;">
                                                <?php echo htmlspecialchars(substr($article['excerpt'], 0, 100)) . '...'; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if ($article['is_featured']): ?>
                                            <div style="margin-top: 4px;">
                                                <span class="status-badge status-featured">Featured</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge" style="background: var(--accent-cyan-light); color: var(--accent-cyan-dark);">
                                            <?php echo ucfirst(str_replace('_', ' ', $article['category'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($article['first_name']): ?>
                                            <?php echo htmlspecialchars($article['first_name'] . ' ' . $article['last_name']); ?>
                                        <?php else: ?>
                                            <span style="color: #999;">Unknown</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($article['published_at']): ?>
                                            <?php echo date('M j, Y', strtotime($article['published_at'])); ?>
                                            <div style="font-size: 11px; color: #666;">
                                                <?php echo date('H:i', strtotime($article['published_at'])); ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: #999;">Not published</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $article['is_published'] ? 'status-published' : 'status-draft'; ?>">
                                            <?php echo $article['is_published'] ? 'Published' : 'Draft'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="?action=edit&id=<?php echo $article['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="toggle_publish">
                                                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                                                <button type="submit" class="btn btn-sm <?php echo $article['is_published'] ? 'btn-warning' : 'btn-success'; ?>" 
                                                        title="<?php echo $article['is_published'] ? 'Unpublish' : 'Publish'; ?>">
                                                    <i class="fas fa-<?php echo $article['is_published'] ? 'eye-slash' : 'eye'; ?>"></i>
                                                </button>
                                            </form>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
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
                <p>No news articles found. <a href="?action=create">Create the first article</a>.</p>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create' || $action === 'edit'): ?>
    <?php
    $article = [];
    if ($action === 'edit' && $news_id) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
            $stmt->execute([$news_id]);
            $article = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$article) {
                header('Location: news.php');
                exit;
            }
        } catch (PDOException $e) {
            header('Location: news.php');
            exit;
        }
    }
    ?>
    
    <div class="content-card">
        <div class="card-header">
            <h2 class="card-title"><?php echo $action === 'create' ? 'Create News Article' : 'Edit News Article'; ?></h2>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $action; ?>">
                <?php if ($action === 'edit'): ?>
                    <input type="hidden" name="news_id" value="<?php echo $article['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="title" class="form-label required">Article Title</label>
                    <input type="text" id="title" name="title" class="form-input" 
                           value="<?php echo htmlspecialchars($article['title'] ?? ''); ?>" required>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="category" class="form-label">Category</label>
                        <select id="category" name="category" class="form-select">
                            <option value="general" <?php echo ($article['category'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General</option>
                            <option value="artist_news" <?php echo ($article['category'] ?? '') === 'artist_news' ? 'selected' : ''; ?>>Artist News</option>
                            <option value="industry" <?php echo ($article['category'] ?? '') === 'industry' ? 'selected' : ''; ?>>Industry</option>
                            <option value="events" <?php echo ($article['category'] ?? '') === 'events' ? 'selected' : ''; ?>>Events</option>
                            <option value="awards" <?php echo ($article['category'] ?? '') === 'awards' ? 'selected' : ''; ?>>Awards</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="excerpt" class="form-label">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" class="form-textarea" rows="3" 
                              placeholder="Brief summary of the article (will be auto-generated from content if left empty)"><?php echo htmlspecialchars($article['excerpt'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="content" class="form-label required">Article Content</label>
                    <textarea id="content" name="content" class="form-textarea" rows="12" required><?php echo htmlspecialchars($article['content'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Article Settings</label>
                    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_featured" <?php echo ($article['is_featured'] ?? 0) ? 'checked' : ''; ?>>
                            Featured Article
                        </label>
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="is_published" <?php echo ($article['is_published'] ?? 0) ? 'checked' : ''; ?>>
                            Publish Article
                        </label>
                    </div>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <a href="news.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        <?php echo $action === 'create' ? 'Create Article' : 'Update Article'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/admin_footer.php'; ?>