<?php
include 'header.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style/index.css">
</head>
<body>
    <div class="container">
        <h1>Welcome!</h1>
        <?php if (isset($_SESSION['name'])): ?>
            <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> 👋</p>
        <?php else: ?>
            <p>Please login or register to access full features 😊 <br>
        <?php endif; ?>
    </div>
    <?php include 'animation.php'; ?>
</body>
</html>
