<?php
include_once 'conexao.php';
include_once 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funcionários</title>
    <link rel="stylesheet" href="lista.css">
</head>
<body>
    <div class="container">
    <h1>Lista de Funcionários</h1>
    <a href="salvar-funcionarios.php" class="btn btn-add">Incluir</a>
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>NomeCompleto</th>
                <th>email</th>
                <th>CPF</th>
                <th>telefone</th>
                <th>ações</th>
            </tr>
            </thead>
        <tbody>
            <?php
            $sql = "
            SELECT 
            FuncionarioID AS id,
            NomeCompleto AS nome,
            email AS email,
            cpf AS cpf,
            telefone AS tel
            FROM funcionarios
            ";
            $result = mysqli_query($conn, $sql);
            foreach($result as $rows){
                echo '
                <tr>
                    <td>'.$rows['id'].'</td>
                    <td>'.$rows['nome'].'</td>
                    <td>'.$rows['email'].'</td>
                    <td>'.$rows['cpf'].'</td>
                    <td>'.$rows['tel'].'</td>
                     <td>
               <a href="salvar-funcionarios.php?id='.$rows['id'].'" class="btn btn-edit">Editar</a>
                <a href="acao-funcionarios.php?id='.$rows['id'].'&acao=excluir" class="btn btn-delete" onclick="return confirm(\'Tem certeza que deseja excluir?\')">Excluir</a>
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
