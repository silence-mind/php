<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password Form</title>
</head>
<body>
    <div class="container">
        <h2>Reset Your Password</h2>

        <?php
        if (isset($_GET['email']) && isset($_GET['token'])) {
            include "config.php";

            $email = $_GET['email'];
            $token = $_GET['token'];
            $current_date = date("Y-m-d H:i:s");

            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_link_token = ?");
            $stmt->bind_param("ss", $email, $token);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();

                if ($row['expiry_date'] >= $current_date) {
                    ?>
                    <form action="update-password.php" method="post">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        <input type="hidden" name="reset_link_token" value="<?php echo htmlspecialchars($token); ?>">
                        
                        <div>
                            <label for="new-password">New Password</label><br>
                            <input type="password" name="password" id="new-password" required>
                        </div>
                        <div>
                            <label for="confirm-password">Confirm Password</label><br>
                            <input type="password" name="confirm_password" id="confirm-password" required>
                        </div>
                        <br>
                        <input type="submit" name="submit" value="Reset Password">
                    </form>
                    <?php
                } else {
                    echo "<p>This password reset link has expired.</p>";
                }
            } else {
                echo "<p>Invalid password reset link.</p>";
            }
        } else {
            echo "<p>Missing required parameters.</p>";
        }
        ?>
    </div>
</body>
</html>
