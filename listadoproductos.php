<?php require 'menu.php'; ?>
<?php require_once 'datosProductos.php'; ?>

<?php
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}

$listaproductos = datosProductos::listarProductos($pagina);
$totalPaginas    = datosProductos::totalPaginas();
?>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
  .fcolor-d5 { background-color: #383838 !important; color: white !important; }
  .fcolor-14 { background-color: #595959 !important; color: white !important; }
  .fcolor-d2 { background-color: #4a4a4a !important; color: white !important; }
  .fcolor-15 { background-color: #f1f1f1 !important; }
  .f-color-texto { color: #333333 !important; }
  .stock-bajo { color: #d9534f; font-weight: bold; }
  .paginacion { display: flex; justify-content: center; gap: 6px; padding: 15px; flex-wrap: wrap; }
</style>

<main class="w3-container w3-section">

  <div class="w3-card-4">
    <div class="w3-container fcolor-d2" style="display:flex; justify-content:space-between; align-items:center;">
      <h2>Inventario de productos</h2>
      <a href="cproductos.php" class="w3-btn fcolor-d5" style="margin-top:8px;">+ Nuevo producto</a>
    </div>

    <table class="w3-table-all">
      <thead>
        <tr class="fcolor-d2">
          <th>Código</th>
          <th>Producto</th>
          <th>Costo</th>
          <th>% Venta</th>
          <th>Precio venta</th>
          <th>Stock</th>
          <th>Fecha</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($listaproductos)): ?>
          <?php foreach ($listaproductos as $p): ?>
            <tr class="w3-hover-grey">
              <td><?= htmlspecialchars($p->codigo) ?></td>
              <td><?= htmlspecialchars($p->nom_producto) ?></td>
              <td>L. <?= number_format((float) $p->costo, 2) ?></td>
              <td><?= htmlspecialchars($p->porc_venta) ?>%</td>
              <td>L. <?= number_format((float) $p->precio_venta, 2) ?></td>
              <td class="<?= (int) $p->stock <= 5 ? 'stock-bajo' : '' ?>">
                <?= (int) $p->stock ?>
              </td>
              <td><?= htmlspecialchars($p->fecha) ?></td>
              <td>
                <a href="agregarinventario.php?codigo=<?= urlencode($p->codigo) ?>&pagina=<?= $pagina ?>"
                   class="w3-btn w3-green w3-tiny" title="Agregar stock">
                  <i class="fa fa-pencil"></i>
                </a>
                <a href="eliminarproducto.php?codigo=<?= urlencode($p->codigo) ?>&pagina=<?= $pagina ?>"
                   onclick="return confirm('¿Está seguro de eliminar este producto?');"
                   class="w3-btn w3-red w3-tiny" title="Eliminar">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" class="w3-center">No hay productos registrados.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($totalPaginas > 1): ?>
      <div class="paginacion">
        <?php if ($pagina > 1): ?>
          <a class="w3-btn fcolor-14" href="listadoproductos.php?pagina=<?= $pagina - 1 ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
          <?php if ($i == $pagina): ?>
            <span class="w3-btn w3-green"><?= $i ?></span>
          <?php else: ?>
            <a class="w3-btn fcolor-14" href="listadoproductos.php?pagina=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
          <a class="w3-btn fcolor-14" href="listadoproductos.php?pagina=<?= $pagina + 1 ?>">&raquo;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</main>

<?php require 'pie_pagina.php'; ?>