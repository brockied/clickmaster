<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";

// Handle newsletter send
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = $_POST['subject'];
    $body = $_POST['body'];

    $stmt = $pdo->query("SELECT email FROM subscribers");
    $subscribers = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if ($subscribers) {
        foreach ($subscribers as $email) {
            $headers = "From: no-reply@" . $_SERVER['HTTP_HOST'] . "\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            @mail($email, $subject, $body, $headers);
        }
        $message = "Newsletter sent to ".count($subscribers)." subscribers.";
    } else {
        $message = "No subscribers to send.";
    }
}

// Fetch all subscribers
$stmt = $pdo->query("SELECT * FROM subscribers ORDER BY created_at DESC");
$subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Newsletter - Admin</title>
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
        <h1>Newsletter Management</h1>
        <?php if($message) echo "<p class='message success'>$message</p>"; ?>

        <form method="post" class="card" style="padding:20px; margin-bottom:20px;">
            <input type="text" name="subject" placeholder="Email Subject" required>
            <textarea name="body" rows="5" placeholder="Email Content (HTML supported)" required></textarea>
            <button type="submit">Send Newsletter</button>
        </form>

        <h2>Subscribers (<?php echo count($subscribers); ?>)</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Date Subscribed</th>
            </tr>
            <?php foreach($subscribers as $s): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['email']); ?></td>
                <td><?php echo date("Y-m-d", strtotime($s['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>
