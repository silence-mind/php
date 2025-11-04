<?php
include "config.php";
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";
$toastClass = "";

if (isset($_POST['submit']) && !empty($_POST['email'])) {

    $email = trim($_POST['email']);

    // 1️⃣ Check if the user exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        // 2️⃣ Generate a secure token and expiry time (1 hour)
        $token = bin2hex(random_bytes(32));
        $expiry_date = date("Y-m-d H:i:s", time() + 3600);

        // 3️⃣ Update the user record with token and expiry
        $updateStmt = $pdo->prepare("UPDATE users SET reset_link_token = ?, expiry_date = ? WHERE email = ?");
        $updateStmt->execute([$token, $expiry_date, $email]);

        // 4️⃣ Prepare the reset link (use your VPS domain)
        $link = 'https://localhost/reset-password.php?email=' 
                . urlencode($email) . '&token=' . $token;

        // 5️⃣ Prepare the email content
        $to_email = $email;
        $subject = "Reset Password";
        $email_message = "
        <html>
        <body>
            <p>Click the link below to reset your password:</p>
            <p><a href=\"$link\">Click To Reset Password</a></p>
            <p>Or copy this link: $link</p>
            <p>This link will expire in 1 hour.</p>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: no-reply@yourdomain.com\r\n";

        // 6️⃣ Send the email using PHP mail()
        if (@mail($to_email, $subject, $email_message, $headers)) {
            $message = "Check your email and click the link to reset your password.";
            $toastClass = "bg-success";
        } else {
            $message = "Failed to send email. Please try again later.";
            $toastClass = "bg-danger";
        }

    } else {
        $message = "Invalid Email Address.";
        $toastClass = "bg-warning";
    }
} else {
    header("Location: forget-password.php");
    exit();
}
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <link rel="stylesheet" href="style/forget-password.css">
</head>
<body>
    <div class="container">
        <h2>Password Reset</h2>

        <?php if ($message != ""): ?>
        <div class="toast <?php echo $toastClass; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <div class="action-container">
            <a href="login.php" class="submit-btn">Back to Login</a>
        </div>
    </div>
</body>
</html>
