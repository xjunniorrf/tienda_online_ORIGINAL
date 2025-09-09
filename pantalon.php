<?php
require 'config/config.php';
require 'config/database.php';
$db = new database();
$con = $db->conectar();

$sql = $con->prepare("SELECT id, nombre, precio FROM productos WHERE activo = 1 AND id_categoria = 1");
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
    <link rel="stylesheet" href="css/stylePre.css">
    <link rel="stylesheet" href="css/styleP.css">
    <!--iconos-->
<script src="https://kit.fontawesome.com/8ed11b4572.js" crossorigin="anonymous"></script>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>

  <!-- Incluyendo el menú con clase para el margen inferior -->

  <?php include 'menu.php'; ?>



<main>
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
        <?php foreach($resultado as $row) { ?>
        <div class="col">
          <div class="card shadow-sm">
            <?php
            
            $id = $row['id'];
            $imagen = "img/productos/". $id ."/principal.jpg";
            $imagen = "img/productos/". $id ."/principal.png";




            if(!file_exists($imagen)){
                $imagen = "img/no_existe.jpeg";
            }
            ?>


          <img src="<?php echo $imagen; ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo $row ['nombre'];?></h5>
              <p class="card-text"><?php echo number_format($row['precio'], 2, '.', ',');?></p>
              <div class="d-flex justify-content-between align-items-center">
                <div class="btn-group">
                    <a href="details.php?id=<?php echo $row['id']; ?>&token=<?php echo hash_hmac('sha1', $row['id'], KEY_TOKEN); ?>" 
                    class="btn btn-primary">Detalles</a>
                    </div>
                    <button class="btn btn-outline-success" type="button" onclick="addProducto(<?php echo $row['id']; ?>, '<?php echo hash_hmac('sha1', $row['id'], KEY_TOKEN); ?>')">
              Agregar al carrito</button>

              </div>
            </div>
          </div>
        </div>
        <?php } ?>


        
</main>
<script>
  function addProducto(id, token){
    let url = 'clases/carrito.php'
    let formData = new FormData()
    formData.append('id', id)
    formData.append('token', token)

    fetch(url, {
      method: 'POST',
      body: formData,
      mode: 'cors'
    }).then(response => response.json())
    .then(data => {
      if(data.ok){
        let elemento = document.getElementById("num_cart")
        elemento.innerHTML = data.numero
      }
    })
  }
</script>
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