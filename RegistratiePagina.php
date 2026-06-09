<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
    <link rel="stylesheet" href="CSS/RegistratiePagina.css">
</head>
<body>

<section class="registratie">
<div class="registration-container">
    <h2>Registreren</h2>
    <?php

    if (!isset($conn)) {
        include 'Connection.php';
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $voornaam = htmlspecialchars(trim($_POST['Voornaam']));
        $tussenvoegsel = htmlspecialchars(trim($_POST['Tussenvoegsel']));
        $achternaam = htmlspecialchars(trim($_POST['Achternaam']));
        $woonplaats = htmlspecialchars(trim($_POST['Woonplaats']));
        $straatnaam = htmlspecialchars(trim($_POST['Straatnaam']));
        $huisnummer = htmlspecialchars(trim($_POST['Huisnummer']));
        $postcode = htmlspecialchars(trim($_POST['Postcode']));
        $email = htmlspecialchars(trim($_POST['email']));
        $password = password_hash(htmlspecialchars(trim($_POST['password'])), PASSWORD_DEFAULT);
        $role = 'Klant';

        // Check for existing email
        $stmtEmailCheck = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
        $stmtEmailCheck->bindParam(':email', $email, PDO::PARAM_STR);
        $stmtEmailCheck->execute();
        $emailExists = $stmtEmailCheck->fetchColumn();

        if ($emailExists > 0) {
            echo "<p>Er is al een gebruiker geregistreerd met dit e-mailadres.</p>";
            exit; // Stop further processing
        }

        $sql = "INSERT INTO users (voornaam, tussenvoegsel, achternaam, woonplaats, straatnaam, huisnummer, postcode, email, wachtwoord, role) 
            VALUES (:voornaam, :tussenvoegsel, :achternaam, :woonplaats, :straatnaam, :huisnummer, :postcode, :email, :wachtwoord, :role)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':voornaam', $voornaam);
        $stmt->bindParam(':tussenvoegsel', $tussenvoegsel);
        $stmt->bindParam(':achternaam', $achternaam);
        $stmt->bindParam(':woonplaats', $woonplaats);
        $stmt->bindParam(':straatnaam', $straatnaam);
        $stmt->bindParam(':huisnummer', $huisnummer);
        $stmt->bindParam(':postcode', $postcode);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':wachtwoord', $password);
        $stmt->bindParam(':role', $role);

        try {
            if ($stmt->execute()) {
                echo "<p>Registratie succesvol! U kunt nu inloggen.</p>";
            } else {
                echo "<p>Er is een fout opgetreden: " . $stmt->errorInfo()[2] . "</p>";
            }
        } catch (PDOException $e) {
            echo "<p>Database fout: " . $e->getMessage() . "</p>";
        }
    }
    ?>
    <form action="" method="post">

        <div class="flex-row">
            <div>
                <label for="Voornaam">Voornaam: *</label>
                <input type="text" id="Voornaam" name="Voornaam" placeholder="Typ voornaam" required>
            </div>
            <div>
                <label for="Tussenvoegsel">Tussenvoegsel:</label>
                <input type="text" id="Tussenvoegsel" name="Tussenvoegsel" placeholder="Typ tussenvoegsel">
            </div>
            <div>
                <label for="Achternaam">Achternaam: *</label>
                <input type="text" id="Achternaam" name="Achternaam" placeholder="Typ achternaam" required>
            </div>
        </div>

        <div class="flex-row">
            <div>
                <label for="Woonplaats">Woonplaats: *</label>
                <input type="text" id="Woonplaats" name="Woonplaats" placeholder="Typ woonplaats" required>
            </div>
            <div>
                <label for="Postcode">Postcode: *</label>
                <input type="text" id="Postcode" name="Postcode" placeholder="ab1234" required>
            </div>
        </div>

        <div class="flex-row">
            <div>
                <label for="Straatnaam">Straatnaam: *</label>
                <input type="text" id="Straatnaam" name="Straatnaam" placeholder="Typ straatnaam" required>
            </div>
            <div>
                <label for="Huisnummer">Huisnummer: *</label>
                <input type="text" id="Huisnummer" name="Huisnummer" placeholder="123" required>
            </div>
        </div>

        <div class="flex-row">
            <div>
                <label for="email">Email: *</label>
                <input type="email" id="email" name="email" placeholder="Typ email" required>
            </div>
            <div class="small">
                <label for="password">Wachtwoord: *</label>
                <input type="password" id="password" name="password" placeholder="Typ wachtwoord" required>
            </div>
        </div>

        <button type="submit">Registreren</button>

    </form>

    <div class="login-section">
        <h3>Al Klant?</h3>
        <div class="line"></div>
        <a href="Index.php?page=LoginPagina">Login</a>
    </div>

</div>
</section>
</body>
</html>