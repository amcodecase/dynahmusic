# Image Files Directory

This directory stores uploaded images for song covers, artist profiles, and other visual content.

## Supported Formats
- JPEG/JPG (recommended)
- PNG (for transparency)
- GIF (for animations)
- WebP (modern format)

## Image Guidelines
- **Song covers:** Square format, minimum 600x600px
- **Artist profiles:** Square format, minimum 400x400px
- **Artist covers:** Wide format, minimum 1200x400px
- **Maximum file size:** 5MB

## Automatic Processing
- Images are automatically resized if too large
- Thumbnails are generated automatically
- File names are sanitized and made unique

## Security
- Only image files are allowed
- PHP execution is disabled
- Image content is validated

## File Naming
Files are automatically renamed using the pattern:
`imagetype_YYYYMMDDHHMMSS_randomhash.ext`

Example: `cover_my_song_20251229143052_a1b2c3d4.jpg`
