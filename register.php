<?php  
include 'config.php';
session_start();
include 'header.php';

$message = "";
$toastClass = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $inviting_code = $_POST['invting_code'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Basic validation
    if ($inviting_code == '' || $name == '' || $email == '' || $password == '') {
        $message = "All fields are required!";
        $toastClass = "bg-warning";
    } else {
        // Check inviting code
        $check = $pdo->prepare("SELECT * FROM inviting_code WHERE id = :code LIMIT 1");
        $check->execute([':code' => $inviting_code]);

        if ($check->rowCount() == 0) {
            $message = "Invalid or already used inviting code ❌";
            $toastClass = "bg-danger";
        } else {

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            try {
                // Insert new user
                $sql = "INSERT INTO users (name, email, password) 
                        VALUES (:name, :email, :password)";
                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password' => $hashed_password
                ]);

                // Delete the used invite code (prevent reuse)
                $delete = $pdo->prepare("DELETE FROM inviting_code WHERE id = :code");
                $delete->execute([':code' => $inviting_code]);

                $message = "Registration successful ✅";
                $toastClass = "bg-success";
                header("Location: login.php");
                exit;

            } catch(PDOException $e){
                $message = "Error: " . htmlspecialchars($e->getMessage());
                $toastClass = "bg-danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style/register.css">
</head>
<body>
    <div class="form-container">
        <h1>Create Account</h1>

        <?php if ($message != ""): ?>
        <div class="toast <?php echo $toastClass; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="register.php" name="myForm">


            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label for="invting_code">Inviting Code</label>
            <input type="text" id="invting_code" name="invting_code" required>

            <button type="submit">Register</button>
        </form>
    </div>
</body>
</html>
