<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($conn)) {
    include 'Connection.php';
}

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['product_id'], $_POST['name'], $_POST['brand'], $_POST['price'], $_POST['gender_id'], $_POST['category_id'])) {
        $id    = intval($_POST['product_id']);
        $name  = trim($_POST['name']);
        $brand = trim($_POST['brand']);
        $price = floatval($_POST['price']);
        $gender_id = intval($_POST['gender_id']);

        if ($id <= 0 || empty($name) || $price <= 0) {
            $error = "Please fill in all required fields correctly.";
        } else {
            $filename = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir = "images/";
                $filename = basename($_FILES["image"]["name"]);
                $targetFile = $targetDir . $filename;

                // Optional: add file type/size checks here

                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $error = "Failed to upload image.";
                }
            }

            if ($filename === null) {
                $stmtOld = $conn->prepare("SELECT image FROM products WHERE id = :id");
                $stmtOld->bindParam(":id", $id, PDO::PARAM_INT);
                $stmtOld->execute();
                $rowOld = $stmtOld->fetch(PDO::FETCH_ASSOC);
                if ($rowOld) {
                    $filename = $rowOld['image']; // Keep old image
                }
            }

            if (!isset($error)) {
                $category_id = intval($_POST['category_id']);
                $stmt = $conn->prepare("UPDATE products SET name = :name, brand = :brand, category_id = :category_id, gender_id = :gender_id, price = :price, image = :image WHERE id = :id");
                $stmt->bindParam(":name", $name, PDO::PARAM_STR);
                $stmt->bindParam(":brand", $brand, PDO::PARAM_STR);
                $stmt->bindParam(":category_id", $category_id, PDO::PARAM_INT);
                $stmt->bindParam(":gender_id", $gender_id, PDO::PARAM_INT);
                $stmt->bindParam(":price", $price, PDO::PARAM_STR);
                $stmt->bindParam(":image", $filename, PDO::PARAM_STR);
                $stmt->bindParam(":id", $id, PDO::PARAM_INT);
                try {
                    if ($stmt->execute()) {
                        header("Location: Index.php?page=EditProduct#");
                        exit;
                    } else {
                        $error = "Error updating product: " . implode(" | ", $stmt->errorInfo());
                    }
                } catch (PDOException $e) {
                    die("Database error: " . $e->getMessage());
                }
            }
        }
    } else {
        $error = "Missing required fields.";
    }
    if (isset($error)) {
        echo '<div style="color:red;font-weight:bold;padding:20px;">' . htmlspecialchars($error) . '</div>';
    }
}