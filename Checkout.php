<?php
session_start();
if (!isset($conn)) {
    include 'Connection.php';
}

if (!isset($_GET['total_price'])) {
    die("Totaalprijs ontbreekt.");
}
$total_price = floatval($_GET['total_price']);

$email = $naam = $tussenvoegsel = $achternaam = $woonplaats = $postcode = $straatnaam = $huisnummer = '';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT email, voornaam, tussenvoegsel, achternaam, woonplaats, postcode, straatnaam, huisnummer FROM users WHERE id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Assign fetched data to variables.
    $email = $user['email'];
    $naam = $user['voornaam'];
    $tussenvoegsel = $user['tussenvoegsel'];
    $achternaam = $user['achternaam'];
    $woonplaats = $user['woonplaats'];
    $postcode = $user['postcode'];
    $straatnaam = $user['straatnaam'];
    $huisnummer = $user['huisnummer'];
}

// Check if iDEAL is selected
$payment_method = $_POST['ideal'] ?? '';
$is_ideal_selected = ($payment_method !== '');

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="CSS/Checkout.css">
    <script>
    <?php include "idealSelector.js" ?>
    </script>
</head>
<body>

<section class="checkout">
    <div class="checkout-container">
        <div class="combined-container">
            <form action="processCheckout.php?total_price=<?php echo $total_price; ?>" method="POST">
                <div class="shipping-container">
                    <h2>Shipping</h2>
                    <div class="flex-row">
                        <label for="email">E-mailadres</label>
                        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="john@gmail.com" required>
                    </div>

                    <div class="flex-row">
                        <div class="name-container">
                            <label for="naam">Naam</label>
                            <input type="text" id="naam" name="naam" value="<?php echo htmlspecialchars($naam); ?>" placeholder="John" required>
                        </div>
                        <div class="tussenvoegsel-container">
                            <label for="tussenvoegsel">Tussenvoegsel</label>
                            <input type="text" id="tussenvoegsel" name="tussenvoegsel" value="<?php echo htmlspecialchars($tussenvoegsel); ?>" placeholder="van">
                        </div>
                    </div>

                    <div class="flex-row">
                        <label for="achternaam">Achternaam</label>
                        <input type="text" id="achternaam" name="achternaam" value="<?php echo htmlspecialchars($achternaam); ?>" placeholder="Janssen" required>
                    </div>

                    <div class="flex-row">
                        <div class="woonplaats-container">
                            <label for="woonplaats">Woonplaats</label>
                            <input type="text" id="woonplaats" name="woonplaats" value="<?php echo htmlspecialchars($woonplaats); ?>" placeholder="Arnhem" required>
                        </div>
                        <div class="postcode-container">
                            <label for="postcode">Postcode</label>
                            <input type="text" id="postcode" name="postcode" value="<?php echo htmlspecialchars($postcode); ?>" placeholder="1234AB" required>
                        </div>
                    </div>

                    <div class="flex-row">
                        <div class="straatnaam-container">
                            <label for="straatnaam">Straatnaam</label>
                            <input type="text" id="straatnaam" name="straatnaam" value="<?php echo htmlspecialchars($straatnaam); ?>" placeholder="Hanzestraat">
                        </div>
                        <div class="huisnummer-container">
                            <label for="huisnummer">Huisnummer</label>
                            <input type="text" id="huisnummer" name="huisnummer" value="<?php echo htmlspecialchars($huisnummer); ?>" placeholder="123" required>
                        </div>
                    </div>
                </div>

                <div class="payment-container">
                    <h2>Betaling</h2>
                    <?php if (!$is_ideal_selected): ?>
                        <!-- Show card details only if iDEAL is not selected -->
                        <div class="flex-row">
                            <label for="cardname">Naam op kaart</label>
                            <input type="text" id="cardname" name="cardname"
                                   placeholder="John Janssen" <?php echo $is_ideal_selected ? 'disabled' : 'required'; ?>>
                        </div>

                        <div class="flex-row">
                            <label for="cardnum">Creditcard Nummer</label>
                            <input type="text" id="cardnum" name="cardnum"
                                   placeholder="1234 5678 9123 4567" <?php echo $is_ideal_selected ? 'disabled' : 'required'; ?>>
                        </div>

                        <div class="flex-row">
                            <div class="vervaldatum-container">
                                <label for="expiry">Vervaldatum</label>
                                <input type="text" id="expiry" name="expiry"
                                       placeholder="MM/YY" <?php echo $is_ideal_selected ? 'disabled' : 'required'; ?>>
                            </div>
                            <div class="cvc-container">
                                <label for="cvc">CVC</label>
                                <input type="text" id="cvc" name="cvc"
                                       placeholder="123" <?php echo $is_ideal_selected ? 'disabled' : 'required'; ?>>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="flex-row">
                        <div class="of-ideal"><span>OF</span></div>
                        <label for="ideal"></label>
                        <select id="ideal" name="ideal">
                            <option value="">Kies iDEAL</option>
                            <option value="ING">ING</option>
                            <option value="Rabobank">Rabobank</option>
                            <option value="ABN">ABN AMRO</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="submit-btn">Bestelling plaatsen</button>
            </form>
        </div>
    </div>
</section>
</body>
</html>
