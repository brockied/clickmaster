<?php
require_once 'config.php';
$message = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = strip_tags($_POST['name']);
    $email = strip_tags($_POST['email']);
    $msg = strip_tags($_POST['message']);

    // Verify reCAPTCHA
    $secretKey = "YOUR_RECAPTCHA_SECRET_KEY"; // replace with actual secret key
    $responseKey = $_POST['g-recaptcha-response'];
    $userIP = $_SERVER['REMOTE_ADDR'];
    $api_url = "https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$responseKey}&remoteip={$userIP}";
    $response = file_get_contents($api_url);
    $responseKeys = json_decode($response, true);

    if(intval($responseKeys["success"]) !== 1) {
        $message = "<p class='message error'>Captcha verification failed. Please try again.</p>";
    } else {
        // Send email
        $to = "your@email.com"; // replace with your email
        $subject = "Contact Form: $name";
        $body = "Name: $name\nEmail: $email\n\nMessage:\n$msg";
        $headers = "From: $email\r\nReply-To: $email";

        if(@mail($to, $subject, $body, $headers)){
            $message = "<p class='message success'>Thank you! Your message has been sent.</p>";
        } else {
            $message = "<p class='message error'>Message failed to send. Please try later.</p>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - <?php echo $site_name; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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

<div class="post-container" style="max-width:600px; margin:40px auto; background:#fff; padding:30px; border-radius:8px;">
    <h2>Contact Us</h2>
    <?php echo $message; ?>
    <form method="post">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
        <div class="g-recaptcha" data-sitekey="YOUR_RECAPTCHA_SITE_KEY"></div>
        <button type="submit">Send Message</button>
    </form>
</div>

<footer>
    <p>&copy; <?php echo date('Y'); ?> <?php echo $site_name; ?>. All Rights Reserved.</p>
</footer>

</body>
</html>
