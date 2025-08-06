<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $status = $_POST['status'] ?? 'published';

    // Handle featured image upload
    $featured_image = "";
    if (!empty($_FILES['featured_image']['name'])) {
        $target_dir = "../assets/uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["featured_image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
            $featured_image = "assets/uploads/" . $filename;
        }
    }

    // Process content entries
    $content_html = "";
    if (isset($_POST['entries'])) {
        foreach ($_POST['entries'] as $entry) {
            switch ($entry['type']) {
                case 'text':
                    $content_html .= "<h3>" . htmlspecialchars($entry['title']) . "</h3>";
                    $content_html .= "<p>" . nl2br(htmlspecialchars($entry['content'])) . "</p>";
                    break;
                case 'image':
                    if (!empty($entry['image_url'])) {
                        $content_html .= "<img src='" . htmlspecialchars($entry['image_url']) . "' alt='" . htmlspecialchars($entry['title']) . "' style='width: 100%; border-radius: 8px; margin: 20px 0;'>";
                    }
                    break;
                case 'video':
                    if (!empty($entry['video_url'])) {
                        $video_url = str_replace('watch?v=', 'embed/', $entry['video_url']);
                        $content_html .= "<iframe width='100%' height='400' src='" . htmlspecialchars($video_url) . "' frameborder='0' allowfullscreen style='border-radius: 8px; margin: 20px 0;'></iframe>";
                    }
                    break;
            }
        }
    }

    try {
        // In real implementation, save to database
        $message = "Post created successfully!";
        $success = true;
    } catch(PDOException $e) {
        $message = "Error creating post: " . $e->getMessage();
    }
}

$categories = ['Windows 10', 'Windows 11', 'Tutorial', 'Security', 'Tips & Tricks', 'Troubleshooting'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Enhanced Full-Screen Create Post Styles */
        .create-post-container {
            display: grid;
            grid-template-columns: 2fr 400px;
            gap: 30px;
            height: calc(100vh - 100px);
            overflow: hidden;
        }
        
        .main-editor {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            display: flex;
            flex-direction: column;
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
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }
        
        /* Form Styling */
        .form-section {
            margin-bottom: 40px;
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
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            font-weight: 600;
            color: var(--admin-text);
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            font-family: inherit;
            background: #fafbfc;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--admin-primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }
        
        /* Content Entries */
        .entries-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e3f2fd 100%);
            padding: 30px;
            border-radius: var(--border-radius-lg);
            margin-top: 20px;
        }
        
        .entries-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .entries-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--admin-text);
            margin: 0 0 10px;
        }
        
        .entries-subtitle {
            color: var(--admin-text-light);
            font-size: 1rem;
        }
        
        .entry-item {
            background: white;
            border-radius: var(--border-radius-lg);
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: var(--shadow);
            border-left: 6px solid transparent;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .entry-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            opacity: 0;
            transition: var(--transition);
        }
        
        .entry-item:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .entry-item:hover::before {
            opacity: 1;
        }
        
        .entry-item.text-entry {
            border-left-color: var(--admin-primary);
        }
        
        .entry-item.text-entry::before {
            background: linear-gradient(90deg, var(--admin-primary), var(--admin-secondary));
        }
        
        .entry-item.image-entry {
            border-left-color: var(--admin-success);
        }
        
        .entry-item.image-entry::before {
            background: linear-gradient(90deg, var(--admin-success), #26de81);
        }
        
        .entry-item.video-entry {
            border-left-color: var(--admin-danger);
        }
        
        .entry-item.video-entry::before {
            background: linear-gradient(90deg, var(--admin-danger), #ee5a52);
        }
        
        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f3f4;
        }
        
        .entry-type {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            font-size: 1rem;
            color: var(--admin-text);
        }
        
        .entry-type i {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
        }
        
        .text-entry .entry-type i {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
        }
        
        .image-entry .entry-type i {
            background: linear-gradient(135deg, var(--admin-success), #26de81);
        }
        
        .video-entry .entry-type i {
            background: linear-gradient(135deg, var(--admin-danger), #ee5a52);
        }
        
        .entry-remove {
            background: var(--admin-danger);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .entry-remove:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(192, 57, 43, 0.3);
        }
        
        /* Image Upload Area */
        .image-upload-area {
            border: 3px dashed #d1ecf1;
            border-radius: var(--border-radius-lg);
            padding: 50px;
            text-align: center;
            background: linear-gradient(135deg, #f8fdff 0%, #e3f8ff 100%);
            transition: var(--transition);
            cursor: pointer;
            margin-top: 15px;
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
            font-size: 4rem;
            color: var(--admin-primary);
            margin-bottom: 20px;
            opacity: 0.7;
        }
        
        .upload-text {
            color: var(--admin-text);
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .upload-hint {
            color: var(--admin-text-light);
            font-size: 0.95rem;
        }
        
        /* Add Entry Buttons */
        .add-entry-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        
        .add-btn {
            background: white;
            border: 3px solid #e9ecef;
            padding: 25px 20px;
            border-radius: var(--border-radius-lg);
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
            font-weight: 700;
            color: var(--admin-text-light);
            font-size: 1rem;
            position: relative;
            overflow: hidden;
        }
        
        .add-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            opacity: 0;
            transition: var(--transition);
        }
        
        .add-btn:hover::before {
            opacity: 0.1;
        }
        
        .add-btn:hover {
            border-color: var(--admin-primary);
            color: var(--admin-primary);
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .add-btn i {
            font-size: 2rem;
            margin-bottom: 12px;
            display: block;
        }
        
        /* Sidebar */
        .editor-sidebar {
            display: flex;
            flex-direction: column;
            gap: 25px;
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
        
        .preview-image-area {
            border: 3px dashed #e9ecef;
            border-radius: var(--border-radius);
            padding: 40px 20px;
            text-align: center;
            background: #fafbfc;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .preview-image-area:hover {
            border-color: var(--admin-primary);
            background: rgba(102, 126, 234, 0.05);
        }
        
        .preview-placeholder {
            color: var(--admin-text-light);
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .preview-text {
            color: var(--admin-text-light);
            font-size: 1rem;
            margin: 0;
        }
        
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
        
        /* Video Input */
        .video-input-group {
            display: flex;
            gap: 15px;
            align-items: end;
        }
        
        .video-input {
            flex: 1;
        }
        
        .get-video-btn {
            background: linear-gradient(135deg, #17a2b8, #138496);
            color: white;
            border: none;
            padding: 16px 25px;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .get-video-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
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
                grid-template-rows: 1fr auto;
                height: auto;
            }
            
            .editor-sidebar {
                order: 2;
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 20px;
            }
            
            .sidebar-card {
                min-width: 280px;
            }
        }
        
        @media (max-width: 768px) {
            .editor-sidebar {
                flex-direction: column;
            }
            
            .sidebar-card {
                min-width: auto;
            }
            
            .add-entry-buttons {
                grid-template-columns: 1fr;
            }
        }
        
        .hidden {
            display: none !important;
        }
        
        /* Custom Scrollbar */
        .editor-body::-webkit-scrollbar,
        .editor-sidebar::-webkit-scrollbar {
            width: 8px;
        }
        
        .editor-body::-webkit-scrollbar-track,
        .editor-sidebar::-webkit-scrollbar-track {
            background: #f1f3f4;
            border-radius: 4px;
        }
        
        .editor-body::-webkit-scrollbar-thumb,
        .editor-sidebar::-webkit-scrollbar-thumb {
            background: var(--admin-primary);
            border-radius: 4px;
        }
        
        .editor-body::-webkit-scrollbar-thumb:hover,
        .editor-sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--admin-secondary);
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
                        <h1><i class="fas fa-feather-alt"></i> Create News</h1>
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
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-input" placeholder="Enter a compelling title that grabs attention..." required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-input form-textarea" placeholder="Write a captivating description that makes people want to read more..." required></textarea>
                            </div>
                        </div>

                        <!-- Content Entries Section -->
                        <div class="entries-section">
                            <div class="entries-header">
                                <h3><i class="fas fa-puzzle-piece"></i> Content Blocks</h3>
                                <p class="entries-subtitle">Build your post with dynamic content blocks</p>
                            </div>
                            
                            <div id="entriesContainer">
                                <!-- Entries will be added here dynamically -->
                            </div>
                            
                            <!-- Add New Entry Buttons -->
                            <div class="add-entry-buttons">
                                <button type="button" class="add-btn" onclick="addEntry('text')">
                                    <i class="fas fa-align-left"></i>
                                    Add Text Block
                                </button>
                                <button type="button" class="add-btn" onclick="addEntry('image')">
                                    <i class="fas fa-image"></i>
                                    Add Image
                                </button>
                                <button type="button" class="add-btn" onclick="addEntry('video')">
                                    <i class="fas fa-play-circle"></i>
                                    Add Video
                                </button>
                                <button type="button" class="add-btn" onclick="addEntry('iframe')">
                                    <i class="fas fa-code"></i>
                                    Add Embed
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="editor-sidebar">
                <!-- Preview Image -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-image"></i> Featured Image</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <div class="preview-image-area" onclick="document.getElementById('featuredImage').click()">
                            <div class="preview-placeholder">
                                <i class="fas fa-plus"></i>
                            </div>
                            <p class="preview-text">Click to upload featured image</p>
                        </div>
                        <input type="file" id="featuredImage" name="featured_image" accept="image/*" class="hidden">
                    </div>
                </div>

                <!-- Categories -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-folder"></i> Category</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <select name="category" class="form-input" required>
                            <?php foreach($categories as $category): ?>
                            <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Status -->
                <div class="sidebar-card">
                    <div class="sidebar-card-header">
                        <h4><i class="fas fa-globe"></i> Publish Status</h4>
                    </div>
                    <div class="sidebar-card-body">
                        <select name="status" class="form-input">
                            <option value="published">Publish Immediately</option>
                            <option value="draft">Save as Draft</option>
                            <option value="scheduled">Schedule for Later</option>
                        </select>
                    </div>
                </div>

                <!-- Create Button -->
                <button type="submit" form="createForm" class="create-button">
                    <i class="fas fa-rocket"></i>
                    Publish Post
                </button>
            </div>
        </div>
    </div>

    <script>
    let entryCounter = 0;

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    function addEntry(type) {
        entryCounter++;
        const container = document.getElementById('entriesContainer');
        
        let entryHtml = '';
        
        switch(type) {
            case 'text':
                entryHtml = `
                    <div class="entry-item text-entry" data-entry="${entryCounter}">
                        <div class="entry-header">
                            <div class="entry-type">
                                <i class="fas fa-align-left"></i>
                                <span>Text Block</span>
                            </div>
                            <button type="button" class="entry-remove" onclick="removeEntry(${entryCounter})">
                                <i class="fas fa-trash"></i>
                                Remove
                            </button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Title (Optional)</label>
                            <input type="text" name="entries[${entryCounter}][title]" class="form-input" placeholder="Enter section title...">
                            <input type="hidden" name="entries[${entryCounter}][type]" value="text">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Content</label>
                            <textarea name="entries[${entryCounter}][content]" class="form-input form-textarea" placeholder="Write your content here..." rows="6" style="min-height: 150px;"></textarea>
                        </div>
                    </div>
                `;
                break;
                
            case 'image':
                entryHtml = `
                    <div class="entry-item image-entry" data-entry="${entryCounter}">
                        <div class="entry-header">
                            <div class="entry-type">
                                <i class="fas fa-image"></i>
                                <span>Image Block</span>
                            </div>
                            <button type="button" class="entry-remove" onclick="removeEntry(${entryCounter})">
                                <i class="fas fa-trash"></i>
                                Remove
                            </button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Image Caption (Optional)</label>
                            <input type="text" name="entries[${entryCounter}][title]" class="form-input" placeholder="Add a caption for your image...">
                            <input type="hidden" name="entries[${entryCounter}][type]" value="image">
                        </div>
                        <div class="image-upload-area" onclick="document.getElementById('imageInput${entryCounter}').click()">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Click to upload an image</div>
                            <div class="upload-hint">Or drag and drop your image here</div>
                        </div>
                        <input type="file" id="imageInput${entryCounter}" name="entries[${entryCounter}][image]" accept="image/*" class="hidden" onchange="handleImageUpload(${entryCounter})">
                        <input type="hidden" name="entries[${entryCounter}][image_url]" id="imageUrl${entryCounter}">
                    </div>
                `;
                break;
                
            case 'video':
                entryHtml = `
                    <div class="entry-item video-entry" data-entry="${entryCounter}">
                        <div class="entry-header">
                            <div class="entry-type">
                                <i class="fas fa-play-circle"></i>
                                <span>Video Block</span>
                            </div>
                            <button type="button" class="entry-remove" onclick="removeEntry(${entryCounter})">
                                <i class="fas fa-trash"></i>
                                Remove
                            </button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Video URL</label>
                            <input type="hidden" name="entries[${entryCounter}][type]" value="video">
                            <div class="video-input-group">
                                <div class="video-input">
                                    <input type="url" name="entries[${entryCounter}][video_url]" class="form-input" placeholder="Paste YouTube, Vimeo, or other video URL...">
                                </div>
                                <button type="button" class="get-video-btn" onclick="validateVideo(${entryCounter})">
                                    <i class="fas fa-check"></i>
                                    Validate
                                </button>
                            </div>
                        </div>
                        <div style="margin-top: 15px; padding: 15px; background: #e3f2fd; border-radius: 8px; font-size: 0.9rem; color: #1976d2;">
                            <i class="fas fa-info-circle"></i>
                            <strong>Supported platforms:</strong> YouTube, Vimeo, Dailymotion, and more
                        </div>
                    </div>
                `;
                break;
                
            case 'iframe':
                entryHtml = `
                    <div class="entry-item" data-entry="${entryCounter}" style="border-left-color: #6c5ce7;">
                        <div class="entry-header">
                            <div class="entry-type">
                                <i class="fas fa-code" style="background: linear-gradient(135deg, #6c5ce7, #a29bfe);"></i>
                                <span>Embed Block</span>
                            </div>
                            <button type="button" class="entry-remove" onclick="removeEntry(${entryCounter})">
                                <i class="fas fa-trash"></i>
                                Remove
                            </button>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Embed Title (Optional)</label>
                            <input type="text" name="entries[${entryCounter}][title]" class="form-input" placeholder="Add a title for this embed...">
                            <input type="hidden" name="entries[${entryCounter}][type]" value="iframe">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Embed Code</label>
                            <textarea name="entries[${entryCounter}][iframe_code]" class="form-input form-textarea" placeholder="Paste your iframe or embed code here..." rows="4"></textarea>
                        </div>
                    </div>
                `;
                break;
        }
        
        container.insertAdjacentHTML('beforeend', entryHtml);
        
        // Smooth scroll and focus
        const newEntry = container.lastElementChild;
        newEntry.style.opacity = '0';
        newEntry.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            newEntry.style.transition = 'all 0.5s ease';
            newEntry.style.opacity = '1';
            newEntry.style.transform = 'translateY(0)';
            
            newEntry.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Focus on the first input
            const firstInput = newEntry.querySelector('input[type="text"], textarea');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 600);
            }
        }, 100);
    }

    function removeEntry(entryId) {
        if (confirm('Are you sure you want to remove this content block?')) {
            const entry = document.querySelector(`[data-entry="${entryId}"]`);
            entry.style.transition = 'all 0.3s ease';
            entry.style.transform = 'scale(0.8)';
            entry.style.opacity = '0';
            setTimeout(() => entry.remove(), 300);
        }
    }

    function handleImageUpload(entryId) {
        const input = document.getElementById(`imageInput${entryId}`);
        const file = input.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const uploadArea = input.parentElement;
                uploadArea.innerHTML = `
                    <img src="${e.target.result}" style="max-width: 100%; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    <div style="margin: 20px 0 0; padding: 15px; background: linear-gradient(135deg, rgba(78, 205, 196, 0.1), rgba(38, 222, 129, 0.1)); border-radius: 8px; color: var(--admin-success); font-weight: 600; text-align: center;">
                        <i class="fas fa-check-circle"></i> Image uploaded successfully
                    </div>
                `;
                
                // Set the image URL for form submission
                document.getElementById(`imageUrl${entryId}`).value = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }

    function validateVideo(entryId) {
        const input = document.querySelector(`input[name="entries[${entryId}][video_url]"]`);
        const url = input.value.trim();
        
        if (!url) {
            alert('Please enter a video URL first.');
            return;
        }
        
        // Simple validation for common video platforms
        const videoPatterns = [
            /youtube\.com\/watch\?v=/i,
            /youtu\.be\//i,
            /vimeo\.com\//i,
            /dailymotion\.com\//i
        ];
        
        const isValid = videoPatterns.some(pattern => pattern.test(url));
        
        if (isValid) {
            // Show success feedback
            const button = event.target;
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Valid!';
            button.style.background = 'linear-gradient(135deg, var(--admin-success), #26de81)';
            
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.style.background = 'linear-gradient(135deg, #17a2b8, #138496)';
            }, 2000);
        } else {
            alert('Please enter a valid video URL from YouTube, Vimeo, or Dailymotion.');
        }
    }

    // Featured image preview
    document.getElementById('featuredImage').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewArea = document.querySelector('.preview-image-area');
                previewArea.innerHTML = `
                    <img src="${e.target.result}" style="max-width: 100%; border-radius: var(--border-radius); box-shadow: var(--shadow);">
                    <p style="margin: 15px 0 0; color: var(--admin-success); font-weight: 600;">
                        <i class="fas fa-check-circle"></i> Featured image selected
                    </p>
                `;
            };
            reader.readAsDataURL(file);
        }
    });

    // Form validation and submission
    document.getElementById('createForm').addEventListener('submit', function(e) {
        const title = this.querySelector('input[name="title"]').value.trim();
        const description = this.querySelector('textarea[name="description"]').value.trim();
        
        if (!title || !description) {
            e.preventDefault();
            alert('Please fill in both the title and description.');
            return;
        }
        
        // Check if at least one entry exists
        const entries = document.querySelectorAll('#entriesContainer .entry-item');
        if (entries.length === 0) {
            e.preventDefault();
            alert('Please add at least one content block to your post.');
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('.create-button');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Publishing...';
        submitBtn.disabled = true;
    });

    // Utility functions
    function saveDraft() {
        const statusSelect = document.querySelector('select[name="status"]');
        statusSelect.value = 'draft';
        document.getElementById('createForm').submit();
    }

    function previewPost() {
        // Implementation for preview functionality
        alert('Preview functionality coming soon!');
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Add initial text entry
        addEntry('text');
        
        // Set up drag and drop handlers
        setupDragAndDrop();
    });

    function setupDragAndDrop() {
        document.addEventListener('dragover', function(e) {
            const uploadArea = e.target.closest('.image-upload-area, .preview-image-area');
            if (uploadArea) {
                e.preventDefault();
                uploadArea.classList.add('dragover');
            }
        });
        
        document.addEventListener('dragleave', function(e) {
            const uploadArea = e.target.closest('.image-upload-area, .preview-image-area');
            if (uploadArea && !uploadArea.contains(e.relatedTarget)) {
                uploadArea.classList.remove('dragover');
            }
        });
        
        document.addEventListener('drop', function(e) {
            const uploadArea = e.target.closest('.image-upload-area, .preview-image-area');
            if (uploadArea) {
                e.preventDefault();
                uploadArea.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    const isPreview = uploadArea.classList.contains('preview-image-area');
                    if (isPreview) {
                        document.getElementById('featuredImage').files = files;
                        document.getElementById('featuredImage').dispatchEvent(new Event('change'));
                    } else {
                        const fileInput = uploadArea.parentElement.querySelector('input[type="file"]');
                        if (fileInput) {
                            fileInput.files = files;
                            fileInput.dispatchEvent(new Event('change'));
                        }
                    }
                }
            }
        });
    }
    </script>
</body>
</html>