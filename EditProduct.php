<?php
session_start();
if (!isset($conn)) {
    include 'Connection.php';
}

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$query = "SELECT p.*, c.category_name, g.gender_name,
             CASE WHEN p.is_active = 1 THEN 'Active' ELSE 'Inactief' END AS status
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN genders g ON p.gender_id = g.id";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$catQuery = "SELECT * FROM categories";
$stmt = $conn->prepare($catQuery);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
    <link rel="stylesheet" href="CSS/EditProduct.css">
</head>
<body>

<section class='products'>
    <div class="product-container"></div>
    <div style="text-align: center;">
        <h1>
            Alle Producten
        </h1>
    </div>
<table class="category-table">
    <thead>
    <tr>
        <th>ID</th>
        <th>Afbeelding</th>
        <th>Naam</th>
        <th>Brand</th>
        <th>Categorie</th>
        <th>Gender</th>
        <th>Prijs</th>
        <th>Status</th>
        <th>Actie</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($result as $row): ?>
        <tr>
            <td style="text-align: center;"><?php echo htmlspecialchars($row['id']); ?></td>
            <td class="image"><?php echo "<img src='images/" . $row['image'] . "' alt='" . $row['name'] . " ;'>"; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td style="text-align: center"><?php echo htmlspecialchars($row['brand']); ?></td>
            <td style="text-align: center"><?php echo htmlspecialchars($row['category_name'] ?? 'None'); ?></td>
            <td style="text-align: center"><?php echo htmlspecialchars($row['gender_name'] ?? 'None'); ?></td>
            <td style="text-align: center"><?php echo htmlspecialchars($row['price']); ?></td>
            <td style="text-align: center;">
                <?php echo htmlspecialchars($row['status']); ?>
            </td>
            <td style="text-align: center">
                <a href="#productModalEdit<?php echo $row['id']; ?>" class="edit-link">Aanpassen</a>
                <a href="#deleteModal<?php echo $row['id']; ?>" class="delete-link">Verwijderen</a>
            </td>
        </tr>

        <div id="deleteModal<?php echo $row['id']; ?>" class="modal">
            <div class="modal-content">
                <a href="#" class="close-btn">&times;</a>
                <h2><?php echo htmlspecialchars($row['name']); ?> - Delete</h2>
                <p>Bent u zeker dat u <?php echo htmlspecialchars($row['name']); ?> wilt verwijderen?</p>
                <div class="buttons">
                    <a href="DeleteProductLogic.php?id=<?php echo $row['id']; ?>" class="confirm-btn">Ja</a>
                    <a href="#" class="cancel-btn">Nee</a>
                </div>
            </div>
        </div>

        <div id="productModalEdit<?php echo $row['id']; ?>" class="modal">
            <div class="modal-content">
                <a href="#" class="close-btn">&times;</a>
                <h2><?php echo htmlspecialchars($row['name']); ?> - Edit</h2>
                <form action="EditProductLogic.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <label for="name">Naam</label>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    <label for="brand">Brand</label>
                    <input type="text" name="brand" id="brand" value="<?php echo htmlspecialchars($row['brand']); ?>" required>
                    <label for="price">Prijs</label>
                    <input type="number" step="0.01" name="price" id="price" value="<?php echo htmlspecialchars($row['price']); ?>" required pattern="^\d*(\.\d{0,2})?$" title="Voer een geldig bedrag in, tot twee decimalen. Bijvoorbeeld: 150, 150.50, of 150.99">
                    <label for="category_id">Category</label>
                    <select class="category-select" name="category_id" id="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php if ($row['category_id'] == $cat['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($cat['category_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="gender">Select Gender</label>
                    <select class="category-select" name="gender_id" id="gender" required>
                        <option value="">Select Gender</option>
                        <?php foreach(getGenders($conn) as $gender): ?>
                            <option value="<?php echo $gender['id']; ?>" <?php if ($row['gender_id'] == $gender['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($gender['gender_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <label for="image">Nieuw afbeelding (optioneel)</label>
                    <input class="image-upload" type="file" name="image" id="image">
                    <button type="submit" class="submit-btn">Opslaan</button>
                </form>
            </div>
        </div>

    <?php endforeach; ?>

    <tr class="toevoegen-row">
        <td colspan="9">
            <a href="#newproductModalmen">Toevoegen...</a>
        </td>
    </tr>

    <div id="newproductModalmen" class="modal">
        <div class="modal-content">
            <a href="#" class="close-btn">&times;</a>
            <h2>Nieuw Product</h2>
            <form action="AddProductLogic.php" method="POST" enctype="multipart/form-data">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" required>
                <label for="brand">Brand</label>
                <input type="text" id="brand" name="brand" required>
                <label for="price">Price</label>
                <input type="number" id="price" name="price" step="0.01" required>
                <label for="category_id">Category</label>
                <select class="category-select" name="category_id" id="category_id" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="gender">Select Gender</label>
                <select class="category-select" name="gender_id" id="gender" required>
                    <option value="">Select Gender</option>
                    <?php foreach(getGenders($conn) as $gender): ?>
                        <option value="<?php echo $gender['id']; ?>"><?php echo htmlspecialchars($gender['gender_name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="image">Image</label>
                <input class="image-upload" type="file" id="image" name="image">
                <button type="submit" class="submit-btn">Toevoegen</button>
            </form>
        </div>
    </div>
    </tbody>
</table>
</section>
</body>
</html>