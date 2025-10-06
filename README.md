# 🎵 Dynah Music - Zambian Music Platform

**Dynah Music** is a comprehensive web platform dedicated to showcasing and distributing Zambian music. Built with PHP and MySQL, it provides a modern, responsive interface for music discovery, streaming, and downloads.

## 🌟 Features

### 🎧 Music Platform
- **Music Streaming & Downloads** - High-quality audio playback and download functionality
- **Music Categories** - Organized by genres (Hip Hop, Gospel, Afro Pop, Traditional, R&B, Reggae, Jazz, Electronic)
- **Artist Profiles** - Comprehensive artist information with bio, social links, and discography
- **Charts & Trending** - Dynamic charts showing popular and trending songs
- **Search & Filter** - Advanced search by song title, artist, or category

### 📊 Analytics & Tracking
- **Download Tracking** - Detailed analytics for song downloads
- **Play Count Monitoring** - Track song popularity and engagement
- **Geographic Analytics** - Download statistics by country/region
- **Weekly/Monthly Reports** - Trending analysis and performance metrics

### 🎨 User Experience
- **Responsive Design** - Mobile-first approach with modern UI/UX
- **Audio Player** - Built-in audio player with preview functionality
- **Artist Spotlight** - Featured artist section with breakthrough songs
- **Music News** - Platform for music-related news and interviews (extensible)

### 🔧 Administration
- **Admin Dashboard** - Comprehensive management interface
- **Content Management** - Easy upload and management of songs, artists, and categories
- **User Management** - Admin user system with role-based access
- **Sponsor Management** - Partner/sponsor integration system

## 🏗️ Technical Architecture

### **Backend Stack**
- **PHP 7.4+** - Server-side scripting
- **MySQL 8.0+** - Database with optimized schema
- **PDO** - Database abstraction layer for security

### **Frontend Stack**
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with Flexbox/Grid
- **JavaScript (ES6+)** - Interactive functionality
- **Font Awesome** - Icon library
- **SweetAlert2** - Enhanced user notifications

### **Database Schema**
- **Users** - Admin authentication system
- **Artists** - Artist profiles and metadata
- **Categories** - Music genre classification
- **Songs** - Track information with file references
- **Downloads** - Analytics and tracking data
- **Sponsors** - Partner/sponsor information

## 📁 Project Structure

```
dynah/
├── 📁 admin/                 # Admin panel
│   ├── dashboard.php         # Admin dashboard
│   ├── songs.php            # Song management
│   ├── artists.php          # Artist management
│   ├── categories.php       # Category management
│   └── includes/            # Admin includes
├── 📁 assets/               # Static assets (CSS, JS, Images)
│   ├── css/                 # Stylesheets
│   ├── js/                  # JavaScript files
│   └── images/              # Static images
├── 📁 common/               # Shared components
│   ├── navbar.php           # Navigation bar
│   └── footer.php           # Footer component
├── 📁 config/               # Configuration files
│   └── database.php         # Database connection
├── 📁 database/             # Database schema
│   └── dynahmusic_db.sql    # Database structure
├── 📁 includes/             # PHP includes
│   └── functions.php        # Core functions
├── 📁 setup/                # Installation files
│   ├── install.php          # Database installer
│   └── sample_data.php      # Sample data
├── 📁 uploads/              # User uploads (excluded from git)
│   ├── songs/               # Audio files
│   ├── covers/              # Album artwork
│   ├── previews/            # Preview clips
│   └── thumbnails/          # Generated thumbnails
├── 📄 index.php             # Homepage
├── 📄 music.php             # Music browsing
├── 📄 artists.php           # Artist listing
├── 📄 charts.php            # Music charts
├── 📄 download.php          # Download handler
└── 📄 contact.php           # Contact form
```

## 🚀 Installation & Setup

### **Prerequisites**
- **Web Server** (Apache/Nginx)
- **PHP 7.4+** with extensions:
  - PDO MySQL
  - GD Library (for image processing)
  - cURL
  - JSON
- **MySQL 8.0+** or **MariaDB 10.3+**

### **Installation Steps**

1. **Clone the Repository**
   ```bash
   git clone https://github.com/amcodecase/dynahmusic.git
   cd dynahmusic
   ```

2. **Configure Database**
   - Create a MySQL database named `dynahmusic_db`
   - Import the schema: `mysql -u username -p dynahmusic_db < database/dynahmusic_db.sql`

3. **Configure Database Connection**
   - Edit `config/database.php` with your database credentials
   ```php
   $host = 'localhost';
   $database = 'dynahmusic_db';
   $username = 'your_username';
   $password = 'your_password';
   ```

4. **Set Directory Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/songs/
   chmod 755 uploads/covers/
   chmod 755 uploads/previews/
   chmod 755 uploads/thumbnails/
   ```

5. **Access the Application**
   - Frontend: `http://yourserver.com/dynah/`
   - Admin Panel: `http://yourserver.com/dynah/admin/`
   - Default Admin: `username: admin`, `password: admin`

## 🔧 Configuration

### **Environment Setup**
The application auto-configures on first run, but you can customize:

- **Upload Limits** - Modify `uploads/.htaccess` for file size limits
- **Database Settings** - Update `config/database.php`
- **Admin Settings** - Manage through admin panel

### **File Upload Configuration**
- **Max File Size**: 50MB (configurable in .htaccess)
- **Supported Formats**: MP3, WAV, FLAC, M4A, AAC
- **Image Formats**: JPG, PNG, GIF, WebP

## 🎯 Usage

### **For Administrators**
1. **Login** to admin panel (`/admin/`)
2. **Manage Artists** - Add artist profiles with bio and social links
3. **Upload Songs** - Add tracks with metadata and cover art
4. **Organize Categories** - Create and manage music genres
5. **Monitor Analytics** - View download stats and trending content

### **For Visitors**
1. **Browse Music** - Explore by category or search
2. **Stream Previews** - Listen to 30-second previews
3. **Download Tracks** - Download full-quality audio files
4. **Discover Artists** - Explore artist profiles and discographies

## 🔒 Security Features

- **File Upload Validation** - Strict file type checking
- **SQL Injection Protection** - Prepared statements throughout
- **XSS Prevention** - Input sanitization and output escaping
- **Access Control** - Admin authentication system
- **Secure Headers** - Security headers in .htaccess

## 📈 Analytics & Reporting

The platform includes comprehensive analytics:
- **Download Tracking** - Per-song download statistics
- **Geographic Data** - Download locations and patterns
- **Trending Analysis** - Popular content identification
- **Performance Metrics** - Site usage and engagement data

## 🤝 Contributing

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/amazing-feature`)
3. **Commit** your changes (`git commit -m 'Add amazing feature'`)
4. **Push** to the branch (`git push origin feature/amazing-feature`)
5. **Open** a Pull Request

## 📝 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

## 👥 Credits

- **Developer**: Emmanuel Mukotoka
- **Copyright**: © 2025 Michelo M Justus
- **Platform**: Dynah Music - Zambian Music Hub

## 🆘 Support

For support and questions:
- **Issues**: Create an issue on GitHub
- **Contact**: Use the contact form on the website
- **Documentation**: Refer to inline code comments

---

**Dynah Music** - *Celebrating Zambian Musical Talent* 🇿🇲