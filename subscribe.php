<?php
require_once 'config.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $category = isset($_POST['category']) ? $_POST['category'] : '';
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Please enter a valid email address.';
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $response['message'] = 'You are already subscribed to our newsletter!';
                $response['success'] = true;
            } else {
                // Insert new subscriber
                $stmt = $pdo->prepare("INSERT INTO subscribers (email, status, source, created_at) VALUES (?, 'subscribed', 'website', NOW())");
                $stmt->execute([$email]);
                
                $response['success'] = true;
                $response['message'] = 'Thank you for subscribing! Welcome to our community of tech enthusiasts.';
                
                // Optional: Send welcome email here
                // sendWelcomeEmail($email);
            }
        } catch (PDOException $e) {
            $response['message'] = 'Sorry, there was an error processing your subscription. Please try again.';
            error_log("Newsletter subscription error: " . $e->getMessage());
        }
    }
} else {
    $response['message'] = 'Invalid request method.';
}

// Return JSON response for AJAX requests
if (isset($_POST['ajax']) || isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Redirect back with message for regular form submissions
$redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
$redirect_url .= (strpos($redirect_url, '?') !== false ? '&' : '?') . 'subscribe=' . ($response['success'] ? 'success' : 'error') . '&msg=' . urlencode($response['message']);

header("Location: " . $redirect_url);
exit;
?>