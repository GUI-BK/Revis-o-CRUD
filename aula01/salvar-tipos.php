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
    $sql = "SELECT * FROM tipos WHERE TipoID = $id";
    $result = mysqli_query($conn, $sql);
    $row2 = mysqli_fetch_assoc($result);
    echo '<div id="tipos" class="container">
        <form class="form" action="acao-tipos.php?id='.$id.'&acao=salvar" method="post">
          <h2>Atualização de Tipo</h2>
          <input type="text" name="nome" placeholder="Nome" value="'.$row2['Nome'].'">
          <button type="submit">Salvar</button>
        </form>';
      
  }else{
    echo '<div id="tipos" class="container">
        <form class="form" action="acao-tipos.php?acao=salvar" method="post">
          <h2>Cadastro de Tipo</h2>
          <input type="text" name="nome" placeholder="Nome">
          <button type="submit">Salvar</button>
        </form>
      </div>';
  }
  ?>
  </main>