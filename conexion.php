<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$bd = "inventario_fares";

$conn = new mysqli($servidor, $usuario, $password, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
