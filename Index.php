<?php
session_start();
ob_start();
include 'Connection.php';

if (!isset($conn)) {
    echo "Connection failed";
    exit;
}

require_once 'functions.php';

$genders = getGenders($conn);

$genderId = isset($_GET['gender_id']) ? intval($_GET['gender_id']) : 0;

// Count the total number of items in the cart for the logged-in user
$cartItemCount = 0;
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $countQuery = "SELECT SUM(quantity) as total_items FROM cart_items WHERE user_id = :userId";
    $countStmt = $conn->prepare($countQuery);
    $countStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $countStmt->execute();
    $result = $countStmt->fetch(PDO::FETCH_ASSOC);
    $cartItemCount = $result['total_items'] ? $result['total_items'] : 0; // Ensure count is not null
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$sessionCartItemCount = 0;
foreach ($_SESSION['cart'] as $item) {
    $sessionCartItemCount += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>V&D Webshop</title>
    <link rel="stylesheet" href="CSS/Index.css">
</head>
<body>
<?php if (isset($_SESSION['user_id'])): ?>
    <?php if ($_SESSION['role'] === 'Admin'): ?>
        <header>
            <img class="logo" src="Images/V&D_logo.png" alt="V&D logo">
            <nav>
                <a href="Index.php?page=HomePage">Home</a>
                <div class="dropdown">
                    <a href="#">Categories ▼</a>
                    <div class="dropdown-menu">
                        <?php foreach ($genders as $gender): ?>
                            <div class="sub-dropdown">
                                <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>"><?php echo htmlspecialchars($gender['gender_name']); ?> ▶</a>
                                <div class="sub-menu">
                                    <?php $categories = getCategoriesByGender($conn, $gender['id']);
                                    foreach ($categories as $cat): ?>
                                        <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>&category_id=<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['category_name']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="Index.php?page=EditCategories">Categorieën Beheren</a>
                <a href="Index.php?page=EditProduct">Product Beheren</a>
                <a href="Index.php?page=OrderHistory">Alle bestellingen</a>
                <a href="Index.php?page=Logout">Uitloggen</a>
            </nav>
        </header>
    <?php elseif ($_SESSION['role'] === 'Klant'): ?>
        <header>
            <img class="logo" src="Images/V&D_logo.png" alt="V&D logo">
            <nav>
                <a href="Index.php?page=HomePage">Home</a>
                <a href="Index.php?page=OrderHistory">Bestelgeschiedenis</a>
                <div class="dropdown">
                    <a href="#">Categorieën ▼</a>
                    <div class="dropdown-menu">
                        <?php foreach ($genders as $gender): ?>
                            <div class="sub-dropdown">
                                <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>"><?php echo htmlspecialchars($gender['gender_name']); ?> ▶</a>
                                <div class="sub-menu">
                                    <?php $categories = getCategoriesByGender($conn, $gender['id']);
                                    foreach ($categories as $cat): ?>
                                        <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>&category_id=<?php echo $cat['id']; ?>">
                                            <?php echo htmlspecialchars($cat['category_name']); ?>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <a href="Index.php?page=cart">Winkelwagen (<?php echo $cartItemCount; ?>)</a>
                <a href="Index.php?page=Logout">Uitloggen</a>
            </nav>
        </header>
    <?php endif; ?>
<?php else: ?>
    <header>
        <img class="logo" src="Images/V&D_logo.png" alt="V&D logo">
        <nav>
            <a href="Index.php?page=HomePage">Home</a>
            <div class="dropdown">
                <a href="#">Categories ▼</a>
                <div class="dropdown-menu">
                    <?php foreach ($genders as $gender): ?>
                        <div class="sub-dropdown">
                            <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>"><?php echo htmlspecialchars($gender['gender_name']); ?> ▶</a>
                            <div class="sub-menu">
                                <?php $categories = getCategoriesByGender($conn, $gender['id']);
                                foreach ($categories as $cat): ?>
                                    <a href="Index.php?page=categories&gender_id=<?php echo $gender['id']; ?>&category_id=<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="Index.php?page=cart">Winkelmandje (<?php echo $sessionCartItemCount; ?>)</a>
            <a href="Index.php?page=LoginPagina">Login / Register</a>
        </nav>
    </header>
<?php endif; ?>

<main>
    <?php
    if (isset($_GET['page'])) {
        $page = $_GET['page'] . ".php";
        if (file_exists($page)) {
            include($page);
        } else {
            echo "<h2>Page Not Found</h2>";
        }
    } else {
        include("HomePage.php");
    }
    ?>
</main>

<footer>
    <div class="footer-container">
        <p>&copy; 2025 Nerijus Marciūnas</p>
    </div>
</footer>
</body>
</html>