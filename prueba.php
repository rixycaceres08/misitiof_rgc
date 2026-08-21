<?php
require_once 'fclases.php';
$persona = new DatosPersona('100', 'Fares');
echo $persona->get_nombre();
