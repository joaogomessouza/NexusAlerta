<?php
$senha = "caja1091"; // sua senha
$hash = password_hash($senha, PASSWORD_DEFAULT);
echo "Hash gerado: " . $hash;
?>