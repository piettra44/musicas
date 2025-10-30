<?php

session_start();

include_once("connection.php");
include_once("url.php");

$data = $_POST;

// MODIFICAÇÕES NO BANCO
if (!empty($data)) {

  // Criar contato
  if ($data["type"] === "create") {

    $music = $data["music"];
    $name = $data["name"];
    $invitation = $data["invitation"];
    $observations = $data["observations"];

    $query = "INSERT INTO list (music, name, invitation, observations) 
              VALUES (:music, :name, :invitation, :observations)";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(":music", $music);
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":invitation", $invitation);
    $stmt->bindParam(":observations", $observations);

    try {
      $stmt->execute();
      $_SESSION["msg"] = "Música adicionada com sucesso!";
    } catch (PDOException $e) {
      echo "Erro ao adicionar música: " . $e->getMessage();
    }

  } else if ($data["type"] === "edit") {

    $music = $data["music"];
    $name = $data["name"];
    $invitation = $data["invitation"];
    $observations = $data["observations"];
    $id = $data["id"];

    $query = "UPDATE list 
              SET music = :music, name = :name, invitation = :invitation, observations = :observations 
              WHERE id = :id";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(":music", $music);
    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":invitation", $invitation);
    $stmt->bindParam(":observations", $observations);
    $stmt->bindParam(":id", $id);

    try {
      $stmt->execute();
      $_SESSION["msg"] = "Música atualizado com sucesso!";
    } catch (PDOException $e) {
      echo "Erro ao atualizar música: " . $e->getMessage();
    }

  } else if ($data["type"] === "delete") {

    $id = $data["id"];

    $query = "DELETE FROM list WHERE id = :id";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);

    try {
      $stmt->execute();
      $_SESSION["msg"] = "Música removida com sucesso!";
    } catch (PDOException $e) {
      echo "Erro ao remover música: " . $e->getMessage();
    }
  }

  // Redirecionar para a página inicial
  header("Location:" . $BASE_URL . "../index.php");

} else {

  $id = null;

  if (!empty($_GET["id"])) {
    $id = $_GET["id"];
  }

  // Retorna um contato específico
  if (!empty($id)) {
    $query = "SELECT * FROM list WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    $contact = $stmt->fetch();
  } else {
    // Retorna todos os contatos
    $query = "SELECT * FROM list";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $contacts = $stmt->fetchAll();
  }
}

// Fechar conexão
$conn = null;

?>
