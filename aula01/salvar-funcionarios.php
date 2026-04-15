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
    $sql = "SELECT * FROM funcionarios WHERE FuncionarioID = $id";
    $result = mysqli_query($conn, $sql);
    $row2 = mysqli_fetch_assoc($result);
    echo '<div id="funcionarios" class="container">
        <form class="form" action="acao-funcionarios.php?id='.$id.'&acao=salvar" method="post">
          <h2>Atualização de Funcionário</h2>
          <input type="text" name="nome" placeholder="Nome" value="'.$row2['NomeCompleto'].'">
          <input type="email" name="email" placeholder="E-mail" value="'.$row2['email'].'">
          <input type="text" name="cpf" placeholder="xxx.xxx.xxx-xx" value="'.$row2['cpf'].'">
          <input type="number" name="telefone" placeholder="(xx) xxxxx-xxxx" value="'.$row2['telefone'].'">
          <button type="submit">Salvar</button>
        </form>';
      
  }else{
    echo '<div id="funcionarios" class="container">
        <form class="form" action="acao-funcionarios.php?acao=salvar" method="post">
          <h2>Cadastro de Funcionários</h2>
          <input type="text" name="nome" placeholder="Nome">
          <input type="email" name="email" placeholder="E-mail">
          <input type="text" name="cpf" placeholder="xxx.xxx.xxx-xx">
          <input type="number" name="telefone" placeholder="(xx) xxxxx-xxxx">
          <button type="submit">Salvar</button>
        </form>
      </div>';
  }
  ?>
  </main>