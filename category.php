<?php
require_once 'config.php';

// Get category from URL like category.php?cat=Windows%2011
$category = isset($_GET['cat']) ? $_GET['cat'] : '';

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = ? ORDER BY created_at DESC");
$stmt->execute([$category]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category); ?> - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<header>
    <h1><?php echo $site_name; ?></h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="category.php?cat=Windows 10">Windows 10</a>
        <a href="category.php?cat=Windows 11">Windows 11</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<h2 class="section-title"><?php echo htmlspecialchars($category); ?> Tutorials</h2>
<div class="grid">
    <?php foreach($posts as $post): ?>
        <div class="card">
            <a href="post.php?id=<?php echo $post['id']; ?>">
                <img src="<?php echo $post['featured_image']; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
            </a>
            <div class="card-content">
                <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                <p><?php echo htmlspecialchars($post['description']); ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if(empty($posts)): ?>
        <p style="grid-column:1/-1; text-align:center;">No posts found in this category.</p>
    <?php endif; ?>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
</footer>

</body>
</html>
