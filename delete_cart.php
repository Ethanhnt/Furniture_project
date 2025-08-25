<?php
session_start();
require_once 'connection.php';

if (isset($_GET['product_id']) && isset($_SESSION['username'])) {
    $product_id = $_GET['product_id'];
    $username   = $_SESSION['username'];

    // Get user_id
    $stmt = $connection->prepare("SELECT id FROM Users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    if ($user_id) {
        // Delete the product from cart
        $stmt = $connection->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();

        header("Location: shop.php"); // Redirect back to cart
        exit();
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid request.";
}
?>
