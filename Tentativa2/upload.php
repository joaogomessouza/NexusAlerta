<?php
// Conexão com o banco de dados
$conn = new mysqli("localhost", "root", "", "nexusalerta_db"); // troque "seubanco" pelo nome real do seu banco

if ($conn->connect_error) {
  die("Erro de conexão: " . $conn->connect_error);
}


$imagem = $_FILES['imagem'];

// Pasta onde as imagens serão salvas
$pasta = "uploads/";

// Garante que a pasta exista
if (!is_dir($pasta)) {
  mkdir($pasta, 0777, true);
}

// Nome único para o arquivo
$nomeImagem = uniqid() . "-" . basename($imagem["name"]);
$caminho = $pasta . $nomeImagem;

// Mover o arquivo enviado para a pasta
if (move_uploaded_file($imagem["tmp_name"], $caminho)) {
  // Gravar o caminho no banco
  $sql = "INSERT INTO denuncias_criancas  (imagem) VALUES ('$caminho')";
  if ($conn->query($sql)) {
    echo "Imagem enviada e registrada com sucesso!<br>";
  }
}

$conn->close();
?>
