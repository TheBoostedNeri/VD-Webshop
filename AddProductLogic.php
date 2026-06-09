<?php
session_start();

if (!isset($conn)) {
    include 'Connection.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['name'], $_POST['brand'], $_POST['price'])) {
        $name  = trim($_POST['name']);
        $brand = trim($_POST['brand']);
        $price = floatval($_POST['price']);

        if (empty($name) || $price <= 0) {
            $error = "Please fill in all required fields correctly.";
        } else {
            $filename = "";
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $targetDir  = "images/";
                $filename   = basename($_FILES["image"]["name"]);
                $targetFile = $targetDir . $filename;

                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $error = "Failed to upload image.";
                }
            }

            $category_id = intval($_POST['category_id']);
            $gender_id = intval($_POST['gender_id']);
            try {
                $stmt = $conn->prepare("INSERT INTO products (name, brand, category_id, gender_id, price, image) VALUES (:name, :brand, :category_id, :gender_id, :price, :image)");
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':brand', $brand);
                $stmt->bindParam(':category_id', $category_id, PDO::PARAM_INT);
                $stmt->bindParam(':gender_id', $gender_id, PDO::PARAM_INT);
                $stmt->bindParam(':price', $price);
                $stmt->bindParam(':image', $filename);
                $stmt->execute();
                header("Location: Index.php?page=EditProduct#");
                exit;
            } catch (PDOException $e) {
                $error = "Error inserting product: " . $e->getMessage();
            }
        }
    } else {
        $error = "Missing required fields.";
    }
}