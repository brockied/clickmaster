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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter - Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/admin.js" defer></script>
</head>
<body>
    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Enhanced Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-rocket"></i> Admin Panel</h2>
            <p>Newsletter Management</p>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Main</div>
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="add_post.php">
                    <i class="fas fa-plus-circle"></i>
                    Create Post
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">Content</div>
                <a href="posts.php">
                    <i class="fas fa-file-alt"></i>
                    Manage Posts
                </a>
                <a href="comments.php">
                    <i class="fas fa-comments"></i>
                    Comments
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">Marketing</div>
                <a href="newsletter.php" class="active">
                    <i class="fas fa-envelope"></i>
                    Newsletter
                </a>
                <a href="analytics.php">
                    <i class="fas fa-chart-line"></i>
                    Analytics
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">System</div>
                <a href="settings.php">
                    <i class="fas fa-cog"></i>
                    Settings
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Content Header -->
        <div class="content-header">
            <div>
                <h1><i class="fas fa-envelope"></i> Newsletter Management</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Send newsletters to your subscribers
                </p>
            </div>
            <div class="header-actions">
                <button class="btn btn-success" onclick="document.querySelector('form').submit();">
                    <i class="fas fa-paper-plane"></i>
                    Send Newsletter
                </button>
            </div>
        </div>

        <?php if($message): ?>
            <div class="alert <?php echo strpos($message, 'Error') !== false ? 'alert-danger' : 'alert-success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Newsletter Form -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3>Compose Newsletter</h3>
            </div>
            <div class="card-body">
                <form method="post" class="styled-form">
                    <div class="form-group">
                        <label for="subject">Email Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="body">Email Content</label>
                        <textarea id="body" name="body" class="form-control" rows="10" required></textarea>
                        <small class="form-text text-muted">HTML formatting is supported</small>
                    </div>
                </form>
            </div>
        </div>

        <!-- Subscribers Table -->
        <div class="card">
            <div class="card-header">
                <h3>Subscribers (<?php echo count($subscribers); ?>)</h3>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Date Subscribed</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($subscribers as $s): ?>
                        <tr>
                            <td><?php echo $s['id']; ?></td>
                            <td><?php echo htmlspecialchars($s['email']); ?></td>
                            <td><?php echo date("Y-m-d", strtotime($s['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo $s['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to remove this subscriber?')) {
            // Add your delete functionality here
            // You'll need to create a PHP endpoint to handle the deletion
        }
    }
    
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }
    </script>
</body>
</html>