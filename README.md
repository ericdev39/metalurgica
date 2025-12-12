<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MetalBrix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">

</head>
<body>
<!--conexion db-->
<?php
include ('conexion.php');
?>

<header>
  <nav>
    <div class="nav-container">
    <div class="logo-wrapper"> 
      <img src="img/logo.png" class="logo-img">
      <a href="#" class="logo">MetalBrix</a>
    </div>
      <button class="menu-btn" id="menu-btn">☰</button>
      <ul class="nav-links" id="nav-links">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="productos.php">Productos</a></li>
        <li><a href="#">Empresa</a></li>
        <li><a href="#">Contacto</a></li>
      </ul>
</div>
  </nav>
</header>

<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/banner4.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/banner2.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/banner3.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <div class="lineas-precaucion"></div>
</div>



<div class="d-flex justify-content-center gap-4 cards-row">
<div class="card" style="width: 20rem;">
  <img src="img/riesgos-industria-metalurgia.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"></h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-secondary">PORTÓNES</a>
  </div>
</div>
<div class="card" style="width: 20rem;">
  <img src="img/riesgos-industria-metalurgia.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"></h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-secondary">REJAS</a>
  </div>
</div>
<div class="card" style="width: 20rem;">
  <img src="img/riesgos-industria-metalurgia.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"></h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="productos.php" class="btn btn-secondary">VER MAS+</a>
  </div>
</div>
</div>


<div class="container text-center">
  <div class="row">
    <div class="col">
    <h1>Bienvenidos a Metalbrix</h1>  
    <p>Desde 2020, hemos suministrado a los clientes metales utilizados para el mantenimiento de la seguridad, el consumo de fabricación y el trabajo de fabricación.</p>
    <h3>Ofrecemos todo tipo de productos metálicos</h3>
    <p>Somos su proveedor de una sola fuente de metal perforado, metal expandido, malla de alambre, bandas de rodadura de escaleras, rejillas, puntal de agarre, además de muchos otros productos de fabricación, estructurales y de seguridad de metal.</p>
    <h3>Amplia variedad de aleaciones y acabados</h3>
    <h2>¡Llámenos hoy para ayudarle con su proyecto!</h2>
    <h2>1-800-492-7304</h2>
    </div>
    <div class="col">
      <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/varilla-d-hierro.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/varilla-d-hierro.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/varilla-d-hierro.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
    </div>
  </div>
</div>


 





<footer class="footer">
    <div class="footer-section">
      <h3>Recibe nuestras OFERTAS!</h3>
      <input type="email" placeholder="Email">
      <div class="social-icons">
        <a href="#"><img src="instagram.png" alt="Instagram"></a>
        <a href="#"><img src="facebook.png" alt="Facebook"></a>
        <a href="#"><img src="whatsapp.png" alt="WhatsApp"></a>
      </div>
    </div>

    <div class="footer-section">
      <h3>CATEGORÍAS</h3>
      <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="productos.php">Productos</a></li>
        <li><a href="#">Empresa</a></li>
        <li><a href="#">Contacto</a></li>
      </ul>
    </div>

    <div class="footer-section">
      <h3>CONTACTANOS</h3>
      <section class="box">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d714.8680528282639!2d-68.57653119915601!3d-31.53777252593374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses-419!2sar!4v1763698091946!5m2!1ses-419!2sar" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </section>
</div>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="index.js"></script>
</body>
</html>
