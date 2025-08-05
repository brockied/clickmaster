<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_name; ?> - Tutorials</title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<header>
    <h1><?php echo $site_name; ?></h1>
    <nav>
        <a href="#">Home</a>
        <a href="#">Windows 10</a>
        <a href="#">Windows 11</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
    </nav>
</header>

<!-- Hero Featured Post -->
<div class="hero">
    <img src="assets/images/sample-hero.jpg" alt="Featured Tutorial">
    <h2>How to Fix Windows 11 Start Menu</h2>
</div>

<!-- Recent Videos Section -->
<h2 class="section-title">Recent Videos</h2>
<div class="grid">
    <div class="card">
        <img src="assets/images/sample1.jpg" alt="">
        <div class="card-content">
            <h3>Windows 10 Speed Optimization</h3>
            <p>Learn how to make your Windows 10 PC faster with easy tweaks.</p>
        </div>
    </div>
    <div class="card">
        <img src="assets/images/sample2.jpg" alt="">
        <div class="card-content">
            <h3>Fixing WiFi Issues in Windows 11</h3>
            <p>Step-by-step tutorial to fix WiFi disconnecting problems.</p>
        </div>
    </div>
    <div class="card">
        <img src="assets/images/sample3.jpg" alt="">
        <div class="card-content">
            <h3>Install Windows 11 Without TPM 2.0</h3>
            <p>Bypass TPM checks and install Windows 11 safely.</p>
        </div>
    </div>
</div>

<!-- Recent Articles Section -->
<h2 class="section-title">Latest Articles</h2>
<div class="grid">
    <div class="card">
        <img src="assets/images/sample4.jpg" alt="">
        <div class="card-content">
            <h3>10 Hidden Windows Features</h3>
            <p>Discover features in Windows you probably didn’t know about.</p>
        </div>
    </div>
    <div class="card">
        <img src="assets/images/sample5.jpg" alt="">
        <div class="card-content">
            <h3>Fixing Slow Boot Issues</h3>
            <p>Speed up startup and fix Windows boot delays.</p>
        </div>
    </div>
    <div class="card">
        <img src="assets/images/sample6.jpg" alt="">
        <div class="card-content">
            <h3>Protecting Your PC from Viruses</h3>
            <p>Essential tips to keep your computer secure from malware.</p>
        </div>
    </div>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
</footer>

</body>
</html>
