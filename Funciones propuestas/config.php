<?php
$mysqli = new mysqli("localhost", "root", "", "db_EMCAPS");
if ($mysqli->connect_errno) {
    die("Error al conectar a la base de datos: " . $mysqli->connect_error);
}
?>
