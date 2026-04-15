<?php
include_once 'conexao.php';
include_once 'header.php';

?>
    <div class="container">
    <h1>Lista de Problemas</h1>
    <a href="salvar-problemas.php" class="btn btn-add">Incluir</a>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Descricao</th>
            <th>Usuário</th>
            <th>Funcionário</th>
            <th>Status</th>
            <th>ações</th>
        </tr>
        </thead>
        <tbody>
        
            <?php
            $sql = "SELECT
            problemas.ProblemaID AS id,
            problemas.Descricao AS descricao,
            problemas.Estatus AS estatus,
            tipos.Nome AS tipo,
            usuarios.NomeCompleto AS user,
            funcionarios.NomeCompleto AS funcionario
            FROM
            problemas
            INNER JOIN
            tipos ON problemas.TipoID = tipos.TipoID
            INNER JOIN
            usuarios ON problemas.UsuarioID = usuarios.UsuarioID
            INNER JOIN
            funcionarios ON problemas.FuncionarioID = funcionarios.FuncionarioID
            ";
            
            $result = mysqli_query($conn, $sql);
            foreach($result as $rows){
                echo '
                <tr>
                    <td>'.$rows['id'].'</td>
                    <td>'.$rows['tipo'].'</td>
                    <td>'.$rows['descricao'].'</td>
                    <td>'.$rows['user'].'</td>
                    <td>'.$rows['funcionario'].'</td>
                    <td>'.$rows['estatus'].'</td>
                          <td>
               <a href="salvar-problemas.php?id='.$rows['id'].'" class="btn btn-edit">Editar</a>
                <a href="acao-problemas.php?id='.$rows['id'].'&acao=excluir" class="btn btn-delete" onclick="return confirm(\'Tem certeza que deseja excluir?\')">Excluir</a>
               </td>
                </tr>
                ';
            }
                
            ?>
            </tbody>

        
            </table>
        </div>
