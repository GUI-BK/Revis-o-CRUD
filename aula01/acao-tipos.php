<?php
include_once 'conexao.php';

$acao = htmlspecialchars($_GET['acao']);
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
}
switch ($acao){
    case 'excluir':
        $sql = "DELETE FROM tipos WHERE TipoID = $id";
        $result = mysqli_query($conn, $sql);
        if($result === TRUE){
        echo "<script>alert('Tipo excluído com sucesso!'); window.location.href='tipos.php';</script>";
        }
    break;   
    case 'salvar':
        if(!empty($id)){
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];
            
                $sql = "UPDATE tipos SET Nome = '$nome' WHERE TipoID = $id";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Tipo atualizado com sucesso!'); window.location.href='tipos.php';</script>";
                }
            }
        }else{
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];

                $sql = "INSERT INTO tipos (Nome)
                        VALUES ('$nome')";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('tipo inserido com sucesso!'); window.location.href='tipos.php';</script>";
                }
            }
        }
    break;
}
?>