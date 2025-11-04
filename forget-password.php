<?php
include 'config.php';
session_start();
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <link rel="stylesheet" href="style/forget-password.css">
</head>
<body>
    <div class="container">
        <h2>Send Reset Password Link in Email with Expiry Time Using PHP</h2>
        <form action="send-token-email.php" method="post">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" name="email" class="form-control" id="email" required>
            </div>
            <input type="submit" name="submit" class="submit-btn" value="Send Reset Link">
        </form>
    </div>
</body>
</html>