<?php
require_once 'config.php';
require_once 'track_visit.php';

// Get post ID from URL
$post_id = isset($_GET['id']) ? intval($_GET['id']) : 1;

// Handle comment submission
$comment_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $comment = trim($_POST['comment']);
    $parent_id = isset($_POST['parent_id']) ? intval($_POST['parent_id']) : 0;
    
    if (!empty($name) && !empty($email) && !empty($comment)) {
        try {
            // Insert comment into database
            $stmt = $pdo->prepare("INSERT INTO comments (post_id, parent_id, name, email, comment, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([$post_id, $parent_id, $name, $email, $comment]);
            
            $comment_message = "Thank you! Your comment has been submitted and is awaiting moderation.";
        } catch (PDOException $e) {
            $comment_message = "Error submitting comment. Please try again.";
        }
    } else {
        $comment_message = "Please fill in all required fields.";
    }
}

// Get real post from database
$post = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND status = 'published'");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$post) {
        // Redirect to 404 or homepage if post not found
        header("Location: index.php");
        exit;
    }
    
    // Increment view count
    $stmt = $pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
    $stmt->execute([$post_id]);
    
    // Ensure all required fields exist with defaults
    $post = array_merge([
        'id' => $post_id,
        'title' => 'Untitled',
        'description' => '',
        'featured_image' => 'assets/images/sample-hero.jpg',
        'youtube_url' => '',
        'category' => 'General',
        'tags' => '',
        'views' => 0,
        'likes' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'author' => 'Admin',
        'reading_time' => '5 min read',
        'content' => '<p>Content not available.</p>'
    ], $post);
    
} catch (PDOException $e) {
    // Fall back to demo data if database error
    $post = [
        'id' => $post_id,
        'title' => 'Sample Post Title',
        'description' => 'This is a sample post. Please check your database connection.',
        'featured_image' => 'assets/images/sample-hero.jpg',
        'youtube_url' => '',
        'category' => 'Sample',
        'tags' => 'sample, demo',
        'views' => 1,
        'likes' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'author' => 'Admin',
        'reading_time' => '1 min read',
        'content' => '<p>This is sample content. Please create posts in your admin panel to see real content here.</p>'
    ];
}

// Get real comments from database
$comments = [];
try {
// Get all approved comments for this post
$stmt = $pdo->prepare("
    SELECT c.*, 
           (SELECT COUNT(*) FROM comments r WHERE r.parent_id = c.id AND r.status = 'approved') as reply_count
    FROM comments c 
    WHERE c.post_id = ? 
    AND c.status = 'approved' 
    AND (c.parent_id = 0 OR c.parent_id IS NULL)
    ORDER BY c.created_at DESC
");
    $stmt->execute([$post_id]);
    $parent_comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get replies for each parent comment
    foreach ($parent_comments as &$comment) {
        $stmt = $pdo->prepare("
            SELECT * FROM comments 
            WHERE post_id = ? AND parent_id = ? AND status = 'approved'
            ORDER BY created_at ASC
        ");
        $stmt->execute([$post_id, $comment['id']]);
        $comment['replies'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Ensure comments have default values for missing columns
        $comment = array_merge([
            'likes' => 0,
            'is_author' => false
        ], $comment);
        
        // Set defaults for replies too
        foreach ($comment['replies'] as &$reply) {
            $reply = array_merge([
                'likes' => 0,
                'is_author' => false
            ], $reply);
        }
    }
    
    $comments = $parent_comments;
    
} catch (PDOException $e) {
    // Use empty array if database error
    $comments = [];
}

// Get related posts from same category
$related_posts = [];
try {
    $stmt = $pdo->prepare("
        SELECT id, title, featured_image, views 
        FROM posts 
        WHERE category = ? AND id != ? AND status = 'published'
        ORDER BY views DESC, created_at DESC 
        LIMIT 3
    ");
    $stmt->execute([$post['category'], $post_id]);
    $related_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // If not enough related posts in same category, get from other categories
    if (count($related_posts) < 3) {
        $stmt = $pdo->prepare("
            SELECT id, title, featured_image, views 
            FROM posts 
            WHERE id != ? AND status = 'published'
            ORDER BY views DESC, created_at DESC 
            LIMIT 3
        ");
        $stmt->execute([$post_id]);
        $related_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Ensure related posts have default values
    foreach ($related_posts as &$related) {
        $related = array_merge([
            'featured_image' => 'assets/images/sample-hero.jpg',
            'views' => 0
        ], $related);
    }
    
} catch (PDOException $e) {
    $related_posts = [];
}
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
                <i class="fab fa-windows"></i>
                <span>Windows 10</span>
            </a>
            <a href="category.php?cat=Windows 11" class="active">
                <i class="fas fa-desktop"></i>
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
    <!-- Post Header -->
    <div class="page-header">
        <div style="max-width: 800px; margin: 0 auto;">
            <span class="category-tag" style="margin-bottom: 1rem; display: inline-block;">
                <?php echo $post['category']; ?>
            </span>
            <h1><?php echo htmlspecialchars($post['title']); ?></h1>
            <p><?php echo htmlspecialchars($post['description']); ?></p>
            
            <!-- Post Meta -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 2rem; margin-top: 1.5rem; flex-wrap: wrap; font-size: 0.875rem; color: var(--gray-600);">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-user"></i>
                    <span><?php echo htmlspecialchars($post['author']); ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-calendar"></i>
                    <span><?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-clock"></i>
                    <span><?php echo $post['reading_time']; ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-eye"></i>
                    <span><?php echo number_format($post['views']); ?> views</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Post Container -->
    <div class="post-container">
        <!-- Featured Image or Video -->
        <?php if(!empty($post['youtube_url'])): ?>
            <iframe width="100%" height="400" src="<?php echo $post['youtube_url']; ?>" 
                    frameborder="0" allowfullscreen style="border-radius: var(--border-radius); margin-bottom: 2rem;"></iframe>
        <?php else: ?>
            <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" 
                 style="width: 100%; border-radius: var(--border-radius); margin-bottom: 2rem;">
        <?php endif; ?>

        <!-- Post Content with Proper Spacing -->
        <div class="post-content" id="postContent">
            <?php echo $post['content']; ?>
        </div>

        <!-- Tags -->
        <?php if(!empty($post['tags'])): ?>
        <div style="margin: 2rem 0; padding: 1.5rem; background: var(--gray-50); border-radius: var(--border-radius); border: 1px solid var(--gray-200);">
            <h4 style="margin: 0 0 1rem; color: var(--gray-900);"><i class="fas fa-tags"></i> Tags</h4>
            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                <?php foreach(explode(',', $post['tags']) as $tag): ?>
                <span style="background: var(--gray-200); color: var(--gray-700); padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem;">
                    #<?php echo trim($tag); ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Engagement Bar -->
    <div class="engagement-bar">
        <button class="engagement-btn" onclick="toggleLike()" id="likeBtn">
            <i class="fas fa-heart"></i>
            <span id="likeCount"><?php echo number_format($post['likes']); ?></span>
        </button>
        
        <button class="engagement-btn" onclick="openSharePopup()">
            <i class="fas fa-share-alt"></i>
            <span>Share</span>
        </button>
        
        <button class="engagement-btn" onclick="toggleBookmark()" id="bookmarkBtn">
            <i class="fas fa-bookmark"></i>
            <span>Save</span>
        </button>
        
        <a href="#comments" class="engagement-btn">
            <i class="fas fa-comments"></i>
            <span>Comment</span>
        </a>
    </div>

    <!-- Related Posts -->
    <?php if(!empty($related_posts)): ?>
    <div style="margin: 3rem auto;">
        <h3 style="font-family: 'Poppins', sans-serif; font-size: 1.5rem; font-weight: 600; text-align: center; margin-bottom: 2rem; color: var(--gray-900);">
            Related Articles
        </h3>
        <div class="grid">
            <?php foreach($related_posts as $related): ?>
                <div class="card" onclick="location.href='post.php?id=<?php echo $related['id']; ?>'" role="button" tabindex="0">
                    <img src="<?php echo $related['featured_image']; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($related['title']); ?></h3>
                        <div class="view-count">
                            <div>
                                <i class="fas fa-eye"></i>
                                <span><?php echo number_format($related['views']); ?> views</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Enhanced Comments Section -->
    <div class="comments-section" id="comments">
        <div class="comments-header">
            <h3><i class="fas fa-comments"></i> Comments (<?php echo count($comments); ?>)</h3>
            <p style="margin: 0.5rem 0 0; color: var(--gray-600); font-size: 0.875rem;">
                Join the discussion and share your thoughts below
            </p>
        </div>

        <!-- Comment Form -->
        <div class="comment-form">
            <h4 style="margin: 0 0 1rem; color: var(--gray-900);">Leave a Comment</h4>
            <?php if($comment_message): ?>
            <div style="background: var(--success-color); color: white; padding: 0.75rem 1rem; border-radius: var(--border-radius); margin-bottom: 1rem; font-size: 0.875rem;">
                <?php echo htmlspecialchars($comment_message); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                <input type="hidden" name="parent_id" value="0">
                <div class="form-row">
                    <input type="text" name="name" placeholder="Your Name *" required>
                    <input type="email" name="email" placeholder="Your Email *" required>
                </div>
                <input type="url" name="website" placeholder="Your Website (Optional)" style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); font-size: 1rem; margin-bottom: 1rem;">
                <textarea name="comment" placeholder="Share your thoughts... Be respectful and constructive!" required rows="4"></textarea>
                <div style="display: flex; align-items: center; gap: 1rem; margin-top: 1rem;">
                    <button type="submit" name="submit_comment">
                        <i class="fas fa-paper-plane"></i>
                        Post Comment
                    </button>
                    <small style="color: var(--gray-500);">
                        Your comment will be reviewed before publication.
                    </small>
                </div>
            </form>
        </div>

        <!-- Comments List -->
        <div style="padding: 0;">
            <?php if(empty($comments)): ?>
            <div style="padding: 2rem; text-align: center; color: var(--gray-500);">
                <i class="fas fa-comment-slash" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                <p>No comments yet. Be the first to share your thoughts!</p>
            </div>
            <?php else: ?>
            <?php foreach($comments as $comment): ?>
            <div class="comment" id="comment-<?php echo $comment['id']; ?>">
                <div class="comment-header">
                    <div class="comment-avatar">
                        <?php echo strtoupper(substr($comment['name'], 0, 1)); ?>
                    </div>
                    <div>
                        <div class="comment-author">
                            <?php echo htmlspecialchars($comment['name']); ?>
                            <?php if(isset($comment['is_author']) && $comment['is_author']): ?>
                            <span style="background: var(--primary-color); color: white; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.625rem; margin-left: 0.5rem;">AUTHOR</span>
                            <?php endif; ?>
                        </div>
                        <div class="comment-date">
                            <?php echo date('M j, Y \a\t g:i A', strtotime($comment['created_at'])); ?>
                        </div>
                    </div>
                </div>
                <div class="comment-content">
                    <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
                </div>
                <div class="comment-actions">
                    <button class="comment-action" onclick="likeComment(<?php echo $comment['id']; ?>)">
                        <i class="fas fa-thumbs-up"></i>
                        <span><?php echo $comment['likes']; ?></span>
                    </button>
                    <button class="comment-action" onclick="replyToComment(<?php echo $comment['id']; ?>, '<?php echo htmlspecialchars($comment['name']); ?>')">
                        <i class="fas fa-reply"></i>
                        Reply
                    </button>
                </div>

                <!-- Nested Replies -->
                <?php if(isset($comment['replies']) && !empty($comment['replies'])): ?>
                <div style="margin-top: 1rem;">
                    <?php foreach($comment['replies'] as $reply): ?>
                    <div class="comment reply" id="comment-<?php echo $reply['id']; ?>">
                        <div class="comment-header">
                            <div class="comment-avatar">
                                <?php echo strtoupper(substr($reply['name'], 0, 1)); ?>
                            </div>
                            <div>
                                <div class="comment-author">
                                    <?php echo htmlspecialchars($reply['name']); ?>
                                    <?php if(isset($reply['is_author']) && $reply['is_author']): ?>
                                    <span style="background: var(--primary-color); color: white; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.625rem; margin-left: 0.5rem;">AUTHOR</span>
                                    <?php endif; ?>
                                </div>
                                <div class="comment-date">
                                    <?php echo date('M j, Y \a\t g:i A', strtotime($reply['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                        <div class="comment-content">
                            <?php echo nl2br(htmlspecialchars($reply['comment'])); ?>
                        </div>
                        <div class="comment-actions">
                            <button class="comment-action" onclick="likeComment(<?php echo $reply['id']; ?>)">
                                <i class="fas fa-thumbs-up"></i>
                                <span><?php echo $reply['likes']; ?></span>
                            </button>
                            <button class="comment-action" onclick="replyToComment(<?php echo $reply['id']; ?>, '<?php echo htmlspecialchars($reply['name']); ?>')">
                                <i class="fas fa-reply"></i>
                                Reply
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Share Modal -->
<div class="modal-overlay" id="shareModal" onclick="closeShareModal()">
    <div class="modal" onclick="event.stopPropagation()" style="max-width: 400px;">
        <div class="modal-header">
            <h3>Share This Article</h3>
            <button class="modal-close" onclick="closeShareModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <button class="btn-primary" onclick="shareToFacebook()" style="justify-content: center;">
                    <i class="fab fa-facebook-f"></i> Facebook
                </button>
                <button class="btn-primary" onclick="shareToTwitter()" style="justify-content: center;">
                    <i class="fab fa-twitter"></i> Twitter
                </button>
                <button class="btn-primary" onclick="shareToLinkedIn()" style="justify-content: center;">
                    <i class="fab fa-linkedin-in"></i> LinkedIn
                </button>
                <button class="btn-primary" onclick="shareToWhatsApp()" style="justify-content: center;">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </button>
            </div>
            <div style="margin-top: 1rem; padding: 1rem; background: var(--gray-50); border-radius: var(--border-radius);">
                <label style="font-size: 0.875rem; color: var(--gray-600); margin-bottom: 0.5rem; display: block;">Copy Link:</label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" value="<?php echo $site_url; ?>/post.php?id=<?php echo $post['id']; ?>" 
                           id="shareUrl" readonly style="flex: 1; font-size: 0.875rem;">
                    <button onclick="copyLink()" class="btn-primary" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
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

<!-- Floating Back to Top -->
<div class="floating-actions">
    <a href="#top" class="fab" title="Back to Top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </a>
</div>

<script>
// Enhanced Post JavaScript
let liked = false;
let bookmarked = false;

function toggleNav() {
    const nav = document.getElementById('mainNav');
    nav.classList.toggle('active');
}

// Toggle like
function toggleLike() {
    const likeBtn = document.getElementById('likeBtn');
    const likeCount = document.getElementById('likeCount');
    const currentCount = parseInt(likeCount.textContent.replace(/,/g, ''));
    
    liked = !liked;
    likeCount.textContent = (currentCount + (liked ? 1 : -1)).toLocaleString();
    
    if (liked) {
        likeBtn.classList.add('liked');
    } else {
        likeBtn.classList.remove('liked');
    }
}

// Toggle bookmark
function toggleBookmark() {
    const bookmarkBtn = document.getElementById('bookmarkBtn');
    bookmarked = !bookmarked;
    
    if (bookmarked) {
        bookmarkBtn.classList.add('saved');
        showNotification('Article saved!');
    } else {
        bookmarkBtn.classList.remove('saved');
        showNotification('Article removed from saved!');
    }
}

// Share functions
function openSharePopup() {
    document.getElementById('shareModal').style.display = 'flex';
}

function closeShareModal() {
    document.getElementById('shareModal').style.display = 'none';
}

function shareToFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
    closeShareModal();
}

function shareToTwitter() {
    const text = encodeURIComponent('<?php echo addslashes($post['title']); ?>');
    const url = encodeURIComponent(window.location.href);
    window.open(`https://twitter.com/intent/tweet?text=${text}&url=${url}`, '_blank', 'width=600,height=400');
    closeShareModal();
}

function shareToLinkedIn() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${url}`, '_blank', 'width=600,height=400');
    closeShareModal();
}

function shareToWhatsApp() {
    const text = encodeURIComponent('<?php echo addslashes($post['title']); ?> ' + window.location.href);
    window.open(`https://api.whatsapp.com/send?text=${text}`, '_blank');
    closeShareModal();
}

function copyLink() {
    const shareUrl = document.getElementById('shareUrl');
    shareUrl.select();
    shareUrl.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(shareUrl.value).then(() => {
        showNotification('Link copied to clipboard!');
    });
}

// Comment functions
function likeComment(commentId) {
    // In real implementation, send AJAX request to like comment
    showNotification('Comment liked!');
}

function replyToComment(commentId, authorName) {
    // Remove any existing reply forms
    const existingReplyForms = document.querySelectorAll('.reply-form-container');
    existingReplyForms.forEach(form => form.remove());
    
    // Find the comment element
    const commentElement = document.getElementById(`comment-${commentId}`);
    if (!commentElement) return;
    
    // Create reply form HTML
    const replyFormHTML = `
        <div class="reply-form-container" style="margin-top: 1rem; padding: 1rem; background: var(--gray-50); border-radius: var(--border-radius); border-left: 3px solid var(--primary-color);">
            <h5 style="margin: 0 0 1rem; color: var(--gray-900);">
                <i class="fas fa-reply"></i> Replying to ${authorName}
            </h5>
            <form method="POST" action="">
                <input type="hidden" name="parent_id" value="${commentId}">
                <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <input type="text" name="name" placeholder="Your Name *" required style="padding: 0.5rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius);">
                    <input type="email" name="email" placeholder="Your Email *" required style="padding: 0.5rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius);">
                </div>
                <textarea name="comment" placeholder="Write your reply..." required rows="3" style="width: 100%; padding: 0.5rem; border: 1px solid var(--gray-300); border-radius: var(--border-radius); resize: vertical; font-family: inherit; margin-bottom: 1rem;"></textarea>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" name="submit_comment" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        <i class="fas fa-paper-plane"></i> Post Reply
                    </button>
                    <button type="button" onclick="cancelReply()" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem; background: var(--gray-500); color: white; border: none; border-radius: var(--border-radius);">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>
            </form>
        </div>
    `;
    
    // Insert reply form after the comment
    commentElement.insertAdjacentHTML('afterend', replyFormHTML);
    
    // Focus on the reply textarea
    const replyTextarea = commentElement.nextElementSibling.querySelector('textarea');
    if (replyTextarea) {
        replyTextarea.focus();
        // Scroll to the reply form
        replyTextarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function cancelReply() {
    const replyForms = document.querySelectorAll('.reply-form-container');
    replyForms.forEach(form => form.remove());
}

// Utility functions
function showNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        background: var(--success-color);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: var(--border-radius);
        z-index: 10001;
        box-shadow: var(--shadow-lg);
        font-weight: 500;
        font-size: 0.875rem;
    `;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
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

// Close mobile nav when clicking outside
document.addEventListener('click', (e) => {
    const nav = document.getElementById('mainNav');
    const toggle = document.querySelector('.nav-toggle');
    
    if (nav.classList.contains('active') && !nav.contains(e.target) && !toggle.contains(e.target)) {
        nav.classList.remove('active');
    }
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeShareModal();
    }
});
</script>

</body>
</html>