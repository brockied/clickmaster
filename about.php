<?php 
require_once 'config.php'; ?>
require_once 'track_visit.php'; 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="Learn about our mission to provide professional Windows tutorials and tech guides for modern users.">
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
            <a href="about.php" class="active">
                <i class="fas fa-info-circle"></i>
                <span>About</span>
            </a>
            <a href="contact.php">
                <i class="fas fa-envelope"></i>
                <span>Contact</span>
            </a>
        </nav>
    </div>
</header>

<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1>About <?php echo $site_name; ?></h1>
        <p>Empowering users with professional tech knowledge and practical solutions</p>
    </div>

    <!-- About Content -->
    <div style="max-width: 800px; margin: 0 auto;">
        <!-- Main About Section -->
        <div class="post-container">
            <div class="post-content">
                <div style="text-align: center; margin-bottom: 3rem;">
                    <div style="width: 120px; height: 120px; margin: 0 auto 2rem; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-lg);">
                        <i class="fas fa-graduation-cap" style="font-size: 3rem; color: white;"></i>
                    </div>
                    <h2 style="margin-bottom: 1rem;">Our Mission</h2>
                    <p style="font-size: 1.125rem; color: var(--gray-600); line-height: 1.7;">
                        We create easy-to-follow tutorials and guides that help everyone from beginners to advanced users master their technology and solve real-world problems.
                    </p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 3rem 0;">
                    <div style="text-align: center; padding: 2rem; background: var(--gray-50); border-radius: var(--border-radius-lg); border: 1px solid var(--gray-200);">
                        <div style="width: 60px; height: 60px; margin: 0 auto 1rem; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book" style="font-size: 1.5rem; color: white;"></i>
                        </div>
                        <h3 style="margin-bottom: 0.75rem; color: var(--gray-900);">Step-by-Step Tutorials</h3>
                        <p style="color: var(--gray-600); margin: 0;">Clear, detailed guides that anyone can follow</p>
                    </div>

                    <div style="text-align: center; padding: 2rem; background: var(--gray-50); border-radius: var(--border-radius-lg); border: 1px solid var(--gray-200);">
                        <div style="width: 60px; height: 60px; margin: 0 auto 1rem; border-radius: 50%; background: var(--success-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-tools" style="font-size: 1.5rem; color: white;"></i>
                        </div>
                        <h3 style="margin-bottom: 0.75rem; color: var(--gray-900);">Problem Solutions</h3>
                        <p style="color: var(--gray-600); margin: 0;">Fixes for common PC issues and troubleshooting</p>
                    </div>

                    <div style="text-align: center; padding: 2rem; background: var(--gray-50); border-radius: var(--border-radius-lg); border: 1px solid var(--gray-200);">
                        <div style="width: 60px; height: 60px; margin: 0 auto 1rem; border-radius: 50%; background: var(--warning-color); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-rocket" style="font-size: 1.5rem; color: white;"></i>
                        </div>
                        <h3 style="margin-bottom: 0.75rem; color: var(--gray-900);">Performance Tips</h3>
                        <p style="color: var(--gray-600); margin: 0;">Speed up and optimize your computer's performance</p>
                    </div>
                </div>

                <h2>What You'll Find Here</h2>
                <div style="margin: 1.5rem 0;">
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                        <div style="flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; margin-top: 0.25rem;">
                            <i class="fas fa-check" style="font-size: 0.75rem; color: white;"></i>
                        </div>
                        <p style="margin: 0;">Comprehensive Windows 10 and Windows 11 guides</p>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                        <div style="flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; margin-top: 0.25rem;">
                            <i class="fas fa-check" style="font-size: 0.75rem; color: white;"></i>
                        </div>
                        <p style="margin: 0;">Security and privacy protection techniques</p>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                        <div style="flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; margin-top: 0.25rem;">
                            <i class="fas fa-check" style="font-size: 0.75rem; color: white;"></i>
                        </div>
                        <p style="margin: 0;">Productivity tips and time-saving tricks</p>
                    </div>
                    <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem;">
                        <div style="flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: var(--primary-color); display: flex; align-items: center; justify-content: center; margin-top: 0.25rem;">
                            <i class="fas fa-check" style="font-size: 0.75rem; color: white;"></i>
                        </div>
                        <p style="margin: 0;">Troubleshooting solutions for common problems</p>
                    </div>
                </div>

                <h2>Our Commitment</h2>
                <p>We're committed to providing accurate, up-to-date information that actually works. Every tutorial is tested and verified before publication, ensuring you get reliable solutions to your tech challenges.</p>

                <p>Whether you're a complete beginner looking to learn the basics or an experienced user seeking advanced techniques, our content is designed to help you succeed and build confidence with technology.</p>

                <div style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; padding: 2rem; border-radius: var(--border-radius-lg); margin: 2rem 0; text-align: center;">
                    <h3 style="color: white; margin-bottom: 1rem;">Stay Connected</h3>
                    <p style="margin-bottom: 1.5rem;">Join our community of tech enthusiasts and never miss an update</p>
                    <a href="contact.php" class="btn-primary" style="background: white; color: var(--primary-color);">
                        <i class="fas fa-envelope"></i>
                        Get in Touch
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Newsletter Signup -->
    <div class="newsletter-signup animate-fade-in">
        <h3>Stay Updated</h3>
        <p>Subscribe to receive the latest tutorials and tech tips directly in your inbox</p>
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
</script>

</body>
</html>