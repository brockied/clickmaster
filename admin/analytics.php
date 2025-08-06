<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';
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
            position: relative;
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

        /* Loading Spinner */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border-left-color: #667eea;
            animation: spin 1s ease infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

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

    <div class="content">
        <div class="content-header">
            <div>
                <h1><i class="fas fa-chart-line"></i> Analytics Dashboard</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Track your website performance and user engagement
                </p>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    <i class="fas fa-clock"></i> <?php echo gmdate('Y-m-d H:i:s'); ?> UTC
                    &nbsp;&nbsp;|&nbsp;&nbsp;
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['admin']); ?>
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
            <div class="time-selector">
                <h3><i class="fas fa-calendar-alt"></i> Analytics Overview</h3>
                <div class="time-buttons">
                    <button class="time-btn" data-period="today" onclick="fetchAnalyticsData('today', this)">Today</button>
                    <button class="time-btn" data-period="7days" onclick="fetchAnalyticsData('7days', this)">7 Days</button>
                    <button class="time-btn active" data-period="30days" onclick="fetchAnalyticsData('30days', this)">30 Days</button>
                    <button class="time-btn" data-period="90days" onclick="fetchAnalyticsData('90days', this)">90 Days</button>
                    <button class="time-btn" data-period="1year" onclick="fetchAnalyticsData('1year', this)">1 Year</button>
                </div>
            </div>

            <div class="analytics-stats-grid" id="statsGrid">
                <div class="analytics-stat-card visitors">
                    <div class="stat-header">
                        <div class="stat-content">
                            <div class="stat-number" id="total_visitors">...</div>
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
                            <div class="stat-number" id="total_pageviews">...</div>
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
                            <div class="stat-number" id="bounce_rate">...</div>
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
                            <div class="stat-number" id="avg_session_duration">...</div>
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
                            <div class="stat-number" id="conversion_rate">...</div>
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
                            <div class="stat-number" id="total_subscribers">...</div>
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

            <div class="charts-grid">
                <div class="chart-container">
                    <div class="chart-header">
                        <h4><i class="fas fa-chart-area"></i> Website Traffic</h4>
                        <select onchange="updateTrafficChart(this.value)" style="padding: 8px 12px; border-radius: 6px; border: 1px solid #ddd;">
                            <option value="visitors">Visitors</option>
                            <option value="pageviews">Page Views</option>
                            <option value="sessions">Sessions</option>
                        </select>
                    </div>
                    <div class="chart-body" id="traffic-chart-body">
                        <div class="loading-overlay active" id="chart-loader"><div class="spinner"></div></div>
                        <div class="chart-canvas">
                            <canvas id="trafficChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="chart-container">
                    <div class="chart-header">
                        <h4><i class="fas fa-share-alt"></i> Traffic Sources</h4>
                    </div>
                    <div class="chart-body" id="traffic-sources-body">
                        <div class="loading-overlay active" id="sources-loader"><div class="spinner"></div></div>
                    </div>
                </div>
            </div>

            <div class="bottom-grid">
                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-fire"></i> Popular Posts</h4>
                    </div>
                    <div class="analytics-card-body" id="popular-posts-body">
                        <div class="loading-overlay active" id="posts-loader"><div class="spinner"></div></div>
                    </div>
                </div>

                <div class="analytics-card">
                    <div class="analytics-card-header">
                        <h4><i class="fas fa-globe-americas"></i> Top Countries</h4>
                    </div>
                    <div class="analytics-card-body" id="top-countries-body">
                        <div class="loading-overlay active" id="countries-loader"><div class="spinner"></div></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let trafficChart;
            let currentData = {};

            // Function to fetch data from the server
            window.fetchAnalyticsData = function(period, element = null) {
                // Show loading spinners
                document.querySelectorAll('.loading-overlay').forEach(el => el.classList.add('active'));

                // Update active button
                document.querySelectorAll('.time-btn').forEach(btn => btn.classList.remove('active'));
                if (element) {
                    element.classList.add('active');
                }

                fetch(`get_analytics_data.php?period=${period}`)
                    .then(response => response.json())
                    .then(data => {
                        // Store fetched data globally
                        currentData = data;

                        // Hide loading spinners
                        document.querySelectorAll('.loading-overlay').forEach(el => el.classList.remove('active'));

                        if (data.error) {
                            alert(data.error);
                            return;
                        }

                        // Update overview stats
                        document.getElementById('total_visitors').textContent = data.overview.total_visitors.toLocaleString();
                        document.getElementById('total_pageviews').textContent = data.overview.total_pageviews.toLocaleString();
                        document.getElementById('total_subscribers').textContent = data.overview.total_subscribers.toLocaleString();
                        document.getElementById('bounce_rate').textContent = `${data.overview.bounce_rate}%`;
                        document.getElementById('avg_session_duration').textContent = formatSeconds(data.overview.avg_session_duration);
                        document.getElementById('conversion_rate').textContent = `${data.overview.conversion_rate}%`;

                        // Update traffic sources
                        updateTrafficSources(data.traffic_sources);

                        // Update popular posts
                        updatePopularPosts(data.popular_posts);

                        // Update top countries
                        updateTopCountries(data.top_countries);

                        // Update chart data and labels
                        updateTrafficChart('visitors');
                    })
                    .catch(error => {
                        document.querySelectorAll('.loading-overlay').forEach(el => el.classList.remove('active'));
                        console.error('Error fetching analytics data:', error);
                        alert('Failed to fetch analytics data. Check console for details.');
                    });
            };

            // Function to make the Refresh button work
            window.refreshData = function() {
                const activeBtn = document.querySelector('.time-btn.active');
                const period = activeBtn ? activeBtn.dataset.period : '30days';
                fetchAnalyticsData(period, activeBtn);
            };

            // Function to make the Export Report button work
            window.exportAnalytics = function() {
                if (Object.keys(currentData).length === 0) {
                    alert('No data to export. Please refresh the dashboard first.');
                    return;
                }

                const postData = currentData.popular_posts;
                if (!postData || postData.length === 0) {
                    alert('No popular posts data to export.');
                    return;
                }

                let csvContent = "data:text/csv;charset=utf-8,";
                csvContent += "Title,Views,Engagement\n";

                postData.forEach(post => {
                    let row = [
                        `"${post.title.replace(/"/g, '""')}"`, // Handle commas and quotes in title
                        post.views,
                        post.engagement
                    ];
                    csvContent += row.join(",") + "\n";
                });

                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", `analytics-report-${new Date().toISOString().slice(0, 10)}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            };

            // Helper to format seconds into minutes:seconds
            function formatSeconds(seconds) {
                const minutes = Math.floor(seconds / 60);
                const remainingSeconds = seconds % 60;
                return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
            }

            // Function to update the traffic sources section
            function updateTrafficSources(sources) {
                const container = document.getElementById('traffic-sources-body');
                container.innerHTML = '';
                const icons = {
                    'Direct': 'link',
                    'Organic Search': 'search',
                    'Social Media': 'thumbs-up',
                    'Referral': 'external-link-alt'
                };
                sources.forEach(source => {
                    container.innerHTML += `
                        <div class="source-item">
                            <div class="source-info">
                                <div class="source-icon ${source.source.toLowerCase().replace(' ', '')}">
                                    <i class="fas fa-${icons[source.source]}"></i>
                                </div>
                                <div class="source-details">
                                    <h6>${source.source}</h6>
                                    <div class="source-stats">${source.visitors.toLocaleString()} visitors</div>
                                </div>
                            </div>
                            <div class="source-percentage">${source.percentage}%</div>
                        </div>
                    `;
                });
            }

            // Function to update the popular posts section
            function updatePopularPosts(posts) {
                const container = document.getElementById('popular-posts-body');
                container.innerHTML = '';
                if (posts.length === 0) {
                    container.innerHTML = '<p>No popular posts to display for this period.</p>';
                    return;
                }
                posts.forEach(post => {
                    container.innerHTML += `
                        <div class="post-item">
                            <div class="post-info">
                                <div class="post-title">${post.title}</div>
                                <div class="post-stats">
                                    <span><i class="fas fa-eye"></i> ${post.views.toLocaleString()} views</span>
                                    <span class="post-engagement">${post.engagement}% Engagement</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            // Function to update the top countries section
            function updateTopCountries(countries) {
                const container = document.getElementById('top-countries-body');
                container.innerHTML = '';
                if (countries.length === 0) {
                    container.innerHTML = '<p>No country data to display for this period.</p>';
                    return;
                }
                countries.forEach(country => {
                    container.innerHTML += `
                        <div class="country-item">
                            <div class="country-info">
                                <span class="country-flag">${country.flag}</span>
                                <span class="country-name">${country.country}</span>
                            </div>
                            <span class="country-visitors">${country.visitors.toLocaleString()} visitors</span>
                        </div>
                    `;
                });
            }

            // Initial chart setup
            const trafficCtx = document.getElementById('trafficChart').getContext('2d');
            trafficChart = new Chart(trafficCtx, {
                type: 'line',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Visitors',
                        data: [],
                        backgroundColor: 'rgba(102, 126, 234, 0.2)',
                        borderColor: '#667eea',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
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
                            beginAtZero: true
                        }
                    }
                }
            });

            // Update Traffic Chart function
            window.updateTrafficChart = function(type) {
                trafficChart.data.labels = currentData.traffic_chart_data.labels;
                trafficChart.data.datasets[0].data = currentData.traffic_chart_data.data;
                trafficChart.data.datasets[0].label = type;
                trafficChart.update();
            }

            // Sidebar toggle for mobile
            window.toggleSidebar = function() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('active');
            }

            // Fetch data for the default 30-day period on page load
            fetchAnalyticsData('30days', document.querySelector('.time-btn.active'));
        });
    </script>
</body>
</html>