<?php
// Controleren of formuliergegevens bestaan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voornaam = htmlspecialchars($_POST['voornaam']);
    $achternaam = htmlspecialchars($_POST['achternaam']);
    $email = htmlspecialchars($_POST['email']);
} else {
    // Als iemand direct op deze pagina komt zonder formulier, terugsturen
    header('Location: contact.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bevestiging</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4>Bevestiging van je gegevens</h4>
        </div>
        <div class="card-body">
            <p><strong>Voornaam:</strong> <?= $voornaam ?></p>
            <p><strong>Achternaam:</strong> <?= $achternaam ?></p>
            <p><strong>E-mail:</strong> <?= $email ?></p>

            <a href="bootcontact.php" class="btn btn-secondary mt-3">Terug naar formulier</a>
        </div>
    </div>
</div>

</body>
</html>