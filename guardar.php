<?php
include("conexion.php");

$codigo       = $_POST['codigo'] ?? '';
$nom_producto = $_POST['nproducto'] ?? '';
$costo        = $_POST['costop'] ?? 0;
$porc_venta   = $_POST['porcentajev'] ?? 0;
$precio_venta = $_POST['pventa'] ?? 0;
$stock        = $_POST['stock'] ?? 0;
$fecha        = $_POST['fecha_creacion'] ?? date('Y-m-d');

$imagen = "";

if (isset($_FILES['simagen']) && $_FILES['simagen']['error'] == 0) {

    $carpeta = "imagenes/";

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $imagen = time() . "_" . $_FILES['simagen']['name'];

    move_uploaded_file(
        $_FILES['simagen']['tmp_name'],
        $carpeta . $imagen
    );
}

$sql = "INSERT INTO inventario
(codigo, nom_producto, costo, porc_venta, precio_venta, imagen, stock, fecha)
VALUES
(?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param(
    "isdddsis",
    $codigo,
    $nom_producto,
    $costo,
    $porc_venta,
    $precio_venta,
    $imagen,
    $stock,
    $fecha
);

if ($stmt->execute()) {
    echo "Producto guardado correctamente";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
