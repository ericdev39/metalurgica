<?php
require 'producto.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diseño formulario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"/>
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" ></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" ></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" ></script>    
    <link rel="stylesheet" href="trabajo.css">
</head>
<body>
<header>
  <nav>
    <div class="nav-container">
    <div class="logo-wrapper"> 
      <img src="img/logo.png" class="logo-img">
      <a href="#" class="logo">MetalBrix</a>
    </div>
      <button class="menu-btn" id="menu-btn">☰</button>
      <ul class="nav-links" id="nav-links">
        <li><a href="index.php">Web Metalbrix</a></li>
        <li><a href="productos.php">Añadir Productos</a></li>
        <li><a href="#">Hoja de presupuesto Total</a></li>
      </ul>
</div>
  </nav>
</header>
    <!-- Contenedor principal blanco -->
<div class="container">
<form action="" method="post" enctype="multipart/form-data">
<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Consultar Presupuesto</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>

    <div class="modal-body">
      <div class="form-row">
        <input type="hidden" name="txtid" value="<?php echo $txtid;?>" placeholder="" id="txtid">
  <br>
        <div class="form-group col-md-8">
        <label for="">Nombre:</label>
        <input type="text" class="form-control <?php echo (isset($error['nombre']))?'is-invalid':'';?>" name="txtnombre"  value="<?php echo $txtnombre;?>" placeholder="" id="txtnombre" required>
        <div class="invalid-feedback">
        <?php echo (isset($error['nombre']))?$error['nombre']:"";?>
      </div>
    </div>
      <div class="form-group col-md-8">
        <label for="">Contacto:</label>
        <input type="text" class="form-control <?php echo (isset($error['contacto']))?'is-invalid':'';?>" name="txtcontacto"  value="<?php echo $txtcontacto;?>" placeholder="" id="txtcontacto" pattern="[0-9]*" inputmode="numeric" required>
        <div class="invalid-feedback">
        <?php echo (isset($error['contacto']))?$error['contacto']:"";?>
      </div>
    </div>


<div class="form-group col-md-8">                               
  <label for="">Producto:</label>
<br>
<select class="form-control" name="txtidproductos" required>
<?php foreach($listaproductos as $productos){echo "<option value=\"".$productos['id']."\">".$productos['nombre']."</option>";}?>
 </select>
<br>                             
</div>

 <!-- materiales -->

<div class="form-group col-md-8">                               
  <label for="">Material:</label>
<br>
<select class="form-control" name="txtidmaterial" required>
<?php foreach($listamaterial as $material){echo "<option value=\"".$material['id']."\">".$material['nombre']."</option>";}?>
 </select>
<br>
</div>
<div class="form-group col-md-8">                               
  <label for="">Tamaño Aprox:</label>
<br>
<select class="form-control" name="txtidtamaño" required>
<?php foreach($listatamaño as $tamaño){echo "<option value=\"".$tamaño['id']."\">".$tamaño['nombre']."</option>";}?>
 </select>
<br>
</div>                                 
</div>
                            <div class="modal-footer">
                            <button class="btn btn-success" <?php echo $accionAgregar;?> value="btnAgregar" type="submit" name="accion">Enviar</button>
                            <button class="btn btn-primary" <?php echo $accionCancelar;?> value="btnCancelar" type="submit" name="accion">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <br/>

            </form>    
        </div>


<script src="index.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script>
  // Detectar si viene desde productos.php y abrir el modal automáticamente
  const params = new URLSearchParams(window.location.search);
  if(params.get('abrir_modal') === '1') {
    // Esperar a que Bootstrap esté cargado y abrir el modal
    document.addEventListener('DOMContentLoaded', function() {
      const modal = document.getElementById('exampleModal');
      if(modal) {
        const bootstrapModal = new bootstrap.Modal(modal);
        bootstrapModal.show();
      }
    });
  }
</script>
</body>
</html>