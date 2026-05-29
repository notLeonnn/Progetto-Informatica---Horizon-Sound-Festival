<?php
    $db;
    $user="userdb";
    $password="userdb";
    $dbname="festival_musicale";
    $host="localhost";
    $esito=["stato"=>"ok","risulato"=>""];  
    try
    {
        $db=new PDO("mysql:host=$host;dbname=$dbname",$user,$password);
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    }
    catch(PDOException $e)
    {
        $esito["stato"]="errore";
        $esito["risultato"]="<p>Errore nella connessione del DB</p>";
    }

?>