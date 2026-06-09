<?php
if (!isset($conn)) {
    include 'Connection.php';
}

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['name'])) {
        $name = trim($_POST['name']);

        if (empty($name) || mb_strlen($name, 'UTF-8') < 1)  {
            $error = "Please fill in all required fields.";
        } else {
            // Check for existing category name
            $stmtCheck = $conn->prepare("SELECT COUNT(*) FROM categories WHERE category_name = :name");
            $stmtCheck->bindParam(':name', $name);
            $stmtCheck->execute();
            $exists = $stmtCheck->fetchColumn();

            if ($exists > 0) {
                session_start();
                $_SESSION['error_msg'] = 'Een categorie met hetzelfde naam bestaat al';
                header("Location: Index.php?page=EditCategories");
            } else {
                try {
                    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (:name)");
                    $stmt->bindParam(':name', $name);
                    $stmt->execute();
                    header("Location: Index.php?page=EditCategories");
                    $successMsg = 'Category updated successfully.';
                } catch (PDOException $e) {
                    $error = "Error inserting category: " . $e->getMessage();
                }
            }
        }
    }
}