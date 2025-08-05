<?php
require_once 'config.php';

// Get post ID from URL
$post_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// For demo purposes, using sample data
// In real implementation, fetch from database using $post_id
$post = [
    'id' => $post_id,
    'title' => '10 Windows 11 Tricks That Will Blow Your Mind',
    'description' => 'Discover hidden features that Microsoft doesn\'t want you to know about. These game-changing tricks will transform how you use Windows 11.',
    'featured_image' => 'assets/images/sample-hero.jpg',
    'youtube_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
    'category' => 'Windows 11',
    'tags' => 'windows 11, tips, tricks, hidden features, productivity',
    'views' => 15420,
    'likes' => 892,
    'created_at' => '2025-08-04 10:30:00',
    'author' => 'Tech Guru',
    'reading_time' => '5 min read',
    'content' => '
        <p>Windows 11 is packed with hidden features that can dramatically improve your productivity and user experience. In this comprehensive guide, we\'ll reveal the top 10 tricks that most users don\'t know about.</p>
        
        <h2>1. Quick Settings Panel Customization</h2>
        <p>Did you know you can customize your Quick Settings panel? Right-click on any toggle in the Quick Settings to access advanced options and personalize your experience.</p>
        <img src="assets/images/sample1.jpg" alt="Quick Settings customization" style="border-radius: 8px; margin: 20px 0;">
        
        <h2>2. Snap Layouts for Maximum Productivity</h2>
        <p>Windows 11\'s Snap Layouts feature goes beyond basic window snapping. Hover over the maximize button to see all available layout options and choose the perfect arrangement for your workflow.</p>
        
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px; border-radius: 12px; color: white; margin: 25px 0;">
            <h3 style="color: white; margin-top: 0;"><i class="fas fa-lightbulb"></i> Pro Tip</h3>
            <p style="margin-bottom: 0;">Use Win + Z to quickly access Snap Layouts without using your mouse!</p>
        </div>
        
        <h2>3. Virtual Desktop Powerhouse</h2>
        <p>Create multiple virtual desktops for different projects. Press Win + Tab to access Task View and create new desktops. You can even set different wallpapers for each desktop!</p>
        
        <img src="assets/images/sample2.jpg" alt="Virtual Desktops" style="border-radius: 8px; margin: 20px 0;">
        
        <h2>4. Focus Assist for Distraction-Free Work</h2>
        <p>Focus Assist automatically silences notifications during important work sessions. You can set it to activate during certain hours or when you\'re presenting.</p>
        
        <h2>5. Voice Typing Revolution</h2>
        <p>Press Win + H to activate voice typing. Windows 11\'s improved speech recognition can understand punctuation commands and works in multiple languages.</p>
        
        <blockquote style="border-left: 4px solid #667eea; padding-left: 20px; margin: 25px 0; font-style: italic; background: #f8f9fa; padding: 20px; border-radius: 8px;">
            "These Windows 11 features have completely transformed my workflow. I\'m getting so much more done!" - Sarah, Software Developer
        </blockquote>
        
        <h2>Conclusion</h2>
        <p>These hidden Windows 11 features are just the tip of the iceberg. Microsoft continues to add new capabilities with each update, so keep exploring and experimenting with your system.</p>
        
        <p>What\'s your favorite Windows 11 trick? Let us know in the comments below!</p>
    '
];

// Sample related posts
$related_posts = [
    [
        'id' => 2,
        'title' => 'Fix Windows 11 WiFi Issues Instantly',
        'featured_image' => 'assets/images/sample2.jpg',
        'views' => 8234
    ],
    [
        'id' => 3,
        'title' => 'Speed Up Windows Boot Time by 50%',
        'featured_image' => 'assets/images/sample3.jpg',
        'views' => 12456
    ],
    [
        'id' => 4,
        'title' => '15 Hidden Windows Features You Must Know',
        'featured_image' => 'assets/images/sample4.jpg',
        'views' => 9876
    ]
];

// Sample comments
$comments = [
    [
        'id' => 1,
        'name' => 'John Smith',
        'comment' => 'Amazing tips! The Snap Layouts trick alone saved me hours of work. Thanks for sharing!',
        'created_at' => '2025-08-04 14:20:00',
        'likes' => 23
    ],
    [
        'id' => 2,
        'name' => 'Sarah Johnson',
        'comment' => 'I had no idea about the voice typing feature. This is a game-changer for my productivity!',
        'created_at' => '2025-08-04 16:45:00',
        'likes' => 18
    ]
];

// Increment view count (in real implementation)
// $pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Enhanced Meta Tags for Social Sharing -->
    <meta name="description" content="<?php echo htmlspecialchars($post['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($post['tags']); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($post['author']); ?>">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo htmlspecialchars($post['title']); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($post['description']); ?>">
    <meta property="og:image" content="<?php echo $site_url; ?>/<?php echo $post['featured_image']; ?>">
    <meta property="og:url" content="<?php echo $site_url; ?>/post.php?id=<?php echo $post['id']; ?>">
    <meta property="og:type" content="article">
    <meta property="article:author" content="<?php echo htmlspecialchars($post['author']); ?>">
    <meta property="article:published_time" content="<?php echo $post['created_at']; ?>">
    <meta property="article:section" content="<?php echo htmlspecialchars($post['category']); ?>">
    <meta property="article:tag" content="<?php echo htmlspecialchars($post['tags']); ?>">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($post['title']); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($post['description']); ?>">
    <meta name="twitter:image" content="<?php echo $site_url; ?>/<?php echo $post['featured_image']; ?>">
    
    <!-- Structured Data for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo htmlspecialchars($post['title']); ?>",
        "description": "<?php echo htmlspecialchars($post['description']); ?>",
        "image": "<?php echo $site_url; ?>/<?php echo $post['featured_image']; ?>",
        "author": {
            "@type": "Person",
            "name": "<?php echo htmlspecialchars($post['author']); ?>"
        },
        "publisher": {
            "@type": "Organization",
            "name": "<?php echo $site_name; ?>",
            "logo": {
                "@type": "ImageObject",
                "url": "<?php echo $site_url; ?>/assets/images/logo.png"
            }
        },
        "datePublished": "<?php echo $post['created_at']; ?>",
        "dateModified": "<?php echo $post['created_at']; ?>",
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "<?php echo $site_url; ?>/post.php?id=<?php echo $post['id']; ?>"
        }
    }
    </script>

    <style>
        /* Enhanced post-specific styles */
        .viral-header {
            background: linear-gradient(135deg, rgba(255, 71, 87, 0.9), rgba(55, 66, 250, 0.9));
            color: white;
            text-align: center;
            padding: 40px 20px;
            position: relative;
            overflow: hidden;
        }
        
        .viral-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255,255,255,0.1) 10px,
                rgba(255,255,255,0.1) 20px
            );
            animation: move 20s linear infinite;
        }
        
        @keyframes move {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .post-meta-enhanced {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            margin: -30px auto 30px;
            max-width: 800px;
            box-shadow: var(--shadow-hover);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            text-align: center;
            position: relative;
            z-index: 10;
        }
        
        .meta-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        
        .meta-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        
        .meta-views { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); }
        .meta-time { background: linear-gradient(135deg, var(--success-color), #26de81); }
        .meta-category { background: linear-gradient(135deg, var(--warning-color), #ff9ff3); }
        .meta-date { background: linear-gradient(135deg, #6c5ce7, #a29bfe); }
        
        .engagement-bar {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin: 30px auto;
            max-width: 800px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .engagement-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .like-btn {
            background: linear-gradient(135deg, #fd79a8, #e84393);
            color: white;
        }
        
        .share-btn {
            background: linear-gradient(135deg, #00cec9, #00b894);
            color: white;
        }
        
        .bookmark-btn {
            background: linear-gradient(135deg, #fdcb6e, #e17055);
            color: white;
        }
        
        .comment-btn {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
            color: white;
        }
        
        .engagement-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .engagement-btn.active {
            animation: pulse 0.6s;
        }
        
        .reading-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            z-index: 9999;
            transition: width 0.1s ease;
        }
        
        .viral-share-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0);
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            z-index: 10000;
            transition: var(--transition);
            max-width: 400px;
            width: 90%;
        }
        
        .viral-share-popup.active {
            transform: translate(-50%, -50%) scale(1);
        }
        
        .share-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        
        .share-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .enhanced-comments {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-top: 40px;
        }
        
        .comments-header {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 25px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        
        .comment-item {
            padding: 25px;
            border-bottom: 1px solid #f1f3f4;
            transition: var(--transition);
        }
        
        .comment-item:hover {
            background: rgba(102, 126, 234, 0.02);
        }
        
        .comment-author {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .comment-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .comment-likes {
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .comment-like-btn {
            background: none;
            border: none;
            color: var(--admin-text-light);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .comment-like-btn:hover,
        .comment-like-btn.liked {
            color: var(--primary-color);
        }
        
        .floating-social {
            position: fixed;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 100;
        }
        
        .floating-social a {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
            font-size: 1.1rem;
        }
        
        .floating-social a:hover {
            transform: scale(1.1);
        }
        
        @media (max-width: 768px) {
            .floating-social {
                display: none;
            }
            
            .post-meta-enhanced {
                grid-template-columns: repeat(2, 1fr);
                margin: -20px 20px 20px;
            }
            
            .engagement-bar {
                margin: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Reading Progress Bar -->
    <div class="reading-progress" id="readingProgress"></div>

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

    <!-- Viral Header -->
    <div class="viral-header">
        <div class="container" style="position: relative; z-index: 10;">
            <span class="category-tag" style="font-size: 1rem; margin-bottom: 15px; display: inline-block;">
                <?php echo $post['category']; ?>
            </span>
            <h1 style="font-size: 2.5rem; font-weight: 800; margin: 0 0 15px; line-height: 1.2;">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>
            <p style="font-size: 1.2rem; opacity: 0.95; max-width: 800px; margin: 0 auto;">
                <?php echo htmlspecialchars($post['description']); ?>
            </p>
        </div>
    </div>

    <!-- Enhanced Meta Information -->
    <div class="container">
        <div class="post-meta-enhanced">
            <div class="meta-item">
                <div class="meta-icon meta-views">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <div style="font-weight: 600; color: var(--text-dark);">
                        <?php echo number_format($post['views']); ?>
                    </div>
                    <small style="color: var(--text-light);">Views</small>
                </div>
            </div>
            
            <div class="meta-item">
                <div class="meta-icon meta-time">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <div style="font-weight: 600; color: var(--text-dark);">
                        <?php echo $post['reading_time']; ?>
                    </div>
                    <small style="color: var(--text-light);">Read time</small>
                </div>
            </div>
            
            <div class="meta-item">
                <div class="meta-icon meta-category">
                    <i class="fas fa-folder"></i>
                </div>
                <div>
                    <div style="font-weight: 600; color: var(--text-dark);">
                        <?php echo $post['category']; ?>
                    </div>
                    <small style="color: var(--text-light);">Category</small>
                </div>
            </div>
            
            <div class="meta-item">
                <div class="meta-icon meta-date">
                    <i class="fas fa-calendar"></i>
                </div>
                <div>
                    <div style="font-weight: 600; color: var(--text-dark);">
                        <?php echo date('M j', strtotime($post['created_at'])); ?>
                    </div>
                    <small style="color: var(--text-light);">Published</small>
                </div>
            </div>
        </div>

        <!-- Main Post Container -->
        <div class="post-container">
            <!-- Featured Video or Image -->
            <?php if(!empty($post['youtube_url'])): ?>
                <iframe width="100%" height="400" src="<?php echo $post['youtube_url']; ?>" 
                        frameborder="0" allowfullscreen style="border-radius: var(--border-radius); margin-bottom: 30px;"></iframe>
            <?php else: ?>
                <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" 
                     style="width: 100%; border-radius: var(--border-radius); margin-bottom: 30px;">
            <?php endif; ?>

            <!-- Post Content -->
            <div class="post-content" id="postContent">
                <?php echo $post['content']; ?>
            </div>

            <!-- Tags -->
            <?php if(!empty($post['tags'])): ?>
            <div style="margin: 40px 0; padding: 25px; background: var(--light-gray); border-radius: var(--border-radius);">
                <h4 style="margin: 0 0 15px; color: var(--text-dark);"><i class="fas fa-tags"></i> Tags</h4>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <?php foreach(explode(',', $post['tags']) as $tag): ?>
                    <span class="category-tag" style="font-size: 0.85rem;">
                        #<?php echo trim($tag); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Engagement Bar -->
        <div class="engagement-bar">
            <button class="engagement-btn like-btn" onclick="toggleLike()" id="likeBtn">
                <i class="fas fa-heart"></i>
                <span id="likeCount"><?php echo number_format($post['likes']); ?></span>
            </button>
            
            <button class="engagement-btn share-btn" onclick="openSharePopup()">
                <i class="fas fa-share-alt"></i>
                Share
            </button>
            
            <button class="engagement-btn bookmark-btn" onclick="toggleBookmark()" id="bookmarkBtn">
                <i class="fas fa-bookmark"></i>
                Save
            </button>
            
            <a href="#comments" class="engagement-btn comment-btn">
                <i class="fas fa-comments"></i>
                Comment
            </a>
        </div>

        <!-- Related Posts -->
        <div class="related-posts">
            <h3>🔥 More Viral Content</h3>
            <div class="related-grid">
                <?php foreach($related_posts as $related): ?>
                    <div class="card" onclick="location.href='post.php?id=<?php echo $related['id']; ?>'">
                        <img src="<?php echo $related['featured_image']; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                            <div class="view-count">
                                <i class="fas fa-eye"></i>
                                <span><?php echo number_format($related['views']); ?> views</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Enhanced Comments Section -->
        <div class="enhanced-comments" id="comments">
            <div class="comments-header">
                <h3><i class="fas fa-comments"></i> Comments (<?php echo count($comments); ?>)</h3>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Join the conversation and share your thoughts!
                </p>
            </div>

            <!-- Comment Form -->
            <div style="padding: 25px; background: linear-gradient(135deg, rgba(255, 71, 87, 0.05), rgba(55, 66, 250, 0.05));">
                <form class="comment-form" method="POST" action="">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                        <input type="text" name="name" placeholder="Your Name" required>
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <textarea name="comment" placeholder="Share your thoughts... Be respectful and constructive!" required rows="4"></textarea>
                    <button type="submit" style="margin-top: 15px;">
                        <i class="fas fa-paper-plane"></i>
                        Post Comment
                    </button>
                </form>
            </div>

            <!-- Comments List -->
            <div>
                <?php foreach($comments as $comment): ?>
                <div class="comment-item">
                    <div class="comment-author">
                        <div class="comment-avatar">
                            <?php echo strtoupper(substr($comment['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <div style="font-weight: 600; color: var(--admin-text);">
                                <?php echo htmlspecialchars($comment['name']); ?>
                            </div>
                            <small style="color: var(--admin-text-light);">
                                <?php echo date('M j, Y \a\t g:i A', strtotime($comment['created_at'])); ?>
                            </small>
                        </div>
                    </div>
                    <p style="color: var(--admin-text); line-height: 1.6; margin: 0;">
                        <?php echo htmlspecialchars($comment['comment']); ?>
                    </p>
                    <div class="comment-likes">
                        <button class="comment-like-btn" onclick="likeComment(<?php echo $comment['id']; ?>)">
                            <i class="fas fa-thumbs-up"></i>
                            <span><?php echo $comment['likes']; ?></span>
                        </button>
                        <button class="comment-like-btn" onclick="replyToComment(<?php echo $comment['id']; ?>)">
                            <i class="fas fa-reply"></i>
                            Reply
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Floating Social Buttons -->
    <div class="floating-social">
        <a href="#" onclick="shareToFacebook()" style="background: #3b5998;" title="Share on Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" onclick="shareToTwitter()" style="background: #1da1f2;" title="Share on Twitter">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="#" onclick="shareToLinkedIn()" style="background: #0077b5;" title="Share on LinkedIn">
            <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="#" onclick="copyLink()" style="background: #666;" title="Copy Link">
            <i class="fas fa-link"></i>
        </a>
    </div>

    <!-- Share Popup -->
    <div class="share-overlay" id="shareOverlay" onclick="closeSharePopup()"></div>
    <div class="viral-share-popup" id="sharePopup">
        <h3 style="margin: 0 0 20px; text-align: center;">
            <i class="fas fa-share-alt"></i> Share This Amazing Post
        </h3>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            <button class="engagement-btn" style="background: #3b5998;" onclick="shareToFacebook()">
                <i class="fab fa-facebook-f"></i> Facebook
            </button>
            <button class="engagement-btn" style="background: #1da1f2;" onclick="shareToTwitter()">
                <i class="fab fa-twitter"></i> Twitter
            </button>
            <button class="engagement-btn" style="background: #0077b5;" onclick="shareToLinkedIn()">
                <i class="fab fa-linkedin-in"></i> LinkedIn
            </button>
            <button class="engagement-btn" style="background: #25D366;" onclick="shareToWhatsApp()">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </button>
        </div>
        <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; text-align: center;">
            <input type="text" value="<?php echo $site_url; ?>/post.php?id=<?php echo $post['id']; ?>" 
                   id="shareUrl" readonly style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            <button onclick="copyLink()" style="margin-top: 10px; width: 100%;">
                <i class="fas fa-copy"></i> Copy Link
            </button>
        </div>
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
            </div>
        </div>
    </footer>

    <script>
    // Enhanced Post JavaScript
    let liked = false;
    let bookmarked = false;

    // Reading progress
    function updateReadingProgress() {
        const post = document.getElementById('postContent');
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.scrollHeight - window.innerHeight;
        const scrollPercent = (scrollTop / docHeight) * 100;
        
        document.getElementById('readingProgress').style.width = scrollPercent + '%';
    }

    // Toggle like
    function toggleLike() {
        const likeBtn = document.getElementById('likeBtn');
        const likeCount = document.getElementById('likeCount');
        const currentCount = parseInt(likeCount.textContent.replace(/,/g, ''));
        
        liked = !liked;
        likeCount.textContent = (currentCount + (liked ? 1 : -1)).toLocaleString();
        likeBtn.classList.toggle('active');
        
        if (liked) {
            likeBtn.style.background = 'linear-gradient(135deg, #e74c3c, #c0392b)';
        } else {
            likeBtn.style.background = 'linear-gradient(135deg, #fd79a8, #e84393)';
        }
    }

    // Toggle bookmark
    function toggleBookmark() {
        const bookmarkBtn = document.getElementById('bookmarkBtn');
        bookmarked = !bookmarked;
        bookmarkBtn.classList.toggle('active');
        
        if (bookmarked) {
            bookmarkBtn.style.background = 'linear-gradient(135deg, #f39c12, #e67e22)';
            showNotification('Post saved to your bookmarks!');
        } else {
            bookmarkBtn.style.background = 'linear-gradient(135deg, #fdcb6e, #e17055)';
            showNotification('Post removed from bookmarks!');
        }
    }

    // Share functions
    function openSharePopup() {
        document.getElementById('shareOverlay').classList.add('active');
        document.getElementById('sharePopup').classList.add('active');
    }

    function closeSharePopup() {
        document.getElementById('shareOverlay').classList.remove('active');
        document.getElementById('sharePopup').classList.remove('active');
    }

    function shareToFacebook() {
        const url = encodeURIComponent(window.location.href);
        window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
        closeSharePopup();
    }

    function shareToTwitter() {
        const text = encodeURIComponent('<?php echo addslashes($post['title']); ?>');
        const url = encodeURIComponent(window.location.href);
        window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank', 'width=600,height=400');
        closeSharePopup();
    }

    function shareToLinkedIn() {
        const url = encodeURIComponent(window.location.href);
        window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
        closeSharePopup();
    }

    function shareToWhatsApp() {
        const text = encodeURIComponent('<?php echo addslashes($post['title']); ?> ' + window.location.href);
        window.open(`https://api.whatsapp.com/send?text=${text}`, '_blank');
        closeSharePopup();
    }

    function copyLink() {
        const shareUrl = document.getElementById('shareUrl');
        shareUrl.select();
        shareUrl.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(shareUrl.value).then(() => {
            showNotification('Link copied to clipboard!');
            closeSharePopup();
        });
    }

    // Comment functions
    function likeComment(commentId) {
        // Implement comment liking
        showNotification('Comment liked!');
    }

    function replyToComment(commentId) {
        // Implement reply functionality
        showNotification('Reply feature coming soon!');
    }

    // Utility functions
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--success-color);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            z-index: 10001;
            box-shadow: var(--shadow);
            font-weight: 600;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    function toggleNav() {
        const nav = document.getElementById('mainNav');
        nav.classList.toggle('active');
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Update reading progress on scroll
        window.addEventListener('scroll', updateReadingProgress);
        
        // Close share popup on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSharePopup();
            }
        });
        
        // Add smooth scrolling to anchor links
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
    });
    </script>
</body>
</html>