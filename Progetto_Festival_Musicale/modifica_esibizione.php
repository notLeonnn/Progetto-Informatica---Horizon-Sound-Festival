<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifica Esibizione - Horizon Sound Festival</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once "templates/header.php"; ?>

<main>
    <h2>Modifica Esibizione</h2>

    <?php
    require_once "database/database_connection.php";

    if(isset($_POST["btn_modifica"]))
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
                               AND ora_fine > :ora_inizio
                               AND id_esibizione != :id_esibizione";

            $datiControllo =
            [
                ":id_palco" => strip_tags($_POST["id_palco"]),
                ":data_evento" => strip_tags($_POST["data_evento"]),
                ":ora_inizio" => strip_tags($_POST["ora_inizio"]),
                ":ora_fine" => strip_tags($_POST["ora_fine"]),
                ":id_esibizione" => strip_tags($_POST["id_esibizione"])
            ];

            $pStat = $db->prepare($queryControllo);
            $pStat->execute($datiControllo);

            if($pStat->rowCount() > 0)
            {
                throw new Exception("Palco già occupato in questa fascia oraria");
            }

            $queryModifica = "UPDATE ESIBIZIONE
                              SET id_palco = :id_palco,
                                  data_evento = :data_evento,
                                  ora_inizio = :ora_inizio,
                                  ora_fine = :ora_fine
                              WHERE id_esibizione = :id_esibizione";

            $datiModifica =
            [
                ":id_palco" => strip_tags($_POST["id_palco"]),
                ":data_evento" => strip_tags($_POST["data_evento"]),
                ":ora_inizio" => strip_tags($_POST["ora_inizio"]),
                ":ora_fine" => strip_tags($_POST["ora_fine"]),
                ":id_esibizione" => strip_tags($_POST["id_esibizione"])
            ];

            $pStat = $db->prepare($queryModifica);
            $pStat->execute($datiModifica);

            $db->commit();

            echo "<p class='messaggio'>Esibizione modificata correttamente</p>";
        }
        catch(Exception $e)
        {
            $db->rollBack();
            echo "<p class='errore'>Errore: {$e->getMessage()}</p>";
        }
    }
    ?>

    <h3>Elenco Esibizioni</h3>

    <table>
        <tr>
            <th>Artista</th>
            <th>Palco</th>
            <th>Data</th>
            <th>Ora Inizio</th>
            <th>Ora Fine</th>
            <th>Azione</th>
        </tr>

        <?php
        $queryPalchi = "SELECT * FROM PALCO ORDER BY nome";
        $pStat = $db->query($queryPalchi);
        $palchi = $pStat->fetchAll();

        $query = "SELECT 
                    e.id_esibizione,
                    e.id_palco,
                    a.nome AS artista,
                    p.nome AS palco,
                    e.data_evento,
                    e.ora_inizio,
                    e.ora_fine
                  FROM ESIBIZIONE e
                  JOIN ARTISTA a ON e.id_artista = a.id_artista
                  JOIN PALCO p ON e.id_palco = p.id_palco
                  ORDER BY e.data_evento, e.ora_inizio";

        $pStat = $db->query($query);
        $rows = $pStat->fetchAll();

        foreach($rows as $row)
        {
            echo "
            <tr>
                <form method='post'>
                    <input type='hidden' name='id_esibizione' value='{$row["id_esibizione"]}'>

                    <td>{$row["artista"]}</td>

                    <td>
                        <select name='id_palco' required>";

                        foreach($palchi as $palco)
                        {
                            $selected = "";

                            if($palco["id_palco"] == $row["id_palco"])
                            {
                                $selected = "selected";
                            }

                            echo "<option value='{$palco["id_palco"]}' {$selected}>
                                    {$palco["nome"]}
                                  </option>";
                        }

            echo "
                        </select>
                    </td>

                    <td>
                        <input type='date' name='data_evento' value='{$row["data_evento"]}' required>
                    </td>

                    <td>
                        <input type='time' name='ora_inizio' value='{$row["ora_inizio"]}' required>
                    </td>

                    <td>
                        <input type='time' name='ora_fine' value='{$row["ora_fine"]}' required>
                    </td>

                    <td>
                        <button type='submit' name='btn_modifica'>Salva</button>
                    </td>
                </form>
            </tr>";
        }
        ?>
    </table>

</main>

<?php require_once "templates/footer.php"; ?>

</body>
</html>