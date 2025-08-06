<?php
require_once 'config.php';
require_once 'track_visit.php';

// Fetch real posts from database
$featured_posts = [];
$recent_videos = [];
$trending_articles = [];

try {
    // Get featured post (most recent published post)
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 1");
    $stmt->execute();
    $featured_post = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($featured_post) {
        $featured_posts[] = $featured_post;
    }

    // Get recent video posts (posts with youtube_url)
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' AND youtube_url IS NOT NULL AND youtube_url != '' ORDER BY created_at DESC LIMIT 3");
    $stmt->execute();
    $recent_videos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get trending articles (most viewed posts)
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' ORDER BY views DESC, created_at DESC LIMIT 6");
    $stmt->execute();
    $trending_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // If database error, fall back to demo data
    $featured_posts = [
        [
            'id' => 1,
            'title' => 'Welcome to ' . $site_name,
            'description' => 'Start creating your first post in the admin panel to see live content here.',
            'featured_image' => 'assets/images/sample-hero.jpg',
            'category' => 'Getting Started',
            'views' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - Professional Tech Tutorials</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="Professional Windows tutorials, step-by-step guides, and tech solutions for modern users.">
    
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:title" content="<?php echo $site_name; ?> - Professional Tech Tutorials">
    <meta property="og:description" content="Professional Windows tutorials, step-by-step guides, and tech solutions for modern users.">
    <meta property="og:image" content="<?php echo $site_url; ?>/assets/images/sample-hero.jpg">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $site_name; ?> - Professional Tech Tutorials">
    <meta name="twitter:description" content="Professional Windows tutorials, step-by-step guides, and tech solutions for modern users.">
    <meta name="twitter:image" content="<?php echo $site_url; ?>/assets/images/sample-hero.jpg">
</head>
<body>

<header>
    <div class="header-container">
        <h1><?php echo $site_name; ?></h1>
        <button class="nav-toggle" onclick="toggleNav()" aria-label="Toggle navigation">
            <i class="fas fa-bars"></i>
        </button>
        <nav id="mainNav">
            <a href="index.php" class="active">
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
            <a href="contact.php">
                <i class="fas fa-envelope"></i>
                <span>Contact</span>
            </a>
        </nav>
    </div>
</header>

<div class="container">
    <!-- Hero Featured Post -->
    <?php if (!empty($featured_posts)): ?>
    <?php $featured = $featured_posts[0]; ?>
    <div class="hero animate-fade-in">
        <img src="<?php echo $featured['featured_image']; ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>">
        <div class="hero-content">
            <span class="category-tag"><?php echo $featured['category']; ?></span>
            <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p><?php echo htmlspecialchars($featured['description']); ?></p>
            <div class="view-count" style="margin-top: 1rem;">
                <div>
                    <i class="fas fa-eye"></i>
                    <span><?php echo number_format($featured['views']); ?> views</span>
                </div>
                <div>
                    <i class="fas fa-calendar"></i>
                    <span><?php echo date('M j, Y', strtotime($featured['created_at'])); ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Trending Banner -->
    <div class="trending-banner animate-fade-in">
        <h3><i class="fas fa-fire"></i> Trending Now</h3>
        <p>Discover the most popular Windows tutorials and tech guides everyone's reading this week</p>
    </div>

    <!-- Recent Videos Section -->
    <h2 class="section-title">Latest Video Tutorials</h2>
    <p class="section-subtitle">Watch our step-by-step video guides to master Windows like a pro</p>
    
    <div class="grid grid-featured">
        <?php foreach($recent_videos as $video): ?>
            <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $video['id']; ?>'" role="button" tabindex="0">
                <div style="position: relative;">
                    <img src="<?php echo $video['featured_image']; ?>" alt="<?php echo htmlspecialchars($video['title']); ?>">
                    <div style="position: absolute; top: 1rem; left: 1rem;">
                        <span class="category-tag"><?php echo $video['category']; ?></span>
                    </div>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                width: 60px; height: 60px; border-radius: 50%; 
                                background: rgba(37, 99, 235, 0.9); color: white; 
                                display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($video['title']); ?></h3>
                    <p><?php echo htmlspecialchars($video['description']); ?></p>
                    <div class="view-count">
                        <div>
                            <i class="fas fa-eye"></i>
                            <span><?php echo number_format($video['views']); ?> views</span>
                        </div>
                        <div>
                            <i class="fas fa-play-circle"></i>
                            <span>Watch</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Trending Articles Section -->
    <h2 class="section-title">Popular Articles</h2>
    <p class="section-subtitle">Our most-read tutorials and guides this month</p>
    
    <div class="grid">
        <?php foreach($trending_articles as $article): ?>
            <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $article['id']; ?>'" role="button" tabindex="0">
                <div style="position: relative;">
                    <img src="<?php echo $article['featured_image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                    <div style="position: absolute; top: 1rem; left: 1rem;">
                        <span class="category-tag"><?php echo $article['category']; ?></span>
                    </div>
                    <?php if ($article['views'] > 15000): ?>
                    <div style="position: absolute; top: 1rem; right: 1rem; 
                                background: var(--success-color); color: white; 
                                padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500;">
                        <i class="fas fa-fire"></i> Popular
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><?php echo htmlspecialchars($article['description']); ?></p>
                    <div class="view-count">
                        <div>
                            <i class="fas fa-eye"></i>
                            <span><?php echo number_format($article['views']); ?> views</span>
                        </div>
                        <div>
                            <i class="fas fa-book-open"></i>
                            <span>Read</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Newsletter Signup Section -->
    <div class="newsletter-signup animate-fade-in">
        <h3>Stay Updated</h3>
        <p>Get the latest tutorials and tech tips delivered straight to your inbox</p>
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
            <p style="margin-top: 0.5rem; font-size: 0.875rem;">
                <a href="privacy.php" style="color: var(--gray-400); text-decoration: none;">Privacy Policy</a> • 
                <a href="terms.php" style="color: var(--gray-400); text-decoration: none;">Terms of Service</a>
            </p>
        </div>
    </div>
</footer>

<script>
// Clean JavaScript for modern interactions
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

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Keyboard navigation for cards
document.querySelectorAll('.card[role="button"]').forEach(card => {
    card.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            this.click();
        }
    });
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('animate-fade-in');
        }
    });
}, observerOptions);

// Initialize animations
document.addEventListener('DOMContentLoaded', () => {
    // Observe all animatable elements
    document.querySelectorAll('.card, .trending-banner, .newsletter-signup').forEach(el => {
        observer.observe(el);
    });
    
    // Add stagger animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// Newsletter form enhancement
document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
    const button = this.querySelector('button');
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
    button.disabled = true;
    
    // Re-enable after response (in real implementation, this would be handled by the response)
    setTimeout(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    }, 2000);
});
</script>

</body>
</html>