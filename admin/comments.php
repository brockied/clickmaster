<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

// Handle bulk actions
if (isset($_POST['bulk_action']) && isset($_POST['selected_comments'])) {
    $action = $_POST['bulk_action'];
    $selected_comments = $_POST['selected_comments'];
    
    try {
        foreach($selected_comments as $comment_id) {
            $comment_id = intval($comment_id);
            switch($action) {
                case 'approve':
                    $stmt = $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?");
                    $stmt->execute([$comment_id]);
                    break;
                case 'pending':
                    $stmt = $pdo->prepare("UPDATE comments SET status='pending' WHERE id=?");
                    $stmt->execute([$comment_id]);
                    break;
                case 'spam':
                    $stmt = $pdo->prepare("UPDATE comments SET status='spam' WHERE id=?");
                    $stmt->execute([$comment_id]);
                    break;
                case 'delete':
                    // Delete comment and all its replies
                    $stmt = $pdo->prepare("DELETE FROM comments WHERE id=? OR parent_id=?");
                    $stmt->execute([$comment_id, $comment_id]);
                    break;
            }
        }
        $message = "Bulk action completed successfully!";
        $success = true;
    } catch (PDOException $e) {
        $message = "Error performing bulk action: " . $e->getMessage();
    }
}

// Handle single comment actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = intval($_GET['id']);
    
    try {
        switch($action) {
            case 'approve':
                $stmt = $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?");
                $stmt->execute([$id]);
                $message = "Comment approved successfully!";
                $success = true;
                break;
            case 'pending':
                $stmt = $pdo->prepare("UPDATE comments SET status='pending' WHERE id=?");
                $stmt->execute([$id]);
                $message = "Comment moved to pending!";
                $success = true;
                break;
            case 'spam':
                $stmt = $pdo->prepare("UPDATE comments SET status='spam' WHERE id=?");
                $stmt->execute([$id]);
                $message = "Comment marked as spam!";
                $success = true;
                break;
            case 'delete':
                // Delete comment and all its replies
                $stmt = $pdo->prepare("DELETE FROM comments WHERE id=? OR parent_id=?");
                $stmt->execute([$id, $id]);
                $message = "Comment and replies deleted successfully!";
                $success = true;
                break;
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Pagination and filtering
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$post_filter = isset($_GET['post']) ? intval($_GET['post']) : 0;

// Build query
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(c.name LIKE ? OR c.email LIKE ? OR c.comment LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($status_filter)) {
    $where_conditions[] = "c.status = ?";
    $params[] = $status_filter;
}

if ($post_filter > 0) {
    $where_conditions[] = "c.post_id = ?";
    $params[] = $post_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

try {
    // Get total count
    $count_sql = "SELECT COUNT(*) FROM comments c $where_clause";
    $count_stmt = $pdo->prepare($count_sql);
    $count_stmt->execute($params);
    $total_comments = $count_stmt->fetchColumn();

    // Fetch comments with post titles and reply counts
    $sql = "SELECT c.*, p.title AS post_title,
            (SELECT COUNT(*) FROM comments r WHERE r.parent_id = c.id) AS reply_count
            FROM comments c
            LEFT JOIN posts p ON c.post_id = p.id
            $where_clause
            ORDER BY c.created_at DESC
            LIMIT $per_page OFFSET $offset";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get posts for filter dropdown
    $posts_stmt = $pdo->query("SELECT id, title FROM posts ORDER BY title");
    $posts = $posts_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get comment statistics
    $stats_stmt = $pdo->query("
        SELECT 
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'spam' THEN 1 ELSE 0 END) as spam_count,
            COUNT(*) as total_count
        FROM comments
    ");
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $message = "Database error: " . $e->getMessage();
    $comments = [];
    $posts = [];
    $stats = ['approved_count' => 0, 'pending_count' => 0, 'spam_count' => 0, 'total_count' => 0];
    $total_comments = 0;
}

$total_pages = ceil($total_comments / $per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Comments - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/admin.js" defer></script>
    
    <style>
        .comment-preview {
            max-height: 60px;
            overflow: hidden;
            line-height: 1.4;
            position: relative;
        }
        
        .comment-preview.expanded {
            max-height: none;
        }
        
        .comment-meta {
            font-size: 0.85rem;
            color: var(--admin-text-light);
            margin-top: 5px;
        }
        
        .reply-indicator {
            background: var(--admin-primary);
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.75rem;
            margin-left: 10px;
        }
        
        .comment-row.reply {
            background: rgba(102, 126, 234, 0.05);
            border-left: 3px solid var(--admin-primary);
        }
        
        .comment-row.reply td:first-child {
            padding-left: 30px;
        }
        
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--admin-text);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: var(--admin-text-light);
            font-size: 0.9rem;
        }
        
        .filters-section {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }
        
        .filters-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .quick-actions {
            background: white;
            padding: 15px 20px;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
            display: none;
        }
        
        .quick-actions.show {
            display: block;
        }
        
        @media (max-width: 768px) {
            .stats-bar {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .filters-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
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
            <p>Comment Moderation</p>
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
                <a href="comments.php" class="active">
                    <i class="fas fa-comments"></i>
                    Comments
                    <?php if($stats['pending_count'] > 0): ?>
                    <span class="notification-badge"><?php echo $stats['pending_count']; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">Marketing</div>
                <a href="newsletter.php">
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
                <h1><i class="fas fa-comments"></i> Manage Comments</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Moderate user comments and replies across all posts
                </p>
            </div>
            <div class="header-actions">
                <button class="btn btn-warning" onclick="bulkApprove()" title="Approve all pending">
                    <i class="fas fa-check-circle"></i>
                    Bulk Approve
                </button>
                <button class="btn btn-danger" onclick="clearSpam()" title="Delete all spam comments">
                    <i class="fas fa-trash"></i>
                    Clear Spam
                </button>
            </div>
        </div>

        <?php if($message): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Statistics Bar -->
        <div class="stats-bar">
            <div class="stat-box">
                <div class="stat-number" style="color: var(--admin-success);"><?php echo number_format($stats['approved_count']); ?></div>
                <div class="stat-label">Approved</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" style="color: var(--admin-warning);"><?php echo number_format($stats['pending_count']); ?></div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" style="color: var(--admin-danger);"><?php echo number_format($stats['spam_count']); ?></div>
                <div class="stat-label">Spam</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" style="color: var(--admin-text);"><?php echo number_format($stats['total_count']); ?></div>
                <div class="stat-label">Total</div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="filters-section">
            <form method="GET" action="">
                <div class="filters-grid">
                    <div>
                        <label class="form-label">Search Comments</label>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, email, or content..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                            <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="spam" <?php echo $status_filter === 'spam' ? 'selected' : ''; ?>>Spam</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="form-label">Post</label>
                        <select name="post" class="form-control">
                            <option value="">All Posts</option>
                            <?php foreach($posts as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo $post_filter == $p['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars(substr($p['title'], 0, 30)) . (strlen($p['title']) > 30 ? '...' : ''); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i>
                            Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Quick Actions (shown when comments are selected) -->
        <div class="quick-actions" id="quickActions">
            <form method="POST" action="" id="bulkForm">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <span style="font-weight: 600;">
                        <span id="selectedCount">0</span> comments selected
                    </span>
                    
                    <select name="bulk_action" required>
                        <option value="">Choose Action</option>
                        <option value="approve">Approve</option>
                        <option value="pending">Move to Pending</option>
                        <option value="spam">Mark as Spam</option>
                        <option value="delete">Delete</option>
                    </select>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-play"></i>
                        Apply
                    </button>
                    
                    <button type="button" class="btn btn-secondary" onclick="clearSelection()">
                        <i class="fas fa-times"></i>
                        Clear
                    </button>
                </div>
            </form>
        </div>

        <!-- Comments Table -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-comments"></i> Comments (<?php echo number_format($total_comments); ?>)</h3>
                <div class="header-actions">
                    <span style="font-size: 0.9rem; color: var(--admin-text-light);">
                        Page <?php echo $page; ?> of <?php echo max(1, $total_pages); ?>
                    </span>
                </div>
            </div>

            <?php if(empty($comments)): ?>
            <div style="padding: 60px; text-align: center; color: var(--admin-text-light);">
                <i class="fas fa-comment-slash" style="font-size: 3rem; margin-bottom: 20px; display: block;"></i>
                <h3>No comments found</h3>
                <p>Try adjusting your search filters or check back later.</p>
            </div>
            <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                        </th>
                        <th>Author & Comment</th>
                        <th>Post</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($comments as $comment): ?>
                    <tr class="comment-row <?php echo $comment['parent_id'] > 0 ? 'reply' : ''; ?>" 
                        data-comment-id="<?php echo $comment['id']; ?>">
                        <td>
                            <input type="checkbox" name="selected_comments[]" 
                                   value="<?php echo $comment['id']; ?>" 
                                   onchange="updateSelection()" 
                                   form="bulkForm">
                        </td>
                        <td>
                            <div style="display: flex; align-items: flex-start; gap: 10px;">
                                <div style="flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%; background: var(--admin-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600;">
                                    <?php echo strtoupper(substr($comment['name'], 0, 1)); ?>
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; color: var(--admin-text);">
                                        <?php echo htmlspecialchars($comment['name']); ?>
                                        <?php if($comment['parent_id'] > 0): ?>
                                        <span class="reply-indicator">Reply</span>
                                        <?php endif; ?>
                                        <?php if($comment['reply_count'] > 0): ?>
                                        <span style="background: var(--admin-success); color: white; padding: 2px 6px; border-radius: 10px; font-size: 0.7rem; margin-left: 5px;">
                                            <?php echo $comment['reply_count']; ?> replies
                                        </span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size: 0.85rem; color: var(--admin-text-light); margin-bottom: 8px;">
                                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($comment['email']); ?>
                                        <i class="fas fa-thumbs-up" style="margin-left: 10px;"></i> <?php echo $comment['likes']; ?>
                                    </div>
                                    <div class="comment-preview" id="comment-<?php echo $comment['id']; ?>-preview">
                                        <?php echo htmlspecialchars($comment['comment']); ?>
                                    </div>
                                    <?php if(strlen($comment['comment']) > 150): ?>
                                    <button onclick="toggleCommentPreview(<?php echo $comment['id']; ?>)" 
                                            style="background: none; border: none; color: var(--admin-primary); cursor: pointer; font-size: 0.8rem; margin-top: 5px;">
                                        <span id="comment-<?php echo $comment['id']; ?>-toggle">Show more</span>
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">
                                <?php echo htmlspecialchars(substr($comment['post_title'], 0, 40)) . (strlen($comment['post_title']) > 40 ? '...' : ''); ?>
                            </div>
                            <small style="color: var(--admin-text-light);">
                                Post ID: <?php echo $comment['post_id']; ?>
                            </small>
                        </td>
                        <td>
                            <span class="status-badge <?php echo $comment['status']; ?>">
                                <?php echo ucfirst($comment['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div style="font-weight: 500;">
                                <?php echo date("M j, Y", strtotime($comment['created_at'])); ?>
                            </div>
                            <small style="color: var(--admin-text-light);">
                                <?php echo date("g:i A", strtotime($comment['created_at'])); ?>
                            </small>
                        </td>
                        <td class="actions">
                            <?php if($comment['status'] !== 'approved'): ?>
                            <a href="?action=approve&id=<?php echo $comment['id']; ?>" 
                               class="approve-btn" title="Approve">
                                <i class="fas fa-check"></i>
                            </a>
                            <?php endif; ?>
                            
                            <?php if($comment['status'] !== 'pending'): ?>
                            <a href="?action=pending&id=<?php echo $comment['id']; ?>" 
                               class="edit-btn" title="Move to Pending">
                                <i class="fas fa-clock"></i>
                            </a>
                            <?php endif; ?>
                            
                            <a href="?action=spam&id=<?php echo $comment['id']; ?>" 
                               class="delete-btn" title="Mark as Spam">
                                <i class="fas fa-flag"></i>
                            </a>
                            
                            <a href="javascript:void(0);" 
                               onclick="deleteComment(<?php echo $comment['id']; ?>)"
                               class="delete-btn" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <div style="padding: 20px; display: flex; justify-content: center; align-items: center; gap: 10px; border-top: 1px solid var(--admin-light);">
                <?php if($page > 1): ?>
                <a href="?page=1<?php echo $search ? '&search='.urlencode($search) : ''; ?><?php echo $status_filter ? '&status='.$status_filter : ''; ?><?php echo $post_filter ? '&post='.$post_filter : ''; ?>" 
                   class="btn btn-secondary">First</a>
                <a href="?page=<?php echo $page-1; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?><?php echo $status_filter ? '&status='.$status_filter : ''; ?><?php echo $post_filter ? '&post='.$post_filter : ''; ?>" 
                   class="btn btn-secondary">Previous</a>
                <?php endif; ?>
                
                <span style="padding: 8px 12px; background: var(--admin-primary); color: white; border-radius: 4px;">
                    <?php echo $page; ?>
                </span>
                
                <?php if($page < $total_pages): ?>
                <a href="?page=<?php echo $page+1; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?><?php echo $status_filter ? '&status='.$status_filter : ''; ?><?php echo $post_filter ? '&post='.$post_filter : ''; ?>" 
                   class="btn btn-secondary">Next</a>
                <a href="?page=<?php echo $total_pages; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?><?php echo $status_filter ? '&status='.$status_filter : ''; ?><?php echo $post_filter ? '&post='.$post_filter : ''; ?>" 
                   class="btn btn-secondary">Last</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    function toggleSelectAll() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('input[name="selected_comments[]"]');
        
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
        
        updateSelection();
    }

    function updateSelection() {
        const checkboxes = document.querySelectorAll('input[name="selected_comments[]"]:checked');
        const count = checkboxes.length;
        const quickActions = document.getElementById('quickActions');
        const selectedCount = document.getElementById('selectedCount');
        
        selectedCount.textContent = count;
        
        if (count > 0) {
            quickActions.classList.add('show');
        } else {
            quickActions.classList.remove('show');
        }
        
        // Update select all checkbox
        const allCheckboxes = document.querySelectorAll('input[name="selected_comments[]"]');
        const selectAll = document.getElementById('selectAll');
        selectAll.checked = count === allCheckboxes.length;
        selectAll.indeterminate = count > 0 && count < allCheckboxes.length;
    }

    function clearSelection() {
        const checkboxes = document.querySelectorAll('input[name="selected_comments[]"]');
        checkboxes.forEach(checkbox => {
            checkbox.checked = false;
        });
        document.getElementById('selectAll').checked = false;
        updateSelection();
    }

    function deleteComment(commentId) {
        if (confirm('Are you sure you want to delete this comment and all its replies? This action cannot be undone.')) {
            window.location.href = `?action=delete&id=${commentId}`;
        }
    }

    function toggleCommentPreview(commentId) {
        const preview = document.getElementById(`comment-${commentId}-preview`);
        const toggle = document.getElementById(`comment-${commentId}-toggle`);
        
        if (preview.classList.contains('expanded')) {
            preview.classList.remove('expanded');
            toggle.textContent = 'Show more';
        } else {
            preview.classList.add('expanded');
            toggle.textContent = 'Show less';
        }
    }

    function bulkApprove() {
        if (confirm('Approve all pending comments?')) {
            window.location.href = '?bulk_action=approve&status=pending';
        }
    }

    function clearSpam() {
        if (confirm('Delete all spam comments permanently? This action cannot be undone.')) {
            window.location.href = '?bulk_action=delete&status=spam';
        }
    }

    // Form validation
    document.getElementById('bulkForm').addEventListener('submit', function(e) {
        const selected = document.querySelectorAll('input[name="selected_comments[]"]:checked');
        const action = this.querySelector('select[name="bulk_action"]').value;
        
        if (selected.length === 0) {
            e.preventDefault();
            alert('Please select at least one comment.');
            return;
        }
        
        if (!action) {
            e.preventDefault();
            alert('Please select an action.');
            return;
        }
        
        if (action === 'delete') {
            if (!confirm(`Delete ${selected.length} comment(s) and all their replies? This action cannot be undone.`)) {
                e.preventDefault();
                return;
            }
        }
    });
    </script>
</body>
</html>