<?php require 'menu.php'; ?>
<?php require_once 'manipularcli.php'; ?>

<?php
$id = "";

if (isset($_GET['idcli'])) {
    $id = $_GET['idcli'];
}

$Clientes = new modificarcliente($id, null, null, null, null, null);
$resultado = $Clientes->ConsultarClientesId();
$datosCliente = $resultado[0] ?? null;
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
      <h2>Editar cliente</h2>
    </div>

    <?php if ($datosCliente): ?>
    <form action="actualizarcli.php" method="post" class="w3-padding">
      <input type="hidden" name="ccodigo" value="<?php echo htmlspecialchars($datosCliente->idcli); ?>">

      <div class="w3-row-padding">
        <div class="w3-col s12">
          <label class="w3-label f-color-texto"><b>Nombre</b></label>
          <input class="w3-input w3-border fcolor-15" type="text" name="cnomcliente"
                 value="<?php echo htmlspecialchars($datosCliente->nomcli); ?>" required autofocus>
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <label class="w3-label f-color-texto"><b>Dirección</b></label>
          <textarea class="w3-input w3-border fcolor-15" name="cdireccion"><?php echo htmlspecialchars($datosCliente->direccli); ?></textarea>
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-half">
          <label class="w3-label f-color-texto"><b>Teléfono residencial</b></label>
          <input class="w3-input w3-border fcolor-15" type="tel" name="ctelcasa"
                 value="<?php echo htmlspecialchars($datosCliente->telres_cli); ?>" required>
        </div>
        <div class="w3-half">
          <label class="w3-label f-color-texto"><b>Celular</b></label>
          <input class="w3-input w3-border fcolor-15" type="tel" name="ccelular"
                 value="<?php echo htmlspecialchars($datosCliente->telcel_cli); ?>">
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <label class="w3-label f-color-texto"><b>Email</b></label>
          <input class="w3-input w3-border fcolor-15" type="text" name="cemail"
                 value="<?php echo htmlspecialchars($datosCliente->email_cli); ?>">
        </div>
      </div>

      <div class="w3-row-padding w3-section">
        <div class="w3-col s12">
          <button class="w3-btn fcolor-d5" type="submit" name="cactualizar">Actualizar</button>
          <a class="w3-btn w3-grey" href="frmcliente.php">Cancelar</a>
        </div>
      </div>
    </form>
    <?php else: ?>
      <div class="w3-padding">Cliente no encontrado.</div>
    <?php endif; ?>

  </div>
</main>

<?php require 'pie_pagina.php'; ?>
