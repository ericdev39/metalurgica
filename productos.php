<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MetalBrix</title>
    <link rel="stylesheet" href="style.css">

</head>
<style>
    body {
  padding-top: 130px; /* Altura del header */
}
.btn{
    margin-bottom: 40px;
    padding: 10px 20px;
    border: black solid 0.5px;
    background-color: yellow;
    width: 250px;
    height: 40px;
    border-radius: 10px;
   text-align: center;
   justify-content: center;
    font-size: 15px;
    font-weight: bold;
    text-decoration: none;
}
.btn:hover {
    background-color: orange;
    color: white;
}

.redondeado {
    border-radius: 0.25rem;
}

.flotante-inicio {
    float: none;
}

.flotante-fin {
    float: none;
}

.centro-auto {
    margin-left: auto;
    margin-right: auto;
}

.bloque {
    display: block;
}

/* Contenedor de cuadrícula para las imágenes */
.contenedor-imagenes {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    padding: 10px;
    max-width: 100%;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .contenedor-imagenes {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .contenedor-imagenes {
        grid-template-columns: 1fr;
    }
}

/* Estilos para las imágenes dentro de la cuadrícula */
.imagen-producto {
    width: 100%;
    height: auto;
    object-fit: cover;
}

/* Animación de aparición para las imágenes */
@keyframes fadeInScale {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Clase para las imágenes con animación */
.imagen-producto {
    width: 100%;
    height: auto;
    object-fit: cover;
    animation: fadeInScale 0.6s ease-out;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    border-radius: 0.25rem;
}

.imagen-producto:hover {
    transform: scale(1.05);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

</style>
<div class="d-flex justify-content-center gap-4 cards-row">
<form action="" method="post" enctype="multipart/form-data">
<button type="button" class="btn btn-primary"><a href="trabajo.php?abrir_modal=1" style="text-decoration: none; color: inherit;">COTIZADOR DE TRABAJOS</a></button>
</div>


<div class="contenedor-imagenes">
<img src="img/cañosmetalicos.png" class="redondeado imagen-producto" alt="Cañosmetalicos">
<img src="img/perfilesmetalicos.jpg" class="redondeado imagen-producto" alt="Perfilesmetalicos">
<img src="img/varilla-d-hierro.jpg" class="redondeado imagen-producto" alt="Varilla de hierro">
<img src="img/cañosmetalicos.png" class="redondeado imagen-producto" alt="Cañosmetalicos">
<img src="img/perfilesmetalicos.jpg" class="redondeado imagen-producto" alt="Perfilesmetalicos">
<img src="img/varilla-d-hierro.jpg" class="redondeado imagen-producto" alt="Varilla de hierro">
<img src="img/cañosmetalicos.png" class="redondeado imagen-producto" alt="Cañosmetalicos">
<img src="img/perfilesmetalicos.jpg" class="redondeado imagen-producto" alt="Perfilesmetalicos">
<img src="img/varilla-d-hierro.jpg" class="redondeado imagen-producto" alt="Varilla de hierro">
<img src="img/cañosmetalicos.png" class="redondeado imagen-producto" alt="Cañosmetalicos">
<img src="img/perfilesmetalicos.jpg" class="redondeado imagen-producto" alt="Perfilesmetalicos">
<img src="img/varilla-d-hierro.jpg" class="redondeado imagen-producto" alt="Varilla de hierro">
</div>

<header>
  <nav>
    <div class="nav-container">
    <div class="logo-wrapper"> 
      <img src="img/logo.png" class="logo-img">
      <a href="index.php" class="logo">MetalBrix</a>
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
<script src="index.js"></script>
</body>
</html>