<?php
require_once 'datosProductos.php';

$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

if (isset($_GET['codigo'])) {
    $producto = new datosProductos($_GET['codigo']);
    $producto->eliminarproducto();
}

header('Location: listadoproductos.php?pagina=' . $pagina);
exit;
