<?php
require_once 'conexao.php';
include_once 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <link rel="stylesheet" href="lista.css">
</head>
<body>
<div class="container">
    <h1>Lista de Usuários</h1>
    <a href="salvar-usuarios.php" class="btn btn-add">Incluir</a>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>NomeCompleto</th>
            <th>email</th>
            <th>Usuário</th>
            <th>DataNasc</th>
            <th>ações</th>
        </tr>
        </thead>
        <tbody>
            <?php
            $sql = "
            SELECT 
            UsuarioID AS id,
            NomeCompleto AS nome,
            NomeUsuario AS user,
            DataNasc AS date,
            email AS email
            FROM usuarios
            ";
            $result = mysqli_query($conn, $sql);
            foreach($result as $rows){
                echo '
                <tr>
                    <td>'.$rows['id'].'</td>
                    <td>'.$rows['nome'].'</td>
                    <td>'.$rows['email'].'</td>
                    <td>'.$rows['user'].'</td>
                    <td>'.$rows['date'].'</td>
                          <td>
               <a href="salvar-usuarios.php?id='.$rows['id'].'" class="btn btn-edit">Editar</a>
                <a href="acao-usuarios.php?id='.$rows['id'].'&acao=excluir" class="btn btn-delete" onclick="return confirm(\'Tem certeza que deseja excluir?\')">Excluir</a>
               </td>
                </tr>
                ';
            }
                
            ?>

        </tbody>
    </table>
</div>
</body>
</html>
