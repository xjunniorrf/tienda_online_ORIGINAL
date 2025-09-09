<?php 
session_start();
require 'config/database.php';
require 'clases/adminFunciones.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$db = new Database();
$con = $db->conectar();

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);
    $descuento = trim($_POST['descuento']);
    $id_categoria = trim($_POST['id_categoria']);
    $activo = trim($_POST['activo']);

    if (esNulo([$nombre, $descripcion, $precio, $descuento, $id_categoria, $activo])) {
        $errors[] = "Debe llenar todos los campos";
    }

    if (count($errors) == 0) {
        $datos = [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'descuento' => $descuento,
            'id_categoria' => $id_categoria,
            'activo' => $activo
        ];

        $resultado = registrarProducto($datos, $con);
        if ($resultado === "Producto registrado exitosamente.") {
            echo $resultado;
        } else {
            $errors[] = $resultado;
        }
    } else {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Producto</title>
    <link href="css/styles.css" rel="stylesheet" />
</head>
<body class="sb-nav-fixed">
    <?php include 'header.php'; ?>
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Registrar Producto</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="inicio.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Registrar Producto</li>
            </ol>
            <div class="row">
                <div class="col-lg-6">
                    <form action="registrar_producto.php" method="post">
                        <div class="form-group">
                            <label for="nombre">Nombre del producto:</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripción:</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="precio">Precio:</label>
                            <input type="number" step="0.01" id="precio" name="precio" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="descuento">Descuento:</label>
                            <input type="number" id="descuento" name="descuento" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="id_categoria">ID Categoría:</label>
                            <input type="number" id="id_categoria" name="id_categoria" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="activo">Activo:</label>
                            <input type="number" id="activo" name="activo" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Registrar Producto</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>
