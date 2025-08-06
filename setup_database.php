<?php
/**
 * Database Setup Script
 * Run this file once to set up your database with all required tables
 * 
 * Instructions:
 * 1. Upload this file to your website root directory
 * 2. Visit: https://yourdomain.com/setup_database.php
 * 3. Delete this file after successful setup
 */

require_once 'config.php';

$success_messages = [];
$error_messages = [];

// Function to execute SQL safely
function executeSQL($pdo, $sql, $description) {
    global $success_messages, $error_messages;
    try {
        $pdo->exec($sql);
        $success_messages[] = "✅ $description";
        return true;
    } catch (PDOException $e) {
        $error_messages[] = "❌ $description: " . $e->getMessage();
        return false;
    }
}

// Start setup
try {
    echo "<h1>🚀 Database Setup</h1>";
    echo "<p>Setting up your tutorial website database...</p>";
    
    // 1. Create Posts table
    $sql = "CREATE TABLE IF NOT EXISTS posts (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        content LONGTEXT NOT NULL,
        featured_image VARCHAR(255),
        youtube_url VARCHAR(255),
        category VARCHAR(100) NOT NULL,
        tags TEXT,
        status ENUM('published', 'draft', 'scheduled') DEFAULT 'published',
        views INT DEFAULT 0,
        likes INT DEFAULT 0,
        author VARCHAR(100) DEFAULT 'Admin',
        reading_time VARCHAR(50) DEFAULT '5 min read',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    executeSQL($pdo, $sql, "Created posts table");

    // 2. Create Comments table (with all required columns)
    $sql = "CREATE TABLE IF NOT EXISTS comments (
        id INT PRIMARY KEY AUTO_INCREMENT,
        post_id INT NOT NULL,
        parent_id INT DEFAULT 0,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        website VARCHAR(255),
        comment TEXT NOT NULL,
        status ENUM('approved', 'pending', 'spam') DEFAULT 'pending',
        likes INT DEFAULT 0,
        ip_address VARCHAR(45),
        user_agent TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_post_id (post_id),
        INDEX idx_parent_id (parent_id),
        INDEX idx_status (status),
        INDEX idx_created_at (created_at)
    )";
    executeSQL($pdo, $sql, "Created comments table with proper structure");

    // 3. Create Subscribers table
    $sql = "CREATE TABLE IF NOT EXISTS subscribers (
        id INT PRIMARY KEY AUTO_INCREMENT,
        email VARCHAR(150) UNIQUE NOT NULL,
        status ENUM('subscribed', 'unsubscribed', 'pending') DEFAULT 'subscribed',
        source VARCHAR(100) DEFAULT 'website',
        category VARCHAR(100),
        ip_address VARCHAR(45),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_status (status)
    )";
    executeSQL($pdo, $sql, "Created subscribers table");

    // 4. Create Admin table
    $sql = "CREATE TABLE IF NOT EXISTS admin (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(150),
        full_name VARCHAR(100),
        role ENUM('admin', 'editor') DEFAULT 'admin',
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    executeSQL($pdo, $sql, "Created admin table");

    // 5. Create Settings table
    $sql = "CREATE TABLE IF NOT EXISTS settings (
        id INT PRIMARY KEY AUTO_INCREMENT,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_key (setting_key)
    )";
    executeSQL($pdo, $sql, "Created settings table");

    // Insert default admin user
    $sql = "INSERT IGNORE INTO admin (username, password, email, full_name) VALUES 
            ('admin', '$2y$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com', 'Administrator')";
    executeSQL($pdo, $sql, "Created default admin user (username: admin, password: admin123)");

    // Insert default settings
    $sql = "INSERT IGNORE INTO settings (setting_key, setting_value, setting_type) VALUES 
            ('site_name', 'My Tutorial Site', 'string'),
            ('site_description', 'Professional Windows tutorials and tech guides', 'string'),
            ('posts_per_page', '10', 'number'),
            ('allow_comments', 'true', 'boolean'),
            ('comment_moderation', 'true', 'boolean'),
            ('google_analytics', '', 'string'),
            ('facebook_pixel', '', 'string')";
    executeSQL($pdo, $sql, "Inserted default settings");

    // Insert sample data (optional)
    $sql = "INSERT IGNORE INTO posts (title, description, content, featured_image, category, tags, views, likes) VALUES 
            ('10 Windows 11 Tricks That Will Blow Your Mind', 'Discover amazing Windows 11 features that most users never know about.', '<h3>Introduction</h3><p>Windows 11 has many hidden features that can boost your productivity. Here are 10 tricks that will change how you use your computer.</p><h3>1. Virtual Desktops</h3><p>Create multiple desktops for different tasks and switch between them easily with Win + Tab.</p><h3>2. Snap Layouts</h3><p>Hover over the maximize button to see different window arrangements.</p><h3>3. Focus Assist</h3><p>Block notifications during work hours to stay focused on important tasks.</p>', 'assets/images/sample-hero.jpg', 'Windows 11', 'windows 11, tips, tricks, productivity', 15420, 892),
            ('Fix Windows 10 In Under 5 Minutes', 'Quick solutions to the most common Windows 10 problems that anyone can do.', '<h3>Common Windows 10 Issues</h3><p>Windows 10 can sometimes be frustrating, but most issues have simple solutions.</p><h3>1. Slow Performance</h3><p>Run Disk Cleanup and disable startup programs you dont need.</p><h3>2. WiFi Problems</h3><p>Reset your network settings with these simple steps.</p><h3>3. Update Issues</h3><p>Use the Windows Update Troubleshooter to fix update problems.</p>', 'assets/images/sample1.jpg', 'Windows 10', 'windows 10, troubleshooting, fix, repair', 8230, 456),
            ('WiFi Not Working? Try This Secret Method', 'A little-known Windows feature that can fix most WiFi connection issues instantly.', '<h3>The Secret WiFi Fix</h3><p>This hidden Windows command can resolve 90% of WiFi connection problems.</p><h3>Step-by-Step Instructions</h3><p>1. Press Win + R to open Run dialog<br>2. Type cmd and press Enter<br>3. Run these commands in order: ipconfig /release, ipconfig /flushdns, ipconfig /renew</p><h3>Why This Works</h3><p>This process refreshes your IP address and clears DNS cache.</p>', 'assets/images/sample2.jpg', 'Troubleshooting', 'wifi, internet, connection, troubleshooting', 12450, 678)";
    executeSQL($pdo, $sql, "Inserted sample posts");

    // Insert sample comments
    $sql = "INSERT IGNORE INTO comments (post_id, name, email, comment, status, likes) VALUES 
            (1, 'John Smith', 'john@example.com', 'This is amazing! I never knew about these features. Thank you for sharing!', 'approved', 5),
            (1, 'Sarah Johnson', 'sarah@example.com', 'The snap layouts feature is a game changer. Thanks for the tutorial!', 'approved', 3),
            (2, 'Mike Wilson', 'mike@example.com', 'This fixed my slow laptop issue. You saved me a trip to the repair shop!', 'approved', 8),
            (1, 'Emma Davis', 'emma@example.com', 'Great tutorial! Could you make one about Windows 11 security features next?', 'pending', 0)";
    executeSQL($pdo, $sql, "Inserted sample comments");

    // Insert sample subscribers
    $sql = "INSERT IGNORE INTO subscribers (email, source) VALUES 
            ('subscriber1@example.com', 'website'),
            ('subscriber2@example.com', 'newsletter'),
            ('subscriber3@example.com', 'website')";
    executeSQL($pdo, $sql, "Inserted sample subscribers");

    // Display results
    echo "<div style='max-width: 800px; margin: 50px auto; font-family: Arial, sans-serif; padding: 20px;'>";
    
    if (!empty($success_messages)) {
        echo "<h2 style='color: #28a745;'>✅ Setup Successful!</h2>";
        echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; padding: 15px; margin: 20px 0;'>";
        foreach ($success_messages as $message) {
            echo "<p style='margin: 5px 0; color: #155724;'>$message</p>";
        }
        echo "</div>";
    }
    
    if (!empty($error_messages)) {
        echo "<h2 style='color: #dc3545;'>⚠️ Some Issues Occurred:</h2>";
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; padding: 15px; margin: 20px 0;'>";
        foreach ($error_messages as $message) {
            echo "<p style='margin: 5px 0; color: #721c24;'>$message</p>";
        }
        echo "</div>";
    }
    
    // Check table status
    echo "<h2>📊 Database Status:</h2>";
    $tables = ['posts', 'comments', 'subscribers', 'admin', 'settings'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<p>✅ <strong>$table</strong>: $count records</p>";
        } catch (PDOException $e) {
            echo "<p>❌ <strong>$table</strong>: Error - " . $e->getMessage() . "</p>";
        }
    }
    
    echo "<div style='background: #cce5ff; border: 1px solid #99d6ff; border-radius: 5px; padding: 20px; margin: 30px 0;'>";
    echo "<h3>🎉 Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Delete this setup file (setup_database.php) for security</li>";
    echo "<li>Login to admin panel: <a href='admin/login.php'>admin/login.php</a></li>";
    echo "<li>Default login: <strong>admin</strong> / <strong>admin123</strong></li>";
    echo "<li>Change your admin password in the settings</li>";
    echo "<li>Start creating your first post!</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "</div>";

} catch (PDOException $e) {
    echo "<h1 style='color: red;'>Database Connection Error</h1>";
    echo "<p>Could not connect to database: " . $e->getMessage() . "</p>";
    echo "<p>Please check your config.php file and database settings.</p>";
}
?>