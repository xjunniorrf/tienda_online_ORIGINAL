<?php
require 'config/config.php';
require 'config/database.php';
$db = new database();
$con = $db->conectar();

$sql = $con->prepare("SELECT id, nombre, precio FROM productos WHERE activo = 1 AND id_categoria = 2");
$sql->execute();
$resultado= $sql->fetchAll(PDO::FETCH_ASSOC);

//session_destroy();

//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ViaBella</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/styleP.css">
    
<!--iconos-->
<script src="https://kit.fontawesome.com/8ed11b4572.js" crossorigin="anonymous"></script>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>

  <?php include 'menu.php'; ?>
<main>

<section >
      <img src="img/Banner/img1.jpeg">
      <img src="img/Banner/img2.jpeg">
      <img src="img/Banner/img3.jpeg">
      <img src="img/Banner/img4.jpeg">
      <img src="img/Banner/img5.jpeg">
   </section>
   <h2 margin-left: 700px;>Productos</h2>

   <div class="product-gallery" id="catalogo" >

            <div class="product">
            <a href="pantalon.php" target="_blank">
               <img src="img/Prendas/Pantalones/pantalon4.webp" alt="" id="img1">
            </a>
               <div class="image-container">
              <a href="pantalon.php" target="_blank">
               <img src="img/Prendas/Pantalones/pantalon10.webp" alt="" id="img2">
                </a>
            <a href="pantalon.php" target="_blank" class="image-text">Pantalones</a>
               </div>
            </div>


            <div class="product">
            <a href="polos.php" target="_blank">
            <img src="img/Prendas/Polos/Polo5.webp" alt="" id="img1">
            </a>
               <div class="image-container">
              <a href="polos.php" target="_blank">
              <img src="img/Prendas/Polos/Polo9.webp" alt="" id="img2">
                </a>
            <a href="polos.php" target="_blank" class="image-text">Polos</a>
               </div>
            </div>


            <div class="product">
            <a href="poleras.php" target="_blank">
            <img src="img/Prendas/Poleras/polera7.webp" alt="" id="img1">
            </a>
               <div class="image-container">
              <a href="poleras.php" target="_blank">
              <img src="img/Prendas/Poleras/polera6.webp" alt="" id="img2">
                </a>
            <a href="poleras.php" target="_blank" class="image-text">Poleras</a>
               </div>
            </div>


            <div class="product">
            <a href="conjuntos.php" target="_blank">
            <img src="img/Prendas/Conjuntos/conjunto8.webp" alt="" id="img1">
            </a>
               <div class="image-container">
              <a href="conjuntos.php" target="_blank">
              <img src="img/Prendas/Conjuntos/conjunto1.webp" alt="" id="img2">
                </a>
            <a href="conjuntos.php" target="_blank" class="image-text">Conjuntos</a>
               </div>
            </div>
             </div>


<!--informacion para el pie de pagian-->
<footer id="footer" class="pie-pagina">
  <div class="grupo-1">
    <div class="box logo">
      <figure>
        <a href="#">
          <img src="img/Banner/Logo.png" alt="Logo de ViaBella">
        </a>
      </figure>
    </div>
    <div class="box">
      <h2>SOBRE NOSOTROS</h2>
      <p>En Boutique Vía Bella, combinamos elegancia y estilo para ofrecerte lo mejor en moda. Nos apasiona ayudarte a encontrar prendas únicas que resalten tu personalidad y te hagan sentir especial en cada ocasión. Nuestro compromiso es brindarte calidad, tendencias actuales y una experiencia de compra inigualable. ¡Descubre la belleza de vestir con confianza y distinción en Vía Bella!</p>
    </div>
    <div class="box siguenos">
      <h2>SÍGUENOS</h2>
      <div class="red-social">
        <a href="https://www.facebook.com/viabella2011?mibextid=ZbWKwL" class="fa fa-facebook"></a>
        <a href="https://www.instagram.com/via.bella.boutique?igsh=dnNjMjRlYWR2aDZh" class="fa fa-instagram"></a>
        <a href="#" class="fa fa-twitter"></a>
        <a href="#" class="fa fa-youtube"></a>
      </div>
    </div>
  </div>
  <div class="grupo-2">
    <small>&copy; 2024 <b>ViaBella</b> - Todos los derechos Reservados.</small>
  </div>

</footer>

<!--para el desplazamiento-->
<script>
    document.querySelector('a[href="#footer"]').addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('footer').scrollIntoView({
            behavior: 'smooth'
        });
    });
</script>
</body>
</html>