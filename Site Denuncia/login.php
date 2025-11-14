<?php
session_start();
require 'conexao.php'; // seu arquivo de conexão com o banco

// Se o moderador já estiver logado, redireciona direto para denúncias
if (isset($_SESSION['moderador_id'])) {
    header("Location: denuncias.php");
    exit();
}

// Processa o login
$erro = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (!empty($email) && !empty($senha)) {
        $sql = "SELECT id, nome, senha FROM moderadores WHERE email = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->bind_result($id, $nome, $hash);
                $stmt->fetch();

                if (password_verify($senha, $hash)) {
                    // Login bem-sucedido
                    $_SESSION['moderador_id'] = $id;
                    $_SESSION['moderador_nome'] = $nome;
                    header("Location: denuncias.php");
                    exit();
                } else {
                    $erro = "Senha incorreta.";
                }
            } else {
                $erro = "Usuário não encontrado.";
            }
            $stmt->close();
        } else {
            $erro = "Erro ao preparar consulta.";
        }
    } else {
        $erro = "Preencha todos os campos.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Moderador</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        background: #121212;
        color: #fff;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-container {
        background: #1e1e1e;
        padding: 40px 50px;
        border-radius: 16px;
        box-shadow: 0 0 20px rgba(0,0,0,0.5);
        width: 100%;
        max-width: 400px;
        text-align: center;
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h1 {
        margin-bottom: 25px;
        color: #ffffff;
        font-size: 1.8em;
    }

    form {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    input {
        background: #2a2a2a;
        border: none;
        padding: 12px 15px;
        border-radius: 8px;
        color: #fff;
        font-size: 1em;
        outline: none;
        transition: 0.3s;
    }

    input:focus {
        background: #333;
        box-shadow: 0 0 0 2px #1976d2;
    }

    button {
        background: #1976d2;
        border: none;
        padding: 12px;
        border-radius: 8px;
        color: #fff;
        font-size: 1em;
        cursor: pointer;
        transition: 0.3s;
        font-weight: 500;
    }

    button:hover {
        background: #0d47a1;
    }

    .erro {
        margin-top: 10px;
        color: #ff5252;
        background: rgba(255,82,82,0.1);
        padding: 10px;
        border-radius: 6px;
        font-size: 0.9em;
    }

    .footer {
        margin-top: 25px;
        font-size: 0.85em;
        color: #aaa;
    }

    .footer a {
        color: #1976d2;
        text-decoration: none;
    }

    .footer a:hover {
        text-decoration: underline;
    }
    
</style>
</head>


<body>
    <div class="login-container">
    <h1>🔒  Login Moderador</h1>

    <?php if ($erro) : ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email"placeholder="Usuário" required><br><br>

        <label>Senha:</label>
        <input type="password" name="senha" placeholder="Senha" required><br><br>


        <input type="submit" value="Entrar">
    </form>
     <div class="footer">
            <p>© <?php echo date("Y"); ?> Painel Administrativo</p>
        </div></div>

</body>
</html>
