<?php
include_once 'conexao.php';

$acao = htmlspecialchars($_GET['acao']);
if(isset($_GET['id'])){
    $id = intval($_GET['id']);
}
switch ($acao){
    case 'excluir':
        $sql = "DELETE FROM problemas WHERE ProblemaID = $id";
        $result = mysqli_query($conn, $sql);
        if($result === TRUE){
        echo "<script>alert('Problema excluído com sucesso!'); window.location.href='problemas.php';</script>";
        }
    break;   
    case 'salvar':
        if(!empty($id)){
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $id = intval($_GET['id']);
                $tipo = $_POST['tipo'];
                $desc = $_POST['descricao'];
                $usuario = $_POST['usuario'];
                $funcionario = $_POST['funcionario'];
                $estatus = $_POST['estatus'];
            
                $sql = "UPDATE problemas SET TipoID = '$tipo', Descricao = '$desc', UsuarioID = '$usuario', FuncionarioID = '$funcionario', Estatus = '$estatus' WHERE ProblemaID = $id";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Problema atualizado com sucesso!'); window.location.href='problemas.php';</script>";
                }
            }
        }else{
            if($_SERVER ['REQUEST_METHOD'] === 'POST'){
                $tipo = $_POST['tipo'];
                $desc = $_POST['descricao'];
                $usuario = $_POST['usuario'];
                $funcionario = $_POST['funcionario'];
                $estatus = $_POST['estatus'];

                $sql = "INSERT INTO problemas (TipoID, Descricao, UsuarioID, FuncionarioID, Estatus)
                        VALUES ('$tipo','$desc','$usuario','$funcionario', '$estatus')";
                $result = mysqli_query($conn, $sql);
                if($result === TRUE){
                    echo "<script>alert('Problema inserido com sucesso!'); window.location.href='problemas.php';</script>";
                }
            }
        }
    break;
}
?>