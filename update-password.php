<?php
if (
    isset($_POST['confirm_password']) &&
    isset($_POST['reset_link_token']) &&
    isset($_POST['email'])
) {
    include "config.php";

    $password = $_POST['confirm_password'];
    $token = $_POST['reset_link_token'];
    $email = $_POST['email'];

    // 1️⃣ Check if both passwords match (if also sent password field)
    if (isset($_POST['password']) && $_POST['password'] !== $_POST['confirm_password']) {
        echo "<p>Passwords do not match.</p>";
        exit;
    }

    // 2️⃣ Verify the reset link is valid
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND reset_link_token = ?");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        // 3️⃣ Hash the new password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 4️⃣ Update the password and clear the token
        $update = $conn->prepare("UPDATE users SET password = ?, reset_link_token = NULL, expiry_date = NULL WHERE email = ?");
        $update->bind_param("ss", $hashed_password, $email);

        if ($update->execute()) {
            echo "<p>Your password has been updated successfully.</p>";
        } else {
            echo "<p>Failed to update password. Please try again.</p>";
        }

    } else {
        echo "<p>Invalid or expired password reset link.</p>";
    }
}
?>
