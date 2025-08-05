<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<header>
    <h1><?php echo $site_name; ?></h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="category.php?cat=Windows 10">Windows 10</a>
        <a href="category.php?cat=Windows 11">Windows 11</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<div class="post-container" style="max-width:800px; margin:40px auto; background:#fff; padding:30px; border-radius:8px;">
    <h2>About <?php echo $site_name; ?></h2>
    <p>Welcome to <?php echo $site_name; ?>! We create easy-to-follow tutorials for Windows 10 and 11 users. 
       Our goal is to help everyone from beginners to advanced users troubleshoot, optimize, and enjoy their PCs.</p>
    <p>Here you will find:</p>
    <ul>
        <li>Step-by-step Windows tutorials</li>
        <li>Fixes for common PC issues</li>
        <li>Tips to speed up and secure your computer</li>
    </ul>
    <p>Stay updated by subscribing to our newsletter and sharing our tutorials with friends.</p>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
</footer>

</body>
</html>
