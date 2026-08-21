<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'manipularcli.php';

$vcodigo = "";
$vnombre = "";
$vdireccion = "";
$vtelresi = "";
$vtelcel = "";
$vemail = "";

function filtrofares($dat_fares)
{
    $datos = trim($dat_fares);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos);
    return $datos;
}

if (isset($_POST["cguardar"]) && $_SERVER["REQUEST_METHOD"] == "POST") {

    if (!empty($_POST["ccodigo"])) {
        $vcodigo = filtrofares($_POST["ccodigo"]);
    }

    if (!empty($_POST["cnomcliente"])) {
        $vnombre = filtrofares($_POST["cnomcliente"]);
    }

    if (!empty($_POST["cdireccion"])) {
        $vdireccion = filtrofares($_POST["cdireccion"]);
    }

    if (!empty($_POST["ctelcasa"])) {
        $vtelresi = filtrofares($_POST["ctelcasa"]);
    }

    if (!empty($_POST["ccelular"])) {
        $vtelcel = filtrofares($_POST["ccelular"]);
    }

    if (!empty($_POST["cemail"])) {
        $vemail = filtrofares($_POST["cemail"]);
    }

    $guardarcliente = new modificarcliente(
        $vcodigo,
        $vnombre,
        $vdireccion,
        $vtelresi,
        $vtelcel,
        $vemail
    );

    $guardarcliente->guardar();

    header("Location: frmcliente.php");
    exit();
}
