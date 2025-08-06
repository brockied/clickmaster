<?php
require_once 'config.php';
require_once 'track_visit.php'; // <-- ADD THIS LINE

// Get category from URL like category.php?cat=Windows%2011
$category = isset($_GET['cat']) ? $_GET['cat'] : '';

// Fetch real posts from database
$posts = [];

try {
    if ($category) {
        // Get posts for specific category
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE category = ? AND status = 'published' ORDER BY created_at DESC LIMIT 20");
        $stmt->execute([$category]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Get all posts if no category specified
        $stmt = $pdo->prepare("SELECT * FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 20");
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    // If database error, show empty state with helpful message
    $posts = [];
}

// Get category info
$category_info = [
    'Windows 10' => [
        'icon' => 'fas fa-desktop',
        'color' => '#0078d4',
        'description' => 'Master Windows 10 with our comprehensive tutorials and expert tips'
    ],
    'Windows 11' => [
        'icon' => 'fas fa-laptop',
        'color' => '#00bcf2',
        'description' => 'Discover the latest Windows 11 features and productivity tricks'
    ],
    'Tutorial' => [
        'icon' => 'fas fa-graduation-cap',
        'color' => '#2563eb',
        'description' => 'Step-by-step tutorials to boost your technical skills'
    ],
    'Security' => [
        'icon' => 'fas fa-shield-alt',
        'color' => '#dc2626',
        'description' => 'Protect your computer with cybersecurity best practices'
    ],
    'Tips & Tricks' => [
        'icon' => 'fas fa-lightbulb',
        'color' => '#059669',
        'description' => 'Quick tips and productivity hacks to save you time'
    ],
    'Troubleshooting' => [
        'icon' => 'fas fa-wrench',
        'color' => '#d97706',
        'description' => 'Fix common computer problems with our expert solutions'
    ]
];

$current_category = $category_info[$category] ?? [
    'icon' => 'fas fa-folder',
    'color' => '#2563eb',
    'description' => 'Explore our collection of helpful tutorials'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category); ?> Tutorials - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="description" content="<?php echo htmlspecialchars($current_category['description']); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($category); ?> Tutorials - <?php echo $site_name; ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($current_category['description']); ?>">
    <meta property="og:image" content="<?php echo $site_url; ?>/assets/images/sample-hero.jpg">
    <meta property="og:url" content="<?php echo $site_url; ?>/category.php?cat=<?php echo urlencode($category); ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($category); ?> Tutorials - <?php echo $site_name; ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($current_category['description']); ?>">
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
            <a href="index.php">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </a>
            <a href="category.php?cat=Windows 10" <?php echo ($category === 'Windows 10') ? 'class="active"' : ''; ?>>
                <i class="fas fa-desktop"></i>
                <span>Windows 10</span>
            </a>
            <a href="category.php?cat=Windows 11" <?php echo ($category === 'Windows 11') ? 'class="active"' : ''; ?>>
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
    <!-- Category Header -->
    <div class="page-header">
        <div style="display: flex; align-items: center; justify-content: center; gap: 1.5rem; margin-bottom: 2rem;">
            <div style="width: 80px; height: 80px; border-radius: 50%; 
                        background: <?php echo $current_category['color']; ?>; 
                        display: flex; align-items: center; justify-content: center; 
                        box-shadow: var(--shadow-lg);">
                <i class="<?php echo $current_category['icon']; ?>" 
                   style="font-size: 2rem; color: white;"></i>
            </div>
            <div style="text-align: center;">
                <h1><?php echo htmlspecialchars($category); ?> Tutorials</h1>
                <p><?php echo htmlspecialchars($current_category['description']); ?></p>
                <div style="margin-top: 1rem; color: var(--gray-600); font-size: 0.875rem;">
                    <i class="fas fa-file-alt"></i> <?php echo count($posts); ?> tutorials available
                    <span style="margin: 0 1rem;">•</span>
                    <i class="fas fa-users"></i> Join thousands learning <?php echo htmlspecialchars($category); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Grid -->
    <?php if (!empty($posts)): ?>
        <div class="grid animate-fade-in">
            <?php foreach($posts as $post): ?>
                <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $post['id']; ?>'" role="button" tabindex="0">
                    <div style="position: relative;">
                        <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                        <div style="position: absolute; top: 1rem; left: 1rem;">
                            <span class="category-tag" style="background: <?php echo $current_category['color']; ?>;">
                                <?php echo $post['category']; ?>
                            </span>
                        </div>
                        <?php if ($post['views'] > 10000): ?>
                        <div style="position: absolute; top: 1rem; right: 1rem; 
                                    background: var(--success-color); color: white; 
                                    padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500;">
                            <i class="fas fa-fire"></i> Popular
                        </div>
                        <?php endif; ?>
                        
                        <!-- Reading Time Badge -->
                        <div style="position: absolute; bottom: 1rem; right: 1rem; 
                                    background: rgba(0,0,0,0.7); color: white; 
                                    padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem;">
                            <i class="fas fa-clock"></i> 5 min read
                        </div>
                    </div>
                    
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                        <p><?php echo htmlspecialchars($post['description']); ?></p>
                        <div class="view-count">
                            <div>
                                <i class="fas fa-eye"></i>
                                <span><?php echo number_format($post['views']); ?> views</span>
                            </div>
                            <div>
                                <i class="fas fa-heart"></i>
                                <span><?php echo number_format($post['likes']); ?></span>
                            </div>
                            <div>
                                <i class="fas fa-calendar"></i>
                                <span><?php echo date('M j', strtotime($post['created_at'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- No Posts Found -->
        <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: var(--border-radius-lg); box-shadow: var(--shadow);">
            <div style="font-size: 4rem; margin-bottom: 2rem; color: var(--gray-400);">
                <i class="fas fa-search"></i>
            </div>
            <h2 style="font-family: 'Poppins', sans-serif; font-size: 1.75rem; margin-bottom: 1rem; color: var(--gray-900);">
                No tutorials found in this category
            </h2>
            <p style="font-size: 1.125rem; color: var(--gray-600); margin-bottom: 2rem;">
                We're working on adding more <?php echo htmlspecialchars($category); ?> content. Check back soon!
            </p>
            <a href="index.php" class="btn-primary">
                <i class="fas fa-arrow-left"></i> Browse All Tutorials
            </a>
        </div>
    <?php endif; ?>

    <!-- Related Categories -->
    <?php if(count($category_info) > 1): ?>
    <div style="margin: 4rem auto;">
        <h2 class="section-title">Explore More Categories</h2>
        <p class="section-subtitle">Discover other areas of expertise and expand your knowledge</p>
        
        <div class="grid grid-featured">
            <?php foreach($category_info as $cat_name => $cat_data): ?>
                <?php if ($cat_name !== $category): ?>
                <div class="card animate-fade-in" onclick="location.href='category.php?cat=<?php echo urlencode($cat_name); ?>'" role="button" tabindex="0">
                    <div style="padding: 3rem 2rem; text-align: center; background: <?php echo $cat_data['color']; ?>; color: white;">
                        <i class="<?php echo $cat_data['icon']; ?>" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                        <h3 style="color: white; margin: 0; font-size: 1.25rem; font-weight: 600;">
                            <?php echo $cat_name; ?>
                        </h3>
                    </div>
                    <div class="card-content">
                        <p style="margin: 0; text-align: center; color: var(--gray-600);">
                            <?php echo $cat_data['description']; ?>
                        </p>
                        <div style="text-align: center; margin-top: 1rem;">
                            <span class="btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.875rem;">
                                Explore <i class="fas fa-arrow-right" style="margin-left: 0.5rem;"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Newsletter Signup -->
    <div class="newsletter-signup animate-fade-in">
        <h3>Stay Updated with <?php echo htmlspecialchars($category); ?> Tutorials</h3>
        <p>Get the latest <?php echo htmlspecialchars($category); ?> tips and tutorials delivered to your inbox</p>
        <form class="newsletter-form" method="post" action="subscribe.php">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
            <button type="submit">
                <i class="fas fa-paper-plane"></i>
                Subscribe
            </button>
        </form>
        <small style="color: var(--gray-500); margin-top: 1rem; display: block;">
            Join 5,000+ subscribers learning <?php echo htmlspecialchars($category); ?>. No spam, unsubscribe anytime.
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
// Clean JavaScript for category pages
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
    // Observe all cards for animation
    document.querySelectorAll('.card, .newsletter-signup').forEach(el => {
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