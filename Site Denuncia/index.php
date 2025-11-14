<?php
session_start();
require 'conexao.php';

// Verifica se o moderador está logado
if (!isset($_SESSION['moderador_id'])) {
    header("Location: login.php");
    exit();
}

// Atualizar status se o moderador clicar em aprovar ou vetar
if (isset($_GET['acao'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $acao = $_GET['acao']; // 'aprovado' ou 'vetado'

    $stmt = $conn->prepare("UPDATE denuncias_criancas SET status=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("si", $acao, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// Buscar apenas denúncias que **não foram vetadas**
$result = $conn->query("SELECT * FROM denuncias_criancas WHERE status != 'vetado' ORDER BY data_criacao DESC");

// Verifica se a query deu certo
if (!$result) {
    die("Erro ao buscar denúncias: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Denúncias</title>
    <link rel="stylesheet" href="ss.css">
   <style>
    /* === ESTILO GERAL === */
  

    /* === SIDEBAR === */
    .sidebar {
        width: 250px;
        background: #1e1e1e;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.3);
        position: fixed;
        height: 100%;
    }

    .sidebar h2 {
        color: #fff;
        text-align: center;
        font-size: 1.5em;
        margin-bottom: 10px;
    }

    .sidebar a {
        text-decoration: none;
        color: #bbb;
        background: #2a2a2a;
        padding: 12px 15px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: 500;
    }

    .sidebar a:hover, .sidebar a.active {
        background: #4a4a4a;
        color: #fff;
    }

    /* === CONTEÚDO PRINCIPAL === */
    .content {
        margin-left: 270px;
        padding: 30px;
        flex: 1;
        background: #181818;
    }

    header {
        background: #1e1e1e;
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }

    header h1 {
        font-size: 1.4em;
        color: #fff;
    }

    header .logout {
        color: #fff;
        background: #d32f2f;
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.3s;
    }

    header .logout:hover {
        background: #b71c1c;
    }

    /* === PAINÉIS / CARDS === */
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background: #242424;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 15px rgba(255,255,255,0.1);
    }

    .card h3 {
        color: #fff;
        margin-bottom: 10px;
    }

    .card p {
        color: #aaa;
    }

    /* === TABELAS === */
    table {
        width: 100%;
        border-collapse: collapse;
        background: #1e1e1e;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 30px;
    }

    table thead {
        background: #2a2a2a;
    }

    table th, table td {
        padding: 12px 15px;
        text-align: left;
    }

    table th {
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.9em;
    }

    table tr {
        border-bottom: 1px solid #2e2e2e;
    }

    table tr:hover {
        background: #2b2b2b;
    }

    /* === BOTÕES GERAIS === */
    .btn {
        display: inline-block;
        background: #1976d2;
        color: #fff;
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        font-weight: 500;
    }

    .btn:hover {
        background: #f11a13ff;
    }
</style>
</head>
<body>
<h1>Gerenciar Denúncias</h1>

<p>Bem-vindo, <?= htmlspecialchars($_SESSION['moderador_nome']) ?> | <a href="denuncias.php">voltar</a></p>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome da Criança</th>
        <th>Idade</th>
        <th>Data</th>
        <th>Local</th>
        <th>Telefone</th>
        <th>Descrição</th>
        <th>Foto</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= !empty($row['nome_crianca']) ? htmlspecialchars($row['nome_crianca']) : '-'  ?></td>
        <td><?= !empty($row['idade_crianca']) ? htmlspecialchars($row['idade_crianca']) : '-'  ?></td>
        <td><?= !empty($row['data']) ? htmlspecialchars($row['data']) : '-' ?></td>
        <td><?= !empty($row['local']) ? htmlspecialchars($row['local']) : '-' ?></td>
        <td><?= !empty($row['telefone']) ? htmlspecialchars($row['telefone']) : '-' ?></td>
        <td><?= !empty($row['descricao']) ? htmlspecialchars($row['descricao']) : '-' ?></td>
        <td>
            <?php if (!empty($row['imagem'])): ?>
                <img src="imagens_criancas/<?= htmlspecialchars($row['imagem']) ?>" width="100">
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td>
            <a href="?acao=aprovado&id=<?= $row['id'] ?>">Aprovar</a> |
            <a href="?acao=vetado&id=<?= $row['id'] ?>">Vetar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
