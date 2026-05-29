<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artisti - Horizon Sound Festival</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once "templates/header.php"; ?>

<main>
    <h2>Gestione Artisti</h2>

    <?php
        require_once "database/database_connection.php";
    ?>

    <form method="post">
        <div>
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" required>
        </div>

        <div>
            <label for="genere">Genere</label>
            <input type="text" id="genere" name="genere" required>
        </div>

        <div>
            <label for="nazione">Nazione</label>
            <input type="text" id="nazione" name="nazione" required>
        </div>

        <div>
            <button type="submit" name="btn_inserisci">Inserisci Artista</button>
        </div>
    </form>

    <?php
        if(isset($_POST["btn_inserisci"]))
        {
            try
            {
                $query = "INSERT INTO ARTISTA(nome, genere, nazione)
                          VALUES(:nome, :genere, :nazione)";

                $dati =
                [
                    ":nome" => strip_tags($_POST["nome"]),
                    ":genere" => strip_tags($_POST["genere"]),
                    ":nazione" => strip_tags($_POST["nazione"])
                ];

                $pStat = $db->prepare($query);
                $pStat->execute($dati);

                echo "<p class='messaggio'>Artista inserito correttamente</p>";
            }
            catch(PDOException $e)
            {
                echo "<p class='errore'>Errore: {$e->getMessage()}</p>";
            }
        }
    ?>

    <h3>Elenco Artisti</h3>

    <table>
        <tr>
            <th>Nome</th>
            <th>Genere</th>
            <th>Nazione</th>
        </tr>

        <?php
        $query = "SELECT * FROM ARTISTA ORDER BY nome";
        $pStat = $db->query($query);
        $rows = $pStat->fetchAll();

        foreach($rows as $row)
        {
            echo "
            <tr>
                <td>{$row["nome"]}</td>
                <td>{$row["genere"]}</td>
                <td>{$row["nazione"]}</td>
            </tr>";
        }
        ?>
    </table>

</main>

<?php require_once "templates/footer.php"; ?>

</body>
</html>