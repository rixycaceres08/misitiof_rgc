<?php require 'menu.php'; ?>

<link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

<style>
  .fcolor-d5 { background-color: #383838 !important; color: white !important; }
  .fcolor-d2 { background-color: #4a4a4a !important; color: white !important; }
  .fcolor-15 { background-color: #f1f1f1 !important; }
  .f-color-texto { color: #333333 !important; }
  .campo-label { display: block; min-height: 20px; }
</style>

<div class="w3-container w3-section">
    <div class="w3-card-4" style="max-width:650px;margin:auto;background:#fff;">

        <div class="w3-container fcolor-d2">
            <h2>Inventario</h2>
        </div>

        <form action="guardar.php" method="post" enctype="multipart/form-data" autocomplete="off" class="w3-padding-large">

            <div class="w3-row-padding">
                <div class="w3-third">
                    <label class="w3-label f-color-texto campo-label"><b>Código</b></label>
                    <input class="w3-input w3-border fcolor-15" type="text" name="codigo" id="codigo" pattern="[0-9]{3,}"
                        placeholder="Solo números" autofocus required>
                </div>
                <div class="w3-twothird">
                    <label class="w3-label f-color-texto campo-label"><b>Producto</b></label>
                    <input class="w3-input w3-border fcolor-15" type="text" name="nproducto" id="nproducto" pattern="^[A-Za-z\s]{3,100}$"
                        placeholder="Solo letras" required>
                </div>
            </div>

            <div class="w3-row-padding w3-section">
                <div class="w3-third">
                    <label class="w3-label f-color-texto campo-label"><b>Costo</b></label>
                    <input class="w3-input w3-border fcolor-15" type="text" name="costop" id="costop"
                        pattern="[0-9]+([,\.][0-9]+)?" placeholder="0.00" required>
                </div>
                <div class="w3-third">
                    <label class="w3-label f-color-texto campo-label"><b>% de venta</b></label>
                    <input class="w3-input w3-border fcolor-15" type="text" name="porcentajev" id="porcentajev"
                        maxlength="3" placeholder="0" required>
                </div>
                <div class="w3-third">
                    <label class="w3-label f-color-texto campo-label"><b>Precio venta</b></label>
                    <input class="w3-input w3-border fcolor-15" type="text" name="pventa" id="pventa" placeholder="0.00" required>
                </div>
            </div>

            <div class="w3-row-padding w3-section">
                <div class="w3-half">
                    <label class="w3-label f-color-texto campo-label"><b>Stock</b></label>
                    <input class="w3-input w3-border fcolor-15" type="number" name="stock" id="stock" min="0" placeholder="0" required>
                </div>
                <div class="w3-half">
                    <label class="w3-label f-color-texto campo-label"><b>Fecha</b></label>
                    <input class="w3-input w3-border fcolor-15" type="date" name="fecha_creacion" id="fecha_creacion" required>
                </div>
            </div>

            <div class="w3-row-padding w3-section">
                <div class="w3-col s12">
                    <label class="w3-label f-color-texto campo-label"><b>Imagen del producto</b></label>
                    <input class="w3-input w3-border fcolor-15" type="file" name="simagen" id="simagen">
                </div>
            </div>

            <div class="w3-section">
                <button type="submit" class="w3-btn fcolor-d5">Guardar</button>
            </div>
        </form>
    </div>
</div>

<?php require 'pie_pagina.php'; ?>