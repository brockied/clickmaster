<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
    $stmt->execute([$id]);
    header("Location: posts.php");
    exit;
}

$posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Posts - Admin</title>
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
        <h1>Manage Posts</h1>
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Views</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            <?php foreach($posts as $post): ?>
            <tr>
                <td><?php echo $post['id']; ?></td>
                <td><?php echo htmlspecialchars($post['title']); ?></td>
                <td><?php echo htmlspecialchars($post['category']); ?></td>
                <td><?php echo $post['views']; ?></td>
                <td><?php echo date("Y-m-d", strtotime($post['created_at'])); ?></td>
                <td class="actions">
                    <a class="view-btn" href="../post.php?id=<?php echo $post['id']; ?>" target="_blank">View</a>
                    <a class="edit-btn" href="edit_post.php?id=<?php echo $post['id']; ?>">Edit</a>
                    <a class="delete-btn" href="javascript:void(0);" onclick="confirmDelete('posts.php?delete=<?php echo $post['id']; ?>')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
