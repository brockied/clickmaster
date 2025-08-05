<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

// Handle bulk actions
if (isset($_POST['bulk_action']) && isset($_POST['selected_posts'])) {
    $action = $_POST['bulk_action'];
    $selected_posts = $_POST['selected_posts'];
    
    foreach($selected_posts as $post_id) {
        $post_id = intval($post_id);
        switch($action) {
            case 'delete':
                // Delete post (in real implementation)
                break;
            case 'publish':
                // Update status to published
                break;
            case 'draft':
                // Update status to draft
                break;
        }
    }
    $message = "Bulk action completed successfully!";
    $success = true;
}

// Handle single post deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // In real implementation: $stmt = $pdo->prepare("DELETE FROM posts WHERE id=?");
    // $stmt->execute([$id]);
    $message = "Post deleted successfully!";
    $success = true;
}

// Pagination and filtering
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 10;
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// For demo purposes, using sample data
$posts = [
    [
        'id' => 1,
        'title' => '10 Windows 11 Tricks That Will Blow Your Mind',
        'category' => 'Windows 11',
        'status' => 'published',
        'views' => 15420,
        'likes' => 892,
        'comments' => 45,
        'created_at' => '2025-08-04 10:30:00',
        'featured_image' => '../assets/images/sample-hero.jpg'
    ],
    [
        'id' => 2,
        'title' => 'Fix Windows 10 In Under 5 Minutes',
        'category' => 'Windows 10',
        'status' => 'published',
        'views' => 8230,
        'likes' => 456,
        'comments' => 23,
        'created_at' => '2025-08-03 14:20:00',
        'featured_image' => '../assets/images/sample1.jpg'
    ],
    [
        'id' => 3,
        'title' => 'WiFi Not Working? Try This Secret Method',
        'category' => 'Windows 11',
        'status' => 'draft',
        'views' => 0,
        'likes' => 0,
        'comments' => 0,
        'created_at' => '2025-08-03 09:15:00',
        'featured_image' => '../assets/images/sample2.jpg'
    ],
    [
        'id' => 4,
        'title' => 'Install Windows 11 Without TPM (Works 100%)',
        'category' => 'Windows 11',
        'status' => 'published',
        'views' => 12450,
        'likes' => 678,
        'comments' => 89,
        'created_at' => '2025-08-02 16:45:00',
        'featured_image' => '../assets/images/sample3.jpg'
    ],
    [
        'id' => 5,
        'title' => '15 Hidden Windows Features You Never Knew Existed',
        'category' => 'Tutorial',
        'status' => 'published',
        'views' => 18640,
        'likes' => 1203,
        'comments' => 156,
        'created_at' => '2025-08-01 11:30:00',
        'featured_image' => '../assets/images/sample4.jpg'
    ]
];

$total_posts = count($posts);
$categories = ['Windows 10', 'Windows 11', 'Tutorial', 'Security', 'Tips & Tricks'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/admin.js" defer></script>
    
    <style>
        /* Enhanced table styles */
        .posts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .post-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            position: relative;
        }
        
        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .post-card-image {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .post-status {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-published {
            background: var(--admin-success);
            color: white;
        }
        
        .status-draft {
            background: var(--admin-warning);
            color: var(--admin-dark);
        }
        
        .status-scheduled {
            background: var(--admin-primary);
            color: white;
        }
        
        .post-checkbox {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .post-card-content {
            padding: 20px;
        }
        
        .post-card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
            color: var(--admin-text);
        }
        
        .post-card-meta {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: var(--admin-text-light);
        }
        
        .post-card-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-item {
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .stat-number {
            font-weight: 700;
            color: var(--admin-text);
            font-size: 1.1rem;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: var(--admin-text-light);
            margin-top: 2px;
        }
        
        .post-card-actions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        
        .action-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-view {
            background: var(--admin-primary);
            color: white;
        }
        
        .btn-edit {
            background: var(--admin-success);
            color: white;
        }
        
        .btn-delete {
            background: var(--admin-danger);
            color: white;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .filters-bar {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 25px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 20px;
            align-items: end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .filter-label {
            font-weight: 600;
            color: var(--admin-text);
            font-size: 0.9rem;
        }
        
        .search-input {
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .bulk-actions {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 20px;
            margin-bottom: 25px;
            display: none;
        }
        
        .bulk-actions.active {
            display: block;
        }
        
        .view-toggle {
            display: flex;
            gap: 10px;
        }
        
        .toggle-btn {
            padding: 10px 15px;
            border: 2px solid var(--admin-primary);
            background: white;
            color: var(--admin-primary);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .toggle-btn.active {
            background: var(--admin-primary);
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
        }
        
        .pagination a,
        .pagination span {
            padding: 10px 15px;
            border-radius: var(--border-radius);
            text-decoration: none;
            color: var(--admin-text);
            border: 1px solid #e9ecef;
            transition: var(--transition);
        }
        
        .pagination a:hover,
        .pagination .current {
            background: var(--admin-primary);
            color: white;
            border-color: var(--admin-primary);
        }
        
        @media (max-width: 768px) {
            .posts-grid {
                grid-template-columns: 1fr;
            }
            
            .filters-bar {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .post-card-stats {
                grid-template-columns: repeat(3, 1fr);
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
            <p>Content Manager</p>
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
                <a href="posts.php" class="active">
                    <i class="fas fa-file-alt"></i>
                    Manage Posts
                    <span class="notification-badge"><?php echo $total_posts; ?></span>
                </a>
                <a href="comments.php">
                    <i class="fas fa-comments"></i>
                    Comments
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
                <h1><i class="fas fa-file-alt"></i> Manage Posts</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Total: <?php echo $total_posts; ?> posts | Published: <?php echo count(array_filter($posts, function($p) { return $p['status'] === 'published'; })); ?> | Drafts: <?php echo count(array_filter($posts, function($p) { return $p['status'] === 'draft'; })); ?>
                </p>
            </div>
            <div class="header-actions">
                <div class="view-toggle">
                    <button class="toggle-btn active" onclick="toggleView('grid')" id="gridToggle">
                        <i class="fas fa-th"></i>
                    </button>
                    <button class="toggle-btn" onclick="toggleView('list')" id="listToggle">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
                <a href="add_post.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    New Post
                </a>
            </div>
        </div>

        <?php if($message): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Filters Bar -->
        <div class="filters-bar">
            <div class="filter-group">
                <label class="filter-label">Search Posts</label>
                <input type="text" class="search-input" placeholder="Search by title, content, or author..." 
                       value="<?php echo htmlspecialchars($search); ?>" onkeyup="filterPosts()">
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Category</label>
                <select class="form-control" onchange="filterPosts()">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $category): ?>
                    <option value="<?php echo $category; ?>" <?php echo $category_filter === $category ? 'selected' : ''; ?>>
                        <?php echo $category; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select class="form-control" onchange="filterPosts()">
                    <option value="">All Status</option>
                    <option value="published" <?php echo $status_filter === 'published' ? 'selected' : ''; ?>>Published</option>
                    <option value="draft" <?php echo $status_filter === 'draft' ? 'selected' : ''; ?>>Draft</option>
                    <option value="scheduled" <?php echo $status_filter === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Sort By</label>
                <select class="form-control" onchange="sortPosts()">
                    <option value="date_desc">Newest First</option>
                    <option value="date_asc">Oldest First</option>
                    <option value="views_desc">Most Views</option>
                    <option value="likes_desc">Most Liked</option>
                    <option value="title_asc">Title A-Z</option>
                </select>
            </div>
            
            <div class="filter-group">
                <button class="btn btn-primary" onclick="resetFilters()">
                    <i class="fas fa-sync-alt"></i>
                    Reset
                </button>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="bulk-actions" id="bulkActions">
            <form method="post" onsubmit="return confirmBulkAction()">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <span style="font-weight: 600;">
                        <span id="selectedCount">0</span> posts selected
                    </span>
                    
                    <select name="bulk_action" required>
                        <option value="">Choose Action</option>
                        <option value="publish">Publish</option>
                        <option value="draft">Move to Draft</option>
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

        <!-- Posts Grid -->
        <div class="posts-grid" id="postsContainer">
            <?php foreach($posts as $post): ?>
            <div class="post-card" data-category="<?php echo $post['category']; ?>" data-status="<?php echo $post['status']; ?>">
                <div class="post-card-image" style="background-image: url('<?php echo $post['featured_image']; ?>');">
                    <span class="post-status status-<?php echo $post['status']; ?>">
                        <?php echo ucfirst($post['status']); ?>
                    </span>
                    <input type="checkbox" name="selected_posts[]" value="<?php echo $post['id']; ?>" 
                           class="post-checkbox" onchange="updateBulkActions()">
                </div>
                
                <div class="post-card-content">
                    <h3 class="post-card-title">
                        <?php echo htmlspecialchars($post['title']); ?>
                    </h3>
                    
                    <div class="post-card-meta">
                        <span><i class="fas fa-folder"></i> <?php echo $post['category']; ?></span>
                        <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                    </div>
                    
                    <div class="post-card-stats">
                        <div class="stat-item">
                            <div class="stat-number"><?php echo number_format($post['views']); ?></div>
                            <div class="stat-label">Views</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo number_format($post['likes']); ?></div>
                            <div class="stat-label">Likes</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number"><?php echo $post['comments']; ?></div>
                            <div class="stat-label">Comments</div>
                        </div>
                    </div>
                    
                    <div class="post-card-actions">
                        <a href="../post.php?id=<?php echo $post['id']; ?>" target="_blank" class="action-btn btn-view" title="View Post">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="action-btn btn-edit" title="Edit Post">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="deletePost(<?php echo $post['id']; ?>)" class="action-btn btn-delete" title="Delete Post">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <a href="?page=1">&laquo; First</a>
            <a href="?page=<?php echo max(1, $page - 1); ?>">&lsaquo; Prev</a>
            <span class="current"><?php echo $page; ?></span>
            <a href="?page=<?php echo $page + 1; ?>">Next &rsaquo;</a>
            <a href="?page=10">Last &raquo;</a>
        </div>
    </div>

    <script>
    // Enhanced Posts Management JavaScript
    let selectedPosts = [];
    let currentView = 'grid';

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    function toggleView(view) {
        currentView = view;
        const gridToggle = document.getElementById('gridToggle');
        const listToggle = document.getElementById('listToggle');
        const container = document.getElementById('postsContainer');
        
        if (view === 'grid') {
            gridToggle.classList.add('active');
            listToggle.classList.remove('active');
            container.className = 'posts-grid';
        } else {
            listToggle.classList.add('active');
            gridToggle.classList.remove('active');
            container.className = 'posts-list';
        }
    }

    function updateBulkActions() {
        const checkboxes = document.querySelectorAll('.post-checkbox:checked');
        const bulkActions = document.getElementById('bulkActions');
        const selectedCount = document.getElementById('selectedCount');
        
        selectedPosts = Array.from(checkboxes).map(cb => cb.value);
        selectedCount.textContent = selectedPosts.length;
        
        if (selectedPosts.length > 0) {
            bulkActions.classList.add('active');
        } else {
            bulkActions.classList.remove('active');
        }
    }

    function clearSelection() {
        document.querySelectorAll('.post-checkbox').forEach(cb => cb.checked = false);
        updateBulkActions();
    }

    function confirmBulkAction() {
        const action = document.querySelector('select[name="bulk_action"]').value;
        const count = selectedPosts.length;
        
        if (!action || count === 0) {
            alert('Please select an action and at least one post.');
            return false;
        }
        
        const actionText = action === 'delete' ? 'delete' : 
                          action === 'publish' ? 'publish' : 'move to draft';
        
        return confirm(`Are you sure you want to ${actionText} ${count} post(s)?`);
    }

    function deletePost(postId) {
        if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
            window.location.href = `posts.php?delete=${postId}`;
        }
    }

    function filterPosts() {
        const searchInput = document.querySelector('.search-input').value.toLowerCase();
        const categorySelect = document.querySelector('select[onchange="filterPosts()"]');
        const statusSelect = document.querySelectorAll('select[onchange="filterPosts()"]')[1];
        
        const selectedCategory = categorySelect.value;
        const selectedStatus = statusSelect.value;
        
        const posts = document.querySelectorAll('.post-card');
        
        posts.forEach(post => {
            const title = post.querySelector('.post-card-title').textContent.toLowerCase();
            const category = post.getAttribute('data-category');
            const status = post.getAttribute('data-status');
            
            const matchesSearch = title.includes(searchInput);
            const matchesCategory = !selectedCategory || category === selectedCategory;
            const matchesStatus = !selectedStatus || status === selectedStatus;
            
            if (matchesSearch && matchesCategory && matchesStatus) {
                post.style.display = 'block';
            } else {
                post.style.display = 'none';
            }
        });
        
        updateVisibleCount();
    }

    function sortPosts() {
        const sortBy = event.target.value;
        const container = document.getElementById('postsContainer');
        const posts = Array.from(container.children);
        
        posts.sort((a, b) => {
            switch(sortBy) {
                case 'date_desc':
                    return new Date(b.querySelector('.post-card-meta span:last-child').textContent.replace('📅 ', '')) - 
                           new Date(a.querySelector('.post-card-meta span:last-child').textContent.replace('📅 ', ''));
                case 'date_asc':
                    return new Date(a.querySelector('.post-card-meta span:last-child').textContent.replace('📅 ', '')) - 
                           new Date(b.querySelector('.post-card-meta span:last-child').textContent.replace('📅 ', ''));
                case 'views_desc':
                    return parseInt(b.querySelector('.stat-item .stat-number').textContent.replace(/,/g, '')) - 
                           parseInt(a.querySelector('.stat-item .stat-number').textContent.replace(/,/g, ''));
                case 'likes_desc':
                    return parseInt(b.querySelectorAll('.stat-item .stat-number')[1].textContent.replace(/,/g, '')) - 
                           parseInt(a.querySelectorAll('.stat-item .stat-number')[1].textContent.replace(/,/g, ''));
                case 'title_asc':
                    return a.querySelector('.post-card-title').textContent.localeCompare(b.querySelector('.post-card-title').textContent);
                default:
                    return 0;
            }
        });
        
        // Clear container and re-append sorted posts
        container.innerHTML = '';
        posts.forEach(post => container.appendChild(post));
    }

    function resetFilters() {
        document.querySelector('.search-input').value = '';
        document.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
        filterPosts();
    }

    function updateVisibleCount() {
        const visiblePosts = document.querySelectorAll('.post-card[style="display: block"], .post-card:not([style*="display: none"])');
        const totalPosts = document.querySelectorAll('.post-card');
        
        // Update header count if needed
        console.log(`Showing ${visiblePosts.length} of ${totalPosts.length} posts`);
    }

    // Quick edit functionality
    function quickEdit(postId) {
        // Implement quick edit modal
        console.log('Quick edit for post:', postId);
    }

    // Auto-save search as user types
    let searchTimeout;
    document.querySelector('.search-input').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(filterPosts, 300);
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey || e.metaKey) {
            switch(e.key) {
                case 'n':
                    e.preventDefault();
                    window.location.href = 'add_post.php';
                    break;
                case 'f':
                    e.preventDefault();
                    document.querySelector('.search-input').focus();
                    break;
                case 'a':
                    e.preventDefault();
                    const checkboxes = document.querySelectorAll('.post-checkbox');
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    checkboxes.forEach(cb => cb.checked = !allChecked);
                    updateBulkActions();
                    break;
            }
        }
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateVisibleCount();
        
        // Add tooltips for keyboard shortcuts
        const searchInput = document.querySelector('.search-input');
        searchInput.title = 'Press Ctrl+F to focus search';
        
        // Add animation delays to cards
        const cards = document.querySelectorAll('.post-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-fade-in');
        });
    });
    </script>
</body>
</html>