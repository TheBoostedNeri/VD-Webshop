<?php
session_start();
include 'Connection.php';

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    // Handle non-logged-in users with session cart
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        die("Geen actieve winkelwagen gevonden.");
    }

    // Retrieve the total price from the query parameter
    if (!isset($_GET['total_price'])) {
        die("Totaalprijs ontbreekt.");
    }
    $total_price = floatval($_GET['total_price']);

    // Retrieve the email address from the form submission
    if (!isset($_POST['email'])) {
        die("E-mailadres ontbreekt.");
    }
    $email = $_POST['email'];

    // Fetch the cart data from the session
    $cartItems = $_SESSION['cart'];

    // Insert the order into the `orders` table without product_ids
    $order_date = date("Y-m-d H:i:s"); // Current date and time
    $insert_sql = "INSERT INTO orders (email, total_price, order_date) VALUES (:email, :total_price, :order_date)";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bindParam(':email', $email);
    $insert_stmt->bindParam(':total_price', $total_price);
    $insert_stmt->bindParam(':order_date', $order_date);
    $insert_stmt->execute();

    // Get the last inserted order ID
    $order_id = $conn->lastInsertId();

    // Insert order items into the `order_items` table; handle multiple quantities of the same product
    foreach ($cartItems as $item) {
        $sql = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (:order_id, :product_id, :quantity)";
        $stmt2 = $conn->prepare($sql);
        $stmt2->bindParam(':order_id', $order_id);
        $stmt2->bindParam(':product_id', $item['product_id']);
        $stmt2->bindParam(':quantity', $item['quantity']);
        $stmt2->execute();
    }

    // Clear the session cart
    unset($_SESSION['cart']);

    // Redirect to a success page
    header("Location: Index.php?page=OrderConfirmed");
    exit();
} else {
    // Handle logged-in users (existing code)
    // Retrieve the logged-in user's email from the session
    $email = $_SESSION['email'];

    // Retrieve the total price from the query parameter
    if (!isset($_GET['total_price'])) {
        die("Totaalprijs ontbreekt.");
    }
    $total_price = floatval($_GET['total_price']);

    // Fetch the cart data from the `cart_items` table
    $sql = "SELECT product_id, quantity FROM cart_items WHERE user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->execute();

    $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($cartItems) {
        // Insert the order into the `orders` table without product_ids
        $order_date = date("Y-m-d H:i:s"); // Current date and time
        $insert_sql = "INSERT INTO orders (email, total_price, order_date) VALUES (:email, :total_price, :order_date)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bindParam(':email', $email);
        $insert_stmt->bindParam(':total_price', $total_price);
        $insert_stmt->bindParam(':order_date', $order_date);
        $insert_stmt->execute();

        // Get the last inserted order ID
        $order_id = $conn->lastInsertId();

        // Insert each cart item as an order item into the `order_items` table
        foreach ($cartItems as $item) {
            $sql = "INSERT INTO order_items (order_id, product_id, quantity) VALUES (:order_id, :product_id, :quantity)";
            $stmt2 = $conn->prepare($sql);
            $stmt2->bindParam(':order_id', $order_id);
            $stmt2->bindParam(':product_id', $item['product_id']);
            $stmt2->bindParam(':quantity', $item['quantity']);
            $stmt2->execute();
        }

        // Clear the cart for the user
        $delete_sql = "DELETE FROM cart_items WHERE user_id = :user_id";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bindParam(':user_id', $_SESSION['user_id']);
        $delete_stmt->execute();

        // Redirect to a success page
        header("Location: Index.php?page=OrderConfirmed");
        exit();
    } else {
        die("Geen actieve winkelwagen gevonden.");
    }
}
