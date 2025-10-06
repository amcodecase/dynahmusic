<?php
/**
 * File Upload Handler for Dynah Music Admin
 * Handles secure file uploads for songs, covers, and images
 */

class FileHandler {
    
    // Configuration
    private $maxFileSize = 50 * 1024 * 1024; // 50MB
    private $allowedAudioTypes = ['mp3', 'wav', 'flac', 'm4a', 'aac'];
    private $allowedImageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $uploadsDir;
    private $soundsDir;
    private $thumbnailsDir;
    
    public function __construct() {
        $this->uploadsDir = __DIR__ . '/../../uploads/';
        $this->soundsDir = $this->uploadsDir . 'sounds/';
        $this->thumbnailsDir = $this->uploadsDir . 'thumbnails/';
        
        // Ensure directories exist
        $this->createDirectories();
    }
    
    /**
     * Create necessary upload directories
     */
    private function createDirectories() {
        $dirs = [$this->uploadsDir, $this->soundsDir, $this->thumbnailsDir];
        
        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            
            // Create .htaccess for security
            $htaccessFile = $dir . '.htaccess';
            if (!file_exists($htaccessFile)) {
                $htaccessContent = "# Deny direct access to uploaded files\n";
                if (strpos($dir, 'sounds') !== false) {
                    $htaccessContent .= "# Allow audio files to be served\n";
                    $htaccessContent .= "<FilesMatch \"\\.(mp3|wav|flac|m4a|aac)$\">\n";
                    $htaccessContent .= "    Require all granted\n";
                    $htaccessContent .= "</FilesMatch>\n";
                } else {
                    $htaccessContent .= "# Allow image files to be served\n";
                    $htaccessContent .= "<FilesMatch \"\\.(jpg|jpeg|png|gif|webp)$\">\n";
                    $htaccessContent .= "    Require all granted\n";
                    $htaccessContent .= "</FilesMatch>\n";
                }
                $htaccessContent .= "# Deny all other files\n";
                $htaccessContent .= "<FilesMatch \"\\.(php|phtml|php3|php4|php5|pl|py|jsp|asp|sh|cgi)$\">\n";
                $htaccessContent .= "    Require all denied\n";
                $htaccessContent .= "</FilesMatch>\n";
                
                file_put_contents($htaccessFile, $htaccessContent);
            }
        }
    }
    
    /**
     * Upload audio file
     */
    public function uploadAudioFile($file, $songTitle = null) {
        if (!$this->validateUpload($file)) {
            return ['success' => false, 'error' => 'Invalid file upload'];
        }
        
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $this->allowedAudioTypes)) {
            return ['success' => false, 'error' => 'Invalid audio file type. Allowed: ' . implode(', ', $this->allowedAudioTypes)];
        }
        
        if ($file['size'] > $this->maxFileSize) {
            return ['success' => false, 'error' => 'File too large. Maximum size: ' . ($this->maxFileSize / (1024*1024)) . 'MB'];
        }
        
        // Generate unique filename
        $filename = $this->generateFileName($songTitle ?: 'song', $fileExt);
        $filepath = $this->soundsDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Get file duration if possible
            $duration = $this->getAudioDuration($filepath);
            
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => 'uploads/sounds/' . $filename,
                'size' => $file['size'],
                'duration' => $duration
            ];
        }
        
        return ['success' => false, 'error' => 'Failed to save file'];
    }
    
    /**
     * Upload image file
     */
    public function uploadImageFile($file, $prefix = 'image') {
        if (!$this->validateUpload($file)) {
            return ['success' => false, 'error' => 'Invalid file upload'];
        }
        
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExt, $this->allowedImageTypes)) {
            return ['success' => false, 'error' => 'Invalid image file type. Allowed: ' . implode(', ', $this->allowedImageTypes)];
        }
        
        // Smaller limit for images
        $maxImageSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxImageSize) {
            return ['success' => false, 'error' => 'Image too large. Maximum size: 5MB'];
        }
        
        // Validate image content
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return ['success' => false, 'error' => 'Invalid image file'];
        }
        
        // Generate unique filename
        $filename = $this->generateFileName($prefix, $fileExt);
        $filepath = $this->thumbnailsDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Create thumbnail if needed
            $this->createThumbnail($filepath, $imageInfo);
            
            return [
                'success' => true,
                'filename' => $filename,
                'filepath' => 'uploads/thumbnails/' . $filename,
                'size' => $file['size'],
                'width' => $imageInfo[0],
                'height' => $imageInfo[1]
            ];
        }
        
        return ['success' => false, 'error' => 'Failed to save image'];
    }
    
    /**
     * Validate basic upload requirements
     */
    private function validateUpload($file) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Generate unique filename
     */
    private function generateFileName($prefix, $extension) {
        $prefix = preg_replace('/[^a-zA-Z0-9]/', '_', $prefix);
        $prefix = substr($prefix, 0, 30); // Limit prefix length
        $timestamp = date('YmdHis');
        $random = substr(md5(uniqid()), 0, 8);
        
        return $prefix . '_' . $timestamp . '_' . $random . '.' . $extension;
    }
    
    /**
     * Get audio file duration (if getID3 is available)
     */
    private function getAudioDuration($filepath) {
        // Basic duration detection - can be enhanced with getID3 library
        if (function_exists('shell_exec') && !empty(shell_exec('which ffprobe'))) {
            $command = "ffprobe -v quiet -show_entries format=duration -of csv=\"p=0\" " . escapeshellarg($filepath);
            $duration = shell_exec($command);
            if ($duration && is_numeric(trim($duration))) {
                return (int)trim($duration);
            }
        }
        
        // Fallback: estimate based on file size (very rough)
        $fileSize = filesize($filepath);
        $estimatedDuration = $fileSize / (128 * 1024 / 8); // Assume 128kbps
        return (int)$estimatedDuration;
    }
    
    /**
     * Create thumbnail for images
     */
    private function createThumbnail($filepath, $imageInfo) {
        $maxWidth = 300;
        $maxHeight = 300;
        
        if ($imageInfo[0] <= $maxWidth && $imageInfo[1] <= $maxHeight) {
            return; // Already small enough
        }
        
        $ratio = min($maxWidth / $imageInfo[0], $maxHeight / $imageInfo[1]);
        $newWidth = (int)($imageInfo[0] * $ratio);
        $newHeight = (int)($imageInfo[1] * $ratio);
        
        $src = null;
        switch ($imageInfo[2]) {
            case IMAGETYPE_JPEG:
                $src = imagecreatefromjpeg($filepath);
                break;
            case IMAGETYPE_PNG:
                $src = imagecreatefrompng($filepath);
                break;
            case IMAGETYPE_GIF:
                $src = imagecreatefromgif($filepath);
                break;
        }
        
        if ($src) {
            $dst = imagecreatetruecolor($newWidth, $newHeight);
            
            // Preserve transparency for PNG and GIF
            if ($imageInfo[2] == IMAGETYPE_PNG || $imageInfo[2] == IMAGETYPE_GIF) {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
                $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
                imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
            }
            
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $imageInfo[0], $imageInfo[1]);
            
            // Save thumbnail with _thumb suffix
            $pathinfo = pathinfo($filepath);
            $thumbPath = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . '_thumb.' . $pathinfo['extension'];
            
            switch ($imageInfo[2]) {
                case IMAGETYPE_JPEG:
                    imagejpeg($dst, $thumbPath, 85);
                    break;
                case IMAGETYPE_PNG:
                    imagepng($dst, $thumbPath);
                    break;
                case IMAGETYPE_GIF:
                    imagegif($dst, $thumbPath);
                    break;
            }
            
            imagedestroy($src);
            imagedestroy($dst);
        }
    }
    
    /**
     * Delete uploaded file
     */
    public function deleteFile($filepath) {
        $fullPath = __DIR__ . '/../../' . $filepath;
        if (file_exists($fullPath)) {
            unlink($fullPath);
            
            // Also delete thumbnail if exists
            $pathinfo = pathinfo($fullPath);
            $thumbPath = $pathinfo['dirname'] . '/' . $pathinfo['filename'] . '_thumb.' . $pathinfo['extension'];
            if (file_exists($thumbPath)) {
                unlink($thumbPath);
            }
            
            return true;
        }
        return false;
    }
    
    /**
     * Get file info
     */
    public function getFileInfo($filepath) {
        $fullPath = __DIR__ . '/../../' . $filepath;
        if (file_exists($fullPath)) {
            return [
                'exists' => true,
                'size' => filesize($fullPath),
                'modified' => filemtime($fullPath),
                'type' => mime_content_type($fullPath)
            ];
        }
        return ['exists' => false];
    }
}
?>