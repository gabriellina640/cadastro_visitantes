<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$server = "localhost";
$user = "root";
$pass = "1234";
$bd = "cadastro";

$conn = mysqli_connect($server, $user, $pass, $bd);

if (!$conn) {

        die("Erro na conexão: " . mysqli_connect_error());
}


?>