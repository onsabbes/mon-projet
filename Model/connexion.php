<?php
try
{
    $bdd = new PDO('mysql:host=localhost;dbname=sociales', 'root', '');
}
catch (PDOException $e)
{
    die('Erreur : ' . $e->getMessage());
}
?>