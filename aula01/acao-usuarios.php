<?php
include_once 'conexao.php';

$acao = htmlspecialchars($_GET['acao']);
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
}
switch ($acao){
    case 'excluir':
        $sql = "DELETE FROM usuarios WHERE UsuarioID = $id";
        $result = mysqli_query($conn, $sql);
        if($result === TRUE){
        echo "<script>alert('Usuário excluído com sucesso!'); window.location.href='usuarios.php';</script>";
        }
    break;   
    case 'salvar':
        if(!empty($id)){
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];
                $email = $_POST['email'];
                $datanasc = $_POST['datanasc'];
            
                $sql = "UPDATE usuarios SET NomeCompleto = '$nome', email = '$email', DataNasc = '$datanasc' WHERE UsuarioID = $id";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Usuário atualizado com sucesso!'); window.location.href='usuarios.php';</script>";
                }
            }
        }else{
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];
                $email = $_POST['email'];
                $datanasc = $_POST['datanasc']

                $sql = "INSERT INTO usuarios (NomeCompleto, Email, DataNasc)
                        VALUES ('$nome','$email','$datanasc')";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Usuário inserido com sucesso!'); window.location.href='usuarios.php';</script>";
                }
            }
        }
    break;
}
?>