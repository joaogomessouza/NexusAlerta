<?php
require 'conexao.php';


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "
    SELECT 
        nome_criança AS nome,
        idade_crianca AS idade,
        descricao,
        local,
        data,
        telefone,
        imagem
    FROM denuncias_criancas
    WHERE status = 'aprovado'
    ORDER BY data DESC
";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Denúncias Aprovadas</title>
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
</head>
<body>
<div class="container"> 
   
    <h2 class="text-center">Pessoas Desaparecidas (Aprovadas)</h2>
 <h3><a href="denunciar.php">Fazer nova denúncia</a> </h3>
    <table>
        <thead>
            <tr>
                <th>Nome</th><th>Idade</th><th>Data</th>
                <th>Local</th><th>Telefone</th><th>Descrição</th><th>Imagem</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['idade']) ?></td>
                <td><?= htmlspecialchars($row['data']) ?></td>
                <td><?= htmlspecialchars($row['local']) ?></td>
                <td><?= htmlspecialchars($row['telefone']) ?></td>
                <td><?= htmlspecialchars($row['descricao']) ?></td>
                <td><img src="<?= htmlspecialchars($row['imagem']) ?>" width="120"></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

   
    <p align="center"><a href="index.php">Voltar ao inicio</a><br>  <img src="logg.png" width="100" ></p>
  
  

<a href="mailto:suportenexusalerta@gmail.com?subject=Solicitação de Suporte - Painel Admin" class="support-button">
Suporte
    </a>
</div>
</body>
</html>
