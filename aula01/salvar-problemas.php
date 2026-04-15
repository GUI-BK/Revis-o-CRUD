<?php 
include_once 'conexao.php';
?>
 <head>
    <link rel="stylesheet" href="form.css">
  </head>
  <main>
  <?php
  if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM problemas WHERE ProblemaID = $id";
    $sql2 = "SELECT tipos.Nome AS tipo,
            funcionarios.NomeCompleto AS funcionario,
            usuarios.NomeCompleto AS usuario
            FROM problemas
            JOIN tipos ON tipos.TipoID = problemas.TipoID
            JOIN funcionarios ON funcionarios.FuncionarioID = problemas.FuncionarioID
            JOIN usuarios ON usuarios.UsuarioID = problemas.UsuarioID
            WHERE ProblemaID = $id";
    $result = mysqli_query($conn, $sql);
    $result2 = mysqli_query($conn, $sql2);
    $row2 = mysqli_fetch_assoc($result);
    $row3 = mysqli_fetch_assoc($result2);
    echo '<div id="problemas" class="container">
        <form class="form" action="acao-problemas.php?id='.$id.'&acao=salvar" method="post">
          <h2>Atualização de Problema</h2>
          <label for="tipo">Selecione o tipo</label>
           <select name="tipo">
            <option value="'.$row2['TipoID'].'">'.$row3['tipo'].'</option>';
            $sql = "SELECT * FROM tipos";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['TipoID'].'">'.$row['Nome'].'</option>';
            }
            echo '</select>
          <input type="text" name="descricao" placeholder="Descrição" value="'.$row2['Descricao'].'">
          <label for="usuario">Selecione o usuário</label>
           <select name="usuario">
            <option value="'.$row2['UsuarioID'].'">'.$row3['usuario'].'</option>';
            $sql = "SELECT * FROM usuarios";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['UsuarioID'].'">'.$row['NomeCompleto'].'</option>';
            }
            echo '</select>
            <label for="funcionario">Seleciona o funcionário</label>
             <select name="funcionario">
            <option value="'.$row2['FuncionarioID'].'">'.$row3['funcionario'].'</option>';
            $sql = "SELECT * FROM funcionarios";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['FuncionarioID'].'">'.$row['NomeCompleto'].'</option>';
            }
            echo '</select>
          <input type="text" name="estatus" placeholder="Estatus" value="'.$row2['Estatus'].'">
          <button type="submit">Salvar</button>
        </form>';
      
  }else{
    echo '<div id="problemas" class="container">
        <form class="form" action="acao-problemas.php?acao=salvar" method="post">
          <h2>Cadastro de Problema</h2>
          <label for="tipo">Selecione o tipo</label>
           <select name="tipo">';
            $sql = "SELECT * FROM tipos";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['TipoID'].'">'.$row['Nome'].'</option>';
            }
            echo '</select>
          <input type="text" name="descricao" placeholder="Descricao">
          <label for="usuario">Selecione o usuário</label>
           <select name="usuario">';
            $sql = "SELECT * FROM usuarios";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['UsuarioID'].'">'.$row['NomeCompleto'].'</option>';
            }
            echo '</select>
            <label for="funcionario">Selecione o funcionário</label>
             <select name="funcionario">';
            $sql = "SELECT * FROM funcionarios";
            $result = mysqli_query($conn, $sql);
            foreach($result as $row){
              echo '<option value="'.$row['FuncionarioID'].'">'.$row['NomeCompleto'].'</option>';
            }
            echo '</select>
          <input type="text" name="estatus" placeholder="Estatus">
          <button type="submit">Salvar</button>
        </form>
      </div>';
  }
  ?>
  </main>