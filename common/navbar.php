<header class="main-header">
  <div class="header-container">
    <!-- Logo Section -->
    <div class="logo-container">
      <img src="assets/images/logo.jpg" alt="Dynah Music Logo" class="logo-img">
      <div class="brand-info">
        <h1 class="brand-name">DYNAH MUSIC.COM</h1>
        <p class="brand-tagline">Home of Zambian Music</p>
      </div>
    </div>
    
    <!-- Search & Login Actions -->
    <div class="nav-actions">
      <div class="search-container">
        <input type="text" class="search-input" placeholder="Search artists, songs...">
        <button class="search-btn" type="submit">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
          </svg>
        </button>
      </div>
      
      <div class="login-container">
        <a href="admin/login.php" class="login-btn" title="Admin Login">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
          <span class="login-text">Login</span>
        </a>
      </div>
    </div>
  </div>
  
  <!-- Partner Sites -->
  <div class="partner-links">
    <div class="container">
      <strong>Partner Sites:</strong>
      <a href="https://zambiangospel.com" target="_blank" rel="noopener">Gospel Music</a>
      <span class="separator">|</span>
      <a href="https://zambianoldies.com" target="_blank" rel="noopener">Zambian Oldies</a>
      <span class="separator">|</span>
      <a href="https://zambiannewmusic.com" target="_blank" rel="noopener">Latest Music</a>
      <span class="separator">|</span>
      <a href="https://zambiandjmixes.com" target="_blank" rel="noopener">DJ Mixes</a>
    </div>
  </div>
  
  <!-- Main Navigation -->
  <nav class="main-nav">
    <div class="container">
      <ul class="nav-menu">
        <li class="nav-item">
          <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
              <polyline points="9,22 9,12 15,12 15,22"></polyline>
            </svg>
            Home
          </a>
        </li>
        <li class="nav-item">
          <a href="music.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'music.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="3"></circle>
              <path d="M12 1v6m0 6v6"></path>
              <path d="m21 12-6-6-6 6-6-6"></path>
            </svg>
            Music Categories
          </a>
        </li>
        <li class="nav-item">
          <a href="latest.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'latest.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2v20m8-10H4"></path>
            </svg>
            Latest & Recent
          </a>
        </li>
        <li class="nav-item">
          <a href="artists.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'artists.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
              <circle cx="12" cy="7" r="4"></circle>
            </svg>
            Featured Artists
          </a>
        </li>
        <li class="nav-item">
          <a href="videos.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'videos.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polygon points="23,7 16,12 23,17"></polygon>
              <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
            </svg>
            Music Videos
          </a>
        </li>
        <li class="nav-item">
          <a href="charts.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'charts.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="20" x2="18" y2="10"></line>
              <line x1="12" y1="20" x2="12" y2="4"></line>
              <line x1="6" y1="20" x2="6" y2="14"></line>
            </svg>
            Top Charts
          </a>
        </li>
        <li class="nav-item">
          <a href="playlists.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'playlists.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M21 15V6"></path>
              <path d="M21 21H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14l4 4v10a2 2 0 0 1-2 2z"></path>
            </svg>
            Playlists
          </a>
        </li>
        <li class="nav-item">
          <a href="contact.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
              <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            Contact Us
          </a>
        </li>
      </ul>
    </div>
  </nav>
</header>

<!-- Announcement Banner -->
<div class="announcement-banner">
  <div class="container">
    <p><strong>NEW:</strong> The New Music Hub! <a href="#" class="banner-link"></a></p>
  </div>
</div>