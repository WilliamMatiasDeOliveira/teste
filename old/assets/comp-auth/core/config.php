<?php
if (!file_exists(__DIR__ . "/auth-dbase.php")) {
    header("location:error.php");
    die();
}

require_once("auth-dbase.php");

// Disponibiliza a conexão com dois nomes para compatibilidade
$con = $connectionAuth; // Alguns sistemas podem usar $con
?>