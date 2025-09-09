<?php 

function esNulo(array $parametros){

    foreach($parametros as $parametro){
        if(strlen(trim($parametro) < 1)){
            return true;
        }
    }
    return false;
}


function usuarioExiste($usuario, $con)
{
    $sql = $con->prepare("SELECT id FROM usuarios WHERE usuario LIKE ? LIMIT 1");
    $sql->execute([$usuario]);
    if($sql->fetchColumn() > 0){
        return true;
    }return false;

}

function emailExiste($email, $con)
{
    $sql = $con->prepare("SELECT id FROM clientes WHERE email LIKE ? LIMIT 1");
    $sql->execute([$email]);
    if($sql->fetchColumn() > 0){
        return true;
    }return false;

}

function mostrarMensajes(array $errors){
    if(count($errors) > 0){
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
        foreach($errors as $error){
            echo '<li>'. $error .'</li>';
        }
        echo '<ul>';
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';

    }
}
 function login($usuario, $password, $con){
    $sql = $con->prepare("SELECT id, usuario, password, nombre FROM admin WHERE usuario LIKE ? AND activo = 1 LIMIT 1");
    $sql->execute([$usuario]);
    if($row = $sql->fetch(PDO::FETCH_ASSOC)){
            if(password_verify($password, $row['password'])){
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['nombre'];
                $_SESSION['user_type'] = 'admin';
                header('Location: inicio.php');
                
                exit;
            }

    }
    return 'El usuario y/o contraseña son incorrectos. ';
 }

 function registrarProducto($datos, $con) { $sql = "INSERT INTO productos (nombre, descripcion, precio, descuento, id_categoria, activo) VALUES (?, ?, ?, ?, ?, ?)"; 
    $stmt = $con->prepare($sql); 
    $stmt->bindParam(1, $datos['nombre']); 
    $stmt->bindParam(2, $datos['descripcion']); 
    $stmt->bindParam(3, $datos['precio']); 
    $stmt->bindParam(4, $datos['descuento']); 
    $stmt->bindParam(5, $datos['id_categoria']); 
    $stmt->bindParam(6, $datos['activo']); 
    if ($stmt->execute()) 
    { return "Producto registrado exitosamente."; 
    } else { return "Error: " . $stmt->errorInfo()[2]; } }


?>