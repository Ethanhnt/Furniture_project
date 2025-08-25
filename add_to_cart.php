<?php
session_start();
require_once 'connection.php';

// ✅ If user not logged in, redirect to register
if (!isset($_SESSION['username'])) {
    header("Location: register.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['id'];
    $quantity   = $_POST['quantity'];
    $image      = $_POST['image'];
    $price      = $_POST['price'];
    $name       = $_POST['name'];
    $username   = $_SESSION['username'];

    // 1. Get user ID
    $stmt = $connection->prepare("SELECT id FROM Users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $stmt->close();

    if ($user_id) {
        // 2. Check if product already in cart
        $stmt = $connection->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Update quantity
            $stmt->bind_result($existing_quantity);
            $stmt->fetch();
            $new_quantity = $existing_quantity + $quantity;

            $update_stmt = $connection->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $update_stmt->bind_param("iii", $new_quantity, $user_id, $product_id);
            $update_stmt->execute();
            $update_stmt->close();
        } else {
            // Insert new item
            $insert_stmt = $connection->prepare(
                "INSERT INTO cart (user_id, product_id, quantity, price, image, name) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $insert_stmt->bind_param("iiidss", $user_id, $product_id, $quantity, $price, $image, $name);
            $insert_stmt->execute();
            $insert_stmt->close();
        }

        $stmt->close();

        // Redirect to cart
        header("Location: shop.php");
        exit();
    } else {
        echo "User not found.";
        header("Location: register.php");

    }
}
?>
