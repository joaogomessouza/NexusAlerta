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
    <title>NexusAlerta</title>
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


<body>
    
   <h1 ALIGN="CENTER"><img src="Nexuscompleto.png" width="200"></h1>

</table>
   <hr>
<h2 align=center>Cadastro de Novo Usuário </h2>
<h3><form method="POST"  >
    Nome: <input type="text" name="nome" required><br>
    Email: <input type="email" name="email" required><br>
    Senha: <input type="password" name="senha" required><br>
    <input type="submit" name="cadastrar" value="Cadastrar"></h3>
</form>

<?php
// Cadastro de usuário
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $verificaEmail = isset($_POST['verificar_email']) ? 1 : 0;

    $sql = "INSERT INTO usuarios (nome, email, senha, verificar_email) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $nome, $email, $senha, $verificaEmail);
    $stmt->execute();

    echo "<p>Usuário cadastrado com sucesso!</p>";
}
?>



<h1 ALIGN="CENTER"><img src="fone.webp" width="35"><a href='lista.php'>TELEFONE DE DENÚNCIAS</a><img src="fone.webp" width="35" ></h1>
 


<?php
if (isset($_SESSION['usuario_id'])) {
    echo "<p><h2><a href='denuncias.php'>Ver denúncias</a> | <a href='logout.php'>Sair</a></h2></p>";
} else {
    echo "<p><h2><a href='login.php'>Fazer login</a></h2></p>";
}
?>
<a href="mailto:suportenexusalerta@gmail.com?subject=Solicitação de Suporte - Painel Admin" class="support-button">
Suporte
</a>
</body>
</html>
