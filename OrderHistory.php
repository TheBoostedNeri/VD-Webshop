<?php
include 'Connection.php';

$email = $_SESSION['email'];

if ($_SESSION['role'] === 'Admin') {
    $sql = "
        SELECT o.order_id, 
               GROUP_CONCAT(CONCAT(p.name, IF(oi.quantity > 1, CONCAT(' <span class=\"quantity\">(', oi.quantity, ')</span>'), '')) SEPARATOR ', ') AS product_names, 
               o.total_price, 
               o.order_date
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN products p ON p.id = oi.product_id
        GROUP BY o.order_id
        ORDER BY o.order_date DESC
    ";
    $stmt = $conn->prepare($sql);
} else {
    $sql = "
        SELECT o.order_id, 
               GROUP_CONCAT(CONCAT(p.name, IF(oi.quantity > 1, CONCAT(' <span class=\"quantity\">(', oi.quantity, ')</span>'), '')) SEPARATOR ', ') AS product_names, 
               o.total_price, 
               o.order_date
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN products p ON p.id = oi.product_id
        WHERE o.email = :email
        GROUP BY o.order_id
        ORDER BY o.order_date DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
}

$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bestelgeschiedenis</title>
    <link rel="stylesheet" href="CSS/OrderHistory.css">
</head>
<body>

<section class="order-history">
    <h1>Bestelgeschiedenis</h1>

    <?php if (empty($orders)): ?>
        <p>Geen bestellingen geplaatst.</p>
    <?php else: ?>
        <table class="order-table">
            <thead>
            <tr>
                <th>Bestelnummer</th>
                <th>Producten</th>
                <th>Totaalprijs</th>
                <th>Datum</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td style="color: #0077ff; text-decoration: underline;"><?php echo htmlspecialchars($order['order_id']); ?></td>
                    <td><?php echo $order['product_names']; ?></td>
                    <td>€<?php echo number_format($order['total_price'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="back-to-home">
        <a href="Index.php?page=HomePage" class="home-button">Terug naar Home</a>
    </div>
</section>

</body>
</html>