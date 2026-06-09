<?php
session_start(); // Start the session at the beginning of the file
if (!isset($conn)) {
    include 'Connection.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['category_id'], $_POST['name'])) {
        $id = intval($_POST['category_id']);
        $name = trim($_POST['name']);

        if (empty($name)) {
            $_SESSION['error_msg'] = 'Please fill in all required fields.';
            header("Location: Index.php?page=EditCategories");
            exit;
        } else {
            // Check for existing category name
            $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM categories WHERE category_name = :name");
            $stmtCheck->bindParam(':name', $name);
            $stmtCheck->execute();
            $exists = $stmtCheck->fetchColumn();

            if ($exists > 0) {
                $_SESSION['error_msg'] = 'Een categorie met hetzelfde naam bestaat al.';
                header("Location: Index.php?page=EditCategories");
                exit;
            } else {
                try {
                    $stmt = $conn->prepare("UPDATE categories SET category_name = :name WHERE id = :id");
                    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $stmt->execute();
                    $_SESSION['success_msg'] = 'Category updated successfully.';
                    header("Location: Index.php?page=EditCategories");
                    exit;
                } catch (PDOException $e) {
                    $_SESSION['error_msg'] = 'Error updating category: ' . $e->getMessage();
                    header("Location: Index.php?page=EditCategories");
                    exit;
                }
            }
        }
    }
}
?>