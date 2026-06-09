<?php
include 'Connection.php';

if (!isset($conn)) {
    echo "Connection failed";
    exit;
}

// Fetch category_id and gender_id from the URL
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
$gender_id = isset($_GET['gender_id']) ? $_GET['gender_id'] : null;

$products = []; // Initialize an empty array for products
$category_name = "";
$gender_name = "";

// Adjusted query logic to handle either gender only or both gender and category
if ($gender_id) {
    // Fetch gender name
    $genderQuery = "SELECT gender_name FROM genders WHERE id = :gender_id";
    $genderStmt = $conn->prepare($genderQuery);
    $genderStmt->bindParam(':gender_id', $gender_id);
    $genderStmt->execute();
    $gender_name = $genderStmt->fetch(PDO::FETCH_ASSOC)['gender_name'];

    if ($category_id) {
        // Fetch category name
        $categoryQuery = "SELECT category_name FROM categories WHERE id = :category_id";
        $categoryStmt = $conn->prepare($categoryQuery);
        $categoryStmt->bindParam(':category_id', $category_id);
        $categoryStmt->execute();
        $category_name = $categoryStmt->fetch(PDO::FETCH_ASSOC)['category_name'];

        $sql = "SELECT * FROM products WHERE category_id = :category_id AND gender_id = :gender_id ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':gender_id', $gender_id);
    } else {
        $sql = "SELECT * FROM products WHERE gender_id = :gender_id ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':gender_id', $gender_id);
    }
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>V&D Webshop - Selected Category and Gender</title>
    <link rel="stylesheet" href="CSS/HomePage.css">
</head>
<body>

<section class="products">
    <h2>Producten van <?php echo $gender_name . ($category_name ? " - " . $category_name : ""); ?></h2>
    <div class="product-list">
        <?php foreach ($products as $product): ?>
            <div class='product'>
                <div class='favorite'>
                    <a href='Index.php?page=favorites&add=<?php echo $product['id']; ?>' class='favorite-link'>❤</a>
                </div>
                <img src='images/<?php echo htmlspecialchars($product['image']); ?>' alt='<?php echo htmlspecialchars($product['name']); ?>'>
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <h4><?php echo htmlspecialchars($product['brand']); ?></h4>
                <p>€<?php echo number_format($product['price'], 2); ?></p>
                <a href='Index.php?page=cart&add=<?php echo $product['id']; ?>'>Add to Cart</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
</body>
</html>