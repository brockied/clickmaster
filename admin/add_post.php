<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
require_once '../config.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $youtube_url = $_POST['youtube_url'] ?? '';

    $featured_image = "";
    if (!empty($_FILES['featured_image']['name'])) {
        $target_dir = "../assets/uploads/";
        $filename = time() . "_" . basename($_FILES["featured_image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["featured_image"]["tmp_name"], $target_file)) {
            $featured_image = "assets/uploads/" . $filename;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO posts (title, description, category, youtube_url, featured_image, content, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$title, $description, $category, $youtube_url, $featured_image, $_POST['content']]);

    $message = "Post created successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Post - Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <script src="assets/js/admin.js" defer></script>
    <script>
        function updatePreview(){
            document.getElementById('preview-title').innerText = document.getElementById('title').value;
            document.getElementById('preview-desc').innerText = document.getElementById('description').value;

            let youtube = document.getElementById('youtube_url').value;
            let previewVideo = document.getElementById('preview-video');
            if(youtube){
                previewVideo.src = youtube.replace("watch?v=", "embed/");
                previewVideo.style.display = 'block';
            } else {
                previewVideo.style.display = 'none';
            }

            document.getElementById('preview-content').innerHTML = document.getElementById('content').value;
        }

        function previewImage(event){
            const reader = new FileReader();
            reader.onload = function(){
                document.getElementById('preview-img').src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</head>
<body>
    <div class="sidebar">
        <h2>Admin</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_post.php">Add Post</a>
        <a href="posts.php">Manage Posts</a>
        <a href="comments.php">Comments</a>
        <a href="newsletter.php">Newsletter</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Add New Post</h1>
        <?php if($message) echo "<p class='message success'>$message</p>"; ?>

        <form class="form-container" method="post" enctype="multipart/form-data" style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
            <div class="form-left card">
                <input type="text" id="title" name="title" placeholder="Post Title" required onkeyup="updatePreview()">
                <textarea id="description" name="description" placeholder="Short Description" rows="3" onkeyup="updatePreview()"></textarea>
                <select name="category" onchange="updatePreview()">
                    <option value="Windows 10">Windows 10</option>
                    <option value="Windows 11">Windows 11</option>
                    <option value="Tutorial">Tutorial</option>
                </select>
                <input type="text" id="youtube_url" name="youtube_url" placeholder="YouTube URL (Optional)" onkeyup="updatePreview()">
                <input type="file" name="featured_image" onchange="previewImage(event)">
                <textarea id="content" name="content" placeholder="Post Content (HTML supported)" rows="8" onkeyup="updatePreview()"></textarea>
                <button type="submit">Publish Post</button>
            </div>

            <div class="preview-right card">
                <img id="preview-img" src="../assets/images/sample-hero.jpg" alt="Preview">
                <h2 id="preview-title">Post Title</h2>
                <p id="preview-desc">Post short description will appear here.</p>
                <iframe id="preview-video" style="width:100%; height:250px; display:none;" frameborder="0" allowfullscreen></iframe>
                <div id="preview-content" style="margin-top:15px;">
                    <p>Your content preview will appear here...</p>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
