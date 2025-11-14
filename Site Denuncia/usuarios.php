<?php
session_start();
require 'conexao.php'; // Inclui a conexão com o banco de dados

// 1. VERIFICAÇÃO DE LOGIN
// Garante que apenas usuários logados (moderadores) possam acessar
if (!isset($_SESSION['moderador_id'])) {
    header("Location: login.php");
    exit();
}

// 2. LÓGICA DE EXCLUSÃO DE USUÁRIO (MODERADOR)
if (isset($_GET['acao'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $acao = $_GET['acao'];

    if ($acao === 'excluir') {
        // Previne que o moderador logado exclua a si mesmo
        if ($id != $_SESSION['moderador_id']) {
            // Exclui o moderador do banco
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
            if ($stmt) {
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    // Recarrega a página para atualizar a lista após a ação
    header("Location: usuarios.php");
    exit();
}

// 3. BUSCAR TODOS OS MODERADORES
// Seleciona todos os moderadores (exceto a senha)
$result = $conn->query("SELECT id, nome, email FROM usuarios ORDER BY nome ASC");

// Verifica erro na query
if (!$result) {
    die("Erro ao buscar moderadores: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Usuários (Moderadores)</title>
    <link rel="stylesheet" href="ss.css">
    <style>
        /* Estilos de layout para o painel administrativo, baseados no ss.css */
        body { padding-top: 60px; } /* Ajuste para o cabeçalho fixo */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .header-painel {
            background-color: var(--bg-secondary);
            color: var(--text-light);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        .header-painel h1 {
            margin: 0;
            font-size: 1.5em;
            color: var(--brand-color);
        }
        .header-painel nav a {
            color: var(--text-light);
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .header-painel nav a:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        .header-painel nav a.logout {
            background-color: var(--danger-color);
        }
        .header-painel nav a.logout:hover {
            background-color: var(--danger-hover);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: var(--bg-secondary);
            box-shadow: 0 4px 8px rgba(0,0,0,0.5);
        }
        th, td {
            border: 1px solid var(--border-color);
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #242424;
            color: var(--brand-color);
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #1e1e1e;
        }
        tr:hover {
            background-color: #2a2a2a;
        }
        .btn {
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 0.9em;
            display: inline-block;
            margin: 2px 0;
            text-align: center;
        }
        .btn-excluir {
            background-color: var(--danger-color);
        }
        .btn-excluir:hover {
            background-color: var(--danger-hover);
        }
    </style>
</head>
<body>

    <header class="header-painel">
        <h1>Painel de Gerenciamento</h1>
        <nav>
            <a href="denuncias.php">Gerenciar Denúncias</a>
            <a href="usuarios.php">Gerenciar Usuários(atual)</a>
            <a href="gerenciar_moderadores.php">Gerenciar moderadores</a>
         
        </nav>
    </header>

    <div class="container">
        <h2>Lista de Usuários </h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['nome'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                    <td>
                        <?php if ($row['id'] != $_SESSION['moderador_id']): ?>
                            <a href="?acao=excluir&id=<?= $row['id'] ?>" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir o usuário: <?= htmlspecialchars($row['nome']) ?>?')">Excluir</a>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-style: italic;">(Você)</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>