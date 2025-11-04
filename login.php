<?php
include 'config.php';
session_start();
include 'header.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = trim($_POST["password"] ?? '');

    // Validate fields
    if ($email === '' || $password === '') {
        $message = "Please enter email and password";
        $toastClass = "bg-warning";
    } else {
        try {
            // ✅ Check if user exists
            $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // ✅ Verify password
                if (password_verify($password, $user['password'])) {
                session_regenerate_id(true); // prevent session fixation
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];    // ✅ set name, not email
                // optional: you can still set email if you need it
                 // log login
                require 'log_activity.php';
                header("Location: index.php");
                exit();
                    // ✅ Log successful login
             
                } else {
                    require 'log_activity.php';
                    $message = "Incorrect password ❌";
                    $toastClass = "bg-danger";
                }
            }
        } catch (PDOException $e) {
            $message = "Database error: " . htmlspecialchars($e->getMessage());
            $toastClass = "bg-danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="style/login.css">
</head>
<body>
    <div class="form-container">
        <h1>Login</h1>

        <?php if ($message != ""): ?>
        <div class="toast <?php echo $toastClass; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <a class="forget_pass" href="forget-password.php">Forget Password</a>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
