<?php
// Admin authentication check
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// Get current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> - Dynah Music</title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="../assets/css/root.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="admin-body">
    <!-- Admin Header -->
    <header class="admin-header">
        <div class="header-container">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="admin-title">
                    <i class="fas fa-music"></i>
                    Dynah Music Admin
                </h1>
            </div>
            
            <div class="header-right">
                <div class="header-stats">
                    <span class="stat-item">
                        <i class="fas fa-users"></i>
                        Online: <strong>1</strong>
                    </span>
                </div>
                
                <div class="user-menu">
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i>
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <span class="user-role"><?php echo ucfirst($_SESSION['user_role']); ?></span>
                    </div>
                    <div class="user-actions">
                        <a href="../index.php" class="action-btn" title="View Website">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <a href="logout.php" class="action-btn logout" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <nav class="sidebar-nav">
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li class="nav-section">
                    <span class="section-title">Content Management</span>
                </li>
                
                <li class="nav-item">
                    <a href="songs.php" class="nav-link <?php echo $current_page === 'songs.php' ? 'active' : ''; ?>">
                        <i class="fas fa-music"></i>
                        <span>Songs</span>
                        <span class="nav-badge">
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) as count FROM songs WHERE is_active = 1");
                                echo number_format($stmt->fetch()['count']);
                            } catch (Exception $e) {
                                echo '0';
                            }
                            ?>
                        </span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="artists.php" class="nav-link <?php echo $current_page === 'artists.php' ? 'active' : ''; ?>">
                        <i class="fas fa-microphone"></i>
                        <span>Artists</span>
                        <span class="nav-badge">
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) as count FROM artists WHERE is_active = 1");
                                echo number_format($stmt->fetch()['count']);
                            } catch (Exception $e) {
                                echo '0';
                            }
                            ?>
                        </span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="categories.php" class="nav-link <?php echo $current_page === 'categories.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tags"></i>
                        <span>Categories</span>
                        <span class="nav-badge">
                            <?php
                            try {
                                $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories WHERE is_active = 1");
                                echo number_format($stmt->fetch()['count']);
                            } catch (Exception $e) {
                                echo '0';
                            }
                            ?>
                        </span>
                    </a>
                </li>
                
                <li class="nav-section">
                    <span class="section-title">System</span>
                </li>
                
                <li class="nav-item">
                    <a href="sponsors.php" class="nav-link <?php echo $current_page === 'sponsors.php' ? 'active' : ''; ?>">
                        <i class="fas fa-handshake"></i>
                        <span>Sponsors</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="profile.php" class="nav-link <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>">
                        <i class="fas fa-user"></i>
                        <span>Profile</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

{{ ... }}
    <main class="admin-main" id="adminMain">