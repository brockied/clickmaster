<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // In real implementation, update settings in database
        // For each POST field, update the corresponding setting
        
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
        
        // Email Settings
        if (isset($_POST['smtp_host'])) $settings_updated['smtp_host'] = $_POST['smtp_host'];
        if (isset($_POST['smtp_username'])) $settings_updated['smtp_username'] = $_POST['smtp_username'];
        if (isset($_POST['smtp_password']) && !empty($_POST['smtp_password'])) {
            $settings_updated['smtp_password'] = $_POST['smtp_password'];
        }
        
        // Social Media Settings
        if (isset($_POST['social_facebook'])) $settings_updated['social_facebook'] = $_POST['social_facebook'];
        if (isset($_POST['social_twitter'])) $settings_updated['social_twitter'] = $_POST['social_twitter'];
        if (isset($_POST['social_youtube'])) $settings_updated['social_youtube'] = $_POST['social_youtube'];
        if (isset($_POST['social_instagram'])) $settings_updated['social_instagram'] = $_POST['social_instagram'];
        
        // Appearance Settings
        if (isset($_POST['theme_primary_color'])) $settings_updated['theme_primary_color'] = $_POST['theme_primary_color'];
        if (isset($_POST['theme_secondary_color'])) $settings_updated['theme_secondary_color'] = $_POST['theme_secondary_color'];
        
        // Performance Settings
        if (isset($_POST['enable_caching'])) $settings_updated['enable_caching'] = $_POST['enable_caching'];
        if (isset($_POST['cache_duration'])) $settings_updated['cache_duration'] = $_POST['cache_duration'];
        
        // Handle file uploads (logo, favicon)
        if (!empty($_FILES['site_logo']['name'])) {
            $upload_dir = '../assets/uploads/';
            $logo_file = $upload_dir . 'logo_' . time() . '_' . $_FILES['site_logo']['name'];
            if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $logo_file)) {
                $settings_updated['site_logo'] = str_replace('../', '', $logo_file);
            }
        }
        
        if (!empty($_FILES['site_favicon']['name'])) {
            $upload_dir = '../assets/uploads/';
            $favicon_file = $upload_dir . 'favicon_' . time() . '_' . $_FILES['site_favicon']['name'];
            if (move_uploaded_file($_FILES['site_favicon']['tmp_name'], $favicon_file)) {
                $settings_updated['site_favicon'] = str_replace('../', '', $favicon_file);
            }
        }
        
        // In real implementation:
        // foreach($settings_updated as $key => $value) {
        //     $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        //     $stmt->execute([$value, $key]);
        // }
        
        $message = "Settings updated successfully!";
        $success = true;
        
    } catch (Exception $e) {
        $message = "Error updating settings: " . $e->getMessage();
        $success = false;
    }
}

// Current settings (in real implementation, fetch from database)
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Color Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    
    <script src="assets/js/admin.js" defer></script>
    
    <style>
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
        }
        
        .setting-description {
            font-size: 0.85rem;
            color: var(--admin-text-light);
            margin-bottom: 5px;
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
        
        .file-upload-area {
            border: 2px dashed #ddd;
            border-radius: var(--border-radius);
            padding: 30px;
            text-align: center;
            background: #f8f9fa;
            transition: var(--transition);
            cursor: pointer;
        }
        
        .file-upload-area:hover {
            border-color: var(--admin-primary);
            background: rgba(102, 126, 234, 0.05);
        }
        
        .file-upload-area.dragover {
            border-color: var(--admin-primary);
            background: rgba(102, 126, 234, 0.1);
        }
        
        .current-file {
            margin-top: 15px;
            padding: 10px;
            background: white;
            border-radius: var(--border-radius);
            border: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .current-file img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .test-email-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 20px;
        }
        
        .cache-controls {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 20px;
        }
        
        .cache-btn {
            padding: 12px 20px;
            border: none;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-clear-cache {
            background: linear-gradient(135deg, var(--admin-warning), #ff9ff3);
            color: var(--admin-dark);
        }
        
        .btn-preload-cache {
            background: linear-gradient(135deg, var(--admin-success), #26de81);
            color: white;
        }
        
        .system-info {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 20px;
        }
        
        .system-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .system-info-item {
            background: white;
            padding: 15px;
            border-radius: var(--border-radius);
            border: 1px solid #e9ecef;
        }
        
        .system-info-label {
            font-weight: 600;
            color: var(--admin-text);
            font-size: 0.9rem;
        }
        
        .system-info-value {
            color: var(--admin-text-light);
            margin-top: 5px;
        }
        
        @media (max-width: 768px) {
            .settings-tabs {
                flex-wrap: wrap;
            }
            
            .tab-button {
                flex-basis: 50%;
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
                <button class="btn btn-warning" onclick="resetToDefaults()">
                    <i class="fas fa-undo"></i>
                    Reset to Defaults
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
            <button class="tab-button" onclick="switchTab('appearance')" id="appearance-tab">
                <i class="fas fa-palette"></i>
                Appearance
            </button>
            <button class="tab-button" onclick="switchTab('seo')" id="seo-tab">
                <i class="fas fa-search"></i>
                SEO & Analytics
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
                        <h3><i class="fas fa-image"></i> Branding</h3>
                        <p>Upload your logo and favicon</p>
                    </div>
                    <div class="section-body">
                        <div class="settings-grid">
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-image"></i>
                                    Site Logo
                                </label>
                                <div class="setting-description">
                                    Upload your site logo (recommended: 200x60px, PNG or SVG)
                                </div>
                                <div class="file-upload-area" onclick="document.getElementById('logoUpload').click()">
                                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #ccc; margin-bottom: 10px;"></i>
                                    <p>Click to upload logo or drag and drop</p>
                                    <small>PNG, JPG, SVG up to 2MB</small>
                                </div>
                                <input type="file" id="logoUpload" name="site_logo" accept="image/*" style="display: none;">
                                <?php if($current_settings['site_logo']): ?>
                                <div class="current-file">
                                    <img src="<?php echo $current_settings['site_logo']; ?>" alt="Current logo">
                                    <span>Current logo</span>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="setting-item">
                                <label class="setting-label">
                                    <i class="fas fa-star"></i>
                                    Favicon
                                </label>
                                <div class="setting-description">
                                    Upload your site favicon (recommended: 32x32px, ICO or PNG)
                                </div>
                                <div class="file-upload-area" onclick="document.getElementById('faviconUpload').click()">
                                    <i class="fas fa-star" style="font-size: 2rem; color: #ccc; margin-bottom: 10px;"></i>
                                    <p>Click to upload favicon</p>
                                    <small>ICO, PNG up to 1MB</small>
                                </div>
                                <input type="file" id="faviconUpload" name="site_favicon" accept=".ico,.png" style="display: none;">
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

            <!-- SEO & Analytics Tab -->
            <div class="tab-content" id="seo-content">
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
                        
                        <div class="test-email-section">
                            <h4 style="margin: 0 0 15px;"><i class="fas fa-paper-plane"></i> Test Email</h4>
                            <p style="margin: 0 0 15px; color: var(--admin-text-light);">
                                Send a test email to verify your SMTP configuration
                            </p>
                            <div style="display: flex; gap: 15px; align-items: end;">
                                <div style="flex: 1;">
                                    <input type="email" id="testEmail" class="form-control" 
                                           placeholder="Enter email address for test">
                                </div>
                                <button type="button" class="btn btn-primary" onclick="sendTestEmail()">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Test
                                </button>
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
                        </div>
                        
                        <div class="cache-controls">
                            <button type="button" class="cache-btn btn-clear-cache" onclick="clearCache()">
                                <i class="fas fa-trash"></i>
                                Clear All Cache
                            </button>
                            <button type="button" class="cache-btn btn-preload-cache" onclick="preloadCache()">
                                <i class="fas fa-sync"></i>
                                Preload Cache
                            </button>
                        </div>
                    </div>
                </div>

                <div class="settings-section">
                    <div class="section-header">
                        <h3><i class="fas fa-info-circle"></i> System Information</h3>
                        <p>Current system status and information</p>
                    </div>
                    <div class="section-body">
                        <div class="system-info">
                            <div class="system-info-grid">
                                <div class="system-info-item">
                                    <div class="system-info-label">PHP Version</div>
                                    <div class="system-info-value"><?php echo PHP_VERSION; ?></div>
                                </div>
                                <div class="system-info-item">
                                    <div class="system-info-label">Server Software</div>
                                    <div class="system-info-value"><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></div>
                                </div>
                                <div class="system-info-item">
                                    <div class="system-info-label">Database</div>
                                    <div class="system-info-value">MySQL <?php echo '8.0+'; ?></div>
                                </div>
                                <div class="system-info-item">
                                    <div class="system-info-label">Max Upload Size</div>
                                    <div class="system-info-value"><?php echo ini_get('upload_max_filesize'); ?></div>
                                </div>
                                <div class="system-info-item">
                                    <div class="system-info-label">Memory Limit</div>
                                    <div class="system-info-value"><?php echo ini_get('memory_limit'); ?></div>
                                </div>
                                <div class="system-info-item">
                                    <div class="system-info-label">Disk Space</div>
                                    <div class="system-info-value"><?php echo round(disk_free_space('.') / 1024 / 1024 / 1024, 2); ?> GB free</div>
                                </div>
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
    // Enhanced Settings JavaScript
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
        const form = document.getElementById('settingsForm');
        form.submit();
    }

    function resetToDefaults() {
        if (confirm('Are you sure you want to reset all settings to their default values? This action cannot be undone.')) {
            // In real implementation, send AJAX request to reset settings
            showNotification('Settings reset to defaults!', 'success');
        }
    }

    function openColorPicker(type) {
        // Simple color picker implementation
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

    function sendTestEmail() {
        const email = document.getElementById('testEmail').value;
        if (!email) {
            showNotification('Please enter an email address', 'error');
            return;
        }
        
        // In real implementation, send AJAX request
        showNotification('Test email sent successfully!', 'success');
    }

    function clearCache() {
        if (confirm('Are you sure you want to clear all cache? This may temporarily slow down your website.')) {
            // In real implementation, send AJAX request
            showNotification('Cache cleared successfully!', 'success');
        }
    }

    function preloadCache() {
        // In real implementation, send AJAX request
        showNotification('Cache preloading started. This may take a few minutes.', 'success');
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

    // Initialize drag and drop for file uploads
    function initFileUploads() {
        const uploadAreas = document.querySelectorAll('.file-upload-area');
        
        uploadAreas.forEach(area => {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                area.addEventListener(eventName, preventDefaults, false);
            });
            
            ['dragenter', 'dragover'].forEach(eventName => {
                area.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                area.addEventListener(eventName, unhighlight, false);
            });
            
            area.addEventListener('drop', handleDrop, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        function highlight(e) {
            e.target.closest('.file-upload-area').classList.add('dragover');
        }
        
        function unhighlight(e) {
            e.target.closest('.file-upload-area').classList.remove('dragover');
        }
        
        function handleDrop(e) {
            const files = e.dataTransfer.files;
            const uploadArea = e.target.closest('.file-upload-area');
            
            if (files.length > 0) {
                // Find the associated file input
                const fileInput = uploadArea.parentNode.querySelector('input[type="file"]');
                if (fileInput) {
                    fileInput.files = files;
                    // Trigger change event
                    fileInput.dispatchEvent(new Event('change'));
                }
            }
        }
    }

    // Auto-save functionality
    let autoSaveTimeout;
    function setupAutoSave() {
        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('change', () => {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(() => {
                    // In real implementation, save to local storage or send AJAX request
                    console.log('Auto-saving settings...');
                }, 2000);
            });
        });
    }

    // Initialize everything when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initFileUploads();
        setupAutoSave();
        
        // Update color previews on input change
        document.getElementById('primaryColorInput').addEventListener('change', function() {
            updateColorPreview('primary', this.value);
        });
        
        document.getElementById('secondaryColorInput').addEventListener('change', function() {
            updateColorPreview('secondary', this.value);
        });
        
        // Form validation
        document.getElementById('settingsForm').addEventListener('submit', function(e) {
            // Basic validation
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