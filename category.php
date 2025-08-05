<?php
require_once 'config.php';

// Get category from URL like category.php?cat=Windows%2011
$category = isset($_GET['cat']) ? $_GET['cat'] : '';

// For demo purposes, using sample data
// In real implementation: $stmt = $pdo->prepare("SELECT * FROM posts WHERE category = ? ORDER BY created_at DESC");
$posts = [
    [
        'id' => 1,
        'title' => '10 Windows 11 Tricks That Will Blow Your Mind',
        'description' => 'Discover hidden features that Microsoft doesn\'t want you to know about.',
        'featured_image' => 'assets/images/sample-hero.jpg',
        'category' => 'Windows 11',
        'views' => 15420,
        'likes' => 892,
        'created_at' => '2025-08-04'
    ],
    [
        'id' => 2,
        'title' => 'Fix Windows 11 Start Menu Issues',
        'description' => 'Step-by-step guide to fix common Windows 11 Start Menu problems.',
        'featured_image' => 'assets/images/sample1.jpg',
        'category' => 'Windows 11',
        'views' => 8230,
        'likes' => 456,
        'created_at' => '2025-08-03'
    ],
    [
        'id' => 3,
        'title' => 'Windows 11 Performance Optimization',
        'description' => 'Speed up your Windows 11 PC with these proven techniques.',
        'featured_image' => 'assets/images/sample2.jpg',
        'category' => 'Windows 11',
        'views' => 12450,
        'likes' => 678,
        'created_at' => '2025-08-02'
    ],
    [
        'id' => 4,
        'title' => 'Install Windows 11 Without TPM (Works 100%)',
        'description' => 'Bypass Microsoft\'s restrictions with this proven method.',
        'featured_image' => 'assets/images/sample3.jpg',
        'category' => 'Windows 11',
        'views' => 9876,
        'likes' => 543,
        'created_at' => '2025-08-01'
    ],
    [
        'id' => 5,
        'title' => 'Windows 11 Security Features Explained',
        'description' => 'Everything you need to know about Windows 11 security.',
        'featured_image' => 'assets/images/sample4.jpg',
        'category' => 'Windows 11',
        'views' => 7234,
        'likes' => 321,
        'created_at' => '2025-07-31'
    ],
    [
        'id' => 6,
        'title' => 'Customize Windows 11 Like a Pro',
        'description' => 'Advanced customization tips for Windows 11 power users.',
        'featured_image' => 'assets/images/sample5.jpg',
        'category' => 'Windows 11',
        'views' => 11567,
        'likes' => 789,
        'created_at' => '2025-07-30'
    ]
];

// Filter posts by category if specified
if ($category) {
    $posts = array_filter($posts, function($post) use ($category) {
        return $post['category'] === $category;
    });
}

// Get category info
$category_info = [
    'Windows 10' => [
        'icon' => 'fab fa-windows',
        'color' => '#0078d4',
        'description' => 'Master Windows 10 with our comprehensive tutorials and expert tips'
    ],
    'Windows 11' => [
        'icon' => 'fas fa-desktop',
        'color' => '#00bcf2',
        'description' => 'Discover the latest Windows 11 features and hidden tricks'
    ],
    'Tutorial' => [
        'icon' => 'fas fa-graduation-cap',
        'color' => '#667eea',
        'description' => 'Step-by-step tutorials to boost your tech skills'
    ],
    'Security' => [
        'icon' => 'fas fa-shield-alt',
        'color' => '#ff6b6b',
        'description' => 'Protect your computer with cybersecurity best practices'
    ],
    'Tips & Tricks' => [
        'icon' => 'fas fa-lightbulb',
        'color' => '#4ecdc4',
        'description' => 'Quick tips and productivity hacks to save you time'
    ],
    'Troubleshooting' => [
        'icon' => 'fas fa-wrench',
        'color' => '#ffa502',
        'description' => 'Fix common computer problems with our expert solutions'
    ]
];

$current_category = $category_info[$category] ?? [
    'icon' => 'fas fa-folder',
    'color' => '#667eea',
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
        <button class="nav-toggle" onclick="toggleNav()">
            <i class="fas fa-bars"></i>
        </button>
        <nav id="mainNav">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="category.php?cat=Windows 10" <?php echo ($category === 'Windows 10') ? 'class="active"' : ''; ?>>
                <i class="fab fa-windows"></i> Windows 10
            </a>
            <a href="category.php?cat=Windows 11" <?php echo ($category === 'Windows 11') ? 'class="active"' : ''; ?>>
                <i class="fas fa-desktop"></i> Windows 11
            </a>
            <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
            <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
        </nav>
    </div>
</header>

<div class="container">
    <!-- Category Header -->
    <div class="page-header">
        <div style="text-align: center; margin: 60px auto;">
            <div style="display: inline-block; width: 80px; height: 80px; border-radius: 50%; 
                        background: linear-gradient(135deg, <?php echo $current_category['color']; ?>, #764ba2); 
                        display: flex; align-items: center; justify-content: center; margin-bottom: 25px;
                        box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <i class="<?php echo $current_category['icon']; ?>" style="font-size: 2rem; color: white;"></i>
            </div>
            <h1 style="font-family: 'Poppins', sans-serif; font-size: 2.8rem; font-weight: 700; 
                       margin-bottom: 15px; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); color: white;">
                <?php echo htmlspecialchars($category); ?> Tutorials
            </h1>
            <p style="font-size: 1.2rem; opacity: 0.9; max-width: 600px; margin: 0 auto; color: white;">
                <?php echo htmlspecialchars($current_category['description']); ?>
            </p>
            <div style="margin-top: 25px; color: rgba(255,255,255,0.8); font-size: 0.95rem;">
                <i class="fas fa-file-alt"></i> <?php echo count($posts); ?> tutorials available
                <span style="margin: 0 15px;">•</span>
                <i class="fas fa-users"></i> Join thousands learning <?php echo htmlspecialchars($category); ?>
            </div>
        </div>
    </div>

    <!-- Trending Banner for Category -->
    <div class="trending-banner animate-fade-in">
        <h3>🔥 Trending in <?php echo htmlspecialchars($category); ?></h3>
        <p>The most popular <?php echo htmlspecialchars($category); ?> tutorials everyone's talking about!</p>
    </div>

    <!-- Posts Grid -->
    <?php if (!empty($posts)): ?>
        <div class="grid animate-fade-in">
            <?php foreach($posts as $post): ?>
                <div class="card animate-fade-in" onclick="location.href='post.php?id=<?php echo $post['id']; ?>'">
                    <div style="position: relative;">
                        <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                        <div style="position: absolute; top: 15px; left: 15px;">
                            <span class="category-tag" style="background: linear-gradient(135deg, <?php echo $current_category['color']; ?>, #764ba2);">
                                <?php echo $post['category']; ?>
                            </span>
                        </div>
                        <?php if ($post['views'] > 10000): ?>
                        <div style="position: absolute; top: 15px; right: 15px; 
                                    background: var(--success-color); color: white; 
                                    padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: 600;">
                            <i class="fas fa-fire"></i> HOT
                        </div>
                        <?php endif; ?>
                        
                        <!-- Reading Time Badge -->
                        <div style="position: absolute; bottom: 15px; right: 15px; 
                                    background: rgba(0,0,0,0.7); color: white; 
                                    padding: 5px 10px; border-radius: 15px; font-size: 0.8rem;">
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
        <div style="text-align: center; padding: 80px 20px; color: white;">
            <div style="font-size: 4rem; margin-bottom: 20px; opacity: 0.5;">
                <i class="fas fa-search"></i>
            </div>
            <h2 style="font-family: 'Poppins', sans-serif; font-size: 1.8rem; margin-bottom: 15px;">
                No tutorials found in this category
            </h2>
            <p style="font-size: 1.1rem; opacity: 0.8; margin-bottom: 30px;">
                We're working on adding more <?php echo htmlspecialchars($category); ?> content. Check back soon!
            </p>
            <a href="index.php" class="btn-primary" style="padding: 15px 30px; font-size: 1rem;">
                <i class="fas fa-arrow-left"></i> Browse All Tutorials
            </a>
        </div>
    <?php endif; ?>

    <!-- Related Categories -->
    <div style="margin: 60px auto;">
        <h2 class="section-title">🗂️ Explore More Categories</h2>
        <div class="grid grid-featured">
            <?php foreach($category_info as $cat_name => $cat_data): ?>
                <?php if ($cat_name !== $category): ?>
                <div class="card animate-fade-in" onclick="location.href='category.php?cat=<?php echo urlencode($cat_name); ?>'">
                    <div style="padding: 40px; text-align: center; 
                                background: linear-gradient(135deg, <?php echo $cat_data['color']; ?>, #764ba2);">
                        <i class="<?php echo $cat_data['icon']; ?>" 
                           style="font-size: 3rem; color: white; margin-bottom: 20px; display: block;"></i>
                        <h3 style="color: white; margin: 0; font-size: 1.3rem; font-weight: 600;">
                            <?php echo $cat_name; ?>
                        </h3>
                    </div>
                    <div class="card-content">
                        <p style="margin: 0; text-align: center;">
                            <?php echo $cat_data['description']; ?>
                        </p>
                        <div style="text-align: center; margin-top: 15px;">
                            <span class="btn-primary" style="padding: 8px 20px; font-size: 0.9rem;">
                                Explore →
                            </span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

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
// Enhanced JavaScript for category pages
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

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', () => {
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

// Filter and search functionality (future enhancement)
function filterPosts(difficulty) {
    console.log('Filter by difficulty:', difficulty);
    // Implementation for filtering posts
}

function sortPosts(sortBy) {
    console.log('Sort by:', sortBy);
    // Implementation for sorting posts
}
</script>

<style>
/* Category-specific active navigation styling */
nav a.active {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
    color: white !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
}

/* Enhanced card hover effects for category pages */
.card {
    position: relative;
    overflow: hidden;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s;
    z-index: 3;
}

.card:hover::before {
    left: 100%;
}
</style>

</body>
</html>