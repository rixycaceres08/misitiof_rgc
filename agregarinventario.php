<?php require 'menu.php'; ?>
<?php require_once 'datosProductos.php'; ?>

<?php
$codigo = isset($_GET['codigo']) ? $_GET['codigo'] : '';
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;

$resultado = datosProductos::consultarProductoCod($codigo);
$producto  = $resultado[0] ?? null;
?>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

<style>
  .fcolor-d5 { background-color: #383838 !important; color: white !important; }
  .fcolor-d2 { background-color: #4a4a4a !important; color: white !important; }
  .fcolor-15 { background-color: #f1f1f1 !important; }
  .f-color-texto { color: #333333 !important; }
</style>

<main class="w3-row-padding w3-container w3-section">
  <div class="w3-col s6 w3-mobile w3-card-4">

    <div class="w3-container fcolor-d2">
      <h2>Agregar inventario</h2>
    </div>

    <?php if ($producto): ?>
      <form action="procesarinventario.php" method="post" class="w3-padding">
        <input type="hidden" name="codigo" value="<?= htmlspecialchars($producto->codigo) ?>">
        <input type="hidden" name="pagina" value="<?= $pagina ?>">

        <div class="w3-row-padding">
          <div class="w3-col s12">
            <label class="w3-label f-color-texto"><b>Producto</b></label>
            <input class="w3-input w3-border fcolor-15" type="text"
                   value="<?= htmlspecialchars($producto->nom_producto) ?>" disabled>
          </div>
        </div>

        <div class="w3-row-padding w3-section">
          <div class="w3-col s12">
            <label class="w3-label f-color-texto"><b>Stock actual</b></label>
            <input class="w3-input w3-border fcolor-15" type="text"
                   value="<?= (int) $producto->stock ?>" disabled>
          </div>
        </div>

        <div class="w3-row-padding w3-section">
          <div class="w3-col s12">
            <label class="w3-label f-color-texto"><b>Cantidad a agregar</b></label>
            <input class="w3-input w3-border fcolor-15" type="number" name="cantidad"
                   min="1" step="1" placeholder="Ej. 10" required autofocus>
          </div>
        </div>

        <div class="w3-row-padding w3-section">
          <div class="w3-col s12">
            <button class="w3-btn fcolor-d5" type="submit">Actualizar stock</button>
            <a class="w3-btn w3-grey" href="listadoproductos.php?pagina=<?= $pagina ?>">Cancelar</a>
          </div>
        </div>
      </form>
    <?php else: ?>
      <div class="w3-padding">
        <p>Producto no encontrado.</p>
        <a class="w3-btn fcolor-d5" href="listadoproductos.php">Volver al inventario</a>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php require 'pie_pagina.php'; ?>