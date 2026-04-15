<?php
include_once 'conexao.php';

$acao = htmlspecialchars($_GET['acao']);
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
}
switch ($acao){
    case 'excluir':
        $sql = "DELETE FROM funcionarios WHERE FuncionarioID = $id";
        $result = mysqli_query($conn, $sql);
        if($result === TRUE){
        echo "<script>alert('Funcionário excluído com sucesso!'); window.location.href='funcionarios.php';</script>";
        }
    break;   
    case 'salvar':
        if(!empty($id)){
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];
                $email = $_POST['email'];
                $cpf = $_POST['cpf'];
                $telefone = $_POST['telefone'];
            
                $sql = "UPDATE funcionarios SET NomeCompleto = '$nome', email = '$email', cpf = '$cpf', telefone = '$telefone' WHERE FuncionarioID = $id";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Funcionário atualizado com sucesso!'); window.location.href='funcionarios.php';</script>";
                }
            }
        }else{
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $nome = $_POST['nome'];
                $email = $_POST['email'];
                $cpf = $_POST['cpf'];
                $telefone = $_POST['telefone'];

                $sql = "INSERT INTO funcionarios (NomeCompleto, Email, cpf, telefone)
                        VALUES ('$nome','$email','$cpf','$telefone')";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Funcionário inserido com sucesso!'); window.location.href='funcionarios.php';</script>";
                }
            }
        }
    break;
}
?>
