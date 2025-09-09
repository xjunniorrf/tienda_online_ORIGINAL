<?php

class database{
    private $hostname = "localhost";
    private $database = "tienda_boutique";
    private $username = "root";
    private $password = "";
    private $charset = "utf8";
//Utilización de cadena PDO
    function conectar(){
        try{
            //construcción de la cadena de la conexión
        $conexion = "mysql:host=" . $this->hostname . "; dbname=" . $this->database . "; 
        charset=" . $this->charset;

 //Opciones de PDO

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, //Para las excepciones en caso de error
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        $pdo = new PDO($conexion, $this->username, $this->password, $options);

        return $pdo;

    } catch (PDOException $e) {
        echo 'Error conexion: ' . $e->getMessage();
        exit;

    }

}
}
?>