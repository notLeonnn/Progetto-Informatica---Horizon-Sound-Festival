<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Horizon Sound Festival</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="home-page">

<?php require_once "templates/header.php"; ?>

<main class="home-main">

    <section class="home-contenuto">
        <h2>Benvenuto a Horizon Sound Festival</h2>

        <p>
            Gestisci artisti, palchi ed esibizioni del festival musicale.
        </p>

        <div class="home-pulsanti">
            <a href="artisti.php" class="btn-home">Gestione Artisti 🎤</a>
            <a href="nuova_esibizione.php" class="btn-home">Nuova Esibizione 🕺</a>
            <a href="modifica_esibizione.php" class="btn-home">Modifica Esibizione ✏️</a>
        </div>
    </section>

</main>

<?php require_once "templates/footer.php"; ?>

</body>
</html>