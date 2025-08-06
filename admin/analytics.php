<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

// Sample analytics data (in real implementation, fetch from database/analytics API)
$analytics_data = [
    'overview' => [
        'total_visitors' => 125843,
        'total_pageviews' => 342567,
        'bounce_rate' => 34.2,
        'avg_session_duration' => 245,
        'conversion_rate' => 4.8,
        'total_subscribers' => 5678
    ],
    'traffic_sources' => [
        ['source' => 'Organic Search', 'visitors' => 52340, 'percentage' => 41.6],
        ['source' => 'Direct', 'visitors' => 31456, 'percentage' => 25.0],
        ['source' => 'Social Media', 'visitors' => 21234, 'percentage' => 16.9],
        ['source' => 'Referral', 'visitors' => 15234, 'percentage' => 12.1],
        ['source' => 'Email', 'visitors' => 5579, 'percentage' => 4.4]
    ],
    'popular_posts' => [
        ['title' => '10 Windows 11 Tricks That Will Blow Your Mind', 'views' => 45230, 'engagement' => 8.5],
        ['title' => 'Fix Windows 10 In Under 5 Minutes', 'views' => 32145, 'engagement' => 7.2],
        ['title' => 'WiFi Not Working? Try This Secret Method', 'views' => 28340, 'engagement' => 9.1],
        ['title' => 'Install Windows 11 Without TPM (Works 100%)', 'views' => 25678, 'engagement' => 6.8],
        ['title' => '15 Hidden Windows Features You Never Knew', 'views' => 22456, 'engagement' => 8.9]
    ],
    'top_countries' => [
        ['country' => 'United States', 'visitors' => 42340, 'flag' => '🇺🇸'],
        ['country' => 'United Kingdom', 'visitors' => 15678, 'flag' => '🇬🇧'],
        ['country' => 'Canada', 'visitors' => 12456, 'flag' => '🇨🇦'],
        ['country' => 'Australia', 'visitors' => 9876, 'flag' => '🇦🇺'],
        ['country' => 'Germany', 'visitors' => 8745, 'flag' => '🇩🇪']
    ],
    'devices' => [
        ['device' => 'Desktop', 'percentage' => 52.3],
        ['device' => 'Mobile', 'percentage' => 38.7],
        ['device' => 'Tablet', 'percentage' => 9.0]
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics Dashboard - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        /* Modern Analytics Dashboard Styling */
        .analytics-container {
            display: grid;
            gap: 30px;
        }
        
        /* Enhanced Stats Grid */
        .analytics-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .analytics-stat-card {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 25px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .analytics-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        
        .analytics-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .analytics-stat-card.visitors::before {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .analytics-stat-card.pageviews::before {
            background: linear-gradient(135deg, #4ecdc4, #26de81);
        }
        
        .analytics-stat-card.bounce::before {
            background: linear-gradient(135deg, #ffe66d, #ff9ff3);
        }
        
        .analytics-stat-card.duration::before {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        }
        
        .analytics-stat-card.conversion::before {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
        }
        
        .analytics-stat-card.subscribers::before {
            background: linear-gradient(135deg, #fd79a8, #e84393);
        }
        
        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--shadow);
        }
        
        .analytics-stat-card.visitors .stat-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .analytics-stat-card.pageviews .stat-icon {
            background: linear-gradient(135deg, #4ecdc4, #26de81);
        }
        
        .analytics-stat-card.bounce .stat-icon {
            background: linear-gradient(135deg, #ffe66d, #ff9ff3);
        }
        
        .analytics-stat-card.duration .stat-icon {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
        }
        
        .analytics-stat-card.conversion .stat-icon {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
        }
        
        .analytics-stat-card.subscribers .stat-icon {
            background: linear-gradient(135deg, #fd79a8, #e84393);
        }
        
        .stat-content {
            flex: 1;
        }
        
        .stat-number {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--admin-text);
            margin-bottom: 5px;
            line-height: 1;
        }
        
        .stat-label {
            color: var(--admin-text-light);
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }
        
        .stat-change {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .stat-change.positive {
            color: var(--admin-success);
        }
        
        .stat-change.negative {
            color: var(--admin-danger);
        }
        
        .stat-change.neutral {
            color: var(--admin-text-light);
        }
        
        /* Time Period Selector */
        .time-selector {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 20px 25px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .time-selector h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--admin-text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .time-buttons {
            display: flex;
            gap: 10px;
        }
        
        .time-btn {
            padding: 10px 20px;
            border: 2px solid #e9ecef;
            background: white;
            color: var(--admin-text);
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .time-btn.active {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            border-color: var(--admin-primary);
        }
        
        .time-btn:hover {
            border-color: var(--admin-primary);
            color: var(--admin-primary);
        }
        
        .time-btn.active:hover {
            color: white;
        }
        
        /* Charts Section */
        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .chart-container {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .chart-header {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 25px 30px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chart-header h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--admin-text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .chart-body {
            padding: 30px;
        }
        
        .chart-canvas {
            position: relative;
            height: 300px;
        }
        
        /* Traffic Sources */
        .source-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .source-item:last-child {
            border-bottom: none;
        }
        
        .source-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .source-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }
        
        .source-icon.organic {
            background: linear-gradient(135deg, #4ecdc4, #26de81);
        }
        
        .source-icon.direct {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .source-icon.social {
            background: linear-gradient(135deg, #fd79a8, #e84393);
        }
        
        .source-icon.referral {
            background: linear-gradient(135deg, #ffe66d, #ff9ff3);
        }
        
        .source-icon.email {
            background: linear-gradient(135deg, #6c5ce7, #a29bfe);
        }
        
        .source-details h6 {
            margin: 0 0 5px;
            font-weight: 600;
            color: var(--admin-text);
        }
        
        .source-details .source-stats {
            font-size: 0.85rem;
            color: var(--admin-text-light);
        }
        
        .source-percentage {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--admin-text);
        }
        
        /* Bottom Grid */
        .bottom-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
        }
        
        .analytics-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }
        
        .analytics-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .analytics-card-header {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        
        .analytics-card-header h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--admin-text);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .analytics-card-body {
            padding: 25px;
        }
        
        /* Popular Posts */
        .post-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 15px 0;
            border-bottom: 1px solid #f1f3f4;
            gap: 15px;
        }
        
        .post-item:last-child {
            border-bottom: none;
        }
        
        .post-info {
            flex: 1;
        }
        
        .post-title {
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 8px;
            line-height: 1.4;
            font-size: 0.9rem;
        }
        
        .post-stats {
            display: flex;
            gap: 15px;
            font-size: 0.8rem;
            color: var(--admin-text-light);
        }
        
        .post-engagement {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            color: var(--admin-primary);
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        /* Countries List */
        .country-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .country-item:last-child {
            border-bottom: none;
        }
        
        .country-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .country-flag {
            font-size: 1.5rem;
        }
        
        .country-name {
            font-weight: 600;
            color: var(--admin-text);
        }
        
        .country-visitors {
            font-weight: 600;
            color: var(--admin-text-light);
        }
        
        /* Device Chart */
        .device-chart {
            position: relative;
            height: 200px;
            margin-bottom: 20px;
        }
        
        .device-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }
        
        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
        }
        
        /* Real-time Stats */
        .realtime-stats {
            background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(38, 222, 129, 0.1));
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .realtime-number {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--admin-success);
            margin-bottom: 5px;
        }
        
        .realtime-label {
            color: var(--admin-text-light);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .pulse-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--admin-success);
            border-radius: 50%;
            animation: pulse 2s infinite;
            margin-right: 8px;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.1); }
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .analytics-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .time-selector {
                flex-direction: column;
                gap: 15px;
            }
            
            .time-buttons {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .analytics-stats-grid {
                grid-template-columns: 1fr;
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
            <p>Analytics Dashboard</p>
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
                <a href="newsletter.php">
                    <i class="fas fa-envelope"></i>
                    Newsletter
                </a>
                <a href="analytics.php" class="active">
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
                <h1><i class="fas fa-chart-line"></i> Analytics Dashboard</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Track your website performance and user engagement
                </p>
            </div>
            <div class="header-actions">
                <button class="btn btn-success" onclick="exportAnalytics()">
                    <i class="fas fa-download"></i>
                    Export Report
                </button>
                <button class="btn btn-primary" onclick="refreshData()">
                    <i class="fas fa-sync-alt"></i>
                    Refresh Data
                </button>
            </div>
        </div>

        <div class="analytics-container">
            <!-- Time Period Selector -->
            <div class="time-selector">
                <h3><i class="fas fa-calendar-alt"></i> Analytics Overview</h3>
                <div class="time-buttons">
                    <button class="time-btn" onclick="changeTimePeriod('today')">Today</button>
                    <button class="time-btn" onclick="changeTimePeriod('week')">7 Days</button>
                    <button class="time-btn active" onclick="changeTimePeriod('month')">30 Days</button>
                    <button class="time-btn" onclick="changeTimePeriod('quarter')">90 Days</button>
                    <button class="time-btn" onclick="changeTimePeriod('year')">1 Year</button>
                </div>
            </div>

            <!-- Key Metrics -->
            <div class="analytics-stats-grid">
                <div class="analytics-stat-card visitors">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number" data-count="<?php echo $analytics_data['overview']['total_visitors']; ?>">0</div>
                            <div class="stat-label">Total Visitors</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +12.5% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="analytics-stat-card pageviews">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number" data-count="<?php echo $analytics_data['overview']['total_pageviews']; ?>">0</div>
                            <div class="stat-label">Page Views</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +18.3% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                </div>

                <div class="analytics-stat-card bounce">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $analytics_data['overview']['bounce_rate']; ?>%</div>
                            <div class="stat-label">Bounce Rate</div>
                            <div class="stat-change negative">
                                <i class="fas fa-arrow-down"></i>
                                -2.1% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-share"></i>
                        </div>
                    </div>
                </div>

                <div class="analytics-stat-card duration">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number"><?php echo gmdate('i:s', $analytics_data['overview']['avg_session_duration']); ?></div>
                            <div class="stat-label">Avg. Session Duration</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +15.7% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="analytics-stat-card conversion">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $analytics_data['overview']['conversion_rate']; ?>%</div>
                            <div class="stat-label">Conversion Rate</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +0.8% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                    </div>
                </div>

                <div class="analytics-stat-card subscribers">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number" data-count="<?php echo $analytics_data['overview']['total_subscribers']; ?>">0</div>
                            <div class="stat-label">Newsletter Subscribers</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                +22.4% from last month
                            </div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-grid">
                <!-- Traffic Chart -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><i class="fas fa-chart-area"></i> Website Traffic</h4>
                        <select onchange="updateTrafficChart(this.value)" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd;">
                            <option value="visitors">Visitors</option>
                            <option value="pageviews">Page Views</option>
                            <option value="sessions">Sessions</option>
                        </select>
                    </div>
                    <div class="chart-body">
                        <div class="chart-canvas">
                            <canvas id="trafficChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Traffic Sources -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><i class="fas fa-share-alt"></i> Traffic Sources</h4>
                    </div>
                    <div class="chart-body">
                        <?php foreach($analytics_data['traffic_sources'] as $source): ?>
                        <div class="source-item">
                            <div class="source-info">
                                <div class="source-icon <?php echo strtolower(str_replace(' ', '', $source['source'])); ?>">
                                    <i class="fas fa-<?php 
                                        echo $source['source'] == 'Organic Search' ? 'search' :
                                             ($source['source'] == 'Direct' ? 'link' :
                                             ($source['source'] == 'Social Media' ? 'thumbs-up' :
                                             ($source['source'] == 'Referral' ? 'external-link-alt' : 'envelope')));
                                    ?>"></i>
                                </div>
                                <div class="source-details">
                                    <h6><?php echo $source['source']; ?></h6>
                                    <div class="source-stats"><?php echo number_format($source['visitors']); ?> visitors</div>
                                </div>
                            </div>
                            <div class="source-percentage"><?php echo $source['percentage']; ?>%</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Bottom Grid -->
            <div class="bottom-grid">
                <!-- Popular Posts -->
                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-fire"></i> Top Performing Posts</h4>
                    </div>
                    <div class="analytics-card-body">
                        <?php foreach($analytics_data['popular_posts'] as $index => $post): ?>
                        <div class="post-item">
                            <div class="post-info">
                                <div class="post-title"><?php echo $index + 1; ?>. <?php echo htmlspecialchars($post['title']); ?></div>
                                <div class="post-stats">
                                    <span><i class="fas fa-eye"></i> <?php echo number_format($post['views']); ?> views</span>
                                    <span><i class="fas fa-comment"></i> 24 comments</span>
                                    <span><i class="fas fa-share"></i> 156 shares</span>
                                </div>
                            </div>
                            <div class="post-engagement"><?php echo $post['engagement']; ?>% engagement</div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Geographic Data -->
                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-globe"></i> Top Countries</h4>
                    </div>
                    <div class="analytics-card-body">
                        <?php foreach($analytics_data['top_countries'] as $country): ?>
                        <div class="country-item">
                            <div class="country-info">
                                <span class="country-flag"><?php echo $country['flag']; ?></span>
                                <span class="country-name"><?php echo $country['country']; ?></span>
                            </div>
                            <span class="country-visitors"><?php echo number_format($country['visitors']); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Device Statistics -->
                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-mobile-alt"></i> Device Usage</h4>
                    </div>
                    <div class="analytics-card-body">
                        <div class="device-chart">
                            <canvas id="deviceChart"></canvas>
                        </div>
                        <div class="device-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: #667eea;"></div>
                                <span>Desktop (52.3%)</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #4ecdc4;"></div>
                                <span>Mobile (38.7%)</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #ffe66d;"></div>
                                <span>Tablet (9.0%)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Real-time Stats -->
                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-broadcast-tower"></i> Real-time Activity</h4>
                    </div>
                    <div class="analytics-card-body">
                        <div class="realtime-stats">
                            <div class="realtime-number" id="realtimeVisitors">0</div>
                            <div class="realtime-label">
                                <span class="pulse-dot"></span>
                                Active visitors right now
                            </div>
                        </div>
                        
                        <div style="margin-top: 20px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <span style="font-weight: 600;">Page views in last hour</span>
                                <span style="color: var(--admin-success); font-weight: 700;">2,847</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <span style="font-weight: 600;">New visitors today</span>
                                <span style="color: var(--admin-primary); font-weight: 700;">1,523</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="font-weight: 600;">Bounce rate today</span>
                                <span style="color: var(--admin-warning); font-weight: 700;">32.1%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    let trafficChart, deviceChart;
    let currentTimePeriod = 'month';

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    // Animated Counter
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-number[data-count]');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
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

    // Initialize Traffic Chart
    function initTrafficChart() {
        const ctx = document.getElementById('trafficChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.3)');
        gradient.addColorStop(1, 'rgba(102, 126, 234, 0.05)');

        trafficChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Visitors',
                    data: [15200, 19800, 28500, 32400],
                    borderColor: '#667eea',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#667eea',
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
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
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

    // Initialize Device Chart
    function initDeviceChart() {
        const ctx = document.getElementById('deviceChart').getContext('2d');
        
        deviceChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Desktop', 'Mobile', 'Tablet'],
                datasets: [{
                    data: [52.3, 38.7, 9.0],
                    backgroundColor: ['#667eea', '#4ecdc4', '#ffe66d'],
                    borderWidth: 0,
                    cutout: '60%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Real-time Visitors Animation
    function animateRealtimeVisitors() {
        const element = document.getElementById('realtimeVisitors');
        let count = 0;
        const target = Math.floor(Math.random() * 50) + 150; // Random between 150-200
        
        const updateCount = () => {
            count += Math.ceil(target / 30);
            if (count < target) {
                element.textContent = count;
                requestAnimationFrame(updateCount);
            } else {
                element.textContent = target;
                
                // Update periodically
                setTimeout(() => {
                    animateRealtimeVisitors();
                }, 5000 + Math.random() * 10000); // 5-15 seconds
            }
        };
        
        updateCount();
    }

    // Time Period Change
    function changeTimePeriod(period) {
        currentTimePeriod = period;
        
        // Update active button
        document.querySelectorAll('.time-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        
        // Update charts with new data
        updateChartsForPeriod(period);
    }

    function updateChartsForPeriod(period) {
        // Mock data updates based on period
        const mockData = {
            'today': [1200, 1500, 1800, 2200],
            'week': [8500, 9200, 11400, 13600],
            'month': [15200, 19800, 28500, 32400],
            'quarter': [45600, 52300, 67800, 78900],
            'year': [156000, 189000, 234000, 278000]
        };
        
        if (trafficChart && mockData[period]) {
            trafficChart.data.datasets[0].data = mockData[period];
            trafficChart.update('active');
        }
    }

    function updateTrafficChart(metric) {
        if (!trafficChart) return;
        
        const mockData = {
            'visitors': [15200, 19800, 28500, 32400],
            'pageviews': [45600, 59400, 85500, 97200],
            'sessions': [12800, 16200, 23400, 28900]
        };
        
        trafficChart.data.datasets[0].data = mockData[metric];
        trafficChart.data.datasets[0].label = metric.charAt(0).toUpperCase() + metric.slice(1);
        trafficChart.update('active');
    }

    function exportAnalytics() {
        showNotification('Exporting analytics report... Download will start shortly.', 'info');
        // In real implementation, trigger download
    }

    function refreshData() {
        const button = event.target;
        const originalContent = button.innerHTML;
        button.innerHTML = '<span class="loading"></span> Refreshing...';
        button.disabled = true;

        // Simulate API call
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
            
            // Refresh charts and counters
            animateCounters();
            animateRealtimeVisitors();
            
            showNotification('Analytics data refreshed successfully!', 'success');
        }, 2000);
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `message ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
            ${message}
        `;
        
        document.querySelector('.content').insertBefore(notification, document.querySelector('.content').firstChild);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Initialize everything
    document.addEventListener('DOMContentLoaded', function() {
        animateCounters();
        initTrafficChart();
        initDeviceChart();
        animateRealtimeVisitors();
        
        // Add stagger animation to cards
        const cards = document.querySelectorAll('.analytics-stat-card, .analytics-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-fade-in');
        });
    });
    </script>
</body>
</html>