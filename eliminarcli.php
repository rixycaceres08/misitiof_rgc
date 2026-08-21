<?php
require_once 'manipularcli.php';

$id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

$Clientes = new modificarcliente($id, null, null, null, null, null);
$Clientes->eliminarcliente();

header('Location: frmcliente.php?pagina=' . $pagina);
die();
?>
