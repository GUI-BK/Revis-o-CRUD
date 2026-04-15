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
    $sql = "SELECT * FROM usuarios WHERE UsuarioID = $id";
    $result = mysqli_query($conn, $sql);
    $row2 = mysqli_fetch_assoc($result);
    echo '<div id="usuarios" class="container">
        <form class="form" action="acao-usuarios.php?id='.$id.'&acao=salvar" method="post">
          <h2>Atualização de Usuário</h2>
          <input type="text" name="nome" placeholder="Nome" value="'.$row2['NomeCompleto'].'">
          <input type="email" name="email" placeholder="E-mail" value="'.$row2['email'].'">
          <input type="date" name="datanasc" placeholder="Data de Nascimento" value="'.$row2['DataNasc'].'">
          <button type="submit">Salvar</button>
        </form>';
      
  }else{
    echo '<div id="usuarios" class="container">
        <form class="form" action="acao-usuarios.php?acao=salvar" method="post">
          <h2>Cadastro de Usuário</h2>
          <input type="text" name="nome" placeholder="Nome">
          <input type="email" name="email" placeholder="E-mail">
          <input type="date" name="datanasc" placeholder="Data de Nascimento">
          <button type="submit">Salvar</button>
        </form>
      </div>';
  }
  ?>
  </main>