<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Order Success</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,400i,700,900&display=swap" rel="stylesheet">
</head>
<style>
    .confirm {
        text-align: center;
        padding: 225px 15px;
    }

    body {
        text-align: center;
        background: rgba(255, 255, 255, 0.9);
        font-family: Arial, sans-serif;
    }
    h1 {
        color: #000000;
        font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
        font-weight: 900;
        font-size: 40px;
        margin-bottom: 10px;
    }
    p {
        color: rgb(0, 0, 0);
        font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
        font-size:20px;
        margin: 0;
    }
    i {
        color: #000000;
        font-size: 100px;
        line-height: 200px;
        margin-left:-15px;
    }
    .card {
        background: white;
        padding: 60px;
        display: inline-block;
        margin: 0 auto;
    }
    .home-button {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 20px;
        background: #000;
        color: #fff;
        border: 2px solid black;
        text-decoration: none;
        transition: background 0.3s ease, color 0.3s ease;
    }
    .home-button:hover {
        background: #ffffff; /* Darker shade for hover */
        color: #000000;
        border: 2px solid black;
    }
</style>
<body>

<section class="confirm">
<div class="card">
    <div style="border-radius:200px; height:200px; width:200px; background: #f1f1f1; margin:0 auto;">
        <i class="checkmark">✓</i>
    </div>
    <h1>Success</h1>
    <p>Bedankt voor uw bestelling!<br/> Uw bestelling is succesvol verwerkt.</p>
    <a href="Index.php" class="home-button">Terug naar Home</a>
</div>
</section>
</body>
</html>