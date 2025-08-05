<?php
// TEMPORARY PASSWORD RESET SCRIPT
// Run this ONCE to reset admin password, then DELETE this file!

require_once '../config.php';

$message = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $message = "Passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $message = "Password must be at least 6 characters!";
    } else {
        try {
            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update admin password
            $stmt = $pdo->prepare("UPDATE admin SET password = ? WHERE username = 'admin'");
            $stmt->execute([$hashed_password]);
            
            if ($stmt->rowCount() > 0) {
                $message = "Password updated successfully! You can now login with: admin / " . $new_password;
                $success = true;
            } else {
                $message = "No admin user found with username 'admin'";
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

// Check if admin table exists and has data
$admin_exists = false;
$admin_count = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM admin");
    $admin_count = $stmt->fetchColumn();
    $admin_exists = true;
} catch (PDOException $e) {
    $message = "Admin table doesn't exist! Please run the database setup first.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Admin Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            background: linear-gradient(135deg, #ff4757, #3742fa);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            font-weight: bold;
        }
        button:hover {
            opacity: 0.9;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
            margin-bottom: 20px;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            margin-top: 20px;
        }
        .status {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Admin Password Reset</h1>
        
        <?php if ($admin_exists): ?>
        <div class="status">
            <strong>Database Status:</strong> ✅ Connected<br>
            <strong>Admin Users:</strong> <?php echo $admin_count; ?> found
        </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <?php if (!$success && $admin_exists): ?>
        <div class="info">
            <strong>Current default login:</strong><br>
            Username: admin<br>
            Password: admin123
        </div>
        
        <form method="post">
            <div class="form-group">
                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required minlength="6">
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>
            
            <button type="submit">Reset Password</button>
        </form>
        <?php endif; ?>
        
        <?php if (!$admin_exists): ?>
        <div class="error">
            ❌ Admin table not found! Please run the database setup SQL first.
        </div>
        <div style="margin-top: 20px;">
            <a href="../index.php" style="color: #007bff;">← Back to Website</a>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div style="text-align: center; margin-top: 20px;">
            <a href="login.php" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                Go to Login Page
            </a>
        </div>
        <?php endif; ?>
        
        <div class="warning">
            <strong>⚠️ Security Warning:</strong> Delete this file (reset_password.php) after use!
        </div>
    </div>
</body>
</html>