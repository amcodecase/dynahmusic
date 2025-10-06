-- =============================================
-- DYNAH MUSIC DATABASE SCHEMA - SIMPLIFIED
-- Focused on music categories, artists, songs, and downloads
-- =============================================

-- Users table for admin login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Music Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    cover_image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_sort_order (sort_order)
);

-- Artists table
CREATE TABLE IF NOT EXISTS artists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    bio TEXT,
    profile_image VARCHAR(255),
    birth_date DATE,
    hometown VARCHAR(100),
    social_facebook VARCHAR(255),
    social_twitter VARCHAR(255),
    social_instagram VARCHAR(255),
    social_youtube VARCHAR(255),
    total_downloads INT DEFAULT 0,
    total_songs INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_total_downloads (total_downloads)
);

-- Songs table
CREATE TABLE IF NOT EXISTS songs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    artist_id INT NOT NULL,
    category_id INT NOT NULL,
    release_date DATE,
    audio_file VARCHAR(500), -- Full audio file for download
    preview_file VARCHAR(500), -- 30-second preview file
    file_size BIGINT,
    cover_image VARCHAR(255),
    lyrics TEXT,
    description TEXT,
    download_count INT DEFAULT 0,
    play_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    
    INDEX idx_artist (artist_id),
    INDEX idx_category (category_id),
    INDEX idx_downloads (download_count DESC),
    INDEX idx_plays (play_count DESC),
    INDEX idx_active (is_active),
    INDEX idx_release_date (release_date DESC)
);

-- Downloads tracking table (detailed tracking for analytics)
CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    song_id INT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    country VARCHAR(100),
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (song_id) REFERENCES songs(id) ON DELETE CASCADE,
    INDEX idx_song (song_id),
    INDEX idx_downloaded_at (downloaded_at),
    INDEX idx_country (country)
);

-- Sponsors table
CREATE TABLE IF NOT EXISTS sponsors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    logo VARCHAR(255),
    website_url VARCHAR(500),
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_name (name)
);

-- Trending charts view (top 10 based on downloads)
CREATE OR REPLACE VIEW trending_songs AS
SELECT 
    s.id,
    s.title,
    s.slug,
    s.cover_image,
    s.download_count,
    s.play_count,
    a.name as artist_name,
    a.slug as artist_slug,
    c.name as category_name,
    c.slug as category_slug,
    ROW_NUMBER() OVER (ORDER BY s.download_count DESC, s.play_count DESC) as chart_position
FROM songs s
JOIN artists a ON s.artist_id = a.id
JOIN categories c ON s.category_id = c.id
WHERE s.is_active = TRUE AND a.is_active = TRUE AND c.is_active = TRUE
ORDER BY s.download_count DESC, s.play_count DESC
LIMIT 10;

-- Popular downloads view (most downloaded this week)
CREATE OR REPLACE VIEW popular_downloads AS
SELECT 
    s.id,
    s.title,
    s.slug,
    s.cover_image,
    s.download_count,
    COUNT(d.id) as weekly_downloads,
    a.name as artist_name,
    a.slug as artist_slug,
    c.name as category_name
FROM songs s
JOIN artists a ON s.artist_id = a.id
JOIN categories c ON s.category_id = c.id
LEFT JOIN downloads d ON s.id = d.song_id AND d.downloaded_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
WHERE s.is_active = TRUE AND a.is_active = TRUE AND c.is_active = TRUE
GROUP BY s.id
ORDER BY weekly_downloads DESC, s.download_count DESC
LIMIT 8;

-- =============================================
-- TRIGGERS FOR AUTOMATIC COUNTERS
-- =============================================

-- Update artist total downloads when song is downloaded
DELIMITER $$
CREATE TRIGGER update_artist_downloads 
AFTER INSERT ON downloads 
FOR EACH ROW 
BEGIN
    UPDATE artists a
    JOIN songs s ON a.id = s.artist_id
    SET a.total_downloads = (
        SELECT SUM(s2.download_count) 
        FROM songs s2 
        WHERE s2.artist_id = a.id AND s2.is_active = TRUE
    )
    WHERE s.id = NEW.song_id;
END$$

-- Update song download count when download is recorded
CREATE TRIGGER increment_song_downloads 
AFTER INSERT ON downloads 
FOR EACH ROW 
BEGIN
    UPDATE songs 
    SET download_count = download_count + 1 
    WHERE id = NEW.song_id;
END$$

-- Update artist total songs count when song is added/removed
CREATE TRIGGER update_artist_song_count_insert
AFTER INSERT ON songs
FOR EACH ROW
BEGIN
    UPDATE artists 
    SET total_songs = (SELECT COUNT(*) FROM songs WHERE artist_id = NEW.artist_id AND is_active = TRUE)
    WHERE id = NEW.artist_id;
END$$

CREATE TRIGGER update_artist_song_count_update
AFTER UPDATE ON songs
FOR EACH ROW
BEGIN
    IF OLD.is_active != NEW.is_active OR OLD.artist_id != NEW.artist_id THEN
        UPDATE artists 
        SET total_songs = (SELECT COUNT(*) FROM songs WHERE artist_id = NEW.artist_id AND is_active = TRUE)
        WHERE id = NEW.artist_id;
        
        IF OLD.artist_id != NEW.artist_id THEN
            UPDATE artists 
            SET total_songs = (SELECT COUNT(*) FROM songs WHERE artist_id = OLD.artist_id AND is_active = TRUE)
            WHERE id = OLD.artist_id;
        END IF;
    END IF;
END$$

DELIMITER ;

-- =============================================
-- INSERT SAMPLE DATA
-- =============================================

-- Insert default admin user (password is "admin")
INSERT INTO users (username, password, first_name, last_name, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Emmanuel', 'Mukotoka', 'admin');

-- Insert sample categories
INSERT INTO categories (name, slug, description, sort_order) VALUES
('Hip Hop', 'hip-hop', 'Zambian Hip Hop and Rap music', 1),
('Gospel', 'gospel', 'Christian and Gospel music', 2),
('Afro Pop', 'afro-pop', 'African Pop and contemporary music', 3),
('Traditional', 'traditional', 'Traditional Zambian music', 4),
('R&B', 'rnb', 'Rhythm and Blues', 5),
('Reggae', 'reggae', 'Reggae and Dancehall', 6),
('Jazz', 'jazz', 'Jazz and Blues', 7),
('Electronic', 'electronic', 'Electronic and Dance music', 8);

-- Insert sample artists
INSERT INTO artists (name, slug, bio, hometown) VALUES
('Sample Artist 1', 'sample-artist-1', 'A talented Zambian artist', 'Lusaka'),
('Sample Artist 2', 'sample-artist-2', 'Rising star in Zambian music', 'Ndola'),
('Sample Artist 3', 'sample-artist-3', 'Gospel music sensation', 'Kitwe');
