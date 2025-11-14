<?php
require 'conexao.php'; // Inclui conexão e session_start()

// Destrói sessão e redireciona para login
session_destroy();
header("Location: login.php");
exit();
?>
