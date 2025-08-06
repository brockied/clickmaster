<?php
// track_visit.php
require_once 'config.php';

// Get the visitor's IP address, page URL, and referrer
$ip_address = $_SERVER['REMOTE_ADDR'];
$page_url = $_SERVER['REQUEST_URI'];
$referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;

try {
    // Insert the visitor's data into the new `visitors` table
    $stmt = $pdo->prepare("
        INSERT INTO visitors (page_url, ip_address, referrer)
        VALUES (:page_url, :ip_address, :referrer)
    ");
    $stmt->execute([
        ':page_url' => $page_url,
        ':ip_address' => $ip_address,
        ':referrer' => $referrer
    ]);
} catch (PDOException $e) {
    error_log("Visitor Tracking Error: " . $e->getMessage());
}