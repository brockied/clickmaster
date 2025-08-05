<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'aurioni1_clickmaster');
define('DB_USER', 'aurioni1_brockied');
define('DB_PASS', 'Cls^Ws6y#5pD0Bj!');

try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$site_name = 'My Tutorial Site';
$site_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['PHP_SELF']));
?>