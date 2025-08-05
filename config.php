<?php
// Your existing database config
define('DB_HOST', 'localhost');
define('DB_NAME', 'aurioni1_clickmaster');  // Update this
define('DB_USER', 'aurioni1_brockied');       // Update this
define('DB_PASS', 'Cls^Ws6y#5pD0Bj!');       // Update this

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$site_name = 'My Tutorial Site';  // Update this
$site_url = 'https://clickmaster.uk';  // Update this
?>