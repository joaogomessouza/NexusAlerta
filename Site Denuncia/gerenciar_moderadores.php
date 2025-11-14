<?php
session_start();
require 'conexao.php'; 

// 1. VERIFICAÇÃO DE LOGIN
if (!isset($_SESSION['moderador_id'])) {
    header("Location: login.php");
    exit();
}

$current_moderator_id = $_SESSION['moderador_id'];
$current_moderator_added_by_id = NULL;
$is_main_admin = false; // Flag para controlar a adição e exclusão

// 2. BUSCAR O ID DO CRIADOR DO MODERADOR LOGADO (USANDO get_result PARA TRATAR NULL CORRETAMENTE)
$stmt_check = $conn->prepare("SELECT added_by_id FROM moderadores WHERE id = ?");
if ($stmt_check) {
    $stmt_check->bind_param("i", $current_moderator_id);
    $stmt_check->execute();
    
    // NOVO MÉTODO: Obter o resultado como um array associativo para lidar com NULL
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 1) {
        $row = $result_check->fetch_assoc();
        $current_moderator_added_by_id = $row['added_by_id'];
        
        // Define se é o Admin Principal (added_by_id é NULL)
        if ($current_moderator_added_by_id === NULL) {
            $is_main_admin = true;
        }
    }
    $stmt_check->close();
}

// *** REGRA DE ACESSO RÍGIDA: REDIRECIONAR SE NÃO FOR O ADMIN PRINCIPAL ***
if (!$is_main_admin) {
    header("Location: denuncias.php");
    exit();
}
// ************************************************************

// 3. LÓGICA DE EXCLUSÃO DE MODERADOR (SÓ CHEGA AQUI SE FOR O ADMIN PRINCIPAL)
if (isset($_GET['acao'], $_GET['id'])) {
    $id_a_excluir = intval($_GET['id']);
    $acao = $_GET['acao'];

    if ($acao === 'excluir') {
        // REGRA DE SEGURANÇA: Bloquear se o moderador logado tentar excluir a si mesmo
        if ($id_a_excluir == $current_moderator_id) {
            $erro = "Você não pode excluir a si mesmo.";
        } else {
            // Permite a exclusão
            $stmt = $conn->prepare("DELETE FROM moderadores WHERE id=?");
            if ($stmt) {
                $stmt->bind_param("i", $id_a_excluir);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    // Recarrega a página para atualizar a lista após a ação (ou erro)
    header("Location: gerenciar_moderadores.php");
    exit();
}

// 4. BUSCAR TODOS OS MODERADORES, INCLUINDO O added_by_id
$sql = "SELECT m.id, m.nome, m.email, m.added_by_id, c.nome AS added_by_name 
        FROM moderadores m
        LEFT JOIN moderadores c ON m.added_by_id = c.id
        ORDER BY m.id DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Erro ao buscar moderadores: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Moderadores</title>
    <link rel="stylesheet" href="ss.css">
    <style>
        /* === ESTILO PARA CENTRALIZAR TUDO (Centralizado V3) === */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg-primary);
        }
        
        .content-wrapper {
            max-width: 1200px;
            width: 90%;
            padding: 30px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow-light);
            text-align: center; 
        }

        .header-nav {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
            display: flex;
            justify-content: center;
            gap: 20px;
            align-items: center;
        }

        .header-nav a, .header-nav button {
            color: var(--text-light);
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            transition: background-color 0.3s;
            font-weight: bold;
            background: none;
            border: none;
            cursor: pointer;
        }

        .header-nav a:hover,
        .header-nav a.active {
            background-color: var(--brand-color);
            color: white;
            text-decoration: none;
        }

        /* Novo botão para Adicionar Moderador */
        .btn-adicionar {
            background-color: #28a745 !important; 
            color: white !important;
            margin-left: 20px;
            font-weight: bold;
        }
        .btn-adicionar:hover {
            background-color: #218838 !important;
        }
        
        .logout-btn {
            background-color: var(--danger-color) !important;
            color: white !important;
            font-weight: bold;
        }
        .logout-btn:hover {
            background-color: var(--danger-hover) !important;
        }

        h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 25px;
        }

        table {
            margin: 20px auto;
            width: 100%; /* Aumenta a largura da tabela */
        }
        
        .btn-excluir {
            background-color: var(--danger-color);
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            font-size: 0.9em;
            display: inline-block;
        }
        .btn-excluir:hover {
            background-color: var(--danger-hover);
        }

        /* Estilo para usuário que não pode ser excluído */
        .disabled-action {
            color: var(--text-muted);
            font-style: italic;
            font-size: 0.85em;
        }

        /* Estilo para o botão de suporte (Mantido da versão anterior) */
        .support-button {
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
</head>
<body>

    <div class="content-wrapper">
        
        <div class="header-nav">
            <a href="denuncias.php" class="active">Gerenciar Denúncias</a>
            <a href="usuarios.php" class="active">Gerenciar Usuarios</a>
            <a href="gerenciar_moderadores.php" class="active">Gerenciar Moderadores</a>
            
            <?php if ($is_main_admin): ?>
                <a href="adicionar_moderador.php" class="btn-adicionar">➕ Adicionar Moderador</a>
            <?php endif; ?>
            
            <form method="post" action="logout.php" style="display:inline;">
                <button type="submit" class="logout-btn">Sair</button>
            </form>
        </div>

        <h2>Lista de Moderadores</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Adicionado por</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): 
                        $id_moderador = $row['id'];
                        $nome_moderador = htmlspecialchars($row['nome'] ?? '-');
                        $added_by_name = htmlspecialchars($row['added_by_name'] ?? 'Ninguém');
                        
                        $can_delete = true;
                        $disable_reason = '';

                        // 1. Não pode excluir a si mesmo (Admin Principal)
                        if ($id_moderador == $current_moderator_id) {
                            $can_delete = false;
                            $disable_reason = '(Você)';
                        } 
                        // A exclusão de todos os outros é permitida, pois o Admin Principal é o único a acessar.
                    ?>
                    <tr>
                        <td><?= $id_moderador ?></td>
                        <td><?= $nome_moderador ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                        <td><?= ($row['added_by_id'] === NULL) ? '<span style="color:#22d3ee;">(Admin Principal)</span>' : $added_by_name ?></td>
                        <td>
                            <?php if ($can_delete): ?>
                                <a href="?acao=excluir&id=<?= $id_moderador ?>" class="btn btn-excluir" onclick="return confirm('Tem certeza que deseja excluir o moderador: <?= $nome_moderador ?>?')">Excluir</a>
                            <?php else: ?>
                                <span class="disabled-action"><?= $disable_reason ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5">Nenhum moderador cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="mailto:suportenexusalerta@gmail.com?subject=Solicitação de Suporte - Painel Admin" class="support-button">
        Suporte
    </a>

</body>
</html>
