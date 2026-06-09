<?php
if (!isset($conn)) {
    include 'Connection.php';
}

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
require_once 'functions.php';

$categories = getCategoriesByGender($conn);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>
    <link rel="stylesheet" href="CSS/EditCategories.css">
</head>
<body>

<section class="vertical-container">
    <div class="first-container"></div>
    <h1>CATEGORIES</h1>

    <?php if (isset($_SESSION['error_msg'])): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($_SESSION['error_msg']); ?>
            <?php unset($_SESSION['error_msg']); ?>
        </div>
    <?php endif; ?>

    <div class="block-container">
        <table class="category-table">
            <thead>
                <tr>
                    <th colspan="5">Category Name</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $cat): ?>
                    <?php
                    $prodCountStmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = :category_id");
                    $prodCountStmt->bindParam(':category_id', $cat['id'], PDO::PARAM_INT);
                    $prodCountStmt->execute();
                    $prodCount = $prodCountStmt->fetch(PDO::FETCH_ASSOC)['count'];
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cat['category_name']); ?></td>
                        <td><a href="#productModalEdit<?php echo $cat['id']; ?>" class="edit-link">Edit</a></td>
                        <td><a href="#deleteModal<?php echo $cat['id']; ?>" class="delete-link">Delete</a></td>
                    </tr>

                    <!-- Delete Modal -->
                    <div id="deleteModal<?php echo $cat['id']; ?>" class="modal">
                        <div class="modal-content">
                            <a href="#" class="close-btn">&times;</a>
                            <h2><?php echo htmlspecialchars($cat['category_name']); ?> - Delete</h2>
                            <p>Bent u zeker dat u <?php echo htmlspecialchars($cat['category_name']); ?> wilt verwijderen?</p>
                            <?php if ($prodCount > 0): ?>
                                <p style="font-style: italic" >Er zijn <span style="font-weight: bold; color: red"><?php echo $prodCount; ?></span> producten in deze categorie.</p>
                            <?php endif; ?>
                            <div class="buttons">
                                <a href="DeleteCategoriesLogic.php?id=<?php echo $cat['id']; ?>" class="confirm-btn">Ja</a>
                                <a href="#" class="cancel-btn">Nee</a>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div id="productModalEdit<?php echo $cat['id']; ?>" class="modal">
                        <div class="modal-content">
                            <a href="#" class="close-btn">&times;</a>
                            <h2><?php echo htmlspecialchars($cat['category_name']); ?> - Edit</h2>
                            <form action="EditCategoriesLogic.php" method="POST">
                                <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
                                <label for="name_<?php echo $cat['id']; ?>">Nieuwe Naam</label>
                                <input type="text" id="name_<?php echo $cat['id']; ?>" name="name" value="<?php echo htmlspecialchars($cat['category_name']); ?>" required>
                                <button type="submit" class="submit-btn">Opslaan</button>
                            </form>
                        </div>
                    </div>

                <?php endforeach; ?>
                <tr class="toevoegen-row">
                    <td colspan="3">
                        <a href="#newproductModal">Toevoegen...</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Add Category Modal -->
    <div id="newproductModal" class="modal">
        <div class="modal-content">
            <a href="#" class="close-btn">&times;</a>
            <h2>Nieuwe Categorie</h2>
            <form action="AddCategoriesLogic.php" method="POST">
                <label for="name_new">Naam</label>
                <input type="text" id="name_new" name="name" required>
                <button type="submit" class="submit-btn">Opslaan</button>
            </form>
        </div>
    </div>
</section>

<?php
$conn = null;
?>

</body>
</html>