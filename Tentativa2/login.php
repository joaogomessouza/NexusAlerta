<?php
require 'conexao.php'; // Inclui a conexão e inicia a sessão

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (!empty($email) && !empty($senha)) {
        $sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nome, $hash);
            $stmt->fetch();

            if (password_verify($senha, $hash)) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['usuario_nome'] = $nome;
                header("Location: denuncias.php"); // Redireciona para denúncias
                exit();
            } else {
                $erro = "Senha incorreta.";
            }
        } else {
            $erro = "Usuário não encontrado.";
        }
        $stmt->close();
    } else {
        $erro = "Preencha todos os campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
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

<h2 align="center">Login</h2>
<form method="POST" align="center">
    Email: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <input type="submit" value="Entrar">
</form>

<?php if (isset($erro)) echo "<p style='color:red;' align='center'>$erro</p>"; ?>
<p align="center"><a href="index.php">Voltar</a></p>
<h1 align="center"><img src="Nexus.png" width="200" height="200"></h1>

</body>
</html>
