<?php
require_once 'config.php';

// Fetch recent posts from database (when connected)
// For demo purposes, using sample data
$featured_posts = [
    [
        'id' => 1,
        'title' => '10 Windows 11 Tricks That Will Blow Your Mind',
        'description' => 'Discover hidden features that Microsoft doesn\'t want you to know about.',
        'featured_image' => 'assets/images/sample-hero.jpg',
        'category' => 'Windows 11',
        'views' => 15420,
        'created_at' => '2025-08-04'
    ]
];

$recent_videos = [
    [
        'id' => 2,
        'title' => 'Fix Windows 10 In Under 5 Minutes',
        'description' => 'The ultimate speed optimization guide everyone\'s talking about.',
        'featured_image' => 'assets/images/sample1.jpg',
        'category' => 'Windows 10',
        'views' => 8230,
        'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
    ],
    [
        'id' => 3,
        'title' => 'WiFi Not Working? Try This Secret Method',
        'description' => 'Network engineers hate this one simple trick.',
        'featured_image' => 'assets/images/sample2.jpg',
        'category' => 'Windows 11',
        'views' => 12450,
        'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
    ],
    [
        'id' => 4,
        'title' => 'Install Windows 11 Without TPM (Works 100%)',
        'description' => 'Bypass Microsoft\'s restrictions with this proven method.',
        'featured_image' => 'assets/images/sample3.jpg',
        'category' => 'Windows 11',
        'views' => 9876,
        'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ'
    ]
];

$trending_articles = [
    [
        'id' => 5,
        'title' => '15 Hidden Windows Features You Never Knew Existed',
        'description' => 'These secret features will make you feel like a Windows wizard.',
        'featured_image' => 'assets/images/sample4.jpg',
        'category' => 'Tutorial',
        'views' => 18640
    ],
    [
        'id' => 6,
        'title' => 'Why Your PC Is Slow (And How To Fix It)',
        'description' => 'The shocking truth about what\'s really slowing down your computer.',
        'featured_image' => 'assets/images/sample5.jpg',
        'category' => 'Windows 10',
        'views' => 7823
    ],
    [
        'id' => 7,
        'title' => 'Protect Your PC From Hackers With These 7 Steps',
        'description' => 'Cybersecurity experts reveal their top secrets.',
        'featured_image' => 'assets/images/sample6.jpg',
        'category' => 'Security',
        'views' => 11234
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - Viral Tech Tutorials</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="Discover viral Windows tutorials, hidden features, and tech secrets that everyone's sharing.">
    
    <!-- Open Graph Meta Tags for Social Sharing -->
    <meta property="og:title" content="<?php echo $site_name; ?> - Viral Tech Tutorials">
    <meta property="og:description" content="Discover viral Windows tutorials, hidden features, and tech secrets that everyone's sharing.">
    <meta property="og:image" content="<?php echo $site_url; ?>/assets/images/sample-hero.jpg">
    <meta property="og:url" content="<?php echo $site_url; ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $site_name; ?> - Viral Tech Tutorials">
    <meta name="twitter:description" content="Discover viral Windows tutorials, hidden features, and tech secrets that everyone's sharing.">
    <meta name="twitter:image" content="<?php echo $site_url; ?>/assets/images/sample-hero.jpg">
</head>
<body>

<header>
    <div class="header-container">
        <h1><?php echo $site_name; ?></h1>
        <button class="nav-toggle" onclick="toggleNav()">
            <i class="fas fa-bars"></i>
        </button>
        <nav id="mainNav">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="category.php?cat=Windows 10"><i class="fab fa-windows"></i> Windows 10</a>
            <a href="category.php?cat=Windows 11"><i class="fas fa-desktop"></i> Windows 11</a>
            <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
            <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
        </nav>
    </div>
</header>

<div class="container">
    <!-- Trending Banner -->
    <div class="trending-banner animate-fade-in">
        <h3>🔥 Trending Now</h3>
        <p>These Windows tutorials are going viral - join millions who've already discovered these secrets!</p>
    </div>

    <!-- Hero Featured Post -->
    <?php if (!empty($featured_posts)): ?>
    <?php $featured = $featured_posts[0]; ?>
    <div class="hero animate-fade-in">
        <img src="<?php echo $featured['featured_image']; ?>" alt="<?php echo htmlspecialchars($featured['title']); ?>">
        <div class="hero-content">
            <span class="category-tag"><?php echo $featured['category']; ?></span>
            <h2><?php echo htmlspecialchars($featured['title']); ?></h2>
            <p><?php echo htmlspecialchars($featured['description']); ?></p>
            <div class="view-count">
                <i class="fas fa-eye"></i>
                <span><?php echo number_format($featured['views']); ?> views</span>
                <i class="fas fa-fire trending-icon"></i>
                <span>Trending</span>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Recent Videos Section -->
    <h2 class="section-title">🎥 Viral Video Tutorials</h2>
    <p class="section-subtitle">Watch these game-changing tutorials that everyone's sharing</p>
    <div class="grid grid-featured">
        <?php foreach($recent_videos as $video): ?>
            <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $video['id']; ?>'">
                <div style="position: relative;">
                    <img src="<?php echo $video['featured_image']; ?>" alt="<?php echo htmlspecialchars($video['title']); ?>">
                    <div style="position: absolute; top: 15px; left: 15px;">
                        <span class="category-tag"><?php echo $video['category']; ?></span>
                    </div>
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                                background: rgba(255, 71, 87, 0.9); width: 60px; height: 60px; 
                                border-radius: 50%; display: flex; align-items: center; justify-content: center;
                                color: white; font-size: 1.2rem;">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($video['title']); ?></h3>
                    <p><?php echo htmlspecialchars($video['description']); ?></p>
                    <div class="view-count">
                        <i class="fas fa-eye"></i>
                        <span><?php echo number_format($video['views']); ?> views</span>
                        <i class="fas fa-share-alt"></i>
                        <span>Share</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Trending Articles Section -->
    <h2 class="section-title">📰 Trending Articles</h2>
    <p class="section-subtitle">The most shared Windows tutorials this week</p>
    <div class="grid">
        <?php foreach($trending_articles as $article): ?>
            <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $article['id']; ?>'">
                <div style="position: relative;">
                    <img src="<?php echo $article['featured_image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
                    <div style="position: absolute; top: 15px; left: 15px;">
                        <span class="category-tag"><?php echo $article['category']; ?></span>
                    </div>
                    <?php if ($article['views'] > 10000): ?>
                    <div style="position: absolute; top: 15px; right: 15px; 
                                background: var(--success-color); color: white; 
                                padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600;">
                        <i class="fas fa-fire"></i> HOT
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($article['title']); ?></h3>
                    <p><?php echo htmlspecialchars($article['description']); ?></p>
                    <div class="view-count">
                        <i class="fas fa-eye"></i>
                        <span><?php echo number_format($article['views']); ?> views</span>
                        <i class="fas fa-thumbs-up"></i>
                        <span>Like</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Newsletter Signup Section -->
    <div class="newsletter-signup animate-fade-in">
        <h3>Join 50,000+ Tech Enthusiasts</h3>
        <p>Get the latest viral tutorials delivered straight to your inbox</p>
        <form class="newsletter-form" method="post" action="subscribe.php">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit">
                <i class="fas fa-paper-plane"></i>
                Subscribe
            </button>
        </form>
    </div>
</div>

<!-- Floating Action Buttons -->
<div class="floating-actions">
    <a href="#top" class="fab" title="Back to Top">
        <i class="fas fa-arrow-up"></i>
    </a>
    <a href="contact.php" class="fab" title="Contact Us">
        <i class="fas fa-comment"></i>
    </a>
</div>

<footer>
    <div class="footer-content">
        <h3><?php echo $site_name; ?></h3>
        <p>Your source for viral Windows tutorials and tech secrets</p>
        
        <div class="social-links">
            <a href="#" title="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
            <a href="#" title="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" title="TikTok"><i class="fab fa-tiktok"></i></a>
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
            <p style="margin-top: 10px; font-size: 0.9rem; opacity: 0.7;">
                Made with ❤️ for Windows enthusiasts worldwide
            </p>
        </div>
    </div>
</footer>

<script>
// Enhanced JavaScript for modern interactions
function toggleNav() {
    const nav = document.getElementById('mainNav');
    nav.classList.toggle('active');
}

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

// Add loading states to cards
document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', function() {
        this.style.opacity = '0.7';
        this.style.transform = 'scale(0.98)';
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

// Observe all cards for animation
document.querySelectorAll('.card').forEach(card => {
    observer.observe(card);
});

// Enhanced sharing functionality
function shareContent(platform, title, url) {
    const encodedTitle = encodeURIComponent(title);
    const encodedUrl = encodeURIComponent(url);
    
    const shareUrls = {
        facebook: `https://www.facebook.com/sharer/sharer.php?u=${encodedUrl}`,
        twitter: `https://twitter.com/intent/tweet?text=${encodedTitle}&url=${encodedUrl}`,
        linkedin: `https://www.linkedin.com/sharing/share-offsite/?url=${encodedUrl}`,
        whatsapp: `https://api.whatsapp.com/send?text=${encodedTitle} ${encodedUrl}`
    };
    
    if (shareUrls[platform]) {
        window.open(shareUrls[platform], '_blank', 'width=600,height=400');
    }
}

// Add dynamic view counter animation
function animateViewCount() {
    document.querySelectorAll('.view-count span').forEach(span => {
        if (span.textContent.includes('views')) {
            span.style.transition = 'color 0.3s ease';
            span.addEventListener('mouseenter', () => {
                span.style.color = 'var(--primary-color)';
            });
            span.addEventListener('mouseleave', () => {
                span.style.color = '';
            });
        }
    });
}

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', () => {
    animateViewCount();
    
    // Add stagger animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
});

// Close mobile nav when clicking outside
document.addEventListener('click', (e) => {
    const nav = document.getElementById('mainNav');
    const toggle = document.querySelector('.nav-toggle');
    
    if (nav.classList.contains('active') && !nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('active');
    }
});
</script>

</body>
</html>