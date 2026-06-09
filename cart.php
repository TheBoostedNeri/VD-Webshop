<?php
session_start();
if (!isset($conn)) {
    include 'Connection.php';
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle removing an item from the session cart
if (isset($_GET['remove']) && !isset($_SESSION['user_id'])) {
    $removeId = intval($_GET['remove']);
    // Iterate through the session cart to find and remove the item
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $removeId) {
            unset($_SESSION['cart'][$key]); // Remove the item from the cart
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index the array
            $_SESSION['success_message'] = 'Product successfully removed from your cart.';
            header('Location: Index.php?page=cart');
            exit;
        }
    }
}

if (isset($_GET['add'])) {
    $productId = intval($_GET['add']);
    $quantityToAdd = 1;

    if (!isset($_SESSION['user_id'])) {
        // User is not logged in, use session to handle cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['product_id'] == $productId) {
                $item['quantity'] += $quantityToAdd;
                $found = true;
                break;
            }
        }
        if (!$found) {
            // Fetch product details from the database
            $stmt = $conn->prepare("SELECT name, price, image, brand FROM products WHERE id = :productId");
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            $_SESSION['cart'][] = array(
                'product_id' => $productId,
                'quantity' => $quantityToAdd,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'brand' => $product['brand']
            );
        }
        $_SESSION['success_message'] = 'Artikel succesvol toegevoegd aan winkelwagen!';
        header('Location: Index.php?page=HomePage');
        exit;
    }
}

// Handle increasing quantity for the session cart
if (isset($_GET['increase']) && !isset($_SESSION['user_id'])) {
    $increaseId = intval($_GET['increase']);
    // Iterate through the session cart to find and increase the item quantity
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $increaseId) {
            $item['quantity']++;
            header('Location: Index.php?page=cart'); // Redirect to the cart page to see the updated quantity
            exit;
        }
    }
}

// Handle decreasing quantity for the session cart
if (isset($_GET['decrease']) && !isset($_SESSION['user_id'])) {
    $decreaseId = intval($_GET['decrease']);
    // Iterate through the session cart to find and decrease the item quantity, if more than 1
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $decreaseId && $item['quantity'] > 1) {
            $item['quantity']--;
            header('Location: Index.php?page=cart'); // Redirect to the cart page to see the updated quantity
            exit;
        }
    }
}

// Remove an item from the cart
if (isset($_GET['remove'])) {
    $removeId = intval($_GET['remove']);
    $userId = $_SESSION['user_id'];
    $sql = "DELETE FROM cart_items WHERE user_id = :userId AND product_id = :productId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $removeId, PDO::PARAM_INT);
    $stmt->execute();
    header('Location: Index.php?page=cart');
    exit;
}

// Increase quantity
if (isset($_GET['increase'])) {
    $productId = intval($_GET['increase']);
    $userId = $_SESSION['user_id'];
    $sql = "UPDATE cart_items SET quantity = quantity + 1 WHERE user_id = :userId AND product_id = :productId";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();
    header('Location: Index.php?page=cart');
    exit;
}

// Decrease quantity
if (isset($_GET['decrease'])) {
    $productId = intval($_GET['decrease']);
    $userId = $_SESSION['user_id'];
    $sql = "UPDATE cart_items SET quantity = quantity - 1 WHERE user_id = :userId AND product_id = :productId AND quantity > 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();
    header('Location: Index.php?page=cart');
    exit;
}

if (isset($_GET['add'])) {
    $productId = intval($_GET['add']);
    $userId = $_SESSION['user_id'];

    // Check if the product is already in the cart
    $checkQuery = "SELECT quantity FROM cart_items WHERE user_id = :userId AND product_id = :productId";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $checkStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $checkStmt->execute();
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        // if product is already in the cart, update the quantity
        $newQuantity = $result['quantity'] + 1;
        $updateQuery = "UPDATE cart_items SET quantity = :newQuantity WHERE user_id = :userId AND product_id = :productId";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bindParam(':newQuantity', $newQuantity, PDO::PARAM_INT);
        $updateStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $updateStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $updateStmt->execute();
    } else {
        // if product is not in the cart, add it with quantity = 1
        $insertQuery = "INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:userId, :productId, 1)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $insertStmt->bindParam(':productId', $productId, PDO::PARAM_INT);
        $insertStmt->execute();
    }

    $_SESSION['success_message'] = 'Artikel succesvol toegevoegd aan winkelwagen!';
    header('Location: Index.php?page=HomePage');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - V&D Webshop</title>
    <link rel="stylesheet" href="CSS/Cart.css">
</head>
<body>

<section class="cart-container">
    <div class="cart-header"></div>
    <h1>Winkelmandje</h1>
    <?php
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $grandTotal = 0; // Initialize grand total variable

    if (isset($_GET['add'])) {
        $productId = intval($_GET['add']);
        $quantityToAdd = 1;

        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
            $sql = "SELECT p.id AS product_id, p.name, p.price, ci.quantity, p.image, p.brand
                    FROM products p
                    JOIN cart_items ci ON p.id = ci.product_id
                    WHERE ci.user_id = :userId";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // User is not logged in, use session to handle cart
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['product_id'] == $productId) {
                    $item['quantity'] += $quantityToAdd;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                // Fetch product details from the database
                $stmt = $conn->prepare("SELECT name, price, image, brand FROM products WHERE id = :productId");
                $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
                $stmt->execute();
                $product = $stmt->fetch(PDO::FETCH_ASSOC);

                $_SESSION['cart'][] = array(
                    'product_id' => $productId,
                    'quantity' => $quantityToAdd,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'brand' => $product['brand']
                );
            }
            $_SESSION['success_message'] = 'Artikel succesvol toegevoegd aan winkelwagen!';
            header('Location: Index.php?page=HomePage');
            exit;
        }
    }

    if (!isset($_SESSION['user_id']) && empty($_SESSION['cart'])) {
        echo "<p>Je winkelwagen is leeg.</p>";
        echo '<div class="cart-actions">
                <a href="Index.php?page=HomePage" class="continue-shopping-btn">Verder Winkelen</a>
              </div>';
        exit;
    }

    // Display cart items from session or database
    if (!isset($_SESSION['user_id'])) {
        // Display items from session
        echo '<table class="cart-table">
                <thead>
                <tr>
                    <th>Artikel</th>
                    <th>Naam</th>
                    <th>Prijs</th>
                    <th>Hoeveelheid</th>
                    <th>Actie</th>
                </tr>
                </thead>
                <tbody>';

        foreach ($_SESSION['cart'] as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            $grandTotal += $itemTotal;

            echo '<tr>
                    <td>
                        <div>
                            <img class="item-image" src="images/' . htmlspecialchars($item['image']) . '" alt="' . htmlspecialchars($item['name']) . '">
                        </div>
                    </td>
                    <td>
                        <div class="item-details">
                            <div class="product-name">' . htmlspecialchars($item['name']) . '</div>
                            <div class="product-brand">' . htmlspecialchars($item['brand']) . '</div>
                        </div>
                    </td>
                    <td>&euro;' . number_format($item['price'], 2) . '</td>
                    <td class="quantity">
                        <a href="cart.php?decrease=' . $item['product_id'] . '" class="quantity-btn">◀</a>
                        <span class="quantity-value">' . $item['quantity'] . '</span>
                        <a href="cart.php?increase=' . $item['product_id'] . '" class="quantity-btn">▶</a>
                    </td>
                    <td>
                        <a href="cart.php?remove=' . $item['product_id'] . '" class="remove-item">Verwijderen</a>
                    </td>
                </tr>';
        }

        echo '
                <tr>
                    <td colspan="3" style="text-align:right;"><strong>Totaal:</strong></td>
                    <td colspan="2">&euro;' . number_format($grandTotal, 2) . '</td>
                </tr>
              </tbody>
             </table>';

        echo '<div class="cart-actions">
<a href="Index.php?page=Checkout&total_price=' . $grandTotal . '" class="checkout-btn">Ga naar Afrekenen als gast</a>
            <a href="Index.php?page=HomePage" class="continue-shopping-btn">Verder Winkelen</a>
        </div>';
    } else {
        $userId = $_SESSION['user_id'];
        $sql = "SELECT p.id AS product_id, p.name, p.price, ci.quantity, p.image, p.brand
                FROM products p
                JOIN cart_items ci ON p.id = ci.product_id
                WHERE ci.user_id = :userId";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    if (empty($cartItems)): ?>
    <?php else: ?>
        <table class="cart-table">
            <thead>
            <tr style="color: white">
                <th>Artikel</th>
                <th>Naam</th>
                <th>Prijs</th>
                <th>Hoeveelheid</th>
                <th>Actie</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $grandTotal = 0;
            foreach ($cartItems as $item):
                $total = $item['price'] * $item['quantity'];
                $grandTotal += $total;
                ?>
                <tr>
                    <td>
                        <div>
                            <img class="item-image" src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                    </td>
                    <td>
                        <div class="item-details">
                            <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="product-brand"><?php echo htmlspecialchars($item['brand']); ?></div>
                        </div>
                    </td>
                    <td style="font-size: 20px" >&euro;<?php echo number_format($item['price'], 2); ?></td>
                    <td class="quantity">
                        <a href="cart.php?decrease=<?php echo $item['product_id']; ?>" class="quantity-btn">◀</a>
                        <span class="quantity-value"><?php echo $item['quantity']; ?></span>
                        <a href="cart.php?increase=<?php echo $item['product_id']; ?>" class="quantity-btn">▶</a>
                    </td>
                    <td>
                        <a href="cart.php?remove=<?php echo $item['product_id']; ?>" class="remove-item">Verwijderen</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4" style="text-align:right;"><strong>Totaal:</strong></td>
                <td>&euro;<?php echo number_format($grandTotal, 2); ?></td>
            </tr>
            </tbody>
        </table>
        <div class="cart-actions">
            <a href="Index.php?page=Checkout&total_price=<?php echo $grandTotal; ?>" class="checkout-btn">Ga naar Afrekenen</a>
            <a href="Index.php?page=HomePage" class="continue-shopping-btn">Verder Winkelen</a>
        </div>
    <?php endif; ?>
</section>
</body>
</html>
