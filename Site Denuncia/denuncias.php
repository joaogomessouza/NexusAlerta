<?php
session_start();
require 'conexao.php';

// Verifica se o moderador está logado
if (!isset($_SESSION['moderador_id'])) {
    header("Location: login.php");
    exit();
}

$current_moderator_id = $_SESSION['moderador_id'];
$is_main_admin = false;

// NOVO BLOCO: Verificar se é Admin Principal (USANDO get_result PARA TRATAR NULL CORRETAMENTE)
$stmt_check = $conn->prepare("SELECT added_by_id FROM moderadores WHERE id = ?");
if ($stmt_check) {
    $stmt_check->bind_param("i", $current_moderator_id);
    $stmt_check->execute();
    
    // NOVO MÉTODO: Obter o resultado como um array associativo para lidar com NULL
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 1) {
        $row = $result_check->fetch_assoc();
        $added_by_id_of_current = $row['added_by_id'];
        
        // Se added_by_id é NULL, significa que é o Admin Principal
        if ($added_by_id_of_current === NULL) {
            $is_main_admin = true;
        }
    }
    $stmt_check->close();
}
// FIM NOVO BLOCO

// Atualizar status se o moderador clicar em aprovar, vetar ou excluir
if (isset($_GET['acao'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $acao = $_GET['acao']; // 'aprovado', 'vetado' ou 'excluir'

    if ($acao === 'excluir') {
        // Exclui a denúncia do banco
        $stmt = $conn->prepare("DELETE FROM denuncias_criancas WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
        }
    } else {
        // Atualiza status (aprovar/vetar)
        $stmt = $conn->prepare("UPDATE denuncias_criancas SET status=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("si", $acao, $id);
            $stmt->execute();
            $stmt->close();
        }
    }

    // Recarrega a página para atualizar a lista
    header("Location: denuncias.php");
    exit();
}

// Buscar todas as denúncias
$result = $conn->query("SELECT * FROM denuncias_criancas ORDER BY data_criacao DESC");

// Verifica se a query deu certo
if (!$result) {
    die("Erro ao buscar denúncias: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador</title>
    <style>
        /* === ESTILO GERAL === */
        body {
            background-color: #121212;
            color: #e0e0e0;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 260px;
            background: #1e1e1e;
            padding: 5px;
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

        .sidebar a:hover,
        .sidebar a.active {
            background: #4a4a4a;
            color: #fff;
        }

        /* === CONTEÚDO PRINCIPAL === */
        .container {
            margin-left: 260px;
            padding: 30px;
            flex: 1;
            background: #181818;
            min-height: 100vh;
            box-sizing: border-box;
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

        /* === TABELA === */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #1e1e1e;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }

        table th, table td {
            padding: 12px 15px;
            text-align: left;
        }

        table th {
            background: #2a2a2a;
            color: #fff;
        }

        table tr {
            border-bottom: 1px solid #2e2e2e;
        }

        table tr:hover {
            background: #2b2b2b;
        }

        .btn {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-aprovar { background: #2e7d32; color: #fff; }
        .btn-vetar { background: #c62828; color: #fff; }
        .btn-excluir { background: #ff9800; color: #fff; }

        .btn:hover { opacity: 0.8; }

        img {
            border-radius: 8px;
        }
    </style>
</head>
<body> <div class="sidebar">
    <h2>Painel</h2>
    <a href="index.php" class="active">🏠 Início</a>
  
   
    
        <a href="denuncias.php"class="active">Gerenciar Denúncias(atual)</a>
        <a href="usuarios.php"class="active">Gerenciar Usuários</a>
        <a href="gerenciar_moderadores.php"class="active">Gerenciar Moderadores</a>
 
    </nav>


    <header>
        <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['moderador_nome']) ?></h1>
        <form method="post" action="logout.php">
            <button class="logout">Sair</button>
        </form>
    </header>
</div>

<div class="container">
    <h2>Últimas Denúncias</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Nome</th>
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
            <td><?= htmlspecialchars($row['nome_criança'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['idade_criança'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['data'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['local'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['telefone'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['descricao'] ?? '-') ?></td>
            <td>
                <?php if (!empty($row['imagem'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['imagem']) ?>" width="100">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['status'] ?? '-') ?></td>
            <td>
                <a href="?acao=aprovado&id=<?= $row['id'] ?>" class="btn btn-aprovar">Aprovar</a>
                <a href="?acao=vetado&id=<?= $row['id'] ?>" class="btn btn-vetar">Vetar</a>
                <a href="?acao=excluir&id=<?= $row['id'] ?>" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir esta denúncia?')">Excluir</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
