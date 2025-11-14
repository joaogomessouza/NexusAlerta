
<?php
session_start();
require 'conexao.php';

// 1. VERIFICAÇÃO DE LOGIN
if (!isset($_SESSION['moderador_id'])) {
    header("Location: login.php");
    exit();
}

$current_moderator_id = $_SESSION['moderador_id'];
$moderador_criador_id = $current_moderator_id; // O ID do moderador logado (será o added_by_id)
$is_main_admin = false;

// --- BLOCO DE VERIFICAÇÃO DE PERMISSÃO (USANDO get_result PARA TRATAR NULL CORRETAMENTE) ---
$stmt_check = $conn->prepare("SELECT added_by_id FROM moderadores WHERE id = ?");
if ($stmt_check) {
    $stmt_check->bind_param("i", $current_moderator_id);
    $stmt_check->execute();
    
    // NOVO MÉTODO: Obter o resultado como um array associativo para lidar com NULL
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows === 1) {
        $row = $result_check->fetch_assoc();
        $added_by_id_of_current = $row['added_by_id'];
        
        if ($added_by_id_of_current === NULL) {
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

$mensagem = '';

// 3. LÓGICA DE ADIÇÃO (SÓ CHEGA AQUI SE FOR O ADMIN PRINCIPAL)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem = "<div class='alerta erro'>Preencha todos os campos.</div>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "<div class='alerta erro'>Email inválido.</div>";
    } else {
        // Criptografar a senha
        $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
        
        // Inserir no banco, salvando o ID do criador (o Admin Principal logado)
        $stmt = $conn->prepare("INSERT INTO moderadores (nome, email, senha, added_by_id) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssi", $nome, $email, $hash_senha, $moderador_criador_id);
            if ($stmt->execute()) {
                $mensagem = "<div class='alerta sucesso'>Moderador **" . htmlspecialchars($nome) . "** adicionado com sucesso!</div>";
            } else {
                $mensagem = "<div class='alerta erro'>Erro ao adicionar moderador: Email já cadastrado ou erro no DB.</div>";
            }
            $stmt->close();
        } else {
            $mensagem = "<div class='alerta erro'>Erro de preparação da query.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Moderador</title>
    <link rel="stylesheet" href="ss.css">
    <style>
        /* CSS Centralizado para o formulário */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background-color: var(--bg-primary);
        }
        .form-container {
            max-width: 450px;
            width: 90%;
            padding: 30px;
            background-color: var(--bg-secondary);
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow-light);
            text-align: center;
        }
        .form-container h2 {
            margin-bottom: 25px;
            color: #ffffff;
            border-bottom: 2px solid var(--brand-color);
            padding-bottom: 10px;
        }
        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: #2a2a2a;
            color: var(--text-light);
        }
        .btn-submit {
            background-color: var(--brand-color);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: var(--brand-hover);
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            color: var(--text-light);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            background-color: #3a3a3a;
        }
        /* Estilos para alertas */
        .alerta {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .sucesso {
            background-color: rgba(30, 255, 100, 0.2);
            color: #1eff64;
        }
        .erro {
            background-color: rgba(255, 30, 30, 0.2);
            color: #ff5252;
        }
        .bloqueio {
            border: 2px solid var(--danger-color);
            color: var(--danger-color);
            padding: 20px;
            margin: 20px 0;
            font-size: 1.1em;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="form-container">
        <h2>Adicionar Novo Moderador</h2>

        <?= $mensagem ?>

        <form method="POST">
            <div class="input-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-group">
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            
            <button type="submit" class="btn-submit">Cadastrar Moderador</button>
        </form>

        <a href="gerenciar_moderadores.php" class="btn-back">Voltar para Gerenciamento</a>
    </div>

</body>
</html> 