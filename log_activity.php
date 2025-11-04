<?php
require_once 'config.php';
session_start(); // must be before using $_SESSION

// Get user_id if logged in
$user_id = $_SESSION['user_id'] ?? null;
$ip_address = $_SERVER['REMOTE_ADDR'];
$user_agent = $_SERVER['HTTP_USER_AGENT'];
$page = basename($_SERVER['PHP_SELF']);
$action = 'visit';

// Insert log
$stmt = $pdo->prepare("
    INSERT INTO user_logs (user_id, ip_address, user_agent, page, action)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$user_id, $ip_address, $user_agent, $page, $action]);
?>
