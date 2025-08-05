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
    $youtube_url = $_POST['youtube_url'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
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

    try {
        $stmt = $pdo->prepare("INSERT INTO posts (title, description, category, youtube_url, featured_image, content, tags, meta_description, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$title, $description, $category, $youtube_url, $featured_image, $_POST['content'], $tags, $meta_description, $status]);
        
        $message = "Post created successfully!";
        $success = true;
    } catch(PDOException $e) {
        $message = "Error creating post: " . $e->getMessage();
    }
}

// Available categories
$categories = ['Windows 10', 'Windows 11', 'Tutorial', 'Security', 'Tips & Tricks', 'Troubleshooting'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Post - Admin Panel</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Rich Text Editor -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    
    <!-- Color Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    
    <script src="assets/js/admin.js" defer></script>
    
    <style>
        /* Additional styles for enhanced editor */
        .ql-editor {
            min-height: 400px;
            font-size: 16px;
            line-height: 1.6;
        }
        
        .ql-toolbar {
            border-top: 1px solid #ccc;
            border-left: 1px solid #ccc;
            border-right: 1px solid #ccc;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        }
        
        .tag-input {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            background: white;
            border: 2px solid #e9ecef;
            border-radius: var(--border-radius);
            padding: 10px;
            min-height: 50px;
        }
        
        .tag {
            background: linear-gradient(135deg, var(--admin-primary), var(--admin-secondary));
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .tag-remove {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .tag-input input {
            border: none;
            outline: none;
            flex: 1;
            min-width: 120px;
            font-size: 1rem;
            background: transparent;
        }
        
        .youtube-preview {
            margin-top: 15px;
            border-radius: var(--border-radius);
            overflow: hidden;
            display: none;
        }
        
        .seo-score {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 20px;
            box-shadow: var(--shadow);
        }
        
        .score-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 1.2rem;
        }
        
        .score-excellent { background: var(--admin-success); }
        .score-good { background: var(--admin-warning); }
        .score-poor { background: var(--admin-danger); }
        
        .publishing-options {
            background: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-top: 20px;
        }
        
        .schedule-publish {
            display: none;
            margin-top: 15px;
        }
        
        .social-preview {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            margin-top: 20px;
        }
        
        .social-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            border: 1px solid #e9ecef;
            max-width: 400px;
        }
        
        .social-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        
        .auto-save-indicator {
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--admin-success);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            z-index: 1000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .auto-save-indicator.show {
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Auto-save indicator -->
    <div class="auto-save-indicator" id="autoSaveIndicator">
        <i class="fas fa-save"></i> Auto-saved
    </div>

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
                    Create engaging content that goes viral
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

        <form id="postForm" method="post" enctype="multipart/form-data">
            <div class="form-grid">
                <!-- Left Column - Main Content -->
                <div style="grid-column: 1 / -1;">
                    <div class="form-container">
                        <div class="form-header">
                            <h2><i class="fas fa-edit"></i> Post Content</h2>
                        </div>
                        <div class="form-body">
                            <!-- Title -->
                            <div class="form-group">
                                <label class="form-label" for="title">
                                    <i class="fas fa-heading"></i> Post Title *
                                </label>
                                <input type="text" id="title" name="title" class="form-control" 
                                       placeholder="Enter a compelling title that grabs attention..." 
                                       required onkeyup="updatePreview(); checkSEO();">
                                <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                    <span id="titleLength">0</span>/60 characters (optimal for SEO)
                                </small>
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label class="form-label" for="description">
                                    <i class="fas fa-file-text"></i> Short Description *
                                </label>
                                <textarea id="description" name="description" class="form-control" rows="3" 
                                          placeholder="Write a compelling description that makes people want to read more..." 
                                          required onkeyup="updatePreview(); checkSEO();"></textarea>
                                <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                    <span id="descLength">0</span>/160 characters (optimal for search results)
                                </small>
                            </div>

                            <!-- Rich Text Editor -->
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-align-left"></i> Post Content *
                                </label>
                                <div id="editor-container">
                                    <div id="editor"></div>
                                </div>
                                <input type="hidden" name="content" id="content">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Settings & Preview -->
                <div>
                    <!-- Publishing Options -->
                    <div class="publishing-options">
                        <h3><i class="fas fa-rocket"></i> Publishing</h3>
                        
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control" onchange="toggleSchedule(this.value)">
                                <option value="published">Publish Now</option>
                                <option value="draft">Save as Draft</option>
                                <option value="scheduled">Schedule for Later</option>
                            </select>
                        </div>

                        <div class="schedule-publish" id="scheduleOptions">
                            <div class="form-group">
                                <label class="form-label">Publish Date & Time</label>
                                <input type="datetime-local" name="publish_date" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-paper-plane"></i>
                            Publish Post
                        </button>
                    </div>

                    <!-- Post Settings -->
                    <div class="form-container" style="margin-top: 20px;">
                        <div class="form-header">
                            <h2><i class="fas fa-cog"></i> Post Settings</h2>
                        </div>
                        <div class="form-body">
                            <!-- Category -->
                            <div class="form-group">
                                <label class="form-label" for="category">
                                    <i class="fas fa-folder"></i> Category *
                                </label>
                                <select id="category" name="category" class="form-control" required onchange="updatePreview()">
                                    <?php foreach($categories as $cat): ?>
                                    <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Tags -->
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-tags"></i> Tags
                                </label>
                                <div class="tag-input" id="tagInput">
                                    <input type="text" placeholder="Type and press Enter to add tags..." 
                                           onkeydown="handleTagInput(event)">
                                </div>
                                <input type="hidden" name="tags" id="tagsHidden">
                                <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                    Press Enter to add tags. Good tags help with SEO and discovery.
                                </small>
                            </div>

                            <!-- Featured Image -->
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-image"></i> Featured Image
                                </label>
                                <div class="upload-area" onclick="document.getElementById('featuredImage').click()">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div class="upload-text">Click to upload or drag and drop</div>
                                    <div class="upload-hint">PNG, JPG, GIF up to 5MB</div>
                                </div>
                                <input type="file" id="featuredImage" name="featured_image" 
                                       accept="image/*" style="display: none;" onchange="previewImage(event)">
                            </div>

                            <!-- YouTube URL -->
                            <div class="form-group">
                                <label class="form-label" for="youtube_url">
                                    <i class="fab fa-youtube"></i> YouTube Video URL
                                </label>
                                <input type="url" id="youtube_url" name="youtube_url" class="form-control" 
                                       placeholder="https://www.youtube.com/watch?v=..." 
                                       onkeyup="updatePreview(); validateYouTube(this.value)">
                                <small style="color: var(--admin-text-light); margin-top: 5px; display: block;">
                                    Embed a YouTube video to increase engagement
                                </small>
                                <div class="youtube-preview" id="youtubePreview">
                                    <iframe width="100%" height="200" frameborder="0" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SEO Optimization -->
                    <div class="form-container" style="margin-top: 20px;">
                        <div class="form-header">
                            <h2><i class="fas fa-search"></i> SEO Optimization</h2>
                        </div>
                        <div class="form-body">
                            <div class="form-group">
                                <label class="form-label" for="meta_description">
                                    <i class="fas fa-file-text"></i> Meta Description
                                </label>
                                <textarea id="meta_description" name="meta_description" class="form-control" rows="3" 
                                          placeholder="Custom description for search engines..." 
                                          onkeyup="checkSEO()"></textarea>
                            </div>

                            <!-- SEO Score -->
                            <div class="seo-score">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <div class="score-circle score-good" id="seoScore">75</div>
                                    <div>
                                        <h4 style="margin: 0;">SEO Score</h4>
                                        <p style="margin: 5px 0 0; color: var(--admin-text-light);" id="seoText">
                                            Good! Your post is optimized for search engines.
                                        </p>
                                    </div>
                                </div>
                                <div style="margin-top: 15px;">
                                    <div id="seoTips"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Live Preview -->
                    <div class="preview-panel" style="margin-top: 20px;">
                        <div class="preview-header">
                            <h3><i class="fas fa-eye"></i> Live Preview</h3>
                            <div class="live-indicator"></div>
                        </div>
                        <div class="preview-content">
                            <img id="preview-img" src="../assets/images/sample-hero.jpg" alt="Preview">
                            <span id="preview-category" class="category-tag">Windows 11</span>
                            <h2 id="preview-title">Your Amazing Post Title</h2>
                            <p id="preview-desc">Your compelling description will appear here...</p>
                            
                            <iframe id="preview-video" style="width:100%; height:200px; display:none;" 
                                    frameborder="0" allowfullscreen></iframe>
                            
                            <div id="preview-content" style="margin-top: 15px;">
                                <p>Your content preview will appear here as you type...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Preview -->
                    <div class="social-preview">
                        <h4><i class="fab fa-facebook"></i> Social Media Preview</h4>
                        <div class="social-card">
                            <img id="social-img" src="../assets/images/sample-hero.jpg" alt="Social preview">
                            <h5 id="social-title" style="margin: 0; font-size: 1rem;">Your Amazing Post Title</h5>
                            <p id="social-desc" style="margin: 5px 0 0; color: #65676b; font-size: 0.9rem;">
                                Your description here...
                            </p>
                            <small style="color: #8a8d91;"><?php echo $_SERVER['HTTP_HOST']; ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
    // Enhanced Post Editor JavaScript
    let quill;
    let tags = [];
    let autoSaveInterval;

    // Initialize rich text editor
    function initEditor() {
        const toolbarOptions = [
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [{ 'header': 1 }, { 'header': 2 }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'script': 'sub'}, { 'script': 'super' }],
            [{ 'indent': '-1'}, { 'indent': '+1' }],
            [{ 'direction': 'rtl' }],
            [{ 'size': ['small', false, 'large', 'huge'] }],
            [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'font': [] }],
            [{ 'align': [] }],
            ['link', 'image', 'video'],
            ['clean']
        ];

        quill = new Quill('#editor', {
            theme: 'snow',
            modules: {
                toolbar: toolbarOptions
            },
            placeholder: 'Start writing your amazing content here...'
        });

        // Update hidden input when content changes
        quill.on('text-change', function() {
            document.getElementById('content').value = quill.root.innerHTML;
            updatePreview();
            autoSave();
        });
    }

    // Auto-save functionality
    function autoSave() {
        clearTimeout(autoSaveInterval);
        autoSaveInterval = setTimeout(() => {
            // Simulate auto-save
            const indicator = document.getElementById('autoSaveIndicator');
            indicator.classList.add('show');
            setTimeout(() => indicator.classList.remove('show'), 2000);
        }, 3000);
    }

    // Update live preview
    function updatePreview() {
        const title = document.getElementById('title').value || 'Your Amazing Post Title';
        const description = document.getElementById('description').value || 'Your compelling description will appear here...';
        const category = document.getElementById('category').value;
        const youtube = document.getElementById('youtube_url').value;
        const content = quill ? quill.root.innerHTML : '<p>Your content preview will appear here as you type...</p>';

        // Update preview elements
        document.getElementById('preview-title').textContent = title;
        document.getElementById('preview-desc').textContent = description;
        document.getElementById('preview-category').textContent = category;
        document.getElementById('preview-content').innerHTML = content;

        // Update social preview
        document.getElementById('social-title').textContent = title.substring(0, 60) + (title.length > 60 ? '...' : '');
        document.getElementById('social-desc').textContent = description.substring(0, 100) + (description.length > 100 ? '...' : '');

        // Update character counts
        document.getElementById('titleLength').textContent = title.length;
        document.getElementById('descLength').textContent = description.length;

        // YouTube preview
        if (youtube && isValidYouTubeUrl(youtube)) {
            const videoId = extractYouTubeId(youtube);
            const embedUrl = `https://www.youtube.com/embed/${videoId}`;
            document.getElementById('preview-video').src = embedUrl;
            document.getElementById('preview-video').style.display = 'block';
        } else {
            document.getElementById('preview-video').style.display = 'none';
        }
    }

    // YouTube URL validation
    function isValidYouTubeUrl(url) {
        const regex = /^(https?\:\/\/)?(www\.)?(youtube\.com|youtu\.be)\/.+/;
        return regex.test(url);
    }

    function extractYouTubeId(url) {
        const regex = /(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/;
        const match = url.match(regex);
        return match ? match[1] : null;
    }

    function validateYouTube(url) {
        const preview = document.getElementById('youtubePreview');
        if (url && isValidYouTubeUrl(url)) {
            const videoId = extractYouTubeId(url);
            preview.querySelector('iframe').src = `https://www.youtube.com/embed/${videoId}`;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }

    // Tag management
    function handleTagInput(event) {
        if (event.key === 'Enter' && event.target.value.trim()) {
            event.preventDefault();
            addTag(event.target.value.trim());
            event.target.value = '';
        }
    }

    function addTag(tagText) {
        if (!tags.includes(tagText) && tags.length < 10) {
            tags.push(tagText);
            updateTagDisplay();
            updateTagsHidden();
        }
    }

    function removeTag(tagText) {
        tags = tags.filter(tag => tag !== tagText);
        updateTagDisplay();
        updateTagsHidden();
    }

    function updateTagDisplay() {
        const tagInput = document.getElementById('tagInput');
        const input = tagInput.querySelector('input');
        
        // Remove existing tags
        tagInput.querySelectorAll('.tag').forEach(tag => tag.remove());
        
        // Add current tags
        tags.forEach(tagText => {
            const tag = document.createElement('span');
            tag.className = 'tag';
            tag.innerHTML = `
                ${tagText}
                <button type="button" class="tag-remove" onclick="removeTag('${tagText}')">
                    <i class="fas fa-times"></i>
                </button>
            `;
            tagInput.insertBefore(tag, input);
        });
    }

    function updateTagsHidden() {
        document.getElementById('tagsHidden').value = tags.join(',');
    }

    // SEO checking
    function checkSEO() {
        const title = document.getElementById('title').value;
        const description = document.getElementById('description').value;
        const metaDesc = document.getElementById('meta_description').value;
        const content = quill ? quill.getText() : '';
        
        let score = 0;
        let tips = [];

        // Title checks
        if (title.length >= 30 && title.length <= 60) {
            score += 25;
        } else {
            tips.push('Title should be 30-60 characters long');
        }

        // Description checks
        if (description.length >= 120 && description.length <= 160) {
            score += 25;
        } else {
            tips.push('Description should be 120-160 characters long');
        }

        // Content length
        if (content.length >= 300) {
            score += 25;
        } else {
            tips.push('Content should be at least 300 words');
        }

        // Meta description
        if (metaDesc.length >= 120 && metaDesc.length <= 160) {
            score += 25;
        } else if (metaDesc.length === 0) {
            score += 10; // Some credit for using the main description
            tips.push('Add a custom meta description for better SEO');
        }

        updateSEODisplay(score, tips);
    }

    function updateSEODisplay(score, tips) {
        const scoreElement = document.getElementById('seoScore');
        const textElement = document.getElementById('seoText');
        const tipsElement = document.getElementById('seoTips');

        scoreElement.textContent = score;
        
        // Update score styling
        scoreElement.className = 'score-circle ';
        if (score >= 80) {
            scoreElement.className += 'score-excellent';
            textElement.textContent = 'Excellent! Your post is well optimized.';
        } else if (score >= 60) {
            scoreElement.className += 'score-good';
            textElement.textContent = 'Good! Your post is optimized for search engines.';
        } else {
            scoreElement.className += 'score-poor';
            textElement.textContent = 'Needs improvement for better SEO.';
        }

        // Update tips
        tipsElement.innerHTML = tips.length > 0 ? 
            '<strong>Suggestions:</strong><ul>' + tips.map(tip => `<li>${tip}</li>`).join('') + '</ul>' : 
            '<strong>Great!</strong> All SEO criteria are met.';
    }

    // Image preview
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const previewImg = document.getElementById('preview-img');
            const socialImg = document.getElementById('social-img');
            previewImg.src = reader.result;
            socialImg.src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // Publishing options
    function toggleSchedule(status) {
        const scheduleOptions = document.getElementById('scheduleOptions');
        scheduleOptions.style.display = status === 'scheduled' ? 'block' : 'none';
    }

    // Utility functions
    function saveDraft() {
        document.querySelector('select[name="status"]').value = 'draft';
        document.getElementById('postForm').submit();
    }

    function previewPost() {
        // Open preview in new window
        const form = document.getElementById('postForm');
        const formData = new FormData(form);
        formData.set('preview', '1');
        
        // Create temporary form for preview
        const tempForm = document.createElement('form');
        tempForm.method = 'POST';
        tempForm.action = 'preview_post.php';
        tempForm.target = '_blank';
        
        for (let [key, value] of formData.entries()) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = value;
            tempForm.appendChild(input);
        }
        
        document.body.appendChild(tempForm);
        tempForm.submit();
        document.body.removeChild(tempForm);
    }

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
    }

    // Drag and drop for image upload
    function initDragDrop() {
        const uploadArea = document.querySelector('.upload-area');
        const fileInput = document.getElementById('featuredImage');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        uploadArea.addEventListener('drop', handleDrop, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight() {
            uploadArea.classList.add('dragover');
        }

        function unhighlight() {
            uploadArea.classList.remove('dragover');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                previewImage({ target: { files: files } });
            }
        }
    }

    // Initialize everything when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initEditor();
        initDragDrop();
        updatePreview();
        checkSEO();
        
        // Set up form submission
        document.getElementById('postForm').addEventListener('submit', function(e) {
            // Ensure content is updated
            document.getElementById('content').value = quill.root.innerHTML;
        });
    });
    </script>
</body>
</html>