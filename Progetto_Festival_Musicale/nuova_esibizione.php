<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuova Esibizione - Horizon Sound Festival</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once "templates/header.php"; ?>

<main>
    <h2>Nuova Esibizione</h2>

    <?php require_once "database/database_connection.php"; ?>

    <form method="post">
        <div>
            <label for="id_artista">Artista</label>

            <select id="id_artista" name="id_artista" required>
                <?php
                $query = "SELECT * FROM ARTISTA ORDER BY nome";
                $pStat = $db->query($query);
                $rows = $pStat->fetchAll();

                foreach($rows as $row)
                {
                    echo "<option value='{$row["id_artista"]}'>{$row["nome"]}</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label for="id_palco">Palco</label>

            <select id="id_palco" name="id_palco" required>
                <?php
                $query = "SELECT * FROM PALCO ORDER BY nome";
                $pStat = $db->query($query);
                $rows = $pStat->fetchAll();

                foreach($rows as $row)
                {
                    echo "<option value='{$row["id_palco"]}'>{$row["nome"]}</option>";
                }
                ?>
            </select>
        </div>

        <div>
            <label for="data_evento">Data Evento</label>
            <input type="date" id="data_evento" name="data_evento" required>
        </div>

        <div>
            <label for="ora_inizio">Ora Inizio</label>
            <input type="time" id="ora_inizio" name="ora_inizio" required>
        </div>

        <div>
            <label for="ora_fine">Ora Fine</label>
            <input type="time" id="ora_fine" name="ora_fine" required>
        </div>

        <div>
            <button type="submit" name="btn_salva">Inserisci Esibizione</button>
        </div>
    </form>

    <?php

    if(isset($_POST["btn_salva"]))
    {
        try
        {
            if($_POST["ora_fine"] <= $_POST["ora_inizio"])
            {
                throw new Exception("L'ora di fine deve essere successiva all'ora di inizio");
            }

            $db->beginTransaction();

            $queryControllo = "SELECT *
                               FROM ESIBIZIONE
                               WHERE id_palco = :id_palco
                               AND data_evento = :data_evento
                               AND ora_inizio < :ora_fine
                               AND ora_fine > :ora_inizio";

            $datiControllo =
            [
                ":id_palco" => strip_tags($_POST["id_palco"]),
                ":data_evento" => strip_tags($_POST["data_evento"]),
                ":ora_inizio" => strip_tags($_POST["ora_inizio"]),
                ":ora_fine" => strip_tags($_POST["ora_fine"])
            ];

            $pStat = $db->prepare($queryControllo);
            $pStat->execute($datiControllo);

            if($pStat->rowCount() > 0)
            {
                throw new Exception("Palco già occupato in questa fascia oraria");
            }

            $queryInserimento = "INSERT INTO ESIBIZIONE
                                (id_artista, id_palco, data_evento, ora_inizio, ora_fine)
                                VALUES
                                (:id_artista, :id_palco, :data_evento, :ora_inizio, :ora_fine)";

            $datiInserimento =
            [
                ":id_artista" => strip_tags($_POST["id_artista"]),
                ":id_palco" => strip_tags($_POST["id_palco"]),
                ":data_evento" => strip_tags($_POST["data_evento"]),
                ":ora_inizio" => strip_tags($_POST["ora_inizio"]),
                ":ora_fine" => strip_tags($_POST["ora_fine"])
            ];

            $pStat = $db->prepare($queryInserimento);
            $pStat->execute($datiInserimento);

            $db->commit();

            echo "<p class='messaggio'>Esibizione inserita correttamente</p>";
        }
        catch(Exception $e)
        {
            $db->rollBack();

            echo "<p class='errore'>Errore: {$e->getMessage()}</p>";
        }
    }

    ?>

</main>

<?php require_once "templates/footer.php"; ?>

</body>
</html>