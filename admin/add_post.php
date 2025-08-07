<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

// Handle category actions
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'add_category') {
        $new_category = trim($_POST['new_category']);
        if (!empty($new_category)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO categories (name, created_at) VALUES (?, NOW()) ON DUPLICATE KEY UPDATE name = VALUES(name)");
                $stmt->execute([$new_category]);
                $message = "Category '$new_category' added successfully!";
                $success = true;
            } catch (PDOException $e) {
                $message = "Error adding category: " . $e->getMessage();
            }
        }
    } elseif ($_POST['action'] === 'delete_category') {
        $category_to_delete = $_POST['category_to_delete'];
        if (!empty($category_to_delete)) {
            try {
                // Check if category is being used
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category = ?");
                $stmt->execute([$category_to_delete]);
                $post_count = $stmt->fetchColumn();
                
                if ($post_count > 0) {
                    $message = "Cannot delete category '$category_to_delete' - it's being used by $post_count post(s).";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE name = ?");
                    $stmt->execute([$category_to_delete]);
                    $message = "Category '$category_to_delete' deleted successfully!";
                    $success = true;
                }
            } catch (PDOException $e) {
                $message = "Error deleting category: " . $e->getMessage();
            }
        }
    }
}

// Handle post creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['action'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $content = $_POST['content']; // Rich text content
    $category = $_POST['category'];
    $status = $_POST['status'] ?? 'published';
    $youtube_url = trim($_POST['youtube_url'] ?? '');
    $tags = trim($_POST['tags'] ?? '');

    // Validation
    if (empty($title) || empty($description) || empty($content) || empty($category)) {
        $message = "Please fill in all required fields (Title, Description, Content, Category).";
    } else {
        try {
            // Handle featured image upload
            $featured_image = "";
            if (!empty($_FILES['featured_image']['name'])) {
                $target_dir = "../assets/uploads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                $file_extension = strtolower(pathinfo($_FILES["featured_image"]["name"], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    $filename = time() . "_" . uniqid() . "." . $file_extension;
                    $target_file = $target_dir . $filename;
                    
                    if (move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
                        $featured_image = "assets/uploads/" . $filename;
                    } else {
                        $message = "Failed to upload image.";
                    }
                } else {
                    $message = "Invalid image format. Please use JPG, PNG, GIF, or WebP.";
                }
            }

            // Process YouTube URL
            if (!empty($youtube_url)) {
                $youtube_url = convertYouTubeUrl($youtube_url);
            }

            // Insert post into database
            if (empty($message)) {
                $stmt = $pdo->prepare("
                    INSERT INTO posts (title, description, content, featured_image, youtube_url, category, tags, status, views, likes, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, 0, NOW(), NOW())
                ");
                
                $stmt->execute([
                    $title,
                    $description,
                    $content,
                    $featured_image,
                    $youtube_url,
                    $category,
                    $tags,
                    $status
                ]);
                
                $post_id = $pdo->lastInsertId();
                $message = "Post created successfully! Post ID: $post_id";
                $success = true;
                
                // Clear form data on success
                if ($success) {
                    $_POST = [];
                }
            }
            
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
        }
    }
}

// Get categories from database
$categories = [];
try {
    // Try to get from categories table first
    $stmt = $pdo->query("SELECT DISTINCT name FROM categories ORDER BY name");
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // If no categories table or empty, get from posts
    if (empty($categories)) {
        $stmt = $pdo->query("SELECT DISTINCT category FROM posts WHERE category IS NOT NULL AND category != '' ORDER BY category");
        $existing_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $categories = array_merge(['Windows 10', 'Windows 11', 'Tutorial', 'Security', 'Tips & Tricks', 'Troubleshooting'], $existing_categories);
        $categories = array_unique($categories);
    }
} catch (PDOException $e) {
    // Default categories if database error
    $categories = ['Windows 10', 'Windows 11', 'Tutorial', 'Security', 'Tips & Tricks', 'Troubleshooting'];
}

// Function to convert YouTube URLs
function convertYouTubeUrl($url) {
    // Extract video ID from various YouTube URL formats
    $video_id = '';
    
    if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $url, $matches)) {
        $video_id = $matches[1];
    } elseif (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $url, $matches)) {
        $video_id = $matches[1];
    } elseif (preg_match('/youtu\.be\/([^\&\?\/]+)/', $url, $matches)) {
        $video_id = $matches[1];
    }
    
    if ($video_id) {
        return "https://www.youtube.com/embed/" . $video_id;
    }
    
    return $url; // Return original URL if no match
}

// Get YouTube API key from settings
$youtube_api_key = '';
try {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'youtube_api_key'");
    $stmt->execute();
    $youtube_api_key = $stmt->fetchColumn() ?: '';
} catch (PDOException $e) {
    // API key not set
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Quill.js Rich Text Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    
    <style>
        /* Enhanced Create Post Styles */
        .create-post-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
            align-items: start;
        }
        
        .main-editor {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
        }
        
        .editor-header {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            padding: 25px 30px;
            position: relative;
            overflow: hidden;
        }
        
        .editor-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255,255,255,0.1) 10px,
                rgba(255,255,255,0.1) 20px
            );
            animation: move 20s linear infinite;
        }
        
        @keyframes move {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }
        
        .editor-header-content {
            position: relative;
            z-index: 2;
        }
        
        .editor-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .editor-body {
            padding: 30px;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            font-family: inherit;
            background: #fafbfc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--admin-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }
        
        /* Rich Text Editor Styling */
        .editor-container {
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            background: white;
            transition: var(--transition);
            min-height: 400px;
        }
        
        .editor-container:focus-within {
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .ql-toolbar {
            border: none !important;
            border-bottom: 1px solid #e9ecef !important;
            background: linear-gradient(135deg, #f8fafc, #e3f2fd) !important;
            padding: 15px !important;
        }
        
        .ql-container {
            border: none !important;
            min-height: 300px;
        }
        
        .ql-editor {
            min-height: 300px;
            font-size: 16px;
            line-height: 1.6;
            padding: 20px !important;
        }
        
        .ql-editor.ql-blank::before {
            color: #999;
            font-style: normal;
        }
        
        /* Sidebar Styling */
        .editor-sidebar {
            display: flex;
            flex-direction: column;
            gap: 25px;
            position: sticky;
            top: 30px;
            max-height: calc(100vh - 60px);
            overflow-y: auto;
        }
        
        .sidebar-card {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }
        
        .sidebar-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .sidebar-card-header {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            padding: 20px 25px;
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        
        .sidebar-card-header h4 {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--admin-text);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-card-body {
            padding: 25px;
        }
        
        /* Category Management */
        .category-management {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }
        
        .category-list {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #e9ecef;
            border-radius: var(--border-radius);
            background: #f8f9fa;
            margin-bottom: 15px;
        }
        
        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .category-item:last-child {
            border-bottom: none;
        }
        
        .category-name {
            font-weight: 500;
            color: var(--admin-text);
        }
        
        .delete-category-btn {
            background: var(--admin-danger);
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .delete-category-btn:hover {
            background: #c0392b;
        }
        
        .add-category-form {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .add-category-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
        }
        
        .add-category-btn {
            background: var(--admin-success);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
        }
        
        .add-category-btn:hover {
            background: #27ae60;
        }
        
        /* Image Upload Styling */
        .image-upload-area {
            border: 3px dashed #d1ecf1;
            border-radius: var(--border-radius-lg);
            padding: 40px 20px;
            text-align: center;
            background: linear-gradient(135deg, #f8fdff 0%, #e3f8ff 100%);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }
        
        .image-upload-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.1), transparent);
            transition: left 0.6s;
        }
        
        .image-upload-area:hover::before {
            left: 100%;
        }
        
        .image-upload-area:hover {
            border-color: var(--admin-primary);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05), rgba(118, 75, 162, 0.05));
            transform: scale(1.02);
        }
        
        .image-upload-area.dragover {
            border-color: var(--admin-success);
            background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(38, 222, 129, 0.1));
            transform: scale(1.05);
        }
        
        .upload-icon {
            font-size: 3rem;
            color: var(--admin-primary);
            margin-bottom: 15px;
            opacity: 0.7;
        }
        
        .upload-text {
            color: var(--admin-text);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .upload-hint {
            color: var(--admin-text-light);
            font-size: 0.9rem;
        }
        
        /* YouTube Section */
        .youtube-section {
            background: linear-gradient(135deg, rgba(255, 0, 0, 0.1), rgba(255, 0, 0, 0.05));
            border: 2px solid rgba(255, 0, 0, 0.2);
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 20px;
        }
        
        .youtube-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .youtube-header h5 {
            margin: 0;
            color: #c4302b;
            font-weight: 600;
        }
        
        .youtube-preview {
            margin-top: 15px;
            border-radius: var(--border-radius);
            overflow: hidden;
            display: none;
        }
        
        .youtube-preview iframe {
            width: 100%;
            height: 200px;
        }
        
        /* Create Button */
        .create-button {
            background: linear-gradient(135deg, #ff6b35, #f7931e);
            color: white;
            border: none;
            padding: 18px 30px;
            border-radius: var(--border-radius);
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
        }
        
        .create-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
        }
        
        .create-button:active {
            transform: translateY(-1px);
        }
        
        .create-button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* API Key Warning */
        .api-warning {
            background: rgba(255, 193, 7, 0.1);
            border: 1px solid rgba(255, 193, 7, 0.3);
            color: #856404;
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            font-size: 0.9rem;
        }
        
        .api-warning a {
            color: #0056b3;
            text-decoration: none;
            font-weight: 600;
        }
        
        .api-warning a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .create-post-container {
                grid-template-columns: 1fr 350px;
            }
        }
        
        @media (max-width: 968px) {
            .create-post-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .editor-sidebar {
                position: static;
                max-height: none;
                overflow: visible;
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 20px;
            }
            
            .sidebar-card {
                min-width: 280px;
                flex-shrink: 0;
            }
        }
        
        @media (max-width: 768px) {
            .editor-sidebar {
                flex-direction: column;
            }
            
            .sidebar-card {
                min-width: auto;
            }
            
            .editor-body {
                padding: 20px;
            }
        }
        
        /* Loading State */
        .loading {
            display: none;
        }
        
        .loading.active {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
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
            <p>Content Creator</p>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-section-title">Main</div>
                <a href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="add_post.php" class="active">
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
                <h1><i class="fas fa-edit"></i> Create New Post</h1>
                <p style="margin: 5px 0 0; color: var(--admin-text-light);">
                    Build engaging content that captivates your audience
                </p>
            </div>
            <div class="header-actions">
                <button class="btn btn-warning" onclick="saveDraft()">
                    <i class="fas fa-save"></i>
                    Save Draft
                </button>
                <button class="btn btn-success" onclick="previewPost()">
                    <i class="fas fa-eye"></i>
                    Preview
                </button>
            </div>
        </div>

        <?php if($message): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <i class="fas fa-<?php echo $success ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <div class="create-post-container">
            <!-- Main Editor -->
            <div class="main-editor">
                <div class="editor-header">
                    <div class="editor-header-content">
                        <h1><i class="fas fa-feather-alt"></i> Create Article</h1>
                    </div>
                </div>

                <div class="editor-body">
                    <form method="post" enctype="multipart/form-data" id="createForm">
                        <!-- Basic Info Section -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-info-circle"></i>
                                Basic Information
                            </h3>
                            
                            <div class="form-group">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control" placeholder="Enter a compelling title that grabs attention..." required 
                                       value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Description *</label>
                                <textarea name="description" class="form-control form-textarea" placeholder="Write a captivating description that makes people want to read more..." required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tags</label>
                                <input type="text" name="tags" class="form-control" placeholder="windows, tutorial, tips (comma-separated)" 
                                       value="<?php echo isset($_POST['tags']) ? htmlspecialchars($_POST['tags']) : ''; ?>">
                                <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                    Separate tags with commas. Example: windows 11, tutorial, productivity
                                </small>
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="form-section">
                            <h3 class="section-title">
                                <i class="fas fa-edit"></i>
                                Content *
                            </h3>
                            
                            <div class="form-group">
                                <div class="editor-container">
                                    <div id="editor-toolbar"></div>
                                    <div id="editor" style="height: 400px;"></div>
                                </div>
                                <input type="hidden" name="content" id="content-input" required>
                            </div>
                        </div>

                        <!-- YouTube Video Section -->
                        <div class="form-section">
                            <div class="youtube-section">
                                <div class="youtube-header">
                                    <i class="fab fa-youtube" style="color: #c4302b; font-size: 1.5rem;"></i>
                                    <h5>YouTube Video (Optional)</h5>
                                </div>
                                
                                <?php if (empty($youtube_api_key)): ?>
                                <div class="api-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>YouTube API Key not configured.</strong> 
                                    <a href="settings.php">Add your YouTube API key in Settings</a> for enhanced video features.
                                    You can still embed videos using direct URLs.
                                </div>
                                <?php endif; ?>
                                
                                <div class="form-group">
                                    <label class="form-label">YouTube URL</label>
                                    <input type="url" name="youtube_url" id="youtube_url" class="form-control" 
                                           placeholder="https://www.youtube.com/watch?v=VIDEO_ID or https://youtu.be/VIDEO_ID"
                                           value="<?php echo isset($_POST['youtube_url']) ? htmlspecialchars($_POST['youtube_url']) : ''; ?>"
                                           onpaste="setTimeout(validateYouTubeUrl, 100)" onchange="validateYouTubeUrl()">
                                    <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                        Paste any YouTube URL format. The system will automatically convert it to embed format.
                                    </small>
                                </div>
                                
                                <div class="youtube-preview" id="youtube-preview"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="editor-sidebar">
                <!-- Featured Image -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-image"></i> Featured Image</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="image-upload-area" onclick="document.getElementById('featuredImage').click()" id="imageUploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Click to upload image</div>
                            <div class="upload-hint">Or drag and drop your image here<br>JPG, PNG, GIF, WebP up to 10MB</div>
                        </div>
                        <input type="file" id="featuredImage" name="featured_image" accept="image/*" style="display: none;" onchange="previewImage(event)">
                        <div id="image-preview" style="margin-top: 15px; display: none;"></div>
                    </div>
                </div>

                <!-- Category Management -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-folder"></i> Category *</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <select name="category" class="form-control" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        
                        <div class="category-management">
                            <h6 style="margin: 0 0 15px; color: var(--admin-text); font-weight: 600;">
                                <i class="fas fa-cogs"></i> Manage Categories
                            </h6>
                            
                            <div class="category-list">
                                <?php foreach($categories as $cat): ?>
                                <div class="category-item">
                                    <span class="category-name"><?php echo htmlspecialchars($cat); ?></span>
                                    <form method="post" style="display: inline;" onsubmit="return confirmDelete('<?php echo htmlspecialchars($cat); ?>')">
                                        <input type="hidden" name="action" value="delete_category">
                                        <input type="hidden" name="category_to_delete" value="<?php echo htmlspecialchars($cat); ?>">
                                        <button type="submit" class="delete-category-btn">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <form method="post" class="add-category-form">
                                <input type="hidden" name="action" value="add_category">
                                <input type="text" name="new_category" class="add-category-input" placeholder="New category name" required>
                                <button type="submit" class="add-category-btn">
                                    <i class="fas fa-plus"></i> Add
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Publish Settings -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-globe"></i> Publish Settings</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <select name="status" class="form-control">
                            <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] === 'published') ? 'selected' : ''; ?>>Publish Immediately</option>
                            <option value="draft" <?php echo (isset($_POST['status']) && $_POST['status'] === 'draft') ? 'selected' : ''; ?>>Save as Draft</option>
                        </select>
                        
                        <div style="margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: var(--border-radius); font-size: 0.9rem;">
                            <i class="fas fa-info-circle" style="color: #1976d2;"></i>
                            <strong>Publishing Tips:</strong><br>
                            • Use "Draft" to save work in progress<br>
                            • "Publish" makes post visible to all visitors<br>
                            • You can always change status later
                        </div>
                    </div>
                </div>

                <!-- Publish Button -->
                <button type="submit" form="createForm" class="create-button" id="publishBtn">
                    <span class="loading" id="loadingSpinner"></span>
                    <i class="fas fa-rocket" id="publishIcon"></i>
                    <span id="publishText">Publish Post</span>
                </button>
            </div>
        </div>
    </div>

    <script>
    let quill;
    
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    // Initialize Quill editor
    document.addEventListener('DOMContentLoaded', function() {
        quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your amazing content here...\n\nTips:\n• Use headings to structure your content\n• Add bold text for emphasis\n• Include bullet points for easy reading\n• Paste images directly into the editor',
            modules: {
                toolbar: {
                    container: '#editor-toolbar',
                    handlers: {
                        'image': imageHandler
                    }
                }
            }
        });
        
        // Custom toolbar
        const toolbar = quill.getModule('toolbar');
        const toolbarContainer = document.getElementById('editor-toolbar');
        toolbarContainer.innerHTML = `
            <span class="ql-formats">
                <select class="ql-header">
                    <option value="1">Heading 1</option>
                    <option value="2">Heading 2</option>
                    <option value="3">Heading 3</option>
                    <option selected>Normal</option>
                </select>
            </span>
            <span class="ql-formats">
                <button class="ql-bold"></button>
                <button class="ql-italic"></button>
                <button class="ql-underline"></button>
                <button class="ql-strike"></button>
            </span>
            <span class="ql-formats">
                <select class="ql-color"></select>
                <select class="ql-background"></select>
            </span>
            <span class="ql-formats">
                <button class="ql-list" value="ordered"></button>
                <button class="ql-list" value="bullet"></button>
                <button class="ql-indent" value="-1"></button>
                <button class="ql-indent" value="+1"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-link"></button>
                <button class="ql-image"></button>
                <button class="ql-video"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-blockquote"></button>
                <button class="ql-code-block"></button>
            </span>
            <span class="ql-formats">
                <button class="ql-clean"></button>
            </span>
        `;
        
        // Update hidden input when content changes
        quill.on('text-change', function() {
            document.getElementById('content-input').value = quill.root.innerHTML;
        });
        
        // Set initial content if editing
        <?php if (isset($_POST['content']) && !$success): ?>
        quill.root.innerHTML = <?php echo json_encode($_POST['content']); ?>;
        <?php endif; ?>
        
        // Initial content update
        document.getElementById('content-input').value = quill.root.innerHTML;
    });
    
    // Custom image handler for Quill
    function imageHandler() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();
        
        input.onchange = function() {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const range = quill.getSelection();
                    quill.insertEmbed(range.index, 'image', e.target.result);
                };
                reader.readAsDataURL(file);
            }
        };
    }

    // Image preview function
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const uploadArea = document.getElementById('imageUploadArea');
                const preview = document.getElementById('image-preview');
                
                uploadArea.innerHTML = `
                    <img src="${e.target.result}" style="max-width: 100%; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                `;
                
                preview.innerHTML = `
                    <div style="padding: 15px; background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(38, 222, 129, 0.1)); border-radius: var(--border-radius); color: var(--admin-success); font-weight: 600; text-align: center;">
                        <i class="fas fa-check-circle"></i> Image selected: ${file.name}
                    </div>
                `;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }

    // YouTube URL validation and preview
    function validateYouTubeUrl() {
        const url = document.getElementById('youtube_url').value.trim();
        const preview = document.getElementById('youtube-preview');
        
        if (!url) {
            preview.style.display = 'none';
            return;
        }
        
        // Extract video ID
        let videoId = '';
        const regex = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
        const match = url.match(regex);
        
        if (match && match[1]) {
            videoId = match[1];
            const embedUrl = `https://www.youtube.com/embed/${videoId}`;
            
            preview.innerHTML = `
                <iframe src="${embedUrl}" frameborder="0" allowfullscreen></iframe>
                <div style="padding: 10px; background: rgba(76, 175, 80, 0.1); color: #4caf50; font-size: 0.9rem; text-align: center; font-weight: 600;">
                    <i class="fas fa-check-circle"></i> Valid YouTube video detected
                </div>
            `;
            preview.style.display = 'block';
        } else if (url) {
            preview.innerHTML = `
                <div style="padding: 15px; background: rgba(244, 67, 54, 0.1); color: #f44336; text-align: center; font-weight: 600;">
                    <i class="fas fa-exclamation-triangle"></i> Invalid YouTube URL. Please use a valid YouTube link.
                </div>
            `;
            preview.style.display = 'block';
        }
    }

    // Form submission
    document.getElementById('createForm').addEventListener('submit', function(e) {
        const title = this.querySelector('input[name="title"]').value.trim();
        const description = this.querySelector('textarea[name="description"]').value.trim();
        const content = quill.root.innerHTML.trim();
        const category = this.querySelector('select[name="category"]').value;
        
        if (!title || !description || !category) {
            e.preventDefault();
            alert('Please fill in all required fields: Title, Description, and Category.');
            return;
        }
        
        if (content === '<p><br></p>' || content === '' || quill.getText().trim() === '') {
            e.preventDefault();
            alert('Please add some content to your post.');
            return;
        }
        
        // Update hidden input with latest content
        document.getElementById('content-input').value = quill.root.innerHTML;
        
        // Show loading state
        const btn = document.getElementById('publishBtn');
        const spinner = document.getElementById('loadingSpinner');
        const icon = document.getElementById('publishIcon');
        const text = document.getElementById('publishText');
        
        btn.disabled = true;
        spinner.classList.add('active');
        icon.style.display = 'none';
        text.textContent = 'Publishing...';
    });

    // Utility functions
    function saveDraft() {
        const statusSelect = document.querySelector('select[name="status"]');
        statusSelect.value = 'draft';
        document.getElementById('createForm').submit();
    }

    function previewPost() {
        // Create a preview in a new window
        const title = document.querySelector('input[name="title"]').value;
        const content = quill.root.innerHTML;
        
        if (!title || !content || quill.getText().trim() === '') {
            alert('Please add title and content to preview.');
            return;
        }
        
        const previewWindow = window.open('', '_blank');
        previewWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Preview: ${title}</title>
                <style>
                    body { font-family: -apple-system, BlinkMacSystemFont, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; line-height: 1.6; }
                    h1 { color: #2563eb; }
                    img { max-width: 100%; height: auto; }
                    blockquote { border-left: 4px solid #2563eb; padding-left: 20px; margin-left: 0; background: #f8f9fa; padding: 15px; }
                </style>
            </head>
            <body>
                <h1>${title}</h1>
                <div>${content}</div>
                <script>
                    document.body.addEventListener('click', function(e) {
                        if (e.target.tagName === 'A') {
                            e.preventDefault();
                            alert('Links are disabled in preview mode.');
                        }
                    });
                </script>
            </body>
            </html>
        `);
        previewWindow.document.close();
    }

    function confirmDelete(categoryName) {
        return confirm(`Are you sure you want to delete the category "${categoryName}"?`);
    }

    // Drag and drop for image upload
    const uploadArea = document.getElementById('imageUploadArea');
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        uploadArea.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        uploadArea.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight(e) {
        uploadArea.classList.add('dragover');
    }
    
    function unhighlight(e) {
        uploadArea.classList.remove('dragover');
    }
    
    uploadArea.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            document.getElementById('featuredImage').files = files;
            previewImage({target: {files: files}});
        }
    }
    </script>
</body>
</html>