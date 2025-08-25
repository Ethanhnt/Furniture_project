<?php
session_start();
require_once 'connection.php';

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Get user ID
    $stmt = $connection->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    // Delete cart items for this user
    $stmt = $connection->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();

    // Destroy session
    session_unset();
    session_destroy();
}

// Redirect to login or home page
header("Location: index.php");
exit();
?>
