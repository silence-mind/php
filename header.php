<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Add loading overlay
?>
<?php include 'loading.php'; ?>
<?php

?>
<header class="navbar">
    <h2>010101010011110011</h2>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="menu-icon">
        <span></span>
        <span></span>
        <span></span>
    </label>
    <ul class="nav-menu">
        <li><a href="index.php">Home</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="logout.php">Logout</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="post.php">Post</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</header>
<link rel="stylesheet" href="style/header.css">
