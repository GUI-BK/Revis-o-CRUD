<?php
$server = 'localhost';
$user = 'root';
$pw = '';
$database = 'suporte_tecnico';

$conn = mysqli_connect($server, $user, $pw, $database);
if(!$conn){
    die('Erro de conexão: ' . mysqli_connect_error());
}

?>