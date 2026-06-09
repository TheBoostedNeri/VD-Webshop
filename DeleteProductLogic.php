<?php
if (!isset($conn)) {
    include 'Connection.php';
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    try {
        // Check if the product has been ordered by querying the `order_items` table
        $stmtOrderCheck = $conn->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = :id");
        $stmtOrderCheck->bindParam(":id", $id, PDO::PARAM_INT);
        $stmtOrderCheck->execute();
        $orderCount = $stmtOrderCheck->fetchColumn();

        if ($orderCount > 0) {
            // Product has been ordered, so perform a soft delete
            $stmtProduct = $conn->prepare("UPDATE products SET is_active = 0 WHERE id = :id");
            $stmtProduct->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtProduct->execute();

        } else {
            // Product has not been ordered, so perform a hard delete
            // First, delete any cart items associated with the product
            $stmtCart = $conn->prepare("DELETE FROM cart_items WHERE product_id = :id");
            $stmtCart->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtCart->execute();

            // Then, delete the product from the `products` table
            $stmtProduct = $conn->prepare("DELETE FROM products WHERE id = :id");
            $stmtProduct->bindParam(":id", $id, PDO::PARAM_INT);
            $stmtProduct->execute();
            echo "Product has been deleted from the database.";
        }

        header("Location: Index.php?page=EditProduct");
        exit;
    } catch (PDOException $e) {
        echo "Error deleting product: " . $e->getMessage();
    }
} else {
    echo "Invalid product ID.";
}
