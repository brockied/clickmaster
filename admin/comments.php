<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

// Approve comment
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $pdo->prepare("UPDATE comments SET approved=1 WHERE id=?")->execute([$id]);
    header("Location: comments.php");
    exit;
}

// Delete comment
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
    header("Location: comments.php");
    exit;
}

// Fetch all comments with post title
$stmt = $pdo->query("
    SELECT c.*, p.title AS post_title 
    FROM comments c
    JOIN posts p ON c.post_id = p.id
    ORDER BY c.created_at DESC
");
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Comments - Admin</title>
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
        <h1>Manage Comments</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Post</th>
                <th>Name</th>
                <th>Comment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php foreach($comments as $c): ?>
            <tr>
                <td><?php echo $c['id']; ?></td>
                <td><?php echo htmlspecialchars($c['post_title']); ?></td>
                <td><?php echo htmlspecialchars($c['name']); ?></td>
                <td><?php echo htmlspecialchars($c['comment']); ?></td>
                <td><?php echo $c['approved'] ? 'Approved' : 'Pending'; ?></td>
                <td><?php echo date("Y-m-d", strtotime($c['created_at'])); ?></td>
                <td class="actions">
                    <?php if(!$c['approved']): ?>
                        <a class="approve-btn" href="comments.php?approve=<?php echo $c['id']; ?>">Approve</a>
                    <?php endif; ?>
                    <a class="delete-btn" href="javascript:void(0);" onclick="confirmDelete('comments.php?delete=<?php echo $c['id']; ?>')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
