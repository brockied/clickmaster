<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

// Enhanced stats with more detailed analytics
$total_posts = $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
$total_subscribers = $pdo->query("SELECT COUNT(*) FROM subscribers")->fetchColumn();
$total_views = $pdo->query("SELECT SUM(views) FROM posts")->fetchColumn() ?: 0;

// Get recent activities
$recent_posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$recent_comments = $pdo->query("SELECT c.*, p.title FROM comments c JOIN posts p ON c.post_id = p.id ORDER BY c.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Calculate growth percentages (mock data for demo)
$posts_growth = 12.5;
$comments_growth = 8.2;
$subscribers_growth = 15.7;
$views_growth = 22.1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <p>Welcome back, <?php echo $_SESSION['admin_username']; ?>!</p>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Main</div>
                <a href="dashboard.php" class="active">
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
                    <span class="notification-badge"><?php echo $total_posts; ?></span>
                </a>
                <a href="comments.php">
                    <i class="fas fa-comments"></i>
                    Comments
                    <?php if($total_comments > 0): ?>
                    <span class="notification-badge"><?php echo $total_comments; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">Marketing</div>
                <a href="newsletter.php">
                    <i class="fas fa-envelope"></i>
                    Newsletter
                    <span class="notification-badge"><?php echo $total_subscribers; ?></span>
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
                <h1>Dashboard Overview</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    <i class="fas fa-calendar"></i>
                    <?php echo date('l, F j, Y'); ?>
                </p>
            </div>
            <div class="header-actions">
                <a href="add_post.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    New Post
                </a>
                <button class="btn btn-success" onclick="refreshStats()">
                    <i class="fas fa-sync-alt"></i>
                    Refresh
                </button>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card posts animate-fade-in">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-number" data-target="<?php echo $total_posts; ?>">0</div>
                <div class="stat-label">Total Posts</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +<?php echo $posts_growth; ?>% this month
                </div>
            </div>

            <div class="stat-card comments animate-fade-in">
                <div class="stat-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="stat-number" data-target="<?php echo $total_comments; ?>">0</div>
                <div class="stat-label">Comments</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +<?php echo $comments_growth; ?>% this month
                </div>
            </div>

            <div class="stat-card subscribers animate-fade-in">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number" data-target="<?php echo $total_subscribers; ?>">0</div>
                <div class="stat-label">Subscribers</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +<?php echo $subscribers_growth; ?>% this month
                </div>
            </div>

            <div class="stat-card views animate-fade-in">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div class="stat-number" data-target="<?php echo $total_views; ?>">0</div>
                <div class="stat-label">Total Views</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    +<?php echo $views_growth; ?>% this month
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 30px;">
            <!-- Traffic Chart -->
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-chart-area"></i> Traffic Analytics</h3>
                    <div class="header-actions">
                        <select onchange="updateChart(this.value)" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd;">
                            <option value="7">Last 7 days</option>
                            <option value="30" selected>Last 30 days</option>
                            <option value="90">Last 3 months</option>
                        </select>
                    </div>
                </div>
                <div style="padding: 20px;">
                    <canvas id="trafficChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-bolt"></i> Quick Stats</h3>
                </div>
                <div style="padding: 20px;">
                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Posts Published</span>
                            <strong><?php echo $total_posts; ?></strong>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 75%;"></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Engagement Rate</span>
                            <strong>8.5%</strong>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%;"></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Newsletter Growth</span>
                            <strong>+15.7%</strong>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 92%;"></div>
                        </div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span>Site Performance</span>
                            <strong>98%</strong>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 98%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <!-- Recent Posts -->
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-clock"></i> Recent Posts</h3>
                    <a href="posts.php" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.8rem;">
                        View All
                    </a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recent_posts)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px; color: var(--admin-text-light);">
                                <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                No posts yet. <a href="add_post.php" style="color: var(--admin-primary);">Create your first post!</a>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($recent_posts as $post): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600; margin-bottom: 4px;">
                                    <?php echo htmlspecialchars(substr($post['title'], 0, 40)) . (strlen($post['title']) > 40 ? '...' : ''); ?>
                                </div>
                                <small style="color: var(--admin-text-light);"><?php echo $post['category']; ?></small>
                            </td>
                            <td>
                                <span class="status-badge published">Published</span>
                            </td>
                            <td><?php echo number_format($post['views']); ?></td>
                            <td><?php echo date("M j", strtotime($post['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Comments -->
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-comments"></i> Recent Comments</h3>
                    <a href="comments.php" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.8rem;">
                        View All
                    </a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Author</th>
                            <th>Post</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($recent_comments)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 40px; color: var(--admin-text-light);">
                                <i class="fas fa-comment-slash" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                No comments yet.
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($recent_comments as $comment): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($comment['name']); ?></div>
                                <small style="color: var(--admin-text-light);">
                                    <?php echo htmlspecialchars(substr($comment['comment'], 0, 30)) . '...'; ?>
                                </small>
                            </td>
                            <td><?php echo htmlspecialchars(substr($comment['title'], 0, 20)) . '...'; ?></td>
                            <td>
                                <?php if($comment['approved']): ?>
                                <span class="status-badge published">Approved</span>
                                <?php else: ?>
                                <span class="status-badge pending">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date("M j", strtotime($comment['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Enhanced Dashboard JavaScript
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    // Animated Counter
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000; // 2 seconds
            const step = target / (duration / 16); // 60 FPS
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current).toLocaleString();
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target.toLocaleString();
                }
            };
            
            updateCounter();
        });
    }

    // Traffic Chart
    function initTrafficChart() {
        const ctx = document.getElementById('trafficChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
        gradient.addColorStop(1, 'rgba(102, 126, 234, 0.05)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Page Views',
                    data: [1200, 1900, 3000, 2800],
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgb(102, 126, 234)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 3,
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    function updateChart(period) {
        // Mock function to update chart based on period
        console.log('Updating chart for period:', period);
    }

    function refreshStats() {
        // Add loading state
        const button = event.target;
        const originalContent = button.innerHTML;
        button.innerHTML = '<span class="loading"></span> Refreshing...';
        button.disabled = true;

        // Simulate API call
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
            
            // Show success message
            showNotification('Stats refreshed successfully!', 'success');
        }, 2000);
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `message ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            ${message}
        `;
        
        document.querySelector('.content').insertBefore(notification, document.querySelector('.content').firstChild);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Initialize dashboard
    document.addEventListener('DOMContentLoaded', () => {
        animateCounters();
        initTrafficChart();
        
        // Add stagger animation to cards
        const cards = document.querySelectorAll('.stat-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (e) => {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.sidebar-toggle');
        
        if (window.innerWidth <= 1024 && sidebar.classList.contains('active') && 
            !sidebar.contains(e.target) && !toggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });
    </script>
</body>
</html>