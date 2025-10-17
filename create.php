<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title"> Fazer pedido</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create">
      <div class="form-group">
        <label for="name">Recheio:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o sabor" required>
      </div>
      <div class="form-group">
        <label for="phone">Quantidade:</label>
        <input type="text" class="form-control" id="phone" name="phone" placeholder="Digite a quantidade" required>
      </div>
      <div class="form-group">
        <label for="observations">Observações:</label>
        <textarea type="text" class="form-control" id="observations" name="observations" placeholder="Insira as observações" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
