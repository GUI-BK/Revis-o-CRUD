<?php
include_once 'conexao.php';
include_once 'header.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Problema</title>
    <link rel="stylesheet" href="lista.css">
</head>
<body>
<div class="container">
    <h1>Lista de Tipos</h1>
    <a href="salvar-tipos.php" class="btn btn-add">Incluir</a>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>ações</th>
            
        </tr>
        </thead>
        <tbody>
            <?php
            $sql = "
            SELECT 
            TipoID AS id,
            Nome AS nome
            FROM tipos
            ";
            $result = mysqli_query($conn, $sql);
            foreach($result as $rows){
                echo '
                <tr>
                    <td>'.$rows['id'].'</td>
                    <td>'.$rows['nome'].'</td>
                          <td>
               <a href="salvar-tipos.php?id='.$rows['id'].'" class="btn btn-edit">Editar</a>
                <a href="acao-tipos.php?id='.$rows['id'].'&acao=excluir" class="btn btn-delete" onclick="return confirm(\'Tem certeza que deseja excluir?\')">Excluir</a>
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
