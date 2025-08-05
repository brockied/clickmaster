<?php
require_once 'config.php';

// Example: Normally we'd fetch from DB using $_GET['id']
$post = [
    'title' => 'How to Fix Windows 11 Start Menu',
    'description' => 'Step-by-step guide to fix common Windows 11 Start Menu problems.',
    'featured_image' => 'assets/images/sample-hero.jpg',
    'youtube_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
    'content' => '
        <p>The Windows 11 Start Menu sometimes stops working due to updates or corrupted files.</p>
        <h3>Step 1: Restart Explorer</h3>
        <p>Open Task Manager, find Windows Explorer, right-click and select Restart.</p>
        <img src="assets/images/sample1.jpg" alt="Restart Explorer">
        <h3>Step 2: Check for Updates</h3>
        <p>Go to Settings > Update & Security and check for any pending updates.</p>
    '
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['title']; ?> - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .post-container { max-width: 900px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 8px; }
        .post-container img { max-width: 100%; border-radius: 5px; margin: 15px 0; }
        .share-buttons { display: flex; gap: 10px; margin: 15px 0; flex-wrap: wrap; }
        .share-buttons a { display: inline-block; padding: 10px 15px; border-radius: 5px; color: #fff; text-decoration: none; font-weight: 600; }
        .share-facebook { background: #3b5998; }
        .share-twitter { background: #000000; }
        .share-linkedin { background: #0077b5; }
        .share-whatsapp { background: #25D366; }
        .share-copy { background: #666; }
        .related-posts { margin-top: 40px; }
        .related-posts h3 { margin-bottom: 20px; }
        .related-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
        .comment-box { margin-top: 40px; background: #f1f1f1; padding: 20px; border-radius: 8px; }
        .comment-box input, .comment-box textarea { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc; }
        .comment-box button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<header>
    <h1><?php echo $site_name; ?></h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="#">Windows 10</a>
        <a href="#">Windows 11</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
    </nav>
</header>

<div class="post-container">

    <!-- Featured Image or Video -->
    <?php if(!empty($post['youtube_url'])): ?>
        <iframe width="100%" height="400" src="<?php echo $post['youtube_url']; ?>" frameborder="0" allowfullscreen></iframe>
    <?php else: ?>
        <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo $post['title']; ?>">
    <?php endif; ?>

    <h1><?php echo $post['title']; ?></h1>
    <p><?php echo $post['description']; ?></p>

    <!-- Top Share Buttons -->
    <div class="share-buttons">
        <a class="share-facebook" href="#" target="_blank"><i class="fab fa-facebook-f"></i> Share</a>
        <a class="share-twitter" href="#" target="_blank"><i class="fab fa-twitter"></i> Tweet</a>
        <a class="share-linkedin" href="#" target="_blank"><i class="fab fa-linkedin-in"></i> Share</a>
        <a class="share-whatsapp" href="#" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        <a class="share-copy" href="#" onclick="copyLink(event)"><i class="fas fa-link"></i> Copy Link</a>
    </div>

    <!-- Post Content -->
    <div class="post-content">
        <?php echo $post['content']; ?>
    </div>

    <!-- Bottom Share Buttons -->
    <div class="share-buttons">
        <a class="share-facebook" href="#" target="_blank"><i class="fab fa-facebook-f"></i> Share</a>
        <a class="share-twitter" href="#" target="_blank"><i class="fab fa-twitter"></i> Tweet</a>
        <a class="share-linkedin" href="#" target="_blank"><i class="fab fa-linkedin-in"></i> Share</a>
        <a class="share-whatsapp" href="#" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
        <a class="share-copy" href="#" onclick="copyLink(event)"><i class="fas fa-link"></i> Copy Link</a>
    </div>

    <!-- Related Posts -->
    <div class="related-posts">
        <h3>Related Posts</h3>
        <div class="related-grid">
            <div class="card">
                <img src="assets/images/sample2.jpg" alt="">
                <div class="card-content">
                    <h3>Fix Windows 11 WiFi Issues</h3>
                </div>
            </div>
            <div class="card">
                <img src="assets/images/sample3.jpg" alt="">
                <div class="card-content">
                    <h3>Speed Up Windows Boot</h3>
                </div>
            </div>
            <div class="card">
                <img src="assets/images/sample4.jpg" alt="">
                <div class="card-content">
                    <h3>10 Hidden Windows Features</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div class="comment-box">
        <h3>Leave a Comment</h3>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Your Name" required>
            <textarea name="comment" placeholder="Your Comment" required></textarea>
            <!-- reCAPTCHA will be integrated later -->
            <button type="submit">Submit Comment</button>
        </form>
    </div>

</div>

<script>
function copyLink(e){
    e.preventDefault();
    navigator.clipboard.writeText(window.location.href).then(() => {
        alert("Post link copied!");
    });
}
</script>

</body>
</html>
