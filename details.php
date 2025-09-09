<?php
require 'config/config.php';
require 'config/database.php';
$db = new database();
$con = $db->conectar();

//obtener y validar los parámetros id y token

$id = isset($_GET['id']) ? $_GET['id'] : '';
$token = isset($_GET['token']) ? $_GET['token'] : '';

if($id == '' || $token == ''){
  echo 'Error de petición';
  exit;
}else {

  //Verificar la autenticidad del Token, se gnera un token temporal, si esta no coincide muestra un error (mensaje)
  $token_tmp = hash_hmac('sha1' , $id, KEY_TOKEN);

  if($token == $token_tmp){
//Consulta a la base de Datos para obtener los detalles del producto.
$sql = $con->prepare("SELECT count(id) FROM productos WHERE id=? AND activo=1");
$sql->execute([$id]);
if($sql->fetchColumn() > 0){

  $sql = $con->prepare("SELECT nombre, descripcion, precio, descuento FROM productos WHERE id=? AND activo=1
  LIMIT 1");
  $sql->execute([$id]);
  $row = $sql->fetch(PDO::FETCH_ASSOC);
  $nombre = $row ['nombre'];
  $descripcion = $row ['descripcion'];
  $precio = $row ['precio'];
  $descuento = $row ['descuento'];
  $precio_desc = $precio - (($precio * $descuento) / 100);
  $dir_images = 'img/productos/'.$id.'/';

  $rutaImg = $dir_images . 'principal.jpg';

  if(!file_exists($rutaImg)){
    $rutaImg = 'img/no_existe.jpeg';
  }

  $imagenes = array();
  if(file_exists($dir_images)){
    $dir = dir($dir_images);

  while(($archivo = $dir->read()) != false){
    if($archivo != 'principal.jpg' && (strpos($archivo, 'jpg') || strpos($archivo, 'png'))){
      $imagenes[] = $dir_images . $archivo;

    }
    
  }
$dir->close();
}
}
  }else{
    echo 'Error al pedir la petición';
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
  
  <?php include 'menu.php'; ?>

<main>
    <div class="container">
      <div class="row">
        <div class="col-md-6 order-md-1">

        <div id="carouselImages" class="carousel slide" data-bs-touch="false">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="<?php echo $rutaImg; ?>" class="d-block w-100">
    </div>

    <div class="carousel-item">
      <?php  foreach($imagenes as $img) { ?>
        <div class="carousel-item">
          <img src="<?php  echo $img; ?>" class="d-block w-100">

        </div>

    </div>
    <?php } ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselImages" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselImages" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

          
        </div>
        <div class="col-md-6 order-md-2">
          <h2><?php echo $nombre ?></h2>

          <?php if($descuento > 0 ) { ?>
            <p><del><?php echo MONEDA . number_format($precio, 2, '.', ','); ?></del></p>
            <h2><?php echo MONEDA . number_format($precio_desc, 2, '.',','); ?>
<small class="text-success"><?php echo $descuento; ?>% descuento</small>         
          </h2>

          <?php } else { ?>

          <h2><?php echo MONEDA . number_format($precio, 2, '.',','); ?></h2>

          <?php } ?>
          <p class="lead">
            <?php echo $descripcion;?>
          </p>

          <div class="d-grid gap-3 col-10 mx-auto">
            <button class="btn btn-primary" type="button">Comprar</button>
            <button class="btn btn-outline-primary" type="button" onclick="addProducto(<?php echo $id; ?>, '<?php echo $token_tmp; ?>')">
              Agregar al carrito</button>

          </div>

        </div>
      </div>
     
        </div>
</main>
<script>

    //Función de agregar producto al carrito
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

</body>
</html>