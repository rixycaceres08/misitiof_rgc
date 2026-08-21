<?php
require_once 'datosProductos.php';

$pagina = isset($_POST['pagina']) ? (int) $_POST['pagina'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['codigo']) && !empty($_POST['cantidad'])) {

    $codigo   = $_POST['codigo'];
    $cantidad = (int) $_POST['cantidad'];

    // Se busca el stock actual del producto antes de sumarle la cantidad ingresada
    $resultado = datosProductos::consultarProductoCod($codigo);
    $producto  = $resultado[0] ?? null;

    if ($producto && $cantidad > 0) {
        // actualizarStock() suma $cantidad al stock actual y hace el UPDATE en la tabla inventario
        datosProductos::actualizarStock($codigo, (int) $producto->stock, $cantidad);
    }
}

header('Location: listadoproductos.php?pagina=' . $pagina);
exit;
