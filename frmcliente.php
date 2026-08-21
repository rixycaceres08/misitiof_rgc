<?php require 'menu.php'; ?>
<?php require_once 'manipularcli.php'; ?>

<?php
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
if ($pagina < 1) {
    $pagina = 1;
}

$listaclientes = modificarcliente::listarClientesPaginado($pagina);
$totalPaginas  = modificarcliente::totalPaginas();
?>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
  .fcolor-d5 { 
    background-color: #383838 !important; 
    color: white !important; 
  }
  .fcolor-14 { 
    background-color: #595959 !important; 
    color: white !important; 
  }
  .fcolor-d2 { 
    background-color: #4a4a4a !important; 
    color: white !important; 
  }
  .fcolor-15 { 
    background-color: #f1f1f1 !important; 
  }
  .f-color-texto { 
    color: #333333 !important; 
  }
  .ftema { 
    background-color: #4a4a4a !important; 
  }
  .paginacion {
    display: flex;
    justify-content: center;
    gap: 6px;
    padding: 15px;
    flex-wrap: wrap;
  }
</style>

<main class="w3-row-padding w3-container w3-section">
  
  <div class="w3-col s6 w3-mobile w3-card-4">
    
    <div class="w3-container fcolor-d2">
      <h2>Ingresar datos del cliente</h2>
    </div>

    <form action="guardarcli.php" method="post" class="w3-padding">
      <div class="w3-row-padding">
        <div class="w3-col s12">
          <label for="nalum" class="w3-label f-color-texto"><b>Nombre</b></label>
          <input class="w3-input w3-border fcolor-15" type="text" id="nalum" name="cnomcliente" placeholder="Nombre del cliente" required autofocus>
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <label for="cdirec" class="w3-label f-color-texto"><b>Dirección</b></label>
          <textarea class="w3-input w3-border fcolor-15" id="cdirec" name="cdireccion" placeholder="Dirección"></textarea>
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-half">
          <label for="ctel" class="w3-label f-color-texto"><b>Teléfono residencial</b></label>
          <input class="w3-input w3-border fcolor-15" type="tel" id="ctel" name="ctelcasa" placeholder="Teléfono residencial" required>
        </div>
        <div class="w3-half">
          <label for="ccel" class="w3-label f-color-texto"><b>Celular</b></label>
          <input class="w3-input w3-border fcolor-15" type="tel" id="ccel" name="ccelular" placeholder="Teléfono celular">
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <label for="cemail" class="w3-label f-color-texto"><b>Email</b></label>
          <input class="w3-input w3-border fcolor-15" type="text" id="cemail" name="cemail" placeholder="Correo electrónico">
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <button class="w3-btn fcolor-d5" name="cguardar">Guardar</button>
        </div>
      </div>
    </form>

  </div>

  <div class="w3-col s6 w3-mobile">
    <table class="w3-table-all w3-card-4">
      <thead>
        <tr class="fcolor-d2">
          <th>Código</th>
          <th>Nombre</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($listaclientes)): ?>
          <?php foreach ($listaclientes as $cliente): ?>
            <tr class="w3-hover-grey">
              <td><?php echo $cliente->idcli; ?></td>
              <td><?php echo $cliente->nomcli; ?></td>
              <td>
                <a href="ConsultarCliente.php?idcli=<?php echo $cliente->idcli; ?>" class="w3-btn w3-green w3-tiny" title="Editar">
                  <i class="fa fa-pencil"></i>
                </a>
                
                <a href="eliminarcli.php?id=<?php echo $cliente->idcli; ?>&pagina=<?php echo $pagina; ?>" onclick="return confirm('¿Está seguro de eliminar este registro?');" class="w3-btn w3-red w3-tiny" title="Eliminar">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="3" class="w3-center">No hay clientes registrados.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <?php if ($totalPaginas > 1): ?>
      <div class="paginacion">
        <?php if ($pagina > 1): ?>
          <a class="w3-btn fcolor-14" href="frmcliente.php?pagina=<?php echo $pagina - 1; ?>">&laquo;</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
          <?php if ($i == $pagina): ?>
            <span class="w3-btn w3-green"><?php echo $i; ?></span>
          <?php else: ?>
            <a class="w3-btn fcolor-14" href="frmcliente.php?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
          <a class="w3-btn fcolor-14" href="frmcliente.php?pagina=<?php echo $pagina + 1; ?>">&raquo;</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</main>

<?php require 'pie_pagina.php'; ?>