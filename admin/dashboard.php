<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

// Example stats
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$total_subscribers = $pdo->query("SELECT COUNT(*) FROM subscribers")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <script src="assets/js/admin.js" defer></script>
</head>
<body>
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_post.php">Add Post</a>
        <a href="posts.php">Manage Posts</a>
        <a href="comments.php">Comments</a>
        <a href="newsletter.php">Newsletter</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Dashboard</h1>
        <div class="stats">
            <div class="card">Total Posts: <?php echo $total_posts; ?></div>
            <div class="card">Comments: <?php echo $total_comments; ?></div>
            <div class="card">Subscribers: <?php echo $total_subscribers; ?></div>
        </div>
    </div>
</body>
</html>
