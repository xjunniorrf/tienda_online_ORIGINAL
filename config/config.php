<?php 

define("CLIENT_ID" , "Ad2_5FsTsqOvM92EyLwJc6QrKKorO-LLZOEChoWlZUwjSpqx1CQ1q4RyUhWEuEvA2sXxld-0kGq8foOI" );
define("CURRENCY" , "USD" );
define("KEY_TOKEN" , "APR.wqc-354*" );
define("MONEDA", "$");

session_start();

$num_cart = 0;
if(isset($_SESSION['carrito']['productos'])){
    $num_cart = count($_SESSION['carrito']['productos']);
}


?>