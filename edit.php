<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar Música</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $contact['id'] ?>">
      <div class="form-group">
        <label for="name">Nome do Cantor:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Digite o nome" value="<?= $contact['name'] ?>" required>
      </div>
      <div class="form-group">
        <label for="music">Música:</label>
        <input type="text" class="form-control" id="music" name="music" placeholder="Digite a música" value="<?= $contact['music'] ?>" required>
      </div>
      <div class="form-group">
        <label for="observations">Adicionar Avaliação:</label>
        <textarea type="text" class="form-control" id="observations" name="observations" placeholder="Insira a avaliação" rows="3"><?= $contact['observations'] ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Confirmar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
