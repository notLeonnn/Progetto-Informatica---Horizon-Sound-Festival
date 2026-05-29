<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programma - Horizon Sound Festival</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php require_once "templates/header.php"; ?>

<main>

    <h2>Programma Esibizioni</h2>

    <p>In questa pagina è possibile visualizzare la programmazione completa delle esibizioni del festival.</p>

    <table>
        <tr>
            <th>Artista</th>
            <th>Genere</th>
            <th>Palco</th>
            <th>Data</th>
            <th>Ora Inizio</th>
            <th>Ora Fine</th>
        </tr>

        <?php
        require_once "database/database_connection.php";

        $query = "SELECT 
                    a.nome AS artista,
                    a.genere,
                    p.nome AS palco,
                    e.data_evento,
                    e.ora_inizio,
                    e.ora_fine
                  FROM ESIBIZIONE e
                  JOIN ARTISTA a ON e.id_artista = a.id_artista
                  JOIN PALCO p ON e.id_palco = p.id_palco
                  ORDER BY e.data_evento, e.ora_inizio, p.nome";

        $pStat = $db->query($query);
        $rows = $pStat->fetchAll();

        foreach($rows as $row)
        {
            $ora_inizio = date("H:i", strtotime($row["ora_inizio"]));
            $ora_fine = date("H:i", strtotime($row["ora_fine"]));

            echo "
            <tr>
                <td>{$row["artista"]}</td>
                <td>{$row["genere"]}</td>
                <td>{$row["palco"]}</td>
                <td>{$row["data_evento"]}</td>
                <td>{$ora_inizio}</td>
                <td>{$ora_fine}</td>
            </tr>";
        }
        ?>

    </table>

</main>

<?php require_once "templates/footer.php"; ?>

</body>
</html>