<?php
// Start session for any session-based functionality
session_start();

$message = '';
$message_type = '';

// Handle form submission
if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message_content = trim($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message_content)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } else {
        // In a real application, you would send the email here
        // For now, we'll just show a success message
        $message = 'Thank you for your message! We will get back to you soon.';
        $message_type = 'success';
        
        // Clear form data on success
        $name = $email = $subject = $message_content = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact Dynah Music - Get in touch with us">
    <title>Contact Us - Dynah Music</title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/root.css">
    <link rel="stylesheet" href="assets/css/navbar.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/index.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Include Navbar -->
    <?php include 'common/navbar.php'; ?>
    
    <main class="main-content">
        <div class="container">
            <!-- Page Header -->
            <div class="page-header" style="text-align: center; padding: 40px 0;">
                <h1 style="font-size: 2.5rem; margin-bottom: 10px; color: var(--primary-blue);">
                    <i class="fas fa-envelope"></i> Contact Us
                </h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem;">
                    Get in touch with the Dynah Music team
                </p>
            </div>
            
            <!-- Contact Content -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px;">
                <!-- Contact Form -->
                <div class="contact-form" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <h2 style="color: var(--text-primary); margin-bottom: 20px; font-size: 1.5rem;">
                        <i class="fas fa-paper-plane"></i> Send us a Message
                    </h2>
                    
                    <?php if ($message): ?>
                        <div style="padding: 15px; margin-bottom: 20px; border-radius: 8px; <?php echo $message_type === 'success' ? 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;'; ?>">
                            <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--text-primary);">
                                Full Name *
                            </label>
                            <input type="text" name="name" required 
                                   value="<?php echo htmlspecialchars($name ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; transition: border-color 0.3s ease;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--text-primary);">
                                Email Address *
                            </label>
                            <input type="email" name="email" required 
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; transition: border-color 0.3s ease;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--text-primary);">
                                Subject *
                            </label>
                            <input type="text" name="subject" required 
                                   value="<?php echo htmlspecialchars($subject ?? ''); ?>"
                                   style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; transition: border-color 0.3s ease;">
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 5px; font-weight: 500; color: var(--text-primary);">
                                Message *
                            </label>
                            <textarea name="message" rows="6" required 
                                      style="width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 16px; resize: vertical; transition: border-color 0.3s ease;"><?php echo htmlspecialchars($message_content ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" 
                                style="width: 100%; padding: 15px; background: var(--primary-blue); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 500; cursor: pointer; transition: background 0.3s ease;">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="contact-info">
                    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 20px;">
                        <h2 style="color: var(--text-primary); margin-bottom: 20px; font-size: 1.5rem;">
                            <i class="fas fa-info-circle"></i> Get in Touch
                        </h2>
                        
                        <div style="margin-bottom: 20px;">
                            <h3 style="color: var(--primary-blue); margin-bottom: 8px; font-size: 1.1rem;">
                                <i class="fas fa-envelope"></i> Email
                            </h3>
                            <p style="color: var(--text-secondary); margin: 0;">
                                info@dynahmusic.com<br>
                                support@dynahmusic.com
                            </p>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <h3 style="color: var(--primary-blue); margin-bottom: 8px; font-size: 1.1rem;">
                                <i class="fas fa-phone"></i> Phone
                            </h3>
                            <p style="color: var(--text-secondary); margin: 0;">
                                +260 XXX XXX XXX<br>
                                +260 XXX XXX XXX
                            </p>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <h3 style="color: var(--primary-blue); margin-bottom: 8px; font-size: 1.1rem;">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </h3>
                            <p style="color: var(--text-secondary); margin: 0;">
                                Lusaka, Zambia<br>
                                Central Province
                            </p>
                        </div>
                        
                        <div>
                            <h3 style="color: var(--primary-blue); margin-bottom: 8px; font-size: 1.1rem;">
                                <i class="fas fa-clock"></i> Business Hours
                            </h3>
                            <p style="color: var(--text-secondary); margin: 0;">
                                Monday - Friday: 9:00 AM - 6:00 PM<br>
                                Saturday: 10:00 AM - 4:00 PM<br>
                                Sunday: Closed
                            </p>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <h2 style="color: var(--text-primary); margin-bottom: 20px; font-size: 1.5rem;">
                            <i class="fas fa-share-alt"></i> Follow Us
                        </h2>
                        
                        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                            <a href="#" style="display: flex; align-items: center; gap: 8px; padding: 10px 15px; background: #3b5998; color: white; text-decoration: none; border-radius: 8px; transition: transform 0.3s ease;">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="#" style="display: flex; align-items: center; gap: 8px; padding: 10px 15px; background: #1da1f2; color: white; text-decoration: none; border-radius: 8px; transition: transform 0.3s ease;">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="#" style="display: flex; align-items: center; gap: 8px; padding: 10px 15px; background: #e4405f; color: white; text-decoration: none; border-radius: 8px; transition: transform 0.3s ease;">
                                <i class="fab fa-instagram"></i> Instagram
                            </a>
                            <a href="#" style="display: flex; align-items: center; gap: 8px; padding: 10px 15px; background: #ff0000; color: white; text-decoration: none; border-radius: 8px; transition: transform 0.3s ease;">
                                <i class="fab fa-youtube"></i> YouTube
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Section -->
            <div class="faq-section" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                <h2 style="color: var(--text-primary); margin-bottom: 20px; font-size: 1.5rem; text-align: center;">
                    <i class="fas fa-question-circle"></i> Frequently Asked Questions
                </h2>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                    <div style="padding: 20px; background: #f8f9fa; border-radius: 8px;">
                        <h3 style="color: var(--primary-blue); margin-bottom: 10px; font-size: 1.1rem;">
                            How do I download music?
                        </h3>
                        <p style="color: var(--text-secondary); margin: 0; font-size: 0.9rem;">
                            Simply browse our music library, find the song you want, and click the download button. All downloads are free!
                        </p>
                    </div>
                    
                    <div style="padding: 20px; background: #f8f9fa; border-radius: 8px;">
                        <h3 style="color: var(--primary-blue); margin-bottom: 10px; font-size: 1.1rem;">
                            Can I submit my music?
                        </h3>
                        <p style="color: var(--text-secondary); margin: 0; font-size: 0.9rem;">
                            Yes! Contact us through this form with your music submission and we'll review it for inclusion on our platform.
                        </p>
                    </div>
                    
                    <div style="padding: 20px; background: #f8f9fa; border-radius: 8px;">
                        <h3 style="color: var(--primary-blue); margin-bottom: 10px; font-size: 1.1rem;">
                            Is the music copyright free?
                        </h3>
                        <p style="color: var(--text-secondary); margin: 0; font-size: 0.9rem;">
                            All music on our platform is shared with proper permissions. Please respect artist copyrights when using downloaded music.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Include Footer -->
    <?php include 'common/footer.php'; ?>
    
    <script>
        // Form enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Focus effects for form inputs
            const inputs = document.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = 'var(--primary-blue)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.borderColor = '#e0e0e0';
                });
            });
            
            // Social media hover effects
            const socialLinks = document.querySelectorAll('.contact-info a');
            socialLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                link.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>
