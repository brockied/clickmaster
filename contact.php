<?php
require_once 'config.php';
require_once 'track_visit.php';
$message = "";
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = strip_tags(trim($_POST['name']));
    $email = strip_tags(trim($_POST['email']));
    $subject = strip_tags(trim($_POST['subject'] ?? 'Contact Form Submission'));
    $msg = strip_tags(trim($_POST['message']));

    // Basic validation
    if (empty($name) || empty($email) || empty($msg)) {
        $message = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        // In real implementation, you would:
        // 1. Verify reCAPTCHA
        // 2. Check for spam
        // 3. Save to database
        // 4. Send email notification
        
        // For demo purposes:
        try {
            // Send email (configure your SMTP settings)
            $to = "admin@example.com"; // Replace with your email
            $email_subject = "Contact Form: $subject";
            $email_body = "Name: $name\nEmail: $email\n\nMessage:\n$msg";
            $headers = "From: $email\r\nReply-To: $email\r\nX-Mailer: PHP/" . phpversion();

            // In production, use a proper email library like PHPMailer or SwiftMailer
            if (@mail($to, $email_subject, $email_body, $headers)) {
                $message = "Thank you for your message! We'll get back to you within 24 hours.";
                $success = true;
            } else {
                $message = "Sorry, there was an error sending your message. Please try again or contact us directly.";
            }
        } catch (Exception $e) {
            $message = "An error occurred. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="Get in touch with us for technical support, feedback, or collaboration opportunities.">
</head>
<body>

<header>
    <div class="header-container">
        <h1><?php echo $site_name; ?></h1>
        <button class="nav-toggle" onclick="toggleNav()" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        <nav id="mainNav">
            <a href="index.php">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="category.php?cat=Windows 10">
                <i class="fas fa-desktop"></i>
                <span>Windows 10</span>
            </a>
            <a href="category.php?cat=Windows 11">
                <i class="fas fa-laptop"></i>
                <span>Windows 11</span>
            </a>
            <a href="about.php">
                <i class="fas fa-info-circle"></i>
                <span>About</span>
            </a>
            <a href="contact.php" class="active">
                <i class="fas fa-envelope"></i>
                <span>Contact</span>
            </a>
        </nav>
    </div>
</header>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 1000px; margin: 0 auto; align-items: start;">
        <!-- Contact Form -->
        <div class="post-container">
            <div class="post-content">
                <h2 style="margin-top: 0;">Send us a Message</h2>
                
                <?php if($message): ?>
                <div style="padding: 1rem; border-radius: var(--border-radius); margin-bottom: 1.5rem; <?php echo $success ? 'background: var(--success-color); color: white;' : 'background: var(--danger-color); color: white;'; ?>">
                    <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
                <?php endif; ?>
                
                <form method="post" action="" style="margin-top: 1.5rem;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--gray-700);">
                                Name *
                            </label>
                            <input type="text" name="name" required
                                   style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); font-size: 1rem; transition: var(--transition);"
                                   placeholder="Your full name"
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--gray-700);">
                                Email *
                            </label>
                            <input type="email" name="email" required
                                   style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); font-size: 1rem; transition: var(--transition);"
                                   placeholder="your.email@example.com"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--gray-700);">
                            Subject
                        </label>
                        <input type="text" name="subject"
                               style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); font-size: 1rem; transition: var(--transition);"
                               placeholder="What is this about?"
                               value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--gray-700);">
                            Message *
                        </label>
                        <textarea name="message" required rows="6"
                                  style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); font-size: 1rem; resize: vertical; transition: var(--transition); font-family: inherit;"
                                  placeholder="Tell us how we can help you..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem; font-size: 1rem;">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>

                <div style="margin-top: 2rem; padding: 1.5rem; background: var(--gray-50); border-radius: var(--border-radius); border: 1px solid var(--gray-200);">
                    <h4 style="margin: 0 0 1rem; color: var(--gray-900);">
                        <i class="fas fa-info-circle"></i> Response Time
                    </h4>
                    <p style="margin: 0; color: var(--gray-600); font-size: 0.875rem;">
                        We typically respond to all inquiries within 24 hours. For urgent technical issues, 
                        please include detailed information about your system and the problem you're experiencing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div>
            <!-- Contact Cards -->
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <!-- General Contact -->
                <div style="background: white; padding: 2rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow); border: 1px solid var(--gray-200);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-envelope" style="font-size: 1.25rem; color: white;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; color: var(--gray-900);">General Inquiries</h3>
                            <p style="margin: 0.25rem 0 0; color: var(--gray-600); font-size: 0.875rem;">Questions, feedback, suggestions</p>
                        </div>
                    </div>
                    <p style="color: var(--gray-700); margin: 0;">
                        <strong>Email:</strong> <a href="mailto:hello@example.com" style="color: var(--primary-color);">hello@example.com</a><br>
                        <strong>Response:</strong> Within 24 hours
                    </p>
                </div>

                <!-- Technical Support -->
                <div style="background: white; padding: 2rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow); border: 1px solid var(--gray-200);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--success-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-tools" style="font-size: 1.25rem; color: white;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; color: var(--gray-900);">Technical Support</h3>
                            <p style="margin: 0.25rem 0 0; color: var(--gray-600); font-size: 0.875rem;">Help with tutorials and troubleshooting</p>
                        </div>
                    </div>
                    <p style="color: var(--gray-700); margin: 0;">
                        <strong>Email:</strong> <a href="mailto:support@example.com" style="color: var(--success-color);">support@example.com</a><br>
                        <strong>Response:</strong> Within 12 hours
                    </p>
                </div>

                <!-- Business Inquiries -->
                <div style="background: white; padding: 2rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow); border: 1px solid var(--gray-200);">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--warning-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-handshake" style="font-size: 1.25rem; color: white;"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; color: var(--gray-900);">Business & Partnerships</h3>
                            <p style="margin: 0.25rem 0 0; color: var(--gray-600); font-size: 0.875rem;">Collaboration and sponsorship opportunities</p>
                        </div>
                    </div>
                    <p style="color: var(--gray-700); margin: 0;">
                        <strong>Email:</strong> <a href="mailto:business@example.com" style="color: var(--warning-color);">business@example.com</a><br>
                        <strong>Response:</strong> Within 48 hours
                    </p>
                </div>
            </div>

            <!-- FAQ Section -->
            <div style="background: white; padding: 2rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow); border: 1px solid var(--gray-200); margin-top: 2rem;">
                <h3 style="margin: 0 0 1.5rem; color: var(--gray-900);">
                    <i class="fas fa-question-circle"></i> Frequently Asked Questions
                </h3>
                
                <div style="margin-bottom: 1rem;">
                    <h4 style="margin: 0 0 0.5rem; color: var(--gray-900); font-size: 1rem;">Can I suggest tutorial topics?</h4>
                    <p style="margin: 0; color: var(--gray-600); font-size: 0.875rem;">Absolutely! We love hearing what our readers want to learn about.</p>
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <h4 style="margin: 0 0 0.5rem; color: var(--gray-900); font-size: 1rem;">Do you offer personalized support?</h4>
                    <p style="margin: 0; color: var(--gray-600); font-size: 0.875rem;">We provide general guidance, but for complex issues, we recommend consulting a local technician.</p>
                </div>
                
                <div>
                    <h4 style="margin: 0 0 0.5rem; color: var(--gray-900); font-size: 1rem;">How often do you publish new content?</h4>
                    <p style="margin: 0; color: var(--gray-600); font-size: 0.875rem;">We publish new tutorials and guides weekly. Subscribe to stay updated!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter Signup -->
    <div class="newsletter-signup animate-fade-in" style="margin-top: 4rem;">
        <h3>Stay in the Loop</h3>
        <p>Subscribe to get notified about new tutorials and important updates</p>
        <form class="newsletter-form" method="post" action="subscribe.php">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit">
                <i class="fas fa-paper-plane"></i>
                Subscribe
            </button>
        </form>
        <small style="color: var(--gray-500); margin-top: 1rem; display: block;">
            Join 10,000+ subscribers. No spam, unsubscribe anytime.
        </small>
    </div>
</div>

<!-- Floating Action Buttons -->
<div class="floating-actions">
    <a href="#" onclick="scrollToTop(); return false;" class="fab" title="Back to Top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </a>
    <a href="contact.php" class="fab" title="Contact Us" aria-label="Contact us">
        <i class="fas fa-envelope"></i>
    </a>
</div>

<footer>
    <div class="footer-content">
        <h3><?php echo $site_name; ?></h3>
        <p>Professional Windows tutorials and tech guides for modern users</p>
        
        <div class="social-links">
            <a href="#" title="Facebook" aria-label="Follow us on Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="#" title="Twitter" aria-label="Follow us on Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="#" title="YouTube" aria-label="Subscribe to our YouTube channel">
                <i class="fab fa-youtube"></i>
            </a>
            <a href="#" title="LinkedIn" aria-label="Connect on LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
            <a href="#" title="Instagram" aria-label="Follow us on Instagram">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-700); color: var(--gray-400);">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script>
function toggleNav() {
    const nav = document.getElementById('mainNav');
    nav.classList.toggle('active');
}

// Scroll to top function
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Close mobile nav when clicking outside
document.addEventListener('click', (e) => {
    const nav = document.getElementById('mainNav');
    const toggle = document.querySelector('.nav-toggle');
    
    if (nav.classList.contains('active') && !nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('active');
    }
});

// Enhanced form handling
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
    submitBtn.disabled = true;
    
    // Re-enable after a delay (in real implementation, this would be handled by the response)
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 2000);
});

// Form field focus effects
document.querySelectorAll('input, textarea').forEach(field => {
    field.addEventListener('focus', function() {
        this.style.borderColor = 'var(--primary-color)';
        this.style.boxShadow = '0 0 0 3px rgb(37 99 235 / 0.1)';
    });
    
    field.addEventListener('blur', function() {
        this.style.borderColor = 'var(--gray-300)';
        this.style.boxShadow = 'none';
    });
});

// Newsletter form enhancement
document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
    const button = this.querySelector('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
    button.disabled = true;
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 2000);
});

// Responsive grid adjustment
function adjustGrid() {
    const grid = document.querySelector('[style*="grid-template-columns: 1fr 1fr"]');
    if (window.innerWidth <= 768 && grid) {
        grid.style.gridTemplateColumns = '1fr';
        grid.style.gap = '2rem';
    }
}

window.addEventListener('resize', adjustGrid);
document.addEventListener('DOMContentLoaded', adjustGrid);
</script>

<style>
@media (max-width: 768px) {
    .container > div:first-of-type {
        grid-template-columns: 1fr !important;
        gap: 2rem !important;
    }
}
</style>

</body>
</html>