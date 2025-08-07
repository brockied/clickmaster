<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $settings_updated = [];
        
        // General Settings
        if (isset($_POST['site_name'])) $settings_updated['site_name'] = $_POST['site_name'];
        if (isset($_POST['site_description'])) $settings_updated['site_description'] = $_POST['site_description'];
        if (isset($_POST['posts_per_page'])) $settings_updated['posts_per_page'] = $_POST['posts_per_page'];
        if (isset($_POST['allow_comments'])) $settings_updated['allow_comments'] = $_POST['allow_comments'];
        if (isset($_POST['comment_moderation'])) $settings_updated['comment_moderation'] = $_POST['comment_moderation'];
        
        // SEO Settings
        if (isset($_POST['google_analytics'])) $settings_updated['google_analytics'] = $_POST['google_analytics'];
        if (isset($_POST['facebook_pixel'])) $settings_updated['facebook_pixel'] = $_POST['facebook_pixel'];
        
        // YouTube API Settings
        if (isset($_POST['youtube_api_key'])) $settings_updated['youtube_api_key'] = $_POST['youtube_api_key'];
        
        // Email Settings
        if (isset($_POST['smtp_host'])) $settings_updated['smtp_host'] = $_POST['smtp_host'];
        if (isset($_POST['smtp_username'])) $settings_updated['smtp_username'] = $_POST['smtp_username'];
        if (isset($_POST['smtp_password']) && !empty($_POST['smtp_password'])) {
            $settings_updated['smtp_password'] = $_POST['smtp_password'];
        }
        if (isset($_POST['smtp_port'])) $settings_updated['smtp_port'] = $_POST['smtp_port'];
        if (isset($_POST['smtp_encryption'])) $settings_updated['smtp_encryption'] = $_POST['smtp_encryption'];
        
        // Social Media Settings
        if (isset($_POST['social_facebook'])) $settings_updated['social_facebook'] = $_POST['social_facebook'];
        if (isset($_POST['social_twitter'])) $settings_updated['social_twitter'] = $_POST['social_twitter'];
        if (isset($_POST['social_youtube'])) $settings_updated['social_youtube'] = $_POST['social_youtube'];
        if (isset($_POST['social_instagram'])) $settings_updated['social_instagram'] = $_POST['social_instagram'];
        if (isset($_POST['social_tiktok'])) $settings_updated['social_tiktok'] = $_POST['social_tiktok'];
        
        // Appearance Settings
        if (isset($_POST['theme_primary_color'])) $settings_updated['theme_primary_color'] = $_POST['theme_primary_color'];
        if (isset($_POST['theme_secondary_color'])) $settings_updated['theme_secondary_color'] = $_POST['theme_secondary_color'];
        
        // Performance Settings
        if (isset($_POST['enable_caching'])) $settings_updated['enable_caching'] = $_POST['enable_caching'];
        if (isset($_POST['cache_duration'])) $settings_updated['cache_duration'] = $_POST['cache_duration'];
        if (isset($_POST['maintenance_mode'])) $settings_updated['maintenance_mode'] = $_POST['maintenance_mode'];
        if (isset($_POST['registration_enabled'])) $settings_updated['registration_enabled'] = $_POST['registration_enabled'];
        
        // Handle file uploads (logo, favicon)
        if (!empty($_FILES['site_logo']['name'])) {
            $upload_dir = '../assets/uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $logo_file = $upload_dir . 'logo_' . time() . '_' . $_FILES['site_logo']['name'];
            if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $logo_file)) {
                $settings_updated['site_logo'] = str_replace('../', '', $logo_file);
            }
        }
        
        if (!empty($_FILES['site_favicon']['name'])) {
            $upload_dir = '../assets/uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $favicon_file = $upload_dir . 'favicon_' . time() . '_' . $_FILES['site_favicon']['name'];
            if (move_uploaded_file($_FILES['site_favicon']['tmp_name'], $favicon_file)) {
                $settings_updated['site_favicon'] = str_replace('../', '', $favicon_file);
            }
        }
        
        // Save settings to database
        foreach($settings_updated as $key => $value) {
            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_key, setting_value) 
                VALUES (?, ?) 
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");
            $stmt->execute([$key, $value]);
        }
        
        $message = "Settings updated successfully!";
        $success = true;
        
    } catch (Exception $e) {
        $message = "Error updating settings: " . $e->getMessage();
        $success = false;
    }
}

// Get current settings from database
$current_settings = [
    'site_name' => 'My Tutorial Site',
    'site_description' => 'Your source for viral Windows tutorials and tech secrets',
    'site_logo' => '',
    'site_favicon' => '',
    'posts_per_page' => '10',
    'allow_comments' => 'true',
    'comment_moderation' => 'true',
    'google_analytics' => '',
    'facebook_pixel' => '',
    'youtube_api_key' => '',
    'smtp_host' => '',
    'smtp_username' => '',
    'smtp_password' => '',
    'smtp_port' => '587',
    'smtp_encryption' => 'tls',
    'social_facebook' => '',
    'social_twitter' => '',
    'social_youtube' => '',
    'social_instagram' => '',
    'social_tiktok' => '',
    'theme_primary_color' => '#667eea',
    'theme_secondary_color' => '#764ba2',
    'enable_caching' => 'true',
    'cache_duration' => '3600',
    'maintenance_mode' => 'false',
    'registration_enabled' => 'false'
];

// Fetch actual settings from database
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $current_settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (PDOException $e) {
    // Use defaults if table doesn't exist
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="assets/js/admin.js" defer></script>
    
    <style>
        /* Settings page specific styles */
        .settings-tabs {
            display: flex;
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .tab-button {
            flex: 1;
            padding: 20px;
            border: none;
            background: white;
            color: var(--admin-text);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border-bottom: 3px solid transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 0.9rem;
        }
        
        .tab-button:hover {
            background: #f8f9fa;
        }
        
        .tab-button.active {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            border-bottom-color: var(--admin-accent);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .settings-section {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 25px;
        }
        
        .section-header {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 25px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        
        .section-header h3 {
            margin: 0;
            color: var(--admin-text);
            font-size: 1.3rem;
            font-weight: 600;
        }
        
        .section-header p {
            margin: 5px 0 0;
            color: var(--admin-text-light);
            font-size: 0.95rem;
        }
        
        .section-body {
            padding: 30px;
        }
        
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .setting-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .setting-label {
            font-weight: 600;
            color: var(--admin-text);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }
        
        .setting-description {
            font-size: 0.85rem;
            color: var(--admin-text-light);
            margin-bottom: 5px;
            line-height: 1.4;
        }
        
        .color-picker-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .color-preview {
            width: 40px;
            height: 40px;
            border-radius: var(--border-radius);
            border: 2px solid #e9ecef;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .color-preview:hover {
            border-color: var(--admin-primary);
            transform: scale(1.05);
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: var(--transition);
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: var(--transition);
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        .youtube-api-section {
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.05), rgba(255, 0, 0, 0.1));
            border: 2px solid rgba(255, 0, 0, 0.2);
            border-radius: var(--border-radius);
            padding: 25px;
            margin-top: 20px;
        }
        
        .youtube-api-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .youtube-api-header h4 {
            margin: 0;
            color: #c4302b;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .api-instructions {
            background: rgba(255, 255, 255, 0.8);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .api-instructions h5 {
            margin: 0 0 15px;
            color: var(--admin-text);
            font-weight: 600;
        }
        
        .api-instructions ol {
            margin: 0;
            padding-left: 20px;
        }
        
        .api-instructions li {
            margin-bottom: 8px;
            line-height: 1.5;
        }
        
        .api-instructions a {
            color: #1976d2;
            text-decoration: none;
            font-weight: 600;
        }
        
        .api-instructions a:hover {
            text-decoration: underline;
        }
        
        .api-test-section {
            margin-top: 20px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: var(--border-radius);
        }
        
        .test-url-input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            margin-bottom: 15px;
            font-size: 0.9rem;
        }
        
        .test-api-btn {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .test-api-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 0, 0, 0.3);
        }
        
        .test-result {
            margin-top: 15px;
            padding: 15px;
            border-radius: var(--border-radius);
            font-weight: 500;
        }
        
        .test-result.success {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .test-result.error {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        @media (max-width: 768px) {
            .settings-tabs {
                flex-wrap: wrap;
            }
            
            .tab-button {
                flex-basis: 50%;
                font-size: 0.8rem;
                padding: 15px 10px;
            }
            
            .settings-grid {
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
            <p>System Settings</p>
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
                <a href="analytics.php">
                    <i class="fas fa-chart-line"></i>
                    Analytics
                </a>
            </div>
            
            <div class="menu-section">
                <div class="menu-section-title">System</div>
                <a href="settings.php" class="active">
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
                <h1><i class="fas fa-cog"></i> Site Settings</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Configure your website's behavior and appearance
                </p>
            </div>
            <div class="header-actions">
                <button class="btn btn-success" onclick="saveAllSettings()">
                    <i class="fas fa-save"></i>
                    Save All Changes
                </button>
                <button class="btn btn-danger" onclick="resetData()">
                    <i class="fas fa-trash-alt"></i>
                    Reset All Post Views
                </button>
            </div>
        </div>

        <?php if($message): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Settings Tabs -->
        <div class="settings-tabs">
            <button class="tab-button active" onclick="switchTab('general')" id="general-tab">
                <i class="fas fa-cog"></i>
                General
            </button>
            <button class="tab-button" onclick="switchTab('api')" id="api-tab">
                <i class="fab fa-youtube"></i>
                YouTube API
            </button>
            <button class="tab-button" onclick="switchTab('appearance')" id="appearance-tab">
                <i class="fas fa-palette"></i>
                Appearance
            </button>
            <button class="tab-button" onclick="switchTab('email')" id="email-tab">
                <i class="fas fa-envelope"></i>
                Email
            </button>
            <button class="tab-button" onclick="switchTab('social')" id="social-tab">
                <i class="fas fa-share-alt"></i>
                Social Media
            </button>
            <button class="tab-button" onclick="switchTab('advanced')" id="advanced-tab">
                <i class="fas fa-server"></i>
                Advanced
            </button>
        </div>

        <form method="post" enctype="multipart/form-data" id="settingsForm">
            <!-- General Settings Tab -->
            <div class="tab-content active" id="general-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-info-circle"></i> Site Information</h3>
                        <p>Basic information about your website</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-tag"></i>
                                    Site Name
                                </label>
                                <div class="setting-description">
                                    The name of your website that appears in the header and browser title
                                </div>
                                <input type="text" name="site_name" class="form-control" 
                                       value="<?php echo htmlspecialchars($current_settings['site_name']); ?>" required>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-align-left"></i>
                                    Site Description
                                </label>
                                <div class="setting-description">
                                    A brief description of your website for search engines and social media
                                </div>
                                <textarea name="site_description" class="form-control" rows="3" required><?php echo htmlspecialchars($current_settings['site_description']); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-sliders-h"></i> Content Settings</h3>
                        <p>Configure how content is displayed and managed</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-list"></i>
                                    Posts per Page
                                </label>
                                <div class="setting-description">
                                    Number of posts to display on category and archive pages
                                </div>
                                <input type="number" name="posts_per_page" class="form-control" min="1" max="50"
                                       value="<?php echo $current_settings['posts_per_page']; ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-comments"></i>
                                    Allow Comments
                                </label>
                                <div class="setting-description">
                                    Enable or disable comments on new posts by default
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="allow_comments" <?php echo $current_settings['allow_comments'] === 'true' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-user-check"></i>
                                    Comment Moderation
                                </label>
                                <div class="setting-description">
                                    Require admin approval before comments are published
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="comment_moderation" <?php echo $current_settings['comment_moderation'] === 'true' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-chart-line"></i> Analytics</h3>
                        <p>Connect your analytics and tracking tools</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-google"></i>
                                    Google Analytics ID
                                </label>
                                <div class="setting-description">
                                    Your Google Analytics tracking ID (e.g., G-XXXXXXXXXX)
                                </div>
                                <input type="text" name="google_analytics" class="form-control" 
                                       placeholder="G-XXXXXXXXXX"
                                       value="<?php echo htmlspecialchars($current_settings['google_analytics']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-facebook"></i>
                                    Facebook Pixel ID
                                </label>
                                <div class="setting-description">
                                    Your Facebook Pixel ID for tracking conversions
                                </div>
                                <input type="text" name="facebook_pixel" class="form-control" 
                                       placeholder="XXXXXXXXXXXXXXX"
                                       value="<?php echo htmlspecialchars($current_settings['facebook_pixel']); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- YouTube API Tab -->
            <div class="tab-content" id="api-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fab fa-youtube"></i> YouTube API Configuration</h3>
                        <p>Configure YouTube integration for enhanced video features</p>
                    </div>
                    <div class="section-body">
                        <div class="youtube-api-section">
                            <div class="youtube-api-header">
                                <i class="fab fa-youtube" style="font-size: 2rem; color: #ff0000;"></i>
                                <h4>YouTube Data API v3</h4>
                            </div>
                            
                            <div class="api-instructions">
                                <h5><i class="fas fa-info-circle"></i> How to get your YouTube API Key:</h5>
                                <ol>
                                    <li>Go to the <a href="https://console.developers.google.com/" target="_blank">Google Cloud Console</a></li>
                                    <li>Create a new project or select an existing one</li>
                                    <li>Enable the <strong>YouTube Data API v3</strong> from the API Library</li>
                                    <li>Go to <strong>Credentials</strong> and click <strong>Create Credentials</strong></li>
                                    <li>Select <strong>API Key</strong> and copy your new key</li>
                                    <li>Optionally restrict the key to your domain for security</li>
                                </ol>
                                
                                <div style="margin-top: 15px; padding: 15px; background: rgba(33, 150, 243, 0.1); border-radius: 8px; border-left: 4px solid #2196f3;">
                                    <strong><i class="fas fa-lightbulb"></i> Benefits of adding API key:</strong>
                                    <ul style="margin: 10px 0 0; padding-left: 20px;">
                                        <li>Automatic video title and description fetching</li>
                                        <li>Video duration and view count display</li>
                                        <li>Thumbnail optimization</li>
                                        <li>Better video validation and error handling</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-key"></i>
                                    YouTube API Key
                                </label>
                                <div class="setting-description">
                                    Your YouTube Data API v3 key from Google Cloud Console
                                </div>
                                <input type="text" name="youtube_api_key" class="form-control" 
                                       placeholder="AIzaSyAAAAAAAAAAAAAAAAAAAAAAAAAAAAA"
                                       value="<?php echo htmlspecialchars($current_settings['youtube_api_key']); ?>">
                            </div>
                            
                            <div class="api-test-section">
                                <h5><i class="fas fa-flask"></i> Test Your API Key</h5>
                                <p style="margin-bottom: 15px; color: var(--admin-text-light);">
                                    Enter a YouTube URL to test if your API key is working correctly:
                                </p>
                                <input type="url" class="test-url-input" id="testYouTubeUrl" 
                                       placeholder="https://www.youtube.com/watch?v=dQw4w9WgXcQ">
                                <button type="button" class="test-api-btn" onclick="testYouTubeAPI()">
                                    <i class="fas fa-play"></i> Test API Key
                                </button>
                                <div id="testResult"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Appearance Settings Tab -->
            <div class="tab-content" id="appearance-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-palette"></i> Theme Colors</h3>
                        <p>Customize your website's color scheme</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-circle" style="color: #667eea;"></i>
                                    Primary Color
                                </label>
                                <div class="setting-description">
                                    Main brand color used for buttons, links, and accents
                                </div>
                                <div class="color-picker-container">
                                    <div class="color-preview" id="primaryColorPreview" 
                                         style="background-color: <?php echo $current_settings['theme_primary_color']; ?>"
                                         onclick="openColorPicker('primary')"></div>
                                    <input type="text" name="theme_primary_color" class="form-control" 
                                           value="<?php echo $current_settings['theme_primary_color']; ?>" 
                                           id="primaryColorInput">
                                </div>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-circle" style="color: #764ba2;"></i>
                                    Secondary Color
                                </label>
                                <div class="setting-description">
                                    Secondary color used for gradients and secondary elements
                                </div>
                                <div class="color-picker-container">
                                    <div class="color-preview" id="secondaryColorPreview" 
                                         style="background-color: <?php echo $current_settings['theme_secondary_color']; ?>"
                                         onclick="openColorPicker('secondary')"></div>
                                    <input type="text" name="theme_secondary_color" class="form-control" 
                                           value="<?php echo $current_settings['theme_secondary_color']; ?>" 
                                           id="secondaryColorInput">
                                </div>
                            </div>
                        </div>
                        
                        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: var(--border-radius);">
                            <h4 style="margin: 0 0 15px; color: var(--admin-text);">
                                <i class="fas fa-eye"></i> Live Preview
                            </h4>
                            <div id="colorPreview" style="padding: 20px; border-radius: 8px; color: white; background: linear-gradient(135deg, <?php echo $current_settings['theme_primary_color']; ?>, <?php echo $current_settings['theme_secondary_color']; ?>);">
                                <h5 style="margin: 0 0 10px;">Sample Header</h5>
                                <p style="margin: 0; opacity: 0.9;">This is how your new colors will look on the website.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Settings Tab -->
            <div class="tab-content" id="email-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-server"></i> SMTP Configuration</h3>
                        <p>Configure email sending for newsletters and notifications</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-server"></i>
                                    SMTP Host
                                </label>
                                <input type="text" name="smtp_host" class="form-control" 
                                       placeholder="smtp.gmail.com"
                                       value="<?php echo htmlspecialchars($current_settings['smtp_host']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-user"></i>
                                    SMTP Username
                                </label>
                                <input type="text" name="smtp_username" class="form-control" 
                                       placeholder="your-email@gmail.com"
                                       value="<?php echo htmlspecialchars($current_settings['smtp_username']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-lock"></i>
                                    SMTP Password
                                </label>
                                <input type="password" name="smtp_password" class="form-control" 
                                       placeholder="Leave blank to keep current password">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-network-wired"></i>
                                    SMTP Port
                                </label>
                                <input type="number" name="smtp_port" class="form-control" 
                                       value="<?php echo htmlspecialchars($current_settings['smtp_port']); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media Tab -->
            <div class="tab-content" id="social-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-share-alt"></i> Social Media Links</h3>
                        <p>Add your social media profiles for sharing and follow buttons</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-facebook" style="color: #1877f2;"></i>
                                    Facebook Page
                                </label>
                                <input type="url" name="social_facebook" class="form-control" 
                                       placeholder="https://facebook.com/yourpage"
                                       value="<?php echo htmlspecialchars($current_settings['social_facebook']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-twitter" style="color: #1da1f2;"></i>
                                    Twitter Profile
                                </label>
                                <input type="url" name="social_twitter" class="form-control" 
                                       placeholder="https://twitter.com/yourusername"
                                       value="<?php echo htmlspecialchars($current_settings['social_twitter']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-youtube" style="color: #ff0000;"></i>
                                    YouTube Channel
                                </label>
                                <input type="url" name="social_youtube" class="form-control" 
                                       placeholder="https://youtube.com/c/yourchannel"
                                       value="<?php echo htmlspecialchars($current_settings['social_youtube']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-instagram" style="color: #e4405f;"></i>
                                    Instagram Profile
                                </label>
                                <input type="url" name="social_instagram" class="form-control" 
                                       placeholder="https://instagram.com/yourusername"
                                       value="<?php echo htmlspecialchars($current_settings['social_instagram']); ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fab fa-tiktok" style="color: #000000;"></i>
                                    TikTok Profile
                                </label>
                                <input type="url" name="social_tiktok" class="form-control" 
                                       placeholder="https://tiktok.com/@yourusername"
                                       value="<?php echo htmlspecialchars($current_settings['social_tiktok']); ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advanced Settings Tab -->
            <div class="tab-content" id="advanced-content">
                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-tachometer-alt"></i> Performance</h3>
                        <p>Optimize your website's speed and performance</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-rocket"></i>
                                    Enable Caching
                                </label>
                                <div class="setting-description">
                                    Cache pages to improve loading speed
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="enable_caching" <?php echo $current_settings['enable_caching'] === 'true' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-clock"></i>
                                    Cache Duration (seconds)
                                </label>
                                <input type="number" name="cache_duration" class="form-control" 
                                       value="<?php echo $current_settings['cache_duration']; ?>">
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-wrench"></i>
                                    Maintenance Mode
                                </label>
                                <div class="setting-description">
                                    Show maintenance page to visitors (admins can still access)
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="maintenance_mode" <?php echo $current_settings['maintenance_mode'] === 'true' ? 'checked' : ''; ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden submit button for form -->
            <input type="submit" style="display: none;" id="hiddenSubmit">
        </form>
    </div>

    <script>
    let currentTab = 'general';

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        // Show selected tab content
        document.getElementById(tabName + '-content').classList.add('active');
        document.getElementById(tabName + '-tab').classList.add('active');
        
        currentTab = tabName;
    }

    function saveAllSettings() {
        document.getElementById('settingsForm').submit();
    }

    function resetData() {
        if (confirm('Are you sure you want to reset all post view counts? This action cannot be undone.')) {
            fetch('reset_analytics.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('All post view counts have been reset to 0.', 'success');
                    } else {
                        showNotification('Failed to reset data: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error resetting analytics data:', error);
                    showNotification('An error occurred while resetting the data.', 'error');
                });
        }
    }

    function openColorPicker(type) {
        const input = document.getElementById(type + 'ColorInput');
        const tempInput = document.createElement('input');
        tempInput.type = 'color';
        tempInput.value = input.value;
        
        tempInput.addEventListener('change', function() {
            input.value = this.value;
            updateColorPreview(type, this.value);
        });
        
        tempInput.click();
    }

    function updateColorPreview(type, color) {
        const preview = document.getElementById(type + 'ColorPreview');
        preview.style.backgroundColor = color;
        
        // Update live preview
        const primaryColor = document.getElementById('primaryColorInput').value;
        const secondaryColor = document.getElementById('secondaryColorInput').value;
        const livePreview = document.getElementById('colorPreview');
        livePreview.style.background = `linear-gradient(135deg, ${primaryColor}, ${secondaryColor})`;
    }

    function testYouTubeAPI() {
        const testUrl = document.getElementById('testYouTubeUrl').value.trim();
        const apiKey = document.querySelector('input[name="youtube_api_key"]').value.trim();
        const resultDiv = document.getElementById('testResult');
        
        if (!testUrl) {
            resultDiv.innerHTML = '<div class="test-result error"><i class="fas fa-exclamation-triangle"></i> Please enter a YouTube URL to test.</div>';
            return;
        }
        
        if (!apiKey) {
            resultDiv.innerHTML = '<div class="test-result error"><i class="fas fa-exclamation-triangle"></i> Please enter your YouTube API key first.</div>';
            return;
        }
        
        // Extract video ID from URL
        const videoIdMatch = testUrl.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/);
        
        if (!videoIdMatch) {
            resultDiv.innerHTML = '<div class="test-result error"><i class="fas fa-exclamation-triangle"></i> Invalid YouTube URL format.</div>';
            return;
        }
        
        const videoId = videoIdMatch[1];
        resultDiv.innerHTML = '<div style="padding: 15px; text-align: center; color: #666;"><i class="fas fa-spinner fa-spin"></i> Testing API key...</div>';
        
        // Test the API key by making a request to YouTube API
        fetch(`https://www.googleapis.com/youtube/v3/videos?id=${videoId}&key=${apiKey}&part=snippet,statistics`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    resultDiv.innerHTML = `<div class="test-result error"><i class="fas fa-times-circle"></i> API Error: ${data.error.message}</div>`;
                } else if (data.items && data.items.length > 0) {
                    const video = data.items[0];
                    resultDiv.innerHTML = `
                        <div class="test-result success">
                            <i class="fas fa-check-circle"></i> <strong>API Key is working!</strong><br>
                            <strong>Video:</strong> ${video.snippet.title}<br>
                            <strong>Channel:</strong> ${video.snippet.channelTitle}<br>
                            <strong>Views:</strong> ${parseInt(video.statistics.viewCount).toLocaleString()}
                        </div>
                    `;
                } else {
                    resultDiv.innerHTML = '<div class="test-result error"><i class="fas fa-exclamation-triangle"></i> Video not found or API key invalid.</div>';
                }
            })
            .catch(error => {
                console.error('API Test Error:', error);
                resultDiv.innerHTML = '<div class="test-result error"><i class="fas fa-times-circle"></i> Error testing API key. Check console for details.</div>';
            });
    }

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `message ${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
            ${message}
        `;
        
        document.querySelector('.content').insertBefore(notification, document.querySelector('.content').firstChild);
        
        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Initialize color preview updates
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('primaryColorInput').addEventListener('change', function() {
            updateColorPreview('primary', this.value);
        });
        
        document.getElementById('secondaryColorInput').addEventListener('change', function() {
            updateColorPreview('secondary', this.value);
        });
        
        // Form validation
        document.getElementById('settingsForm').addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
            }
        });
    });
    </script>
</body>
</html>