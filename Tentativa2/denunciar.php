<?php
session_start();
require 'conexao.php';

// Verifica conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Denunciar - NexusAlerta</title>
    <link rel="stylesheet" href="style.css">
    <style> .support-button {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999; 
            background-color: var(--brand-color);
            color: var(--text-light);
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 1em;
            font-weight: bold;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
        }
</style>

<a href="mailto:suportenexusalerta@gmail.com?subject=Solicitação de Suporte - Painel Admin" class="support-button">
Suporte
    </a>
</head>
<body>
<div class="container">
    <h1 class="text-center">Denunciar Pessoa Desaparecida</h1>

    <form method="POST" enctype="multipart/form-data">
        <label>Nome:</label>
        <input type="text" name="nome_criança" required>

        <label>Idade:</label>
        <input type="number" name="idade_crianca" required>

        <label>Telefone:</label>
        <input type="tel" name="telefone" placeholder="(99) 99999-9999" required>

        <label>Local do desaparecimento:</label>
        <input type="text" name="local" required>

        <label>Data do desaparecimento:</label>
        <input type="date" name="data" required>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>

        <label>Imagem:</label>
        <input type="file" name="imagem" accept="image/*" required>

        <input type="submit" name="denunciar" value="Enviar Denúncia">
    </form>

    <?php
    if (isset($_POST['denunciar'])) {
        $nome = $_POST['nome_criança'];
        $idade = $_POST['idade_crianca'];
        $telefone = $_POST['telefone'];
        $local = $_POST['local'];
        $data = $_POST['data'];
        $descricao = $_POST['descricao'];
        $imagem_nome = null;

        // upload
        if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
            $pasta = "uploads/";
            if (!is_dir($pasta)) mkdir($pasta, 0777, true);
            $imagem_nome = $pasta . uniqid() . "_" . basename($_FILES['imagem']['name']);
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem_nome);
        }

        $sql = "INSERT INTO denuncias_criancas (nome_criança, idade_crianca, telefone, descricao, local, data, imagem, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'pendente')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssss", $nome, $idade, $telefone, $descricao, $local, $data, $imagem_nome);
        $stmt->execute();

        echo "<p style='color: green; text-align: center;'>Denúncia enviada! Aguarde aprovação.</p>";
    }
    ?>

    <p><a href="denuncias.php">Voltar às denúncias</a></p>
</div>
</body>
</html>
