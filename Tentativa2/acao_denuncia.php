<?php
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: login_admin.html");
    exit;
}

include 'conexao.php';

$id = $_GET['id'];
$acao = $_GET['acao'];

if($acao === 'aprovar'){
    $sql = "UPDATE denuncias SET status='aprovada' WHERE id=?";
} elseif($acao === 'rejeitar'){
    $sql = "UPDATE denuncias SET status='rejeitada' WHERE id=?";
} else {
    die("Ação inválida");
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: painel_admin.php");
exit;
?>