<?php
if (!isset($conn)) {
    include 'Connection.php';
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = :id");
    $checkStmt->bindParam(":id", $id, PDO::PARAM_INT);
    $checkStmt->execute();
    $row = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($row['count'] > 0) {
        $updateStmt = $conn->prepare("UPDATE products SET category_id = NULL WHERE category_id = :id");
        $updateStmt->bindParam(":id", $id, PDO::PARAM_INT);
        $updateStmt->execute();
    }

    try {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        header("Location: Index.php?page=EditCategories");
        exit;
    } catch (PDOException $e) {
        echo "Error deleting category: " . $e->getMessage();
    }
} else {
    echo "Invalid category ID.";
}